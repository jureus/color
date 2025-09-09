<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    exit;
}

$this->setFrameMode(true);

use Aspro\Premier\Utils;
use Bitrix\Main\Localization\Loc;

if (empty($arResult['ITEMS'])) {
    return;
}

$bMobileScrolledItems = (
    !isset($arParams['MOBILE_SCROLLED'])
    || (isset($arParams['MOBILE_SCROLLED']) && $arParams['MOBILE_SCROLLED'])
);

$bMaxWidthWrap = (
    !isset($arParams['MAXWIDTH_WRAP'])
    || (isset($arParams['MAXWIDTH_WRAP']) && $arParams['MAXWIDTH_WRAP'] !== 'N')
);

$gridClass = ['grid-list row-gap row-gap--40'];
$gridClass[] = TSolution\Functions::getGridClassByCount(['992', '1200'], $arParams['ELEMENTS_IN_ROW']);

$itemClass = ['ui-card grid-list__item ui-card--image-scale'];
$infoClass = ['ui-card__info flexbox gap gap--8 mt mt--12 '];

if ($bMobileScrolledItems) {
    $gridClass[] = 'mobile-scrolled mobile-scrolled--items-2 mobile-offset';
} else {
    $gridClass[] = 'grid-list--normal';
}

$gridClass = Utils::implodeClasses($gridClass);
$itemClass = Utils::implodeClasses($itemClass);
$infoClass = Utils::implodeClasses($infoClass);
?>
<?if (!$arParams['IS_AJAX']):?>
    <div class="sale-list <?=$templateName;?>-template">
        <?TSolution\Functions::showTitleBlock(['PATH' => 'sale-list', 'PARAMS' => $arParams]);?>

        <?if ($bMaxWidthWrap):?>
            <div class="maxwidth-theme">
        <?endif;?>
            <div class="<?=$gridClass;?> ui-cards">
