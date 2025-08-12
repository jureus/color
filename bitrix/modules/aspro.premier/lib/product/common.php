<?php

namespace Aspro\Premier\Product;

use Aspro\Functions\CAsproPremier as SolutionFunctions;
use Aspro\Premier\Utils as SolutionUtils;
use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;
use CPremier as Solution;

class Common
{
    public static $catalogInclude;

    public static function checkCatalogModule()
    {
        if (null === static::$catalogInclude) {
            static::$catalogInclude = Solution::isSaleMode();
        }
    }

    public static function showStickers($arOptions = [])
    {
        global $APPLICATION;
        $arDefaultOptions = [
            'TYPE' => '',
            'WRAPPER' => '',
            'CONTENT' => '',
            'DOP_CLASS' => '',
            'ITEM' => [],
            'PARAMS' => [],
        ];
        $arConfig = array_merge($arDefaultOptions, $arOptions);

        if ($handler = SolutionFunctions::getCustomFunc(__FUNCTION__)) {
            return call_user_func_array($handler, [$arConfig]);
        }

        $arParams = $arConfig['PARAMS'];
        $arItem = $arConfig['ITEM'];
        $showStickers = 'N' !== $arParams['SHOW_STICKERS'];
        if ($arItem && $showStickers) { ?>
            <?ob_start(); ?>

            <?$prop = ($arParams['STIKERS_PROP'] ? $arParams['STIKERS_PROP'] : 'HIT'); ?>
            <?$saleSticker = ($arParams['SALE_STIKER'] ? $arParams['SALE_STIKER'] : 'SALE_TEXT'); ?>

            <?if (
                $arItem['PROPERTIES'][$prop]['VALUE_XML_ID']
                || $arItem['PROPERTIES'][$saleSticker]['VALUE']
                || trim($arConfig['CONTENT'])
            ) { ?>
                <?if ($arConfig['WRAPPER']) { ?>
                    <div class="<?= $arConfig['WRAPPER']; ?>">
                <?} ?>
                <div class="sticker <?= $arConfig['DOP_CLASS']; ?>">

                    <?if (is_array($arItem['PROPERTIES'][$prop]['VALUE_XML_ID'])) { ?>
                        <?foreach ((array) $arItem['PROPERTIES'][$prop]['VALUE_XML_ID'] as $key => $class) { ?>
                            <div class="sticker__item sticker__item--<?= strtolower($class); ?> font_12 fw-500"><?= $arItem['PROPERTIES']['HIT']['VALUE'][$key]; ?></div>
                        <?} ?>
                    <?} ?>

                    <?if ($arItem['PROPERTIES'][$saleSticker]['VALUE']) { ?>
                        <div class="sticker__item sticker__item--sale-text font_12 fw-500"><?= $arItem['PROPERTIES'][$saleSticker]['VALUE']; ?></div>
                    <?} ?>

                    <?if ($arConfig['CONTENT']) { ?>
                        <div><?= $arConfig['CONTENT']; ?></div>
                    <?} ?>
                </div>
                <?if ($arConfig['WRAPPER']) { ?>
                    </div>
                <?} ?>
            <?} ?>
            <?$html = ob_get_contents();
            ob_end_clean();

            // event for manipulation
            foreach (GetModuleEvents(Solution::moduleID, 'OnAspro'.ucfirst(__FUNCTION__), true) as $arEvent) {
                ExecuteModuleEventEx($arEvent, [$arConfig, &$html]);
            }

            echo trim($html); ?>
        <?} ?>
    <?}

