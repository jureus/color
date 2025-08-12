<?php

namespace Axi\Iblock;

use Bitrix\Iblock\SectionTable;
use CIBlockSection;

class Section
{
	public const CACHE_TTL = '1 month';

	public static function getMapForIblock($iblockId): array
	{
		$arSections = SectionTable::getList([
			'filter' => ['IBLOCK_ID' => $iblockId],
			'select' => ['ID', 'NAME'],
		])->fetchAll();

		return array_column($arSections, 'NAME', 'ID');
	}

	public static function fetchList(
		$arFilter,
		$arFields = [],
		$arSort = ['SORT' => 'ASC', 'NAME' => 'ASC']
	): array {
		$arRawSelect = ['ID', 'IBLOCK_ID', 'NAME'];
		$arSelect    = array_unique(array_merge($arRawSelect, $arFields));

		$obCache = new \Axi\Cache(self::CACHE_TTL, [$arSort, $arFilter, $arSelect]);
		if (is_numeric($arFilter['IBLOCK_ID'])) {
			$obCache->addTag("iblock_id_{$arFilter['IBLOCK_ID']}");
		}

		$arResult = [];
		if ($obCache->startCache()) {
			$obResult = CIBlockSection::GetList($arSort, $arFilter, false, $arSelect);
			while ($arItem = $obResult->GetNext(true, false)) {
				$arItemFields = [];
				foreach ($arSelect as $field) {
					$arItemFields[$field] = $arItem[$field];
				}

				$arResult[$arItem['ID']] = $arItemFields;
			}

			$obCache->endCache($arResult);
		} else {
			$arResult = $obCache->getCacheData();
		}

		return $arResult;
	}

	public static function getCategoriesPath($categoryId): array
	{
		$nav      = CIBlockSection::GetNavChain(false, $categoryId);
		$arResult = [];
		while ($arSectionPath = $nav->GetNext()) {
			$arResult[] = (int)$arSectionPath['ID'];
		}
		$arResult[] = (int)$categoryId;

		return array_unique($arResult);
	}
}
