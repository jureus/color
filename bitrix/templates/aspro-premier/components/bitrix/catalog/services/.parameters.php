<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Localization\Loc;

global $USER_FIELD_MANAGER;
use Bitrix\Main\Loader,
	Bitrix\Iblock,
	Aspro\Premier\Functions\ExtComponentParameter;

if(
	!Loader::includeModule('iblock') ||
	!Loader::includeModule('aspro.premier')
){
	return;
}

CBitrixComponent::includeComponentClass('bitrix:catalog.section');

$arSKU = $boolSKU = false;
$arPropertySort = $arPropertySortDefault = $arPropertyDefaultSort = array();
$arPrice = $arProperty = $arProperty_N = $arProperty_X = $arProperty_F = $arProperty_S = array();

$arAscDesc = array(
	'asc' => GetMessage('IBLOCK_SORT_ASC'),
	'desc' => GetMessage('IBLOCK_SORT_DESC'),
);
$arSort = CIBlockParameters::GetElementSortFields(
	array('SHOWS', 'SORT', 'TIMESTAMP_X', 'NAME', 'ID', 'ACTIVE_FROM', 'ACTIVE_TO'),
	array('KEY_LOWERCASE' => 'Y')
);
$arPropertySortDefault = array("SORT", "SHOWS", "NAME");
$arPropertySort = array(
	"SORT"=>GetMessage("SORT_BUTTONS_SORT"),
	"SHOWS"=>GetMessage("SORT_BUTTONS_POPULARITY"),
	"NAME"=>GetMessage("SORT_BUTTONS_NAME"),
	"CUSTOM"=>GetMessage("SORT_BUTTONS_CUSTOM")
);

if (Loader::includeModule("catalog")) {
	$arSort = array_merge($arSort, CCatalogIBlockParameters::GetCatalogSortFields(), array("PROPERTY_MINIMUM_PRICE"=>GetMessage("SORT_PRICES_MINIMUM_PRICE"), "PROPERTY_MAXIMUM_PRICE"=>GetMessage("SORT_PRICES_MAXIMUM_PRICE"), "REGION_PRICE"=>GetMessage("SORT_PRICES_REGION_PRICE")));
	if (isset($arSort['CATALOG_AVAILABLE'])) {
		unset($arSort['CATALOG_AVAILABLE']);
	}

	$rsPrice = CCatalogGroup::GetList($v1="sort", $v2="asc");
	while ($arr=$rsPrice->Fetch()) {
		$arPrice[$arr["NAME"]] = "[".$arr["NAME"]."] ".$arr["NAME_LANG"];
	}
	if ((isset($arCurrentValues['IBLOCK_ID']) && (int)$arCurrentValues['IBLOCK_ID']) > 0) {
		$arSKU = CCatalogSKU::GetInfoByProductIBlock($arCurrentValues['IBLOCK_ID']);
		$boolSKU = !empty($arSKU) && is_array($arSKU);
	}
	$arPropertySortDefault = array_merge($arPropertySortDefault, array("PRICES", "QUANTITY"));
	$arPropertySort = array_merge($arPropertySort, array(
		"PRICES"=>GetMessage("SORT_BUTTONS_PRICE"),
		"QUANTITY"=>GetMessage("SORT_BUTTONS_QUANTITY")
	));
} else {
	$arPrice = $arProperty_N;
}

