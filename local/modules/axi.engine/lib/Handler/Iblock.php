<?php

namespace Axi\Handler;

use Axi\Fields;
use Axi\Regionality;
use Axi\Iblock\Element;
use CIBlockElement;
use Axi\Models\Catalog;
use Bitrix\Catalog\MeasureRatioTable;
use Bitrix\Catalog\StoreProductTable;
use Bitrix\Catalog\ProductTable;

class Iblock
{
	private const LOG_MEASURE_RATIO = 'measureRatioSync.log';
	private const LOG_ELEMENT_ACTIVITY = 'elementActivity.log';

	private static bool $handlerDisallow = false;

	public static function OnAfterIBlockElementAdd(&$arFields)
	{
		return self::ProductOnAfterAddAndUpdate($arFields);
	}

	public static function OnAfterIBlockElementUpdate(&$arFields)
	{
		return self::ProductOnAfterAddAndUpdate($arFields);
	}

	private static function ProductOnAfterAddAndUpdate(&$arFields): bool
	{
		$iblockId  = (int)($arFields["IBLOCK_ID"] ?? 0);
		$elementId = (int)($arFields["ID"] ?? 0);

		if (empty($iblockId) || empty($elementId)) {
			return false;
		}

		if ($iblockId === Catalog::CATALOG_IBLOCK_ID) {
			self::syncMeasureRatio($elementId, Catalog::CATALOG_RATIO_PROPERTY);
			self::checkElementActivity($elementId, Catalog::CATALOG_ACTIVITY_PROPERTY);

			$obProps = CIBlockElement::GetProperty(
				Catalog::CATALOG_IBLOCK_ID,
				$elementId,
				[],
				['CODE' => Catalog::CATALOG_ACTIVITY_PROPERTY]
			);

			if ($arProperty = $obProps->Fetch()) {
				$sActive = $arProperty['VALUE'];

				if ($sActive === Catalog::CATALOG_ACTIVITY_PROPERTY_SUCESS_STATUS) {
					self::checkProductIrreducibleBalance($elementId);
				} else {
					self::updateSetsContainingProduct($elementId);
				}
			}
		}

		return true;
	}

	private static function syncMeasureRatio(int $elementId, string $propertyCode): float
	{
		$measureRatio = self::getMeasureRatioValue($elementId, $propertyCode);
		self::upsertMeasureRatio($elementId, $measureRatio);
		return $measureRatio;
	}

	private static function getMeasureRatioValue(int $elementId, string $propertyCode): float
	{
		$obProps = CIBlockElement::GetProperty(
			Catalog::CATALOG_IBLOCK_ID,
			$elementId,
			[],
			['CODE' => $propertyCode]
		);

		$measureRatio = 1.0;
		if ($arProperty = $obProps->Fetch()) {
			$value = (string)$arProperty['VALUE'];
			$value = str_replace(',', '.', $value);

			if ($value !== '') {
				$measureRatio = (float)$value;
			}
		}

		return $measureRatio;
	}

	private static function upsertMeasureRatio(int $elementId, float $measureRatio): void
	{
		$arRatio = self::getDefaultMeasureRatioRow($elementId);

		if ($arRatio) {
			MeasureRatioTable::update(
				$arRatio['ID'],
				[
					'RATIO'      => $measureRatio,
					'IS_DEFAULT' => 'Y',
				]
			);

			$context = 'measure_ratio_update';
		} else {
			$addResult = MeasureRatioTable::add([
				'PRODUCT_ID' => $elementId,
				'RATIO'      => $measureRatio,
				'IS_DEFAULT' => 'Y',
			]);

			$context = 'measure_ratio_add';
		}

		logtf([
			'context'    => $context,
			'element_id' => $elementId,
			'ratio'      => $measureRatio,
		], self::LOG_MEASURE_RATIO);
	}

	private static function getDefaultMeasureRatioRow(int $elementId): ?array
	{
		$arRatio = MeasureRatioTable::getList([
			'filter' => [
				'=PRODUCT_ID' => $elementId,
				'=IS_DEFAULT' => 'Y',
			],
			'limit'  => 1,
		])->fetch();

		if ($arRatio) {
			return $arRatio;
		}

		$arRatio = MeasureRatioTable::getList([
			'filter' => [
				'=PRODUCT_ID' => $elementId,
			],
			'limit'  => 1,
		])->fetch();

		return $arRatio ?: null;
	}

