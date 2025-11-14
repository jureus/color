<?php
include_once $_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/prolog_before.php';
include $_SERVER['DOCUMENT_ROOT'].SITE_DIR.'include/header/settings.php';

use Axi\Regionality;
use Bitrix\Main\Localization\Loc;

// sites list
$arShowSites = TSolution\Functions::getShowSites();
$countSites = count($arShowSites);

$bShowLeftColumn = $APPLICATION->GetProperty('SHOW_LAYOUT_ASIDE') === 'Y';

/* mobile menu part */
if ($ajaxBlock === 'MOBILE_MENU_MAIN_PART' && $bAjax) {
    $APPLICATION->restartBuffer();
}

$obRegionality   = Regionality::getInstance();
$currentShopName = $obRegionality->getCurrentShopName();
?>
<div class="mobilemenu mobilemenu_1 relative" data-ajax-load-block="MOBILE_MENU_MAIN_PART">
    <?/* close button */?>
    <button type="button" class="mobilemenu__close btn--no-btn-appearance fill-black-parent-all flexbox" title="<?=Loc::getMessage('CLOSE_BLOCK');?>" aria-label="<?=Loc::getMessage('CLOSE_BLOCK');?>">
        <?=TSolution::showSpriteIconSvg(
            SITE_TEMPLATE_PATH.'/images/svg/header_icons.svg#close-16-16',
            'wrapper wrapper--32 wrapper--hover button-rounded-x fill-black-target fill-use-icon-on-card',
            [
                'WIDTH' => 14,
                'HEIGHT' => 14
            ]
        );?>
    </button>
    <div class="mobilemenu__inner p-inline p-inline--12 pt pt--20 pb pb--32">
        <div class="line-block line-block--column line-block--align-normal line-block--gap line-block--gap-24">
            <div class="line-block__item mobilemenu__regions-wrapper font_28">
                <?/* region */?>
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

            <div class="line-block__item">
                <div class="line-block line-block--gap line-block--gap-20 line-block--column line-block--align-normal">
                    <?/* menu catalog */?>
                    <div class="mobilemenu__item<?=$bShowLeftColumn ? ' visible-991' : '';?>">
                        <?if ($bShowCatalogSectionsMobileMenu):?>
                            <?/* catalog sections */?>
                            <?$APPLICATION->IncludeComponent(
                                'bitrix:main.include',
                                '.default',
                                [
                                    'COMPONENT_TEMPLATE' => '.default',
                                    'PATH' => SITE_DIR.'include/header/menu_mobile_catalog_sections.php',
                                    'AREA_FILE_SHOW' => 'file',
                                    'AREA_FILE_SUFFIX' => '',
                                    'AREA_FILE_RECURSIVE' => 'Y',
                                    'EDIT_TEMPLATE' => 'include_area.php',
                                ],
                                false,
                                ['HIDE_ICONS' => 'Y']
                            );?>
                        <?else:?>
                            <?/* catalog button */?>
                            <?if (TSolution::nlo('menu-mobile', 'class="loadings" style="height:38px;"')):?>
                                <!-- noindex -->
                                <?$APPLICATION->IncludeComponent(
                                    'bitrix:main.include',
                                    '.default',
                                    [
                                        'COMPONENT_TEMPLATE' => '.default',
                                        'PATH' => SITE_DIR.'include/header/menu_mobile_catalog.php',
                                        'AREA_FILE_SHOW' => 'file',
                                        'AREA_FILE_SUFFIX' => '',
                                        'AREA_FILE_RECURSIVE' => 'Y',
                                        'EDIT_TEMPLATE' => 'include_area.php',
                                    ],
                                    false,
                                    ['HIDE_ICONS' => 'Y']
                                );?>
                                <!-- /noindex -->
                            <?endif;?>
                            <?TSolution::nlo('menu-mobile');?>
                        <?endif;?>
                    </div>

                    <?/* cabinet|compare|favorite|basket */?>
                    <?if ($bCabinet || $bCompare || $bShowCartMobileMenu || $bFavorite):?>
                        <div class="mobilemenu__item">
                            <?/* cabinet */?>
                            <?TSolution\Functions::showMobileMenuBlock([
                                'PARAM_NAME' => 'MOBILE_MENU_TOGGLE_PERSONAL',
                                'BLOCK_TYPE' => 'CABINET',
                                'IS_AJAX' => $bAjax,
                                'AJAX_BLOCK' => $ajaxBlock,
                                'VISIBLE' => $bCabinet,
                                'WRAPPER' => '',
                            ]);?>

                            <?/* compare */?>
                            <?TSolution\Functions::showMobileMenuBlock([
                                'PARAM_NAME' => 'MOBILE_MENU_TOGGLE_COMPARE',
                                'BLOCK_TYPE' => 'COMPARE',
                                'IS_AJAX' => $bAjax,
                                'AJAX_BLOCK' => $ajaxBlock,
                                'VISIBLE' => $bCompare,
                                'WRAPPER' => '',
                                'WITH_ICON' => true,
                            ]);?>

                            <?/* favorite */?>
                            <?TSolution\Functions::showMobileMenuBlock([
                                'PARAM_NAME' => 'MOBILE_MENU_TOGGLE_FAVORITE',
                                'BLOCK_TYPE' => 'FAVORITE',
                                'IS_AJAX' => $bAjax,
                                'AJAX_BLOCK' => $ajaxBlock,
                                'VISIBLE' => $bFavorite,
                                'WRAPPER' => '',
                                'WITH_ICON' => true,
                            ]);?>

                            <?/* basket */?>
                            <?TSolution\Functions::showMobileMenuBlock([
                                'PARAM_NAME' => 'MOBILE_MENU_TOGGLE_CART',
                                'BLOCK_TYPE' => 'BASKET',
                                'IS_AJAX' => $bAjax,
                                'AJAX_BLOCK' => $ajaxBlock,
                                'VISIBLE' => $bShowCartMobileMenu && !TSolution::IsBasketPage() && !TSolution::IsOrderPage(),
                                'WRAPPER' => '',
                                'WITH_ICON' => true,
                            ]);?>
                        </div>

                        <div class="mobilemenu__separator"></div>
                    <?endif;?>

                    <?/* menu */?>
                    <div class="mobilemenu__item">
                        <!-- noindex -->
                        <?$APPLICATION->IncludeComponent(
                            'bitrix:main.include',
                            '.default',
                            [
                                'COMPONENT_TEMPLATE' => '.default',
                                'PATH' => SITE_DIR.'include/header/menu_mobile.php',
                                'AREA_FILE_SHOW' => 'file',
                                'AREA_FILE_SUFFIX' => '',
                                'AREA_FILE_RECURSIVE' => 'Y',
                                'EDIT_TEMPLATE' => 'include_area.php',
                            ],
                            false,
                            [
                                'HIDE_ICONS' => 'Y',
                            ]
                        );?>
                        <!-- /noindex -->
                    </div>

                    <?/* phone|address|email|schedule|social */?>
                    <?if(
                        $bShowPhoneMobileMenu
                        || $bShowAddressMobileMenu
                        || $bShowEmailMobileMenu
                        || $bShowScheduleMobileMenu
                        || $bShowSocialMobileMenu
                    ):?>
                        <div class="mobilemenu__separator"></div>

                        <div class="mobilemenu__item mobilemenu__footer">
                            <div class="line-block line-block--column line-block--align-normal line-block--gap line-block--gap-32">
                                <?/* phone|address|email|schedule */?>
                                <?if (
                                    $bShowPhoneMobileMenu
                                    || $bShowAddressMobileMenu
                                    || $bShowEmailMobileMenu
                                    || $bShowScheduleMobileMenu
                                ):?>
                                    <div class="line-block__item line-block line-block--column line-block--align-normal line-block--gap line-block--gap-12">
                                        <?/* contacts */?>
                                        <?TSolution\Functions::showMobileMenuBlock([
                                            'PARAM_NAME' => 'MOBILE_MENU_TOGGLE_PHONE',
                                            'BLOCK_TYPE' => 'PHONE',
                                            'IS_AJAX' => $bAjax,
                                            'AJAX_BLOCK' => $ajaxBlock,
                                            'VISIBLE' => $bShowPhoneMobileMenu,
                                            'PHONES' => $bShowPhoneMobileMenu,
                                            'CALLBACK' => $bShowCallbackMobileMenu,
                                        ]);?>

                                        <?/* address|email|schedule */?>
                                        <?TSolution\Functions::showMobileMenuBlock([
                                            'PARAM_NAME' => 'MOBILE_MENU_TOGGLE_CONTACTS',
                                            'BLOCK_TYPE' => 'CONTACTS',
                                            'IS_AJAX' => $bAjax,
                                            'AJAX_BLOCK' => $ajaxBlock,
                                            'VISIBLE' => $bShowAddressMobileMenu || $bShowEmailMobileMenu || $bShowScheduleMobileMenu,
                                            'CALLBACK' => $bShowCallbackMobileMenu,
                                            'ADDRESS' => $bShowAddressMobileMenu,
                                            'EMAIL' => $bShowEmailMobileMenu,
                                            'SCHEDULE' => $bShowScheduleMobileMenu,
                                            'WRAPPER' => '',
                                        ]);?>
                                    </div>
                                <?endif;?>

                                <?/* social */?>
                                <?TSolution\Functions::showMobileMenuBlock([
                                    'PARAM_NAME' => 'MOBILE_MENU_TOGGLE_SOCIAL',
                                    'BLOCK_TYPE' => 'SOCIAL',
                                    'IS_AJAX' => $bAjax,
                                    'AJAX_BLOCK' => $ajaxBlock,
                                    'VISIBLE' => $bShowSocialMobileMenu,
                                    'HIDE_MORE' => false,
                                    'WRAPPER' => 'line-block__item',
                                ]);?>
                            </div>
                        </div>

                        <div class="mobilemenu__separator"></div>
                    <?endif;?>

                    <?/* site selector|color theme selector */?>
                    <?if (
                        $bShowThemeSelectorMobileMenu
                        || ($bShowLangMobileMenu && $countSites > 1)
                    ):?>
                        <div class="mobilemenu__item">
                            <?/* site selector */?>
                            <?TSolution\Functions::showMobileMenuBlock([
                                'PARAM_NAME' => 'MOBILE_MENU_TOGGLE_LANG',
                                'BLOCK_TYPE' => 'LANG',
                                'IS_AJAX' => $bAjax,
                                'AJAX_BLOCK' => $ajaxBlock,
                                'VISIBLE' => $bShowLangMobileMenu && $countSites > 1,
                                'TEMPLATE' => 'mobile',
                                'SITE_LIST' => $arShowSites,
                                'SITE_SELECTOR_NAME' => $siteSelectorName,
                                'ICON_SIZE' => 'md',
                            ]);?>

                            <?/* color scheme selector */?>
                            <?TSolution\Functions::showMobileMenuBlock([
                                'PARAM_NAME' => 'MOBILE_MENU_TOGGLE_THEME_SELECTOR',
                                'BLOCK_TYPE' => 'THEME_SELECTOR',
                                'IS_AJAX' => $bAjax,
                                'AJAX_BLOCK' => $ajaxBlock,
                                'VISIBLE' => $bShowThemeSelectorMobileMenu,
                                'PARAMS' => [
                                    'ICON_SIZE' => 'md',
                                    'USE_TEXT' => 'Y',
                                ],
                            ]);?>
                        </div>
                    <?endif;?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
if ($ajaxBlock === 'MOBILE_MENU_MAIN_PART' && $bAjax) {
    exit;
}
