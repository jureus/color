<?php

use Bitrix\Main\Localization\Loc;

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    exit;
}

$context = Bitrix\Main\Context::getCurrent();
$request = $context->getRequest();
$ajaxBlock = $request->getPost('BLOCK');
$bAjax = $ajaxBlock && $request->getPost('IS_AJAX') == 'Y';

// global $arTheme;

if ($bAjax) {
    CModule::includeModule(TSolution::moduleID);
    $arTheme = $APPLICATION->IncludeComponent(TSolution::partnerName.':theme.'.TSolution::solutionName, '', [], false);
    Loc::loadMessages(SITE_TEMPLATE_PATH.'/header.php');
} else {
    $logoClass = (TSolution::getFrontParametrValue('COLORED_LOGO') !== 'Y' ? '' : ' colored');
}

$arRegion = TSolution\Regionality::getCurrentRegion();
if ($arRegion) {
    $bPhone = (bool) $arRegion['PHONES'];
} else {
    $bPhone = (bool) TSolution::getFrontParametrValue('HEADER_PHONES');
}

/** header desktop */
$headerType = TSolution::getFrontParametrValue('HEADER_TYPE');

$bIncludeRegionsList = TSolution::getFrontParametrValue('USE_REGIONALITY') === 'Y' || TSolution::getFrontParametrValue('REGIONALITY_IPCITY_IN_HEADER') !== 'N';
$bCallback = TSolution::getFrontParametrValue('SHOW_CALLBACK') ? TSolution::getFrontParametrValue('SHOW_CALLBACK') === 'Y' : true;
$bOrder = TSolution::getFrontParametrValue('ORDER_VIEW') === 'Y';
$bCabinet = TSolution::getFrontParametrValue('CABINET') === 'Y';
$bCompare = TSolution::getFrontParametrValue('CATALOG_COMPARE') === 'Y';
$bFavorite = TSolution::getFrontParametrValue('SHOW_FAVORITE') === 'Y';

$bCatalogSections = TSolution::getFrontParametrValue("HEADER_CATALOG_{$headerType}") === 'CATALOG_SECTIONS';
$bCatalogCombinedMiddle = TSolution::getFrontParametrValue("HEADER_CATALOG_{$headerType}") === 'COMBINED_BTN_MIDDLE';
$bCatalogCombinedBottom = TSolution::getFrontParametrValue("HEADER_CATALOG_{$headerType}") === 'COMBINED_BTN_BOTTOM';
$bCatalogTopSections = TSolution::getFrontParametrValue("HEADER_CATALOG_TOP_SECTIONS_{$headerType}") === 'Y'
    || TSolution::getFrontParametrValue("HEADER_CATALOG_{$headerType}") === 'TOP_SECTIONS'
    || $bCatalogCombinedMiddle
    || $bCatalogCombinedBottom;
$bCatalogBtnMiddle = TSolution::getFrontParametrValue("HEADER_CATALOG_{$headerType}") === 'BTN_MIDDLE' || $bCatalogCombinedMiddle;
$bCatalogBtnBottom = $bCatalogCombinedBottom;

$bNarrowHeader = TSolution::getFrontParametrValue("HEADER_NARROW_{$headerType}") === 'Y';
$headerMaxWidthClassList = 'maxwidth-theme maxwidth-theme--no-maxwidth-to-992'.(!$bNarrowHeader ? ' maxwidth-theme--no-maxwidth' : '').' relative';

$bShowMegaMenu = TSolution::getFrontParametrValue("HEADER_TOGGLE_MEGA_MENU_{$headerType}") === 'Y';
$bRightMegaMenu = TSolution::getFrontParametrValue("HEADER_TOGGLE_MEGA_MENU_POSITION_{$headerType}") === 'Y';
$bShowSlogan = TSolution::getFrontParametrValue("HEADER_TOGGLE_SLOGAN_{$headerType}") === 'Y';
$bShowPhone = TSolution::getFrontParametrValue("HEADER_TOGGLE_PHONE_{$headerType}") === 'Y';
$bShowCallback = TSolution::getFrontParametrValue("HEADER_TOGGLE_CALLBACK_{$headerType}") === 'Y';
$bShowSearch = TSolution::getFrontParametrValue("HEADER_TOGGLE_SEARCH_{$headerType}") === 'Y';
$bShowAddress = TSolution::getFrontParametrValue("HEADER_TOGGLE_ADDRESS_{$headerType}") === 'Y';
$bShowSocial = TSolution::getFrontParametrValue("HEADER_TOGGLE_SOCIAL_{$headerType}") === 'Y';
$bShowLang = TSolution::getFrontParametrValue("HEADER_TOGGLE_LANG_{$headerType}") === 'Y';
$bShowCurrency = TSolution::getFrontParametrValue("HEADER_TOGGLE_CURRENCY{$headerType}") === 'Y';
$bShowThemeSelector = TSolution::getFrontParametrValue("HEADER_TOGGLE_THEME_SELECTOR_{$headerType}") === 'Y';
$bShowBurgerMenu = TSolution::getFrontParametrValue("HEADER_TOGGLE_BURGER_MENU_{$headerType}") === 'Y';

