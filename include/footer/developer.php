<?php if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
	die();
}

/** @global CMain $APPLICATION */

$APPLICATION->IncludeComponent(
	"axi:view",
	"copyright",
	[
		"CACHE_TYPE" => "A",
		"CACHE_TIME" => "3600000",
		"CACHE_GROUPS" => "N",
		"COMPONENT_TEMPLATE" => ".default",
	],
	false,
	["HIDE_ICONS" => "Y"]
);