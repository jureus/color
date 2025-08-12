<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Loader,
	Bitrix\main\Localization\Loc;

/** @var array $arCurrentValues */

if (!Loader::includeModule('iblock')) {
	return;
}

$arTypesEx = CIBlockParameters::GetIBlockTypes(['-' => ' ']);

$arIBlocks = [];
$db_iblock = CIBlock::GetList(
	['SORT' => 'ASC'],
	[
		'SITE_ID' => $_REQUEST['site'], 
		'TYPE' => ($arCurrentValues['IBLOCK_TYPE'] != '-' ? $arCurrentValues['IBLOCK_TYPE'] : '')
	]
);
while ($arRes = $db_iblock->Fetch()) {
	$arIBlocks[$arRes['ID']] = $arRes['NAME'];
}

$arSorts = [
	'ASC' => Loc::getMessage('T_IBLOCK_DESC_ASC'),
	'DESC' => Loc::getMessage('T_IBLOCK_DESC_DESC'),
];
$arSortFields = [
	'ID' => Loc::getMessage('T_IBLOCK_DESC_FID'),
	'NAME' => Loc::getMessage('T_IBLOCK_DESC_FNAME'),
	'ACTIVE_FROM' => Loc::getMessage('T_IBLOCK_DESC_FACT'),
	'SORT' => Loc::getMessage('T_IBLOCK_DESC_FSORT'),
	'TIMESTAMP_X' => Loc::getMessage('T_IBLOCK_DESC_FTSAMP'),
];

$arProperty_LNS = [];
$rsProp = CIBlockProperty::GetList(
	[
		'sort' => 'asc',
		'name' => 'asc',
	],
	[
		'ACTIVE' => 'Y',
		'IBLOCK_ID' => (isset($arCurrentValues['IBLOCK_ID']) ? $arCurrentValues['IBLOCK_ID'] : $arCurrentValues['ID']),
	]
);
while ($arr = $rsProp->Fetch()) {
	$arProperty[$arr['CODE']] = '['.$arr['CODE'].'] '.$arr['NAME'];
	if (in_array($arr['PROPERTY_TYPE'], ['L', 'N', 'S'])) {
		$arProperty_LNS[$arr['CODE']] = '['.$arr['CODE'].'] '.$arr['NAME'];
	}
}

$arTypes = [];
if ($arCurrentValues['TYPE_BANNERS_IBLOCK_ID']) {
	$rsTypes = CIBlockElement::GetList(
		[],
		[
			'IBLOCK_ID' => $arCurrentValues['TYPE_BANNERS_IBLOCK_ID'],
			'ACTIVE' => 'Y',
		],
		false,
		false,
		[
			'ID', 'IBLOCK_ID', 'NAME', 'CODE',
		]
	);
	while ($arr = $rsTypes->Fetch()) {
		$arTypes[$arr['CODE']] = '['.$arr['CODE'].'] '.$arr['NAME'];
	}
}

if ($_REQUEST['src_site']) {
	$catalogIblockID = \Bitrix\Main\Config\Option::get('aspro.premier', 'CATALOG_IBLOCK_ID', '', $_REQUEST['src_site']);
	if ($catalogIblockID) {
		$arProperty_N = [];
		$arProperty_X = [];
		$arProperty_S = [];

		if (0 < intval($arCurrentValues['IBLOCK_ID'])) {
			$rsProp = CIBlockProperty::GetList(
				[
					'sort' => 'asc',
					'name' => 'asc',
				],
				[
					'IBLOCK_ID' => $catalogIblockID,
					'ACTIVE' => 'Y',
				]
			);
			while ($arr = $rsProp->Fetch()) {
				if ($arr['PROPERTY_TYPE'] != 'F') {
					$arProperty[$arr['CODE']] = '['.$arr['CODE'].'] '.$arr['NAME'];
				}

				if ($arr['PROPERTY_TYPE'] == 'N') {
					$arProperty_N[$arr['CODE']] = '['.$arr['CODE'].'] '.$arr['NAME'];
				}

				if ($arr['PROPERTY_TYPE'] == 'S') {
					$arProperty_S[$arr['CODE']] = '['.$arr['CODE'].'] '.$arr['NAME'];
				}

				if ($arr['PROPERTY_TYPE'] != 'F') {
					if ($arr['MULTIPLE'] == 'Y' && $arr['PROPERTY_TYPE'] == 'L') {
						$arProperty_XL[$arr['CODE']] = '['.$arr['CODE'].'] '.$arr['NAME'];
					}
					elseif ($arr['PROPERTY_TYPE'] == 'L') {
						$arProperty_X[$arr['CODE']] = '['.$arr['CODE'].'] '.$arr['NAME'];
					}
					elseif ($arr['PROPERTY_TYPE'] == 'E' && $arr['LINK_IBLOCK_ID'] > 0) {
						$arProperty_X[$arr['CODE']] = '['.$arr['CODE'].'] '.$arr['NAME'];
					}
				}
			}
		}
	}
}

