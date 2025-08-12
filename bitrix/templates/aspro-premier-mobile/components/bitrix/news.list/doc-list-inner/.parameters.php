<?
if(!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

use \Bitrix\Main\Localization\Loc,
	Aspro\Premier\Functions\ExtComponentParameter;
/* get component template pages & params array */
ExtComponentParameter::init(__DIR__, []);

$arFromTheme = $arTmpConfig = [];
/* check for custom option */
if (isset($_REQUEST['src_path'])) {
	$_SESSION['src_path_component'] = $_REQUEST['src_path'];
}
if (strpos($_SESSION['src_path_component'], 'custom') === false) {
	$arFromTheme = ['FROM_THEME' => Loc::getMessage('ASPRO__SELECT_PARAM__FROM_THEME')];
}

ExtComponentParameter::addBaseParameters();

ExtComponentParameter::addSelectParameter('BORDERED', [
	'PARENT' => ExtComponentParameter::PARENT_GROUP_LIST,
	'NAME' => GetMessage('ASPRO__SELECT_PARAM__BORDERED'),
	"VALUES" => [
		"Y" => GetMessage('ASPRO__SELECT_PARAM__YES'),
		"N" => GetMessage('ASPRO__SELECT_PARAM__NO'),
	],
	"DEFAULT" => "Y",
	'SORT' => 999
]);
ExtComponentParameter::addSelectParameter('FON', [
	'PARENT' => ExtComponentParameter::PARENT_GROUP_LIST,
	'NAME' => GetMessage('ASPRO__SELECT_PARAM__FON'),
	"VALUES" => [
		"Y" => GetMessage('ASPRO__SELECT_PARAM__YES'),
		"N" => GetMessage('ASPRO__SELECT_PARAM__NO'),
	],
	"DEFAULT" => "Y",
	'SORT' => 999
]);

$arTemplateParameters = [
	'SHOW_SECTION_NAME' => [
		'NAME' => Loc::getMessage('SHOW_SECTION_NAME'),
		'TYPE' => 'CHECKBOX',
		'DEFAULT' => 'Y',
	],
	'SHOW_SECTION_PREVIEW_DESCRIPTION' => [
		'NAME' => Loc::getMessage('SHOW_SECTION_PREVIEW_DESCRIPTION'),
		'TYPE' => 'CHECKBOX',
		'DEFAULT' => 'Y',
	],
];

ExtComponentParameter::appendTo($arTemplateParameters);