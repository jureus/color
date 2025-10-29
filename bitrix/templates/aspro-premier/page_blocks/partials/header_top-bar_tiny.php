<?
/**
 * Top header class list
 */

use Axi\Regionality;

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

$obRegionality   = Regionality::getInstance();
$currentShopName = $obRegionality->getCurrentShopName();
?>

<?if ($ajaxBlock == "HEADER_TOP_PART" && $bAjax) $APPLICATION->restartBuffer();?>
<div class="<?=TSolution\Utils::implodeClasses($headerTopPartClassList);?>" data-ajax-load-block="HEADER_TOP_PART">
    <div class="<?=htmlspecialcharsbx($headerMaxWidthClassList);?>">
        <div class="line-block line-block--gap line-block--gap-16 line-block--gap line-block--justify-between <?if ($bTopPartTransparent):?><?=TSolution::ShowPageProps('banner_color_class');?><?endif;?>">
	        <?php /* region */ ?>
	        <div class="site-header__city">
		        <button type="button"
		                class="js_city_change dropdown-select__title regions__chooser fill-dark-light-block btn--no-btn-appearance"
		                data-event="jqm"
		                data-name="shop_chooser"
		                data-param-form_id="shop_chooser">
			        <i class="svg inline icon-block__icon icon-block__icon--sm banner-light-icon-fill fill-dark-target inline "
			           aria-hidden="true">
				        <svg width="16" height="16">
					        <use xlink:href="/bitrix/templates/aspro-premier/images/svg/header_icons.svg?#region-custom"></use>
				        </svg>
			        </i>
			        <span class="regions__name icon-block__text font_13 color-dark-target link-opacity-color">
					        <?= $currentShopName ?>
				        </span>
			        <i class="svg inline icon-block__icon icon-block__icon--dropdown header-menu__wide-submenu-right-arrow banner-light-icon-fill fill-dark-target fill-button-color-target inline "
			           aria-hidden="true">
				        <svg width="5" height="3">
					        <use xlink:href="/bitrix/templates/aspro-premier/images/svg/arrows.svg?#down"></use>
				        </svg>
			        </i>
		        </button>
	        </div>
	        <?php /** */ ?>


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
