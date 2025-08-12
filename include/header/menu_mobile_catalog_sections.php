<?if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();?>

<?$APPLICATION->IncludeComponent(
	"bitrix:menu",
	"mobile",
	Array(
		"COMPONENT_TEMPLATE" => "mobile",
		"MENU_CACHE_TIME" => "3600000",
		"MENU_CACHE_TYPE" => "A",
		"MENU_CACHE_USE_GROUPS" => "N",
		"MENU_CACHE_GET_VARS" => array(),
		"DELAY" => "N",
		"MAX_LEVEL" => "4",
		"ALLOW_MULTI_SELECT" => "Y",
		"ROOT_MENU_TYPE" => "mobile_catalog",
		"CHILD_MENU_TYPE" => "left",
		"USE_EXT" => "Y",
		"CATALOG_WIDE" => "Y", 
	)
);?>