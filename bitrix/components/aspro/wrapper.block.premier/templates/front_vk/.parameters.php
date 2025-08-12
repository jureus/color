<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

if (!CModule::IncludeModule("iblock"))
	return;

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

$arSort = CIBlockParameters::GetElementSortFields(
	array('SHOWS', 'SORT', 'TIMESTAMP_X', 'NAME', 'ID', 'ACTIVE_FROM', 'ACTIVE_TO'),
	array('KEY_LOWERCASE' => 'Y')
);

$arAscDesc = array(
	"asc" => GetMessage("IBLOCK_SORT_ASC"),
	"desc" => GetMessage("IBLOCK_SORT_DESC"),
);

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

ExtComponentParameter::addSelectParameter('ELEMENTS_IN_ROW', [
	'PARENT' => ExtComponentParameter::PARENT_GROUP_ADDITIONAL,
	'VALUES' => $arFromTheme + [
		'3' => Loc::getMessage('ASPRO__SELECT_PARAM__ELEMENTS_IN_ROW_VALUE', ['#ELEMENTS#' => 3]),
		'4' => Loc::getMessage('ASPRO__SELECT_PARAM__ELEMENTS_IN_ROW_VALUE', ['#ELEMENTS#' => 4]),
		'5' => Loc::getMessage('ASPRO__SELECT_PARAM__ELEMENTS_IN_ROW_VALUE', ['#ELEMENTS#' => 5]),
	],
	'DEFAULT' => '4',
	'SORT' => 999
]);

switch ($arCurrentValues['VIEW_TYPE']) {
	case '.default':
		ExtComponentParameter::addSelectParameter('FON', [
			'PARENT' => ExtComponentParameter::PARENT_GROUP_ADDITIONAL,
			'VALUES' => $arFromTheme + [
				'Y' => Loc::getMessage('ASPRO__SELECT_PARAM__YES'),
				'N' => Loc::getMessage('ASPRO__SELECT_PARAM__NO'),
			],
			'DEFAULT' => 'N',
			'SORT' => 999
		]);
		
		ExtComponentParameter::addSelectParameter('BORDERED', [
			'PARENT' => ExtComponentParameter::PARENT_GROUP_ADDITIONAL,
			'VALUES' => $arFromTheme + [
				'Y' => Loc::getMessage('ASPRO__SELECT_PARAM__YES'),
				'N' => Loc::getMessage('ASPRO__SELECT_PARAM__NO'),
			],
			'DEFAULT' => 'Y',
			'SORT' => 999
		]);
		break;
	case 'square':
		ExtComponentParameter::addSelectParameter('WIDE', [
			'PARENT' => ExtComponentParameter::PARENT_GROUP_ADDITIONAL,
			'VALUES' => $arFromTheme + [
				'Y' => Loc::getMessage('ASPRO__SELECT_PARAM__YES'),
				'N' => Loc::getMessage('ASPRO__SELECT_PARAM__NO'),
			],
			'DEFAULT' => 'N',
			'SORT' => 999
		]);
		ExtComponentParameter::addSelectParameter('OFFSET', [
			'PARENT' => ExtComponentParameter::PARENT_GROUP_ADDITIONAL,
			'VALUES' => $arFromTheme + [
				'Y' => Loc::getMessage('ASPRO__SELECT_PARAM__YES'),
				'N' => Loc::getMessage('ASPRO__SELECT_PARAM__NO'),
			],
			'DEFAULT' => 'N',
			'SORT' => 999
		]);
		break;
}

$arTemplateParameters = array(
	"VIEW_TYPE" => array(
		"PARENT" => "BASE",
		"NAME" => GetMessage("VIEW_TYPE"),
		"TYPE" => "LIST",
		"VALUES" => array(
			".default" => GetMessage("VIEW_TYPE_TEXT_BOTTOM"),
			"square" => GetMessage("VIEW_TYPE_SQUARE"),
		),
		"DEFAULT" => ".default",
		"REFRESH" => "Y",
	),
	"API_TOKEN_VK" => array(
		"PARENT" => "BASE",
		"NAME" => GetMessage("API_TOKEN_VK"),
		"TYPE" => "LIST",
		"VALUES" => $arFromTheme,
		"DEFAULT" => "154c43af95f0f92276bc083a7b9556131efe26e0c2543fa59412c38fec6f34757b818084ea505d9c6a819",
		"ADDITIONAL_VALUES" => "Y",
	),
	"GROUP_ID_VK" => array(
		"PARENT" => "BASE",
		"NAME" => GetMessage("COMMUNITY_ID_VK"),
		"TYPE" => "LIST",
		"VALUES" => $arFromTheme,
		"DEFAULT" => "26208053",
		"ADDITIONAL_VALUES" => "Y",
	),
	"VK_TEXT_LENGTH" => array(
		"PARENT" => "BASE",
		"NAME" => GetMessage("VK_TEXT_LENGTH"),
		"TYPE" => "LIST",
		"VALUES" => $arFromTheme,
		"DEFAULT" => "800",
		"ADDITIONAL_VALUES" => "Y",
	),
	'TITLE' => array(
		'NAME' => GetMessage('T_TITLE'),
		'TYPE' => 'STRING',
		'DEFAULT' => GetMessage('V_TITLE'),
	),
);

ExtComponentParameter::appendTo($arTemplateParameters);