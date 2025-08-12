<?php

namespace Axi\Iblock;

use Bitrix\Iblock\Component\Tools;
use CIBlockElement;

class Element
{
	public const CACHE_TTL = '1 month';

	public static function fetchList(
		$arFilter,
		$arFields = [],
		$arProperties = [],
		$arSort = ['SORT' => 'ASC', 'NAME' => 'ASC'],
		$limit = 0
	): array {
		$arRawSelect = ['ID', 'IBLOCK_ID', 'NAME'];
		$arSelect    = $arFieldsSelect = array_unique(array_merge($arRawSelect, $arFields));

		if ($arProperties) {
			foreach ($arProperties as $property) {
				$arSelect[] = "PROPERTY_{$property}";
			}
		}

		$arNav = [];
		if ($limit > 0) {
			$arNav['nTopCount'] = (int)$limit;
		}

		$obCache = new \Axi\Cache(self::CACHE_TTL, [$arSort, $arFilter, $arNav, $arSelect]);
		if (is_numeric($arFilter['IBLOCK_ID'])) {
			$obCache->addTag("iblock_id_{$arFilter['IBLOCK_ID']}");
		}

		$arResult = [];
		if ($obCache->startCache()) {
			$arSectionsMap = [];
			if (in_array('IBLOCK_SECTION_ID', $arFields) && isset($arFilter['IBLOCK_ID'])) {
				$arSectionsMap = Section::getMapForIblock($arFilter['IBLOCK_ID']);
			}

			$obResult = CIBlockElement::GetList($arSort, $arFilter, false, $arNav, $arSelect);
			while ($arItem = $obResult->GetNext(true, false)) {
				Tools::getFieldImageData(
					$arItem,
					['PREVIEW_PICTURE', 'DETAIL_PICTURE'],
					Tools::IPROPERTY_ENTITY_ELEMENT,
					'IPROPERTY_VALUES'
				);

				$arItemFields = [];
				foreach ($arFieldsSelect as $field) {
					$arItemFields[$field] = $arItem[$field];

					switch ($field) {
						case 'IBLOCK_SECTION_ID':
							$arItemFields['SECTION_NAME'] = $arSectionsMap[$arItem[$field]];
							break;
					}
				}


				if ($arProperties) {
					foreach ($arProperties as $property) {
						$obProp = \CIBlockElement::GetProperty(
							$arItem['IBLOCK_ID'],
							$arItem['ID'],
							[],
							['CODE' => $property]
						);
						while ($arProp = $obProp->GetNext()) {
							/* ENUM */
							if ($arProp['PROPERTY_TYPE'] == 'L' && !empty($arProp['VALUE_ENUM'])) {
								$arProp['VALUE'] = $arProp['VALUE_ENUM'];
							}

							/* Справочник */
							if ($arProp['PROPERTY_TYPE'] == 'S' && $arProp['USER_TYPE'] == 'directory') {
								$XML_ID          = $arProp['VALUE'];
								$userTypeSetting = unserialize($arProp['USER_TYPE_SETTINGS']);
								if (!empty($userTypeSetting['TABLE_NAME'])) {
									$hlblock = \Bitrix\Highloadblock\HighloadBlockTable::getList(
										[
											"filter" => [
												'TABLE_NAME' => $userTypeSetting['TABLE_NAME'],
											],
										]
									)->fetch();
								}
								if (isset($hlblock['ID'])) {
									$entity            = \Bitrix\Highloadblock\HighloadBlockTable::compileEntity($hlblock);
									$entity_data_class = $entity->getDataClass();
									$res               = $entity_data_class::getList(
										[
											'filter' => [
												'UF_XML_ID' => $XML_ID,
											],
										]
									);
									if ($item = $res->fetch()) {
										$arProp['VALUE'] = $item['UF_NAME'];
									}
								}
							}
							if (!empty($arProp['VALUE'])) {
								if ($arProp['MULTIPLE'] == 'Y') {
									$arItemFields[$property][] = $arProp['VALUE'];
								} else {
									$arItemFields[$property] = $arProp['VALUE'];
								}
								if ($arProp['WITH_DESCRIPTION'] == 'Y') {
									if ($arProp['MULTIPLE'] == 'Y') {
										$arItemFields["{$property}_DESCRIPTION"][] = $arProp['DESCRIPTION'];
									} else {
										$arItemFields["{$property}_DESCRIPTION"] = $arProp['DESCRIPTION'];
									}
								}
							}
						}
						;

					}
				}


				$arResult[$arItem['ID']] = $arItemFields;
			}

			$obCache->endCache($arResult);
		} else {
			$arResult = $obCache->getCacheData();
		}

		return $arResult;
	}

	private static function processSplitValue($value)
	{
		if (mb_substr_count($value, '|') > 0) {
			$arValue = explode('|', $value);
			$value   = "{$arValue[0]}<br><small>{$arValue[1]}</small>";
		}

		return $value;
	}

	public static function fetchItem($arFilter, $arFields = [], $arProperties = [], $arSort = []): array
	{
		$arResult = self::fetchList($arFilter, $arFields, $arProperties, $arSort, 1);

		return array_shift($arResult) ?: [];
	}

	public static function getCount($arFilter): int
	{
		$arItems = self::fetchList($arFilter);

		return count($arItems);
	}
}
