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
        'INPUT' => [
            'PARENT' => 'BASE',
            'NAME' => Loc::getMessage('ASPRO_SMARTSEARCH_INPUT_INPUT'),
            'TYPE' => 'STRING',
            'DEFAULT' => '#title-search-input',
        ],
        'MIN_QUERY_LEN' => [
            'PARENT' => 'BASE',
            'NAME' => Loc::getMessage('ASPRO_SMARTSEARCH_INPUT_MIN_QUERY_LEN'),
            'TYPE' => 'STRING',
            'DEFAULT' => '2',
        ],
    ],
];
