<?
$blockOptions = TSolution\Mainpage\Factory::create()->getThemeBlockOptions('CATALOG_SECTIONS');
$blockTemplateOptions = $blockOptions['TEMPLATE']['LIST'][$blockOptions['TEMPLATE']['VALUE']];

$bShowAll = $blockTemplateOptions["ADDITIONAL_OPTIONS"]["LINES_COUNT"]["VALUE"] === 'ALL';
$linesCount = $bShowAll ? 9999 : (intval($blockTemplateOptions["ADDITIONAL_OPTIONS"]["LINES_COUNT"]["VALUE"]) ?: 1);
$elementsCount = $blockTemplateOptions["ADDITIONAL_OPTIONS"]["ELEMENTS_COUNT"]["VALUE"];
?>
<?$APPLICATION->IncludeComponent(
	"bitrix:catalog.section.list",
	"tile",
	array(
		"IBLOCK_TYPE" => "aspro_premier_catalog",
		"IBLOCK_ID" => "14",
		"CACHE_TYPE" => "A",
		"CACHE_TIME" => "3600000",
		"CACHE_FILTER" => "Y",
		"CACHE_GROUPS" => "N",
		"COUNT_ELEMENTS" => "Y",
		"FILTER_NAME" => "arrPopularSections",
		"TOP_DEPTH" => "2",
		"SECTION_URL" => "",
		"ADD_SECTIONS_CHAIN" => "N",
		"COMPONENT_TEMPLATE" => "tile",
		"SECTION_ID" => "",
		"SECTION_CODE" => "",
		"SECTION_FIELDS" => array(
			0 => "NAME",
			1 => "PICTURE",
			2 => "",
		),
		"SECTION_USER_FIELDS" => array(
			0 => "UF_POPULAR",
			1 => "UF_CATALOG_ICON",
			2 => "UF_TRANSPARENT_PICTURE",
			3 => "UF_SVG_INLINE",
			4 => "",
		),
		"ELEMENTS_IN_ROW" => "FROM_THEME",
		"BORDERED" => "FROM_THEME",
		"IMAGES" => "FROM_THEME",
		"IMAGE_ON_FON" => "FROM_THEME",
		"USE_CUSTOM_RESIZE" => "FROM_THEME",
		"SHOW_TITLE_IN_BLOCK" => "FROM_THEME",
		"TITLE_POSITION" => "FROM_THEME",
		"TITLE" => "Популярные категории",
		"RIGHT_TITLE" => "Весь каталог",
		"RIGHT_LINK" => "catalog/",
		"CHECK_REQUEST_BLOCK" => TSolution::checkRequestBlock("catalog_sections"),
		"IS_AJAX" => TSolution::checkAjaxRequest(),
		"THEME" => array(
			"BORDERED" => $blockTemplateOptions["ADDITIONAL_OPTIONS"]["BORDERED"]["VALUE"],
			"IMAGE_ON_FON" => $blockTemplateOptions["ADDITIONAL_OPTIONS"]["IMAGE_ON_FON"]["VALUE"],
			"IMAGES" => $blockTemplateOptions["ADDITIONAL_OPTIONS"]["IMAGES"]["VALUE"],
			"ELEMENTS_IN_ROW" => $blockTemplateOptions["ADDITIONAL_OPTIONS"]["ELEMENTS_COUNT"]["VALUE"],
			"SHOW_TITLE_IN_BLOCK" => $blockOptions["INDEX_BLOCK_OPTIONS"]["BOTTOM"]["SHOW_TITLE"]["VALUE"],
			"TITLE_POSITION" => $blockOptions["INDEX_BLOCK_OPTIONS"]["BOTTOM"]["TITLE_POSITION"]["VALUE"],
		),
		"COMPOSITE_FRAME_MODE" => "A",
		"COMPOSITE_FRAME_TYPE" => "AUTO",
		"COUNT_ELEMENTS_FILTER" => "CNT_ACTIVE",
		"SHOW_PREVIEW_TEXT" => "N",
		"ADDITIONAL_COUNT_ELEMENTS_FILTER" => "additionalCountFilter",
		"HIDE_SECTIONS_WITH_ZERO_COUNT_ELEMENTS" => "N",
		"SECTION_COUNT" => $linesCount*$elementsCount
	),
	false
);?>
