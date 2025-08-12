<?
if(!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

$arExtensions = ['catalog', 'notice', 'rounded_columns', 'images', 'stickers', 'prices', 'section_gallery', 'input_numeric'];
$arExtensionsMobile = ['counter'];

if ($arParams['SHOW_PROPS_TABLE'] == 'cols') {
    $arExtensions[] = 'tableScroller';
}
if($arParams['DISPLAY_COMPARE'] || $arParams['ORDER_VIEW']) {
    $arExtensions[] = 'item_action';
}
if ($arParams['SHOW_RATING'] === 'Y') {
	$arExtensions[] = 'rating';
    $arExtensions[] = 'rate';
}
if ($templateData['HAS_CHARACTERISTICS']) {
    $arExtensions[] = 'hint';
}
if ($arParams['TYPE_SKU'] !== 'TYPE_2') {
	$arExtensions[] = 'select_offer_load';
	$arExtensions[] = 'smart_filter.ui';
	$arExtensionsMobile[] = 'popup.offers';

	TSolution\Product\Common::showOffersPopup();
}
TSolution\Extensions::init($arExtensions);
\TSolution\ExtensionsMobile::init($arExtensionsMobile);
