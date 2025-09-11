<?
IncludeModuleLangFile(__FILE__);

global $APPLICATION;
if ($APPLICATION->GetGroupRight("design2u.syncms") >= "W") {
	$aMenu = array(
		"parent_menu" => "global_menu_store",
		"section" => "aprixit_syncms",
		"sort" => 100,
		"text" => GetMessage("SYNC_MENU_MAIN"),
		"title" => GetMessage("SYNC_MENU_MAIN_TITLE"),
		"icon" => "sync_menu_icon",
		"page_icon" => "sync_page_icon",
		"module_id" => "design2u.syncms",
		"items_id" => "menu_sync",
		"url" => "/bitrix/admin/aprixit_main.php?lang=".LANGUAGE_ID,
		"items" => array(),
	);

	return $aMenu;
}

return [];

?>
