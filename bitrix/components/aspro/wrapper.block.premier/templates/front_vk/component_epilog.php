<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

$arExtensions = ['video'];
if ($arExtensions) {
  TSolution\Extensions::init($arExtensions);
}