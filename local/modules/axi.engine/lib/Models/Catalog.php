<?php

namespace Axi\Models;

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

	public static function updatePriceProperty($productId, $price): void
	{
	}
}