    public static function showFastView($arOptions = ['ITEM' => [], 'PARAMS' => ''])
    {
        $arDefaultOptions = [
            'WRAPPER' => '',
            'BTN_CLASS' => 'btn btn-xs btn-black-opacity-blur',
            'WITH_TEXT' => 'Y',
            'WITH_ICON' => 'N',
            'ITEM' => [],
            'PARAMS' => [],
            'RETURN' => false,
            'FORM_NAME' => 'fast_view',
        ];
        $arConfig = array_merge($arDefaultOptions, $arOptions);

        $arParams = $arOptions['PARAMS'];
        $arItem = $arOptions['ITEM'];

        $arThemeOptions = Solution::GetBackParametrsValues(SITE_ID);
        ?>
        <?ob_start(); ?>
            <?if ('NO' != $arThemeOptions['USE_FAST_VIEW_PAGE_DETAIL'] && 'NO' != $arParams['USE_FAST_VIEW_PAGE_DETAIL'] && 'N' !== $arParams['SHOW_FAST_VIEW']) { ?>
                <?$sFastOrderText = $arThemeOptions['EXPRESSION_FOR_FAST_VIEW']; ?>
                <?if ($arConfig['WRAPPER']) { ?>
                    <div class="<?= $arConfig['WRAPPER']; ?>">
                <?} ?>
                <div class="btn-fast-view rounded-x hide-600">
                    <div data-event="jqm" class="<?= $arConfig['BTN_CLASS']; ?>" data-name="<?= $arConfig['FORM_NAME']; ?>" data-param-form_id="<?= $arConfig['FORM_NAME']; ?>" data-param-iblock_id="<?= $arItem['IBLOCK_ID']; ?>" data-param-id="<?= $arItem['ID']; ?>" data-param-item_href="<?= urlencode($arItem['DETAIL_PAGE_URL']); ?>">
                        <?if ('Y' === $arConfig['WITH_ICON']) { ?>
                            <?= Solution::showIconSvg('side-search', SITE_TEMPLATE_PATH.'/images/svg/catalog/Fancy_side.svg'); ?>
                        <?} ?>
                        <?if ('Y' === $arConfig['WITH_TEXT']) { ?>
                            <?= $sFastOrderText; ?>
                        <?} ?>
                    </div>
                </div>
                <?if ($arConfig['WRAPPER']) { ?>
                    </div>
                <?} ?>
            <?} ?>
        <?$html = ob_get_contents();
        ob_end_clean();

        // event for manipulation
        foreach (GetModuleEvents(Solution::moduleID, 'OnAspro'.ucfirst(__FUNCTION__), true) as $arEvent) {
            ExecuteModuleEventEx($arEvent, [$arConfig, &$html]);
        }
        if ($arConfig['RETURN']) {
            return $html;
        } else {
            echo $html;
        }?>
    <?}

    public static function getSideIcons($arOptions = [])
    {
        global $APPLICATION;
        $arDefaultOptions = [
            'SIDE_CLASSES' => '',
            'ICON_CLASSES' => 'sm',
            'ITEM' => [],
            'PARAMS' => [],
            'ORIENT' => 'vertical',
            'SHOW_FAVORITE' => 'Y',
            'SHOW_COMPARE' => 'Y',
            'JS_EVENT' => 'Y',
            'SHOW_NOTIFICATION' => 'Y',
        ];
        $arConfig = array_merge($arDefaultOptions, $arOptions);

        if ($handler = SolutionFunctions::getCustomFunc(__FUNCTION__)) {
            return call_user_func_array($handler, [$arConfig]);
        }

        $arParams = $arConfig['PARAMS'];
        $arItem = $arConfig['ITEM'];

        if ('Y' === $arConfig['SHOW_FAVORITE'] || 'Y' === $arConfig['SHOW_COMPARE']) { ?>
            <?ob_start(); ?>
            <div class="side-icons <?= $arConfig['SIDE_CLASSES']; ?>">
                <div class="side-icons__wrapper flexbox gap gap--12 js-replace-icons">
                    <?= self::getActionIcons($arConfig); ?>
                </div>
            </div>
            <?$html = ob_get_clean(); ?>

            <?return $html; ?>
        <?}

        return '';
    }

