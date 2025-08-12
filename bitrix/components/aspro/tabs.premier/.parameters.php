<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();

/**
 * @var string $componentPath
 * @var string $componentName
 * @var array $arCurrentValues
 * @var array $templateProperties
 * @global CUserTypeManager $USER_FIELD_MANAGER
 */

use Bitrix\Main\Loader,
	Bitrix\Main\Web\Json,
	\Bitrix\Main\Localization\Loc,
	Aspro\Premier\Property\CustomFilter;

if(!Loader::includeModule("iblock"))
	return;

$arFromTheme = [];
/* check for custom option */
if (isset($_REQUEST['src_path'])) {
	$_SESSION['src_path_component'] = $_REQUEST['src_path'];
}
if (strpos($_SESSION['src_path_component'], 'custom') === false) {
	$arFromTheme = ['FROM_THEME' => Loc::getMessage('FROM_THEME')];
}

$arTypesEx = CIBlockParameters::GetIBlockTypes(array("-"=>" "));
$arIBlocks=array();
$db_iblock = CIBlock::GetList(array("SORT"=>"ASC"), array("SITE_ID"=>$_REQUEST["site"], "TYPE" => ($arCurrentValues["IBLOCK_TYPE"]!="-"?$arCurrentValues["IBLOCK_TYPE"]:"")));
while($arRes = $db_iblock->Fetch())
	$arIBlocks[$arRes["ID"]] = $arRes["NAME"];

$arSorts = array("ASC"=>GetMessage("T_IBLOCK_DESC_ASC"), "DESC"=>GetMessage("T_IBLOCK_DESC_DESC"));
$arSortFields = array(
		"ID"=>GetMessage("T_IBLOCK_DESC_FID"),
		"NAME"=>GetMessage("T_IBLOCK_DESC_FNAME"),
		"ACTIVE_FROM"=>GetMessage("T_IBLOCK_DESC_FACT"),
		"SORT"=>GetMessage("T_IBLOCK_DESC_FSORT"),
		"TIMESTAMP_X"=>GetMessage("T_IBLOCK_DESC_FTSAMP")
	);

if (0 < intval($arCurrentValues['IBLOCK_ID']))
{
	$rsProp = CIBlockProperty::GetList(Array("sort"=>"asc", "name"=>"asc"), Array("IBLOCK_ID"=>$arCurrentValues["IBLOCK_ID"], "ACTIVE"=>"Y"));
	while ($arr=$rsProp->Fetch())
	{
		if($arr["PROPERTY_TYPE"] != "F")
			$arProperty[$arr["CODE"]] = "[".$arr["CODE"]."] ".$arr["NAME"];

		if($arr["PROPERTY_TYPE"]=="N")
			$arProperty_N[$arr["CODE"]] = "[".$arr["CODE"]."] ".$arr["NAME"];
		if($arr["PROPERTY_TYPE"]=="S")
			$arProperty_S[$arr["CODE"]] = "[".$arr["CODE"]."] ".$arr["NAME"];
		if($arr["PROPERTY_TYPE"]=="F")
			$arProperty_F[$arr["CODE"]] = "[".$arr["CODE"]."] ".$arr["NAME"];

		if($arr["PROPERTY_TYPE"]!="F")
		{
			if($arr["MULTIPLE"] == "Y" && $arr["PROPERTY_TYPE"] == "L")
				$arProperty_XL[$arr["CODE"]] = "[".$arr["CODE"]."] ".$arr["NAME"];
			elseif($arr["PROPERTY_TYPE"] == "L")
				$arProperty_X[$arr["CODE"]] = "[".$arr["CODE"]."] ".$arr["NAME"];
			elseif($arr["PROPERTY_TYPE"] == "E" && $arr["LINK_IBLOCK_ID"] > 0)
				$arProperty_X[$arr["CODE"]] = "[".$arr["CODE"]."] ".$arr["NAME"];
		}
	}
}

