<?php

namespace Axi\Models;

use Bitrix\Sale\PropertyValueBase;

class Order
{
	public static function getProperty(\Bitrix\Sale\Order $obOrder, $propertyCode): ?PropertyValueBase
	{
		/** @var PropertyValueBase $obProperty */
		foreach ($obOrder->getPropertyCollection() as $obProperty) {
			if ($obProperty->getField('CODE') == $propertyCode) {
				return $obProperty;
			}
		}

		return null;
	}

	public static function getPropertyValue(\Bitrix\Sale\Order $obOrder, $propertyCode): ?string
	{
		$obProperty = self::getProperty($obOrder, $propertyCode);
		if ($obProperty instanceof PropertyValueBase) {
			return $obProperty->getValue();
		}

		return null;
	}
}
