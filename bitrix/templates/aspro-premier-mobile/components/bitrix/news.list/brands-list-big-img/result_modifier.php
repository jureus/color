<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

TSolution\Utils::getThemeParams($arParams, [
	'BORDERED', 
	'ELEMENTS_IN_ROW', 
	'FON', 
	'SHOW_TITLE_IN_BLOCK', 
	'TITLE_POSITION', 
]);
TSolution\Utils::setBottomPagerByLinesCount($arParams);

foreach ($arResult['ITEMS'] as $key => $arItem) {
	TSolution::getFieldImageData($arResult['ITEMS'][$key], array('PREVIEW_PICTURE'));
}
