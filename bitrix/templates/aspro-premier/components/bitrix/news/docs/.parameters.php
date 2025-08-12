<?
if(!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

use \Bitrix\Main\Localization\Loc,
Aspro\Premier\Functions\ExtComponentParameter;

/* get component template pages & params array */
CBitrixComponent::includeComponentClass('bitrix:catalog.section');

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

ExtComponentParameter::addSelectParameter('ELEMENTS_ITEMS_BORDERED', [
	'PARENT' => ExtComponentParameter::PARENT_GROUP_LIST,
	'NAME' => GetMessage('ASPRO__SELECT_PARAM__BORDERED'),
	"VALUES" => $arFromTheme + [
		"Y" => GetMessage('ASPRO__SELECT_PARAM__YES'),
		"N" => GetMessage('ASPRO__SELECT_PARAM__NO'),
	],
	"DEFAULT" => "Y",
	'SORT' => 999
]);
ExtComponentParameter::addSelectParameter('ELEMENTS_ITEMS_FON', [
	'PARENT' => ExtComponentParameter::PARENT_GROUP_LIST,
	'NAME' => GetMessage('ASPRO__SELECT_PARAM__FON'),
	"VALUES" => $arFromTheme + [
		"Y" => GetMessage('ASPRO__SELECT_PARAM__YES'),
		"N" => GetMessage('ASPRO__SELECT_PARAM__NO'),
	],
	"DEFAULT" => "Y",
	'SORT' => 999
]);

$arTemplateParameters = array(
	'SHOW_SECTION_PREVIEW_DESCRIPTION' => [
		'NAME' => Loc::getMessage('SHOW_SECTION_PREVIEW_DESCRIPTION'),
		'TYPE' => 'CHECKBOX',
		'DEFAULT' => 'Y',
	],
);

ExtComponentParameter::appendTo($arTemplateParameters);
?>