<?php
if (!$templateData['ITEMS']) {
	$GLOBALS['APPLICATION']->SetPageProperty('BLOCK_SALE', 'hidden');
}
$arScripts = ['ui-card', 'ui-card.ratio', 'chip'];

TSolution\Extensions::init($arScripts);