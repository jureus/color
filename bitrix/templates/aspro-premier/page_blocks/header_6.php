<?
include_once($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
include($_SERVER['DOCUMENT_ROOT'].SITE_DIR.'include/header/settings.php');

$APPLICATION->SetPageProperty('SHOW_LAYOUT_ASIDE', 'Y');

$headerHeight = '127px';
?>

<header class="header<?=$bNarrowHeader ? ' header--narrow' : '';?> <?=TSolution::ShowPageProps('HEADER_COLOR_CLASS');?> <?=TSolution::ShowPageProps('banner_color_class');?>">
    <div class="header__inner header__inner--no-pt header__inner--bordered">
        <?/* header top part */?>
        <?include_once __DIR__ . '/partials/header_top-bar_tiny.php';?>
        <?/** */?>

        <?/* header middle part */?>
        <?if ($ajaxBlock == "HEADER_MAIN_PART" && $bAjax) $APPLICATION->restartBuffer();?>
        <div class="header__main-part part-with-search line-block line-block--gap"  data-ajax-load-block="HEADER_MAIN_PART">
            <div class="<?=htmlspecialcharsbx($headerMaxWidthClassList);?>">
                <div class="line-block line-block--gap line-block--gap-32 flex-1 part-with-search__inner <?=TSolution::ShowPageProps('banner_color_class');?>">
                    <?/* slogan */?>
                    <?
                    $blockOptions = array(
                        'PARAM_NAME' => 'HEADER_TOGGLE_SLOGAN',
                        'BLOCK_TYPE' => 'SLOGAN',
                        'IS_AJAX' => $bAjax,
                        'AJAX_BLOCK' => $ajaxBlock,
                        'VISIBLE' => $bShowSlogan,
                        'WRAPPER' => 'line-block__item no-shrinked hide-1300',
                    );
                    ?>
                    <?=TSolution\Functions::showHeaderBlock($blockOptions);?>
                    <?/** */?>

                    <?/* search */?>
                    <?
                    $blockOptions = array(
                        'PARAM_NAME' => 'HEADER_TOGGLE_SEARCH',
                        'BLOCK_TYPE' => 'SEARCH',
                        'IS_AJAX' => $bAjax,
                        'AJAX_BLOCK' => $ajaxBlock,
                        'VISIBLE' => true,
                        'WRAPPER' => 'line-block__item flex-1 header__search flex-1',
                        'TYPE' => 'LINE',
                    );
                    ?>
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
            </div>
        </div>
        <?if ($ajaxBlock == "HEADER_MAIN_PART" && $bAjax) die();?>
        <?/** */?>

        <?/* header bottom part */?>
        <?if ($bCatalogTopSections):?>
            <div class="header__bottom-part relative">
                <div class="<?=htmlspecialcharsbx($headerMaxWidthClassList);?>">
                    <div class="header__bottom-inner header__section--transparent line-block line-block--gap line-block--gap-0 rounded-x">
                        <?/* top sections */?>
                        <div class="line-block__item">
                            <div class="header__bottom-item header__top-sections flex-1">
                                <?\TSolution\Functions::showBlockHtml([
                                    'FILE' => '/menu/header_sections.php',
                                    'PARAMS' => [
                                        'SECTIONS' => ($topSectionItems = \TSolution\Menu::getTopMenuSections()),
                                    ],
                                ]);
                                if (!empty($topSectionItems)) {
                                    $headerHeight = '178px';
                                }
                                ?>
                            </div>
                        </div>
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
