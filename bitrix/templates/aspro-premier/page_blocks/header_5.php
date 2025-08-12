<?
include_once($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
include($_SERVER['DOCUMENT_ROOT'].SITE_DIR.'include/header/settings.php');

$headerHeight = '88px';
$GLOBALS['USE_FIXED_SEARCH'] = true;
?>
<header class="header<?=$bNarrowHeader ? ' header--narrow' : '';?> <?TSolution::ShowPageProps('HEADER_COLOR_CLASS');?> <?=TSolution::ShowPageProps('banner_color_class');?>">
    <div class="header__inner header__inner--no-pt header__inner--bordered">
        <?/* header middle part */?>
        <?if ($ajaxBlock == "HEADER_MAIN_PART" && $bAjax) $APPLICATION->restartBuffer();?>
        <div class="header__main-part line-block line-block--gap relative"  data-ajax-load-block="HEADER_MAIN_PART">
            <div class="<?=htmlspecialcharsbx($headerMaxWidthClassList);?>">
                <div class="line-block line-block--justify-between line-block--gap line-block--gap-32 <?=TSolution::ShowPageProps('banner_color_class');?>">
                    <?/* burger menu */?>
                    <?$blockOptions = array(
                        'PARAM_NAME' => 'HEADER_TOGGLE_BURGER_MENU',
                        'BLOCK_TYPE' => 'BURGER_MENU',
                        'IS_AJAX' => $bAjax,
                        'AJAX_BLOCK' => $ajaxBlock,
                        'VISIBLE' => $bShowBurgerMenu,
                        'WRAPPER' => 'line-block__item',
                    );?>
                    <?\TSolution\Functions::showHeaderBlock($blockOptions);?>
                    <?/** */?>

                    <?/* logo */?>
                    <div class="line-block__item line-block line-block--column line-block--gap">
                        <div class="logo <?=htmlspecialcharsbx($logoClass);?> line-block__item no-shrinked">
                            <?TSolution::ShowBufferedLogo();?>
                        </div>
                    </div>
                    <?/** */?>

                    <?/* catalog button */?>
                    <?if ($bCatalogBtnMiddle):?>
                        <div class="line-block__item no-shrinked header__burger menu-dropdown-offset">
                            <nav class="mega-menu">
                                <?$APPLICATION->IncludeComponent("bitrix:main.include", ".default",
                                    array(
                                        "COMPONENT_TEMPLATE" => ".default",
                                        "PATH" => SITE_DIR."include/header/menu.only_catalog.php",
                                        "AREA_FILE_SHOW" => "file",
                                        "AREA_FILE_SUFFIX" => "",
                                        "AREA_FILE_RECURSIVE" => "Y",
                                        "EDIT_TEMPLATE" => "include_area.php",
                                        "NLO_MENU_CODE" => "menu-header",
                                        "USE_NLO_MENU" => TSolution::getFrontParametrValue('NLO_MENU'),
                                        "MAXWIDTH_THEME" => $bNarrowHeader,
                                        "MAXWIDTH_OFFSET" => true,
                                    ),
                                    false, array("HIDE_ICONS" => "Y")
                                );?>
                            </nav>
                        </div>
                    <?endif;?>
                    <?/** */?>

                    <?/* top sections */?>
                    <?if ($bCatalogTopSections):?>
                        <div class="line-block__item">
                            <div class="header__bottom-item header__top-sections flex-1">
                                <?TSolution\Functions::showBlockHtml([
                                    'FILE' => '/menu/header_sections.php',
                                    'PARAMS' => [
                                        'SECTIONS' => ($topSectionItems = TSolution\Menu::getTopMenuSections()),
                                    ],
                                ]);?>
                            </div>
                        </div>
                    <?endif;?>
                    <?/** */?>

                    <?/* catalog sections */?>
                    <?if ($bCatalogSections):?>
                        <div class="header__bottom-item flex-1 hide-dotted check-menu-dotted header__bottom-menu menu-dots-visible--centered">
                            <nav class="mega-menu sliced">
                                <?$APPLICATION->IncludeComponent("bitrix:main.include", ".default",
                                    array(
                                        "COMPONENT_TEMPLATE" => ".default",
                                        "PATH" => SITE_DIR."include/header/menu.top_catalog_wide.php",
                                        "AREA_FILE_SHOW" => "file",
                                        "AREA_FILE_SUFFIX" => "",
                                        "AREA_FILE_RECURSIVE" => "Y",
                                        "EDIT_TEMPLATE" => "include_area.php",
                                        "MAXWIDTH_THEME" => $bNarrowHeader,
                                        "MAXWIDTH_OFFSET" => true,
                                    ),
                                    false, array("HIDE_ICONS" => "Y")
                                );?>
                            </nav>
                        </div>
                    <?endif?>
                    <?/** */?>

                    <?/* search */?>
                    <?$blockOptions = array(
                        'PARAM_NAME' => 'HEADER_TOGGLE_SEARCH',
                        'BLOCK_TYPE' => 'SEARCH',
                        'IS_AJAX' => $bAjax,
                        'AJAX_BLOCK' => $ajaxBlock,
                        'VISIBLE' => true,
                        'WRAPPER' => 'line-block__item',
                        'TEMPLATE' => 'fixed',
                    );?>
                    <?TSolution\Functions::showHeaderBlock($blockOptions);?>
                    <?/** */?>

                    <?/* color scheme selector */?>
                    <?$blockOptions = array(
                        'PARAM_NAME' => 'HEADER_TOGGLE_THEME_SELECTOR',
                        'BLOCK_TYPE' => 'THEME_SELECTOR',
                        'IS_AJAX' => $bAjax,
                        'AJAX_BLOCK' => $ajaxBlock,
                        'VISIBLE' => $bShowThemeSelector,
                        'WRAPPER' => 'line-block__item',
                        'PARAMS' => [
                            'ICON_SIZE' => 'md',
                        ],
                    );?>
                    <?\TSolution\Functions::showHeaderBlock($blockOptions);?>
                    <?/** */?>

                    <?/* region */?>
                    <?if ($bIncludeRegionsList):?>
                        <?$blockOptions = array(
                            'PARAM_NAME' => 'HEADER_TOGGLE_REGION',
                            'BLOCK_TYPE' => 'REGION',
                            'IS_AJAX' => $bAjax,
                            'AJAX_BLOCK' => $ajaxBlock,
                            'VISIBLE' => true,
                            'WRAPPER' => 'line-block__item icon-block--with_icon',
                            'PARAMS' => [
                                'ONLY_ICON' => 'Y',
                                'ICON_SIZE' => 'md'
                            ],
                        );?>
                        <?\TSolution\Functions::showHeaderBlock($blockOptions);?>
                    <?endif;?>
                    <?/** */?>

                    <?/* site selector */?>
                    <?
                    $arShowSites = TSolution\Functions::getShowSites();
                    $countSites = count($arShowSites);
                    $blockOptions = array(
                        'PARAM_NAME' => 'HEADER_TOGGLE_LANG',
                        'BLOCK_TYPE' => 'LANG',
                        'IS_AJAX' => $bAjax,
                        'AJAX_BLOCK' => $ajaxBlock,
                        'VISIBLE' => $bShowLang && $countSites > 1,
                        'WRAPPER' => 'line-block__item',
                        'TEMPLATE' => 'main',
                        'SITE_LIST' => $arShowSites,
                        'SITE_SELECTOR_NAME' => $siteSelectorName,
                        'ONLY_ICON' => true,
                        'ICON_SIZE' => 'md',
                    );?>
                    <?\TSolution\Functions::showHeaderBlock($blockOptions);?>
                    <?/** */?>

                    <?/* cabinet */?>
                    <?$blockOptions = array(
                        'PARAM_NAME' => 'HEADER_TOGGLE_CABINET',
                        'BLOCK_TYPE' => 'CABINET',
                        'IS_AJAX' => $bAjax,
                        'AJAX_BLOCK' => $ajaxBlock,
                        'VISIBLE' => $bCabinet,
                        'WRAPPER' => 'line-block__item',
                        'CABINET_PARAMS' => array(
                            'TEXT_LOGIN' => 'login',
                            'TEXT_NO_LOGIN' => GetMessage("LOGIN"),
                            'SHOW_ICON_NAME' => false,
                            'CLASS_LINK' => 'fill-dark-light-block color-theme-hover banner-light-icon-fill banner-light-text flexbox flexbox--direction-column flexbox--align-center',
                        ),
                    );?>
                    <?TSolution\Functions::showHeaderBlock($blockOptions);?>
                    <?/** */?>

                    <?/* compare */?>
                    <?$blockOptions = array(
                        'PARAM_NAME' => 'HEADER_TOGGLE_COMPARE',
                        'BLOCK_TYPE' => 'COMPARE',
                        'IS_AJAX' => $bAjax,
                        'AJAX_BLOCK' => $ajaxBlock,
                        'VISIBLE' => $bCompare,
                        'WRAPPER' => 'line-block__item',
                        'CLASS_LINK' => 'light-opacity-hover fill-dark-light-block banner-light-icon-fill flexbox flexbox--direction-column flexbox--align-center',
                        'CLASS_ICON' => 'menu-light-icon-fill fill-use-888',
                    );?>
                    <?TSolution\Functions::showHeaderBlock($blockOptions);?>
                    <?/** */?>

                    <?/* favorite */?>
                    <?$blockOptions = array(
                        'PARAM_NAME' => 'HEADER_TOGGLE_FAVORITE',
                        'BLOCK_TYPE' => 'FAVORITE',
                        'IS_AJAX' => $bAjax,
                        'AJAX_BLOCK' => $ajaxBlock,
                        'VISIBLE' => $bFavorite,
                        'WRAPPER' => 'line-block__item',
                        'CLASS_LINK' => 'light-opacity-hover fill-dark-light-block banner-light-icon-fill banner-light-text flexbox flexbox--direction-column flexbox--align-center no-shrinked',
                        'CLASS_ICON' => 'menu-light-icon-fill ',
                    );?>
                    <?TSolution\Functions::showHeaderBlock($blockOptions);?>
                    <?/** */?>

                    <?/* basket */?>
                    <?$blockOptions = array(
                        'PARAM_NAME' => 'HEADER_TOGGLE_BASKET',
                        'BLOCK_TYPE' => 'BASKET',
                        'IS_AJAX' => $bAjax,
                        'AJAX_BLOCK' => $ajaxBlock,
                        'VISIBLE' => $bOrder && !TSolution::IsBasketPage() && !TSolution::IsOrderPage(),
                        'WRAPPER' => 'line-block__item',
                        'CLASS_LINK' => 'flexbox flexbox--direction-column flexbox--align-center fill-dark-light-block no-shrinked'
                    );?>
                    <?TSolution\Functions::showHeaderBlock($blockOptions);?>
                    <?/** */?>
                </div>
            </div>
        </div>
        <?if ($ajaxBlock == "HEADER_MAIN_PART" && $bAjax) die();?>
        <?/** */?>
    </div>
</header>
<?
TSolution::$arCssVariables['--header-height'] = $headerHeight;
?>
