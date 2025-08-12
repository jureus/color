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
    ],
    'PARAMETERS' => [
        'PAGE' => [
            'PARENT' => 'URL_TEMPLATES',
            'NAME' => Loc::getMessage('ASPRO_SMARTSEARCH_TITLE_FORM_PAGE'),
            'TYPE' => 'STRING',
            'DEFAULT' => '#SITE_DIR#search/index.php',
        ],
        'NUM_CATEGORIES' => [
            'PARENT' => 'BASE',
            'NAME' => Loc::getMessage('ASPRO_SMARTSEARCH_TITLE_NUM_CATEGORIES'),
            'TYPE' => 'STRING',
            'DEFAULT' => '1',
            'REFRESH' => 'Y',
        ],
        'TOP_COUNT' => [
            'PARENT' => 'BASE',
            'NAME' => Loc::getMessage('ASPRO_SMARTSEARCH_TITLE_TOP_COUNT'),
            'TYPE' => 'STRING',
            'DEFAULT' => '5',
            'REFRESH' => 'Y',
        ],
        'ORDER' => [
            'PARENT' => 'BASE',
            'NAME' => Loc::getMessage('ASPRO_SMARTSEARCH_TITLE_ORDER'),
            'TYPE' => 'LIST',
            'DEFAULT' => 'date',
            'VALUES' => [
                'date' => Loc::getMessage('ASPRO_SMARTSEARCH_TITLE_ORDER_BY_DATE'),
                'rank' => Loc::getMessage('ASPRO_SMARTSEARCH_TITLE_ORDER_BY_RANK'),
            ],
        ],
        'USE_LANGUAGE_GUESS' => [
            'PARENT' => 'BASE',
            'NAME' => Loc::getMessage('ASPRO_SMARTSEARCH_TITLE_USE_LANGUAGE_GUESS'),
            'TYPE' => 'CHECKBOX',
            'DEFAULT' => 'Y',
        ],
        'CHECK_DATES' => [
            'PARENT' => 'BASE',
            'NAME' => Loc::getMessage('ASPRO_SMARTSEARCH_TITLE_CHECK_DATES'),
            'TYPE' => 'CHECKBOX',
            'DEFAULT' => 'N',
        ],
        'SHOW_OTHERS' => [
            'PARENT' => 'BASE',
            'NAME' => Loc::getMessage('ASPRO_SMARTSEARCH_TITLE_SHOW_OTHERS'),
            'TYPE' => 'CHECKBOX',
            'DEFAULT' => 'N',
            'REFRESH' => 'Y',
        ],
    ],
];

if ('Y' === $arCurrentValues['SHOW_OTHERS']) {
    $arComponentParameters['GROUPS']['OTHERS_CATEGORY'] = [
        'NAME' => Loc::getMessage('ASPRO_SMARTSEARCH_TITLE_OTHERS_CATEGORY'),
    ];
    $arComponentParameters['PARAMETERS']['CATEGORY_OTHERS_TITLE'] = [
        'PARENT' => 'OTHERS_CATEGORY',
        'NAME' => Loc::getMessage('ASPRO_SMARTSEARCH_TITLE_CATEGORY_TITLE'),
        'TYPE' => 'STRING',
    ];
}

$NUM_CATEGORIES = intval($arCurrentValues['NUM_CATEGORIES'] ?? 0);
if ($NUM_CATEGORIES <= 0) {
    $NUM_CATEGORIES = 1;
}

for ($i = 0; $i < $NUM_CATEGORIES; ++$i) {
    $arComponentParameters['GROUPS']['CATEGORY_'.$i] = [
        'NAME' => Loc::getMessage('ASPRO_SMARTSEARCH_TITLE_NUM_CATEGORY', ['#NUM#' => $i + 1]),
    ];
    $arComponentParameters['PARAMETERS']['CATEGORY_'.$i.'_TITLE'] = [
        'PARENT' => 'CATEGORY_'.$i,
        'NAME' => Loc::getMessage('ASPRO_SMARTSEARCH_TITLE_CATEGORY_TITLE'),
        'TYPE' => 'STRING',
    ];

    CSearchParameters::AddFilterParams($arComponentParameters, $arCurrentValues, 'CATEGORY_'.$i, 'CATEGORY_'.$i);
}
