<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();
/** @var array $arCurrentValues */

if (!CModule::IncludeModule('aspro.premier')) {
	return;
}

$arComponentParameters = [
	'GROUPS' => [
	],
	'PARAMETERS' => [
		'ICON_SIZE' => [
			'NAME' => GetMessage('T_ICON_SIZE'),
			'TYPE' => 'LIST',
			'VALUES' => [
				'sm' => GetMessage('T_SIZE_SMALL'),
				'md' => GetMessage('T_SIZE_MEDIUM'),
			],
			'DEFAULT' => 'sm',
		],
	],
];
