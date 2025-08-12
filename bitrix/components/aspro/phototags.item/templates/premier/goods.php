<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Loader,
	Bitrix\Main\Localization\Loc,
	Bitrix\Main\SystemException;

Loc::loadMessages(__FILE__);

if (!include_once($_SERVER['DOCUMENT_ROOT'].SITE_TEMPLATE_PATH.'/vendor/php/solution.php')) {
	throw new SystemException('Error include solution constants');
}

if (!Loader::includeModule(VENDOR_MODULE_ID)) {
	throw new SystemException('Error include module '.VENDOR_MODULE_ID);
}

TSolution\Extensions::register();
if (class_exists('TSolution\ExtensionsMobile')) {
	TSolution\ExtensionsMobile::register();
}

$GLOBALS['TAGS_CATALOG_ITEMS'] = [
	'=ID' => $arResult['PRODUCTS_IDS'],
];

if ($arResult['PRODUCTS_IDS']) {
	$GLOBALS['TAGS_CATALOG_ITEMS']['OFFERS_ID'] = $arResult['PRODUCTS_IDS'];
}

$GLOBALS['APPLICATION']->RestartBuffer();
$GLOBALS['APPLICATION']->ShowAjaxHead();

TSolution\Functions::showBlockHtml([
	'FILE' => '/detail_linked_goods.php',
	'PARAMS' => [
		'FILTER_NAME' => 'TAGS_CATALOG_ITEMS',
		'AJAX' => 'N',
		'ELEMENT_IN_ROW' => 1,
		"ELEMENT_SORT_FIELD" => 'SORT',
		"ELEMENT_SORT_ORDER" => 'ASC',
		
		'OPT_BUY' => 'N',
		'SHOW_FAVORITE' => 'N',
		'DISPLAY_COMPARE' => 'N',
		'SHOW_RATING' => 'N',
		'SHOW_DISCOUNT_TIME' => 'N',
		'NO_USE_SHCEMA_ORG' => 'Y',
		'SHOW_GALLERY' => 'Y',
		'TYPE_SKU' => 'TYPE_1',
		"ITEM_HOVER_SHADOW" => true,
		"SHOW_PROPS_TABLE" => strtolower('NOT'),
		'DISPLAY_BOTTOM_PAGER' => 'N',
	],
	'COMPONENT_TEMPLATE' => 'tags_catalog_list',
	'PARENT_COMPONENT' => $this->__component,
]);
