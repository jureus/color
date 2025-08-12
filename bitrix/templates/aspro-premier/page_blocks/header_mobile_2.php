<?php
include_once $_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/prolog_before.php';
include $_SERVER['DOCUMENT_ROOT'].SITE_DIR.'include/header/settings.php';

global $arTheme, $isBasket, $isOrder, $isIndex;
$cabinetClass = $cartClass = '';

$baseColor = $arTheme['BASE_COLOR']['VALUE'];
if ($arTheme['BASE_COLOR']['VALUE'] === 'CUSTOM') {
    $baseColor = $arTheme['BASE_COLOR_CUSTOM']['VALUE'];
}

$moreColor = $arTheme['MORE_COLOR']['VALUE'];
if ($arTheme['USE_MORE_COLOR']['VALUE'] === 'N') {
    $moreColor = $baseColor;
} else if ($arTheme['MORE_COLOR']['VALUE'] === 'CUSTOM') {
    $moreColor = $arTheme['MORE_COLOR_CUSTOM']['VALUE'];
}

if (
    (
        $colorMobileHeader === 'colored'
        && $baseColor == $moreColor
    )
    || (
        $colorMobileHeader === 'dark'
        && $moreColor === '222222'
    )
) {
    $cartClass = 'header-cart--hcolor-count';
    $cabinetClass = 'header-cabinet__fill-white-link';
}

$mobileHeaderClassList = ['line-block line-block--gap border-bottom'];
if ($colorMobileHeader) {
    $mobileHeaderClassList[] = 'mobileheader--color-'.htmlspecialcharsbx($colorMobileHeader);
}

$mobileHeaderInnerPartClassList = ['line-block line-block--gap flex-1 p-block'];
if ($isIndex) {
    $mobileHeaderInnerPartClassList[] = 'p-block--18';
    $mobileHeaderInnerPartClassList[] = 'line-block--gap-32';
} else {
    $mobileHeaderInnerPartClassList[] = 'p-block--12';
    $mobileHeaderInnerPartClassList[] = 'line-block--gap-16';
}

