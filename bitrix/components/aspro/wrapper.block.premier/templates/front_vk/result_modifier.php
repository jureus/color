<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

TSolution\Utils::getThemeParams($arParams, [
	'API_TOKEN_VK',
	'BORDERED',
	'ELEMENTS_IN_ROW',
	'FON', 
	'GROUP_ID_VK',
	'OFFSET',
	'SHOW_TITLE',
	'TITLE_POSITION', 
	'VK_TEXT_LENGTH',
	'WIDE', 
]);
TSolution\Utils::setBottomPagerByLinesCount($arParams);