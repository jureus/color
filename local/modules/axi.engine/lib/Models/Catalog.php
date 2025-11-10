<?php

namespace Axi\Models;

use CCurrencyLang;
use CCatalogProduct;

class Catalog
{
	public const CATALOG_IBLOCK_ID = 14;
	public const CATALOG_OFFER_IBLOCK_ID = 15;
	public const CATALOG_COLOR_REFERENCE_HLBLOCK_ID = 3;
	public const CATALOG_RATIO_PROPERTY = 'PROP_377';
	public const CATALOG_ACTIVITY_PROPERTY = 'PROP_378';
	public const CATALOG_IRREDUCIBLE_BALANCE_PROPERTY = 'PROP_379';
	public const CATALOG_ACTIVITY_PROPERTY_SUCESS_STATUS = 'Да';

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

	public static function getPrintRatioPrice($obPrice, $arResult)
	{
		$currentPrice = $obPrice->getCurrentPrice();

		if (empty($currentPrice)) {
			return false;
		}

		$ratio      = self::getProductRatio($arResult['PROPERTIES'][self::CATALOG_RATIO_PROPERTY]['VALUE']);
		$ratioPrice = $currentPrice['DISCOUNT_VALUE'] * $ratio;

		return CCurrencyLang::CurrencyFormat($ratioPrice, $currentPrice['CURRENCY']);
	}

	public static function updatePriceProperty($productId, $price): void
	{
	}
}
