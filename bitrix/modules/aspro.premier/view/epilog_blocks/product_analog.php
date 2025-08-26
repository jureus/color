<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    exit;
}

if ($templateData['PRODUCT_ANALOG']) {
    $markerConst = strtoupper(TSolution::partnerName.'_'.TSolution::solutionName).'_PRODUCT_ANALOG_MARKER';

    if (!defined($markerConst)) {
        define($markerConst, $templateData['PRODUCT_ANALOG']['MARKER']);
    }

    echo '<!--'.$templateData['PRODUCT_ANALOG']['MARKER'].'-->';

    $APPLICATION->IncludeComponent(
        'bitrix:catalog.element',
        'product_analog',
        [
            'ELEMENT_ID' => $templateData['PRODUCT_ANALOG']['ID'],
            'IBLOCK_ID' => $templateData['PRODUCT_ANALOG']['IBLOCK_ID'],
            'CACHE_GROUPS' => $arParams['CACHE_GROUPS'],
            'CACHE_TIME' => $arParams['CACHE_TIME'],
            'CACHE_TYPE' => $arParams['CACHE_TYPE'],
            'COMPATIBLE_MODE' => 'Y',
            'CONVERT_CURRENCY' => $arParams['CONVERT_CURRENCY'],
            'CURRENCY_ID' => $arParams['CURRENCY_ID'],
            'IBLOCK_TYPE' => $arParams['IBLOCK_TYPE'],
            'PRICE_CODE' => $arParams['PRICE_CODE'],
            'PRICE_VAT_INCLUDE' => $arParams['PRICE_VAT_INCLUDE'],
            'PROPERTY_CODE' => $arParams['PROPERTY_CODE'],
            'SET_STATUS_404' => 'N',
            'SET_VIEWED_IN_COMPONENT' => 'N',
            'SHOW_404' => 'N',
            'STORES' => $arParams['STORES'],
            'USE_REGION' => $arParams['USE_REGION'],
            'SHOW_FAVORITE' => $arParams['SHOW_FAVORITE'],
            'DISPLAY_COMPARE' => ($arParams['DISPLAY_COMPARE'] !== 'N' ? 'Y' : 'N'),
            'SHOW_STICKERS' => 'N',
            'SHOW_FAST_VIEW' => $templateData['PRODUCT_ANALOG']['SHOW_FAST_VIEW'] !== 'N' ? 'Y' : 'N',
            'SHOW_GALLERY' => 'N',
            'TYPE_SKU' => 'TYPE_2',
            'BLOCK_TITLE' => TSolution::GetFrontParametrValue('EXPRESSION_FOR_OUT_OF_PRODUCTION'),
            'BLOCK_NOTE' => TSolution::GetFrontParametrValue('EXPRESSION_FOR_OUT_OF_PRODUCTION_NOTE'),
            'ADD_SECTIONS_CHAIN' => 'N',
            'ADD_ELEMENT_CHAIN' => 'N',
        ],
        false,
        ['HIDE_ICONS' => 'Y']
    );

    echo '<!--/'.$templateData['PRODUCT_ANALOG']['MARKER'].'-->';
}
