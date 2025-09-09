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

$gridClass = ['grid-list grid-list--items grid-list--items-2-from-601'];

$infoClass = ['ui-card__info ui-card__info--absolute'];
$imageClass = ['vertical-card__image image-rounded-x'];

if ($bMobileScrolledItems) {
    $gridClass[] = 'mobile-scrolled mobile-scrolled--items-2 mobile-offset';
} else {
    $gridClass[] = 'grid-list--normal';
}

    $fontClass = '';

    $gridClass = Utils::implodeClasses($gridClass);
    $infoClass = Utils::implodeClasses($infoClass);
    $imageClass = Utils::implodeClasses($imageClass);
    ?>
<?if (!$arParams['IS_AJAX']):?>
    <div class="sale-list-card <?=$templateName;?>-template">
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
            <div class="vertical-card white-bg shadow-hovered shadow-no-border-hovered outer-rounded-x color-dark-parent-all sale-list__item bordered" id="<?=$this->GetEditAreaId($arItem['ID']);?>">
                <div class="vertical-card__inner">
                    <div class="<?=$imageClass;?>">
                        <img src="<?=$imageSrc;?>" class="vertical-card__img img" alt="<?=$arItem['PREVIEW_PICTURE']['ALT'] ? $arItem['PREVIEW_PICTURE']['ALT'] : $arItem['NAME'];?>" title="<?=$arItem['PREVIEW_PICTURE']['TITLE'] ? $arItem['PREVIEW_PICTURE']['TITLE'] : $arItem['NAME'];?>" />

                        <?if ($bDetailLink):?>
                            <a href="<?=$arItem['DETAIL_PAGE_URL'];?>" class="ui-card__link"></a>
                        <?endif;?>
                    </div>

                    <div class="vertical-card__info flexbox gap gap--8">
                        <?if ($bActiveDate):?>
                            <?$displayDate = strlen($arItem['DISPLAY_PROPERTIES']['PERIOD']['VALUE']) ? $arItem['DISPLAY_PROPERTIES']['PERIOD']['VALUE'] : $arItem['DISPLAY_ACTIVE_FROM'];?>
                            <div class="secondary-color font_13"><?=$displayDate;?></div>
                        <?endif;?>

                        <?if ($bDetailLink):?>
                            <a href="<?=$arItem['DETAIL_PAGE_URL'];?>" class="font_18 dark_link switcher-title color-dark-target lineclamp-3">
                                <?=$arItem['NAME'];?>
                            </a>
                        <?else:?>
                            <div class="font_18 switcher-title color-dark-target lineclamp-3">
                                <?=$arItem['NAME'];?>
                            </div>
                        <?endif;?>

                        <?if (strlen($arItem['FIELDS']['PREVIEW_TEXT'])):?>
                            <div class="font_14 secondary-color lineclamp-4">
                                <?=$arItem['FIELDS']['PREVIEW_TEXT'];?>
                            </div>
                        <?endif;?>
                    </div>

                    <?if ($bShowStickers):?>
                        <div class="sticker sticker--static vertical-card__stickers">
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
                <div class="bottom_nav mobile_slider<?=$bHasNav ? '' : ' hidden-nav';?>" data-parent=".sale-list-card" data-append=".grid-list" <?=$arParams['IS_AJAX'] ? "style='display: none; '" : '';?>>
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
        <div class="bottom_nav<?=$bMobileScrolledItems ? ' hide-600' : '';?>" <?=$arParams['IS_AJAX'] ? "style='display: none; '" : '';?> data-parent=".sale-list-card" data-append=".grid-list">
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
