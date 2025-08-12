<?php

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
	die();
}
/**
 * Just show template with arParams forwarding to arResult
 *
 * @var CBitrixComponent $this
 * @var array $arParams
 * @var array $arResult
 * @var string $componentPath
 * @var string $componentName
 * @var string $componentTemplate
 * @global CDatabase $DB
 * @global CUser $USER
 * @global CMain $APPLICATION
 */

if (!function_exists('axiViewPrepareResult')) {
	function axiViewPrepareResult(&$arTarget, $arSrc): void
	{
		foreach ($arSrc as $k => $v) {
			$newKey = axiViewGetKeyByTilda($k);
			if (is_scalar($v)) {
				$arTarget[$newKey] = $v;
			} elseif (is_array($v)) {
				axiViewPrepareResult($arTarget[$newKey], $v);
			}
		}
	}
}
if (!function_exists('axiViewGetKeyByTilda')) {
	function axiViewGetKeyByTilda($key): string
	{
		$iTilda  = mb_substr_count($key, '~');
		$pureKey = str_replace('~', '', $key);
		if ($iTilda > 0) {
			$iTilda--;
		}
		$newPrefix = str_repeat('~', $iTilda);

		return $newPrefix . $pureKey;
	}
}

unset($arParams['~CACHE_TYPE']);
unset($arParams['CACHE_TYPE']);
$arResult = [];
axiViewPrepareResult($arResult, $arParams);

$arParams['CACHE_TIME'] = 0;
$arParams['CACHE_TYPE'] = 'N';

$this->includeComponentTemplate();
