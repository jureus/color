<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
	die();
}

/**
 * @var array $arParams
 * @var array $arResult
 * @var SaleOrderAjax $component
 */

$component = $this->__component;
$component::scaleImages($arResult['JS_DATA'], $arParams['SERVICES_IMAGES_SCALING']);

$selectedShopPropId = 0;
if (!empty($arResult['JS_DATA']) && is_array($arResult['JS_DATA'])) {
	$arProps = $arResult['JS_DATA']['ORDER_PROP']['properties'];
	if (is_array($arProps)) {
		foreach ($arProps as $arProp) {
			if (!is_array($arProp)) {
				continue;
			}
			if (($arProp['CODE'] === 'SELECTED_SHOP_ID') && !empty($arProp['ID'])) {
				$selectedShopPropId = $arProp['ID'];
				break;
			}
		}
	}
	$arResult['JS_DATA']['AXI_SELECTED_SHOP_PROP_ID'] = $selectedShopPropId;
}