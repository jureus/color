<?php

use Bitrix\Main\Loader;
use Bitrix\Catalog;
use Bitrix\Main\Localization\Loc;

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    exit;
}

/* @var array $arCurrentValues */
/* @global CUserTypeManager $USER_FIELD_MANAGER */

global $USER_FIELD_MANAGER;

if (!Loader::includeModule('iblock')) {
    return;
}

$searchIncluded = Loader::includeModule('search');
$catalogIncluded = CModule::IncludeModule('catalog');

$iblockExists = (!empty($arCurrentValues['IBLOCK_ID']) && (int) $arCurrentValues['IBLOCK_ID'] > 0);

$arIBlockType = CIBlockParameters::GetIBlockTypes();

$offersIblock = [];
if ($catalogIncluded) {
    $iterator = Catalog\CatalogIblockTable::getList([
        'select' => ['IBLOCK_ID'],
        'filter' => ['!=PRODUCT_IBLOCK_ID' => 0],
    ]);
    while ($row = $iterator->fetch()) {
        $offersIblock[$row['IBLOCK_ID']] = true;
    }
    unset($row, $iterator);
}

$arIBlock = [];
$iblockFilter = [
    'ACTIVE' => 'Y',
];
if (!empty($arCurrentValues['IBLOCK_TYPE'])) {
    $iblockFilter['TYPE'] = $arCurrentValues['IBLOCK_TYPE'];
}
$rsIBlock = CIBlock::GetList(['SORT' => 'ASC'], $iblockFilter);
while ($arr = $rsIBlock->Fetch()) {
    $id = (int) $arr['ID'];
    if (isset($offersIblock[$id])) {
        continue;
    }
    $arIBlock[$id] = '['.$id.'] '.$arr['NAME'];
}
unset($id, $arr, $rsIBlock, $iblockFilter);
unset($offersIblock);

$arProperty = [];
$arProperty_LNS = [];
$arProperty_N = [];
$arProperty_X = [];
if ($iblockExists) {
    $rsProp = CIBlockProperty::GetList(
        [
            'SORT' => 'ASC',
            'NAME' => 'ASC',
        ],
        [
            'IBLOCK_ID' => $arCurrentValues['IBLOCK_ID'],
            'ACTIVE' => 'Y',
        ]
    );
    while ($arr = $rsProp->Fetch()) {
        if ('F' != $arr['PROPERTY_TYPE']) {
            $arProperty[$arr['CODE']] = '['.$arr['CODE'].'] '.$arr['NAME'];
        }

        if ('N' == $arr['PROPERTY_TYPE']) {
            $arProperty_N[$arr['CODE']] = '['.$arr['CODE'].'] '.$arr['NAME'];
        }

        if ('F' != $arr['PROPERTY_TYPE']) {
            if ('Y' == $arr['MULTIPLE']) {
                $arProperty_X[$arr['CODE']] = '['.$arr['CODE'].'] '.$arr['NAME'];
            } elseif ('L' == $arr['PROPERTY_TYPE']) {
                $arProperty_X[$arr['CODE']] = '['.$arr['CODE'].'] '.$arr['NAME'];
            } elseif ('E' == $arr['PROPERTY_TYPE'] && $arr['LINK_IBLOCK_ID'] > 0) {
                $arProperty_X[$arr['CODE']] = '['.$arr['CODE'].'] '.$arr['NAME'];
            }
        }
    }
}

$arProperty_UF = [];
$arSProperty_LNS = [];
$arUserFields =
    $iblockExists
        ? $USER_FIELD_MANAGER->GetUserFields('IBLOCK_'.$arCurrentValues['IBLOCK_ID'].'_SECTION', 0, LANGUAGE_ID)
        : []
;
foreach ($arUserFields as $FIELD_NAME => $arUserField) {
    $arUserField['LIST_COLUMN_LABEL'] = (string) $arUserField['LIST_COLUMN_LABEL'];
    $arProperty_UF[$FIELD_NAME] = $arUserField['LIST_COLUMN_LABEL'] ? '['.$FIELD_NAME.']'.$arUserField['LIST_COLUMN_LABEL'] : $FIELD_NAME;
    if ('string' == $arUserField['USER_TYPE']['BASE_TYPE']) {
        $arSProperty_LNS[$FIELD_NAME] = $arProperty_UF[$FIELD_NAME];
    }
}

