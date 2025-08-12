<?php
if (!$templateData['ITEMS']) {
	$GLOBALS['APPLICATION']->SetPageProperty('BLOCK_SALE', 'hidden');
}
$arScripts = ['ui-card', 'stickers'];

TSolution\Extensions::init($arScripts);