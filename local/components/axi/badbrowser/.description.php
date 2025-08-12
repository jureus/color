<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

$arComponentDescription = [
    'NAME'        => GetMessage('ABB_DEFAULT_TEMPLATE_NAME'),
    'DESCRIPTION' => GetMessage('ABB_DEFAULT_TEMPLATE_DESCRIPTION'),
    'ICON'        => '/images/icon.gif',
    'SORT'        => 100,
    'PATH'        => [
        'ID' => 'service',
    ],
];
