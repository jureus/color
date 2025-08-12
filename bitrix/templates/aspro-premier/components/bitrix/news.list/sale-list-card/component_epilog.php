<?php
if (!$templateData['ITEMS']) {
	$GLOBALS['APPLICATION']->SetPageProperty('BLOCK_SALE', 'hidden');
}
$arScripts = ['ui-card', 'ui-card.ratio', 'stickers'];

TSolution\Extensions::init($arScripts);