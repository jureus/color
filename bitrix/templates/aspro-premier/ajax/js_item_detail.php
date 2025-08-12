<?php

use Aspro\Premier\Grupper;
use Bitrix\Main\Loader;
use Bitrix\Main\Web\Json;

include_once 'const.php';

if (isset($_REQUEST['site_id'])) {
    $SITE_ID = htmlspecialchars($_REQUEST['site_id']);
    define('SITE_ID', $SITE_ID);
}
if (isset($_REQUEST['site_dir'])) {
    $SITE_DIR = htmlspecialchars($_REQUEST['site_dir']);
    define('SITE_DIR', $SITE_DIR);
}

require_once $_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/prolog_before.php';

// need for solution class and variables
if (!include_once ('../vendor/php/solution.php')) {
    return false;
}

$context = Bitrix\Main\Application::getInstance()->getContext();
$request = $context->getRequest();

global $APPLICATION;

try {
    $arPost = Json::decode($request->getInput());
} catch (Throwable $th) {
    $arPost = $request->getPostList()->toArray();
    $arPost = $APPLICATION->ConvertCharsetArray($arPost, 'UTF-8', LANG_CHARSET);
}

$clearCache = $request->getQuery('clear_cache');

$bDetail = 'Y' === $arPost['IS_DETAIL'];

$offerID = $arPost['SELECTED_OFFER_ID'];
$maiItemID = $arPost['ID'];

$arOffer = [];