$propertyIterator = Iblock\PropertyTable::getList(array(
	'select' => array('ID', 'IBLOCK_ID', 'NAME', 'CODE', 'PROPERTY_TYPE', 'MULTIPLE', 'LINK_IBLOCK_ID', 'USER_TYPE', 'SORT'),
	'filter' => array(
		'=IBLOCK_ID' => $arCurrentValues['IBLOCK_ID'],
		'=ACTIVE' => 'Y'
	),
	'order' => array(
		'SORT' => 'ASC',
		'NAME' => 'ASC'
	)
));
while($property = $propertyIterator->fetch()){
	$propertyCode =(string)$property['CODE'];

	if($propertyCode == '')
		$propertyCode = $property['ID'];

	$propertyName = '['.$propertyCode.'] '.$property['NAME'];
	$arPropertySort[$propertyCode] = $propertyName;

	if($property['PROPERTY_TYPE'] != Iblock\PropertyTable::TYPE_FILE){
		$arProperty[$propertyCode] = $propertyName;

		if($property['MULTIPLE'] == 'Y'){
			$arProperty_X[$propertyCode] = $propertyName;
		}
		elseif($property['PROPERTY_TYPE'] == Iblock\PropertyTable::TYPE_LIST){
			$arProperty_X[$propertyCode] = $propertyName;
		}
		elseif($property['PROPERTY_TYPE'] == Iblock\PropertyTable::TYPE_ELEMENT &&(int)$property['LINK_IBLOCK_ID'] > 0){
			$arProperty_X[$propertyCode] = $propertyName;
		}
	}
	else{
		$arProperty_F[$propertyCode] = $propertyName;
	}

	if($property['PROPERTY_TYPE'] == Iblock\PropertyTable::TYPE_NUMBER){
		$arProperty_N[$propertyCode] = $propertyName;
	}

	if($property['PROPERTY_TYPE'] == Iblock\PropertyTable::TYPE_STRING){
		$arProperty_S[$propertyCode] = $propertyName;
	}
}

unset($propertyCode, $propertyName, $property, $propertyIterator);

if ($arCurrentValues['SORT_PROP']) {
    foreach ($arCurrentValues['SORT_PROP'] as $code) {
        if(!empty($arPropertySort[$code])){
            $arPropertyDefaultSort[$code] = $arPropertySort[$code];
        }
    }
} else {
    foreach ($arPropertySortDefault as $code) {
        if(!empty($arPropertySort[$code])){
            $arPropertyDefaultSort[$code] = $arPropertySort[$code];
        }
    }
}

$arRegionPrice = $arPrice;
if (Loader::includeModule("catalog")) {
	$arPrice  = array_merge(array("MINIMUM_PRICE"=>GetMessage("SORT_PRICES_MINIMUM_PRICE"), "MAXIMUM_PRICE"=>GetMessage("SORT_PRICES_MAXIMUM_PRICE"), "REGION_PRICE"=>GetMessage("SORT_PRICES_REGION_PRICE")), $arPrice);
}

$arUserFields_S = $arUserFields_E = array();
$arUserFields = $USER_FIELD_MANAGER->GetUserFields("IBLOCK_".$arCurrentValues["IBLOCK_ID"]."_SECTION");
foreach($arUserFields as $FIELD_NAME=>$arUserField){
	if($arUserField["USER_TYPE"]["BASE_TYPE"] == "enum"){
		$arUserFields_E[$FIELD_NAME] = $arUserField["LIST_COLUMN_LABEL"]? $arUserField["LIST_COLUMN_LABEL"]: $FIELD_NAME;
	}

	if($arUserField["USER_TYPE"]["BASE_TYPE"] == "string"){
		$arUserFields_S[$FIELD_NAME] = $arUserField["LIST_COLUMN_LABEL"]? $arUserField["LIST_COLUMN_LABEL"]: $FIELD_NAME;
	}
}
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

$arTemplateParametersParts = array();

