<?php

namespace Axi\Handler;

use Axi\Fields;
use Axi\Iblock\Element;
use CIBlockElement;
use CIBlockProperty;
use CCatalogProduct;
use Axi\Highloadblock;
use Axi\Models\Catalog;
use Bitrix\Catalog\MeasureRatioTable;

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

		if ($iblockId === Catalog::CATALOG_OFFER_IBLOCK_ID) {
			self::syncOfferColor($iblockId, $elementId, $arFields);
			self::syncOfferMeasureRatioFromParent($elementId);
		}

		if ($iblockId === Catalog::CATALOG_IBLOCK_ID) {
			$measureRatio = self::syncMeasureRatio($elementId, Catalog::CATALOG_RATIO_PROPERTY);
			self::syncOffersMeasureRatio($elementId, $measureRatio);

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

	private static function syncMeasureRatio(int $elementId, string $propertyCode): float
	{
		$measureRatio = self::getMeasureRatioValue($elementId, $propertyCode);
		self::upsertMeasureRatio($elementId, $measureRatio);
		return $measureRatio;
	}

	private static function syncOffersMeasureRatio(int $productId, float $measureRatio): void
	{
		$arOffers = Element::fetchList(
			[
				'IBLOCK_ID'           => Catalog::CATALOG_OFFER_IBLOCK_ID,
				'=PROPERTY_CML2_LINK' => $productId,
			],
			['ID']
		);

		foreach ($arOffers as $arOffer) {
			if (empty($arOffer['ID'])) {
				continue;
			}

			self::upsertMeasureRatio($arOffer['ID'], $measureRatio);
		}
	}

	private static function syncOfferMeasureRatioFromParent(int $offerId): void
	{
		$productId = self::getProductIdByOffer($offerId);

		if (!$productId) {
			return;
		}

		$measureRatio = self::getMeasureRatioValue($productId, Catalog::CATALOG_RATIO_PROPERTY);

		self::upsertMeasureRatio($offerId, $measureRatio);
	}

	private static function getMeasureRatioValue(int $elementId, string $propertyCode): float
	{
		$obProps = CIBlockElement::GetProperty(
			Catalog::CATALOG_IBLOCK_ID,
			$elementId,
			[],
			['CODE' => $propertyCode]
		);

		$measureRatio = 0.0;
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

	private static function getProductIdByOffer(int $offerId): ?int
	{
		$arProperty = CIBlockElement::GetProperty(
			Catalog::CATALOG_OFFER_IBLOCK_ID,
			$offerId,
			[],
			['CODE' => 'CML2_LINK']
		)->Fetch();

		if (empty($arProperty['VALUE'])) {
			return null;
		}

		return (int)$arProperty['VALUE'];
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
			self::LOG_ELEMENT_ACTIVITY
		);
	}

	private static function getTotalQuantityFromOffers(int $productId): int
	{
		$totalQuantity = 0;

		$arOffers = Element::fetchList(
			[
				'IBLOCK_ID'           => Catalog::CATALOG_OFFER_IBLOCK_ID,
				'=PROPERTY_CML2_LINK' => $productId,
			],
			['ID']
		);

		foreach ($arOffers as $arOffer) {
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
			'05. Букеты'             => 'Букеты',
			'12. Мягкие игрушки'     => 'Мягкие игрушки',
			'13. Открытки'           => 'Открытки',
		];

		if (!empty($arFields['NAME']) && !empty($arRenameMap[$arFields['NAME']])) {
			$arFields['CODE'] = Fields::translit($arRenameMap[$arFields['NAME']]);
			$arFields['NAME'] = $arRenameMap[$arFields['NAME']];
		}
	}
}