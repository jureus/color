<?
if(!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

$arExtensions = ['catalog', 'notice', 'images', 'stickers', 'prices', 'section_gallery', 'input_numeric'];
$arExtensionsMobile = ['counter'];

if ($arParams['SHOW_RATING'] === 'Y') {
	$arExtensions[] = 'rating';
	$arExtensions[] = 'rate';
}
if ($templateData['HAS_CHARACTERISTICS']) {
	$arExtensions[] = 'chars';

	if ($arParams['SHOW_HINTS'] === 'Y') {
		$arExtensions[] = 'hint';
	}
}
if ($arParams['TYPE_SKU'] !== 'TYPE_2') {
	$arExtensions[] = 'select_offer_load';
	$arExtensions[] = 'smart_filter.ui';
	$arExtensionsMobile[] = 'popup.offers';

	TSolution\Product\Common::showOffersPopup();
}
TSolution\Extensions::init($arExtensions);
\TSolution\ExtensionsMobile::init($arExtensionsMobile);