	private static function checkElementActivity(int $elementId, string $propertyCode): void
	{
		if (self::$handlerDisallow) {
			return;
		}

		self::$handlerDisallow = true;

		try {
			$obProps = CIBlockElement::GetProperty(
				Catalog::CATALOG_IBLOCK_ID,
				$elementId,
				[],
				['CODE' => $propertyCode]
			);

			if ($arProperty = $obProps->Fetch()) {
				$sActive = $arProperty['VALUE'];
			}

			if (!empty($sActive)) {
				$elementActive = $sActive === Catalog::CATALOG_ACTIVITY_PROPERTY_SUCESS_STATUS ? 'Y' : 'N';

				$obElement = CIBlockElement::GetByID($elementId);
				if ($arElement = $obElement->Fetch()) {
					if ($arElement['ACTIVE'] !== $elementActive) {
						self::setElementActive($elementId, $elementActive === 'Y', $arElement['ACTIVE']);
					}
				}
			}
		} finally {
			self::$handlerDisallow = false;
		}
	}

	private static function checkIrreducibleBalance(int $elementId, string $propertyCode): void
	{
		if (self::$handlerDisallow) {
			return;
		}

		self::$handlerDisallow = true;

		try {
			$obProps = CIBlockElement::GetProperty(
				Catalog::CATALOG_IBLOCK_ID,
				$elementId,
				[],
				['CODE' => $propertyCode]
			);

			$minQuantity = null;
			if ($arProperty = $obProps->Fetch()) {
				if ($arProperty['VALUE'] !== '') {
					$minQuantity = (int)$arProperty['VALUE'];
				}
			}

			if ($minQuantity === null) {
				return;
			}

			$storeIds = [];
			$resStore = StoreProductTable::getList([
				'select' => ['STORE_ID', 'AMOUNT'],
				'filter' => [
					'=PRODUCT_ID' => $elementId,
					'>AMOUNT'     => $minQuantity,
				],
			]);

			while ($row = $resStore->fetch()) {
				$storeIds[] = $row['STORE_ID'];
			}

			if (empty($storeIds)) {
				self::ensureElementActiveState($elementId, false);

				\CIBlockElement::SetPropertyValuesEx(
					$elementId,
					Catalog::CATALOG_IBLOCK_ID,
					['LINK_REGION' => false]
				);
				return;
			}

			self::ensureElementActiveState($elementId, true);

			$regionIds = [];

			$arFilter = [
				'IBLOCK_ID'            => Regionality::REGIONALITY_IBLOCK_ID,
				'ACTIVE'               => 'Y',
				'PROPERTY_STORES_LINK' => $storeIds,
			];

			$arRegions = Element::fetchList($arFilter);

			foreach ($arRegions as $arRegion) {
				if (!empty($arRegion['ID'])) {
					$regionIds[] = (int)$arRegion['ID'];
				}
			}

			\CIBlockElement::SetPropertyValuesEx(
				$elementId,
				Catalog::CATALOG_IBLOCK_ID,
				['LINK_REGION' => !empty($regionIds) ? $regionIds : false]
			);
		} finally {
			self::$handlerDisallow = false;
		}
	}


	private static function setElementActive(int $elementId, bool $active, string $from = null): void
	{
		$el           = new CIBlockElement();
		$updateResult = $el->Update($elementId, ['ACTIVE' => $active ? 'Y' : 'N']);

		logtf(
			[
				'elementId'     => $elementId,
				'from'          => $from ?? ($active ? 'N' : 'Y'),
				'to'            => $active ? 'Y' : 'N',
				'update_result' => $updateResult,
				'last_error'    => $el->LAST_ERROR
			],
			self::LOG_ELEMENT_ACTIVITY
		);
	}