$arOffers =
    $iblockExists
        ? CIBlockPriceTools::GetOffersIBlock($arCurrentValues['IBLOCK_ID'])
        : false
;
$OFFERS_IBLOCK_ID = is_array($arOffers) ? $arOffers['OFFERS_IBLOCK_ID'] : 0;
$arProperty_Offers = [];
if ($OFFERS_IBLOCK_ID) {
    $rsProp = CIBlockProperty::GetList([
        'sort' => 'asc',
        'name' => 'asc',
    ], [
        'IBLOCK_ID' => $OFFERS_IBLOCK_ID,
        'ACTIVE' => 'Y',
    ]);
    while ($arr = $rsProp->Fetch()) {
        if ('F' != $arr['PROPERTY_TYPE']) {
            $arProperty_Offers[$arr['CODE']] = '['.$arr['CODE'].'] '.$arr['NAME'];
        }
    }
}

$arSort = CIBlockParameters::GetElementSortFields(
    ['SHOWS', 'SORT', 'TIMESTAMP_X', 'NAME', 'ID', 'ACTIVE_FROM', 'ACTIVE_TO'],
    ['KEY_LOWERCASE' => 'Y']
);

$arPrice = [];
if ($catalogIncluded) {
    $arSort = array_merge($arSort, CCatalogIBlockParameters::GetCatalogSortFields());
    if (isset($arSort['CATALOG_AVAILABLE'])) {
        unset($arSort['CATALOG_AVAILABLE']);
    }
    $arPrice = CCatalogIBlockParameters::getPriceTypesList();
} else {
    $arPrice = $arProperty_N;
}

$arAscDesc = [
    'asc' => Loc::getMessage('ASPRO_SMARTSEARCH_CATALOG_SORT_ASC'),
    'desc' => Loc::getMessage('ASPRO_SMARTSEARCH_CATALOG_SORT_DESC'),
];

$useSearchOrder = (isset($arCurrentValues['USE_SEARCH_RESULT_ORDER']) && 'Y' === $arCurrentValues['USE_SEARCH_RESULT_ORDER']);

