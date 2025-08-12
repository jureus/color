<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    exit;
}

global $arTheme;

// set config params & restore catalog list props after news.detail
$arParams = [];
$arParams = array_merge(
    $arParams,
    $arConfig['PARAMS'],
    [
        'PROPERTY_CODE' => $arParams['PROPERTY_CODE'],
    ]
);
// set params from module
$arParams['IBLOCK_ID'] = TSolution::GetFrontParametrValue('CATALOG_IBLOCK_ID');

TSolution\Functions::replaceListParams($arParams, []);

$bSlider = TSolution::GetFrontParametrValue('VIEW_LINKED_GOODS') === 'catalog_slider' && !$arParams['IS_CATALOG'];
if ($bSlider) {
    $arParams['DISPLAY_BOTTOM_PAGER'] = 'N';

    if (!TSolution::isMobileTemplate()) {
        $arParams['TYPE_SKU'] = 'TYPE_2';
    }
} else {
    $arParams['ITEM_HOVER_SHADOW'] = true;
}

// template & parent component
$template = $arConfig['COMPONENT_TEMPLATE'] ?: ($arParams['DISPLAY'] ?: 'catalog_block');
$parentComponent = $arConfig['PARENT_COMPONENT'] ?? false;
if (
    is_string($arConfig['PARENT_COMPONENT'])
    && strlen($arConfig['PARENT_COMPONENT'] ?? '')
    && strlen($arConfig['PARENT_COMPONENT_TEMPLATE'] ?? '')
    && strlen($arConfig['PARENT_COMPONENT_PAGE'] ?? '')
) {
    $parentComponent = new CBitrixComponent();
    if ($parentComponent->InitComponent($arConfig['PARENT_COMPONENT'])) {
        $parentComponent->setTemplateName($arConfig['PARENT_COMPONENT_TEMPLATE']);
        $parentComponent->initComponentTemplate($arConfig['PARENT_COMPONENT_PAGE'], SITE_ID);
    }
}

