<?php
if (!$templateData['ITEMS']) {
	$GLOBALS['APPLICATION']->SetPageProperty('BLOCK_NEWS', 'hidden');
}
$arScripts = ['ui-card'];
if($arParams["SHOW_SECTION_NAME"] === "Y"){
	$arScripts[] = 'stickers';
}
// if($arParams["WITH_BIG_BLOCK"] === "Y"){
// 	$arScripts[] = 'ui-card.pattern';
// }

TSolution\Extensions::init($arScripts);