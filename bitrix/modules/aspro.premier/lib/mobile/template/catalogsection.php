<?php

namespace Aspro\Premier\Mobile\Template;

use Aspro\Premier\Product;
use Bitrix\Main\Web\Json;

class CatalogSection
{
    public static function showModalHTML(array $arOptions = [])
    {
        $arConfig = array_merge([
            'ITEM' => [],
            'PARAMS' => [],
            'PRICE_CONFIG' => [],
            'BTN_CONFIG' => [],
            'ACTION_ICONS' => '',
        ], $arOptions);

        $arItem = $arConfig['ITEM'];
        $arParams = $arConfig['PARAMS'];
        $arPriceConfig = array_merge($arConfig['PRICE_CONFIG'], [
            'POPOVER_POSITION' => 'top',
            'PRICE_FONT' => '18',
        ]);

        $arBtnConfig = array_merge($arConfig['BTN_CONFIG'], [
            'BTN_CLASS' => 'btn-lg btn-wide',
            'BTN_CLASS_MORE' => 'btn-lg bg-theme-target border-theme-target',
            'BTN_CLASS_SUBSCRIBE' => 'btn-lg',
            'BTN_ORDER_CLASS' => 'btn-lg btn-wide btn-transparent-bg',
            'TO_BASKET_LINK_CLASS' => 'btn-lg',
            'BTN_IN_CART_CLASS' => 'btn-lg btn-wide',
            'SHOW_BASKET_LINK' => true,
            'SHOW_MORE' => false,
        ]);

        $favoriteHTML = $arConfig['FAVORITE_HTML'];
        $compareHTML = $arConfig['COMPARE_HTML'];

        $prices = new Product\Prices(
            $arItem,
            array_merge($arParams, ['SHOW_POPUP_PRICE' => 'Y']),
            $arPriceConfig
        );
        $totalCount = Product\Quantity::getTotalCount([
            'ITEM' => $arItem,
            'PARAMS' => $arParams,
        ]);
        $arStatus = Product\Quantity::getStatus([
            'ITEM' => $arItem,
            'PARAMS' => $arParams,
            'TOTAL_COUNT' => $totalCount,
        ]);

        $arBasketConfig = Product\Basket::getOptions(
            array_merge(
                $arBtnConfig,
                [
                    'EMPTY_PRICE' => $prices->isEmpty(),
                    'HAS_PRICE' => $prices->isGreaterThanZero(),
                    'IS_OFFER' => true,
                    'ITEM' => $arItem,
                    'PARAMS' => $arParams,
                    'TOTAL_COUNT' => $totalCount,
                ]
            )
        );

        if (strlen($arStatus['NAME']) && !isset($arParams['HIDE_STATUS_BUTTON'])) {
            ?>
            <div class="js-popup-status font_12">
                <?php Product\Quantity::show($arStatus['CODE'], $arStatus['NAME']); ?>
            </div>
            <?php
        }
        ?>

        <div class="js-popup-buttons">
            <div class="js-btn-state-wrapper flex-1 catalog-wide-button<?= !$arBasketConfig['HTML'] ? ' hidden' : ''; ?>">
                <div class="js-replace-btns js-config-btns" data-btn-config='<?= Json::encode($arBtnConfig); ?>'>
                    <?= $arBasketConfig['HTML']; ?>
                </div>
            </div>

            <?= $arConfig['ACTION_ICONS']; ?>
        </div>

        <div class="js-popup-price" data-price-config='<?= Json::encode($arPriceConfig); ?>'>
            <?php $prices->show(); ?>
        </div>
        <?php
    }
}
