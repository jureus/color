<?php

namespace Axi\Iblock;

use CFile;

class Event
{
	public static array $arProperties = [];
	public static array $values = [];

	public static function setPropertyValue(&$arFields, $propertyCode, $value, $onlyIfEmpty = true): bool
	{
		$iblockId = $arFields['IBLOCK_ID'];

		if (!isset($arFields["PROPERTY_VALUES"][$propertyCode])) {
			$arProperty = self::getProperty($iblockId, $propertyCode);
			$propertyId = $arProperty["ID"];
		} else {
			$propertyId = $propertyCode;
		}

		if (!isset($arFields["PROPERTY_VALUES"][$propertyId])) {
			return false;
		}

		if (empty($arFields["PROPERTY_VALUES"][$propertyId])) {
			$target = &$arFields["PROPERTY_VALUES"][$propertyId];
		} elseif (isset($arFields["PROPERTY_VALUES"][$propertyId]['VALUE'])) {
			$target = &$arFields["PROPERTY_VALUES"][$propertyId]['VALUE'];
		} elseif (is_array($arFields["PROPERTY_VALUES"][$propertyId])) {
			reset($arFields["PROPERTY_VALUES"][$propertyId]);
			$key = key($arFields["PROPERTY_VALUES"][$propertyId]);
			if (!isset($arFields["PROPERTY_VALUES"][$propertyId][$key])) {
				return false;
			}
			$target = &$arFields["PROPERTY_VALUES"][$propertyId][$key]['VALUE'];
		}

		if (empty($target) || $onlyIfEmpty !== true) {
			$target = $value;
		}

		return true;
	}

	public static function getProperty($iblockId, $propertyCode)
	{
		if (isset(self::$arProperties[$iblockId][$propertyCode])) {
			$arProperty = self::$arProperties[$iblockId][$propertyCode];
		} else {
			$arProperty = Property::fetchItem($iblockId, $propertyCode);

			self::$arProperties[$iblockId][$propertyCode] = $arProperty;
		}

		return $arProperty;
	}

	public static function detectChanges(array $arEventFields, array $arOldValues, array $arFieldsToDetect): array
	{
		$iblockId     = $arEventFields['IBLOCK_ID'];
		$arProperties = Property::fetchList($iblockId);
		foreach ($arProperties as $arProperty) {
			self::$arProperties[$iblockId][$arProperty['CODE']] = $arProperty;
		}

		$arDiff = [];
		foreach ($arFieldsToDetect as $field) {
			$oldValue = $arOldValues[$field];
			$newValue = self::getPropertyValue($arEventFields, $field);

			if ($oldValue != $newValue) {
				$arDiff[] = self::getProperty($iblockId, $field)['NAME'];
			}
		}

		return $arDiff;
	}

	public static function getPropertyValue($arFields, $propertyCode)
	{
		$iblockId = $arFields['IBLOCK_ID'];

		if (isset(self::$values[$iblockId][$propertyCode])) {
			return self::$values[$iblockId][$propertyCode];
		}

		if (isset($arFields["PROPERTY_VALUES"][$propertyCode])) {
			self::$values[$iblockId][$propertyCode] = $arFields["PROPERTY_VALUES"][$propertyCode];

			return $arFields["PROPERTY_VALUES"][$propertyCode];
		}

		$arProperty = self::getProperty($iblockId, $propertyCode);
		$propertyId = $arProperty["ID"];

		if (!isset($arFields["PROPERTY_VALUES"][$propertyId])) {
			return null;
		}

		$target = $arFields["PROPERTY_VALUES"][$propertyId];
		if (is_array($target)) {
			reset($arFields["PROPERTY_VALUES"][$propertyId]);
			$key   = key($arFields["PROPERTY_VALUES"][$propertyId]);
			$value = $arFields["PROPERTY_VALUES"][$propertyId][$key]["VALUE"];
		} else {
			$value = $target;
		}

		self::$values[$iblockId][$propertyCode] = $value;

		return $value;
	}

	public static function getPicturePath($arPicture): string
	{
		if (!empty($arPicture['tmp_name'])) {
			return $arPicture['tmp_name'];
		}

		if (isset($arPicture['del']) && $arPicture['del'] == 'Y') {
			return "";
		}

		return CFile::GetPath($arPicture['old_file']);
	}
}