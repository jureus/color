<?
$aMenuLinks = Array(
	Array(
		"Мой кабинет", 
		SITE_DIR."/personal/index.php", 
		Array(), 
		Array(), 
		"TSolution::isPersonalSectionAvailable()" 
	),
	Array(
		"Личные данные", 
		SITE_DIR."/personal/private/", 
		Array(), 
		Array(), 
		"TSolution::isPersonalSectionAvailable()" 
	),
	Array(
		"Личный счет", 
		SITE_DIR."/personal/account/", 
		Array(), 
		Array(), 
		"TSolution::isPersonalSaleSectionAvailable() && CBXFeatures::IsFeatureEnabled('SaleAccounts')" 
	),
	Array(
		"Заказы", 
		SITE_DIR."/personal/orders/", 
		Array(), 
		Array(), 
		"TSolution::isPersonalSaleSectionAvailable()" 
	),
	Array(
		"Профили заказов", 
		SITE_DIR."/personal/profiles/", 
		Array(), 
		Array(), 
		"TSolution::isPersonalSaleSectionAvailable()" 
	),
	Array(
		"Подписки", 
		SITE_DIR."/personal/subscribe/", 
		Array(), 
		Array(), 
		"Bitrix\\Main\\Loader::includeModule('subscribe') || Bitrix\\Main\\Loader::includeModule('catalog')" 
	),
	Array(
		"Избранные товары", 
		SITE_DIR."/personal/favorite/", 
		Array(), 
		Array(), 
		"" 
	),
	Array(
		"Помощь", 
		SITE_DIR."/help/faq/", 
		Array(), 
		Array(), 
		"" 
	),
	Array(
		"Документы",
		SITE_DIR."/personal/documents/",
		Array(),
		Array(),
		"TSolution::isPersonalSectionAvailable()"
	),
	Array(
		"Выйти", 
		"?logout=yes&login=yes", 
		Array(), 
		Array("class"=>"exit", "SVG_ICON"=>"header_icons.svg#logout-11-9"), 
		"\$GLOBALS['USER']->IsAuthorized()" 
	)
);
?>