ExtComponentParameter::init(__DIR__, $arCurrentValues);
ExtComponentParameter::init(__DIR__, $arCurrentValues);
ExtComponentParameter::addBaseParameters(array(
	array(
		array('SECTION' => 'SERVICES_PAGE', 'OPTION' => 'SECTIONS_TYPE_VIEW_SERVICES'),
		'SECTIONS_TYPE_VIEW',
	),
	array(
		array('SECTION' => 'SERVICES_PAGE', 'OPTION' => 'SECTION_TYPE_VIEW_SERVICES'),
		'SECTION_TYPE_VIEW',
	),
	array(
		array('SECTION' => 'SERVICES_PAGE', 'OPTION' => 'ELEMENTS_PAGE_SERVICES'),
		'SECTION_ELEMENTS_TYPE_VIEW'
	),
	array(
		array('SECTION' => 'SERVICES_PAGE', 'OPTION' => 'SERVICES_PAGE_DETAIL'),
		'ELEMENT_TYPE_VIEW'
	),
));

ExtComponentParameter::addRelationBlockParameters(array(
	ExtComponentParameter::RELATION_BLOCK_DESC,
	ExtComponentParameter::RELATION_BLOCK_CHAR,
	array(
		ExtComponentParameter::RELATION_BLOCK_GALLERY,
		'additionalParams' => array(
			'toggle' => true,
			'type' => array(
				ExtComponentParameter::GALLERY_TYPE_BIG,
				ExtComponentParameter::GALLERY_TYPE_SMALL,
			)
		),
	),
	ExtComponentParameter::RELATION_BLOCK_VIDEO,
	ExtComponentParameter::RELATION_BLOCK_DOCS,
	ExtComponentParameter::RELATION_BLOCK_REVIEWS,
	ExtComponentParameter::RELATION_BLOCK_FAQ,
	ExtComponentParameter::RELATION_BLOCK_SALE,
	ExtComponentParameter::RELATION_BLOCK_ARTICLES,
	ExtComponentParameter::RELATION_BLOCK_SERVICES,
	ExtComponentParameter::RELATION_BLOCK_GOODS,
	array(
		ExtComponentParameter::RELATION_BLOCK_DOPS,
		'additionalParams' => [
			'toggle' => false,
		],
	),
	ExtComponentParameter::RELATION_BLOCK_COMMENTS,
));

ExtComponentParameter::addOrderBlockParameters(array(
	ExtComponentParameter::ORDER_BLOCK_ORDER_FORM,
	ExtComponentParameter::ORDER_BLOCK_SALE,
	ExtComponentParameter::ORDER_BLOCK_TIZERS,
	ExtComponentParameter::ORDER_BLOCK_TABS,

	ExtComponentParameter::ORDER_BLOCK_GALLERY,
	ExtComponentParameter::ORDER_BLOCK_SERVICES,
	ExtComponentParameter::ORDER_BLOCK_ARTICLES,
	ExtComponentParameter::ORDER_BLOCK_GOODS,
	ExtComponentParameter::ORDER_BLOCK_COMMENTS,
));

ExtComponentParameter::addOrderTabParameters(array(
	ExtComponentParameter::ORDER_BLOCK_DESC,
	ExtComponentParameter::ORDER_BLOCK_CHAR,
	ExtComponentParameter::ORDER_BLOCK_VIDEO,
	ExtComponentParameter::ORDER_BLOCK_FAQ,
	ExtComponentParameter::ORDER_BLOCK_DOCS,
	ExtComponentParameter::ORDER_BLOCK_REVIEWS,
	ExtComponentParameter::ORDER_BLOCK_DOPS,
));

ExtComponentParameter::addOrderAllParameters(array(
	ExtComponentParameter::ORDER_BLOCK_ORDER_FORM,
	ExtComponentParameter::ORDER_BLOCK_SALE,
	ExtComponentParameter::ORDER_BLOCK_TIZERS,
	ExtComponentParameter::ORDER_BLOCK_DESC,
	ExtComponentParameter::ORDER_BLOCK_CHAR,
	ExtComponentParameter::ORDER_BLOCK_REVIEWS,
	ExtComponentParameter::ORDER_BLOCK_GALLERY,
	ExtComponentParameter::ORDER_BLOCK_VIDEO,
	ExtComponentParameter::ORDER_BLOCK_SERVICES,
	ExtComponentParameter::ORDER_BLOCK_ARTICLES,
	ExtComponentParameter::ORDER_BLOCK_FAQ,
	ExtComponentParameter::ORDER_BLOCK_DOCS,
	ExtComponentParameter::ORDER_BLOCK_GOODS,
	ExtComponentParameter::ORDER_BLOCK_DOPS,
	ExtComponentParameter::ORDER_BLOCK_COMMENTS,
));