if ($arPost['PARAMS']) {
    $arPropsTmp = [];
    foreach ($arPost as $key => $value) {
        if (false !== strpos($key, 'PROP_')) {
            $arPropsTmp[$key] = $value;
        }
    }
    $arSelectedProps = json_encode($arPropsTmp);

    /* get info for current offer only */
    if ($offerID) {
        global $USER;
        $USER_ID = $USER->GetID();
        $arUserGroups = $USER->GetUserGroupArray();

        if (!$arPost['PARAMS']['ADD_PICT_PROP']) {
            $arPost['PARAMS']['ADD_PICT_PROP'] = 'MORE_PHOTO';
        }

        $obSKU = new TSolution\SKU($arPost['PARAMS']);

        // get currency params for prices
        $arCurrencyParams = [];
        if (TSolution::isSaleMode() && $arPost['PRICE_PARAMS']['PRICE_CODE']) {
            $arCurrencyParams = [];
            $bPriceVat = true === $obSKU->config['PRICE_VAT_INCLUDE'] || 'true' === $obSKU->config['PRICE_VAT_INCLUDE'];
            if ('Y' === $obSKU->config['CONVERT_CURRENCY']) {
                $arCurrencyParams['CURRENCY_ID'] = $obSKU->config['CURRENCY_ID'];
            }
        }

        // CML2_LINK need for correct addding sku by product to viewed items
        $obSKU->config['SKU_PROPERTY_CODE'][] = 'CML2_LINK';

        // get only need prop code
        $needProps = array_diff($obSKU->config['SKU_PROPERTY_CODE'], $arPost['PARAMS']['SKU_TREE_PROPS'], ['']);

        // get only need params for cache
        $arCacheParams = [
            $arPost['PARAMS']['STORES'],
            $arPost['PARAMS']['USE_REGION'],
            $needProps,
            $arCurrencyParams,
            $arPost['PARAMS']['SHOW_SKU_DESCRIPTION'],
        ];

        // cache
        $obCache = new CPHPCache();
        $cacheTag = 'element_'.$offerID;
        $cacheID = 'getSKUjs'.$cacheTag.md5(serialize(array_merge((array) ('N' === $arPost['PARAMS']['CACHE_GROUPS'] ? false : $USER->GetGroups()), $arCacheParams)));
        $cachePath = '/CPremierCache/iblock/getSKUjs/'.$cacheTag.'/';
        $cacheTime = $arPost['PARAMS']['CACHE_TIME'];

        $bShowSkuDescription = isset($arPost['PARAMS']['SHOW_SKU_DESCRIPTION']) && 'Y' === $arPost['PARAMS']['SHOW_SKU_DESCRIPTION'];

        if (isset($clearCache) && 'Y' === $clearCache && $USER->IsAdmin()) {
            TSolution\Cache::ClearSKUjsCache($offerID);
        }

        if ($obCache->InitCache($cacheTime, $cacheID, $cachePath)) {
            $res = $obCache->GetVars();
            $arOffer = $res['arOffer'];
        } else {
            $arSelect = ['ID', 'IBLOCK_ID', 'NAME', 'SORT', 'PREVIEW_PICTURE', 'DETAIL_PICTURE'];
            if ($bShowSkuDescription) {
                $arSelect[] = 'DETAIL_TEXT';
                $arSelect[] = 'PREVIEW_TEXT';
            }
            /* select prices */
            if (TSolution::isSaleMode() && $arPost['PRICE_PARAMS']['PRICE_CODE']) {
                $arPricesIDs = TSolution\Product\Price::getPricesID($arPost['PRICE_PARAMS']['PRICE_CODE'], true);
                if ($arPricesIDs) {
                    foreach ($arPricesIDs as $priceID) {
                        $arSelect[] = 'CATALOG_GROUP_'.$priceID;
                    }
                } else {
                    $arSelect[] = 'CATALOG_QUANTITY';
                }
            }

            $arFilter = [
                // 'PROPERTY_CML2_LINK' => $arPost['ID'],
                // 'ACTIVE' => 'Y',
                'IBLOCK_ID' => $arPost['SKU_IBLOCK_ID'],
                '=ID' => $offerID,
            ];

            // get offer
            $arOffer = TSolution\Cache::CIBlockElement_GetList(
                [
                    'ID' => 'ASC',
                    'CACHE' => [
                        'TAG' => TSolution\Cache::GetIBlockCacheTag($arFilter['IBLOCK_ID']),
                        'MULTI' => 'N',
                    ],
                ],
                $arFilter,
                false,
                false,
                $arSelect
            );

            if ($arOffer) {
                // get offer props
                $arProps = [];
                if (!empty($needProps)) {
                    CIBlockElement::GetPropertyValuesArray(
                        $arProps,
                        $arPost['SKU_IBLOCK_ID'],
                        [
                            '=ID' => $arOffer['ID'],
                        ],
                        [
                            'CODE' => $needProps,
                        ]
                    );
                    if ($arProps) {
                        $arOffer['DISPLAY_PROPERTIES'] = $arProps[$arOffer['ID']];
                        if (!$arOffer['DISPLAY_PROPERTIES']['CML2_ARTICLE'] && $arOffer['DISPLAY_PROPERTIES']['ARTICLE']) {
                            $arOffer['DISPLAY_PROPERTIES']['CML2_ARTICLE'] = $arOffer['DISPLAY_PROPERTIES']['ARTICLE'];
                        }
                    }
                }

                if ($arOffer['DISPLAY_PROPERTIES'] && $needProps) {
                    foreach ($needProps as $propCode) {
                        $prop = &$arOffer['DISPLAY_PROPERTIES'][$propCode];

                        if (
                            (
                                is_array($prop['VALUE'])
                                && count($prop['VALUE']) > 0
                            )
                            || (
                                !is_array($prop['VALUE'])
                                && strlen($prop['VALUE']) > 0
                            )
                        ) {
                            $prop = CIBlockFormatProperties::GetDisplayValue($arOffer, $prop, 'news_out');
                        }
                    }
                }

                // set measure ratio
                if (TSolution::isSaleMode()) {
                    $arOffer['CATALOG_MEASURE_RATIO'] = TSolution\Product\Common::getMeasureRatio($arOffer['ID']);
                }

                // get prices
                if (TSolution::isSaleMode() && $arPost['PRICE_PARAMS']['PRICE_CODE']) {
                    $arPrices = CIBlockPriceTools::GetCatalogPrices(false, $arPost['PRICE_PARAMS']['PRICE_CODE']);
                    if ($arPrices) {
                        $arOffer['PRICES'] = CIBlockPriceTools::GetItemPrices($arOffer['IBLOCK_ID'], $arPrices, $arOffer, $bPriceVat, $arCurrencyParams);
                    }
                }

                // get total count
                $arOffer['TOTAL_COUNT'] = TSolution\Product\Quantity::getTotalCount([
                    'ITEM' => $arOffer,
                    'PARAMS' => $arPost['PARAMS'],
                ]);
            }
        }

        if ('N' != Bitrix\Main\Config\Option::get('main', 'component_cache_on', 'Y')) {
            $obCache->StartDataCache($cacheTime, $cacheID, $cachePath);
            $obCache->EndDataCache(['arOffer' => $arOffer]);
        }

        if ($arOffer) {
            /* get main element */
            $arMainSelect = [
                'ID',
                'NAME',
                'IBLOCK_ID',
                'SECTION_ID',
                'PREVIEW_PICTURE',
                'DETAIL_PICTURE',
                'DETAIL_PAGE_URL',
                'PROPERTY_'.$arPost['PARAMS']['ADD_PICT_PROP'],
                'PROPERTY_HIT',
                'PROPERTY_SALE_TEXT',
            ];
            if ($bShowSkuDescription) {
                $arMainSelect[] = 'DETAIL_TEXT';
                $arMainSelect[] = 'PREVIEW_TEXT';
            }
            $arElement = TSolution\Cache::CIBlockElement_GetList(
                [
                    'CACHE' => [
                        'TAG' => TSolution\Cache::GetIBlockCacheTag($arPost['IBLOCK_ID']),
                        'MULTI' => 'N',
                    ],
                ],
                [
                    'ID' => $arPost['ID'],
                    'IBLOCK_ID' => $arPost['IBLOCK_ID'],
                    // 'ACTIVE' => 'Y'
                ],
                false,
                false,
                $arMainSelect
            );

            if (
                (!$bDetail && ($arElement['DETAIL_PICTURE'] && $arElement['PREVIEW_PICTURE']))
                || (!$arElement['DETAIL_PICTURE'] && $arElement['PREVIEW_PICTURE'])
            ) {
                $arElement['DETAIL_PICTURE'] = $arElement['PREVIEW_PICTURE'];
            }
            if ($arElement['PROPERTY_'.$arPost['PARAMS']['ADD_PICT_PROP'].'_VALUE']) {
                $arElement['PROPERTIES'][$arPost['PARAMS']['ADD_PICT_PROP']]['PROPERTY_TYPE'] = 'F';
                foreach ((array) $arElement['PROPERTY_'.$arPost['PARAMS']['ADD_PICT_PROP'].'_VALUE'] as $value) {
                    $arElement['PROPERTIES'][$arPost['PARAMS']['ADD_PICT_PROP']]['VALUE'][] = $value;
                }
            }

            if($arPost['PARAMS']['SET_SKU_TITLE'] === 'N') {
                $arOffer['NAME'] = $arElement['NAME'];
            }

            if ($bShowSkuDescription) {
                if (empty($arOffer['DETAIL_TEXT'])) {
                    $arOffer['DETAIL_TEXT'] = $arElement['DETAIL_TEXT'];
                }
                if (empty($arOffer['PREVIEW_TEXT'])) {
                    $arOffer['PREVIEW_TEXT'] = $arElement['PREVIEW_TEXT'];
                }
            }
            $arOffer['DETAIL_TEXT'] = $arOffer['DETAIL_TEXT'] ?? '';
            $arOffer['PREVIEW_TEXT'] = $arOffer['PREVIEW_TEXT'] ?? '';

            $bShowCompare = 'Y' == $arPost['PARAMS']['DISPLAY_COMPARE'];
            $bShowFavorit = 'Y' == $arPost['PARAMS']['SHOW_FAVORITE'];

            // remove FV_ from IMG_PARAMS
            if ('Y' !== $arPost['PARAMS']['SHOW_GALLERY'] && $arPost['IMG_PARAMS']) {
                $arImgParams = $arPost['IMG_PARAMS'];
                $arPost['IMG_PARAMS'] = [];
                foreach ($arImgParams as $key => $value) {
                    $arPost['IMG_PARAMS'][str_replace('FV_', '', $key)] = $value;
                }
            }

            if ($arElement['DETAIL_PAGE_URL']) {
                $arOffer['DETAIL_PAGE_URL'] = $arElement['DETAIL_PAGE_URL'];
                if ($arPost['OID']) {
                    $arOffer['DETAIL_PAGE_URL'] .= '?'.$arPost['OID'].'='.$arOffer['ID'];
                }
            }

            if ($arPost['PRICE_PARAMS']['PARAMS']['IS_GIFT']) {
                foreach ($arOffer['PRICES'] as $priceCode => $value) {
                    $arOffer['PRICES'][$priceCode]['DISCOUNT_VALUE'] = $arOffer['PRICES'][$priceCode]['DISCOUNT_DIFF'];
                    $arOffer['PRICES'][$priceCode]['PRINT_DISCOUNT_VALUE'] = $arOffer['PRICES'][$priceCode]['PRINT_DISCOUNT_DIFF'];
                }
            }

            $pricesOptions = array_merge((array) $arPost['PRICE_PARAMS'], ['SHOW_SCHEMA' => false]);
            $offerPrices = new TSolution\Product\Prices(
                $arOffer,
                $arPost['PARAMS'],
                $pricesOptions
            );
            $arOffer['PRICES_HTML'] = $offerPrices->capture();

            $pictureID = $arOffer['PREVIEW_PICTURE'];
            if (!$pictureID && $arOffer['DETAIL_PICTURE']) {
                $pictureID = $arOffer['DETAIL_PICTURE'];
            }
            if ($pictureID) {
                $arOffer['PICTURE_SRC'] = CFile::GetPath($pictureID);
            }
            $bPreviewFromElement = false;
            if ($arElement['PREVIEW_PICTURE'] && !$pictureID) {
                $arOffer['PREVIEW_PICTURE'] = $arElement['PREVIEW_PICTURE'];
                $bPreviewFromElement = true;
            }

            $arIconProps = $arPost['PARAMS']['ICONS_PROPS'] ?? [];
            if ('Y' === $arPost['PARAMS']['SHOW_GALLERY']) {
                if (!$bPreviewFromElement && $arOffer['PREVIEW_PICTURE']) {
                    if (!$bDetail) {
                        $arOffer['DETAIL_PICTURE'] = $arOffer['PREVIEW_PICTURE'];
                    } elseif (!$arOffer['DETAIL_PICTURE']) {
                        $arOffer['DETAIL_PICTURE'] = $arOffer['PREVIEW_PICTURE'];
                    }
                }

                $arOfferGallery = TSolution\Functions::getSliderForItem([
                    'TYPE' => 'catalog_block',
                    'PROP_CODE' => $arPost['PARAMS']['ADD_PICT_PROP'],
                    // 'ADD_DETAIL_SLIDER' => false,
                    'ITEM' => $arOffer,
                    'PARAMS' => $arPost['PARAMS'],
                ]);

                $arOffer['GALLERY'] = TSolution\Functions::getSliderForItem([
                    'TYPE' => 'catalog_block',
                    'PROP_CODE' => $arPost['PARAMS']['ADD_PICT_PROP'],
                    // 'ADD_DETAIL_SLIDER' => false,
                    'ITEM' => $arElement,
                    'PARAMS' => $arPost['PARAMS'],
                ]);

                $arOffer['GALLERY'] = array_merge($arOfferGallery, $arOffer['GALLERY']);

                if (!$bDetail) {
                    array_splice($arOffer['GALLERY'], $arPost['MAX_GALLERY_ITEMS']);
                }

                $contentSide = '';
                if (isset($arPost['PARAMS']['USE_SIDE_ICONS']) && 'Y' === $arPost['PARAMS']['USE_SIDE_ICONS']) {
                    $contentSide = TSolution\Product\Common::getSideIcons([
                        'ITEM' => $arItem,
                        'PARAMS' => $arPost['PARAMS'],
                        'SHOW_FAVORITE' => $arPost['PARAMS']['SHOW_FAVORITE'],
                        'SHOW_COMPARE' => $arPost['PARAMS']['DISPLAY_COMPARE'],
                        'SHOW_COMPARE' => $arPost['PARAMS']['DISPLAY_COMPARE'],
                    ] + $arIconProps);
                }

                // set offer name template && images alt/ title template
                if ($arPost['PARAMS']['IBINHERIT_TEMPLATES']) {
                    TSolution\Property\IBInherited::modifyItemTemplates($arPost['PARAMS'], $arOffer);
                }

                $arPost['PARAMS']['IBLOCK_ID'] = $arPost['IBLOCK_ID'];
                $arOffer['GALLERY_HTML'] = TSolution\Product\Image::showImage(
                    array_merge(
                        (array) $arPost['IMG_PARAMS'],
                        [
                            'ITEM' => $arOffer,
                            'PARAMS' => $arPost['PARAMS'],
                            'CONTENT_SIDE' => $contentSide,
                            'RETURN' => true,
                        ]
                    )
                );
            } else {
                // set offer name template && images alt/ title template
                if ($arPost['PARAMS']['IBINHERIT_TEMPLATES']) {
                    TSolution\Property\IBInherited::modifyItemTemplates($arPost['PARAMS'], $arOffer);
                }

                $arOffer['FAST_VIEW_HTML'] = TSolution\Product\Common::showFastView(
                    array_merge(
                        (array) $arPost['IMG_PARAMS'],
                        [
                            'ITEM' => $arOffer,
                            'PARAMS' => $arPost['PARAMS'],
                            'RETURN' => true,
                        ]
                    )
                );
            }

            $arOffer['ICONS_HTML'] = '';
            $arIcons = [];
            if ($bShowFavorit) {
                $arIcons[] = TSolution\Product\Common::getActionIcon(array_merge([
                    'ITEM' => $arOffer,
                    'PARAMS' => $arPost['PARAMS'],
                    'WRAPPER_ICON' => 'favorite_white',
                    'ACTIVE_ICON' => 'favorite_active',
                    'CATALOG_IBLOCK_ID' => $arOffer['IBLOCK_ID'],
                    'ITEM_ID' => $arOffer['ID'],
                ], $arIconProps));
            }

            if ($bShowCompare) {
                $arIcons[] = TSolution\Product\Common::getActionIcon(array_merge([
                    'ITEM' => TSolution::isSaleMode() ? $arOffer : $arElement,
                    'PARAMS' => $arPost['PARAMS'],
                    'TYPE' => 'compare',
                    'WRAPPER_ICON' => 'compare_white',
                    'ACTIVE_ICON' => 'compare_active',
                    'CATALOG_IBLOCK_ID' => $arElement['IBLOCK_ID'],
                    'ITEM_ID' => $arElement['ID'],
                ], $arIconProps));
            }
            $arOffer['ICONS_HTML'] = implode('', $arIcons);

            $arOffer['BASKET_JSON'] = TSolution::getDataItem($arOffer, false);
            if ($arOffer['DETAIL_PAGE_URL']) {
                $arOffer['BASKET_JSON']['DETAIL_PAGE_URL'] = $arOffer['DETAIL_PAGE_URL'];
            }

            // props for display
            $arOffer['OFFER_PROP'] = TSolution::PrepareItemProps($arOffer['DISPLAY_PROPERTIES']);
            TSolution\LinkableProperty::resolve($arOffer['OFFER_PROP'], $arOffer['IBLOCK_ID'], $arElement['IBLOCK_SECTION_ID']);

            // unset HINT in prop if not show HINTS
            if ($arOffer['OFFER_PROP'] && 'Y' !== $arPost['PARAMS']['SHOW_HINTS']) {
                foreach ($arOffer['OFFER_PROP'] as $key => $arProp) {
                    if ($arProp['HINT']) {
                        unset($arOffer['OFFER_PROP'][$key]['HINT']);
                    }
                }
            }

            // grupper
            if ($bDetail) {
                $grupperProps = Grupper::get($arPost['SITE_ID']);
                if ($grupperProps) {
                    $arPost['PARAMS']['PROPERTIES_DISPLAY_TYPE'] = 'TABLE';

                    if (
                        (
                            'GRUPPER' == $grupperProps
                            && !Loader::includeModule('redsign.grupper')
                        )
                        || (
                            'WEBDEBUG' == $grupperProps
                            && !Loader::includeModule('webdebug.utilities')
                        )
                        || (
                            'YENISITE_GRUPPER' == $grupperProps
                            && !Loader::includeModule('yenisite.infoblockpropsplus')
                        )
                    ) {
                        $grupperProps = 'NOT';
                    }
                }

                if (
                    'ASPRO_PROPS_GROUP' === $grupperProps
                    || 'NOT' === $grupperProps
                ) {
                    ob_start();
                    $APPLICATION->IncludeComponent(
                        'aspro:props.group.premier',
                        '',
                        [
                            'DISPLAY_PROPERTIES' => $arOffer['OFFER_PROP'],
                            'IBLOCK_ID' => $arPost['SKU_IBLOCK_ID'],
                            'SHOW_HINTS' => $arPost['PARAMS']['SHOW_HINTS'],
                            'OFFERS_MODE' => 'Y',
                            'PROPERTIES_DISPLAY_TYPE' => $arPost['PARAMS']['PROPERTIES_DISPLAY_TYPE'],
                        ],
                        false,
                        ['HIDE_ICONS' => 'Y']
                    );
                    $htmlProps = ob_get_clean();
                    $arOffer['PROPS_GROUP_HTML'] = $htmlProps;
                }
            }

            // avaible
            $arOffer['STATUS'] = TSolution\Product\Quantity::getStatus([
                'ITEM' => $arOffer,
                'PARAMS' => $arPost['PARAMS'],
                'TOTAL_COUNT' => $arOffer['TOTAL_COUNT'],
                'IS_DETAIL' => $bDetail,
            ]);

            // basket buttons
            $arBasketConfig = TSolution\Product\Basket::getOptions(array_merge(
                (array) $arPost['BASKET_PARAMS'],
                [
                    'ITEM' => $arOffer,
                    'IS_OFFER' => true,
                    'PARAMS' => $obSKU->config,
                    'TOTAL_COUNT' => $arOffer['TOTAL_COUNT'],
                    // 'ORDER_BTN' => ($arOffer["DISPLAY_PROPERTIES"]["FORM_ORDER"]["VALUE_XML_ID"] == "YES"),
                    'SHOW_COUNTER' => false,
                    'HAS_PRICE' => $offerPrices->isGreaterThanZero(),
                    'EMPTY_PRICE' => $offerPrices->isEmpty(),
                    'EXTERNAL_BUTTON' => $arPost['PARAMS']['EXTERNAL_ORDER_BUTTON'] ?? 'N',
                ]
            ));
            $arOffer['BASKET_HTML'] = $arBasketConfig['HTML'];

            // viewed
            if ($bDetail) {
                $arOffer['VIEWED_PARAMS'] = TSolution\Product\Common::getViewedParams([
                    'ITEM' => $arOffer,
                ]);
            }

            // remove CATALOG_* fields
            $arOfferTmp = array_filter($arOffer, function ($key) {
                return false === strpos($key, 'CATALOG_');
            }, ARRAY_FILTER_USE_KEY);

            // remove unused properties
            if (
                isset($arOfferTmp['DISPLAY_PROPERTIES']['CML2_ARTICLE'])
                || isset($arOfferTmp['DISPLAY_PROPERTIES']['ARTICLE'])
            ) {
                $arOfferTmp['DISPLAY_PROPERTIES'] = ['CML2_ARTICLE' => $arOfferTmp['DISPLAY_PROPERTIES']['CML2_ARTICLE'] ?? $arOfferTmp['DISPLAY_PROPERTIES']['ARTICLE']];
            } else {
                unset($arOfferTmp['DISPLAY_PROPERTIES']);
            }

            $arOffer = $arOfferTmp;
        }
    }

    exit(Json::encode($arOffer));
}
