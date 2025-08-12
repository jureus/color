<?
if(!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

/* get component template pages & params array */

use Bitrix\Main\Localization\Loc,
	Aspro\Premier\Functions\ExtComponentParameter;

ExtComponentParameter::init(__DIR__, []);

$arFromTheme = $arTmpConfig = [];
/* check for custom option */
if (isset($_REQUEST['src_path'])) {
	$_SESSION['src_path_component'] = $_REQUEST['src_path'];
}
if (strpos($_SESSION['src_path_component'], 'custom') === false) {
	$arFromTheme = ['FROM_THEME' => Loc::getMessage('ASPRO__SELECT_PARAM__FROM_THEME')];
}

$arPageBlocksParams = [];
if (\Bitrix\Main\Loader::includeModule('aspro.premier')) {
	$arPageBlocks = CPremier::GetComponentTemplatePageBlocks(__DIR__);
	$arPageBlocksParams = CPremier::GetComponentTemplatePageBlocksParams($arPageBlocks);
}

$arTemplateParameters = array_merge($arPageBlocksParams, [
	'SHOW_DETAIL_LINK' => [
		'PARENT' => 'LIST_SETTINGS',
		'NAME' => GetMessage('SHOW_DETAIL_LINK'),
		'TYPE' => 'LIST',
		'VALUES' => $arFromTheme + [
			'Y' => Loc::getMessage('ASPRO__SELECT_PARAM__YES'),
			'N' => Loc::getMessage('ASPRO__SELECT_PARAM__NO'),
		],
		'DEFAULT' => 'Y',
	],
	'SHOW_SECTION_PREVIEW_DESCRIPTION' => [
		'PARENT' => 'LIST_SETTINGS',
		'SORT' => 500,
		'NAME' => GetMessage('SHOW_SECTION_PREVIEW_DESCRIPTION'),
		'TYPE' => 'CHECKBOX',
		'DEFAULT' => 'Y',
	],
	'FORM' => [
		'PARENT' => 'LIST_SETTINGS',
		'SORT' => 500,
		'NAME' => GetMessage('FORM'),
		'TYPE' => 'CHECKBOX',
		'DEFAULT' => 'Y',
	],
	'FORM_ID' => [
		'PARENT' => 'LIST_SETTINGS',
		'SORT' => 500,
		'NAME' => GetMessage('FORM_ID'),
		'TYPE' => 'STRING',
		'DEFAULT' => '',
	],
	'FORM_BUTTON_TITLE' => [
		'PARENT' => 'LIST_SETTINGS',
		'SORT' => 500,
		'NAME' => GetMessage('FORM_BUTTON_TITLE'),
		'TYPE' => 'STRING',
		'DEFAULT' => '',
	],
	'SHOW_TOP_VACANCY_BLOCK' => [
		'PARENT' => 'LIST_SETTINGS',
		'SORT' => 500,
		'NAME' => GetMessage('SHOW_TOP_VACANCY_BLOCK'),
		'TYPE' => 'CHECKBOX',
		'DEFAULT' => 'Y',
	],
	
	'USE_SHARE' => [
		'PARENT' => 'DETAIL_SETTINGS',
		'SORT' => 600,
		'NAME' => GetMessage('USE_SHARE'),
		'TYPE' => 'CHECKBOX',
		'DEFAULT' => 'N',
	],
]);
?>