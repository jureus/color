<?if ($arResult):?>
    <?
    // preview image
    $hasImage = (isset($arResult['FIELDS']['PREVIEW_PICTURE']) && $arResult['PREVIEW_PICTURE']['SRC']) || (isset($arResult['FIELDS']['DETAIL_PICTURE']) && $arResult['DETAIL_PICTURE']['SRC']);
    $imageSrc = $hasImage ? ($arResult['PREVIEW_PICTURE']['SRC'] ?:  $arResult['DETAIL_PICTURE']['SRC']) : '';

    $hasSaleNumber = strlen($arResult['DISPLAY_PROPERTIES']['SALE_NUMBER']['VALUE']);
    $isActiveDate = (
        strlen($arResult['DISPLAY_PROPERTIES']['PERIOD']['VALUE']) ||
        (
            $arResult['DISPLAY_ACTIVE_FROM'] &&
            (
                in_array('DATE_ACTIVE_FROM', $arParams['FIELD_CODE']) ||
                in_array('ACTIVE_FROM', $arParams['FIELD_CODE'])
            )
        )
    );
    $hasDiscountTimer = ($arResult['ACTIVE_TO'] && in_array('ACTIVE_TO', $arParams['FIELD_CODE']));?>
    <div class="popup-sale form popup">
        <div class="popup-sale__item">
            <div class="form-header">
                <div class="popup-sale__item-title color_222 font_24 fw-600"><?=$arResult["NAME"];?></div>
            </div>
            <div class="popup-sale__item-text form-body color_666 grid-list grid-list--items gap gap--32">
                <?$isShowTopBadges = ($hasDiscountTimer || $hasSaleNumber || $isActiveDate);?>
                <?if ($isShowTopBadges):?>
                    <div class="popup-sale__item-info sticker sticker--static font_13 flexbox--align-center">
                        <?if ($hasDiscountTimer):?>
                            <div>
                                <?TSolution\Functions::showDiscountCounter([
                                    'ICONS' => true,
                                    'ITEM' => $arResult,
                                    'SHADOWED' => true,
                                ]);?>
                                <script>typeof initCountdown === 'function' && initCountdown();</script>
                            </div>

                            <?TSolution\Template\Page::showCountdown($templateData['USE_COUNTDOWN']);?>
                        <?endif;?>

                        <?if ($hasSaleNumber):?>
                            <div class="sticker__item sticker__item--stock"><?=$arResult['DISPLAY_PROPERTIES']['SALE_NUMBER']['VALUE']?></div>
                        <?endif;?>

                        <?if ($isActiveDate):?>
                            <div class="p-inline p-inline--20"><?=$arResult['DISPLAY_PROPERTIES']['PERIOD']['VALUE'] ?? $arResult['DISPLAY_ACTIVE_FROM']?></div>
                        <?endif;?>
                    </div>
                <?endif;?>

                <? // preview or detail image?>
                <?if ($imageSrc):?>
                    <div class="popup-sale__item-image-wrapper">
                        <a class="popup-sale__item-link" href="<?=$arResult['DETAIL_PAGE_URL'];?>">
                            <span class="popup-sale__item-image image-rounded-x" style="background-image: url(<?=$imageSrc;?>);"></span>
                        </a>
                    </div>
                <?endif;?>

                <?$obParser = new CTextParser;?>
                <div class="no-margin-p"><?=$obParser->html_cut($arResult["DETAIL_TEXT"], 500);?></div>

                <div class="popup-sale__item-btn">
                    <a class="btn btn-default btn-lg btn-transparent-bg" href="<?=$arResult["DETAIL_PAGE_URL"]?>"><?=\Bitrix\Main\Localization\Loc::getMessage("MORE_TEXT_LINK")?></a>
                </div>
            </div>
            <div class="form-footer"></div>
        </div>
    </div>
<?endif;?>
