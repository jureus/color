<?
include_once($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
include($_SERVER['DOCUMENT_ROOT'].SITE_DIR.'include/header/settings.php');

$headerHeight = '127px';

/**
 * Bottom menu class list
 */
$bShowBottomMenu = $bCatalogTopSections || $bCatalogBtnBottom || $bCatalogSections;
$bottomMenuColor = TSolution::getFrontParametrValue('BOTTOM_MENU_COLOR_' . $headerType);
$bottomMenuClassList = ' header__section--' . strToLower($bottomMenuColor);
$bBottomMenuTransparent = $bottomMenuColor === 'TRANSPARENT';
if ($bBottomMenuTransparent) {
    $bottomMenuClassList .= ' line-block--justify-center';
} else {
    $bottomMenuClassList .= ' theme-dark';
}
if ($bottomMenuColor === 'THEME') {
    $bottomMenuClassList .= ' link-button-color-parent-all fill-button-color-parent-all';
}
if ($bCatalogBtnBottom && $bBottomMenuTransparent) {
    $bottomMenuClassList .= ' line-block--gap-24';
} else {
    $bottomMenuClassList .= ' line-block--gap-0';
}

$headerInnerClassList = '';
if (!$bShowBottomMenu || $bBottomMenuTransparent) {
    $headerInnerClassList .= ' header__inner--bordered';
    if ($bShowBottomMenu) {
        $bottomMenuClassList .= ' header__section--offset';
    }
}
?>

<header class="header<?=$bNarrowHeader ? ' header--narrow' : '';?> <?=TSolution::ShowPageProps('HEADER_COLOR_CLASS');?> <?=TSolution::ShowPageProps('banner_color_class');?>">
    <div class="header__inner header__inner--no-pt<?=$headerInnerClassList;?>">
        <?/* header top part */?>
        <?include_once __DIR__ . '/partials/header_top-bar_tiny.php';?>
        <?/** */?>

        <?/* header middle part */?>
        <?if ($ajaxBlock == "HEADER_MAIN_PART" && $bAjax) $APPLICATION->restartBuffer();?>
        <div class="header__main-part part-with-search line-block line-block--gap"  data-ajax-load-block="HEADER_MAIN_PART">
            <div class="<?=htmlspecialcharsbx($headerMaxWidthClassList);?>">
                <div class="line-block line-block--justify-between line-block--gap line-block--gap-32 part-with-search__inner <?=TSolution::ShowPageProps('banner_color_class');?>">
                    <?/* catalog button + search */?>
                    <div class="line-block__item flex-33 flex-33--from-991 header__search">
                        <div class="line-block line-block--gap line-block--gap-16 part-with-search__inner">
                            <?/* catalog button middle */?>
                            <?if ($bCatalogBtnMiddle):?>
                                <div class="line-block__item header__burger menu-dropdown-offset">
                                    <nav class="mega-menu">
                                        <?$APPLICATION->IncludeComponent("bitrix:main.include", ".default",
                                            array(
                                                "COMPONENT_TEMPLATE" => ".default",
                                                "PATH" => SITE_DIR."include/header/menu.only_catalog.php",
                                                "AREA_FILE_SHOW" => "file",
                                                "AREA_FILE_SUFFIX" => "",
                                                "AREA_FILE_RECURSIVE" => "Y",
                                                "EDIT_TEMPLATE" => "include_area.php",
                                                "LARGE_CATALOG_BUTTON" => "Y",
                                                "NLO_MENU_CODE" => "menu-header",
                                                "USE_NLO_MENU" => TSolution::getFrontParametrValue('NLO_MENU'),
                                                "MAXWIDTH_THEME" => $bNarrowHeader,
                                                "SHOW_BUTTON_TEXT" => "N",
                                            ),
                                            false, array("HIDE_ICONS" => "Y")
                                        );?>
                                    </nav>
                                </div>
                            <?endif;?>
                            <?/** */?>

                            <?/* search */?>
                            <?
                            $blockOptions = array(
                                'PARAM_NAME' => 'HEADER_TOGGLE_SEARCH',
                                'BLOCK_TYPE' => 'SEARCH',
                                'IS_AJAX' => $bAjax,
                                'AJAX_BLOCK' => $ajaxBlock,
                                'VISIBLE' => true,
                                'WRAPPER' => 'line-block__item header__search header__search--compact flex-1',
                                'TYPE' => 'LINE',
                            );
                            ?>
                            <?\TSolution\Functions::showHeaderBlock($blockOptions);?>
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
                    <div class="line-block__item flex-33 line-block line-block--gap line-block--gap-32 line-block--justify-end">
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
                                'CLASS_LINK' => 'fill-dark-light-block banner-light-icon-fill banner-light-text flexbox flexbox--direction-column flexbox--align-center',
                            ),
                        );?>
                        <?\TSolution\Functions::showHeaderBlock($blockOptions);?>
                        <?/** */?>

                        <?/* compare */?>
                        <?$blockOptions = array(
                            'PARAM_NAME' => 'HEADER_TOGGLE_COMPARE',
                            'BLOCK_TYPE' => 'COMPARE',
                            'IS_AJAX' => $bAjax,
                            'AJAX_BLOCK' => $ajaxBlock,
                            'VISIBLE' => $bCompare,
                            'WRAPPER' => 'line-block__item',
                            'MESSAGE' => GetMessage("S_COMPARE"),
                            'CLASS_LINK' => 'light-opacity-hover fill-dark-light-block banner-light-icon-fill flexbox flexbox--direction-column flexbox--align-center',
                            'CLASS_ICON' => 'menu-light-icon-fill fill-use-888',
                        );?>
                        <?\TSolution\Functions::showHeaderBlock($blockOptions);?>
                        <?/** */?>

                        <?/* favorite */?>
                        <?$blockOptions = array(
                            'PARAM_NAME' => 'HEADER_TOGGLE_FAVORITE',
                            'BLOCK_TYPE' => 'FAVORITE',
                            'IS_AJAX' => $bAjax,
                            'AJAX_BLOCK' => $ajaxBlock,
                            'VISIBLE' => $bFavorite,
                            'WRAPPER' => 'line-block__item',
                            'MESSAGE' => GetMessage("S_FAVORITE"),
                            'CLASS_LINK' => 'light-opacity-hover fill-dark-light-block banner-light-icon-fill banner-light-text flexbox flexbox--direction-column flexbox--align-center no-shrinked',
                            'CLASS_ICON' => 'menu-light-icon-fill ',
                        );?>
                        <?\TSolution\Functions::showHeaderBlock($blockOptions);?>
                        <?/** */?>

                        <?/* basket */?>
                        <?$blockOptions = array(
                            'PARAM_NAME' => 'HEADER_TOGGLE_BASKET',
                            'BLOCK_TYPE' => 'BASKET',
                            'IS_AJAX' => $bAjax,
                            'AJAX_BLOCK' => $ajaxBlock,
                            'VISIBLE' => $bOrder && !TSolution::IsBasketPage() && !TSolution::IsOrderPage(),
                            'WRAPPER' => 'line-block__item',
                            'MESSAGE' => GetMessage("BASKET"),
                            'CLASS_LINK' => 'flexbox flexbox--direction-column flexbox--align-center fill-dark-light-block no-shrinked'
                        );?>
                        <?\TSolution\Functions::showHeaderBlock($blockOptions);?>
                        <?/** */?>
                    </div>
                    <?/** */?>
                </div>
            </div>
        </div>
        <?if ($ajaxBlock == "HEADER_MAIN_PART" && $bAjax) die();?>
        <?/** */?>

        <?/* header bottom part */?>
        <?if ($bShowBottomMenu):?>
            <div class="header__bottom-part flexbox relative">
                <div class="<?=htmlspecialcharsbx($headerMaxWidthClassList);?> flex-1 flexbox">
                    <div class="header__bottom-inner line-block line-block--gap line-block--align-flex-start flex-1 rounded-x<?=$bottomMenuClassList;?> <?if ($bBottomMenuTransparent):?><?=TSolution::ShowPageProps('banner_color_class');?><?endif;?>">
                        <?/* catalog button bottom */?>
                        <?if ($bCatalogBtnBottom):?>
                            <div class="line-block__item header__burger menu-dropdown-offset">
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
                                            "TRANSPARENT_CATALOG_BUTTON" => $bBottomMenuTransparent,
                                            "USE_NLO_MENU" => TSolution::getFrontParametrValue('NLO_MENU'),
                                            "MAXWIDTH_THEME" => $bNarrowHeader,
                                            "MAXWIDTH_OFFSET" => true,
                                        ),
                                        false, array("HIDE_ICONS" => "Y")
                                    );?>
                                </nav>
                            </div>
                            <?$headerHeight = '178px';?>
                        <?endif;?>
                        <?/** */?>

                        <?/* top sections */?>
                        <?if ($bCatalogTopSections):?>
                            <div class="line-block__item">
                                <div class="header__bottom-item header__top-sections">
                                    <?\TSolution\Functions::showBlockHtml(array(
                                        'FILE' => '/menu/header_sections.php',
                                        'PARAMS' => array(
                                            'SECTIONS' => ($topSectionItems = \TSolution\Menu::getTopMenuSections()),
                                        ),
                                    ));
                                    if (!empty($topSectionItems)) {
                                        $headerHeight = '178px';
                                    }
                                    ?>
                                </div>
                            </div>
                        <?endif;?>
                        <?/** */?>

                        <?/* catalog sections */?>
                        <?if ($bCatalogSections):?>
                            <div class="header__bottom-item hide-dotted check-menu-dotted header__bottom-menu">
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
                                    );
                                    $headerHeight = '178px';
                                    ?>
                                </nav>
                            </div>
                        <?endif?>
                        <?/** */?>
                    </div>
                </div>
            </div>
        <?endif;?>
        <?/** */?>
    </div>
</header>
<?
\TSolution::$arCssVariables['--header-height'] = $headerHeight;
?>