if ($ajaxBlock === 'HEADER_MOBILE_MAIN_PART' && $bAjax) {
    $APPLICATION->restartBuffer();
}
?>
<div class="mobileheader mobileheader_2 <?=TSolution\Utils::implodeClasses($mobileHeaderClassList);?>" data-ajax-load-block="HEADER_MOBILE_MAIN_PART">
    <div class="mobileheader__inner min-width-0 flex-1 line-block line-block--column line-block--gap line-block--gap-0 height-100">
        <div class="maxwidth-theme">
            <div class="mobileheader__inner-part <?=TSolution\Utils::implodeClasses($mobileHeaderInnerPartClassList);?>">
                <?if ($isIndex):?>
                    <?/* mobile burger */?>
                    <?TSolution\Functions::showMobileHeaderBlock([
                        'PARAM_NAME' => 'HEADER_MOBILE_TOGGLE_BURGER_LEFT',
                        'BLOCK_TYPE' => 'BURGER',
                        'IS_AJAX' => $bAjax,
                        'AJAX_BLOCK' => $ajaxBlock,
                        'VISIBLE' => $bShowBurgerMobileHeader && !$bShowRightBurgerMobileHeader,
                        'WRAPPER' => 'line-block__item mobileheader__burger flex-shrink-0',
                    ]);?>

                    <?/* logo */?>
                    <div class="line-block__item logo <?=htmlspecialcharsbx($logoClass);?>">
                        <?TSolution::ShowBufferedMobileLogo();?>
                    </div>

                    <div class="flex-1"></div>

                    <?/* phones */?>
                    <?TSolution\Functions::showMobileHeaderBlock([
                        'PARAM_NAME' => 'HEADER_MOBILE_TOGGLE_PHONE',
                        'BLOCK_TYPE' => 'PHONE',
                        'IS_AJAX' => $bAjax,
                        'AJAX_BLOCK' => $ajaxBlock,
                        'VISIBLE' => $bShowPhoneMobileHeader && $bPhone,
                        'WRAPPER' => 'line-block__item flex-shrink-0',
                        'CALLBACK' => $bShowCallbackMobileHeader,
                    ]);?>

                    <?/* cabinet */?>
                    <?TSolution\Functions::showMobileHeaderBlock([
                        'PARAM_NAME' => 'HEADER_MOBILE_TOGGLE_PERSONAL',
                        'BLOCK_TYPE' => 'CABINET',
                        'IS_AJAX' => $bAjax,
                        'AJAX_BLOCK' => $ajaxBlock,
                        'VISIBLE' => $bCabinet,
                        'WRAPPER' => 'line-block__item flex-shrink-0 '.$cabinetClass,
                        'CABINET_PARAMS' => [
                            'TEXT_LOGIN' => 'login',
                            'TEXT_NO_LOGIN' => GetMessage('LOGIN'),
                            'SHOW_MENU' => false,
                            'SHOW_ICON_NAME' => false,
                        ],
                    ]);?>

                    <?/* compare */?>
                    <?TSolution\Functions::showMobileHeaderBlock([
                        'PARAM_NAME' => 'HEADER_MOBILE_TOGGLE_COMPARE',
                        'BLOCK_TYPE' => 'COMPARE',
                        'IS_AJAX' => $bAjax,
                        'AJAX_BLOCK' => $ajaxBlock,
                        'VISIBLE' => $bCompare,
                        'WRAPPER' => 'line-block__item flex-shrink-0 hide-600 '.$cartClass,
                        'MESSAGE' => '',
                        'CLASS_LINK' => 'light-opacity-hover fill-theme-hover banner-light-icon-fill relative d-block',
                        'CLASS_ICON' => 'menu-light-icon-fill fill-dark-light-block',
                    ]);?>

                    <?/* favorite */?>
                    <?TSolution\Functions::showMobileHeaderBlock([
                        'PARAM_NAME' => 'HEADER_MOBILE_TOGGLE_FAVORITE',
                        'BLOCK_TYPE' => 'FAVORITE',
                        'IS_AJAX' => $bAjax,
                        'AJAX_BLOCK' => $ajaxBlock,
                        'VISIBLE' => $bFavorite,
                        'WRAPPER' => 'line-block__item flex-shrink-0 hide-600 '.$cartClass,
                        'MESSAGE' => '',
                        'CLASS_LINK' => 'light-opacity-hover fill-theme-hover banner-light-icon-fill relative d-block',
                        'CLASS_ICON' => 'menu-light-icon-fill fill-dark-light-block',
                    ]);?>

                    <?/* cart */?>
                    <?TSolution\Functions::showMobileHeaderBlock([
                        'PARAM_NAME' => 'HEADER_MOBILE_TOGGLE_CART',
                        'BLOCK_TYPE' => 'BASKET',
                        'IS_AJAX' => $bAjax,
                        'AJAX_BLOCK' => $ajaxBlock,
                        'VISIBLE' => $bShowCartMobileHeader && !$isBasket && !$isOrder,
                        'WRAPPER' => 'line-block__item flex-shrink-0 '.$cartClass,
                        'MESSAGE' => '',
                        'CLASS_LINK' => 'fill-dark-light-block relative d-block',
                    ]);?>
                <?else:?>
                    <?TSolution\Functions::showMobileHeaderBlock([
                        'PARAM_NAME' => 'HEADER_MOBILE_TOGGLE_BURGER_LEFT',
                        'BLOCK_TYPE' => 'BURGER',
                        'IS_AJAX' => $bAjax,
                        'AJAX_BLOCK' => $ajaxBlock,
                        'VISIBLE' => $bShowBurgerMobileHeader && !$bShowRightBurgerMobileHeader,
                        'WRAPPER' => 'line-block__item mobileheader__burger flex-shrink-0',
                    ]);?>

                    <?TSolution\Functions::showHeaderBlock([
                        'BLOCK_TYPE' => 'SEARCH',
                        'PARAM_NAME' => 'HEADER_MOBILE_TOGGLE_SEARCH',
                        'SHOW_CLOSE_BUTTON' => 'N',
                        'TYPE' => 'LINE',
                        'VISIBLE' => true,
                        'WRAPPER' => 'header__search flex-1',
                        'POSTFIX_ID' => '-mobile',
                    ]);?>
                <?endif;?>
            </div>
        </div>

        <?TSolution\Functions::showHeaderBlock([
            'BLOCK_TYPE' => 'SEARCH',
            'PARAM_NAME' => 'HEADER_MOBILE_TOGGLE_SEARCH',
            'SHOW_CLOSE_BUTTON' => 'N',
            'TYPE' => 'LINE',
            'VISIBLE' => $isIndex,
            'WRAPPER' => 'header__search mb mb--16 relative width-100',
            'POSTFIX_ID' => '-mobile',
        ]);?>

        <?TSolution\Functions::showHeaderBlock([
            'BLOCK_TYPE' => 'TOP_SECTIONS',
            'PARAM_NAME' => 'HEADER_MOBILE_TOGGLE_TOP_SECTIONS',
            'SHOW_CLOSE_BUTTON' => 'N',
            'VISIBLE' => $isIndex && $bShowCatalogSectionsMobileHeader,
            'IS_MOBILE' => 'Y',
            'WRAPPER' => 'maxwidth-theme pb pb--16'
        ]);?>
    </div>
</div>
<?php
if ($ajaxBlock === 'HEADER_MOBILE_MAIN_PART' && $bAjax) {
    exit;
}
?>