/** header fixed */
$headerFixedType = TSolution::getFrontParametrValue('HEADER_FIXED');

$bShowMegaMenuFixed = TSolution::getFrontParametrValue("HEADER_FIXED_TOGGLE_MEGA_MENU_{$headerFixedType}") === 'Y';
$bRightMegaMenuFixed = TSolution::getFrontParametrValue('HEADER_FIXED_TOGGLE_MEGA_MENU_POSITION') === 'Y';
$bShowSloganFixed = TSolution::getFrontParametrValue("HEADER_FIXED_TOGGLE_SLOGAN_{$headerFixedType}") === 'Y';
$bShowPhoneFixed = TSolution::getFrontParametrValue("HEADER_FIXED_TOGGLE_PHONE_{$headerFixedType}") === 'Y';
$bShowCallbackFixed = TSolution::getFrontParametrValue('HEADER_FIXED_TOGGLE_CALLBACK') === 'Y';
$bShowSearchFixed = TSolution::getFrontParametrValue("HEADER_FIXED_TOGGLE_SEARCH_{$headerFixedType}") === 'Y';
$bShowAddressFixed = TSolution::getFrontParametrValue("HEADER_FIXED_TOGGLE_ADDRESS_{$headerFixedType}") === 'Y';
$bShowSocialFixed = TSolution::getFrontParametrValue("HEADER_FIXED_TOGGLE_SOCIAL_{$headerFixedType}") === 'Y';
$bShowLangFixed = TSolution::getFrontParametrValue("HEADER_FIXED_TOGGLE_LANG_{$headerFixedType}") === 'Y';

/** header mobile */
$colorMobileHeader = 'white';
if ($bWhiteLogoMobileHeader = ($colorMobileHeader === 'colored' || $colorMobileHeader === 'dark')) {
    $APPLICATION->GetPageProperty('HEADER_MOBILE_LOGO', 'light');
}
$headerMobileType = TSolution::getFrontParametrValue('HEADER_MOBILE');

$bShowCartMobileHeader = TSolution::getFrontParametrValue('ORDER_VIEW') === 'Y';
$bShowBurgerMobileHeader = TSolution::getFrontParametrValue("HEADER_MOBILE_TOGGLE_BURGER_{$headerMobileType}") === 'Y';
$bShowPhoneMobileHeader = TSolution::getFrontParametrValue("HEADER_MOBILE_TOGGLE_PHONE_{$headerMobileType}") === 'Y';
$bShowCallbackMobileHeader = TSolution::getFrontParametrValue("HEADER_MOBILE_TOGGLE_CALLBACK_{$headerMobileType}") === 'Y';
$bShowSearchMobileHeader = TSolution::getFrontParametrValue("HEADER_MOBILE_TOGGLE_SEARCH_{$headerMobileType}") === 'Y';
$bShowCatalogSectionsMobileHeader = TSolution::getFrontParametrValue("HEADER_MOBILE_TOGGLE_TOP_SECTIONS_{$headerMobileType}") === 'Y';

$bShowCatalogSectionsMobileMenu = false && TSolution::getFrontParametrValue("HEADER_MOBILE_MENU_CATALOG_EXPANDED_{$headerMobileType}") === 'Y';

/** header mobile menu */
$headerMobileMenuType = TSolution::getFrontParametrValue('HEADER_MOBILE_MENU');

$bShowCartMobileMenu = $bShowCartMobileHeader;
$bShowPhoneMobileMenu = TSolution::getFrontParametrValue("MOBILE_MENU_TOGGLE_PHONE_{$headerMobileMenuType}") === 'Y';
$bShowCallbackMobileMenu = TSolution::getFrontParametrValue("MOBILE_MENU_TOGGLE_CALLBACK_{$headerMobileMenuType}") == 'Y';
$bShowEmailMobileMenu = TSolution::getFrontParametrValue("MOBILE_MENU_TOGGLE_EMAIL_{$headerMobileMenuType}") === 'Y';
$bShowAddressMobileMenu = TSolution::getFrontParametrValue("MOBILE_MENU_TOGGLE_ADDRESS_{$headerMobileMenuType}") === 'Y';
$bShowScheduleMobileMenu = TSolution::getFrontParametrValue("MOBILE_MENU_TOGGLE_SCHEDULE_{$headerMobileMenuType}") === 'Y';
$bShowSocialMobileMenu = TSolution::getFrontParametrValue("MOBILE_MENU_TOGGLE_SOCIAL_{$headerMobileMenuType}") === 'Y';
$bShowLangMobileMenu = TSolution::getFrontParametrValue("MOBILE_MENU_TOGGLE_LANG_{$headerMobileMenuType}") === 'Y';
$bShowThemeSelectorMobileMenu = TSolution::getFrontParametrValue("MOBILE_MENU_TOGGLE_THEME_SELECTOR_{$headerMobileMenuType}") === 'Y';

$whiteBreadcrumbs = TSolution::getFrontParametrValue('PAGE_TITLE') === '1' || TSolution::getFrontParametrValue('PAGE_TITLE') === '2';
$siteSelectorName = TSolution::getFrontParametrValue('SITE_SELECTOR_NAME');