    public static function getActionIcons($arOptions = [])
    {
        global $APPLICATION;
        $arDefaultOptions = [
            'GAP_SIZE' => '16',
            'ICON_CLASSES' => 'sm',
            'ITEM' => [],
            'PARAMS' => [],
            'ORIENT' => 'horizontal',
            'SHOW_FAVORITE' => 'Y',
            'SHOW_COMPARE' => 'Y',
            'JS_EVENT' => 'Y',
            'SHOW_NOTIFICATION' => 'Y',
        ];
        $arConfig = array_merge($arDefaultOptions, $arOptions);

        if ($handler = SolutionFunctions::getCustomFunc(__FUNCTION__)) {
            return call_user_func_array($handler, [$arConfig]);
        }

        $arParams = $arConfig['PARAMS'];
        $arItem = $arConfig['ITEM']; ?>

        <?ob_start(); ?>
            <?if ('horizontal' === $arConfig['ORIENT']) { ?>
                <div class="flexbox flexbox--direction-row-reverse flex-grow-0 gap gap--<?= $arConfig['GAP_SIZE']; ?> js-replace-icons">
            <?} ?>

            <?if ('Y' === $arConfig['SHOW_FAVORITE']) { ?>
                <?= self::getActionIcon([
                    'ITEM' => $arItem,
                    'PARAMS' => $arParams,
                    'WRAPPER_ICON' => 'favorite_white',
                    'ACTIVE_ICON' => 'favorite_active',
                    'CLASS' => $arConfig['ICON_CLASSES'],
                    'ORIENT' => $arConfig['ORIENT'],
                    'JS_EVENT' => $arConfig['JS_EVENT'],
                    'SHOW_NOTIFICATION' => $arConfig['SHOW_NOTIFICATION'],
                ]); ?>
            <?} ?>
            <?if ('Y' === $arConfig['SHOW_COMPARE']) { ?>
                <?= self::getActionIcon([
                    'ITEM' => $arItem,
                    'PARAMS' => $arParams,
                    'TYPE' => 'compare',
                    'WRAPPER_ICON' => 'compare_white',
                    'ACTIVE_ICON' => 'compare_active',
                    'CLASS' => $arConfig['ICON_CLASSES'],
                    'ORIENT' => $arConfig['ORIENT'],
                    'JS_EVENT' => $arConfig['JS_EVENT'],
                    'SHOW_NOTIFICATION' => $arConfig['SHOW_NOTIFICATION'],
                ]); ?>
            <?} ?>

            <?if ('horizontal' === $arConfig['ORIENT']) { ?>
                </div>
            <?} ?>
        <?$html = ob_get_clean(); ?>

        <?return $html; ?>
    <?}

    public static function getActionIcon($arOptions = ['ITEM' => [], 'PARAMS' => ''])
    {
        $arDefaultOptions = [
            'WRAPPER' => '',
            'CLASS' => 'sm',
            'ITEM_ACTION_CLASS' => '',

            'TYPE' => 'favorite',
            'WRAPPER_ICON' => '',
            'ACTIVE_ICON' => '',

            'ORIENT' => 'horizontal', // vertical
            'ITEM' => [],
            'PARAMS' => [],
            'SVG_SIZE' => ['WIDTH' => 20, 'HEIGHT' => 20],

            'JS_EVENT' => 'Y',
            'SHOW_NOTIFICATION' => 'Y',
        ];
        $arConfig = array_merge($arDefaultOptions, $arOptions);

        $upperType = strtoupper($arConfig['TYPE']);
        $arItem = $arOptions['ITEM'];

        [
            'bSku' => $bSku,
            'id' => $id,
            'productId' => $productId,
        ] = self::getProduct($arItem);

        if (
            $bSku
            && (
                'compare' === $arConfig['TYPE']
                && !Solution::isSaleMode()
            )
        ) {
            $id = $productId;
        }

        $buttonClassList = ["btn--no-btn-appearance item-action__inner item-action__inner--{$arConfig['CLASS']} item-action__inner--sm-to-600"];
        if ('N' !== $arConfig['JS_EVENT']) {
            $buttonClassList[] = 'js-item-action';
        } else {
            $buttonClassList[] = 'js-offer-modal';
        }

        $buttonClass = SolutionUtils::implodeClasses($buttonClassList);
        ?>
        <?$html = ''; ?>
        <?ob_start(); ?>
            <?if ($arConfig['WRAPPER']) { ?>
                <div class="<?= $arConfig['WRAPPER']; ?>">
            <?} ?>
            <div class="item-action item-action--<?= $arConfig['ORIENT']; ?> item-action--<?= $arConfig['TYPE']; ?> <?= $arConfig['ITEM_ACTION_CLASS']; ?>">
                <button type="button" class="<?= $buttonClass; ?>"
                    data-action="<?= $arConfig['TYPE']; ?>"
                    data-id="<?= htmlspecialcharsbx($id); ?>"
                    title="<?= Loc::getMessage($upperType.'_ITEM'); ?>"
                    data-title="<?= Loc::getMessage($upperType.'_ITEM'); ?>"
                    data-title_added="<?= Loc::getMessage($upperType.'_ITEM_REMOVE'); ?>"
                    data-notice="<?= 'Y' === $arConfig['SHOW_NOTIFICATION']; ?>"
                >
                    <?= Solution::showIconSvg(' item-action__wrapper', SITE_TEMPLATE_PATH.'/images/svg/catalog/'.$arConfig['TYPE'].'/'.$arConfig['WRAPPER_ICON'].'.svg'); ?>
                    <?= Solution::showIconSvg(' item-action__normal', SITE_TEMPLATE_PATH.'/images/svg/catalog/'.$arConfig['TYPE'].'/'.$arConfig['TYPE'].'.svg'); ?>
                    <?= Solution::showIconSvg(' item-action__active', SITE_TEMPLATE_PATH.'/images/svg/catalog/'.$arConfig['TYPE'].'/'.$arConfig['ACTIVE_ICON'].'.svg'); ?>
                </button>
            </div>
            <?if ($arConfig['WRAPPER']) { ?>
                </div>
            <?} ?>
        <?$html = ob_get_contents();
        ob_end_clean(); ?>
        <?return $html; ?>
    <?}