$arComponentParameters = [
    'GROUPS' => [
        'PRICES' => [
            'NAME' => Loc::getMessage('ASPRO_SMARTSEARCH_CATALOG_GROUPS_PRICES'),
        ],
        'SEARCH' => [
            'NAME' => Loc::getMessage('ASPRO_SMARTSEARCH_CATALOG_GROUPS_SEARCH'),
        ],
    ],
    'PARAMETERS' => [
        'AJAX_MODE' => [],
        'IBLOCK_TYPE' => [
            'PARENT' => 'BASE',
            'NAME' => Loc::getMessage('ASPRO_SMARTSEARCH_CATALOG_IBLOCK_TYPE'),
            'TYPE' => 'LIST',
            'VALUES' => $arIBlockType,
            'REFRESH' => 'Y',
        ],
        'IBLOCK_ID' => [
            'PARENT' => 'BASE',
            'NAME' => Loc::getMessage('ASPRO_SMARTSEARCH_CATALOG_IBLOCK_ID'),
            'TYPE' => 'LIST',
            'ADDITIONAL_VALUES' => 'Y',
            'VALUES' => $arIBlock,
            'REFRESH' => 'Y',
        ],
        'ELEMENT_SORT_FIELD' => [
            'PARENT' => 'DATA_SOURCE',
            'NAME' => Loc::getMessage('ASPRO_SMARTSEARCH_CATALOG_ELEMENT_SORT_FIELD'),
            'TYPE' => 'LIST',
            'VALUES' => $arSort,
            'ADDITIONAL_VALUES' => 'Y',
            'DEFAULT' => 'sort',
            'HIDDEN' => ($useSearchOrder ? 'Y' : 'N'),
        ],
        'ELEMENT_SORT_ORDER' => [
            'PARENT' => 'DATA_SOURCE',
            'NAME' => Loc::getMessage('ASPRO_SMARTSEARCH_CATALOG_ELEMENT_SORT_ORDER'),
            'TYPE' => 'LIST',
            'VALUES' => $arAscDesc,
            'DEFAULT' => 'asc',
            'ADDITIONAL_VALUES' => 'Y',
            'HIDDEN' => ($useSearchOrder ? 'Y' : 'N'),
        ],
        'ELEMENT_SORT_FIELD2' => [
            'PARENT' => 'DATA_SOURCE',
            'NAME' => Loc::getMessage('ASPRO_SMARTSEARCH_CATALOG_ELEMENT_SORT_FIELD2'),
            'TYPE' => 'LIST',
            'VALUES' => $arSort,
            'ADDITIONAL_VALUES' => 'Y',
            'DEFAULT' => 'id',
            'HIDDEN' => ($useSearchOrder ? 'Y' : 'N'),
        ],
        'ELEMENT_SORT_ORDER2' => [
            'PARENT' => 'DATA_SOURCE',
            'NAME' => Loc::getMessage('ASPRO_SMARTSEARCH_CATALOG_ELEMENT_SORT_ORDER2'),
            'TYPE' => 'LIST',
            'VALUES' => $arAscDesc,
            'DEFAULT' => 'desc',
            'ADDITIONAL_VALUES' => 'Y',
            'HIDDEN' => ($useSearchOrder ? 'Y' : 'N'),
        ],
        'SECTION_URL' => CIBlockParameters::GetPathTemplateParam('SECTION', 'SECTION_URL', Loc::getMessage('ASPRO_SMARTSEARCH_CATALOG_IBLOCK_SECTION_URL'), '', 'URL_TEMPLATES'),
        'DETAIL_URL' => CIBlockParameters::GetPathTemplateParam('DETAIL', 'DETAIL_URL', Loc::getMessage('ASPRO_SMARTSEARCH_CATALOG_IBLOCK_DETAIL_URL'), '', 'URL_TEMPLATES'),
        'BASKET_URL' => [
            'PARENT' => 'URL_TEMPLATES',
            'NAME' => Loc::getMessage('ASPRO_SMARTSEARCH_CATALOG_IBLOCK_BASKET_URL'),
            'TYPE' => 'STRING',
            'DEFAULT' => '/personal/basket.php',
        ],
        'ACTION_VARIABLE' => [
            'PARENT' => 'URL_TEMPLATES',
            'NAME' => Loc::getMessage('ASPRO_SMARTSEARCH_CATALOG_IBLOCK_ACTION_VARIABLE'),
            'TYPE' => 'STRING',
            'DEFAULT' => 'action',
        ],
        'PRODUCT_ID_VARIABLE' => [
            'PARENT' => 'URL_TEMPLATES',
            'NAME' => Loc::getMessage('ASPRO_SMARTSEARCH_CATALOG_IBLOCK_PRODUCT_ID_VARIABLE'),
            'TYPE' => 'STRING',
            'DEFAULT' => 'id',
        ],
        'PRODUCT_QUANTITY_VARIABLE' => [
            'PARENT' => 'URL_TEMPLATES',
            'NAME' => Loc::getMessage('ASPRO_SMARTSEARCH_CATALOG_PRODUCT_QUANTITY_VARIABLE'),
            'TYPE' => 'STRING',
            'DEFAULT' => 'quantity',
        ],
        'PRODUCT_PROPS_VARIABLE' => [
            'PARENT' => 'URL_TEMPLATES',
            'NAME' => Loc::getMessage('ASPRO_SMARTSEARCH_CATALOG_PRODUCT_PROPS_VARIABLE'),
            'TYPE' => 'STRING',
            'DEFAULT' => 'prop',
        ],
        'SECTION_ID_VARIABLE' => [
            'PARENT' => 'URL_TEMPLATES',
            'NAME' => Loc::getMessage('ASPRO_SMARTSEARCH_CATALOG_IBLOCK_SECTION_ID_VARIABLE'),
            'TYPE' => 'STRING',
            'DEFAULT' => 'SECTION_ID',
        ],
        'DISPLAY_COMPARE' => [
            'PARENT' => 'ADDITIONAL_SETTINGS',
            'NAME' => Loc::getMessage('ASPRO_SMARTSEARCH_CATALOG_IBLOCK_DESC_DISPLAY_COMPARE'),
            'TYPE' => 'CHECKBOX',
            'DEFAULT' => 'N',
        ],
        'PAGE_ELEMENT_COUNT' => [
            'PARENT' => 'VISUAL',
            'NAME' => Loc::getMessage('ASPRO_SMARTSEARCH_CATALOG_IBLOCK_PAGE_ELEMENT_COUNT'),
            'TYPE' => 'STRING',
            'DEFAULT' => '30',
        ],
        'LINE_ELEMENT_COUNT' => [
            'PARENT' => 'VISUAL',
            'NAME' => Loc::getMessage('ASPRO_SMARTSEARCH_CATALOG_IBLOCK_LINE_ELEMENT_COUNT'),
            'TYPE' => 'STRING',
            'DEFAULT' => '3',
        ],
        'PROPERTY_CODE' => [
            'PARENT' => 'VISUAL',
            'NAME' => Loc::getMessage('ASPRO_SMARTSEARCH_CATALOG_PROPERTY_CODE'),
            'TYPE' => 'LIST',
            'MULTIPLE' => 'Y',
            'VALUES' => $arProperty,
            'ADDITIONAL_VALUES' => 'Y',
        ],
        'OFFERS_FIELD_CODE' => CIBlockParameters::GetFieldCode(Loc::getMessage('ASPRO_SMARTSEARCH_CATALOG_OFFERS_FIELD_CODE'), 'VISUAL'),
        'OFFERS_PROPERTY_CODE' => [
            'PARENT' => 'VISUAL',
            'NAME' => Loc::getMessage('ASPRO_SMARTSEARCH_CATALOG_OFFERS_PROPERTY_CODE'),
            'TYPE' => 'LIST',
            'MULTIPLE' => 'Y',
            'VALUES' => $arProperty_Offers,
            'ADDITIONAL_VALUES' => 'Y',
        ],
        'OFFERS_SORT_FIELD' => [
            'PARENT' => 'VISUAL',
            'NAME' => Loc::getMessage('ASPRO_SMARTSEARCH_CATALOG_OFFERS_SORT_FIELD'),
            'TYPE' => 'LIST',
            'VALUES' => $arSort,
            'ADDITIONAL_VALUES' => 'Y',
            'DEFAULT' => 'sort',
        ],
        'OFFERS_SORT_ORDER' => [
            'PARENT' => 'VISUAL',
            'NAME' => Loc::getMessage('ASPRO_SMARTSEARCH_CATALOG_OFFERS_SORT_ORDER'),
            'TYPE' => 'LIST',
            'VALUES' => $arAscDesc,
            'DEFAULT' => 'asc',
            'ADDITIONAL_VALUES' => 'Y',
        ],
        'OFFERS_SORT_FIELD2' => [
            'PARENT' => 'VISUAL',
            'NAME' => Loc::getMessage('ASPRO_SMARTSEARCH_CATALOG_OFFERS_SORT_FIELD2'),
            'TYPE' => 'LIST',
            'VALUES' => $arSort,
            'ADDITIONAL_VALUES' => 'Y',
            'DEFAULT' => 'id',
        ],
        'OFFERS_SORT_ORDER2' => [
            'PARENT' => 'VISUAL',
            'NAME' => Loc::getMessage('ASPRO_SMARTSEARCH_CATALOG_OFFERS_SORT_ORDER2'),
            'TYPE' => 'LIST',
            'VALUES' => $arAscDesc,
            'DEFAULT' => 'desc',
            'ADDITIONAL_VALUES' => 'Y',
        ],
        'OFFERS_LIMIT' => [
            'PARENT' => 'VISUAL',
            'NAME' => Loc::getMessage('ASPRO_SMARTSEARCH_CATALOG_OFFERS_LIMIT'),
            'TYPE' => 'STRING',
            'DEFAULT' => 5,
        ],
        'PRICE_CODE' => [
            'PARENT' => 'PRICES',
            'NAME' => Loc::getMessage('ASPRO_SMARTSEARCH_CATALOG_IBLOCK_PRICE_CODE'),
            'TYPE' => 'LIST',
            'MULTIPLE' => 'Y',
            'VALUES' => $arPrice,
        ],
        'USE_PRICE_COUNT' => [
            'PARENT' => 'PRICES',
            'NAME' => Loc::getMessage('ASPRO_SMARTSEARCH_CATALOG_IBLOCK_USE_PRICE_COUNT'),
            'TYPE' => 'CHECKBOX',
            'DEFAULT' => 'N',
        ],
        'SHOW_PRICE_COUNT' => [
            'PARENT' => 'PRICES',
            'NAME' => Loc::getMessage('ASPRO_SMARTSEARCH_CATALOG_IBLOCK_SHOW_PRICE_COUNT'),
            'TYPE' => 'STRING',
            'DEFAULT' => '1',
        ],
        'PRICE_VAT_INCLUDE' => [
            'PARENT' => 'PRICES',
            'NAME' => Loc::getMessage('ASPRO_SMARTSEARCH_CATALOG_IBLOCK_VAT_INCLUDE'),
            'TYPE' => 'CHECKBOX',
            'DEFAULT' => 'Y',
        ],
        'PRODUCT_PROPERTIES' => [
            'PARENT' => 'PRICES',
            'NAME' => Loc::getMessage('ASPRO_SMARTSEARCH_CATALOG_PRODUCT_PROPERTIES'),
            'TYPE' => 'LIST',
            'MULTIPLE' => 'Y',
            'VALUES' => $arProperty_X,
        ],
        'USE_PRODUCT_QUANTITY' => [
            'PARENT' => 'PRICES',
            'NAME' => Loc::getMessage('ASPRO_SMARTSEARCH_CATALOG_USE_PRODUCT_QUANTITY'),
            'TYPE' => 'CHECKBOX',
            'DEFAULT' => 'N',
        ],
        'CACHE_TIME' => [
            'DEFAULT' => 36000000,
        ],
    ],
];

