<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();
\Bitrix\Main\Type\Collection::sortByColumn($arResult["SITES"], array('CURRENT' => SORT_DESC));
?>