    public static function getRatingHtml($arOptions = ['ITEM' => [], 'PARAMS' => ''])
    {
        $arDefaultOptions = [
            'WRAPPER' => '',
            'PADDING' => '4',
            'ITEM' => [],
            'PARAMS' => [],
            'SVG_SIZE' => ['WIDTH' => 12, 'HEIGHT' => 12],
            'SVG_ICON_SIZE' => ['WIDTH' => 12, 'HEIGHT' => 12],
            'SHOW_REVIEW_COUNT' => false,
            'USE_SCHEMA' => false,
        ];
        $arConfig = array_merge($arDefaultOptions, $arOptions);

        $arParams = $arOptions['PARAMS'];
        $arItem = $arOptions['ITEM'];
        $bUseSchema = $arConfig['USE_SCHEMA'];
        ?>
        <?$html = ''; ?>
        <?ob_start(); ?>
            <?$itemRating = (float) $arItem['PROPERTIES']['EXTENDED_REVIEWS_RAITING']['VALUE']; ?>
            <div class="line-block line-block--gap line-block--gap-16">
                <?SolutionFunctions::showBlockHtml([
                    'FILE' => 'ui/rating-progressbar.php',
                    'PARAMS' => [
                        'PROGRESSBAR_CLASS' => 'mb mb--2',
                        'PROGRESSBAR_SIZE' => $arConfig['SVG_SIZE'],
                        'RATING' => $itemRating,
                        'STATIC' => (bool) $itemRating,
                        'VALUE_CLASS' => '',
                        'WRAPPER_CLASS' => 'line-block--gap-4',
                    ],
                ]); ?>
                <?if ($arConfig['SHOW_REVIEW_COUNT']) { ?>
                    <button type="button"
                        class="btn--no-btn-appearance dotted link-opacity-color link-opacity-color--hover choise font_13 color_dark rating__static-block line-block line-block--gap line-block--gap-4"
                        data-block="catalog_comments"
                    >
                        <?= Solution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/catalog/item_icons.svg#review-11-11', 'stroke-use-svg-grey', [
                            'WIDTH' => 11,
                            'HEIGHT' => 11,
                        ]); ?>
                        <?= $arItem['PROPERTIES']['EXTENDED_REVIEWS_COUNT']['VALUE']
                            ? SolutionFunctions::declOfNum($arItem['PROPERTIES']['EXTENDED_REVIEWS_COUNT']['VALUE'], [GetMessage('ONE_REVIEW'), GetMessage('TWO_REVIEWS'), GetMessage('FIVE_REVIEWS')])
                            : GetMessage('VOTES_RESULT_NONE');
                    ?>
                    </button>
                <?} ?>
            </div>
        <?php
        $html = ob_get_contents();
        ob_end_clean();

        return $html;
    }

    public static function getReviewsCountHtml($arOptions = ['ITEM' => [], 'PARAMS' => ''])
    {
        $arDefaultOptions = [
            'WRAPPER' => '',
            'ITEM' => [],
            'PARAMS' => [],
        ];
        $arConfig = array_merge($arDefaultOptions, $arOptions);

        $arParams = $arOptions['PARAMS'];
        $arItem = $arOptions['ITEM'];
        ?>
        <?$html = ''; ?>
        <?ob_start(); ?>
            <?$reviewsCount = (float) $arItem['PROPERTIES']['EXTENDED_REVIEWS_COUNT']['VALUE']; ?>
            <div class="line-block line-block--gap line-block--gap-16">
                <div class="rate line-block line-block--justify-end line-block--gap line-block--gap-4">
                    <?= Solution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/catalog/item_icons.svg#review', 'stroke-use-svg-grey mb mb--2', [
                        'WIDTH' => 13,
                        'HEIGHT' => 12,
                    ]); ?>
                    <span class="rate__value"><?= $reviewsCount; ?></span>
                </div>
            </div>
        <?$html = ob_get_contents();
        ob_end_clean(); ?>
        <?return $html; ?>
    <?}

    public static function showModalBlock($arOptions)
    {
        $arDefaultConfig = [
            'DATA_ATTRS' => [],
            'NAME' => '',
            'NAME_CLASS' => '',
            'SHOW_ICON' => true,
            'SVG_PATH' => '',
            'SVG_SIZE' => [],
            'ICON_CLASS' => '',
            'TEXT' => '',
            'TEXT_CLASS' => '',
            'USE_SIZE_IN_PATH' => true,
            'WRAPPER' => '',
        ];
        $arConfig = array_merge($arDefaultConfig, $arOptions);
        ?>
        <?$html = ''; ?>
        <?ob_start(); ?>
        <span class="d-block">
            <span class="catalog-detail__pseudo-link link-opacity-color link-opacity-color--hover<?= $arConfig['WRAPPER'] ? ' '.$arConfig['WRAPPER'] : ''; ?>"
                <?foreach ($arConfig['DATA_ATTRS'] as $attr => $value) { ?>
                    data-<?= $attr; ?>="<?= $value; ?>"
                <?} ?>
            >
                <?if ($arConfig['SHOW_ICON'] && $arConfig['SVG_PATH']) { ?>
                    <?php $svg_path = SITE_TEMPLATE_PATH.'/images/svg'.$arConfig['SVG_PATH'].($arConfig['SVG_SIZE'] && $arConfig['USE_SIZE_IN_PATH'] ? '-'.implode('-', $arConfig['SVG_SIZE']) : ''); ?>
                    <?if (file_exists($_SERVER['DOCUMENT_ROOT'].explode('#', $svg_path)[0])) { ?>
                        <span class="icon-container line-height-0">
                            <?= Solution::showSpriteIconSvg($svg_path, 'pseudo-link__icon '.$arConfig['ICON_CLASS'], $arConfig['SVG_SIZE']); ?>
                        </span>
                    <?} ?>
                <?} ?>

                <span class="catalog-detail__pseudo-link-text">
                    <?if ($arOptions['NAME']) { ?>
                        <span class="<?= $arConfig['NAME_CLASS'] ?: (count($arConfig['DATA_ATTRS']) ? 'dotted' : ''); ?>"><?= $arOptions['NAME']; ?></span>
                    <?} ?>

                    <?if ($arOptions['TEXT']) { ?>
                        <span class="<?= $arOptions['TEXT_CLASS']; ?>"><?= $arOptions['TEXT']; ?></span>
                    <?} ?>
                </span>
            </span>
        </span>
        <?php
            $html = ob_get_contents();
        ob_end_clean();
        // event for manipulation
        foreach (GetModuleEvents(Solution::moduleID, 'OnAspro'.ucfirst(__FUNCTION__), true) as $arEvent) {
            ExecuteModuleEventEx($arEvent, [$arConfig, &$html]);
        }
        ?>
        <?return $html; ?>
    <?}

    public static function getViewedParams($arOptions = ['ITEM' => []])
    {
        $arViewedParams = [];

        if (
            ($arItem = $arOptions['ITEM'])
            && is_array($arItem)
        ) {
            $priceOld = $price = $economy = false;
            $priceOldPrint = $pricePrint = $economyPrint = $currency = '';

            [
                'bSku' => $bSku,
                'id' => $id,
                'productId' => $productId,
            ] = self::getProduct($arItem);

            $arItemPrices = [];
            if ($arItem['MIN_PRICE']) {
                $arItemPrices = &$arItem['MIN_PRICE'];
            } else {
                $prices = new Prices($arItem);
                $arItemPrices = $prices->currentPrice;
            }

            $measure = $arItem['ITEM_MEASURE']['NAME'] ?? $arItem['CATALOG_MEASURE_NAME'] ?? '';
            if ($arItemPrices) {
                $priceOld = $arItemPrices['VALUE'];
                $priceOldPrint = $arItemPrices['PRINT_VALUE'];
                $price = $arItemPrices['DISCOUNT_VALUE'];
                $pricePrint = $arItemPrices['PRINT_DISCOUNT_VALUE'];
                $currency = $arItemPrices['CURRENCY'];
                $economy = $arItemPrices['DISCOUNT_DIFF'];
                $economyPrint = $arItemPrices['DISCOUNT_DIFF_PERCENT'] ? '-'.$arItemPrices['DISCOUNT_DIFF_PERCENT'].'%' : '-'.$arItemPrices['PRINT_DISCOUNT_DIFF'];
            }

            if (!$price) {
                $price = $priceOld;
                $pricePrint = $priceOldPrint;
            }

            if (!$priceOld) {
                $priceOld = $price;
                $priceOldPrint = $pricePrint;
            }

            $arItemPrice = [
                'PRICEOLD' => $priceOld,
                'PRICEOLD_PRINT' => $priceOldPrint,
                'PRICE' => $price,
                'PRICE_PRINT' => $pricePrint,
                'ECONOMY' => $economy,
                'ECONOMY_PRINT' => $economyPrint,
                'CURRENCY' => $currency,
            ];

            $pictureId = false;
            if ($arItem['PREVIEW_PICTURE']) {
                $pictureId = is_array($arItem['PREVIEW_PICTURE']) ? $arItem['PREVIEW_PICTURE']['ID'] : $arItem['PREVIEW_PICTURE'];
            } elseif ($arItem['DETAIL_PICTURE']) {
                $pictureId = is_array($arItem['DETAIL_PICTURE']) ? $arItem['DETAIL_PICTURE']['ID'] : $arItem['DETAIL_PICTURE'];
            }

            $arViewedParams = [
                'ID' => $id,
                'PRODUCT_ID' => $productId,
                'IBLOCK_ID' => $arItem['IBLOCK_ID'],
                'NAME' => $arItem['NAME'],
                'DETAIL_PAGE_URL' => $arItem['DETAIL_PAGE_URL'],
                'PICTURE_ID' => $pictureId,
                'CATALOG_MEASURE_NAME' => $measure,
                'PRICE' => $arItemPrice,
                'IS_OFFER' => $bSku ? 'Y' : 'N',
                'WITH_OFFERS' => 3 == $arItem['PRODUCT']['TYPE'] ? 'Y' : 'N',
            ];
        }

        return $arViewedParams;
    }

    public static function addViewed($arOptions = ['ITEM' => []])
    {
        if (
            ($arItem = $arOptions['ITEM'])
            && is_array($arItem)
        ) {
            $arViewedParams = self::getViewedParams([
                'ITEM' => $arItem,
            ]);

            if ($arViewedParams) {
                ?>
                <script>
                if (BX.Type.isObject(BX.Aspro.Viewed)) {
                    BX.Aspro.Viewed.addProduct(
                        <?= $arViewedParams['ID']; ?>,
                        <?= \CUtil::PhpToJSObject(
                            $arViewedParams,
                            false
                        ); ?>
                    );
                }
                </script>
                <?php
            }
        }
    }

    public static function getProduct($arItem): array
    {
        $id = $productId = 0;
        $bSku = false;

        if (
            $arItem
            && is_array($arItem)
        ) {
            $id = $productId = $arItem['ID'];

            if (Solution::isSaleMode()) {
                $bSku = is_array($arItem['PRODUCT']) ? 4 == $arItem['PRODUCT']['TYPE'] : 4 == $arItem['CATALOG_TYPE'];
                if ($bSku) {
                    if (
                        $arItem['PROPERTIES']
                        && $arItem['PROPERTIES']['CML2_LINK']
                        && $arItem['PROPERTIES']['CML2_LINK']['VALUE']
                    ) {
                        $productId = $arItem['PROPERTIES']['CML2_LINK']['VALUE'];
                    } elseif (
                        $arItem['DISPLAY_PROPERTIES']
                        && $arItem['DISPLAY_PROPERTIES']['CML2_LINK']
                        && $arItem['DISPLAY_PROPERTIES']['CML2_LINK']['VALUE']
                    ) {
                        $productId = $arItem['DISPLAY_PROPERTIES']['CML2_LINK']['VALUE'];
                    }
                }
            } else {
                if (
                    $arItem['PROPERTIES']
                    && $arItem['PROPERTIES']['CML2_LINK']
                    && $arItem['PROPERTIES']['CML2_LINK']['VALUE']
                ) {
                    $productId = $arItem['PROPERTIES']['CML2_LINK']['VALUE'];
                    $bSku = true;
                } elseif (
                    $arItem['DISPLAY_PROPERTIES']
                    && $arItem['DISPLAY_PROPERTIES']['CML2_LINK']
                    && $arItem['DISPLAY_PROPERTIES']['CML2_LINK']['VALUE']
                ) {
                    $productId = $arItem['DISPLAY_PROPERTIES']['CML2_LINK']['VALUE'];
                    $bSku = true;
                }
            }
        }

        return [
            'bSku' => $bSku,
            'id' => $id,
            'productId' => $productId,
        ];
    }

    public static function getMeasureRatio($productId = null)
    {
        $mxRatio = 1;
        if (Loader::includeModule('catalog') && $productId) {
            $rsRatios = \CCatalogMeasureRatio::getList(
                [],
                ['=PRODUCT_ID' => $productId],
                false,
                false,
                ['PRODUCT_ID', 'RATIO']
            );
            if ($arRatio = $rsRatios->Fetch()) {
                $arRatio['PRODUCT_ID'] = (int) $arRatio['PRODUCT_ID'];
                $intRatio = (int) $arRatio['RATIO'];
                $dblRatio = (float) $arRatio['RATIO'];
                $mxRatio = ($dblRatio > $intRatio ? $dblRatio : $intRatio);
                if (CATALOG_VALUE_EPSILON > abs($mxRatio)) {
                    $mxRatio = 1;
                } elseif (0 > $mxRatio) {
                    $mxRatio = 1;
                }
            }
        }

        return $mxRatio;
    }

    public static function getMeasureById($measureId): array
    {
        static $cache;

        if (!isset($cache)) {
            $cache = [];
        }

        if (!$measureId) {
            return [];
        }

        if (!isset($cache['measureId'])) {
            $cache[$measureId] = [];

            if (Loader::includeModule('catalog')) {
                $rsMeasure = \CCatalogMeasure::getList(
                    [],
                    [
                        '=ID' => $measureId,
                    ]
                );
                if ($measure = $rsMeasure->fetch()) {
                    $cache[$measureId] = $measure;
                }
            }
        }

        return $cache[$measureId];
    }

    public static function showMeasure(array $arMeasure)
    {
        $result = '';

        if ($arMeasure && $arMeasure['SYMBOL_RUS'] && 'Y' === Solution::GetFrontParametrValue('SHOW_MEASURE')) {
            $result = '/<span>'.$arMeasure['SYMBOL_RUS'].'</span>';
        }

        return $result;
    }

    public static function showOffersPopup()
    {
        global $APPLICATION;
        if (!empty($APPLICATION->__view['offers_content'])) {
            return;
        }

        ob_start();
        SolutionFunctions::showBlockHtml([
            'FILE' => 'panel/popup_offers.php',
        ]);
        $htmlPopupOffers = ob_get_clean();
        $APPLICATION->AddViewContent('offers_content', $htmlPopupOffers);
    }

    public static function showSubTitle(array $arItem, string $additionalClass = '')
    {
        if (empty($arItem['PROPERTIES']['SUB_TITLE']['VALUE'])) {
            return;
        }

        $title = is_array($arItem['PROPERTIES']['SUB_TITLE']['~VALUE'])
            ? $arItem['PROPERTIES']['SUB_TITLE']['~VALUE']['TEXT']
            : $arItem['PROPERTIES']['SUB_TITLE']['VALUE'];

        SolutionFunctions::showBlockHtml([
            'FILE' => 'catalog/sub_title.php',
            'TITLE' => $title,
            'PARAMS' => [
                'ADDITIONAL_CLASS' => $additionalClass,
            ]
        ]);
    }
}
