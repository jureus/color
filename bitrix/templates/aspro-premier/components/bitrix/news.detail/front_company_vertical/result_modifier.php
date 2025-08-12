<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

if (is_array($arParams['THEME'])) {
    if ($arParams['IMAGE'] === 'FROM_THEME') {
        $arParams['IMAGE'] = $arParams['THEME']['IMAGE'] ?? $arParams['IMAGE'];
    }
    if ($arParams['IS_CENTERED'] === 'FROM_THEME') {
        $arParams['IS_CENTERED'] = $arParams['THEME']['IS_CENTERED'] ?? $arParams['IS_CENTERED'];
    }
}