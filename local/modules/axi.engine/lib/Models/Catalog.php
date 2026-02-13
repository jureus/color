<?php

namespace Axi\Models;

use CCurrencyLang;
use CCatalogProduct;
use Bitrix\Main\Loader;
use CPremier as Solution;
use Bitrix\Catalog\GroupTable;
use Bitrix\Catalog\ProductTable;
use Bitrix\Main\Config\Option;
use Aspro\Premier\Product\Common;
use Aspro\Premier\Product\Quantity;
use Axi\Regionality;
use Axi\Iblock\Element;

class Catalog
{
	public const CATALOG_IBLOCK_ID = 14;
	public const CATALOG_OFFER_IBLOCK_ID = 15;
	public const CATALOG_COLOR_REFERENCE_HLBLOCK_ID = 3;
	public const CATALOG_RATIO_PROPERTY = 'PROP_377';
	public const CATALOG_ACTIVITY_PROPERTY = 'PROP_378';
	public const CATALOG_IRREDUCIBLE_BALANCE_PROPERTY = 'PROP_379';
	public const CATALOG_ACTIVITY_PROPERTY_SUCESS_STATUS = 'Да';
	public const MC_STORE_ID_TOLYATTI = '6ba3c0c9-c1c3-11ed-0a80-0753000060e8';
	public const MC_STORE_ID_KOSIGINA = 'bb15ed2d-579a-11ee-0a80-1135000bc315';
	public const MC_STORE_ID_OBNORSKOGO = 'c85af7a9-c1c6-11ed-0a80-08fe000093bc';
	public const CATALOG_BOUQUET_SECTION_IDS = [230, 283];

	public static function getProductPrice($productID, $qty = 1)
	{
		global $USER;
		$arPrice = CCatalogProduct::GetOptimalPrice($productID, $qty, $USER->GetUserGroupArray(), 'N');
		if (!$arPrice || count($arPrice) <= 0) {
			if ($nearestQuantity =
				CCatalogProduct::GetNearestQuantityPrice($productID, $qty, $USER->GetUserGroupArray())
			) {
				$qty     = $nearestQuantity;
				$arPrice = CCatalogProduct::GetOptimalPrice($productID, $qty, $USER->GetUserGroupArray(), 'N');
			}
		}

		return $arPrice['DISCOUNT_PRICE'];
	}

	public static function getProductRatio($ratio = 1)
	{
		if ($ratio === '') {
			$ratio = 1;
		}

		return str_replace(',', '.', $ratio);
	}

	public static function getMatrixPricesForRatio($obPrice): array
	{
		$arMatrixPrices = $obPrice->getMatrixPrices();
		if (empty($arMatrixPrices['MATRIX']) || empty($arMatrixPrices['COLS']) || empty($arMatrixPrices['ROWS'])) {
			return [];
		}

		$idQuantityRow     = array_key_first($arMatrixPrices['ROWS']);
		$idBasePriceColumn = false;
		$idOldPriceColumn  = false;

		foreach ($arMatrixPrices['COLS'] as $idColumn => $arPriceTypeInfo) {
			if (empty($arMatrixPrices['MATRIX'][$idColumn][$idQuantityRow])) {
				continue;
			}

			if (!empty($arPriceTypeInfo['BASE']) && $arPriceTypeInfo['BASE'] === 'Y') {
				$idBasePriceColumn = $idColumn;
			} else {
				$idOldPriceColumn = $idColumn;
			}
		}

		if ($idBasePriceColumn === false) {
			$idBasePriceColumn = array_key_first($arMatrixPrices['MATRIX']);
		}

		$arBasePriceRow = $arMatrixPrices['MATRIX'][$idBasePriceColumn][$idQuantityRow] ?? [];
		$arOldPriceRow  = ($idOldPriceColumn !== false && !empty($arMatrixPrices['MATRIX'][$idOldPriceColumn][$idQuantityRow]))
			? $arMatrixPrices['MATRIX'][$idOldPriceColumn][$idQuantityRow]
			: [];

		return [
			'BASE'     => $arBasePriceRow,
			'OLD'      => $arOldPriceRow,
			'CURRENCY' => $arBasePriceRow['CURRENCY'] ?? 'RUB',
		];
	}

	public static function getItemPricesRowForRatio($obPrice): array
	{
		$arItemPrices = $obPrice->getItemPrices();

		if (empty($arItemPrices) || !is_array($arItemPrices)) {
			return [];
		}

		$arFirstRow = reset($arItemPrices);

		return is_array($arFirstRow) ? $arFirstRow : [];
	}

