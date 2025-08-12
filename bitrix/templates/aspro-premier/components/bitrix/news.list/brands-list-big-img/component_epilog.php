<?
if (!$templateData['ITEMS']) {
	$GLOBALS['APPLICATION']->SetPageProperty('BLOCK_BRANDS', 'hidden');
}

$arExtensions = ['ui-card', 'ui-card.ratio', 'brands'];
TSolution\Extensions::init($arExtensions);