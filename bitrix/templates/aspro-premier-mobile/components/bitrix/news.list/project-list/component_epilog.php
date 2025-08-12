<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

$arExtensions = [];
if ($templateData['ITEMS']) {
	$arExtensions[] = 'ui-card';
	$arExtensions[] = 'ui-card.ratio';
} else {
	$GLOBALS['APPLICATION']->SetPageProperty('BLOCK_PROJECTS', 'hidden');
}

if ($arExtensions) {
	TSolution\Extensions::init($arExtensions);
}
?>