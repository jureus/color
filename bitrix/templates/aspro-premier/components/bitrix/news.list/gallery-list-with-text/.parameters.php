<?
if(!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Localization\Loc,
	Aspro\Premier\Functions\ExtComponentParameter;

ExtComponentParameter::init(__DIR__, []);

$arTemplateParameters = array(
	"TITLE" => Array(
		"NAME" => GetMessage("T_TITLE"),
		"TYPE" => "STRING",
		"DEFAULT" => GetMessage("BLOCK_NAME"),
	),
);

ExtComponentParameter::addCheckboxParameter('SHOW_PREVIEW_TEXT', [
	'PARENT' => ExtComponentParameter::PARENT_GROUP_ADDITIONAL,
	'DEFAULT' => 'N',
	'SORT' => 999
]);

ExtComponentParameter::addTextParameter('INCLUDE_FILE');

ExtComponentParameter::addSelectParameter('SHOW_TITLE_IN_BLOCK', [
	'PARENT' => ExtComponentParameter::PARENT_GROUP_ADDITIONAL,
	'VALUES' => $arFromTheme + [
		'Y' => Loc::getMessage('ASPRO__SELECT_PARAM__YES'),
		'N' => Loc::getMessage('ASPRO__SELECT_PARAM__NO'),
	],
	'DEFAULT' => 'N',
	'SORT' => 999
]);

ExtComponentParameter::addSelectParameter('TITLE_POSITION', [
	'PARENT' => ExtComponentParameter::PARENT_GROUP_ADDITIONAL,
	'VALUES' => $arFromTheme + [
		'NORMAL' => Loc::getMessage('ASPRO__SELECT_PARAM__NORMAL'),
		'CENTERED' => Loc::getMessage('ASPRO__SELECT_PARAM__CENTERED'),
	],
	'DEFAULT' => 'Y',
	'SORT' => 999
]);

$arTemplateParameters = array_merge(
	$arTemplateParameters,
	[
		"ALL_URL" => Array(
			"NAME" => GetMessage("T_ALL_URL"),
			"TYPE" => "STRING",
			"DEFAULT" => "",
		),
		'ELEMENT_IN_ROW' => array(
			'PARENT' => 'LIST_SETTINGS',
			'NAME' => GetMessage('T_SECTION-ELEMENTS_ELEMENTS_COUNT'),
			'TYPE' => 'LIST',
			'VALUES' => array(
				'FROM_MODULE' => GetMessage('FROM_MODULE_PARAMS'),
				'2' => GetMessage('2'),
				'3' => GetMessage('3'),
				'4' => GetMessage('4'),
			),
			'DEFAULT' => 'FROM_MODULE',
		),
		'ITEMS_TYPE' => array(
			'PARENT' => 'LIST_SETTINGS',
			'NAME' => GetMessage('T_ITEMS_TYPE'),
			'TYPE' => 'LIST',
			'VALUES' => array(
				'FROM_MODULE' => GetMessage('FROM_MODULE_PARAMS'),
				'PHOTOS' => GetMessage('ITEMS_TYPE_PHOTOS'),
				'ALBUM' => GetMessage('ITEMS_TYPE_ALBUM'),
			),
			'DEFAULT' => 'FROM_MODULE',
		),
	]
);

ExtComponentParameter::appendTo($arTemplateParameters);
?>