	private static function ensureElementActiveState(int $elementId, bool $shouldBeActive): void
	{
		$obElement = CIBlockElement::GetByID($elementId);
		if ($arElement = $obElement->Fetch()) {
			$targetState = $shouldBeActive ? 'Y' : 'N';
			if ($arElement['ACTIVE'] !== $targetState) {
				self::setElementActive($elementId, $shouldBeActive, $arElement['ACTIVE']);
			}
		}
	}

	public static function OnBeforeIBlockSectionUpdate(array &$arFields): void
	{
		if ($arFields['IBLOCK_ID'] != Catalog::CATALOG_IBLOCK_ID) {
			return;
		}

		$arRenameMap = [
			'01. Срезанные цветы'    => 'Срезанные цветы',
			'02. Горшечные растения' => 'Горшечные растения',
			'05. Букеты'             => 'Букеты',
			'12. Мягкие игрушки'     => 'Мягкие игрушки',
			'13. Открытки'           => 'Открытки',
		];

		if (!empty($arFields['NAME']) && !empty($arRenameMap[$arFields['NAME']])) {
			$arFields['CODE'] = Fields::translit($arRenameMap[$arFields['NAME']]);
			$arFields['NAME'] = $arRenameMap[$arFields['NAME']];
		}
	}

	public static function checkProductIrreducibleBalance(int $productId): void
	{
		$obElement = CIBlockElement::GetByID($productId);
		if (!$arElement = $obElement->Fetch()) {
			return;
		}

		if ((int)$arElement['IBLOCK_ID'] !== Catalog::CATALOG_IBLOCK_ID) {
			return;
		}

		$product = ProductTable::getList([
			'select' => ['TYPE'],
			'filter' => ['=ID' => $productId],
			'limit'  => 1,
		])->fetch();

		if ($product && (int)$product['TYPE'] === ProductTable::TYPE_SET) {
			self::checkSetRegions($productId);
			self::checkSetItemsActivity($productId);
			return;
		}

		$obProps = CIBlockElement::GetProperty(
			Catalog::CATALOG_IBLOCK_ID,
			$productId,
			[],
			['CODE' => Catalog::CATALOG_ACTIVITY_PROPERTY]
		);

		if ($arProperty = $obProps->Fetch()) {
			$sActive = $arProperty['VALUE'];

			if ($sActive === Catalog::CATALOG_ACTIVITY_PROPERTY_SUCESS_STATUS) {
				self::checkIrreducibleBalance($productId, Catalog::CATALOG_IRREDUCIBLE_BALANCE_PROPERTY);
				self::updateSetsContainingProduct($productId);
			}
		}
	}

	private static function checkSetRegions(int $setId): void
	{
		if (self::$handlerDisallow) {
			return;
		}

		self::$handlerDisallow = true;

		try {
			$arSets = \CCatalogProductSet::getAllSetsByProduct($setId, \CCatalogProductSet::TYPE_SET);

			if (empty($arSets)) {
				\CIBlockElement::SetPropertyValuesEx(
					$setId,
					Catalog::CATALOG_IBLOCK_ID,
					['LINK_REGION' => false]
				);
				return;
			}

			$itemIds = [];
			foreach ($arSets as $arSet) {
				if (!empty($arSet['ITEMS']) && is_array($arSet['ITEMS'])) {
					foreach ($arSet['ITEMS'] as $item) {
						$itemId = (int)($item['ITEM_ID'] ?? 0);
						if ($itemId > 0) {
							$itemIds[] = $itemId;
						}
					}
				}
			}

			if (empty($itemIds)) {
				\CIBlockElement::SetPropertyValuesEx(
					$setId,
					Catalog::CATALOG_IBLOCK_ID,
					['LINK_REGION' => false]
				);
				return;
			}

			$allRegionsByItem = [];
			foreach ($itemIds as $itemId) {
				$obProps = CIBlockElement::GetProperty(
					Catalog::CATALOG_IBLOCK_ID,
					$itemId,
					[],
					['CODE' => 'LINK_REGION']
				);

				$itemRegions = [];
				while ($arProperty = $obProps->Fetch()) {
					if (!empty($arProperty['VALUE'])) {
						$itemRegions[] = (int)$arProperty['VALUE'];
					}
				}

				if (empty($itemRegions)) {
					\CIBlockElement::SetPropertyValuesEx(
						$setId,
						Catalog::CATALOG_IBLOCK_ID,
						['LINK_REGION' => false]
					);
					return;
				}

				$allRegionsByItem[] = array_unique($itemRegions);
			}

			if (empty($allRegionsByItem)) {
				\CIBlockElement::SetPropertyValuesEx(
					$setId,
					Catalog::CATALOG_IBLOCK_ID,
					['LINK_REGION' => false]
				);
				return;
			}

			$commonRegions = $allRegionsByItem[0];

			for ($i = 1; $i < count($allRegionsByItem); $i++) {
				$commonRegions = array_intersect($commonRegions, $allRegionsByItem[$i]);
			}

			\CIBlockElement::SetPropertyValuesEx(
				$setId,
				Catalog::CATALOG_IBLOCK_ID,
				['LINK_REGION' => !empty($commonRegions) ? array_values($commonRegions) : false]
			);
		} finally {
			self::$handlerDisallow = false;
		}
	}

