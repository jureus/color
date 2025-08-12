<?
include_once($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
include($_SERVER['DOCUMENT_ROOT'].SITE_DIR.'include/header/settings.php');

$headerHeight = '127px';
$GLOBALS['USE_FIXED_SEARCH'] = true;
?>

<header class="header<?=$bNarrowHeader ? ' header--narrow' : '';?> <?=TSolution::ShowPageProps('HEADER_COLOR_CLASS');?> <?=TSolution::ShowPageProps('banner_color_class');?>">
    <div class="header__inner header__inner--no-pt header__inner--bordered">
        <?/* header top part */?>
        <?include_once __DIR__ . '/partials/header_top-bar_tiny.php';?>
        <?/** */?>

        <?/* header middle part */?>
        <?if ($ajaxBlock == "HEADER_MAIN_PART" && $bAjax) $APPLICATION->restartBuffer();?>
        <div class="header__main-part line-block line-block--gap relative"  data-ajax-load-block="HEADER_MAIN_PART">
            <div class="<?=htmlspecialcharsbx($headerMaxWidthClassList);?>">
                <div class="line-block line-block--justify-between line-block--gap line-block--gap-32 <?=TSolution::ShowPageProps('banner_color_class');?>">
                    <?/* catalog sections */?>
                    <div class="line-block__item flex-33">
                        <div class="line-block line-block--gap line-block--gap-24">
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
                                <div class="header__bottom-item flex-1 hide-dotted check-menu-dotted header__bottom-menu menu-dots-visible--start">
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
                        </div>
                    </div>
                    <?/** */?>

                    <?/* logo */?>
                    <div class="line-block__item line-block line-block--column line-block--gap">
                        <div class="logo <?=htmlspecialcharsbx($logoClass);?> line-block__item no-shrinked">
                            <?TSolution::ShowBufferedLogo();?>
                        </div>
                    </div>
                    <?/** */?>

                    <?/* search|cabinet|compare|favorite|basket */?>
                    <div class="line-block__item flex-33">
                        <div class="line-block line-block--gap line-block--gap-32 line-block--justify-end">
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
                                    'CLASS_LINK' => 'fill-dark-light-block banner-light-icon-fill banner-light-text flexbox flexbox--direction-column flexbox--align-center',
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