$arComponentParameters = [
	'GROUPS' => [],
	'PARAMETERS' => [
		'IBLOCK_TYPE' => [
			'PARENT' => 'BASE',
			'NAME' => Loc::getMessage('T_IBLOCK_DESC_LIST_TYPE'),
			'TYPE' => 'LIST',
			'VALUES' => $arTypesEx,
			'DEFAULT' => 'aspro_adv',
			'REFRESH' => 'Y',
		],
		'IBLOCK_ID' => [
			'PARENT' => 'BASE',
			'NAME' => Loc::getMessage('T_IBLOCK_DESC_LIST_ID'),
			'TYPE' => 'LIST',
			'VALUES' => $arIBlocks,
			'DEFAULT' => '',
			'ADDITIONAL_VALUES' => 'Y',
			'REFRESH' => 'Y',
		],
		'NEWS_COUNT' => [
			'PARENT' => 'BASE',
			'NAME' => Loc::getMessage('T_IBLOCK_DESC_LIST_CONT'),
			'TYPE' => 'STRING',
			'DEFAULT' => '10',
		],
		'FILTER_NAME' => [
			'PARENT' => 'BASE',
			'NAME' => Loc::getMessage('FILTER_NAME'),
			'TYPE' => 'STRING',
			'DEFAULT' => 'arRegionLink',
		],
		/*
		'SET_BANNER_TYPE_FROM_THEME' => [
			'PARENT' => 'BASE',
			'NAME' => Loc::getMessage('SET_BANNER_TYPE_FROM_THEME'),
			'TYPE' => 'CHECKBOX',
			'DEFAULT' => 'N',
			'REFRESH' => 'Y',
		],
		*/
		'SET_BANNER_FROM_TYPE' => [
			'PARENT' => 'BASE',
			'NAME' => Loc::getMessage('T_SET_BANNER_FROM_TYPE'),
			'TYPE' => 'CHECKBOX',
			'DEFAULT' => 'N',
			'REFRESH' => 'Y',
		],
	]
];

if ($arCurrentValues['SET_BANNER_FROM_TYPE'] == 'Y') {
	$arComponentParameters['PARAMETERS'] = array_merge(
		$arComponentParameters['PARAMETERS'],
		[
			'TYPE_BANNERS_IBLOCK_ID' => [
				'PARENT' => 'BASE',
				'NAME' => Loc::getMessage('T_IBLOCK_DESC_TYPE_BANNERS_ID'),
				'TYPE' => 'LIST',
				'VALUES' => $arIBlocks,
				'DEFAULT' => '',
				'ADDITIONAL_VALUES' => 'Y',
			],
			'BANNER_TYPE_THEME' => [
				'PARENT' => 'BASE',
				'NAME' => Loc::getMessage('BANNER_TYPE_THEME'),
				'TYPE' => 'LIST',
				'VALUES' => $arTypes,
				'DEFAULT' => '',
				'ADDITIONAL_VALUES' => 'Y',
			],
		]
	);
}

$arComponentParameters['PARAMETERS'] = array_merge(
	$arComponentParameters['PARAMETERS'],
	[
		/*
		'SECTION_ID' => [
			'PARENT' => 'BASE',
			'NAME' => Loc::getMessage('T_SECTION_ID'),
			'TYPE' => 'STRING',
			'DEFAULT' => '',
		],
		'SECTION_ITEM_CODE' => [
			'PARENT' => 'BASE',
			'NAME' => Loc::getMessage('T_SECTION_ITEM_CODE'),
			'TYPE' => 'STRING',
			'DEFAULT' => '',
		],
		*/
		'SORT_BY1' => [
			'PARENT' => 'DATA_SOURCE',
			'NAME' => Loc::getMessage('T_IBLOCK_DESC_IBORD1'),
			'TYPE' => 'LIST',
			'DEFAULT' => 'ACTIVE_FROM',
			'VALUES' => $arSortFields,
			'ADDITIONAL_VALUES' => 'Y',
		],
		'SORT_ORDER1' => [
			'PARENT' => 'DATA_SOURCE',
			'NAME' => Loc::getMessage('T_IBLOCK_DESC_IBBY1'),
			'TYPE' => 'LIST',
			'DEFAULT' => 'DESC',
			'VALUES' => $arSorts,
			'ADDITIONAL_VALUES' => 'Y',
		],
		'SORT_BY2' => [
			'PARENT' => 'DATA_SOURCE',
			'NAME' => Loc::getMessage('T_IBLOCK_DESC_IBORD2'),
			'TYPE' => 'LIST',
			'DEFAULT' => 'SORT',
			'VALUES' => $arSortFields,
			'ADDITIONAL_VALUES' => 'Y',
		],
		'SORT_ORDER2' => [
			'PARENT' => 'DATA_SOURCE',
			'NAME' => Loc::getMessage('T_IBLOCK_DESC_IBBY2'),
			'TYPE' => 'LIST',
			'DEFAULT' => 'ASC',
			'VALUES' => $arSorts,
			'ADDITIONAL_VALUES' => 'Y',
		],
		'PROPERTY_CODE' => [
			'PARENT' => 'DATA_SOURCE',
			'NAME' => Loc::getMessage('T_IBLOCK_PROPERTY'),
			'TYPE' => 'LIST',
			'MULTIPLE' => 'Y',
			'VALUES' => $arProperty_LNS,
			'DEFAULT' => [],
			'ADDITIONAL_VALUES' => 'Y',
		],
		'CHECK_DATES' => [
			'PARENT' => 'DATA_SOURCE',
			'NAME' => Loc::getMessage('T_IBLOCK_DESC_CHECK_DATES'),
			'TYPE' => 'CHECKBOX',
			'DEFAULT' => 'Y',
		],
		'CACHE_GROUPS' => [
			'PARENT' => 'CACHE_SETTINGS',
			'NAME' => Loc::getMessage('CACHE_GROUPS'),
			'TYPE' => 'CHECKBOX',
			'DEFAULT' => 'Y',
		],
		'CACHE_TIME' => ['DEFAULT' => 36000000],
	]
);