ExtComponentParameter::addUseTabParameter('USE_DETAIL_TABS_SERVICES');

ExtComponentParameter::addCheckBoxParameter('USE_SHARE', [
	"DEFAULT" => "N"
]);
ExtComponentParameter::addCheckBoxParameter('DETAIL_USE_TAGS', [
	"DEFAULT" => "N"
]);
ExtComponentParameter::addCheckBoxParameter('SHOW_CATEGORY', [
	"DEFAULT" => "N"
]);
ExtComponentParameter::addSelectParameter('PROPERTIES_DISPLAY_TYPE', [
	'VALUES' => [
		"BLOCK" => GetMessage("PROPERTIES_DISPLAY_TYPE_BLOCK"),
		"TABLE" => GetMessage("PROPERTIES_DISPLAY_TYPE_TABLE")
	],
	"DEFAULT" => "TABLE"
]);

if ($arCurrentValues['SECTION_TYPE_VIEW'] !== 'FROM_MODULE') {
	ExtComponentParameter::addSelectParameter('SECTION_IMAGES', [
		'NAME' => Loc::getMessage('ASPRO__SELECT_PARAM__IMAGES').' '.GetMessage('FOR_SECTION'),
		'PARENT' => ExtComponentParameter::PARENT_GROUP_SECTIONS,
		'VALUES' => [
			'PICTURES' => Loc::getMessage('ASPRO__SELECT_PARAM__PICTURES'),
			'ICONS' => Loc::getMessage('ASPRO__SELECT_PARAM__ICONS'),
			'N' => Loc::getMessage('ASPRO__SELECT_PARAM__NO'),
		],
		'DEFAULT' => 'PICTURES',
		'SORT' => 999
	]);

	ExtComponentParameter::addSelectParameter('SECTION_BORDERED', [
		'NAME' => Loc::getMessage('ASPRO__SELECT_PARAM__BORDERED').' '.GetMessage('FOR_SECTION'),
		'PARENT' => ExtComponentParameter::PARENT_GROUP_SECTIONS,
		'VALUES' => [
			'Y' => Loc::getMessage('ASPRO__SELECT_PARAM__YES'),
			'N' => Loc::getMessage('ASPRO__SELECT_PARAM__NO'),
		],
		'DEFAULT' => 'Y',
		'SORT' => 999
	]);

	ExtComponentParameter::addSelectParameter('SECTION_FON', [
		'NAME' => Loc::getMessage('ASPRO__SELECT_PARAM__FON').' '.GetMessage('FOR_SECTION'),
		'PARENT' => ExtComponentParameter::PARENT_GROUP_SECTIONS,
		'VALUES' => [
			'Y' => Loc::getMessage('ASPRO__SELECT_PARAM__YES'),
			'N' => Loc::getMessage('ASPRO__SELECT_PARAM__NO'),
		],
		'DEFAULT' => 'N',
		'SORT' => 999
	]);
}

