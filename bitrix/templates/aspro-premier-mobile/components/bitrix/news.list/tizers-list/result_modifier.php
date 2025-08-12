<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

$arParams['MAXWIDTH_WRAP'] = empty($arParams['MAXWIDTH_WRAP']) || $arParams['MAXWIDTH_WRAP'] !== 'N' ? 'Y' : 'N';

if (
	$arParams['VIEW_TYPE'] === 'FROM_THEME' &&
	is_array($arParams['THEME'])
) {
	$arParams['VIEW_TYPE'] = empty($arParams['THEME']['TYPE']) ? $arParams['VIEW_TYPE'] : $arParams['THEME']['TYPE'];
	$arParams['BORDERED'] = empty($arParams['THEME']['BORDERED']) ? $arParams['BORDERED'] : $arParams['THEME']['BORDERED'];
	$arParams['FON'] = empty($arParams['THEME']['BORDERED']) ? $arParams['FON'] : $arParams['THEME']['FON'];
	$arParams['IMAGE_POSITION'] = empty($arParams['THEME']['IMAGE_POSITION']) ? $arParams['IMAGE_POSITION'] : $arParams['THEME']['IMAGE_POSITION'];
	$arParams['TEXT_POSITION'] = empty($arParams['THEME']['TEXT_POSITION']) ? $arParams['TEXT_POSITION'] : $arParams['THEME']['TEXT_POSITION'];
	$arParams['ELEMENTS_COUNT'] = empty($arParams['THEME']['ELEMENTS_COUNT']) ? $arParams['ELEMENTS_COUNT'] : $arParams['THEME']['ELEMENTS_COUNT'];
	$arParams['LINES_COUNT'] = empty($arParams['THEME']['LINES_COUNT']) ? $arParams['LINES_COUNT'] : $arParams['THEME']['LINES_COUNT'];
}

if ($arParams['VIEW_TYPE'] == 'type_3') {
	$arParams['TEXT_POSITION'] = empty($arParams['TEXT_POSITION']) ? 'BG' : $arParams['TEXT_POSITION'];
	$arParams['ELEMENTS_COUNT'] = empty($arParams['ELEMENTS_COUNT']) ? 1 : $arParams['ELEMENTS_COUNT'];
}
elseif ($arParams['VIEW_TYPE'] == 'type_2') {
	$arParams['IMAGE_POSITION'] = empty($arParams['IMAGE_POSITION']) ? 'LEFT' : $arParams['IMAGE_POSITION'];
	$arParams['ELEMENTS_COUNT'] = empty($arParams['ELEMENTS_COUNT']) ? 1 : $arParams['ELEMENTS_COUNT'];
}
else {
	$arParams['VIEW_TYPE'] = 'type_1';
	$arParams['BORDERED'] = empty($arParams['BORDERED']) || $arParams['BORDERED'] !== 'N' ? 'Y' : 'N';
	$arParams['FON'] = empty($arParams['FON']) || $arParams['FON'] !== 'Y' ? 'N' : 'Y';
	$arParams['IMAGE_POSITION'] = empty($arParams['IMAGE_POSITION']) ? 'LEFT' : $arParams['IMAGE_POSITION'];
	$arParams['ELEMENTS_COUNT'] = empty($arParams['ELEMENTS_COUNT']) ? 1 : $arParams['ELEMENTS_COUNT'];
}

$arParams['LINES_COUNT'] = empty($arParams['LINES_COUNT']) ? 1 : $arParams['LINES_COUNT'];
