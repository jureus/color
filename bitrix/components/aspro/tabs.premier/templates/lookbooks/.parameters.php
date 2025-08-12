<?
if(!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();
use Bitrix\Main\Loader,
	Bitrix\Main\ModuleManager,
	Bitrix\Main\Web\Json,
	Bitrix\Iblock,
	Aspro\Premier\Functions\ExtComponentParameter;

if(
	!Loader::includeModule('iblock') ||
	!Loader::includeModule('aspro.premier')
){
	return;
}

$arFromTheme = [];
/* check for custom option */
if (isset($_REQUEST['src_path'])) {
	$_SESSION['src_path_component'] = $_REQUEST['src_path'];
}
if (strpos($_SESSION['src_path_component'], 'custom') === false) {
	$arFromTheme = ["FROM_THEME" => GetMessage("T_FROM_THEME")];
}

$arSort = CIBlockParameters::GetElementSortFields(
	array('SHOWS', 'SORT', 'TIMESTAMP_X', 'NAME', 'ID', 'ACTIVE_FROM', 'ACTIVE_TO'),
	array('KEY_LOWERCASE' => 'Y')
);
$arAscDesc = array(
	'asc' => GetMessage('IBLOCK_SORT_ASC'),
	'desc' => GetMessage('IBLOCK_SORT_DESC'),
);

$arIBlocks = [];
$rsIBlock = CIBlock::GetList(
	[
		'ID' => 'ASC'
	],
	[
		'TYPE' => $arCurrentValues['IBLOCK_TYPE'], 
		'ACTIVE' => 'Y'
	]
);
while ($arIBlock = $rsIBlock->Fetch()) {
	$arIBlocks[$arIBlock['ID']] = "[{$arIBlock['ID']}] {$arIBlock['NAME']}";
}

ExtComponentParameter::init(__DIR__, $arCurrentValues);

$arTemplateFiles = file_exists(__DIR__."/page_blocks") 
	? array_diff(scandir(__DIR__."/page_blocks"), ['..', '.']) 
	: false;

$arComponentTemplates = [];
if ($arTemplateFiles) {
	foreach ($arTemplateFiles as $key => $value) {
		$value = str_replace('.php', '', $value);
		$langName = 'V_TYPE_TEMPLATE_'.strtoupper(str_replace('-', '_', $value));
		$langValue = GetMessage($langName);

		$arComponentTemplates[$value] = $langValue ?  $langValue." (".$value.")" : $value;
	}
}

if (count($arComponentTemplates) > 1) {
	ExtComponentParameter::addSelectParameter('TYPE_TEMPLATE', [
		'PARENT' => ExtComponentParameter::PARENT_GROUP_BASE,
		'VALUES' => $arComponentTemplates,
		'DEFAULT' => $arComponentTemplates ? $arComponentTemplates[array_keys($arComponentTemplates)[0]] : '',
		'REFRESH' => 'Y',
		'SORT' => 999
	]);
}

ExtComponentParameter::addCheckboxParameter('SHOW_PREVIEW_TEXT', [
	'PARENT' => ExtComponentParameter::PARENT_GROUP_ADDITIONAL,
	'DEFAULT' => 'N',
	'SORT' => 999
]);

ExtComponentParameter::appendTo($arTemplateParameters);

if (strpos($arCurrentValues["TYPE_TEMPLATE"], 'lookbooks-list-card') === false || !$arCurrentValues["TYPE_TEMPLATE"]) {
	$arTemplateParameters += array(
		"ELEMENT_IN_ROW" => Array(
			"NAME" => GetMessage("T_ELEMENT_IN_ROW"),
			"TYPE" => "LIST",
			"VALUES" => 
				$arFromTheme + 
				[
					"1" => GetMessage("V_ELEMENT_IN_ROW_1"),
					"2" => GetMessage("V_ELEMENT_IN_ROW_2"),
					"3" => GetMessage("V_ELEMENT_IN_ROW_3"),
					"4" => GetMessage("V_ELEMENT_IN_ROW_4"),
				],
			"DEFAULT" => "3",
		),
		"COUNT_ROWS" => Array(
			"NAME" => GetMessage("T_COUNT_ROWS"),
			"TYPE" => "LIST",
			"VALUES" => 
				$arFromTheme + 
				[
					"1" => GetMessage("V_COUNT_ROWS_1"),
					"2" => GetMessage("V_COUNT_ROWS_2"),
					"3" => GetMessage("V_COUNT_ROWS_3"),
					"SHOW_MORE" => GetMessage("V_COUNT_ROWS_SHOW_MORE"),
				],
			"DEFAULT" => "1",
		),
	);
} else {
	$arTemplateParameters["PAGE_ELEMENT_COUNT"] = array(
		"NAME" => GetMessage("T_PAGE_ELEMENT_COUNT"),
		'TYPE' => 'STRING',
		"DEFAULT" => "",
		"PARENT" => "BASE",
	);
}

