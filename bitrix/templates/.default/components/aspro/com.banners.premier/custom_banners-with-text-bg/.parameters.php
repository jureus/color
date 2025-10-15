<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();

$arFromTheme = $arTmpConfig = [];
/* check for custom option */
if (isset($_REQUEST['src_path'])) {
	$_SESSION['src_path_component'] = $_REQUEST['src_path'];
}
if (strpos($_SESSION['src_path_component'], 'custom') === false) {
	$arFromTheme = ["FROM_THEME" => GetMessage("V_FROM_THEME")];
	$arTmpConfig["CODE_BLOCK"] = array(
		"NAME" => GetMessage("T_CODE_BLOCK"),
		"TYPE" => "STRING",
		"DEFAULT" => "",
	);
}

$arTemplateParameters = array_merge(
	$arTmpConfig,
	array(
        "BLOCK_TITLE" => [
            "NAME" => "Заголовок блока",
            "TYPE" => "STRING",
        ],
		"WIDE" => Array(
			"NAME" => GetMessage("T_NARROW"),
			"TYPE" => "LIST",
			"VALUES" => array_merge(
				$arFromTheme,
				[
					'Y' => GetMessage('V_YES'),
					'N' => GetMessage('V_NO'),
				],
			),
			"DEFAULT" => "N",
		),
		"ELEMENTS_ROW" => Array(
			"NAME" => GetMessage("T_ELEMENTS_ROW"),
			"TYPE" => "LIST",
			"VALUES" => $arFromTheme + 
				[
					'1' => 1,
					'2' => 2,
					'3' => 3,
					'4' => 4
				],
			"DEFAULT" => "2",
		),
		"TEXT_POSITION" => Array(
			"NAME" => GetMessage("T_TEXT_POSITION"),
			"TYPE" => "LIST",
			"VALUES" => array_merge(
				$arFromTheme,
				[
					'CENTER' => GetMessage('TEXT_POSITION_CENTER'),
					'LEFT' => GetMessage('TEXT_POSITION_LEFT'),
				],
			),
			"DEFAULT" => "LEFT",
		),
	)
);
?>
