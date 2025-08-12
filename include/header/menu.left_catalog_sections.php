<?if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();?>
<?$APPLICATION->IncludeComponent(
	"bitrix:menu", 
	"left_catalog", 
	array(
		"COMPONENT_TEMPLATE" => "left_catalog",
		"MENU_CACHE_TIME" => "3600000",
		"MENU_CACHE_TYPE" => "A",
		"MENU_CACHE_USE_GROUPS" => "N",
		"MENU_CACHE_GET_VARS" => array(),
		"DELAY" => "N",
		"MAX_LEVEL" => min(TSolution::getFrontParametrValue('MAX_DEPTH_MENU'), 4),
		"ALLOW_MULTI_SELECT" => "N",
		"ROOT_MENU_TYPE" => "left_catalog",
		"CHILD_MENU_TYPE" => "left",
		"USE_EXT" => "Y",
		"CATALOG_WIDE" => "Y"
	),
	false,
	array(
		"ACTIVE_COMPONENT" => "Y"
	)
);?>