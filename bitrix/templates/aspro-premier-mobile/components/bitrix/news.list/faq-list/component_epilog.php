<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

if (!$templateData['ITEMS']) {
	$GLOBALS['APPLICATION']->SetPageProperty('BLOCK_FAQS', 'hidden');
} else {
	\TSolution\Extensions::init('bootstrap.lite');
	TSolution\ExtensionsMobile::init(['accordion']);
}
