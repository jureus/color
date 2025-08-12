<?
use Bitrix\Main\Loader,
	Bitrix\Main\ModuleManager,
	Bitrix\Main\Web\Json,
	Bitrix\Iblock,
	Bitrix\Main\Localization\Loc,
	Aspro\Premier\Functions\ExtComponentParameter;

if(
	!Loader::includeModule('iblock') ||
	!Loader::includeModule('aspro.premier')
){
	return;
}

CBitrixComponent::includeComponentClass('bitrix:catalog.section');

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
		// 'TYPE' => $arCurrentValues['IBLOCK_TYPE'],
		'ACTIVE' => 'Y'
	]
);
while ($arIBlock = $rsIBlock->Fetch()) {
	$arIBlocks[$arIBlock['ID']] = "[{$arIBlock['ID']}] {$arIBlock['NAME']}";
}

$arTemplateParametersParts = [];

ExtComponentParameter::init(__DIR__, $arCurrentValues);
ExtComponentParameter::addBaseParameters();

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
    ExtComponentParameter::RELATION_BLOCK_FAQ,
));

ExtComponentParameter::addOrderAllParameters(array(
	ExtComponentParameter::ORDER_BLOCK_TIZERS,
	ExtComponentParameter::ORDER_BLOCK_DESC,
	ExtComponentParameter::ORDER_BLOCK_ORDER_FORM,
	ExtComponentParameter::ORDER_BLOCK_SALE,
	ExtComponentParameter::ORDER_BLOCK_CHAR,
	ExtComponentParameter::ORDER_BLOCK_REVIEWS,
	ExtComponentParameter::ORDER_BLOCK_GALLERY,
	ExtComponentParameter::ORDER_BLOCK_VIDEO,
	ExtComponentParameter::ORDER_BLOCK_SERVICES,
	ExtComponentParameter::ORDER_BLOCK_ARTICLES,
	ExtComponentParameter::ORDER_BLOCK_DOCS,
	ExtComponentParameter::ORDER_BLOCK_GOODS,
	ExtComponentParameter::ORDER_BLOCK_DOPS,
	ExtComponentParameter::ORDER_BLOCK_COMMENTS,
    ExtComponentParameter::ORDER_BLOCK_FAQ,
));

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

if (strpos($arCurrentValues['SECTION_ELEMENTS_TYPE_VIEW'], 'list_elements_1') !== false) {
	ExtComponentParameter::addSelectParameter('ELEMENTS_COUNT', [
		'PARENT' => ExtComponentParameter::PARENT_GROUP_LIST,
		'NAME' => GetMessage('ASPRO__SELECT_PARAM__ELEMENTS_IN_ROW'),
		"VALUES" => [
			"3" => GetMessage('ASPRO__SELECT_PARAM__ELEMENTS_IN_ROW_VALUE', ['#ELEMENTS#' => 3]),
			"4" => GetMessage('ASPRO__SELECT_PARAM__ELEMENTS_IN_ROW_VALUE', ['#ELEMENTS#' => 4]),
			"5" => GetMessage('ASPRO__SELECT_PARAM__ELEMENTS_IN_ROW_VALUE', ['#ELEMENTS#' => 5]),
		],
		"DEFAULT" => "4",
		'SORT' => 999
	]);
}
if (strpos($arCurrentValues['SECTION_ELEMENTS_TYPE_VIEW'], 'list_elements_2') !== false) {
	ExtComponentParameter::addSelectParameter('ELEMENTS_COUNT', [
		'PARENT' => ExtComponentParameter::PARENT_GROUP_LIST,
		'NAME' => GetMessage('ASPRO__SELECT_PARAM__ELEMENTS_IN_ROW'),
		"VALUES" => [
			"3" => GetMessage('ASPRO__SELECT_PARAM__ELEMENTS_IN_ROW_VALUE', ['#ELEMENTS#' => 3]),
			"4" => GetMessage('ASPRO__SELECT_PARAM__ELEMENTS_IN_ROW_VALUE', ['#ELEMENTS#' => 4]),
			"5" => GetMessage('ASPRO__SELECT_PARAM__ELEMENTS_IN_ROW_VALUE', ['#ELEMENTS#' => 5]),
		],
		"DEFAULT" => "4",
		'SORT' => 999
	]);
	ExtComponentParameter::addSelectParameter('ELEMENTS_ITEMS_BORDERED', [
		'PARENT' => ExtComponentParameter::PARENT_GROUP_LIST,
		'NAME' => GetMessage('ASPRO__SELECT_PARAM__BORDERED'),
		"VALUES" => [
			"Y" => GetMessage('ASPRO__SELECT_PARAM__YES'),
			"N" => GetMessage('ASPRO__SELECT_PARAM__NO'),
		],
		"DEFAULT" => "Y",
		'SORT' => 999
	]);
	ExtComponentParameter::addSelectParameter('ELEMENTS_ITEMS_FON', [
		'PARENT' => ExtComponentParameter::PARENT_GROUP_LIST,
		'NAME' => GetMessage('ASPRO__SELECT_PARAM__FON'),
		"VALUES" => [
			"Y" => GetMessage('ASPRO__SELECT_PARAM__YES'),
			"N" => GetMessage('ASPRO__SELECT_PARAM__NO'),
		],
		"DEFAULT" => "Y",
		'SORT' => 999
	]);
}

if (strpos($arCurrentValues['SECTION_ELEMENTS_TYPE_VIEW'], 'list_elements_3') !== false) {
	// $arTemplateParametersParts[] = array(
	// 	'ELEMENTS_ITEMS_OFFSET' => array(
	// 		'PARENT' => 'LIST_SETTINGS',
	// 		'NAME' => GetMessage('SECTION-ELEMENTS_ITEMS_OFFSET'),
	// 		'TYPE' => 'CHECKBOX',
	// 		'DEFAULT' => 'Y',
	// 	),
	// 	'ELEMENTS_IMAGE_POSITION' => array(
	// 		'PARENT' => 'LIST_SETTINGS',
	// 		'NAME' => GetMessage('SECTION-ELEMENTS_IMAGE_POSITION'),
	// 		'TYPE' => 'LIST',
	// 		'VALUES' => array(
	// 			'LEFT' => GetMessage('IMAGE_POSITION_LEFT'),
	// 			'RIGHT' => GetMessage('IMAGE_POSITION_RIGHT'),
	// 		),
	// 		'DEFAULT' => 'LEFT',
	// 	),
	// );
}

ExtComponentParameter::appendTo($arTemplateParameters);

$arTemplateParameters['SHOW_DETAIL_LINK'] = [
	'PARENT' => ExtComponentParameter::PARENT_GROUP_LIST,
	'NAME' => Loc::getMessage('SHOW_DETAIL_LINK'),
	'TYPE' => 'CHECKBOX',
	'DEFAULT' => 'Y',
];

$arTemplateParameters = array_merge($arTemplateParameters, array(
	'INCLUDE_SUBSECTIONS' => array(
		'PARENT' => ExtComponentParameter::PARENT_GROUP_LIST,
		'NAME' => GetMessage('T_INCLUDE_SUBSECTIONS'),
		'TYPE' => 'CHECKBOX',
		'DEFAULT' => 'Y',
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

//merge parameters to one array
foreach ($arTemplateParametersParts as $i => $part) {
	$arTemplateParameters = array_merge($arTemplateParameters, $part);
}?>
