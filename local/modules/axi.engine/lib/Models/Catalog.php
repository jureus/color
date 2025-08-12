<?php

namespace Axi\Models;

use CCatalogProduct;

class Catalog
{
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
