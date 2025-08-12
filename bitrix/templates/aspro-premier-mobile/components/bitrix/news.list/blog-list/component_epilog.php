<?php
if (!$templateData['ITEMS']) {
	$GLOBALS['APPLICATION']->SetPageProperty('BLOCK_BLOG', 'hidden');
}

$arScripts = ['ui-card', 'ui-card.pattern', 'ui-card.ratio'];
if($arParams["SHOW_SECTION_NAME"] === "Y"){
	$arScripts[] = 'stickers';
}

TSolution\Extensions::init($arScripts);