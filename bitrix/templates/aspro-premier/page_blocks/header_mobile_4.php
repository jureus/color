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

if ($ajaxBlock === 'HEADER_MOBILE_MAIN_PART' && $bAjax) {
    $APPLICATION->restartBuffer();
}
?>
<div class="mobileheader mobileheader_4 mobileheader--color-<?=htmlspecialcharsbx($colorMobileHeader);?> line-block line-block--gap border-bottom" data-ajax-load-block="HEADER_MOBILE_MAIN_PART">
    <div class="mobileheader__inner min-width-0 flex-1 line-block line-block--column line-block--gap line-block--gap-0 height-100">
        <div class="relative width-100 m-block m-block--12">
            <div class="maxwidth-theme">
                <div class="mobileheader__inner-part line-block line-block--gap line-block--gap-32 flex-1">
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
                </div>
            </div>
        </div>

        <?TSolution\Functions::showHeaderBlock([
            'BLOCK_TYPE' => 'TOP_SECTIONS',
            'PARAM_NAME' => 'HEADER_MOBILE_TOGGLE_TOP_SECTIONS',
            'SHOW_CLOSE_BUTTON' => 'N',
            'VISIBLE' => $bShowCatalogSectionsMobileHeader,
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