	public static function getPrintRatioPrice($obPrice, $arResult)
	{
		$arMatrixData = self::getMatrixPricesForRatio($obPrice);
		if (!empty($arMatrixData['BASE'])) {
			$ratio = self::getProductRatio($arResult['PROPERTIES'][self::CATALOG_RATIO_PROPERTY]['VALUE']);
			$price = ($arMatrixData['BASE']['DISCOUNT_PRICE'] ?? $arMatrixData['BASE']['PRICE'] ?? 0);
			if ($price > 0) {
				return CCurrencyLang::CurrencyFormat($price * $ratio, $arMatrixData['CURRENCY']);
			}
		}

		$arPriceRow = self::getItemPricesRowForRatio($obPrice);
		if (!empty($arPriceRow)) {
			if (!empty($arPriceRow['PRINT_RATIO_PRICE'])) {
				return $arPriceRow['PRINT_RATIO_PRICE'];
			}
			$ratio = self::getProductRatio($arResult['PROPERTIES'][self::CATALOG_RATIO_PROPERTY]['VALUE']);
			$price = $arPriceRow['PRICE'] ?? ($arPriceRow['DISCOUNT_VALUE'] ?? 0);
			if ($price > 0) {
				return CCurrencyLang::CurrencyFormat($price * $ratio, $arPriceRow['CURRENCY'] ?? 'RUB');
			}
		}

		$arCurrentPrice = $obPrice->getCurrentPrice();

		if (empty($arCurrentPrice)) {
			return false;
		}

		$ratio      = self::getProductRatio($arResult['PROPERTIES'][self::CATALOG_RATIO_PROPERTY]['VALUE']);
		$ratioPrice = $arCurrentPrice['DISCOUNT_VALUE'] * $ratio;

		return CCurrencyLang::CurrencyFormat($ratioPrice, $arCurrentPrice['CURRENCY']);
	}

	public static function getPrintRatioPriceOld($obPrice, $arResult)
	{
		$arMatrixData = self::getMatrixPricesForRatio($obPrice);
		if (!empty($arMatrixData['OLD'])) {
			$ratio = self::getProductRatio($arResult['PROPERTIES'][self::CATALOG_RATIO_PROPERTY]['VALUE']);
			$price = ($arMatrixData['OLD']['PRICE'] ?? $arMatrixData['old']['DISCOUNT_PRICE'] ?? 0);
			if ($price > 0) {
				return CCurrencyLang::CurrencyFormat($price * $ratio, $arMatrixData['CURRENCY']);
			}
		}

		$arPriceRow = self::getItemPricesRowForRatio($obPrice);
		if (!empty($arPriceRow)) {
			$basePrice = $arPriceRow['BASE_PRICE'] ?? 0;
			$price     = $arPriceRow['PRICE'] ?? $arPriceRow['DISCOUNT_VALUE'] ?? 0;

			if ($basePrice > $price) {
				if (!empty($arPriceRow['PRINT_RATIO_BASE_PRICE'])) {
					return $arPriceRow['PRINT_RATIO_BASE_PRICE'];
				}
				$ratio = self::getProductRatio($arResult['PROPERTIES'][self::CATALOG_RATIO_PROPERTY]['VALUE']);
				return CCurrencyLang::CurrencyFormat($basePrice * $ratio, $arPriceRow['CURRENCY'] ?? 'RUB');
			}
			return false;
		}

		$arCurrentPrice = $obPrice->getCurrentPrice();

		if (empty($arCurrentPrice) || !isset($arCurrentPrice['VALUE'], $arCurrentPrice['DISCOUNT_VALUE'])) {
			return false;
		}

		$valueOld = (float)$arCurrentPrice['VALUE'];
		$valueNew = (float)$arCurrentPrice['DISCOUNT_VALUE'];

		if ($valueOld <= $valueNew) {
			return false;
		}

		$ratio         = self::getProductRatio($arResult['PROPERTIES'][self::CATALOG_RATIO_PROPERTY]['VALUE']);
		$ratioPriceOld = $valueOld * $ratio;

		return CCurrencyLang::CurrencyFormat($ratioPriceOld, $arCurrentPrice['CURRENCY']);
	}

	public static function getPriceTypeName($priceTypeId): string
	{
		if (empty($priceTypeId)) {
			return '';
		}

		static $cache = [];
		$key = $priceTypeId;
		if (!array_key_exists($key, $cache)) {
			$price = GroupTable::getList([
				'select' => [
					'ID',
					'NAME_LANG' => 'CURRENT_LANG.NAME'
				],
				'filter' => [
					'ID' => $priceTypeId
				],
				'limit'  => 1,
			])->fetch();

			$cache[$key] = $price && !empty($price['NAME_LANG']) ? (string)$price['NAME_LANG'] : '';
		}

		return $cache[$key];
	}

	public static function getStatus(
		$arOptions = ['ITEM' => [], 'PARAMS' => [], 'TOTAL_COUNT' => 0, 'MEASURE_ID' => false, 'IS_DETAIL' => false]
	): array {
		return self::getStatusFromCatalog($arOptions);
	}