	private static function updateSetsContainingProduct(int $productId): void
	{
		$sets = \CCatalogProductSet::getList(
			[],
			[
				'ITEM_ID' => $productId,
				'TYPE'    => \CCatalogProductSet::TYPE_SET,
			],
			false,
			false,
			['ID', 'OWNER_ID']
		);

		$setIds = [];
		while ($set = $sets->Fetch()) {
			if (!empty($set['OWNER_ID'])) {
				$setIds[] = (int)$set['OWNER_ID'];
			}
		}

		if (empty($setIds)) {
			return;
		}

		$setIds = array_unique($setIds);

		foreach ($setIds as $setId) {
			self::checkSetRegions($setId);
			self::checkSetItemsActivity($setId);
		}
	}

	private static function checkSetItemsActivity(int $setId): void
	{
		if (self::$handlerDisallow) {
			return;
		}

		self::$handlerDisallow = true;

		try {
			$obElement = CIBlockElement::GetByID($setId);
			if (!$arElement = $obElement->Fetch()) {
				return;
			}

			if ((int)$arElement['IBLOCK_ID'] !== Catalog::CATALOG_IBLOCK_ID) {
				return;
			}

			$product = ProductTable::getList([
				'select' => ['TYPE'],
				'filter' => ['=ID' => $setId],
				'limit'  => 1,
			])->fetch();

			if (!$product || (int)$product['TYPE'] !== ProductTable::TYPE_SET) {
				return;
			}

			$arSets = \CCatalogProductSet::getAllSetsByProduct($setId, \CCatalogProductSet::TYPE_SET);

			if (empty($arSets)) {
				return;
			}

			$itemIds = [];
			foreach ($arSets as $arSet) {
				if (!empty($arSet['ITEMS']) && is_array($arSet['ITEMS'])) {
					foreach ($arSet['ITEMS'] as $arItem) {
						$itemId = $arItem['ITEM_ID'] ?? 0;
						if ($itemId > 0) {
							$itemIds[] = $itemId;
						}
					}
				}
			}

			if (empty($itemIds)) {
				return;
			}

			$arFilter = [
				'ID'        => $itemIds,
				'ACTIVE'    => 'Y',
				'IBLOCK_ID' => Catalog::CATALOG_IBLOCK_ID,
			];

			$arActiveItems = Element::fetchList($arFilter, ['ID']);
			$activeItemIds = array_keys($arActiveItems);

			$allItemsActive = (count($itemIds) === count($activeItemIds));

			if (!$allItemsActive) {
				self::ensureElementActiveState($setId, false);
			} else {
				$obProps = CIBlockElement::GetProperty(
					Catalog::CATALOG_IBLOCK_ID,
					$setId,
					[],
					['CODE' => Catalog::CATALOG_ACTIVITY_PROPERTY]
				);

				if ($arProperty = $obProps->Fetch()) {
					$sActive = $arProperty['VALUE'];
					if ($sActive === Catalog::CATALOG_ACTIVITY_PROPERTY_SUCESS_STATUS) {
						self::ensureElementActiveState($setId, true);
					}
				}
			}
		} finally {
			self::$handlerDisallow = false;
		}
	}
}