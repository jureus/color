<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

if (!$templateData['ITEMS']) {
	$GLOBALS['APPLICATION']->SetPageProperty('BLOCK_TIZERS', 'hidden');
}

if ($templateData['VIEW_TYPE'] === 'type_3') {
	TSolution\Extensions::init('ui-card');
}
else {
	$GLOBALS['APPLICATION']->oAsset->addCss($templateData['TEMPLATE_FOLDER'].'/types/css/type_1.css');
}
