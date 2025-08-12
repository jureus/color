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

// offsers
$arComponentParams = array_merge($arComponentParams, [
	'OFFER_TREE_PROPS' => $arComponentParams['SKU_TREE_PROPS'],
	'OFFERS_FIELD_CODE' => ['ID', 'NAME'],
	'OFFERS_PROPERTY_CODE' => $arComponentParams['SKU_PROPERTY_CODE'],
	'OFFERS_SORT_FIELD' => $arComponentParams['SKU_SORT_FIELD'],
	'OFFERS_SORT_FIELD2' => $arComponentParams['SKU_SORT_FIELD2'],
	'OFFERS_SORT_ORDER' => $arComponentParams['SKU_SORT_ORDER'],
	'OFFERS_SORT_ORDER2' => $arComponentParams['SKU_SORT_ORDER2'],
]);

// meta
$arComponentParams = array_merge($arComponentParams, [
	'SHOW_ALL_WO_SECTION' => 'Y',
	'SET_META_KEYWORDS' => 'N',
	'SET_META_DESCRIPTION' => 'N',
	'SET_TITLE' => 'N',
	'SET_BROWSER_TITLE' => 'N',
]);

// visual
$arComponentParams = array_merge($arComponentParams, [
	'BORDERED' => 'Y',
	'SLIDER_LOOP' => 'Y',
    'SLIDER' => 'Y',
]);

// template
$arComponentParams = array_merge($arComponentParams, [
	'COMPONENT_TEMPLATE' => 'catalog_block',
	'SECTION_ID' => $GLOBALS[$arComponentParams['FILTER_NAME']]['SECTION_ID'],
]);

$APPLICATION->IncludeComponent(
	'bitrix:catalog.section',
	'catalog_slider',
	$arComponentParams,
	false,
	[
		'HIDE_ICONS' => 'Y'
	]
);
