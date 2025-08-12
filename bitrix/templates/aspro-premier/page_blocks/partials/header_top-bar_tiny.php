<?
/**
 * Top header class list
 */
$topPartColor = TSolution::getFrontParametrValue('TOP_BAR_COLOR_' . $headerType) ?: 'TRANSPARENT';
$headerTopPartClassList = ['header__top-part header__section--' . strToLower($topPartColor)];
$bTopPartTransparent = $topPartColor === 'TRANSPARENT' || $topPartColor === 'TRANSPARENT_UNDERLINE';
if ($topPartColor === 'DARK') {
	$headerTopPartClassList[] = 'theme-dark';
}
if ($topPartColor === 'GRAY') {
    $headerTopPartClassList[] = 'theme-root';
}
if ($topPartColor !== 'TRANSPARENT') {
	$headerTopPartClassList[] = 'header__top-part--menu-no-gap';
}
?>

<?if ($ajaxBlock == "HEADER_TOP_PART" && $bAjax) $APPLICATION->restartBuffer();?>
<div class="<?=TSolution\Utils::implodeClasses($headerTopPartClassList);?>" data-ajax-load-block="HEADER_TOP_PART">
    <div class="<?=htmlspecialcharsbx($headerMaxWidthClassList);?>">
        <div class="line-block line-block--gap line-block--gap-16 line-block--gap line-block--justify-between <?if ($bTopPartTransparent):?><?=TSolution::ShowPageProps('banner_color_class');?><?endif;?>">
            <?/* region */?>
            <?if ($bIncludeRegionsList):?>
                <?$blockOptions = array(
                    'PARAM_NAME' => 'HEADER_TOGGLE_REGION',
                    'BLOCK_TYPE' => 'REGION',
                    'IS_AJAX' => $bAjax,
                    'AJAX_BLOCK' => $ajaxBlock,
                    'VISIBLE' => true,
                    'WRAPPER' => 'line-block__item icon-block--with_icon',
                );?>
                <?\TSolution\Functions::showHeaderBlock($blockOptions);?>
            <?endif;?>
            <?/** */?>


            <?/* menu button */?>
            <div class="line-block__item header-menu header-menu--long dotted-flex-1 hide-dotted">
                <nav class="mega-menu sliced">
                    <?$APPLICATION->IncludeComponent("bitrix:main.include", ".default",
                        array(
                            "COMPONENT_TEMPLATE" => ".default",
                            "PATH" => SITE_DIR."include/header/menu_top.php",
                            "AREA_FILE_SHOW" => "file",
                            "AREA_FILE_SUFFIX" => "",
                            "AREA_FILE_RECURSIVE" => "Y",
                            "EDIT_TEMPLATE" => "include_area.php"
                        ),
                        false, array("HIDE_ICONS" => "Y")
                    );?>
                </nav>
            </div>
            <?/** */?>

            <?/* phones */?>
            <?$blockOptions = array(
                'PARAM_NAME' => 'HEADER_TOGGLE_PHONE',
                'BLOCK_TYPE' => 'PHONE',
                'IS_AJAX' => $bAjax,
                'AJAX_BLOCK' => $ajaxBlock,
                'VISIBLE' => $bShowPhone && $bPhone,
                'WRAPPER' => 'line-block__item no-shrinked',
                'CALLBACK' => $bShowCallback && $bCallback,
                'CALLBACK_CLASS' => 'hide-1200',
                'MESSAGE' => GetMessage("S_CALLBACK"),
            );?>
            <?\TSolution\Functions::showHeaderBlock($blockOptions);?>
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
                'DROPDOWN_HALF' => true,
            );
            ?>
            <?\TSolution\Functions::showHeaderBlock($blockOptions);?>
            <?/** */?>

            <?/* color scheme selector */?>
            <?$blockOptions = array(
                'PARAM_NAME' => 'HEADER_TOGGLE_THEME_SELECTOR',
                'BLOCK_TYPE' => 'THEME_SELECTOR',
                'IS_AJAX' => $bAjax,
                'AJAX_BLOCK' => $ajaxBlock,
                'VISIBLE' => $bShowThemeSelector,
                'WRAPPER' => 'line-block__item',
            );?>
            <?\TSolution\Functions::showHeaderBlock($blockOptions);?>
            <?/** */?>
        </div>
    </div>
</div>
<?if ($ajaxBlock == "HEADER_TOP_PART" && $bAjax) die();?>