if ($arCurrentValues['SECTIONS_TYPE_VIEW'] !== 'FROM_MODULE') {
	ExtComponentParameter::addSelectParameter('SECTIONS_IMAGES', [
		'NAME' => Loc::getMessage('ASPRO__SELECT_PARAM__IMAGES').' '.GetMessage('FOR_SECTIONS'),
		'PARENT' => ExtComponentParameter::PARENT_GROUP_SECTIONS,
		'VALUES' => [
			'PICTURES' => Loc::getMessage('ASPRO__SELECT_PARAM__PICTURES'),
			'ICONS' => Loc::getMessage('ASPRO__SELECT_PARAM__ICONS'),
			'N' => Loc::getMessage('ASPRO__SELECT_PARAM__NO'),
		],
		'DEFAULT' => 'PICTURES',
		'SORT' => 999
	]);

	ExtComponentParameter::addSelectParameter('SECTIONS_BORDERED', [
		'NAME' => Loc::getMessage('ASPRO__SELECT_PARAM__BORDERED').' '.GetMessage('FOR_SECTIONS'),
		'PARENT' => ExtComponentParameter::PARENT_GROUP_SECTIONS,
		'VALUES' => [
			'Y' => Loc::getMessage('ASPRO__SELECT_PARAM__YES'),
			'N' => Loc::getMessage('ASPRO__SELECT_PARAM__NO'),
		],
		'DEFAULT' => 'Y',
		'SORT' => 999
	]);

	ExtComponentParameter::addSelectParameter('SECTIONS_FON', [
		'NAME' => Loc::getMessage('ASPRO__SELECT_PARAM__FON').' '.GetMessage('FOR_SECTIONS'),
		'PARENT' => ExtComponentParameter::PARENT_GROUP_SECTIONS,
		'VALUES' => [
			'Y' => Loc::getMessage('ASPRO__SELECT_PARAM__YES'),
			'N' => Loc::getMessage('ASPRO__SELECT_PARAM__NO'),
		],
		'DEFAULT' => 'N',
		'SORT' => 999
	]);
}

if ($arCurrentValues['SECTION_ELEMENTS_TYPE_VIEW'] !== 'FROM_MODULE') {
	ExtComponentParameter::addSelectParameter('ELEMENTS_IMAGES', [
		'NAME' => Loc::getMessage('ASPRO__SELECT_PARAM__IMAGES'),
		'PARENT' => ExtComponentParameter::PARENT_GROUP_LIST,
		'VALUES' => [
			'PICTURES' => Loc::getMessage('ASPRO__SELECT_PARAM__PICTURES'),
			'ICONS' => Loc::getMessage('ASPRO__SELECT_PARAM__ICONS'),
			'N' => Loc::getMessage('ASPRO__SELECT_PARAM__NO'),
		],
		'DEFAULT' => 'PICTURES',
		'SORT' => 999
	]);

	ExtComponentParameter::addSelectParameter('ELEMENTS_BORDERED', [
		'NAME' => Loc::getMessage('ASPRO__SELECT_PARAM__BORDERED'),
		'PARENT' => ExtComponentParameter::PARENT_GROUP_LIST,
		'VALUES' => [
			'Y' => Loc::getMessage('ASPRO__SELECT_PARAM__YES'),
			'N' => Loc::getMessage('ASPRO__SELECT_PARAM__NO'),
		],
		'DEFAULT' => 'Y',
		'SORT' => 999
	]);

	ExtComponentParameter::addSelectParameter('ELEMENTS_FON', [
		'NAME' => Loc::getMessage('ASPRO__SELECT_PARAM__FON'),
		'PARENT' => ExtComponentParameter::PARENT_GROUP_LIST,
		'VALUES' => [
			'Y' => Loc::getMessage('ASPRO__SELECT_PARAM__YES'),
			'N' => Loc::getMessage('ASPRO__SELECT_PARAM__NO'),
		],
		'DEFAULT' => 'N',
		'SORT' => 999
	]);
}

ExtComponentParameter::appendTo($arTemplateParameters);

$arTemplateParameters['SHOW_DETAIL_LINK'] = [
	'PARENT' => ExtComponentParameter::PARENT_GROUP_LIST,
	'NAME' => Loc::getMessage('SHOW_DETAIL_LINK'),
	'TYPE' => 'CHECKBOX',
	'DEFAULT' => 'Y',
];

