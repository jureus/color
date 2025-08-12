<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

$strReturn = '';
if($arResult){
	\Bitrix\Main\Loader::includeModule("iblock");
	global $NextSectionID, $APPLICATION;
	$cnt = count($arResult);
	$lastindex = $cnt - 1;
	$visibleMobile = 0;
	if(\Bitrix\Main\Loader::includeModule(VENDOR_MODULE_ID))
	{
		global $arTheme;
        $bShowCatalogSubsections = ($arTheme["SHOW_BREADCRUMBS_CATALOG_SUBSECTIONS"]["VALUE"] == "Y");
		$bMobileBreadcrumbs = ($arTheme["MOBILE_CATALOG_BREADCRUMBS"]["VALUE"] == "Y" && $NextSectionID);
	}
	if ($bMobileBreadcrumbs) {
		$visibleMobile = $lastindex - 1;
	}
	for($index = 0; $index < $cnt; ++$index){
		$arSubSections = array();
		$bShowMobileArrow = false;
		$arItem = $arResult[$index];
		$title = htmlspecialcharsex($arItem["TITLE"]);
		$bLast = $index == $lastindex;
		if ($NextSectionID) {
			if ($bMobileBreadcrumbs && $visibleMobile == $index) {
				$bShowMobileArrow = true;
			}
            if ($bShowCatalogSubsections) {
				$arSubSections = TSolution::getChainNeighbors($NextSectionID, $arItem['LINK']);
			}
		}
		if($index){
			$strReturn .= '<span class="category-separator category-separator--no-margin-left"></span>';
		}
		if($arItem["LINK"] <> "" && $arItem['LINK'] != GetPagePath() && $arItem['LINK']."index.php" != GetPagePath() || $arSubSections){
			$strReturn .= '<div class="breadcrumbs__item category-separator-sibling category-separator-sibling--inline category-separator-sibling--padding-right font_12'.($bMobileBreadcrumbs ? ' breadcrumbs__item--mobile' : '').($bShowMobileArrow ? ' breadcrumbs__item--visible-mobile' : '').($arSubSections ? ' breadcrumbs__item--with-dropdown colored_theme_hover_bg-block dropdown-select' : '').($bLast ? ' cat_last' : '').' relative" id="bx_breadcrumb_'.$index.'" itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem">';

			$strReturn .= '<a class="breadcrumbs__link no-decoration secondary-to-title-hover fill-dark-light" href="'.$arItem["LINK"].'" title="'.$title.'" itemprop="item">';

			$strReturn .= '<span itemprop="name" class="breadcrumbs__item-name">'.$title.'</span><meta itemprop="position" content="'.($index + 1).'">';

            if ($arSubSections) {
			    $strReturn .= TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/arrows.svg#down', 'breadcrumbs__link-svg banner-light-icon-fill opacity_5 hide-600', ['WIDTH' => 5, 'HEIGHT' => 3]);
            }

			$strReturn .= '</a>';

            if ($arSubSections) {
                $strReturn .= '<div class="breadcrumbs__dropdown-wrapper dropdown-select__list dropdown-menu-wrapper dropdown-menu-wrapper--visible dropdown-menu-wrapper--woffset dropdown-menu-wrapper--top-100 pt pt--8 hide-600"><div class="breadcrumbs__dropdown dropdown-menu-inner rounded-x scrollbar">';
					foreach($arSubSections as $arSubSection){
						if ($arSubSection["LINK"] !== $arItem["LINK"]) {
							$strReturn .= '<div class="dropdown-select__list-item"><a class="breadcrumbs__dropdown-item dark_link dropdown-menu-item no-decoration font_13 button-rounded-x fill-dark-light " href="'.$arSubSection["LINK"].'">'.$arSubSection["NAME"].'</a></div>';
						}
					}
				$strReturn .= '</div></div>';
            }

			$strReturn .= '</div>';
		}
		else{
			$strReturn .= '<span class="breadcrumbs__item link-opacity-color link-opacity-color--secondary-color category-separator-sibling category-separator-sibling--inline font_12'.($bMobileBreadcrumbs ? ' breadcrumbs__item--mobile' : '').'" itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem"><link href="'.GetPagePath().'" itemprop="item" /><span><span itemprop="name" class="breadcrumbs__item-name">'.$title.'</span><meta itemprop="position" content="'.($index + 1).'"></span></span>';
		}
	}

	return '<div class="breadcrumbs swipeignore line-height-0" itemscope="" itemtype="http://schema.org/BreadcrumbList">'.$strReturn.'</div>';
}
else{
	return $strReturn;
}
?>