if ($searchIncluded) {
    $arComponentParameters['PARAMETERS']['RESTART'] = [
        'PARENT' => 'SEARCH',
        'NAME' => Loc::getMessage('ASPRO_SMARTSEARCH_CATALOG_RESTART'),
        'TYPE' => 'CHECKBOX',
        'DEFAULT' => 'N',
    ];
    $arComponentParameters['PARAMETERS']['NO_WORD_LOGIC'] = [
        'PARENT' => 'SEARCH',
        'NAME' => Loc::getMessage('ASPRO_SMARTSEARCH_CATALOG_NO_WORD_LOGIC'),
        'TYPE' => 'CHECKBOX',
        'DEFAULT' => 'N',
    ];
    $arComponentParameters['PARAMETERS']['USE_LANGUAGE_GUESS'] = [
        'PARENT' => 'SEARCH',
        'NAME' => Loc::getMessage('ASPRO_SMARTSEARCH_CATALOG_USE_LANGUAGE_GUESS'),
        'TYPE' => 'CHECKBOX',
        'DEFAULT' => 'Y',
    ];
    $arComponentParameters['PARAMETERS']['CHECK_DATES'] = [
        'PARENT' => 'SEARCH',
        'NAME' => Loc::getMessage('ASPRO_SMARTSEARCH_CATALOG_CHECK_DATES'),
        'TYPE' => 'CHECKBOX',
        'DEFAULT' => 'N',
    ];
    $arComponentParameters['PARAMETERS']['USE_TITLE_RANK'] = [
        'PARENT' => 'SEARCH',
        'NAME' => Loc::getMessage('ASPRO_SMARTSEARCH_CATALOG_USE_TITLE_RANK'),
        'TYPE' => 'CHECKBOX',
        'DEFAULT' => 'N',
    ];
    $arComponentParameters['PARAMETERS']['USE_SEARCH_RESULT_ORDER'] = [
        'PARENT' => 'SEARCH',
        'NAME' => Loc::getMessage('ASPRO_SMARTSEARCH_CATALOG_USE_SEARCH_RESULT_ORDER'),
        'TYPE' => 'CHECKBOX',
        'DEFAULT' => 'N',
        'REFRESH' => 'Y',
    ];
}
CIBlockParameters::AddPagerSettings($arComponentParameters, Loc::getMessage('ASPRO_SMARTSEARCH_CATALOG_IBLOCK_DESC_PAGER_CATALOG'), true, true);