	public static function getStatusFromCatalog(
		$arOptions = ['ITEM' => [], 'PARAMS' => [], 'TOTAL_COUNT' => 0, 'MEASURE_ID' => false, 'IS_DETAIL' => false]
	): array {
		static $arQuantityOptions;

		$arItem = $arOptions['ITEM'];

		if (!isset($arQuantityOptions)) {
			$arQuantityOptions = [
				'EXPRESSION_FOR_EXISTS'                   => Option::get(
					Solution::moduleID,
					'EXPRESSION_FOR_EXISTS',
					GetMessage('EXPRESSION_FOR_EXISTS_DEFAULT'),
					SITE_ID
				),
				'EXPRESSION_FOR_NOTEXISTS'                => Option::get(
					Solution::moduleID,
					'EXPRESSION_FOR_NOTEXISTS',
					GetMessage('EXPRESSION_FOR_NOTEXISTS_DEFAULT'),
					SITE_ID
				),
				'EXPRESSION_FOR_OUT_OF_PRODUCTION_STATUS' => Option::get(
					Solution::moduleID,
					'EXPRESSION_FOR_OUT_OF_PRODUCTION_STATUS',
					GetMessage('EXPRESSION_FOR_OUT_OF_PRODUCTION_STATUS_DEFAULT'),
					SITE_ID
				),
				'EXPRESSION_FOR_MIN'                      => Option::get(
					Solution::moduleID,
					'EXPRESSION_FOR_MIN',
					GetMessage('EXPRESSION_FOR_MIN_DEFAULT'),
					SITE_ID
				),
				'EXPRESSION_FOR_MID'                      => Option::get(
					Solution::moduleID,
					'EXPRESSION_FOR_MID',
					GetMessage('EXPRESSION_FOR_MID_DEFAULT'),
					SITE_ID
				),
				'EXPRESSION_FOR_MAX'                      => Option::get(
					Solution::moduleID,
					'EXPRESSION_FOR_MAX',
					GetMessage('EXPRESSION_FOR_MAX_DEFAULT'),
					SITE_ID
				),
				'MAX_AMOUNT'                              => Option::get(
					Solution::moduleID,
					'MAX_AMOUNT',
					'10',
					SITE_ID
				),
				'MIN_AMOUNT'                              => Option::get(
					Solution::moduleID,
					'MIN_AMOUNT',
					'2',
					SITE_ID
				),
			];
		}

		$status = $statusCode = '';

		if ($arItem['PRODUCT_ANALOG']) {
			if (!$arOptions['IS_DETAIL']) {
				$status     = $arQuantityOptions['EXPRESSION_FOR_OUT_OF_PRODUCTION_STATUS'];
				$statusCode = Quantity::statusCode['outstock'];
			}
		} elseif (Quantity::canShow()) {
			$totalCount = $arOptions['TOTAL_COUNT'];
			$statusCode = $totalCount > 0 ? Quantity::statusCode['instock'] : Quantity::statusCode['outstock'];
			$status     = $totalCount > 0 ? $arQuantityOptions['EXPRESSION_FOR_EXISTS'] : $arQuantityOptions['EXPRESSION_FOR_NOTEXISTS'];

			if ($totalCount > 0 && Quantity::canShowCount()) {
				if (Quantity::useWordExpression()) {
					if ($totalCount > $arQuantityOptions['MAX_AMOUNT']) {
						$status = $arQuantityOptions['EXPRESSION_FOR_MAX'];
					} elseif ($totalCount < $arQuantityOptions['MIN_AMOUNT'] && $totalCount > 0) {
						$status = $arQuantityOptions['EXPRESSION_FOR_MIN'];
					} else {
						$status = $arQuantityOptions['EXPRESSION_FOR_MID'];
					}
				} else {
					$status .= ': ' . $totalCount;

					if ($measureId = $arItem['PRODUCT']['MEASURE'] ?? $arItem['CATALOG_MEASURE'] ?? false) {
						$status .= ' ' . ltrim(Common::showMeasure(Common::getMeasureById($measureId)), '/');
					}
				}
			}

			if (
				$arOptions['IS_DETAIL']
				&& $arOptions['PARAMS']['CATALOG_SHOW_AMOUNT_STORES'] !== 'N'
			) {
				$arAllowedStoreIds = [];

				if (!empty($arItem['ID']) && !empty($arItem['IBLOCK_ID'])) {
					$arRegionIds  = [];
					$rsPropRegion = \CIBlockElement::GetProperty(
						$arItem['IBLOCK_ID'],
						$arItem['ID'],
						['CODE' => 'LINK_REGION']
					);
					while ($arPropRegion = $rsPropRegion->Fetch()) {
						if (!empty($arPropRegion['VALUE'])) {
							$arRegionIds[] = $arPropRegion['VALUE'];
						}
					}

					if (!empty($arRegionIds)) {
						$arFilter = [
							'IBLOCK_ID' => Regionality::REGIONALITY_IBLOCK_ID,
							'ACTIVE'    => 'Y',
							'ID'        => $arRegionIds,
						];

						$arRegions = Element::fetchList($arFilter, [], ['STORES_LINK']);

						foreach ($arRegions as $arRegion) {
							if (!empty($arRegion['STORES_LINK'])) {
								$regionStores = is_array($arRegion['STORES_LINK'])
									? $arRegion['STORES_LINK']
									: [$arRegion['STORES_LINK']];
								foreach ($regionStores as $storeId) {
									$arAllowedStoreIds[] = (int)$storeId;
								}
							}
						}

						$arAllowedStoreIds = array_unique($arAllowedStoreIds);

						if (!empty($arAllowedStoreIds)) {
							$arStores = $arAllowedStoreIds;
						} else {
							$arStores = [];
						}
					}
				}

				$isSet    = self::isSetProduct($arItem);
				$setItems = $isSet ? self::getSetItemsData($arItem['ID']) : [];

				$dataAmount = [
					'ID'     => $arItem['ID'],
					'STORES' => $arStores,
					'PARAMS' => [
						'SHOW_EMPTY'   => $arOptions['PARAMS']['SHOW_EMPTY_STORE'],
						'SHOW_GENERAL' => $arOptions['PARAMS']['SHOW_GENERAL_STORE_INFORMATION'],
						'USE_MIN'      => $arOptions['PARAMS']['USE_MIN_AMOUNT'],
						'MIN'          => $arOptions['PARAMS']['MIN_AMOUNT'],
						'FIELDS'       => array_diff((array)$arOptions['PARAMS']['FIELDS'], [], ['']),
						'USER_FIELDS'  => array_diff((array)$arOptions['PARAMS']['USER_FIELDS'], [], ['']),
						'PATH'         => urlencode($arOptions['PARAMS']['STORE_PATH']),
						'TITLE'        => $arOptions['PARAMS']['MAIN_TITLE'],
						'FILTER'       => $arOptions['PARAMS']['STORES_FILTER'],
						'ORDER'        => $arOptions['PARAMS']['STORES_FILTER_ORDER'],
					],
				];

				if ($isSet && !empty($setItems)) {
					$dataAmount['IS_SET']    = 'Y';
					$dataAmount['SET_ITEMS'] = $setItems;
				}

				$dataAmount = $GLOBALS['APPLICATION']->ConvertCharsetArray($dataAmount, SITE_CHARSET, 'UTF-8');
				$dataAmount = json_encode($dataAmount);
				$dataAmount = htmlspecialcharsbx($dataAmount);

				$bUseStore = $arOptions['PARAMS']['USE_STORE'] === 'Y';

				$status .= ' <span><span class="status-amount--stores link-opacity-color link-opacity-color--hover' . ($bUseStore ? ' dotted animate-load color_dark' : '') . '"' . ($bUseStore ? ' data-event="jqm" data-name="stores" data-param-form_id="stores"' : '') . ' data-param-amount="' . $dataAmount . '"></span></span>';
			}
		}

		return [
			'NAME' => $status,
			'CODE' => $statusCode,
		];
	}

