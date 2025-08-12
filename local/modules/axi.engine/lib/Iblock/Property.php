<?php

namespace Axi\Iblock;

use Bitrix\Iblock\PropertyEnumerationTable;
use Bitrix\Iblock\PropertyTable;
use CIBlockProperty;
use Exception;

class Property
{
	public static function createBulk(array $arProperties, int $iblockId): void
	{
		foreach ($arProperties as $arProperty) {
			$arProperty['IBLOCK_ID'] = $iblockId;
			self::create($arProperty);
		}
	}

	/**
	 * @param array $arProperty
	 *
	 * @throws \Exception
	 * @see https://dev.1c-bitrix.ru/api_help/iblock/classes/ciblockproperty/add.php
	 * @see https://dev.1c-bitrix.ru/api_help/iblock/fields.php#fproperty
	 */
	public static function create(array $arProperty): void
	{
		$ibp    = new CIBlockProperty();
		$propId = $ibp->Add($arProperty);

		if (!$propId) {
			throw new Exception($ibp->LAST_ERROR);
		}
	}

	public static function fetchItem($iblockId, $propertyId = ""): array
	{
		$arResult = self::fetchList($iblockId, $propertyId);

		return array_shift($arResult) ?: [];
	}

	public static function fetchList($iblockId, $propertyId = ""): array
	{
		$arFilter = ['IBLOCK_ID' => $iblockId];
		if ($propertyId) {
			if (!empty(intval($propertyId))) {
				$arFilter["ID"] = $propertyId;
			} else {
				$arFilter["CODE"] = $propertyId;
			}
		}
		$select = ['ID', 'NAME', 'CODE', 'PROPERTY_TYPE', 'MULTIPLE'];

		$arList = PropertyTable::getList(
			[
				'filter' => $arFilter,
				'select' => $select,
				'order'  => ['SORT' => 'ASC'],
			]
		)->fetchAll();

		$arResult = [];
		foreach ($arList as $arItem) {
			$arResult[$arItem['ID']] = $arItem;
		}

		return $arResult;
	}

	public static function fetchEnum($propertyId, $id): array
	{
		$arFilter = ['PROPERTY_ID' => $propertyId];
		if (!empty(intval($id))) {
			$arFilter["ID"] = $id;
		} else {
			$arFilter["XML_ID"] = $id;
		}

		return PropertyEnumerationTable::getList([
			'filter' => $arFilter,
			'select' => ['ID', 'XML_ID', 'VALUE'],
		])->fetch() ?: [];
	}

	public static function fetchEnumList($propertyId): array
	{
		return PropertyEnumerationTable::getList([
			'filter' => ['PROPERTY_ID' => $propertyId],
			'select' => ['ID', 'XML_ID', 'VALUE'],
			'order'  => ['SORT' => 'ASC'],
		])->fetchAll();
	}

	public static function getFeatureListPageShow(): array
	{
		return [
			'IS_ENABLED' => 'Y',
			'MODULE_ID'  => 'iblock',
			'FEATURE_ID' => 'LIST_PAGE_SHOW',
		];
	}

	public static function getFeatureDetailPageShow(): array
	{
		return [
			'IS_ENABLED' => 'Y',
			'MODULE_ID'  => 'iblock',
			'FEATURE_ID' => 'DETAIL_PAGE_SHOW',
		];
	}
}