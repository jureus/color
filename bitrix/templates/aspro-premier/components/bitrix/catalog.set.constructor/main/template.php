<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);

use Bitrix\Main\Localization\Loc;

$templateData = [
    'CURRENCIES' => CUtil::PhpToJSObject($arResult['CURRENCIES'], false, true, true)
];
$curJsId = $this->randString();

$arResult["ELEMENT"]["SET_CONSTRUCTOR"] = "Y";

$iconRemove = TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/header_icons.svg#close', 'fill-dark-light opacity_5 wrapper',[
    'WIDTH' => 12,
    'HEIGHT' => 12
]);
$iconAdd = TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/catalog/item_action_icons.svg#plus', 'fill-dark-light opacity_5 wrapper', [
    'WIDTH' => 14,
    'HEIGHT' => 14
]);
?>
<div id="bx-set-const-<?=$curJsId ?>" class="bx-set-constructor">
    <div class="set-constructor__container">
        <div class="set-constructor__cell-container p p--20 grid-list__item bordered outer-rounded-x flexbox flexbox--justify-center" data-area="product">
            <div class="set-constructor__cell bx-original-item-container line-block line-block--gap line-block--gap-12">
                <div class="line-block__item no-shrinked">
                    <div class="set-constructor__product-image relative">
                        <?TSolution\Product\Image::showImg([
                            'ITEM' => $arResult['ELEMENT'],
                            'PARAMS' => $arParams,
                            'WRAP_LINK' => false,
                        ]);?>
                    </div>
                </div>

                <div class="set-constructor__product-text line-block__item color_222 width-100">
                    <span class="bx-added-item-new-price fw-500 d-block text-overflow-ellipsis">
                        <?=$arResult["ELEMENT"]["PRICE_PRINT_DISCOUNT_VALUE"];?> x <?=$arResult["ELEMENT"]["BASKET_QUANTITY"];?>
                        <?=$arResult["ELEMENT"]["MEASURE"]["SYMBOL_RUS"];?>
                    </span>

                    <?if (!($arResult["ELEMENT"]["PRICE_VALUE"] == $arResult["ELEMENT"]["PRICE_DISCOUNT_VALUE"])):?>
                        <del class="bx-catalog-set-item-price-old font_14 secondary-color">
                            <?=$arResult["ELEMENT"]["PRICE_PRINT_VALUE"];?>
                        </del>
                    <?endif;?>

                    <div class="title-set font_14 mt mt--4 text-overflow-ellipsis"><?=$arResult["ELEMENT"]["NAME"];?></div>
                </div>
            </div>
        </div>

        <div class="grid-list__item flexbox flexbox--justify-center flexbox--align-center" data-area="plus">
            <?=$iconAdd;?>
        </div>

        <div class="grid-list__item flexbox flexbox--justify-center" data-area="kit">
            <div data-role="set-items" class="set-constructor__items grid-list grid-list--items gap bordered outer-rounded-x scrollbar">
                <?foreach ($arResult["SET_ITEMS"] as $type => $items):?>
                    <?foreach ($items as $key => $arItem):?>
                        <?$arItem["SET_CONSTRUCTOR_ITEM"] = "Y";?>
                        <div class="set-constructor__item border-bottom grid-list__item" data-active="<?=$type === 'DEFAULT' ? 'true': 'false';?>" data-id="<?=$arItem["ID"];?>" data-img="<?=$arItem["DETAIL_PICTURE"]["src"];?>" data-url="<?=$arItem["DETAIL_PAGE_URL"];?>" data-name="<?=$arItem["NAME"];?>" data-price="<?=$arItem["PRICE_DISCOUNT_VALUE"];?>" data-print-price="<?=$arItem["PRICE_PRINT_DISCOUNT_VALUE"];?>" data-old-price="<?=$arItem["PRICE_VALUE"];?>" data-print-old-price="<?=$arItem["PRICE_PRINT_VALUE"];?>" data-diff-price="<?=$arItem["PRICE_DISCOUNT_DIFFERENCE_VALUE"];?>" data-measure="<?=$arItem["MEASURE"]["SYMBOL_RUS"];?>" data-quantity="<?=$arItem["BASKET_QUANTITY"];?>">
                            <div class="set-constructor__item-inner p-block p-block--12 pl pl--20 pr pr--24 line-block line-block--gap line-block--gap-20">
                                <div class="set-constructor__item-block line-block__item no-shrinked">
                                    <div class="set-constructor__item-image relative">
                                        <?TSolution\Product\Image::showImg([
                                            'ITEM' => $arItem,
                                            'PARAMS' => $arParams,
                                            'WRAP_LINK' => false
                                        ]);?>
                                    </div>
                                </div>

                                <div class="line-block__item line-block line-block--gap flex-1 flexbox--justify-between flexbox--wrap line-block--row-gap line-block--row-gap-4">
                                    <div class="set-constructor__item-block set-constructor__item-block--name line-block__item">
                                        <a class="fw-500 dark_link text-overflow-ellipsis" href="<?=$arItem["DETAIL_PAGE_URL"];?>"><?=$arItem["NAME"];?></a>
                                    </div>

                                    <div class="set-constructor__item-block set-constructor__item-block--price line-block__item">
                                        <div class="bx-added-item-table-cell-price set-constructor__item-price row-gap row-gap--4 column-gap column-gap--8">
                                            <div class="bx-added-item-new-price fw-500">
                                                <?=$arItem["PRICE_PRINT_DISCOUNT_VALUE"];?> x <?=$arItem["BASKET_QUANTITY"];?>
                                                <?=$arItem["MEASURE"]["SYMBOL_RUS"];?>
                                            </div>

                                            <?if ($arItem["PRICE_VALUE"] != $arItem["PRICE_DISCOUNT_VALUE"]):?>
                                                <del class="bx-added-item-old-price price__old-val font_12 secondary-color">
                                                    <?=$arItem["PRICE_PRINT_VALUE"];?>
                                                </del>
                                            <?endif;?>
                                        </div>
                                    </div>
                                </div>

                                <div class="set-constructor__item-block line-block__item">
                                    <div class="bx-added-item-table-cell-action">
                                        <?if ($type === 'DEFAULT'):?>
                                            <button class="btn--no-btn-appearance pointer" data-role="set-delete-btn" title="<?=Loc::getMessage('CATALOG_SET_BUTTON_REMOVE');?>">
                                                <?=$iconRemove;?>
                                            </button>
                                        <?elseif ($arItem['CAN_BUY']):?>
                                            <button class="btn--no-btn-appearance pointer" data-role="set-add-btn" title="<?=Loc::getMessage('CATALOG_SET_BUTTON_ADD');?>">
                                                <?=$iconAdd;?>
                                            </button>
                                        <?else:?>
                                            <span class="bx-catalog-set-item-notavailable"><?=GetMessage('CATALOG_SET_MESS_NOT_AVAILABLE');?></span>
                                        <?endif;?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?endforeach;?>
                <?endforeach;?>
            </div>
        </div>

        <div class="grid-list__item flexbox flexbox--justify-center flexbox--align-center" data-area="equal">
            <?=TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/catalog/item_action_icons.svg#equal', 'wrapper fill-dark-light opacity_5', [
                'WIDTH' => 12,
                'HEIGHT' => 8
            ]);?>
        </div>

        <div class="set-constructor__cell-container p p--20 grid-list__item bordered outer-rounded-x flexbox flexbox--justify-center" data-area="result">
            <div class="result">
                <div class="set-constructor__result-items line-block line-block--gap line-block--gap-16 flexbox--justify-between flexbox--wrap">
                    <div class="line-block__item set-constructor__result-price">
                        <div class="bx-constructor-result-btn-container">
                            <span class="bx-constructor-result-price font_24 fw-500 color_222" data-role="set-price">
                                <?=$arResult["SET_ITEMS"]["PRICE"];?>
                            </span>
                        </div>

                        <del class="bx-constructor-result-table-value price__old-val font_12 secondary-color<?=!$arResult['SHOW_DEFAULT_SET_DISCOUNT'] ? ' hidden': '';?>" data-role="set-old-price">
                            <?=$arResult["SET_ITEMS"]["OLD_PRICE"];?>
                        </del>
                    </div>

                    <?if ($arParams['ORDER_VIEW']):?>
                        <div class="line-block__item">
                            <div class="bx-constructor-result-btn-container">
                                <button class="btn btn-default btn-lg<?=$arResult["ELEMENT"]["CAN_BUY"] ? '': ' hidden';?>" data-role="set-buy-btn">
                                    <?=GetMessage("CATALOG_SET_BUY");?>
                                </button>
                            </div>
                        </div>
                    <?endif;?>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    BX.ready(function() {
        new BX.Catalog.SetConstructor(<?=CUtil::PhpToJSObject([
            "numSliderItems" => count($arResult["SET_ITEMS"]["OTHER"]),
            "numSetItems" => count($arResult["SET_ITEMS"]["DEFAULT"]),
            "jsId" => $curJsId,
            "parentContId" => "bx-set-const-".$curJsId,
            "ajaxPath" => $this->GetFolder().'/ajax.php',
            "canBuy" => $arResult["ELEMENT"]["CAN_BUY"],
            "currency" => $arResult["ELEMENT"]["PRICE_CURRENCY"],
            "mainElementPrice" => $arResult["ELEMENT"]["PRICE_DISCOUNT_VALUE"],
            "mainElementOldPrice" => $arResult["ELEMENT"]["PRICE_VALUE"],
            "mainElementDiffPrice" => $arResult["ELEMENT"]["PRICE_DISCOUNT_DIFFERENCE_VALUE"],
            "mainElementBasketQuantity" => $arResult["ELEMENT"]["BASKET_QUANTITY"],
            "lid" => SITE_ID,
            "iblockId" => $arParams["IBLOCK_ID"],
            "basketUrl" => $arParams["BASKET_URL"],
            "setIds" => $arResult["DEFAULT_SET_IDS"],
            "offersCartProps" => $arParams["OFFERS_CART_PROPERTIES"],
            "itemsRatio" => $arResult["BASKET_QUANTITY"],
            "noFotoSrc" => SITE_TEMPLATE_PATH.'/images/svg/noimage_product.svg',
            "messages" => [
                "EMPTY_SET" => GetMessage('CT_BCE_CATALOG_MESS_EMPTY_SET'),
                "ADD_BUTTON" => GetMessage("CATALOG_SET_BUTTON_ADD"),
                "REMOVE_BUTTON" => GetMessage("CATALOG_SET_BUTTON_REMOVE"),
            ],
            "icons" => [
                "add" => $iconAdd,
                "remove" => $iconRemove,
            ],
        ], false, true, true);?>);
    });
</script>