$arComponentParameters = array(
	"GROUPS" => array(
	),
	"PARAMETERS" => array(
		"IBLOCK_TYPE" => array(
			"PARENT" => "BASE",
			"NAME" => GetMessage("T_IBLOCK_DESC_LIST_TYPE"),
			"TYPE" => "LIST",
			"VALUES" => $arTypesEx,
			"DEFAULT" => "news",
			"REFRESH" => "Y",
		),
		"IBLOCK_ID" => array(
			"PARENT" => "BASE",
			"NAME" => GetMessage("T_IBLOCK_DESC_LIST_ID"),
			"TYPE" => "LIST",
			"VALUES" => $arIBlocks,
			"DEFAULT" => '={$_REQUEST["ID"]}',
			"REFRESH" => "Y",
		),
		"SECTION_ID" => array(
			"PARENT" => "DATA_SOURCE",
			"NAME" => GetMessage("IBLOCK_SECTION_ID"),
			"TYPE" => "STRING",
			"DEFAULT" => '',
		),
		"SECTION_CODE" => array(
			"PARENT" => "DATA_SOURCE",
			"NAME" => GetMessage("IBLOCK_SECTION_CODE"),
			"TYPE" => "STRING",
			"DEFAULT" => '',
		),
		"ELEMENTS_SOURCE" => array(
			"PARENT" => "DATA_SOURCE",
			"NAME" => GetMessage("T_ELEMENTS_SOURCE"),
			"TYPE" => "LIST",
			"VALUES" => [
				'SHOW_ON_INDEX_PAGE'  => GetMessage("T_SOURCE_SHOW_ON_INDEX_PAGE"),
				'CUSTOM_FILTER'  => GetMessage("T_SOURCE_CUSTOM_FILTER"),
			],
			"DEFAULT" => "SHOW_ON_INDEX_PAGE",
			"REFRESH" => "Y",
		),
	)
);

if ($arCurrentValues["ELEMENTS_SOURCE"] === 'CUSTOM_FILTER') {
	$filterDataValues = array();

	if (
		(int)$arCurrentValues['IBLOCK_ID'] > 0 &&
		Loader::includeModule('aspro.premier')
	) {
		$filterDataValues['iblockId'] = (int)$arCurrentValues['IBLOCK_ID'];
	
		if ($filterDataValues) {
			$arComponentParameters['PARAMETERS'] = array_merge(
				$arComponentParameters['PARAMETERS'],
				[
					'CUSTOM_FILTER' => array(
						'PARENT' => 'DATA_SOURCE',
						'NAME' => GetMessage('CP_BCS_CUSTOM_FILTER'),
						'TYPE' => 'CUSTOM',
						'AJAX_FILE' => CustomFilter::getAjaxFile(),
						'JS_FILE' => CustomFilter::getJSFile(),
						'JS_EVENT' => 'initAsproPremierCustomFilterControl',
						'JS_MESSAGES' => Json::encode([
							'invalid' => GetMessage('CP_BCS_SETTINGS_INVALID_CONDITION')
						]),
						'JS_DATA' => Json::encode($filterDataValues),
						'DEFAULT' => ''
					)
				]
			);
		}
	}
}

