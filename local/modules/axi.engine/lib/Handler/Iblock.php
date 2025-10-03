<?php

namespace Axi\Handler;

use Axi\Fields;
use CIBlockElement;
use CIBlockProperty;
use CCatalogProduct;
use Axi\Highloadblock;
use Axi\Models\Catalog;
use Bitrix\Catalog\ProductTable;
use Bitrix\Catalog\MeasureRatioTable;
use Bitrix\Catalog\StoreProductTable;

class Iblock
{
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

		if ($iblockId === Catalog::CATALOG_OFFER_IBLOCK_ID) {
			self::syncOfferColor($iblockId, $elementId, $arFields);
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
					self::checkIrreducibleBalance($elementId, Catalog::CATALOG_IRREDUCIBLE_BALANCE_PROPERTY);
				}
			}

			self::syncRegionLink($elementId);
		}

		return true;
	}

	private static function syncOfferColor(int $iblockId, int $elementId, array &$arFields): void
	{
		$obProps     = CIBlockElement::GetProperty(
			$iblockId,
			$elementId,
			[],
			["CODE" => "COLOR"]
		);
		$sOfferColor = false;
		if ($arProp = $obProps->Fetch()) {
			$sOfferColor = $arProp["VALUE"];
		}

		if (!empty($sOfferColor)) {
			$arProperty = CIBlockProperty::GetList(
				[],
				[
					"IBLOCK_ID" => $iblockId,
					"CODE"      => "COLOR_REF"
				]
			)->Fetch();

			if (!empty($arProperty) && $arProperty['USER_TYPE'] === 'directory') {
				$highloadblock = Highloadblock::getInstance();

				$arFilter    = ['=UF_NAME' => $sOfferColor];
				$arSelect    = ['UF_XML_ID'];
				$arHlElement = $highloadblock->getElement(
					Catalog::CATALOG_COLOR_REFERENCE_HLBLOCK_ID,
					$arFilter,
					$arSelect
				);

				if (!empty($arHlElement['UF_XML_ID'])) {
					\CIBlockElement::SetPropertyValuesEx(
						$elementId,
						$iblockId,
						['COLOR_REF' => $arHlElement['UF_XML_ID']]
					);
				}
			}
		}
	}

	private static function syncMeasureRatio(int $elementId, string $propertyCode): void
	{
		$obProps = CIBlockElement::GetProperty(
			Catalog::CATALOG_IBLOCK_ID,
			$elementId,
			[],
			['CODE' => $propertyCode]
		);

		$measureRatio = 0;
		if ($arProperty = $obProps->Fetch()) {
			$measureRatio = str_replace(',', '.', $arProperty['VALUE']);
		}

		$currentElementRatio = MeasureRatioTable::getList([
			'filter' => [
				'=PRODUCT_ID' => $elementId
			]
		]);

		if ($arRatio = $currentElementRatio->fetch()) {
			MeasureRatioTable::update(
				$arRatio['ID'],
				['RATIO' => $measureRatio]
			);
		} else {
			MeasureRatioTable::add([
				'PRODUCT_ID' => $elementId,
				'RATIO'      => $measureRatio,
			]);
		}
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

			$arElement = CIBlockElement::GetByID($elementId)->GetNext();

			if (empty($arElement)) {
				return;
			}

			$isActive = $arElement['ACTIVE'] === 'Y';

			if ($minQuantity === null) {
				if (!$isActive) {
					self::setElementActive($elementId, true, 'N');
				}
				return;
			}

			$arProduct       = CCatalogProduct::GetByID($elementId);
			$currentQuantity = isset($arProduct['QUANTITY']) ? (int)$arProduct['QUANTITY'] : 0;

			if ($currentQuantity <= 0) {
				$offerQuantity = self::getTotalQuantityFromOffers($elementId);
				if ($offerQuantity > 0) {
					$currentQuantity = $offerQuantity;
				}
			}

			if ($currentQuantity <= 0) {
				if ($isActive) {
					self::setElementActive($elementId, false, 'Y');
				}
				return;
			}

			$newActive = $currentQuantity >= $minQuantity;

			if ($newActive !== $isActive) {
				self::setElementActive($elementId, $newActive, $isActive ? 'Y' : 'N');
			}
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
			'elementActivity.log'
		);
	}

	private static function syncRegionLink(int $elementId): void
	{
		$arProduct = \Bitrix\Catalog\ProductTable::getRow([
			'select' => ['ID', 'QUANTITY'],
			'filter' => ['=ID' => $elementId],
		]);

		$currentQuantity = (int)($arProduct['QUANTITY'] ?? 0);

		if ($currentQuantity <= 0) {
			$currentQuantity = self::getTotalQuantityFromOffers($elementId);
		}

		if ($currentQuantity <= 0) {
			return;
		}

		$storeIds = [];
		$resStore = \Bitrix\Catalog\StoreProductTable::getList([
			'select' => ['STORE_ID', 'AMOUNT'],
			'filter' => [
				'=PRODUCT_ID' => $elementId,
				'>AMOUNT'     => 0,
			],
		]);

		while ($row = $resStore->fetch()) {
			$storeIds[] = (int)$row['STORE_ID'];
		}

		if (empty($storeIds)) {
			$rsOffers = \CIBlockElement::GetList(
				[],
				['IBLOCK_ID' => Catalog::CATALOG_OFFER_IBLOCK_ID, 'PROPERTY_CML2_LINK' => $elementId],
				false,
				false,
				['ID']
			);

			while ($arOffer = $rsOffers->Fetch()) {
				$resOfferStore = \Bitrix\Catalog\StoreProductTable::getList([
					'select' => ['STORE_ID', 'AMOUNT'],
					'filter' => [
						'=PRODUCT_ID' => $arOffer['ID'],
						'>AMOUNT'     => 0,
					],
				]);
				while ($row = $resOfferStore->fetch()) {
					$storeIds[] = (int)$row['STORE_ID'];
				}
			}
		}

		if (empty($storeIds)) {
			return;
		}

		$regionIds = [];
		$resRegion = \CIBlockElement::GetList(
			[],
			[
				'IBLOCK_ID'            => 1,
				'ACTIVE'               => 'Y',
				'PROPERTY_STORES_LINK' => $storeIds,
			],
			false,
			false,
			['ID']
		);
		while ($region = $resRegion->Fetch()) {
			$regionIds[] = (int)$region['ID'];
		}

		if (empty($regionIds)) {
			return;
		}

		\CIBlockElement::SetPropertyValuesEx(
			$elementId,
			Catalog::CATALOG_IBLOCK_ID,
			['LINK_REGION' => $regionIds]
		);
	}

	private static function getTotalQuantityFromOffers(int $productId): int
	{
		$totalQuantity = 0;

		$rsOffers = \CIBlockElement::GetList(
			[],
			['IBLOCK_ID' => Catalog::CATALOG_OFFER_IBLOCK_ID, 'PROPERTY_CML2_LINK' => $productId],
			false,
			false,
			['ID']
		);

		while ($arOffer = $rsOffers->Fetch()) {
			$offerProduct = \CCatalogProduct::GetByID($arOffer['ID']);
			if ($offerProduct && isset($offerProduct['QUANTITY'])) {
				$totalQuantity += (int)$offerProduct['QUANTITY'];
			}
		}

		return $totalQuantity;
	}

	public static function OnBeforeIBlockSectionUpdate(array &$arFields): void
	{
		if ($arFields['IBLOCK_ID'] != Catalog::CATALOG_IBLOCK_ID) {
			return;
		}

		$arRenameMap = [
			'01. Срезанные цветы'    => 'Срезанные цветы',
			'02. Горшечные растения' => 'Горшечные растения',
			'05. Букеты по акции'    => 'Букеты',
			'12. Мягкие игрушки'     => 'Мягкие игрушки',
			'13. Открытки'           => 'Открытки',
		];

		if (!empty($arFields['NAME']) && !empty($arRenameMap[$arFields['NAME']])) {
			$arFields['CODE'] = Fields::translit($arRenameMap[$arFields['NAME']]);
			$arFields['NAME'] = $arRenameMap[$arFields['NAME']];
		}
	}
}