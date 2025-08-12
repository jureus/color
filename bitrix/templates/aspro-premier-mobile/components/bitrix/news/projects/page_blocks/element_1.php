<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Localization\Loc,
	Aspro\Premier\Functions\ExtComponentParameter;

if (
	!isset($arParams['SHOW_MAP_DETAIL']) 
	|| $arParams['SHOW_MAP_DETAIL'] === 'FROM_THEME'
) {
	$arParams['SHOW_MAP_DETAIL'] = TSolution::getFrontParametrValue("SHOW_PROJECTS_MAP_DETAIL");
}

if (
	!isset($arParams['USE_DETAIL_TABS'])
	|| $arParams['USE_DETAIL_TABS'] === 'FROM_MODULE'
) {
	$arParams['USE_DETAIL_TABS'] = TSolution::getFrontParametrValue('USE_DETAIL_TABS_PROJECTS');
}

if (
	!isset($arParams['MAP_TYPE'])
	|| $arParams['MAP_TYPE'] === 'FROM_THEME'
) {
	$arParams['MAP_TYPE'] = TSolution::getFrontParametrValue('CONTACTS_TYPE_MAP');
}
?>
<?$APPLICATION->IncludeComponent(
	"bitrix:news.detail",
	"news",
	Array(
		"S_ORDER_SERVISE" => $arParams["S_ORDER_SERVISE"],
		"GRUPPER_PROPS" => $arParams["GRUPPER_PROPS"],
		"USE_DETAIL_TABS" => $arParams['USE_DETAIL_TABS'],
		"SHOW_CATEGORY" => $arParams['SHOW_CATEGORY'],
		"DETAIL_USE_TAGS" => $arParams['DETAIL_USE_TAGS'],
		"SHOW_DOPS" => $arParams["SHOW_DOPS"],
		"T_MAP_ANCHOR_TEXT" => $arParams['T_MAP_ANCHOR_TEXT'] ?: GetMessage('T_MAP_ANCHOR_TEXT_DEFAULT'),
		"TAB_DOPS_NAME" => $arParams["TAB_DOPS_NAME"],
		"FORM_ID_ORDER_SERVISE" => ($arParams["FORM_ID_ORDER_SERVISE"] ? $arParams["FORM_ID_ORDER_SERVISE"] : "aspro_premier_order_services"),
		"VISIBLE_PROP_COUNT" => $arParams['VISIBLE_PROP_COUNT'] ?? "6",
		"DISPLAY_DATE" => $arParams["DISPLAY_DATE"],
		"DISPLAY_NAME" => $arParams["DISPLAY_NAME"],
		"DISPLAY_PICTURE" => $arParams["DISPLAY_PICTURE"],
		"DISPLAY_PREVIEW_TEXT" => $arParams["DISPLAY_PREVIEW_TEXT"],
		"DETAIL_DOCS_PROP" => $arParams["DOCS_PROP_CODE"],
		"IBLOCK_TYPE" => $arParams["IBLOCK_TYPE"],
		"IBLOCK_ID" => $arParams["IBLOCK_ID"],

		"SKU_IBLOCK_ID"	=>	$arParams["SKU_IBLOCK_ID"],
		"SKU_TREE_PROPS"	=>	$arParams["SKU_TREE_PROPS"],
		"SKU_PROPERTY_CODE"	=>	$arParams["SKU_PROPERTY_CODE"],
		"SKU_SORT_FIELD" => $arParams["SKU_SORT_FIELD"],
		"SKU_SORT_ORDER" => $arParams["SKU_SORT_ORDER"],
		"SKU_SORT_FIELD2" => $arParams["SKU_SORT_FIELD2"],
		"SKU_SORT_ORDER2" =>$arParams["SKU_SORT_ORDER2"],

		"FIELD_CODE" => $arParams["DETAIL_FIELD_CODE"],
		"PROPERTY_CODE" => $arParams["DETAIL_PROPERTY_CODE"],
		"DETAIL_URL"	=>	$arResult["FOLDER"].$arResult["URL_TEMPLATES"]["detail"],
		"SECTION_URL"	=>	$arResult["FOLDER"].$arResult["URL_TEMPLATES"]["section"],
		"META_KEYWORDS" => $arParams["META_KEYWORDS"],
		"META_DESCRIPTION" => $arParams["META_DESCRIPTION"],
		"BROWSER_TITLE" => $arParams["BROWSER_TITLE"],
		"DISPLAY_PANEL" => $arParams["DISPLAY_PANEL"],
		"SET_CANONICAL_URL" => $arParams["DETAIL_SET_CANONICAL_URL"],
		'STRICT_SECTION_CHECK' => (isset($arParams['STRICT_SECTION_CHECK']) ? $arParams['STRICT_SECTION_CHECK'] : ''),
		"SECTION_ID" => $arResult["VARIABLES"]["SECTION_ID"],
		"SECTION_CODE" => $arResult["VARIABLES"]["SECTION_CODE"],
		"SET_LAST_MODIFIED" => $arParams["SET_LAST_MODIFIED"],
		"SET_TITLE" => $arParams["SET_TITLE"],
		"SET_STATUS_404" => $arParams["SET_STATUS_404"],
		"INCLUDE_IBLOCK_INTO_CHAIN" => $arParams["INCLUDE_IBLOCK_INTO_CHAIN"],
		"ADD_SECTIONS_CHAIN" => $arParams["ADD_SECTIONS_CHAIN"],
		"ADD_ELEMENT_CHAIN" => $arParams["ADD_ELEMENT_CHAIN"],
		"ACTIVE_DATE_FORMAT" => $arParams["DETAIL_ACTIVE_DATE_FORMAT"],
		"CACHE_TYPE" => $arParams["CACHE_TYPE"],
		"CACHE_TIME" => $arParams["CACHE_TIME"],
		"CACHE_GROUPS" => $arParams["CACHE_GROUPS"],
		"USE_PERMISSIONS" => $arParams["USE_PERMISSIONS"],
		"GROUP_PERMISSIONS" => $arParams["GROUP_PERMISSIONS"],
		"DISPLAY_TOP_PAGER" => $arParams["DETAIL_DISPLAY_TOP_PAGER"],
		"DISPLAY_BOTTOM_PAGER" => $arParams["DETAIL_DISPLAY_BOTTOM_PAGER"],
		"PAGER_TITLE" => $arParams["DETAIL_PAGER_TITLE"],
		"PAGER_SHOW_ALWAYS" => "N",
		"PAGER_TEMPLATE" => $arParams["DETAIL_PAGER_TEMPLATE"],
		"PAGER_SHOW_ALL" => $arParams["DETAIL_PAGER_SHOW_ALL"],
		"CHECK_DATES" => $arParams["CHECK_DATES"],
		"ELEMENT_ID" => $arResult["VARIABLES"]["ELEMENT_ID"],
		"ELEMENT_CODE" => $arResult["VARIABLES"]["ELEMENT_CODE"],
		"IBLOCK_URL" => $arResult["FOLDER"].$arResult["URL_TEMPLATES"]["news"],
		"USE_SHARE" 			=> $arParams["USE_SHARE"],
		"USE_RSS"				=> $arParams["USE_RSS"],
		"SHARE_HIDE" 			=> $arParams["SHARE_HIDE"],
		"SHARE_TEMPLATE" 		=> $arParams["SHARE_TEMPLATE"],
		"SHARE_HANDLERS" 		=> $arParams["SHARE_HANDLERS"],
		"SHARE_SHORTEN_URL_LOGIN"	=> $arParams["SHARE_SHORTEN_URL_LOGIN"],
		"SHARE_SHORTEN_URL_KEY" => $arParams["SHARE_SHORTEN_URL_KEY"],
		"GALLERY_TYPE" => $arParams["GALLERY_TYPE"],
		"SALES_IBLOCK_ID" => $arParams["SALES_IBLOCK_ID"],
		"REVIEWS_IBLOCK_ID" => $arParams["REVIEWS_IBLOCK_ID"],
		"CATALOG_IBLOCK_ID" => $arParams["CATALOG_IBLOCK_ID"],
		"SERVICES_IBLOCK_ID" => $arParams["SERVICES_IBLOCK_ID"],
		"ARTICLES_IBLOCK_ID" => $arParams["ARTICLES_IBLOCK_ID"],
		"SALE_IBLOCK_ID" => ($arParams["SALE_IBLOCK_ID"] ? $arParams["SALE_IBLOCK_ID"] : TSolution\Cache::$arIBlocks[SITE_ID]["aspro_premier_content"]["aspro_premier_sales"][0]),
		"STUDY_IBLOCK_ID" => $arParams["STUDY_IBLOCK_ID"],
		"SHOW_ADDITIONAL_TAB" => $arParams["SHOW_ADDITIONAL_TAB"],
		"GOODS_TEMPLATE" => ($arParams["ELEMENTS_TABLE_TYPE_VIEW"] ? ($arParams["ELEMENTS_TABLE_TYPE_VIEW"] == "FROM_MODULE" ? TSolution::getFrontParametrValue('ELEMENTS_TABLE_TYPE_VIEW') : $arParams["ELEMENTS_TABLE_TYPE_VIEW"]) : "catalog_linked"),

		"DETAIL_BLOCKS_ORDER" => ($arParams["DETAIL_BLOCKS_ORDER"] ? $arParams["DETAIL_BLOCKS_ORDER"] : 'tabs,big_gallery,services,sale,articles,licenses,goods,map,comments'),
		"DETAIL_BLOCKS_TAB_ORDER" => ($arParams["DETAIL_BLOCKS_TAB_ORDER"] ? $arParams["DETAIL_BLOCKS_TAB_ORDER"] : 'desc,char,docs,video,reviews,custom_tab'),
		"DETAIL_BLOCKS_ALL_ORDER" => ($arParams["DETAIL_BLOCKS_ALL_ORDER"] ? $arParams["DETAIL_BLOCKS_ALL_ORDER"] : 'desc,char,reviews,big_gallery,video,services,sale,articles,docs,licenses,goods,custom_tab,map,comments'),

		"PROPERTIES_DISPLAY_TYPE" => $arParams["PROPERTIES_DISPLAY_TYPE"],
		"SHOW_BIG_GALLERY" => $arParams["SHOW_BIG_GALLERY"],
		"TYPE_BIG_GALLERY" => $arParams["TYPE_BIG_GALLERY"],
		"BIG_GALLERY_PROP_CODE" => $arParams["BIG_GALLERY_PROP_CODE"],
		"TOP_GALLERY_PROP_CODE" => $arParams["TOP_GALLERY_PROP_CODE"],
		"T_BIG_GALLERY" => ($arParams["T_BIG_GALLERY"] ? $arParams["T_BIG_GALLERY"] : GetMessage("T_BIG_GALLERY")),

		"COMMENTS_COUNT" => $arParams['COMMENTS_COUNT'],
		"DETAIL_USE_COMMENTS" => $arParams['DETAIL_USE_COMMENTS'],
		"FB_USE" => $arParams["DETAIL_FB_USE"],
		"VK_USE" => $arParams["DETAIL_VK_USE"],
		"BLOG_USE" => $arParams["DETAIL_BLOG_USE"],
		"BLOG_TITLE" => $arParams["DETAIL_BLOG_TITLE"],
		"BLOG_URL" => $arParams["DETAIL_BLOG_URL"],
		"BLOG_EMAIL_NOTIFY" => $arParams["DETAIL_BLOG_EMAIL_NOTIFY"],
		"FB_TITLE" => $arParams["DETAIL_FB_TITLE"],
		"FB_APP_ID" => $arParams["DETAIL_FB_APP_ID"],
		"VK_TITLE" => $arParams["DETAIL_VK_TITLE"],
		"VK_API_ID" => $arParams["DETAIL_VK_API_ID"],
		"SHOW_MAP" => $arParams['SHOW_MAP_DETAIL'],
		"MAP_TYPE" => $arParams['MAP_TYPE'],
		
		"ORDER_VIEW" => $bOrderViewBasket,
		"ORDER_BASKET" => false,
	) + 
	ExtComponentParameter::getComponentBlocksParams($arParams, [
		ExtComponentParameter::ORDER_BLOCK_ARTICLES,
		ExtComponentParameter::ORDER_BLOCK_BRANDS,
		ExtComponentParameter::ORDER_BLOCK_CHAR,
		ExtComponentParameter::ORDER_BLOCK_COMMENTS,
		ExtComponentParameter::ORDER_BLOCK_COLLECTIONS,
		ExtComponentParameter::ORDER_BLOCK_DESC,
		ExtComponentParameter::ORDER_BLOCK_DOCS,
		ExtComponentParameter::ORDER_BLOCK_DOPS,
		ExtComponentParameter::ORDER_BLOCK_FAQ,
		ExtComponentParameter::ORDER_BLOCK_GALLERY,
		ExtComponentParameter::ORDER_BLOCK_GOODS,
		ExtComponentParameter::ORDER_BLOCK_MAP,
		ExtComponentParameter::ORDER_BLOCK_NEWS,
		ExtComponentParameter::ORDER_BLOCK_ORDER_FORM,
		ExtComponentParameter::ORDER_BLOCK_REVIEWS,
		ExtComponentParameter::ORDER_BLOCK_SALE,
		ExtComponentParameter::ORDER_BLOCK_STAFF,
		ExtComponentParameter::ORDER_BLOCK_PROJECTS,
		ExtComponentParameter::ORDER_BLOCK_SERVICES,
		ExtComponentParameter::ORDER_BLOCK_TIZERS,
		ExtComponentParameter::ORDER_BLOCK_VACANCY,
		ExtComponentParameter::ORDER_BLOCK_VIDEO,
	]),
	$component
);?>