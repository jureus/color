<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    exit;
}

global $APPLICATION;

$position = $arConfig['PARAMS']['POSITION'];
$page = $arConfig['PARAMS']['PAGE'];

$filterName = 'arDopBannerFilter_'.$position;
if (TSolution::getFrontParametrValue('USE_REGIONALITY') === 'Y') {
    $arRegion = TSolution\Regionality::getCurrentRegion();

    if (!empty($arRegion['ID']) && TSolution::getFrontParametrValue('REGIONALITY_FILTER_ITEM') === 'Y') {
        $GLOBALS[$filterName]['PROPERTY_LINK_REGION'] = $arRegion['ID'];
    }
}

$APPLICATION->IncludeComponent(
    'bitrix:news.list',
    'banners',
    [
        'IBLOCK_TYPE' => 'aspro_premier_adv',
        'IBLOCK_ID' => TSolution\Cache::getStaticIBlockID('adv', 'banners'),
        'POSITION' => $position,
        'PAGE' => $page,
        'NEWS_COUNT' => '100',
        'SORT_BY1' => 'SORT',
        'SORT_ORDER1' => 'ASC',
        'SORT_BY2' => 'ID',
        'SORT_ORDER2' => 'ASC',
        'FIELD_CODE' => [
            0 => 'NAME',
            2 => 'PREVIEW_PICTURE',
        ],
        'PROPERTY_CODE' => [
            0 => 'LINK',
            1 => 'TARGET',
            2 => 'BGCOLOR',
            3 => 'SHOW_SECTION',
            4 => 'SHOW_PAGE',
            5 => 'HIDDEN_XS',
            6 => 'HIDDEN_SM',
            7 => 'POSITION',
            8 => 'SIZING',
        ],
        'CHECK_DATES' => 'Y',
        'FILTER_NAME' => $filterName,
        'DETAIL_URL' => '',
        'AJAX_MODE' => 'N',
        'AJAX_OPTION_JUMP' => 'N',
        'AJAX_OPTION_STYLE' => 'Y',
        'AJAX_OPTION_HISTORY' => 'N',
        'CACHE_TYPE' => 'A',
        'CACHE_TIME' => '3600000',
        'CACHE_FILTER' => 'Y',
        'CACHE_GROUPS' => 'N',
        'PREVIEW_TRUNCATE_LEN' => '150',
        'ACTIVE_DATE_FORMAT' => 'd.m.Y',
        'SET_TITLE' => 'N',
        'SET_STATUS_404' => 'N',
        'INCLUDE_IBLOCK_INTO_CHAIN' => 'N',
        'ADD_SECTIONS_CHAIN' => 'N',
        'HIDE_LINK_WHEN_NO_DETAIL' => 'N',
        'PARENT_SECTION' => '',
        'PARENT_SECTION_CODE' => '',
        'INCLUDE_SUBSECTIONS' => 'Y',
        'PAGER_TEMPLATE' => '.default',
        'DISPLAY_TOP_PAGER' => 'N',
        'DISPLAY_BOTTOM_PAGER' => 'N',
        'PAGER_TITLE' => '',
        'PAGER_SHOW_ALWAYS' => 'N',
        'PAGER_DESC_NUMBERING' => 'N',
        'PAGER_DESC_NUMBERING_CACHE_TIME' => '3600000',
        'PAGER_SHOW_ALL' => 'N',
        'AJAX_OPTION_ADDITIONAL' => '',
        'SHOW_DETAIL_LINK' => 'N',
        'SET_BROWSER_TITLE' => 'N',
        'SET_META_KEYWORDS' => 'N',
        'SET_META_DESCRIPTION' => 'N',
        'COMPONENT_TEMPLATE' => 'banners',
        'SET_LAST_MODIFIED' => 'N',
        'COMPOSITE_FRAME_MODE' => 'A',
        'COMPOSITE_FRAME_TYPE' => 'AUTO',
        'PAGER_BASE_LINK_ENABLE' => 'N',
        'SHOW_404' => 'N',
        'MESSAGE_404' => '',
    ],
    false,
    ['ACTIVE_COMPONENT' => 'Y', 'HIDE_ICONS' => 'Y']
);
