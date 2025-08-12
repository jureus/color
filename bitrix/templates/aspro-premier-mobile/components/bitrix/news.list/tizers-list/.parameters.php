<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Localization\Loc;

$arFromTheme = $arTmpConfig = [];
/* check for custom option */
// if (isset($_REQUEST['src_path'])) {
// 	$_SESSION['src_path_component'] = $_REQUEST['src_path'];
// }

// if (strpos($_SESSION['src_path_component'], 'custom') === false) {
// 	$arFromTheme = ['FROM_THEME' => Loc::getMessage('V_FROM_THEME')];
// }

$arFromTheme = ['FROM_THEME' => Loc::getMessage('V_FROM_THEME')];

$arTemplateParameters = [
	'VIEW_TYPE' => [
		'NAME' => Loc::getMessage('T_VIEW_TYPE'),
		'TYPE' => 'LIST',
		'VALUES' => $arFromTheme + [
			'type_1' => Loc::getMessage('V_VIEW_TYPE_1'),
			'type_2' => Loc::getMessage('V_VIEW_TYPE_2'),
			'type_3' => Loc::getMessage('V_VIEW_TYPE_3'),
		],
		'DEFAULT' => 'type_1',
		'REFRESH' => 'Y',
	],
];

if ($arCurrentValues['VIEW_TYPE'] !== 'FROM_THEME') {
	if ($arCurrentValues['VIEW_TYPE'] == 'type_2') {
		$arTemplateParameters['IMAGE_POSITION'] = [
			'NAME' => Loc::getMessage('T_IMAGE_POSITION'),
			'TYPE' => 'LIST',
			'VALUES' => [
				'LEFT' => Loc::getMessage('V_IMAGE_POSITION_LEFT'),
				'TOP' => Loc::getMessage('V_IMAGE_POSITION_TOP'),
				'TOP_CENTER' => Loc::getMessage('V_IMAGE_POSITION_TOP_CENTER'),
			],
			'DEFAULT' => 'LEFT',
		];
	
		$arTemplateParameters['ELEMENTS_COUNT'] = [
			'NAME' => Loc::getMessage('T_ELEMENTS_COUNT'),
			'TYPE' => 'LIST',
			'VALUES' => [
				3 => 3,
				4 => 4,
				5 => 5,
			],
			'DEFAULT' => '4',
		];
	}
	elseif ($arCurrentValues['VIEW_TYPE'] == 'type_3') {
		$arTemplateParameters['TEXT_POSITION'] = [
			'NAME' => Loc::getMessage('T_TEXT_POSITION'),
			'TYPE' => 'LIST',
			'VALUES' => [
				'BG' => Loc::getMessage('V_TEXT_POSITION_BG'),
				'BOTTOM' => Loc::getMessage('V_TEXT_POSITION_BOTTOM'),
			],
			'DEFAULT' => 'BG',
		];
	
		$arTemplateParameters['ELEMENTS_COUNT'] = [
			'NAME' => Loc::getMessage('T_ELEMENTS_COUNT'),
			'TYPE' => 'LIST',
			'VALUES' => [
				3 => 3,
				4 => 4,
				5 => 5,
			],
			'DEFAULT' => '4',
		];
	}
	else {
		$arTemplateParameters['BORDERED'] = [
			'NAME' => Loc::getMessage('T_BORDERED'),
			'TYPE' => 'LIST',
			'VALUES' => [
				'Y' => Loc::getMessage('V_YES'),
				'N' => Loc::getMessage('V_NO'),
			],
			'DEFAULT' => 'Y',
		];

		$arTemplateParameters['FON'] = [
			'NAME' => Loc::getMessage('T_FON'),
			'TYPE' => 'LIST',
			'VALUES' => [
				'Y' => Loc::getMessage('V_YES'),
				'N' => Loc::getMessage('V_NO'),
			],
			'DEFAULT' => 'N',
		];
	
		$arTemplateParameters['IMAGE_POSITION'] = [
			'NAME' => Loc::getMessage('T_IMAGE_POSITION'),
			'TYPE' => 'LIST',
			'VALUES' => [
				'LEFT' => Loc::getMessage('V_IMAGE_POSITION_LEFT'),
				'TOP' => Loc::getMessage('V_IMAGE_POSITION_TOP'),
			],
			'DEFAULT' => 'LEFT',
		];
	
		$arTemplateParameters['ELEMENTS_COUNT'] = [
			'NAME' => Loc::getMessage('T_ELEMENTS_COUNT'),
			'TYPE' => 'LIST',
			'VALUES' => [
				3 => 3,
				4 => 4,
				5 => 5,
			],
			'DEFAULT' => '4',
		];
	}
	
	$arTemplateParameters['LINES_COUNT'] = [
		'NAME' => Loc::getMessage('T_LINES_COUNT'),
		'TYPE' => 'LIST',
		'VALUES' => [
			1 => 1,
			2 => 2,
			3 => 3,
		],
		'DEFAULT' => '1',
	];
}

$arTemplateParameters['MAXWIDTH_WRAP'] = [
	'NAME' => Loc::getMessage('T_MAXWIDTH_WRAP'),
	'TYPE' => 'CHECKBOX',
	'DEFAULT' => 'Y',
];