	public static function updatePriceProperty($productId, $price): void
	{
	}

	private static function isSetProduct(array $arItem): bool
	{
		$productType = $arItem['PRODUCT']['TYPE'] ?? null;

		if ($productType === null && !empty($arItem['ID'])) {
			$product = ProductTable::getRow([
				'select' => ['TYPE'],
				'filter' => ['=ID' => (int)$arItem['ID']],
			]);
			$productType = $product['TYPE'] ?? null;
		}

		return (int)$productType === ProductTable::TYPE_SET;
	}

	private static function getSetItemsData(int $productId): array
	{
		static $cache = [];

		if (isset($cache[$productId])) {
			return $cache[$productId];
		}

		$result = [];
		$arSets = \CCatalogProductSet::getAllSetsByProduct($productId, \CCatalogProductSet::TYPE_SET);
		if (!empty($arSets)) {
			$arSet = reset($arSets);
			if (!empty($arSet['ITEMS']) && is_array($arSet['ITEMS'])) {
				foreach ($arSet['ITEMS'] as $item) {
					$itemId = $item['ITEM_ID'] ?? 0;
					if ($itemId <= 0) {
						continue;
					}
					$quantity = $item['QUANTITY'] ?? 1;
					$result[] = [
						'ID'       => $itemId,
						'QUANTITY' => $quantity > 0 ? $quantity : 1,
					];
				}
			}
		}

		return $cache[$productId] = $result;
	}
}
