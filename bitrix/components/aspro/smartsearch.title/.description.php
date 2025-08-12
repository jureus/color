<?php

use Bitrix\Main\Localization\Loc;

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    exit;
}

Loc::loadMessages(__FILE__);

$arComponentDescription = [
    'NAME' => Loc::getMessage('ASPRO_SMARTSEARCH_TITLE_NAME'),
    'DESCRIPTION' => Loc::getMessage('ASPRO_SMARTSEARCH_TITLE_DESCRIPTION'),
    'ICON' => '/images/component.gif',
    'CACHE_PATH' => 'Y',
    'SORT' => 1010,
    'PATH' => [
        'ID' => 'aspro',
        'NAME' => Loc::getMessage('ASPRO_SMARTSEARCH_TITLE_ASPRO'),
        'SORT' => 2,
    ],
];
