<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

$arComponentParams = $arParams;
$arGlobalFilter = $bAjax ? $request->getPost("GLOBAL_FILTER") : $request->getQuery('GLOBAL_FILTER');

if (!is_array($arGlobalFilter) && strlen($arGlobalFilter)) {
    $arGlobalFilter = $signer->unsignParameters($this->__component->getName(), $arGlobalFilter);
}

if ($request['GLOBAL_FILTER']) {
    $GLOBALS[$arComponentParams['FILTER_NAME']] = $signer->unsignParameters($this->__component->getName(), $request['GLOBAL_FILTER']);
}

if (is_array($arGlobalFilter) && $arGlobalFilter) {
    $GLOBALS[$arComponentParams["FILTER_NAME"]] = $arGlobalFilter;
}

if ($bAjax && $request->getPost("FILTER_HIT_PROP")) {
    $arComponentParams["FILTER_HIT_PROP"] = $request->getPost("FILTER_HIT_PROP");
}

if ($bAjax && $request['AJAX_POST'] !== 'Y') {
    $arComponentParams['AJAX_REQUEST'] = 'Y';
}

// set params from module
TSolution\Functions::replaceListParams($arComponentParams, ['PROPERTY_CODE' => 'PROPERTY_CODE']);

$arComponentParams["OFFER_TREE_PROPS"] = $arComponentParams['SKU_TREE_PROPS'];
$arComponentParams["OFFERS_PROPERTY_CODE"] = $arComponentParams['SKU_PROPERTY_CODE'];
$arComponentParams["OFFERS_FIELD_CODE"] = ['ID', 'NAME'];
$arComponentParams["OFFERS_SORT_FIELD"] = $arComponentParams['SKU_SORT_FIELD'];
$arComponentParams["OFFERS_SORT_ORDER"] = $arComponentParams['SKU_SORT_ORDER'];
$arComponentParams["OFFERS_SORT_FIELD2"] = $arComponentParams['SKU_SORT_FIELD2'];
$arComponentParams["OFFERS_SORT_ORDER2"] = $arComponentParams['SKU_SORT_ORDER2'];
$arComponentParams['SHOW_ALL_WO_SECTION'] = 'Y';
$arComponentParams['SET_META_KEYWORDS'] = "N";
$arComponentParams['SET_META_DESCRIPTION'] = "N";
$arComponentParams['ELEMENTS_IN_ROW'] = $arComponentParams['ELEMENT_IN_ROW'];
$arComponentParams['MAXWIDTH_WRAP'] = "N";
$arComponentParams['SHOW_TITLE_IN_BLOCK'] = "N";
$arComponentParams["SHOW_TITLE"] = false;

$arComponentParams = array_merge($arComponentParams, [
    'COMPONENT_TEMPLATE' => 'lookbooks-list-card',
    'SECTION_ID' => $GLOBALS[$arComponentParams["FILTER_NAME"]]['SECTION_ID'],
]);

$APPLICATION->IncludeComponent(
    "bitrix:news.list",
    'lookbooks-list-card',
    $arComponentParams,
    false, 
    [
        "HIDE_ICONS" => "Y"
    ]
);
