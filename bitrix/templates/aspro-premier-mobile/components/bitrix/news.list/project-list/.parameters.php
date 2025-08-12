<?
if(!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

$arFromTheme = $arTmpConfig = [];
/* check for custom option */
if (isset($_REQUEST['src_path'])) {
	$_SESSION['src_path_component'] = $_REQUEST['src_path'];
}
if (strpos($_SESSION['src_path_component'], 'custom') === false) {
	$arFromTheme = ["FROM_THEME" => GetMessage("V_FROM_THEME")];
}

$arTemplateParameters = array(
	'TITLE' => array(
		'NAME' => GetMessage('T_TITLE'),
		'TYPE' => 'STRING',
		'DEFAULT' => GetMessage('V_TITLE'),
	),
	"SHOW_TITLE_IN_BLOCK" => Array(
		"NAME" => GetMessage("SHOW_TITLE"),
		"TYPE" => "LIST",
		"VALUES" => array_merge(
			$arFromTheme,
			[
				'Y' => GetMessage('YES'),
				'N' => GetMessage('NO'),
			],
		),
		"DEFAULT" => "Y",
	),
	"TITLE_POSITION" => Array(
		"NAME" => GetMessage("TITLE_POSITION"),
		"TYPE" => "LIST",
		"VALUES" => array_merge(
			$arFromTheme,
			[
				'NORMAL' => GetMessage('TITLE_POSITION_NORMAL'),
				'BIG_DESC' => GetMessage('TITLE_POSITION_BIG_DESC'),
				'LEFT' => GetMessage('TITLE_POSITION_LEFT'),
			],
		),
		"DEFAULT" => "NORMAL",
	),
	'RIGHT_TITLE' => array(
		'NAME' => GetMessage('T_RIGHT_TITLE'),
		'TYPE' => 'STRING',
		'DEFAULT' => GetMessage('V_RIGHT_TITLE'),
	),
	'RIGHT_LINK' => array(
		'NAME' => GetMessage('T_RIGHT_LINK'),
		'TYPE' => 'STRING',
		'DEFAULT' => 'company/reviews/',
	),
	'SHOW_SECTION_NAME' => array(
		'NAME' => GetMessage('T_SHOW_SECTION_NAME'),
		'TYPE' => 'CHECKBOX',
		'DEFAULT' => 'Y',
	),
	'SHOW_PREVIEW_TEXT' => array(
		'NAME' => GetMessage('T_SHOW_PREVIEW_TEXT'),
		'TYPE' => 'CHECKBOX',
		'DEFAULT' => 'Y',
	),
	'SHOW_PREVIEW' => array(
		'NAME' => GetMessage('T_SHOW_PREVIEW'),
		'TYPE' => 'CHECKBOX',
		'DEFAULT' => 'Y',
	),
	"WIDE" => Array(
		"NAME" => GetMessage("WIDE"),
		"TYPE" => "LIST",
		"VALUES" => array_merge(
			$arFromTheme,
			[
				'Y' => GetMessage('YES'),
				'N' => GetMessage('NO'),
			],
		),
		"DEFAULT" => "N",
	),
	"ITEMS_OFFSET" => Array(
		"NAME" => GetMessage("ITEMS_OFFSET"),
		"TYPE" => "LIST",
		"VALUES" => array_merge(
			$arFromTheme,
			[
				'Y' => GetMessage('YES'),
				'N' => GetMessage('NO'),
			],
		),
		"DEFAULT" => "Y",
	),
);
?>
