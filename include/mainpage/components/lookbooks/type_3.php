<?
use Bitrix\Main\SystemException;

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
	include_once '../../../../ajax/const.php';
	require($_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/prolog_before.php');
}

if (!include_once($_SERVER['DOCUMENT_ROOT'].SITE_TEMPLATE_PATH.'/vendor/php/solution.php')) {
	throw new SystemException('Error include solution constants');
}
?>
<?$APPLICATION->IncludeComponent(
	"aspro:tabs.premier", 
	"lookbooks", 
	array(
		"CACHE_FILTER" => "Y",
		"CACHE_GROUPS" => "N",
		"CACHE_TIME" => "36000000",
		"CACHE_TYPE" => "A",
		"COMPOSITE_FRAME_MODE" => "A",
		"COMPOSITE_FRAME_TYPE" => "AUTO",
		"DETAIL_URL" => "",
		"FILTER_NAME" => "arRegionLink",
		"HIT_PROP" => "HIT",
		"IBLOCK_ID" => "23",
		"IBLOCK_TYPE" => "aspro_premier_catalog",
		"PARENT_SECTION" => "",
		"FIELD_CODE" => array(
			0 => "NAME",
			1 => "PREVIEW_PICTURE",
			2 => "DETAIL_PICTURE",
			3 => "ACTIVE_FROM",
			4 => "",
		),
		"PROPERTY_CODE" => array(
			0 => "",
			1 => "PERIOD",
			2 => "SALE_NUMBER",
			3 => "REDIRECT",
			4 => "TOP_TEXT",
			5 => "LINK_GOODS",
			6 => "LINK_GOODS_FILTER",
			7 => "",
		),
		"ELEMENT_SORT_FIELD" => "SORT",
		"ELEMENT_SORT_FIELD2" => "ID",
		"ELEMENT_SORT_ORDER" => "ASC",
		"ELEMENT_SORT_ORDER2" => "ASC",
		"TITLE" => "Образы",
		"COMPONENT_TEMPLATE" => "lookbooks",
		"SECTION_ID" => "",
		"SECTION_CODE" => "",
		"ELEMENTS_TABLE_TYPE_VIEW" => "FROM_MODULE",
		"SHOW_SECTION" => "Y",
		"COUNT_IN_LINE" => "4",
		"RIGHT_LINK" => "lookbooks/",
		"SHOW_DISCOUNT_TIME" => "Y",
		"SHOW_OLD_PRICE" => "Y",
		"SHOW_PREVIEW_TEXT" => "Y",
		"SHOW_DISCOUNT_PRICE" => "Y",
		"SHOW_GALLERY" => "Y",
		"ADD_PICT_PROP" => "PHOTOS",
		"MAX_GALLERY_ITEMS" => "5",
		"TYPE_TEMPLATE" => "lookbooks-list-bg",
		"NARROW" => "FROM_THEME",
		"ITEMS_OFFSET" => "FROM_THEME",
		"TEXT_CENTER" => "FROM_THEME",
		"IMG_CORNER" => "FROM_THEME",
		"ELEMENT_IN_ROW" => "FROM_THEME",
		"COUNT_ROWS" => "FROM_THEME",
		"TABS_FILTER" => "SECTION",
		"BORDERED" => "FROM_THEME",
		"ELEMENTS_SOURCE" => "SHOW_ON_INDEX_PAGE",
		"PAGE_ELEMENT_COUNT" => "",
		"SHOW_TABS" => "FROM_THEME",
		"INDEX_PAGE_OPTIONS" => "LOOKBOOKS",
		"SHOW_SECTION_NAME" => "Y",
		"ELEMENTS_IN_ROW" => "FROM_THEME",
		"SHOW_TITLE_IN_BLOCK" => "FROM_THEME",
		"TITLE_POSITION" => "FROM_THEME",
		"CUSTOM_FILTER" => "{\"CLASS_ID\":\"CondGroup\",\"DATA\":{\"All\":\"AND\",\"True\":\"True\"},\"CHILDREN\":[{\"CLASS_ID\":\"CondIBSection\",\"DATA\":{\"logic\":\"Equal\",\"value\":481}}]}"
	),
	false
);?>