<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

\TSolution\Extensions::init(['contacts', 'swiper', 'map']);
\TSolution\ExtensionsMobile::init(['fancybox']);

$_SESSION['SHOP_TITLE'] = $arResult['ADDRESS'];