$arTemplateParameters = array_merge($arTemplateParameters, array(
	'SHOW_SECTION_PREVIEW_DESCRIPTION' => array(
		'PARENT' => ExtComponentParameter::PARENT_GROUP_LIST,
		'SORT' => 700,
		'NAME' => Loc::getMessage('T_SHOW_SECTION_PREVIEW_DESCRIPTION'),
		'TYPE' => 'CHECKBOX',
		'DEFAULT' => 'Y',
	),
	'SHOW_SECTION_DESCRIPTION' => array(
		'PARENT' => ExtComponentParameter::PARENT_GROUP_LIST,
		'SORT' => 700,
		'NAME' => Loc::getMessage('T_SHOW_SECTION_DESCRIPTION'),
		'TYPE' => 'CHECKBOX',
		'DEFAULT' => 'Y',
	),
	'SHOW_SECTION' => array(
		'PARENT' => ExtComponentParameter::PARENT_GROUP_LIST,
		'SORT' => 700,
		'NAME' => Loc::getMessage('T_SHOW_SECTION'),
		'TYPE' => 'CHECKBOX',
		'DEFAULT' => 'Y',
	),
	"INCLUDE_SUBSECTIONS" => array(
		"PARENT" => ExtComponentParameter::PARENT_GROUP_LIST,
		"NAME" => Loc::getMessage("CP_BC_INCLUDE_SUBSECTIONS"),
		"TYPE" => "LIST",
		"VALUES" => array(
			"Y" => Loc::getMessage('CP_BC_INCLUDE_SUBSECTIONS_ALL'),
			"A" => Loc::getMessage('CP_BC_INCLUDE_SUBSECTIONS_ACTIVE'),
			"N" => Loc::getMessage('CP_BC_INCLUDE_SUBSECTIONS_NO'),
		),
		"DEFAULT" => "Y",
	),
	'SHOW_CHILD_SECTIONS' => array(
		'PARENT' => ExtComponentParameter::PARENT_GROUP_LIST,
		'SORT' => 700,
		'NAME' => Loc::getMessage('SHOW_CHILD_SECTIONS'),
		'TYPE' => 'CHECKBOX',
		'DEFAULT' => 'Y',
	),
	'SHOW_CHILD_ELEMENTS' => array(
		'PARENT' => ExtComponentParameter::PARENT_GROUP_LIST,
		'SORT' => 700,
		'NAME' => Loc::getMessage('SHOW_CHILD_ELEMENTS'),
		'TYPE' => 'CHECKBOX',
		'DEFAULT' => 'N',
		'REFRESH' => 'Y',
	),
	'S_ORDER_SERVISE' => array(
		'PARENT' => ExtComponentParameter::PARENT_GROUP_DETAIL,
		'SORT' => 701,
		'NAME' => Loc::getMessage('S_ORDER_SERVISE'),
		'TYPE' => 'TEXT',
		'DEFAULT' => '',
	),
	'FORM_ID_ORDER_SERVISE' => array(
		'PARENT' => ExtComponentParameter::PARENT_GROUP_DETAIL,
		'SORT' => 701,
		'NAME' => Loc::getMessage('T_FORM_ID_ORDER_SERVISE'),
		'TYPE' => 'TEXT',
		'DEFAULT' => '',
	),
));

if ($arCurrentValues['SHOW_CHILD_ELEMENTS'] == 'Y') {
	$arTemplateParameters['SHOW_ELEMENTS_IN_LAST_SECTION'] = array(
		'PARENT' => ExtComponentParameter::PARENT_GROUP_LIST,
		'SORT' => 700,
		'NAME' => Loc::getMessage('SHOW_ELEMENTS_IN_LAST_SECTION'),
		'TYPE' => 'CHECKBOX',
		'DEFAULT' => 'N',
	);
}

// merge parameters
foreach ($arTemplateParametersParts as $i => $part) {
	$arTemplateParameters = array_merge($arTemplateParameters, $part);
}
