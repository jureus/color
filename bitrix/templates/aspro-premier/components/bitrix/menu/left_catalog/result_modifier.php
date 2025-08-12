<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

$arResult = TSolution::getChilds2($arResult);

$MENU_TYPE = TSolution::getFrontParametrValue('MEGA_MENU_TYPE');
if ($MENU_TYPE == 3) {
	TSolution::replaceMenuChilds($arResult, $arParams);
}

if ($arParams['CATALOG_WIDE'] === 'Y') {
	$arResult = reset($arResult)['CHILD'];
}
