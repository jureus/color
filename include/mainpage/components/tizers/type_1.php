<?
$blockOptions = TSolution\Mainpage\Factory::create()->getThemeBlockOptions('TIZERS');
$templateType = $blockOptions['TEMPLATE']['VALUE'];
$blockTemplateOptions = $blockOptions['TEMPLATE']['LIST'][$blockOptions['TEMPLATE']['VALUE']];
$arParamTheme = ['VIEW' => $templateType] + $blockTemplateOptions;

$bShowAll = $blockTemplateOptions['ADDITIONAL_OPTIONS']['LINES_COUNT']['VALUE'] === 'ALL';
$linesCount = $bShowAll ? 9999 : (intval($blockTemplateOptions['ADDITIONAL_OPTIONS']['LINES_COUNT']['VALUE']) ?: 1);
$elementsCount = intval($blockTemplateOptions['ADDITIONAL_OPTIONS']['ELEMENTS_COUNT']['VALUE']) ?: 4;
$newsCount = $linesCount*$elementsCount;

$APPLICATION->IncludeComponent(
	"bitrix:news.list",
	"tizers-list",
	array(
		"IBLOCK_TYPE" => "aspro_premier_content",
		"IBLOCK_ID" => "3",
		"NEWS_COUNT" => $newsCount,
		"SORT_BY1" => "SORT",
		"SORT_ORDER1" => "ASC",
		"SORT_BY2" => "ID",
		"SORT_ORDER2" => "ASC",
		"FILTER_NAME" => "arFrontFilter",
		"FIELD_CODE" => array(
			0 => "NAME",
			1 => "PREVIEW_TEXT",
			2 => "PREVIEW_PICTURE",
			3 => "DETAIL_TEXT",
			4 => "DETAIL_PICTURE",
			5 => "",
		),
		"PROPERTY_CODE" => array(
			0 => "LINK",
			1 => "TYPE",
			2 => "TIZER_ICON",
			3 => "",
		),
		"CHECK_DATES" => "Y",
		"DETAIL_URL" => "",
		"AJAX_MODE" => "N",
		"AJAX_OPTION_JUMP" => "N",
		"AJAX_OPTION_STYLE" => "Y",
		"AJAX_OPTION_HISTORY" => "N",
		"CACHE_TYPE" => "A",
		"CACHE_TIME" => "3600000",
		"CACHE_FILTER" => "Y",
		"CACHE_GROUPS" => "N",
		"PREVIEW_TRUNCATE_LEN" => "",
		"ACTIVE_DATE_FORMAT" => "j F Y",
		"SET_TITLE" => "N",
		"SET_STATUS_404" => "N",
		"INCLUDE_IBLOCK_INTO_CHAIN" => "N",
		"ADD_SECTIONS_CHAIN" => "N",
		"HIDE_LINK_WHEN_NO_DETAIL" => "N",
		"PARENT_SECTION" => "",
		"PARENT_SECTION_CODE" => "",
		"INCLUDE_SUBSECTIONS" => "N",
		"PAGER_TEMPLATE" => "ajax",
		"DISPLAY_TOP_PAGER" => "N",
		"DISPLAY_BOTTOM_PAGER" => "N",
		"PAGER_TITLE" => "",
		"PAGER_SHOW_ALWAYS" => "N",
		"PAGER_DESC_NUMBERING" => "N",
		"PAGER_DESC_NUMBERING_CACHE_TIME" => "3600000",
		"PAGER_SHOW_ALL" => "N",
		"AJAX_OPTION_ADDITIONAL" => "",
		"SET_BROWSER_TITLE" => "N",
		"SET_META_KEYWORDS" => "N",
		"SET_META_DESCRIPTION" => "N",
		"COMPONENT_TEMPLATE" => "tizers-list",
		"SET_LAST_MODIFIED" => "N",
		"STRICT_SECTION_CHECK" => "N",
		"PAGER_BASE_LINK_ENABLE" => "N",
		"SHOW_404" => "N",
		"MESSAGE_404" => "",
		"VIEW_TYPE" => "FROM_THEME",
		"THEME" => array(
			"TYPE" => $templateType,
			"BORDERED" => $blockTemplateOptions["ADDITIONAL_OPTIONS"]["BORDERED"]["VALUE"]??null,
			"FON" => $blockTemplateOptions["ADDITIONAL_OPTIONS"]["FON"]["VALUE"]??null,
			"IMAGE_POSITION" => $blockTemplateOptions["ADDITIONAL_OPTIONS"]["IMAGES_POSITION"]["VALUE"]??null,
			"ELEMENTS_COUNT" => $blockTemplateOptions["ADDITIONAL_OPTIONS"]["ELEMENTS_COUNT"]["VALUE"]??null,
			"LINES_COUNT" => $blockTemplateOptions["ADDITIONAL_OPTIONS"]["LINES_COUNT"]["VALUE"]??null,
		),
		"MOBILE_SCROLLED" => true,
		"MAXWIDTH_WRAP" => "Y",
		"COMPOSITE_FRAME_MODE" => "A",
		"COMPOSITE_FRAME_TYPE" => "AUTO"
	),
	false
);?>
