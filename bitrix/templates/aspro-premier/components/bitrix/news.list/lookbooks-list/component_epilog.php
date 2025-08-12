<?php
if(!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();
$arScripts = ['ui-card'];
if($arParams["SHOW_SECTION_NAME"] === "Y"){
	$arScripts[] = 'stickers';
}

TSolution\Extensions::init($arScripts);