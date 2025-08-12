<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();

use Bitrix\Main\Localization\Loc;

$arTemplateParameters = array(
	'SIZE' => [
		'NAME' => Loc::getMessage('T_SIZE'),
		'TYPE' => 'LIST',
		'VALUES' => [
			'small' => Loc::getMessage('T_SIZE_SMALL'),
			'' => Loc::getMessage('T_SIZE_NORMAL'),
			'large' => Loc::getMessage('T_SIZE_LARGE'),
		],
	],
);
?>