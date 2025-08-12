<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);
global $arTheme;

$arSection = $arElement = [];

$arExtensions = ['catalog'];
TSolution\Extensions::init($arExtensions); 

$arRegion = TSolution\Regionality::getCurrentRegion();

// set params from module
TSolution\Functions::replaceDetailParams($arParams);

$_SESSION['BLOG_MAX_IMAGE_SIZE'] = $arParams['MAX_IMAGE_SIZE'] ?? 0.5;

if ($arResult["VARIABLES"]["ELEMENT_ID"] > 0) {
	$arElementFilter = array("IBLOCK_ID" => $arParams["IBLOCK_ID"], "ID" => $arResult["VARIABLES"]["ELEMENT_ID"]);
}
elseif (strlen(trim($arResult["VARIABLES"]["ELEMENT_CODE"])) > 0) {
	$arElementFilter = array("IBLOCK_ID" => $arParams["IBLOCK_ID"], "=CODE" => $arResult["VARIABLES"]["ELEMENT_CODE"]);
}

if ($arParams['SHOW_DEACTIVATED'] !== 'Y') {
	$arElementFilter['ACTIVE'] = 'Y';
}

if (!strlen($arParams['FILTER_NAME'])) {
	$arParams['FILTER_NAME'] = 'arrFilter';
}
if ($GLOBALS[$arParams['FILTER_NAME']]) {
	$arElementFilter = array_merge($arElementFilter, $GLOBALS[$arParams['FILTER_NAME']]);
}

$arElement = TSolution\Cache::CIBLockElement_GetList(
	[
		'CACHE' => [
			'MULTI' => 'N',
			'TAG' => TSolution\Cache::GetIBlockCacheTag($arParams['IBLOCK_ID']),
		],
	],
	TSolution::makeElementFilterInRegion($arElementFilter),
	false,
	false,
	[
		"ID", "IBLOCK_ID", "IBLOCK_SECTION_ID", "NAME", "PREVIEW_TEXT", "PREVIEW_PICTURE", "DETAIL_PICTURE"
	]
);

if (!$arElement) {
	\Bitrix\Iblock\Component\Tools::process404(
		""
		,($arParams["SET_STATUS_404"] === "Y")
		,($arParams["SET_STATUS_404"] === "Y")
		,($arParams["SHOW_404"] === "Y")
		,$arParams["FILE_404"]
	);
}

if ($arElement["IBLOCK_SECTION_ID"]) {
	$sid = ((isset($arElement["IBLOCK_SECTION_ID_SELECTED"]) && $arElement["IBLOCK_SECTION_ID_SELECTED"]) ? $arElement["IBLOCK_SECTION_ID_SELECTED"] : $arElement["IBLOCK_SECTION_ID"]);
	$arSection = TSolution\Cache::CIBlockSection_GetList(array('CACHE' => array("MULTI" =>"N", "TAG" => TSolution\Cache::GetIBlockCacheTag($arParams["IBLOCK_ID"]))), array('GLOBAL_ACTIVE' => 'Y', "ID" => $sid, "IBLOCK_ID" => $arElement["IBLOCK_ID"]), false, array("ID", "IBLOCK_ID", "NAME", "IBLOCK_SECTION_ID", "SECTION_PAGE_URL", "DEPTH_LEVEL", "LEFT_MARGIN", "RIGHT_MARGIN"));
}

include_once 'element_normal.php';
