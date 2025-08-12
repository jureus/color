<?php

use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    exit;
}

if (!Loader::includeModule('search')) {
    return;
}

Loc::loadMessages(__FILE__);

$arComponentParameters = [
    'GROUPS' => [
        'PAGER_SETTINGS' => [
            'NAME' => Loc::getMessage('ASPRO_SMARTSEARCH_PAGE_SEARCH_PAGER_SETTINGS'),
        ],
    ],
    'PARAMETERS' => [
        'AJAX_MODE' => [],
        'RESTART' => [
            'PARENT' => 'DATA_SOURCE',
            'NAME' => Loc::getMessage('ASPRO_SMARTSEARCH_PAGE_SEARCH_RESTART'),
            'TYPE' => 'CHECKBOX',
            'DEFAULT' => 'N',
        ],
        'NO_WORD_LOGIC' => [
            'PARENT' => 'DATA_SOURCE',
            'NAME' => Loc::getMessage('ASPRO_SMARTSEARCH_PAGE_NO_WORD_LOGIC'),
            'TYPE' => 'CHECKBOX',
            'DEFAULT' => 'N',
        ],
        'USE_LANGUAGE_GUESS' => [
            'NAME' => Loc::getMessage('ASPRO_SMARTSEARCH_PAGE_USE_LANGUAGE_GUESS'),
            'TYPE' => 'CHECKBOX',
            'DEFAULT' => 'Y',
        ],
        'CHECK_DATES' => [
            'PARENT' => 'DATA_SOURCE',
            'NAME' => Loc::getMessage('ASPRO_SMARTSEARCH_PAGE_SEARCH_CHECK_DATES'),
            'TYPE' => 'CHECKBOX',
            'DEFAULT' => 'N',
        ],
        'USE_TITLE_RANK' => [
            'PARENT' => 'DATA_SOURCE',
            'NAME' => Loc::getMessage('ASPRO_SMARTSEARCH_PAGE_SEARCH_USE_TITLE_RANK'),
            'TYPE' => 'CHECKBOX',
            'DEFAULT' => 'N',
        ],
        'DEFAULT_SORT' => [
            'PARENT' => 'DATA_SOURCE',
            'NAME' => Loc::getMessage('ASPRO_SMARTSEARCH_PAGE_DEFAULT_SORT'),
            'TYPE' => 'LIST',
            'MULTIPLE' => 'N',
            'DEFAULT' => 'rank',
            'VALUES' => [
                'rank' => Loc::getMessage('ASPRO_SMARTSEARCH_PAGE_DEFAULT_SORT_RANK'),
                'date' => Loc::getMessage('ASPRO_SMARTSEARCH_PAGE_DEFAULT_SORT_DATE'),
            ],
        ],
        'FILTER_NAME' => [
            'PARENT' => 'DATA_SOURCE',
            'NAME' => Loc::getMessage('ASPRO_SMARTSEARCH_PAGE_FILTER_NAME'),
            'TYPE' => 'STRING',
        ],
        'SHOW_WHERE' => [
            'PARENT' => 'VISUAL',
            'NAME' => Loc::getMessage('ASPRO_SMARTSEARCH_PAGE_SEARCH_SHOW_DROPDOWN'),
            'TYPE' => 'CHECKBOX',
            'DEFAULT' => 'Y',
            'REFRESH' => 'Y',
        ],
        'arrWHERE' => [
            'PARENT' => 'VISUAL',
            'NAME' => Loc::getMessage('ASPRO_SMARTSEARCH_PAGE_SEARCH_WHERE_DROPDOWN'),
            'TYPE' => 'LIST',
            'MULTIPLE' => 'Y',
            'VALUES' => CSearchParameters::GetFilterDropDown(),
        ],
        'SHOW_WHEN' => [
            'PARENT' => 'VISUAL',
            'NAME' => Loc::getMessage('ASPRO_SMARTSEARCH_PAGE_SHOW_WHEN'),
            'TYPE' => 'CHECKBOX',
            'DEFAULT' => 'N',
        ],
        'PAGE_RESULT_COUNT' => [
            'PARENT' => 'VISUAL',
            'NAME' => Loc::getMessage('ASPRO_SMARTSEARCH_PAGE_SEARCH_PAGE_RESULT_COUNT'),
            'TYPE' => 'STRING',
            'DEFAULT' => '50',
        ],
        'CACHE_TIME' => ['DEFAULT' => 3600],
        'DISPLAY_TOP_PAGER' => [
            'PARENT' => 'PAGER_SETTINGS',
            'NAME' => Loc::getMessage('ASPRO_SMARTSEARCH_PAGE_DISPLAY_TOP_PAGER'),
            'TYPE' => 'CHECKBOX',
            'DEFAULT' => 'Y',
        ],
        'DISPLAY_BOTTOM_PAGER' => [
            'PARENT' => 'PAGER_SETTINGS',
            'NAME' => Loc::getMessage('ASPRO_SMARTSEARCH_PAGE_DISPLAY_BOTTOM_PAGER'),
            'TYPE' => 'CHECKBOX',
            'DEFAULT' => 'Y',
        ],
        'PAGER_TITLE' => [
            'PARENT' => 'PAGER_SETTINGS',
            'NAME' => Loc::getMessage('ASPRO_SMARTSEARCH_PAGE_SEARCH_PAGER_TITLE'),
            'TYPE' => 'STRING',
            'DEFAULT' => Loc::getMessage('ASPRO_SMARTSEARCH_PAGE_SEARCH_RESULTS'),
        ],
        'PAGER_SHOW_ALWAYS' => [
            'PARENT' => 'PAGER_SETTINGS',
            'NAME' => Loc::getMessage('ASPRO_SMARTSEARCH_PAGE_SEARCH_PAGER_SHOW_ALWAYS'),
            'TYPE' => 'CHECKBOX',
            'DEFAULT' => 'Y',
        ],
        'PAGER_TEMPLATE' => [
            'PARENT' => 'PAGER_SETTINGS',
            'NAME' => Loc::getMessage('ASPRO_SMARTSEARCH_PAGE_SEARCH_PAGER_TEMPLATE'),
            'TYPE' => 'STRING',
            'DEFAULT' => '',
        ],
    ],
];

if ('N' == $arCurrentValues['SHOW_WHERE']) {
    unset($arComponentParameters['PARAMETERS']['arrWHERE']);
}

CSearchParameters::AddFilterParams($arComponentParameters, $arCurrentValues, 'arrFILTER', 'DATA_SOURCE');
