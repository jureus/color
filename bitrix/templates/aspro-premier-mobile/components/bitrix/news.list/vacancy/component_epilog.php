<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

$arExtensions = ['reviews', 'bootstrap.lite'];
TSolution\Extensions::init($arExtensions);
TSolution\ExtensionsMobile::init(['accordion']);