$arComponentParameters['PARAMETERS'] = array_merge(
	$arComponentParameters['PARAMETERS'],
	[
		"ELEMENT_SORT_FIELD" => array(
			"PARENT" => "DATA_SOURCE",
			"NAME" => GetMessage("T_IBLOCK_DESC_IBORD1"),
			"TYPE" => "LIST",
			"DEFAULT" => "ACTIVE_FROM",
			"VALUES" => $arSortFields,
			"ADDITIONAL_VALUES" => "Y",
		),
		"ELEMENT_SORT_ORDER" => array(
			"PARENT" => "DATA_SOURCE",
			"NAME" => GetMessage("T_IBLOCK_DESC_IBBY1"),
			"TYPE" => "LIST",
			"DEFAULT" => "DESC",
			"VALUES" => $arSorts,
			"ADDITIONAL_VALUES" => "Y",
		),
		"ELEMENT_SORT_FIELD2" => array(
			"PARENT" => "DATA_SOURCE",
			"NAME" => GetMessage("T_IBLOCK_DESC_IBORD2"),
			"TYPE" => "LIST",
			"DEFAULT" => "SORT",
			"VALUES" => $arSortFields,
			"ADDITIONAL_VALUES" => "Y",
		),
		"ELEMENT_SORT_ORDER2" => array(
			"PARENT" => "DATA_SOURCE",
			"NAME" => GetMessage("T_IBLOCK_DESC_IBBY2"),
			"TYPE" => "LIST",
			"DEFAULT" => "ASC",
			"VALUES" => $arSorts,
			"ADDITIONAL_VALUES" => "Y",
		),
		"FILTER_NAME" => array(
			"PARENT" => "DATA_SOURCE",
			"NAME" => GetMessage("T_IBLOCK_FILTER"),
			"TYPE" => "STRING",
			"DEFAULT" => "",
		),
		"PROPERTY_CODE" => array(
			"PARENT" => "DATA_SOURCE",
			"NAME" => GetMessage("T_IBLOCK_PROPERTY"),
			"TYPE" => "LIST",
			"MULTIPLE" => "Y",
			"VALUES" => $arProperty,
			"ADDITIONAL_VALUES" => "Y",
		),
		"FIELD_CODE" => CIBlockParameters::GetFieldCode(GetMessage("IBLOCK_FIELD"), "DATA_SOURCE"),
		"DETAIL_URL" => CIBlockParameters::GetPathTemplateParam(
			"DETAIL",
			"DETAIL_URL",
			GetMessage("T_IBLOCK_DESC_DETAIL_PAGE_URL"),
			"",
			"URL_TEMPLATES"
		),
		"CACHE_TIME"  =>  array("DEFAULT"=>36000000),
		"CACHE_FILTER" => array(
			"PARENT" => "CACHE_SETTINGS",
			"NAME" => GetMessage("IBLOCK_CACHE_FILTER"),
			"TYPE" => "CHECKBOX",
			"DEFAULT" => "N",
		),
		"CACHE_GROUPS" => array(
			"PARENT" => "CACHE_SETTINGS",
			"NAME" => GetMessage("CP_BNL_CACHE_GROUPS"),
			"TYPE" => "CHECKBOX",
			"DEFAULT" => "Y",
		),
		"SHOW_TABS" => array(
			"NAME" => GetMessage("T_SHOW_TABS"),
			// "TYPE" => "CHECKBOX",
			'TYPE' => 'LIST',
			"VALUES" => $arFromTheme + [
				"Y" => Loc::getMessage('T_YES'),
				"N" => Loc::getMessage('T_NO'),
			],
			"DEFAULT" => "Y",
			'REFRESH' => 'Y',
		),
	]
);

if ($arCurrentValues["SHOW_TABS"] !== 'N') {
	$arComponentParameters['PARAMETERS'] = array_merge(
		$arComponentParameters['PARAMETERS'], 
		[
			'TABS_FILTER' => array(
				"NAME" => GetMessage("T_TABS_FILTER"),
				"TYPE" => "LIST",
				"VALUES" => array(
					"PROPERTY" => GetMessage("T_TABS_FILTER_PROPERTY"),
					"SECTION" => GetMessage("T_TABS_FILTER_SECTION"),
				),
				"DEFAULT" => "PROPERTY",
				'REFRESH' => 'Y',
			),
		]
	);

	if ($arCurrentValues["TABS_FILTER"] !== 'SECTION') {
		$arComponentParameters['PARAMETERS'] = array_merge(
			$arComponentParameters['PARAMETERS'], 
			[
				'HIT_PROP' => array(
					'NAME' => GetMessage('HIT_PROP'),
					'DEFAULT' => 'HIT',
					"TYPE" => "LIST",
					"MULTIPLE" => "N",
					"VALUES" => $arProperty_XL,			
				),
			]
		);
	}
}

$arComponentParameters['PARAMETERS'] = array_merge(
	$arComponentParameters['PARAMETERS'], 
	[
		'TITLE' => array(
			'NAME' => GetMessage('TITLE'),
			'TYPE' => 'STRING',
			'DEFAULT' => GetMessage('TITLE_DEFAULT'),
		),
		'RIGHT_LINK' => array(
			'NAME' => GetMessage('T_RIGHT_LINK'),
			'TYPE' => 'STRING',
			'DEFAULT' => 'catalog/',
		),
		'SHOW_PREVIEW_TEXT' => array(
			'NAME' => GetMEssage('T_SHOW_PREVIEW_TEXT'),
			'TYPE' => 'CHECKBOX',
			'DEFAULT' => 'N',
		),
		'PREVIEW_TEXT_INCLUDE_NAME' => array(
			'NAME' => GetMessage('PREVIEW_TEXT_INCLUDE_NAME'),
			'TYPE' => 'STRING',
		),
	]
);