$filterName = $arParams['FILTER_NAME'] ?? 'arrGoodsFilter';
$GLOBALS[$filterName] = TSolution\Regionality::mergeFilterWithRegionFilter($GLOBALS[$filterName]);
?>
<?$APPLICATION->IncludeComponent(
    'bitrix:catalog.section',
    $template,
    [
        'CACHE_TYPE' => 'A',
        'CACHE_TIME' => '36000000',
        'CACHE_FILTER' => 'Y',
        'CACHE_GROUPS' => 'N',
        'DETAIL_URL' => '',
        'FILTER_NAME' => $filterName,
        'HIT_PROP' => 'HIT',
        'IBLOCK_TYPE' => 'aspro_premier_catalog',
        'IBLOCK_ID' => $arParams['CATALOG_IBLOCK_ID'] ?? TSolution::GetFrontParametrValue('CATALOG_IBLOCK_ID'),
        'PAGE_ELEMENT_COUNT' => $arParams['LINKED_CATALOG_COUNT'] ?? TSolution::GetFrontParametrValue('COUNT_LINKED_GOODS') ?? '20',
        'PROPERTY_CODE' => $arParams['PROPERTY_CODE'],
        'ELEMENT_SORT_FIELD' => $arParams['ELEMENT_SORT_FIELD'] ?? 'SORT',
        'ELEMENT_SORT_ORDER' => $arParams['ELEMENT_SORT_ORDER'] ?? 'ASC',
        'ELEMENT_SORT_FIELD2' => 'ID',
        'ELEMENT_SORT_ORDER2' => 'DESC',
        'TYPE_SKU' => $arParams['TYPE_SKU'] ?? 'TYPE_1',
        // "SECTION_ID" => "",
        // "SECTION_CODE" => "",
        'FIELD_CODE' => $arParams['LINKED_FIELD_CODE'] ?? $arParams['LIST_FIELD_CODE'] ?? $arParams['FIELD_CODE'],
        'ELEMENTS_TABLE_TYPE_VIEW' => 'FROM_MODULE',
        'SHOW_SECTION' => 'Y',
        'COUNT_IN_LINE' => '',
        'LINE_ELEMENT_COUNT' => $arParams['ELEMENT_IN_ROW'] ?? 4,
        'STORES' => $arParams['STORES'],
        'PRICE_CODE' => $arParams['PRICE_CODE'],
        'SHOW_OLD_PRICE' => $arParams['SHOW_OLD_PRICE'],
        'SHOW_DISCOUNT_TIME' => $arParams['SHOW_DISCOUNT_TIME'],
        'SHOW_DISCOUNT_PERCENT' => $arParams['SHOW_DISCOUNT_PERCENT'],
        'SHOW_PREVIEW_TEXT' => 'N',
        'SHOW_GALLERY' => $arParams['SHOW_GALLERY'],
        'MAX_GALLERY_ITEMS' => $arParams['MAX_GALLERY_ITEMS'],
        'ADD_PICT_PROP' => $arParams['ADD_PICT_PROP'],
        'OFFER_ADD_PICT_PROP' => $arParams['OFFER_ADD_PICT_PROP'],
        'DISPLAY_TOP_PAGER' => 'N',
        'DISPLAY_BOTTOM_PAGER' => $arParams['DISPLAY_BOTTOM_PAGER'] ?? 'Y',
        'PAGER_TITLE' => '',
        'PAGER_TEMPLATE' => 'ajax',
        'PAGER_SHOW_ALWAYS' => 'N',
        'PAGER_DESC_NUMBERING' => 'N',
        'PAGER_DESC_NUMBERING_CACHE_TIME' => '36000',
        'PAGER_SHOW_ALL' => 'N',
        'INCLUDE_SUBSECTIONS' => 'Y',
        'SHOW_ALL_WO_SECTION' => 'Y',
        'SECTION_COUNT_ELEMENTS' => $arParams['SECTION_COUNT_ELEMENTS'],
        'META_KEYWORDS' => '',
        'META_DESCRIPTION' => '',
        'BROWSER_TITLE' => '',
        'ADD_SECTIONS_CHAIN' => 'N',
        'DISPLAY_COMPARE' => $arParams['DISPLAY_COMPARE'],
        'SHOW_FAVORITE' => $arParams['SHOW_FAVORITE'],
        'CONVERT_CURRENCY' => $arParams['CONVERT_CURRENCY'],
        'CURRENCY_ID' => $arParams['CURRENCY_ID'],
        'PRICE_VAT_INCLUDE' => $arParams['PRICE_VAT_INCLUDE'],
        'HIDE_NOT_AVAILABLE' => $arParams['HIDE_NOT_AVAILABLE'],
        'HIDE_NOT_AVAILABLE_OFFERS' => $arParams['HIDE_NOT_AVAILABLE_OFFERS'],
        'SHOW_HINTS' => $arParams['SHOW_HINTS'],

        'SHOW_ONE_CLICK_BUY' => $arParams['SHOW_ONE_CLICK_BUY'],
        'USE_FAST_VIEW_PAGE_DETAIL' => $arParams['USE_FAST_VIEW_PAGE_DETAIL'],
        'EXPRESSION_FOR_FAST_VIEW' => $arParams['EXPRESSION_FOR_FAST_VIEW'],

        'SHOW_RATING' => $arParams['SHOW_RATING'],
        'OPT_BUY' => $arParams['OPT_BUY'],

        'SKU_IBLOCK_ID' => $arParams['SKU_IBLOCK_ID'],
        'SKU_TREE_PROPS' => $arParams['SKU_TREE_PROPS'],
        'SKU_PROPERTY_CODE' => $arParams['SKU_PROPERTY_CODE'],

        'OFFER_TREE_PROPS' => $arParams['SKU_TREE_PROPS'],
        'OFFERS_PROPERTY_CODE' => $arParams['SKU_PROPERTY_CODE'],
        'OFFERS_FIELD_CODE' => array_merge(['ID', 'NAME'], (array) $arParams['LIST_OFFERS_FIELD_CODE']),
        'OFFERS_SORT_FIELD' => $arParams['SKU_SORT_FIELD'],
        'OFFERS_SORT_ORDER' => $arParams['SKU_SORT_ORDER'],
        'OFFERS_SORT_FIELD2' => $arParams['SKU_SORT_FIELD2'],
        'OFFERS_SORT_ORDER2' => $arParams['SKU_SORT_ORDER2'],

        'DOTS_0' => 'Y',
        'DOTS_380' => 'Y',
        'DOTS_768' => 'Y',
        'DOTS_1200' => 'Y',
        'ELEMENT_IN_ROW' => $arParams['ELEMENT_IN_ROW'] ?? 4,
        'AJAX_REQUEST' => $arParams['IS_AJAX'],
        'TEXT_CENTER' => false,
        'IMG_CORNER' => $arParams['IMG_CORNER'] ?? false,
        'GRID_GAP' => '20',
        'GRID_GAP_MOBILE' => '20',
        'ROW_VIEW' => true,
        'BORDERED' => true,
        'ITEM_HOVER_SHADOW' => $arParams['ITEM_HOVER_SHADOW'],
        'DARK_HOVER' => false,
        'ROUNDED' => true,
        'ROUNDED_IMAGE' => true,
        'ITEM_PADDING' => true,
        'MAXWIDTH_WRAP' => false,
        'MOBILE_SCROLLED' => false,
        'NARROW' => 'Y',
        'IS_CATALOG_PAGE' => 'N',
        'ITEMS_OFFSET' => true,
        'IMAGES' => 'PICTURE',
        'IMAGE_POSITION' => 'LEFT',
        'SHOW_PREVIEW' => true,
        'SHOW_TITLE' => false,
        'TITLE_POSITION' => '',
        'TITLE' => '',
        'RIGHT_TITLE' => '',
        'RIGHT_LINK' => '',
        'POSITION_BTNS' => '4',
        'CHECK_REQUEST_BLOCK' => $arParams['CHECK_REQUEST_BLOCK'],
        'IS_AJAX' => TSolution::checkAjaxRequest(),
        'SHOW_PROPS_TABLE' => $arParams['SHOW_PROPS_TABLE'],

        'ORDER_VIEW' => $arParams['ORDER_VIEW'],
        'USE_REGION' => $arParams['USE_REGION'],

        'NO_USE_SHCEMA_ORG' => 'Y',

        'COMPATIBLE_MODE' => $arParams['COMPATIBLE_MODE'] ?? 'Y',
        'USE_PRICE_COUNT' => $arParams['USE_PRICE_COUNT'],
        'SHOW_PRICE_COUNT' => $arParams['SHOW_PRICE_COUNT'],
        'SHOW_POPUP_PRICE' => $arParams['SHOW_POPUP_PRICE'],

        'NAME_SIZE' => '18',
        'SUBTITLE' => '',

        'SLIDER' => $bSlider,
        'SLIDER_LOOP' => 'Y',
        'SLIDER_BUTTONS_BORDERED' => false,
        'IS_COMPACT_SLIDER' => false,
        'ITEM_0' => $arParams['ITEM_0'] ?? '2',
        'ITEM_380' => $arParams['ITEM_380'] ?? '2',
        'ITEM_768' => $arParams['ITEM_768'] ?? '3',

        'ELEMENTS_ROW' => 1,

        'CURRENT_BASE_PAGE' => TSolution\CacheableUrl::get(),
        'PAGER_BASE_LINK' => TSolution\CacheableUrl::get(),
        'PAGER_BASE_LINK_ENABLE' => 'Y',
        'SET_SKU_TITLE' => $arParams['SET_SKU_TITLE'],
        'ADD_PROPERTIES_TO_BASKET' => ($arParams['ADD_PROPERTIES_TO_BASKET'] ?? (TSolution::GetFrontParametrValue('ADD_PROPERTIES_TO_BASKET') ?: 'N')),
        'PRODUCT_PROPS_VARIABLE' => ($arParams['PRODUCT_PROPS_VARIABLE'] ?? (TSolution::GetFrontParametrValue('PRODUCT_PROPS_VARIABLE') ?: 'prop')),
        'PARTIAL_PRODUCT_PROPERTIES' => ($arParams['PARTIAL_PRODUCT_PROPERTIES'] ?? (TSolution::GetFrontParametrValue('PARTIAL_PRODUCT_PROPERTIES') ?: 'N')),
        'PRODUCT_PROPERTIES' => ($arParams['PRODUCT_PROPERTIES'] ?? explode(',', TSolution::GetFrontParametrValue('PRODUCT_PROPERTIES'))),
        'OFFERS_CART_PROPERTIES' => ($arParams['OFFERS_CART_PROPERTIES'] ?? explode(',', TSolution::GetFrontParametrValue('OFFERS_CART_PROPERTIES'))),
        'ACTION_VARIABLE' => $arParams['ACTION_VARIABLE'] ?? 'action',
        'POPUP_PRICE_STICKY' => $arParams['POPUP_PRICE_STICKY'] ?? 'N',
    ],
    $parentComponent, ['HIDE_ICONS' => 'Y']
); ?>