<?endif;?>
        <?foreach($arResult['ITEMS'] as $i => $arItem):?>
            <?php
            // edit/add/delete buttons for edit mode
            $this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem['IBLOCK_ID'], 'ELEMENT_EDIT'));
            $this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem['IBLOCK_ID'], 'ELEMENT_DELETE'), ['CONFIRM' => Loc::getMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')]);

            // preview image
            $bImage = (isset($arItem['FIELDS']['PREVIEW_PICTURE']) && $arItem['PREVIEW_PICTURE']['SRC']);
            $nImageID = ($bImage ? (is_array($arItem['FIELDS']['PREVIEW_PICTURE']) ? $arItem['FIELDS']['PREVIEW_PICTURE']['ID'] : $arItem['FIELDS']['PREVIEW_PICTURE']) : '');
            $imageSrc = ($bImage ? CFile::getPath($nImageID) : SITE_TEMPLATE_PATH.'/images/svg/noimage_content.svg');

            // show date
            $bActiveDate = strlen($arItem['DISPLAY_PROPERTIES']['PERIOD']['VALUE']) || (
                $arItem['ACTIVE_FROM']
                && (
                    in_array('DATE_ACTIVE_FROM', $arParams['FIELD_CODE'])
                    || in_array('ACTIVE_FROM', $arParams['FIELD_CODE'])
                )
            );

            $bDiscountCounter = ($arItem['ACTIVE_TO'] && in_array('ACTIVE_TO', $arParams['FIELD_CODE']));

            $bDetailLink = $arParams['SHOW_DETAIL_LINK'] != 'N' && (!strlen($arItem['DETAIL_TEXT']) ? ($arParams['HIDE_LINK_WHEN_NO_DETAIL'] !== 'Y' && $arParams['HIDE_LINK_WHEN_NO_DETAIL'] != 1) : true);
            $bShowStickers = $arItem['DISPLAY_PROPERTIES']['SALE_NUMBER']['VALUE'] || $bDiscountCounter;
            ?>

            <div class="<?=$itemClass;?>" id="<?=$this->GetEditAreaId($arItem['ID']);?>">
                <?if ($bDetailLink):?>
                    <a href="<?=$arItem['DETAIL_PAGE_URL'];?>" class="dark_link flexbox height-100">
                <?else:?>
                    <div class="flexbox height-100">
                <?endif;?>

                    <div class="ui-card__image outer-rounded-x">
                        <img src="<?=$imageSrc;?>" class="ui-card__img img" alt="<?=$arItem['PREVIEW_PICTURE']['ALT'] ? $arItem['PREVIEW_PICTURE']['ALT'] : $arItem['NAME'];?>" title="<?=$arItem['PREVIEW_PICTURE']['TITLE'] ? $arItem['PREVIEW_PICTURE']['TITLE'] : $arItem['NAME'];?>" />
                        <?if ($bShowStickers):?>
                            <div class="sticker mi mi--20 mt mt--20">
                                <?if ($arItem['DISPLAY_PROPERTIES']['SALE_NUMBER']['VALUE']):?>
                                    <div class="sticker__item sticker__item--red font_12"><?=$arItem['DISPLAY_PROPERTIES']['SALE_NUMBER']['VALUE'];?></div>
                                <?endif;?>

                                <?if ($bDiscountCounter):?>
                                    <?$templateData['USE_COUNTDOWN'] = true;?>
                                    <?TSolution\Functions::showDiscountCounter(['ITEM' => $arItem, 'ICONS' => true]);?>
                                <?endif;?>

                                <?if ($arItem['DISPLAY_PROPERTIES']['STICKER']['VALUE']):?>
                                    <div class="sticker__item sticker__item--light-green font_12"><?=$arItem['DISPLAY_PROPERTIES']['STICKER']['VALUE'];?></div>
                                <?endif;?>
                            </div>
                        <?endif;?>
                    </div>

                    <div class="<?=$infoClass;?>">
                        <?if ($bActiveDate):?>
                            <?$displayDate = strlen($arItem['DISPLAY_PROPERTIES']['PERIOD']['VALUE']) ? $arItem['DISPLAY_PROPERTIES']['PERIOD']['VALUE'] : $arItem['DISPLAY_ACTIVE_FROM'];?>
                            <div class="ui-card__text font_13 secondary-color"><?=$displayDate;?></div>
                        <?endif;?>

                        <div class="ui-card__title font_16 fw-500 lineclamp-3"><?=$arItem['NAME'];?></div>
                    </div>

                <?if ($bDetailLink):?>
                    </a>
                <?else:?>
                    </div>
                <?endif;?>
            </div>
        <?endforeach;?>

        <script>
            if (typeof initCountdown === "function") initCountdown();
        </script>

        <?if ($bMobileScrolledItems):?>
            <?if ($arParams['IS_AJAX']):?>
                <div class="wrap_nav bottom_nav_wrapper">
            <?endif;?>

                <?$bHasNav = (strpos($arResult['NAV_STRING'], 'more_text_ajax') !== false);?>
                <div class="bottom_nav mobile_slider<?=$bHasNav ? '' : ' hidden-nav';?>" data-parent=".sale-list" data-append=".grid-list" <?=$arParams['IS_AJAX'] ? "style='display: none; '" : '';?>>
                    <?if ($bHasNav):?>
                        <?=$arResult['NAV_STRING'];?>
                    <?endif;?>
                </div>

            <?if ($arParams['IS_AJAX']):?>
                </div>
            <?endif;?>
        <?endif;?>

        <?TSolution\Template\Page::showCountdown($templateData['USE_COUNTDOWN']);?>

<?if (!$arParams['IS_AJAX']):?>
            </div>
<?endif;?>

    <?// bottom pagination?>
    <?if ($arParams['IS_AJAX']):?>
        <div class="wrap_nav bottom_nav_wrapper">
    <?endif;?>

    <div class="bottom_nav_wrapper nav-compact">
        <div class="bottom_nav<?=$bMobileScrolledItems ? ' hide-600' : '';?>" <?=$arParams['IS_AJAX'] ? "style='display: none; '" : '';?> data-parent=".sale-list" data-append=".grid-list">
            <?if ($arParams['DISPLAY_BOTTOM_PAGER']):?>
                <?=$arResult['NAV_STRING'];?>
            <?endif;?>
        </div>
    </div>

    <?if ($arParams['IS_AJAX']):?>
        </div>
    <?endif;?>

<?if (!$arParams['IS_AJAX']):?>
    <?if ($bMaxWidthWrap):?>
        </div>
    <?endif;?>

    </div>
<?endif;?>