if ($catalogIncluded) {
    $arComponentParameters['PARAMETERS']['HIDE_NOT_AVAILABLE'] = [
        'PARENT' => 'DATA_SOURCE',
        'NAME' => Loc::getMessage('ASPRO_SMARTSEARCH_CATALOG_HIDE_NOT_AVAILABLE'),
        'TYPE' => 'LIST',
        'DEFAULT' => 'N',
        'VALUES' => [
            'Y' => Loc::getMessage('ASPRO_SMARTSEARCH_CATALOG_HIDE_NOT_AVAILABLE_HIDE'),
            'L' => Loc::getMessage('ASPRO_SMARTSEARCH_CATALOG_HIDE_NOT_AVAILABLE_LAST'),
            'N' => Loc::getMessage('ASPRO_SMARTSEARCH_CATALOG_HIDE_NOT_AVAILABLE_SHOW'),
        ],
        'ADDITIONAL_VALUES' => 'N',
    ];
    $arComponentParameters['PARAMETERS']['HIDE_NOT_AVAILABLE_OFFERS'] = [
        'PARENT' => 'DATA_SOURCE',
        'NAME' => Loc::getMessage('ASPRO_SMARTSEARCH_CATALOG_HIDE_NOT_AVAILABLE_OFFERS'),
        'TYPE' => 'LIST',
        'DEFAULT' => 'N',
        'VALUES' => [
            'Y' => Loc::getMessage('ASPRO_SMARTSEARCH_CATALOG_HIDE_NOT_AVAILABLE_OFFERS_HIDE'),
            'L' => Loc::getMessage('ASPRO_SMARTSEARCH_CATALOG_HIDE_NOT_AVAILABLE_OFFERS_SUBSCRIBE'),
            'N' => Loc::getMessage('ASPRO_SMARTSEARCH_CATALOG_HIDE_NOT_AVAILABLE_OFFERS_SHOW'),
        ],
    ];
    if (CModule::IncludeModule('currency')) {
        $arComponentParameters['PARAMETERS']['CONVERT_CURRENCY'] = [
            'PARENT' => 'PRICES',
            'NAME' => Loc::getMessage('ASPRO_SMARTSEARCH_CATALOG_CONVERT_CURRENCY'),
            'TYPE' => 'CHECKBOX',
            'DEFAULT' => 'N',
            'REFRESH' => 'Y',
        ];
        if (isset($arCurrentValues['CONVERT_CURRENCY']) && 'Y' == $arCurrentValues['CONVERT_CURRENCY']) {
            $arComponentParameters['PARAMETERS']['CURRENCY_ID'] = [
                'PARENT' => 'PRICES',
                'NAME' => Loc::getMessage('ASPRO_SMARTSEARCH_CATALOG_CURRENCY_ID'),
                'TYPE' => 'LIST',
                'VALUES' => Bitrix\Currency\CurrencyManager::getCurrencyList(),
                'DEFAULT' => Bitrix\Currency\CurrencyManager::getBaseCurrency(),
                'ADDITIONAL_VALUES' => 'Y',
            ];
        }
    }
}

if (!$OFFERS_IBLOCK_ID) {
    unset($arComponentParameters['PARAMETERS']['OFFERS_FIELD_CODE']);
    unset($arComponentParameters['PARAMETERS']['OFFERS_PROPERTY_CODE']);
    unset($arComponentParameters['PARAMETERS']['OFFERS_SORT_FIELD']);
    unset($arComponentParameters['PARAMETERS']['OFFERS_SORT_ORDER']);
    unset($arComponentParameters['PARAMETERS']['OFFERS_SORT_FIELD2']);
    unset($arComponentParameters['PARAMETERS']['OFFERS_SORT_ORDER2']);
} else {
    unset($arComponentParameters['PARAMETERS']['PRODUCT_PROPERTIES']);
    $arComponentParameters['PARAMETERS']['OFFERS_CART_PROPERTIES'] = [
        'PARENT' => 'PRICES',
        'NAME' => Loc::getMessage('ASPRO_SMARTSEARCH_CATALOG_OFFERS_CART_PROPERTIES'),
        'TYPE' => 'LIST',
        'MULTIPLE' => 'Y',
        'VALUES' => $arProperty_Offers,
    ];
}
