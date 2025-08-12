<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    exit;
}

$componentTemplate = 'corp';
if ($options['TEMPLATE'] === 'fixed') {
    $componentTemplate = 'fixed';
}
$arParams = array_merge(
    [
        'CATEGORY_OTHERS_TITLE' => 'OTHER',
        'COMPOSITE_FRAME_MODE' => 'A',
        'COMPOSITE_FRAME_TYPE' => 'AUTO',
        'INPUT_ID' => 'title-search-input'.$options['POSTFIX_ID'] ?? '',
        'CONTAINER_ID' => 'title-search'.$options['POSTFIX_ID'] ?? '',
        'PREVIEW_HEIGHT' => '25',
        'PREVIEW_TRUNCATE_LEN' => '50',
        'PREVIEW_WIDTH' => '25',
        'SHOW_ANOUNCE' => 'N',
        'SHOW_INPUT' => 'Y',
        'SHOW_OTHERS' => 'N',
        'SHOW_PREVIEW' => 'Y',
        'PRICE_CODE' => [
            0 => 'BASE',
        ],
        'PRICE_VAT_INCLUDE' => 'Y',
        'CONVERT_CURRENCY' => 'N',
        'NUM_CATEGORIES' => '1',
        'COMPONENT_TEMPLATE' => 'corp',
        'SHOW_CLOSE_BUTTON' => $options['SHOW_CLOSE_BUTTON'] !== 'N' ? 'Y' : 'N',
    ],
    Aspro\Premier\SearchTitle::getConfig()
);
?>

<?$APPLICATION->IncludeComponent('bitrix:search.title', $componentTemplate, $arParams, false, ['HIDE_ICONS' => 'Y']);?>
