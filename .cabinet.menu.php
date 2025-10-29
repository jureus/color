<?
$aMenuLinks = Array(
	Array(
		"Мой кабинет", 
		"//personal/index.php", 
		Array(), 
		Array(), 
		"TSolution::isPersonalSectionAvailable()" 
	),
	Array(
		"Личные данные", 
		"//personal/private/", 
		Array(), 
		Array(), 
		"TSolution::isPersonalSectionAvailable()" 
	),
	Array(
		"Заказы", 
		"//personal/orders/", 
		Array(), 
		Array(), 
		"TSolution::isPersonalSaleSectionAvailable()" 
	),
	Array(
		"Избранные товары", 
		"//personal/favorite/", 
		Array(), 
		Array(), 
		"" 
	),
	Array(
		"Документы", 
		"//personal/documents/", 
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