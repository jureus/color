<?php

use Bitrix\Main\Localization\Loc;

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    exit;
}

Loc::loadMessages(__FILE__);

$arComponentDescription = [
    'NAME' => Loc::getMessage('ASPRO_SMARTSEARCH_PAGE_NAME'),
    'DESCRIPTION' => Loc::getMessage('ASPRO_SMARTSEARCH_PAGE_DESCRIPTION'),
    'ICON' => '/images/component.gif',
    'CACHE_PATH' => 'Y',
    'SORT' => 1011,
    'PATH' => [
        'ID' => 'aspro',
        'NAME' => Loc::getMessage('ASPRO_SMARTSEARCH_PAGE_ASPRO'),
        'SORT' => 2,
    ],
];
