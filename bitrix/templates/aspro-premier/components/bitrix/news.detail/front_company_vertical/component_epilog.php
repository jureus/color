<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

$arExtensions = [];
if ($templateData['USE_VIDEO']) {
  $arExtensions[] = 'fancybox';
}

if ($arExtensions) {
  TSolution\Extensions::init($arExtensions);
}