<?
use Bitrix\Main\Loader,
	Bitrix\Main\ModuleManager,
	Bitrix\Main\Web\Json,
	Bitrix\Iblock,
	Bitrix\Main\Localization\Loc,
	Aspro\Premier\Functions\ExtComponentParameter;

Loc::loadMessages(__FILE__);

if(
	!Loader::includeModule('iblock') ||
	!Loader::includeModule('aspro.premier')
){
	return;
}

CBitrixComponent::includeComponentClass('bitrix:catalog.section');

$arPropertySort = $arPropertySortDefault = $arPropertyDefaultSort = array();

$arPropertySortDefault = array("SORT", "SHOWS", "NAME");
$arPropertySort = array(
	"SORT"=>GetMessage("SORT_BUTTONS_SORT"),
	"SHOWS"=>GetMessage("SORT_BUTTONS_POPULARITY"),
	"NAME"=>GetMessage("SORT_BUTTONS_NAME"),
);

$arSort = CIBlockParameters::GetElementSortFields(
	['SHOWS', 'SORT', 'TIMESTAMP_X', 'NAME', 'ID', 'ACTIVE_FROM', 'ACTIVE_TO'],
	['KEY_LOWERCASE' => 'Y'],
);

$propertyIterator = \Bitrix\Iblock\PropertyTable::getList(array(
	'select' => array('ID', 'IBLOCK_ID', 'NAME', 'CODE', 'PROPERTY_TYPE', 'MULTIPLE', 'LINK_IBLOCK_ID', 'USER_TYPE', 'SORT'),
	'filter' => array(
		'=IBLOCK_ID' => $arCurrentValues['CATALOG_IBLOCK_ID'] ?? CPremier::getFrontParametrValue('CATALOG_IBLOCK_ID'),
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
}
unset($propertyCode, $propertyName, $property, $propertyIterator);

if($arCurrentValues['SORT_PROP']){
	foreach($arCurrentValues['SORT_PROP'] as $code){
		$arPropertyDefaultSort[$code] = $arPropertySort[$code];
	}
}
else {
	foreach($arPropertySortDefault as $code){
		$arPropertyDefaultSort[$code] = $arPropertySort[$code];
	}
}

$arAscDesc = [
	'asc' => Loc::getMessage('IBLOCK_SORT_ASC'),
	'desc' => Loc::getMessage('IBLOCK_SORT_DESC'),
];

$arIBlocks = [];
$rsIBlock = CIBlock::GetList(
	[
		'ID' => 'ASC'
	],
	[
		// 'TYPE' => $arCurrentValues['IBLOCK_TYPE'], 
		'ACTIVE' => 'Y'
	]
);
while ($arIBlock = $rsIBlock->Fetch()) {
	$arIBlocks[$arIBlock['ID']] = "[{$arIBlock['ID']}] {$arIBlock['NAME']}";
}

$arTemplateParametersParts = [];

ExtComponentParameter::addTextParameter('CATALOG_IBLOCK_ID', [
	"NAME" => GetMessage('T_CATALOG_IBLOCK_ID')
]);

ExtComponentParameter::init(__DIR__, $arCurrentValues);
ExtComponentParameter::addBaseParameters([
	[
		['SECTION' => 'SECTION', 'OPTION' => 'BRANDS_PAGE'],
		'SECTION_ELEMENTS_TYPE_VIEW'
	],
	[
		['SECTION' => 'SECTION', 'OPTION' => 'BRANDS_DETAIL_PAGE'],
		'ELEMENT_TYPE_VIEW'
	],
]);

ExtComponentParameter::addRelationBlockParameters([
	ExtComponentParameter::RELATION_BLOCK_PREVIEW_TEXT,
	ExtComponentParameter::RELATION_BLOCK_DESC,
	[
		ExtComponentParameter::RELATION_BLOCK_GALLERY,
		'additionalParams' => [
			'toggle' => true,
			'type' => [
				ExtComponentParameter::GALLERY_TYPE_BIG,
				ExtComponentParameter::GALLERY_TYPE_SMALL,
			]
		],	
	],
	ExtComponentParameter::RELATION_BLOCK_TIZERS,
	ExtComponentParameter::RELATION_BLOCK_BRANDS,
	ExtComponentParameter::RELATION_BLOCK_VIDEO,
	ExtComponentParameter::RELATION_BLOCK_GOODS,
	ExtComponentParameter::RELATION_BLOCK_SERVICES,
	ExtComponentParameter::RELATION_BLOCK_ARTICLES,
	ExtComponentParameter::RELATION_BLOCK_NEWS,
	ExtComponentParameter::RELATION_BLOCK_STAFF,
	ExtComponentParameter::RELATION_BLOCK_SALE,
	ExtComponentParameter::RELATION_BLOCK_PROJECTS,
	ExtComponentParameter::RELATION_BLOCK_REVIEWS,
	[
		ExtComponentParameter::RELATION_BLOCK_DOPS,
		'additionalParams' => [
			'toggle' => false,
		],		
	],
	ExtComponentParameter::RELATION_BLOCK_COMMENTS,
]);

ExtComponentParameter::addOrderAllParameters([
	ExtComponentParameter::ORDER_BLOCK_PREVIEW_TEXT,
	ExtComponentParameter::ORDER_BLOCK_DESC,
	ExtComponentParameter::ORDER_BLOCK_TIZERS,
	ExtComponentParameter::ORDER_BLOCK_BRANDS,
	ExtComponentParameter::ORDER_BLOCK_VIDEO,
	ExtComponentParameter::ORDER_BLOCK_GALLERY,
	ExtComponentParameter::ORDER_BLOCK_LIST_GOODS,
	ExtComponentParameter::ORDER_BLOCK_SERVICES,
	ExtComponentParameter::ORDER_BLOCK_ARTICLES,
	ExtComponentParameter::ORDER_BLOCK_NEWS,
	ExtComponentParameter::ORDER_BLOCK_STAFF,
	ExtComponentParameter::ORDER_BLOCK_SALE,
	ExtComponentParameter::ORDER_BLOCK_PROJECTS,
	ExtComponentParameter::ORDER_BLOCK_REVIEWS,
	ExtComponentParameter::ORDER_BLOCK_DOPS,
	ExtComponentParameter::ORDER_BLOCK_COMMENTS,
]);

// ExtComponentParameter::addUseTabParameter('USE_DETAIL_TABS_ARTICLES');

ExtComponentParameter::addCheckBoxParameter('USE_SHARE', [
	"DEFAULT" => "N"
]);
ExtComponentParameter::addCheckBoxParameter('SHOW_CATEGORY', [
	"DEFAULT" => "Y"
]);
ExtComponentParameter::addCheckBoxParameter('DETAIL_USE_TAGS', [
	"DEFAULT" => "N"
]);

ExtComponentParameter::addSelectParameter('PROPERTIES_DISPLAY_TYPE', [
	'VALUES' => [
		"BLOCK" => Loc::getMessage("PROPERTIES_DISPLAY_TYPE_BLOCK"),
		"TABLE" => Loc::getMessage("PROPERTIES_DISPLAY_TYPE_TABLE")
	],
	"DEFAULT" => "TABLE"
]);

if (strpos($arCurrentValues['SECTION_ELEMENTS_TYPE_VIEW'], 'list_elements_1') !== false) {
	ExtComponentParameter::addSelectParameter('ELEMENTS_COUNT', [
		'PARENT' => ExtComponentParameter::PARENT_GROUP_LIST,
		'NAME' => Loc::getMessage('ASPRO__SELECT_PARAM__ELEMENTS_IN_ROW'),
		"VALUES" => [
			"1" => Loc::getMessage('ASPRO__SELECT_PARAM__ELEMENTS_IN_ROW_VALUE', ['#ELEMENTS#' => 1]),
			"2" => Loc::getMessage('ASPRO__SELECT_PARAM__ELEMENTS_IN_ROW_VALUE', ['#ELEMENTS#' => 2]),
			"3" => Loc::getMessage('ASPRO__SELECT_PARAM__ELEMENTS_IN_ROW_VALUE', ['#ELEMENTS#' => 3]),
			"4" => Loc::getMessage('ASPRO__SELECT_PARAM__ELEMENTS_IN_ROW_VALUE', ['#ELEMENTS#' => 4]),
		],
		"DEFAULT" => "4",
		'SORT' => 999
	]);
}

if (strpos($arCurrentValues['SECTION_ELEMENTS_TYPE_VIEW'], 'list_elements_2') !== false) {
	ExtComponentParameter::addSelectParameter('ELEMENTS_COUNT', [
		'PARENT' => ExtComponentParameter::PARENT_GROUP_LIST,
		'NAME' => Loc::getMessage('ASPRO__SELECT_PARAM__ELEMENTS_IN_ROW'),
		"VALUES" => [
			"1" => Loc::getMessage('ASPRO__SELECT_PARAM__ELEMENTS_IN_ROW_VALUE', ['#ELEMENTS#' => 1]),
			"2" => Loc::getMessage('ASPRO__SELECT_PARAM__ELEMENTS_IN_ROW_VALUE', ['#ELEMENTS#' => 2]),
			"3" => Loc::getMessage('ASPRO__SELECT_PARAM__ELEMENTS_IN_ROW_VALUE', ['#ELEMENTS#' => 3]),
			"4" => Loc::getMessage('ASPRO__SELECT_PARAM__ELEMENTS_IN_ROW_VALUE', ['#ELEMENTS#' => 4]),
		],
		"DEFAULT" => "4",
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

$arTemplateParameters = array_merge($arTemplateParameters, [
	'INCLUDE_SUBSECTIONS' => [
		'PARENT' => ExtComponentParameter::PARENT_GROUP_LIST,
		'NAME' => Loc::getMessage('T_INCLUDE_SUBSECTIONS'),
		'TYPE' => 'CHECKBOX',
		'DEFAULT' => 'Y',
	],
]);

$arTemplateParameters["VIEW_TYPE"] = [
	'PARENT' => ExtComponentParameter::PARENT_GROUP_DETAIL,
	"NAME" => Loc::getMessage("DEFAULT_LIST_TEMPLATE"),
	"TYPE" => "LIST",
	"VALUES" => [
		"table" => Loc::getMessage("DEFAULT_LIST_TEMPLATE_BLOCK"),
		"list" => Loc::getMessage("DEFAULT_LIST_TEMPLATE_LIST"),
		"price" => Loc::getMessage("DEFAULT_LIST_TEMPLATE_TABLE")
	],
	"DEFAULT" => "table",
];

$arTemplateParameters['SORT_PROP'] = array(
	'PARENT' => ExtComponentParameter::PARENT_GROUP_DETAIL,
	'NAME' => GetMessage('T_SORT_PROP'),
	'TYPE' => 'LIST',
	'VALUES' => $arPropertySort,
	'SIZE' => 3,
	'MULTIPLE' => 'Y',
	'REFRESH' => 'Y'
);
$arTemplateParameters['SORT_PROP_DEFAULT'] = array(
	'PARENT' => ExtComponentParameter::PARENT_GROUP_DETAIL,
	'NAME' => GetMessage('T_SORT_PROP_DEFAULT'),
	'TYPE' => 'LIST',
	'VALUES' => $arPropertyDefaultSort,
);

//merge parameters to one array
foreach ($arTemplateParametersParts as $i => $part) {
	$arTemplateParameters = array_merge($arTemplateParameters, $part);
}
?>