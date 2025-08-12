<?php

namespace Axi\Models;

use Bitrix\Sale\BasketItemBase;
use Bitrix\Sale\BasketPropertyItem;

class Basket
{
	/** @var \Bitrix\Sale\BasketBase[] */
	private static array $arBasket = [];

	public static function getBasketKey(\Bitrix\Sale\BasketBase $basket): string
	{
		return $basket->getFUserId(true) . '_' . $basket->getSiteId();
	}

	public static function saveBasket(\Bitrix\Sale\BasketBase $basket): void
	{
		if ($basket->getOrderId()) {
			return;
		}

		$basketKey = self::getBasketKey($basket);

		if (!empty(self::$arBasket[$basketKey])) {
			return;
		}

		$actualBasket = \Bitrix\Sale\Basket::loadItemsForFUser(
			$basket->getFUserId(true),
			$basket->getSiteId()
		);
		foreach ($actualBasket->getBasketItems() as $basketItem) {
			$basketItem->getPropertyCollection();
		}
		$actualBasket->rewind();

		self::$arBasket[$basketKey] = $actualBasket;
	}

	public static function getSavedBasket($basket): ?\Bitrix\Sale\BasketBase
	{
		$basketKey = self::getBasketKey($basket);

		if (empty(self::$arBasket[$basketKey])) {
			return null;
		}

		return self::$arBasket[$basketKey];
	}

	public static function getProperty(BasketItemBase $basketItem, $propertyCode): ?BasketPropertyItem
	{
		foreach ($basketItem->getPropertyCollection() as $property) {
			/** @var \Bitrix\Sale\BasketPropertyItem $property */
			if ($property->getField('CODE') == $propertyCode) {
				return $property;
			}
		}

		return null;
	}

	public static function getPropertyValue(BasketItemBase $basketItem, $propertyCode): ?string
	{
		$property = self::getProperty($basketItem, $propertyCode);
		if ($property instanceof BasketPropertyItem) {
			return $property->getField('VALUE');
		}

		return null;
	}
}
