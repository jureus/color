<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

$bShowChilds = false;
$bShowPreviewText = false;
if ($arParams['SECTION_TYPE_VIEW'] === 'FROM_MODULE') {
	$viewType = TSolution::getFrontParametrValue('SECTION_TYPE_VIEW_SERVICES');
	$arParams['SECTION_ELEMENTS_COUNT'] = TSolution::getFrontParametrValue("SECTION_ELEMENTS_COUNT_SERVICES_{$viewType}");
	$arParams['SECTION_IMAGES'] = TSolution::getFrontParametrValue("SECTION_IMAGES_SERVICES_{$viewType}");
	$arParams['SECTION_BORDERED'] = TSolution::getFrontParametrValue("SECTION_BORDERED_SERVICES_{$viewType}");
	$arParams['SECTION_FON'] = TSolution::getFrontParametrValue("SECTION_FON_SERVICES_{$viewType}");
}
?>

<?$APPLICATION->IncludeComponent(
	"bitrix:catalog.section.list", 
	"services_list", 
	array(
		"IBLOCK_TYPE" => $arParams["IBLOCK_TYPE"],
		"IBLOCK_ID"	=> $arParams["IBLOCK_ID"],
		"CACHE_TYPE"	=>	$arParams["CACHE_TYPE"],
		"CACHE_TIME"	=>	$arParams["CACHE_TIME"],
		"CACHE_FILTER"	=>	$arParams["CACHE_FILTER"],
		"CACHE_GROUPS" => $arParams["CACHE_GROUPS"],
		"COUNT_ELEMENTS" => $arParams["SECTION_COUNT_ELEMENTS"],
		"FILTER_NAME"	=>	$arParams["FILTER_NAME"],
		"TOP_DEPTH" => $arParams["SECTION_TOP_DEPTH"],
		// "TOP_DEPTH" => 1,
		"SECTION_URL" => $arResult["FOLDER"].$arResult["URL_TEMPLATES"]["section"],
		"ADD_SECTIONS_CHAIN" => "N",
		"COMPONENT_TEMPLATE" => "services_list",
		"SECTION_ID" => $arResult["VARIABLES"]["SECTION_ID"],
		"SECTION_CODE" => $arResult["VARIABLES"]["SECTION_CODE"],
		"SECTION_FIELDS" => array(
			0 => "NAME",
			2 => "PICTURE",
			3 => "DESCRIPTION",
		),
		"SECTION_USER_FIELDS" => array(
			0 => "UF_CATALOG_ICON",
			1 => "",
		),
		"CHECK_REQUEST_BLOCK" => TSolution::checkRequestBlock("catalog_sections"),
		"IS_AJAX" => TSolution::checkAjaxRequest(),
		"COMPOSITE_FRAME_MODE" => "A",
		"COMPOSITE_FRAME_TYPE" => "AUTO",
		
		"MOBILE_SCROLLED" => false,
		"MAXWIDTH_WRAP" => "N",
		"SHOW_TITLE_IN_BLOCK" => "N",
		"ELEMENTS_IN_ROW" => $arParams['SECTION_ELEMENTS_COUNT'],
		"IMAGES" => $arParams["SECTION_IMAGES"],
		"BORDERED" => $arParams["SECTION_BORDERED"],
		"FON" => $arParams["SECTION_FON"],
	),
	false
);?>
