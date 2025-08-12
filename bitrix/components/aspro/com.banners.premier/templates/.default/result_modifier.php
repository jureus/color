<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

$arTmpItems = [];
foreach ($arResult['ITEMS'] as $arItem) {
	if (!isset($arTmpItems[$arItem['TYPE_BANNER']])) {
		$arTmpItems[$arItem['TYPE_BANNER']] = [
			'ITEMS' => [],
		];
	}

	$arTmpItems[$arItem['TYPE_BANNER']]['ITEMS'][] = $arItem;
}

$arResult['HAS_SLIDE_BANNERS'] = $arParams['BANNER_TYPE_THEME'] && $arTmpItems[$arParams['BANNER_TYPE_THEME']];
$arResult['HAS_CHILD_BANNERS'] = $arParams['BANNER_TYPE_THEME_CHILD'] && $arTmpItems[$arParams['BANNER_TYPE_THEME_CHILD']];

$arResult['ITEMS'] = $arTmpItems;
