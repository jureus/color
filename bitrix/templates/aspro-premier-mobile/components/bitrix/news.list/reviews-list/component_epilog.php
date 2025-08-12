<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

if (!$templateData['ITEMS']) {
	$GLOBALS['APPLICATION']->SetPageProperty('BLOCK_REVIEWS', 'hidden');
}

if (file_exists($_SERVER['DOCUMENT_ROOT'].$templateData['TEMPLATE_FOLDER'].'/types/css/'.$arParams['VIEW_TYPE'].'.css')) {
	$APPLICATION->oAsset->addCss($templateData['TEMPLATE_FOLDER'].'/types/css/'.$arParams['VIEW_TYPE'].'.css');
}

$arExtensions = ['rate', 'rating', 'reviews', 'swiper'];
TSolution\Extensions::init($arExtensions);