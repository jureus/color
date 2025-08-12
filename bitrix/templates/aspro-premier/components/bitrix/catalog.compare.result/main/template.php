<?
if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();

$isAjax = ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST["ajax_action"]) && $_POST["ajax_action"] == "Y");?>
<?$bOrderViewBasket = $arParams['ORDER_VIEW'];?>
<div class="bx_compare" id="bx_catalog_compare_block">
<?if ($isAjax){
    $APPLICATION->RestartBuffer();
}?>
<?
$bUseGroups = $arParams["USE_COMPARE_GROUP"] === "Y";
$bDelCookie = false;
if($bUseGroups){
    $activeTabCookie = isset($_COOKIE['compare_section']) && $_COOKIE['compare_section'] > 0 ? $_COOKIE['compare_section'] : '0';
    $arSectionsIds = array_column($arResult['SECTIONS'], 'ID');
    if(!in_array($activeTabCookie, $arSectionsIds) && $activeTabCookie){
        $bDelCookie = true;
    }
    $activeTabId = in_array($activeTabCookie, $arSectionsIds) ? $activeTabCookie : reset($arResult['SECTIONS'])['ID'];
} else {
    $activeTabId = '0';
}
?>
<div class="catalog-compare swipeignore" <?=$bDelCookie ? 'data-delcookie' : ''?>>
    <?if($bUseGroups && count($arResult['SECTIONS']) > 1):?>
        <div class="tabs arrow_scroll compare-sections__tabs">
            <ul class="nav nav-tabs font_14 font_weight--600 ">
                <?foreach ($arResult['SECTIONS'] as $arSection):?>
                    <li class="bordered rounded-4 compare-sections__tab-item <?=$arSection['ID'] === $activeTabId ? 'active' : ''?>">
                        <span data-section-id="<?=$arSection['ID']?>">
                            <?=$arSection['NAME']?>
                            <span class="nav-tabs__counter compare-sections__tab-count"><?=count($arSection["ITEMS"])?></span>
                        </span>
                    </li>
                <?endforeach;?>
            </ul>
        </div>
    <?endif;?>
    <div class="catalog-compare__top mb mb--24 flexbox flexbox--row flexbox--justify-between gap gap--12">
        <!-- noindex -->
        <ul class="tabs-head nav nav-tabs hidden">
            <li <?=(!$arResult["DIFFERENT"] ? 'class="active"' : '');?>>
                <a rel="nofollow" class="sortbutton<? echo (!$arResult["DIFFERENT"] ? ' active' : ''); ?>" data-href="?DIFFERENT=N" rel="nofollow"><?=GetMessage("CATALOG_ALL_CHARACTERISTICS")?></a>
            </li>
            <li <?=($arResult["DIFFERENT"] ? 'class="active"' : '');?>>
                <a rel="nofollow" class="sortbutton diff <? echo ($arResult["DIFFERENT"] ? ' active' : ''); ?>" data-href="?DIFFERENT=Y" rel="nofollow"><?=GetMessage("CATALOG_ONLY_DIFFERENT")?></a>
            </li>
        </ul>
        <div class="catalog-compare__switch form__check form__check--switch form__check--switch--secondary">
            <div class="onoff filter sm">
                <input type="checkbox" id="compare_diff" <?=($arResult['DIFFERENT'] ? 'checked' : '');?>>
                <label for="compare_diff" class="secondary-color">
                    <?=GetMessage("CATALOG_ONLY_DIFFERENT")?>
                </label>
            </div>
        </div>
        <!-- /noindex -->
        <?$arStr=$arCompareIDs=array();
        if ($arResult["ITEMS"]) {
            foreach ($arResult["ITEMS"] as $arItem) {
                $arCompareIDs[]=$arItem["ID"];
            }
        }
        $arStr=implode("&ID[]=", $arCompareIDs)?>
        <span class="catalog-compare__clear font_14 link-opacity-color secondary-to-title-hover" onclick="CatalogCompareObj.MakeAjaxAction('<?=$GLOBALS['arTheme']['COMPARE_PAGE_URL']['VALUE']?>?action=DELETE_FROM_COMPARE_RESULT&ID[]=<?=$arStr?>', 'Y');">
            <?=GetMessage("CLEAR_ALL_COMPARE")?>
        </span>
    </div>
    <div class="catalog-compare__inner loading">
        <div class="catalog-compare loader_circle"></div>
        <div class="table_compare catalog-block">
            <?foreach($arResult['SECTIONS'] as $arSection):?>
                <div class="compare-sections__item <?=$arSection['ID'] === $activeTabId ? 'active' : ''?>" data-section-id="<?=$arSection['ID']?>">
                    <?if($arResult["SHOW_FIELDS"]):?>
                        <div class="catalog-compare__items catalog_block items block flexbox flexbox--row owl-carousel owl-bg-nav visible-nav owl-carousel--light owl-carousel--outer-dots owl-carousel--button-wide owl-carousel--button-offset-half owl-carousel--after-offset-1" data-plugin-options='{"nav": true, "autoplay" : false, "dots": false, "autoplayTimeout" : "3000", "smartSpeed":500, "responsiveClass": true, "withSlide": "catalog-compare__props-slider", "rewind": true, "margin": -1, "responsive":{"0":{"items": 2},"768":{"items": 3},"992":{"items": 4},"1200":{"items": 5}}}'>
                            <?foreach($arSection["ITEMS"] as &$arElement){?>
                                <div class="catalog-block__wrapper height-100">
                                    <div class="catalog-block__item bordered bg-theme-parent-hover border-theme-parent-hover js-popup-block" id="<?=$this->GetEditAreaId($arElement['ID']);?>">
                                        <div class="catalog-block__inner flexbox height-100">
                                            <span onclick="CatalogCompareObj.MakeAjaxAction('<?=CUtil::JSEscape($arElement['~DELETE_URL'])?>', 'Y');" class="remove fill-grey-hover" title="<?=GetMessage("CATALOG_REMOVE_PRODUCT")?>">
                                                <?=TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH."/images/svg/header_icons.svg#remove", "remove wrapper", ['WIDTH' => 18,'HEIGHT' => 18]);?>
                                            </span>
                                            <?$name = (isset($arElement["OFFER_FIELDS"]["NAME"]) ? $arElement["OFFER_FIELDS"]["NAME"] : $arElement["NAME"]);?>
                                            <?if($arParams['SKU_DETAIL_ID'] && isset($arElement["OFFER_FIELDS"]["ID"]))
                                                $arElement["DETAIL_PAGE_URL"] .= '?oid='.$arElement["OFFER_FIELDS"]["ID"];?>
                                            <?$bOrderButton = ($arElement["PROPERTIES"]["FORM_ORDER"]["VALUE_XML_ID"] == "YES")?>
                                            <?$arImgConfig = [
                                                'TYPE' => 'catalog_block',
                                                'ADDITIONAL_IMG_CLASS' => 'js-replace-img js-popup-image',
                                                'ADDITIONAL_WRAPPER_CLASS' => ($arParams['IMG_CORNER'] == 'Y' ? 'catalog-block__item--img-corner' : ''),
                                            ];?>
                                            <?
                                            if ($arElement['FIELDS']['PREVIEW_PICTURE']) {
                                                $arElement['PREVIEW_PICTURE'] = $arElement['FIELDS']['PREVIEW_PICTURE'];
                                            }

                                            // image from offer
                                            if(isset($arElement["OFFER_FIELDS"]['PREVIEW_PICTURE']) && $arElement["OFFER_FIELDS"]['PREVIEW_PICTURE']){
                                                $arElement['PREVIEW_PICTURE'] = $arElement["OFFER_FIELDS"]['PREVIEW_PICTURE'];
                                            } else if(isset($arElement["OFFER_FIELDS"]['DETAIL_PICTURE']) && $arElement["OFFER_FIELDS"]['DETAIL_PICTURE']){
                                                $arElement['PREVIEW_PICTURE'] = $arElement["OFFER_FIELDS"]['DETAIL_PICTURE'];
                                            }

                                            // // quantity from main
                                            // if(!isset($arElement['CATALOG_QUANTITY']) && isset($arElement['QUANTITY'])){
                                            // 	$arElement['CATALOG_QUANTITY'] = $arElement['QUANTITY'];
                                            // 	$arElement['~CATALOG_QUANTITY'] = $arElement['QUANTITY'];
                                            // }

                                            // quantity from offer
                                            if(isset($arElement["OFFER_FIELDS"]['QUANTITY'])){
                                                $arElement['CATALOG_QUANTITY'] = $arElement["OFFER_FIELDS"]['QUANTITY'];
                                                $arElement['~CATALOG_QUANTITY'] = $arElement["OFFER_FIELDS"]['QUANTITY'];
                                            }

                                            ?>
                                            <?=TSolution\Product\Image::showImage(
                                                array_merge(
                                                    [
                                                        'ITEM' => array_merge($arElement, ['PROPERTIES' => []]),
                                                        'PARAMS' => $arParams,
                                                    ],
                                                    $arImgConfig
                                                )
                                            )?>
                                            <?
                                            $dataItem = TSolution::getDataItem($arElement);
                                            $totalCount = TSolution\Product\Quantity::getTotalCount([
                                                'ITEM' => $arElement,
                                                'PARAMS' => $arParams
                                            ]);

                                            $arStatus = TSolution\Product\Quantity::getStatus([
                                                'ITEM' => $arElement,
                                                'PARAMS' => $arParams,
                                                'TOTAL_COUNT' => $totalCount
                                            ]);
                                            $status = $arStatus['NAME'];
                                            $statusCode = $arStatus['CODE'];
                                            ?>
                                            <div
                                                class="catalog-block__info flex-1 flexbox flexbox--justify-between"
                                                data-id="<?=$arElement['ID']?>"
                                                data-item="<?=$dataItem;?>"
                                            >
                                                <div class="catalog-block__info-top">
                                                    <div class="catalog-block__info-inner">
                                                        <?// element price?>
                                                        <div class="js-popup-price mb mb--8">
                                                            <?
                                                            $prices = (new TSolution\Product\Prices(
                                                                $arElement,
                                                                $arParams
                                                            ))->show();
                                                            ?>
                                                        </div>

                                                        <?// element title?>
                                                        <div class="catalog-block__info-title lineclamp-4 height-auto-t600 font_14">
                                                            <a href="<?=$arElement["DETAIL_PAGE_URL"]?>" class="dark_link switcher-title js-popup-title"><span><?=$name;?></span></a>
                                                        </div>

                                                        <?TSolution\Product\Common::showSubTitle($arElement, 'font_13 mt mt--2');?>

                                                        <?/*tech block*/?>
                                                        <?
                                                        $articleOffer = $arElement['OFFER_PROPERTIES']['ARTICLE']['VALUE'] ?: ($arElement['OFFER_PROPERTIES']['CML2_ARTICLE']['VALUE'] ?: '');
                                                        $article = strlen($articleOffer) ? $articleOffer : ($arElement['PROPERTIES']['CML2_ARTICLE']['VALUE'] ?: '');

                                                        $bShowRating = $arParams['SHOW_RATING'] == 'Y';
                                                        ?>
                                                        <?if ($bShowRating || strlen($status) || strlen($article)):?>
                                                            <div class="catalog-block__info-tech">
                                                                <div class="line-block line-block--gap line-block--gap-12 line-block--row-gap line-block--row-gap-4 flexbox--wrap js-popup-info">
                                                                    <?// rating?>
                                                                    <?if ($bShowRating):?>
                                                                        <div class="line-block__item font_12">
                                                                            <?=\TSolution\Product\Common::getRatingHtml([
                                                                                'ITEM' => $arElement,
                                                                                'PARAMS' => $arParams,
                                                                            ])?>
                                                                        </div>
                                                                        <div class="line-block__item font_12">
                                                                            <?=\TSolution\Product\Common::getReviewsCountHtml([
                                                                                'ITEM' => $arElement,
                                                                                'PARAMS' => $arParams,
                                                                            ])?>
                                                                        </div>
                                                                    <?endif;?>
                                                                    <?// status?>
                                                                    <?if ((strlen($status) && !isset($arParams['HIDE_STATUS_BUTTON']))):?>
                                                                        <div class="line-block__item font_12">
                                                                            <?TSolution\Product\Quantity::show(
                                                                                $statusCode,
                                                                                $status,
                                                                                [
                                                                                    'USE_SHEMA_ORG' => false,
                                                                                ]
                                                                            );?>
                                                                        </div>
                                                                    <?endif;?>
                                                                    <?// article?>
                                                                    <?if (strlen($article)):?>
                                                                        <div class="line-block__item font_12 secondary-color">
                                                                            <span class="article"><?=GetMessage('S_ARTICLE')?>&nbsp;<span
                                                                                class="js-replace-article"
                                                                                data-value="<?=$arItem['DISPLAY_PROPERTIES']['CML2_ARTICLE']['VALUE']?>"
                                                                                ><?=$article?></span></span>
                                                                        </div>
                                                                    <?endif;?>
                                                                </div>
                                                            </div>
                                                        <?endif;?>


                                                    </div>
                                                </div>

                                                <div class="catalog-block__info-bottom">
                                                    <div class="flexbox--wrap flexbox--justify-between">

                                                        <?// element btns?>
                                                        <?$arBtnConfig = [
                                                            'BASKET_URL' => $basketURL,
                                                            'BASKET' => $bOrderViewBasket,
                                                            'ORDER_BTN' => $bOrderButton,
                                                            'BTN_CLASS_MORE' => 'bg-theme-target border-theme-target',
                                                            'BTN_IN_CART_CLASS' => 'btn-sm',
                                                            'BTN_CLASS' => 'btn-sm',
                                                            'SHOW_COUNTER' => false,
                                                            'BTN_ORDER_CLASS' => 'btn-sm btn-transparent-bg',
                                                            'CATALOG_IBLOCK_ID' => $arElement['IBLOCK_ID'],
                                                            'ITEM_ID' => $arElement['ID'],
                                                        ];

                                                        if ($arItem['SHOW_MORE']) {
                                                            $arBtnConfig['SHOW_MORE'] = true;
                                                            $arItem['CAN_BUY'] = 'N';
                                                            $totalCount = 0;
                                                        }

                                                        $arBasketConfig = TSolution\Product\Basket::getOptions(array_merge(
                                                            $arBtnConfig,
                                                            [
                                                                'ITEM' => $arElement,
                                                                'IS_OFFER' => false,
                                                                'PARAMS' => $arParams,
                                                                'TOTAL_COUNT' => $totalCount,
                                                                'HAS_PRICE' => $prices->isGreaterThanZero(),
                                                                'EMPTY_PRICE' => $prices->isEmpty(),
                                                            ]
                                                        ));

                                                        ?>
                                                        <div class="line-block__item catalog-block__info-bottom--margined catalog-block__info-btn">
                                                            <div class="js-replace-btns js-config-btns" data-btn-config='<?=str_replace('\'', '"', CUtil::PhpToJSObject($arBtnConfig, false, true))?>'>
                                                                <?=$arBasketConfig['HTML']?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?unset($arElement);?>
                            <?}?>
                        </div>
                    <?endif;?>

                    <?if($arResult["ALL_FIELDS"] || $arResult["ALL_PROPERTIES"] || $arResult["ALL_OFFER_FIELDS"] || $arResult["ALL_OFFER_PROPERTIES"]):?>
                        <?$bShowDeletedProps = false;
                        if(!empty($arResult["ALL_FIELDS"]))
                        {
                            foreach ($arResult["ALL_FIELDS"] as $propCode => $arProp)
                            {
                                if(!isset($arResult['FIELDS_REQUIRED'][$propCode]))
                                {
                                    if($arProp["IS_DELETED"] != "N")
                                    {
                                        $bShowDeletedProps = true;
                                        break;
                                    }
                                }
                            }
                        }
                        if(!$bShowDeletedProps)
                        {
                            if(!empty($arResult["ALL_OFFER_FIELDS"]))
                            {
                                foreach ($arResult["ALL_OFFER_FIELDS"] as $propCode => $arProp)
                                {
                                    if($arProp["IS_DELETED"] != "N")
                                    {
                                        $bShowDeletedProps = true;
                                        break;
                                    }
                                }
                            }
                        }
                        if(!$bShowDeletedProps)
                        {
                            if(!empty($arResult["ALL_PROPERTIES"]))
                            {
                                foreach ($arResult["ALL_PROPERTIES"] as $propCode => $arProp)
                                {
                                    if($arProp["IS_DELETED"] != "N")
                                    {
                                        $bShowDeletedProps = true;
                                        break;
                                    }
                                }
                            }
                        }
                        if(!$bShowDeletedProps)
                        {
                            if(!empty($arResult["ALL_OFFER_PROPERTIES"]))
                            {
                                foreach ($arResult["ALL_OFFER_PROPERTIES"] as $propCode => $arProp)
                                {
                                    if($arProp["IS_DELETED"] != "N")
                                    {
                                        $bShowDeletedProps = true;
                                        break;
                                    }
                                }
                            }
                        }
                        ?>
                        <?if($bShowDeletedProps):?>
                            <div class="swipeignore compare_wr_inner">
                                <div class="bx_filtren_container ">
                                    <ul class="line-block line-block--gap line-block--gap-8 line-block--flex-wrap">
                                        <?if(!empty($arResult["ALL_FIELDS"])){
                                            foreach ($arResult["ALL_FIELDS"] as $propCode => $arProp){
                                                if (!isset($arResult['FIELDS_REQUIRED'][$propCode])){?>
                                                    <li class="line-block__item <?=($arProp["IS_DELETED"] != "N" ? 'visible' : '');?>">
                                                        <button class="chip chip--transparent bordered font_14" onclick="CatalogCompareObj.MakeAjaxAction('<?=CUtil::JSEscape($arProp["ACTION_LINK"])?>')">
                                                            <span class="chip__label">
                                                                <?='+&nbsp&nbsp'.GetMessage("IBLOCK_FIELD_".$propCode)?>
                                                            </span>
                                                        </button>
                                                    </li>
                                                <?}
                                            }
                                        }
                                        if(!empty($arResult["ALL_OFFER_FIELDS"])){
                                            foreach($arResult["ALL_OFFER_FIELDS"] as $propCode => $arProp){?>
                                                <li class="line-block__item <?=($arProp["IS_DELETED"] != "N" ? 'visible' : '');?>">
                                                    <button class="chip chip--transparent bordered font_14" onclick="CatalogCompareObj.MakeAjaxAction('<?=CUtil::JSEscape($arProp["ACTION_LINK"])?>')">
                                                        <span class="chip__label">
                                                            <?='+&nbsp&nbsp'.GetMessage("IBLOCK_FIELD_".$propCode)?>
                                                        </span>
                                                    </button>
                                                </li>
                                            <?}
                                        }
                                        if (!empty($arResult["ALL_PROPERTIES"])){
                                            foreach($arResult["ALL_PROPERTIES"] as $propCode => $arProp){?>
                                                <li class="line-block__item <?=($arProp["IS_DELETED"] != "N" ? 'visible' : '');?>">
                                                    <button class="chip chip--transparent bordered font_14" onclick="CatalogCompareObj.MakeAjaxAction('<?=CUtil::JSEscape($arProp["ACTION_LINK"])?>')">
                                                        <span class="chip__label">
                                                            <?='+&nbsp&nbsp'.$arProp["NAME"]?>
                                                        </span>
                                                    </button>
                                                </li>
                                            <?}
                                        }
                                        if (!empty($arResult["ALL_OFFER_PROPERTIES"])){
                                            foreach($arResult["ALL_OFFER_PROPERTIES"] as $propCode => $arProp){?>
                                                <li class="line-block__item <?=($arProp["IS_DELETED"] != "N" ? 'visible' : '');?>">
                                                    <button class="chip chip--transparent bordered font_14" onclick="CatalogCompareObj.MakeAjaxAction('<?=CUtil::JSEscape($arProp["ACTION_LINK"])?>')">
                                                        <span class="chip__label">
                                                            <?='+&nbsp&nbsp'.$arProp["NAME"]?>
                                                        </span>
                                                    </button>
                                                </li>
                                            <?}
                                        }?>
                                    </ul>
                                </div>
                            </div>
                        <?endif;?>
                    <?endif;?>

                    <?$arUnvisible = array("NAME", "PREVIEW_PICTURE", "DETAIL_PICTURE");?>

                    <?//make conditions array?>
                    <?$arShowFileds = $arShowOfferFileds = $arShowProps = $arShowOfferProps = array();?>

                    <?if($arResult["SHOW_FIELDS"])
                    {
                        foreach ($arResult["SHOW_FIELDS"] as $code => $arProp)
                        {
                            if(!in_array($code, $arUnvisible))
                            {
                                $showRow = true;
                                if(!isset($arResult['FIELDS_REQUIRED'][$code]) || $arResult['DIFFERENT'])
                                {
                                    $arCompare = array();
                                    foreach($arSection["ITEMS"] as &$arElement)
                                    {
                                        $arPropertyValue = $arElement["FIELDS"][$code];
                                        if(is_array($arPropertyValue))
                                        {
                                            sort($arPropertyValue);
                                            $arPropertyValue = implode(" , ", $arPropertyValue);
                                        }
                                        $arCompare[] = $arPropertyValue;
                                    }
                                    unset($arElement);
                                    $showRow = (count(array_unique($arCompare)) > 1);
                                }
                                if($showRow)
                                    $arShowFileds[$code] = $arProp;
                            }
                        }
                    }
                    if($arResult["SHOW_OFFER_FIELDS"])
                    {
                        foreach ($arResult["SHOW_OFFER_FIELDS"] as $code => $arProp)
                        {
                            $showRow = true;
                            if ($arResult['DIFFERENT'])
                            {
                                $arCompare = array();
                                foreach($arSection["ITEMS"] as &$arElement)
                                {
                                    $Value = $arElement["OFFER_FIELDS"][$code];
                                    if(is_array($Value))
                                    {
                                        sort($Value);
                                        $Value = implode(" , ", $Value);
                                    }
                                    $arCompare[] = $Value;
                                }
                                unset($arElement);
                                $showRow = (count(array_unique($arCompare)) > 1);
                            }
                            if ($showRow)
                                $arShowOfferFileds[$code] = $arProp;
                        }
                    }
                    if($arResult["SHOW_PROPERTIES"])
                    {
                        foreach($arResult["SHOW_PROPERTIES"] as $code => $arProperty)
                        {
                            $showRow = true;
                            if($arResult['DIFFERENT'])
                            {
                                $arCompare = array();
                                foreach($arSection["ITEMS"] as &$arElement)
                                {
                                    $arPropertyValue = $arElement["DISPLAY_PROPERTIES"][$code]["VALUE"];
                                    if(is_array($arPropertyValue))
                                    {
                                        sort($arPropertyValue);
                                        $arPropertyValue = implode(" , ", $arPropertyValue);
                                    }
                                    $arCompare[] = $arPropertyValue;
                                }
                                unset($arElement);
                                $showRow = (count(array_unique($arCompare)) > 1);
                            } else {
                                $bNotEmptyProp = false;
                                foreach($arSection["ITEMS"] as &$arElement)
                                {
                                    if($arElement["DISPLAY_PROPERTIES"][$code]["VALUE"] !== NULL){
                                        $bNotEmptyProp = true;
                                        break;
                                    }
                                }
                                unset($arElement);
                                $showRow = $bNotEmptyProp;
                            }
                            if($showRow)
                                $arShowProps[$code] = $arProperty;
                        }
                    }
                    if($arResult["SHOW_OFFER_PROPERTIES"])
                    {
                        foreach($arResult["SHOW_OFFER_PROPERTIES"] as $code=>$arProperty)
                        {
                            $showRow = true;
                            if($arResult['DIFFERENT'])
                            {
                                $arCompare = array();
                                foreach($arSection["ITEMS"] as &$arElement)
                                {
                                    $arPropertyValue = $arElement["OFFER_DISPLAY_PROPERTIES"][$code]["VALUE"];
                                    if(is_array($arPropertyValue))
                                    {
                                        sort($arPropertyValue);
                                        $arPropertyValue = implode(" , ", $arPropertyValue);
                                    }
                                    $arCompare[] = $arPropertyValue;
                                }
                                unset($arElement);
                                $showRow = (count(array_unique($arCompare)) > 1);
                            } else {
                                $bNotEmptyProp = false;
                                foreach($arSection["ITEMS"] as &$arElement)
                                {
                                    if($arElement["OFFER_DISPLAY_PROPERTIES"][$code]["VALUE"] !== NULL){
                                        $bNotEmptyProp = true;
                                        break;
                                    }
                                }
                                unset($arElement);
                                $showRow = $bNotEmptyProp;
                            }
                            if($showRow)
                                $arShowOfferProps[$code] = $arProperty;
                        }
                    }
                    ?>

                    <?if($arShowFileds || $arShowOfferFileds || $arShowProps || $arShowOfferProps):?>
                        <div class="catalog-compare__props-slider owl-carousel owl-theme" data-plugin-options='{"nav": false, "dots": false, "autoplay" : false, "autoplayTimeout" : "3000", "smartSpeed":500, "responsiveClass": true, "withSlide1": "catalog-compare__items", "rewind": true, "margin": -1, "responsive":{"0":{"items": 2},"768":{"items": 3},"992":{"items": 4},"1200":{"items": 5}}}'>
                            <?foreach($arSection["ITEMS"] as $arElement){?>
                                <div class="catalog-compare__item-props" data-id="<?=$arElement["ID"];?>">
                                    <?if($arShowFileds):?>
                                        <?foreach($arShowFileds as $code => $arProp):?>
                                            <div class="catalog-compare__prop-line">
                                                <span class="catalog-compare__prop-name mb mb--4 font_13 secondary-color"><?=GetMessage("IBLOCK_FIELD_".$code);?></span>
                                                <?if($arResult["ALL_FIELDS"][$code]){?>
                                                    <span onclick="CatalogCompareObj.MakeAjaxAction('<?=CUtil::JSEscape($arResult["ALL_FIELDS"][$code]["ACTION_LINK"])?>')" class="remove fill-grey-hover" title="<?=GetMessage("CATALOG_REMOVE_PROP")?>">
                                                        <?=TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH."/images/svg/catalog/item_icons.svg#remove_img", "remove_item", ['WIDTH' => 13,'HEIGHT' => 12]);?>
                                                    </span>
                                                <?}?>
                                                <span class="catalog-compare__prop-value font_15">
                                                    <?=$arElement["FIELDS"][$code];?>
                                                </span>
                                            </div>
                                        <?endforeach;?>
                                    <?endif;?>
                                    <?if($arShowOfferFileds):?>
                                        <?foreach($arShowOfferFileds as $code => $arProp):?>
                                            <div class="catalog-compare__prop-line">
                                                <span class="catalog-compare__prop-name mb mb--4 font_13 secondary-color"><?=GetMessage("IBLOCK_OFFER_FIELD_".$code);?></span>
                                                <?if($arResult["ALL_OFFER_FIELDS"][$code]){?>
                                                    <span onclick="CatalogCompareObj.MakeAjaxAction('<?=CUtil::JSEscape($arResult["ALL_OFFER_FIELDS"][$code]["ACTION_LINK"])?>')" class="remove fill-grey-hover" title="<?=GetMessage("CATALOG_REMOVE_PROP")?>">
                                                        <?=TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH."/images/svg/catalog/item_icons.svg#remove_img", "remove_item", ['WIDTH' => 13,'HEIGHT' => 12]);?>
                                                    </span>
                                                <?}?>
                                                <span class="catalog-compare__prop-value font_15">
                                                    <?=(is_array($arElement["OFFER_FIELDS"][$code])? implode(", ", $arElement["OFFER_FIELDS"][$code]): ($arElement["OFFER_FIELDS"][$code] ?: '&mdash;'))?>
                                                </span>
                                            </div>
                                        <?endforeach;?>
                                    <?endif;?>
                                    <?if($arShowProps):?>
                                        <?foreach($arShowProps as $code => $arProp):?>
                                            <div class="catalog-compare__prop-line">
                                                <span class="catalog-compare__prop-name mb mb--4 font_13 secondary-color"><?=$arProp["NAME"]?></span>
                                                <?if($arResult["ALL_PROPERTIES"][$code]){?>
                                                    <span onclick="CatalogCompareObj.MakeAjaxAction('<?=CUtil::JSEscape($arResult["ALL_PROPERTIES"][$code]["ACTION_LINK"])?>')" class="remove fill-grey-hover" title="<?=GetMessage("CATALOG_REMOVE_PROP")?>">
                                                        <?=TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH."/images/svg/catalog/item_icons.svg#remove_img", "remove_item", ['WIDTH' => 13,'HEIGHT' => 12]);?>
                                                    </span>
                                                <?}?>
                                                <?$currency = $arElement["PROPERTIES"]["PRICE_CURRENCY"]["VALUE"];?>
                                                <span class="catalog-compare__prop-value font_15">
                                                    <?if ($arElement["DISPLAY_PROPERTIES"][$code]["DISPLAY_VALUE"]):?>
                                                        <?=(is_array($arElement["DISPLAY_PROPERTIES"][$code]["DISPLAY_VALUE"])? implode(", ", $arElement["DISPLAY_PROPERTIES"][$code]["DISPLAY_VALUE"]): str_replace("#CURRENCY#", $currency, $arElement["DISPLAY_PROPERTIES"][$code]["DISPLAY_VALUE"]))?>
                                                    <?else:?>
                                                        <span class="">&mdash;</span>
                                                    <?endif;?>
                                                </span>
                                            </div>
                                        <?endforeach;?>
                                    <?endif;?>
                                    <?if($arShowOfferProps):?>
                                        <?foreach($arShowOfferProps as $code => $arProp):?>
                                            <div class="catalog-compare__prop-line">
                                                <span class="catalog-compare__prop-name mb mb--4 font_13 secondary-color"><?=$arProp["NAME"]?></span>
                                                <?if($arResult["ALL_OFFER_PROPERTIES"][$code]){?>
                                                    <span onclick="CatalogCompareObj.MakeAjaxAction('<?=CUtil::JSEscape($arResult["ALL_OFFER_PROPERTIES"][$code]["ACTION_LINK"])?>')" class="remove fill-grey-hover" title="<?=GetMessage("CATALOG_REMOVE_PROP")?>">
                                                        <?=TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH."/images/svg/catalog/item_icons.svg#remove_img", "remove_item", ['WIDTH' => 13,'HEIGHT' => 12]);?>
                                                    </span>
                                                <?}?>
                                                <span class="catalog-compare__prop-value font_15">
                                                    <?=(is_array($arElement["OFFER_DISPLAY_PROPERTIES"][$code]["DISPLAY_VALUE"])? implode(", ", $arElement["OFFER_DISPLAY_PROPERTIES"][$code]["DISPLAY_VALUE"]): ($arElement["OFFER_DISPLAY_PROPERTIES"][$code]["DISPLAY_VALUE"] ?: '&mdash;'))?>
                                                </span>
                                            </div>
                                        <?endforeach;?>
                                    <?endif;?>
                                    <div class="catalog-small__item bordered flexbox flexbox--row height-100">
                                        <span onclick="CatalogCompareObj.MakeAjaxAction('<?=CUtil::JSEscape($arElement['~DELETE_URL'])?>', 'Y');" class="catalog-small__remove remove fill-grey-hover" title="<?=GetMessage("CATALOG_REMOVE_PRODUCT")?>">
                                            <?=TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH."/images/svg/catalog/item_icons.svg#remove_img", "remove_item", ['WIDTH' => 13,'HEIGHT' => 12]);?>
                                        </span>
                                        <div class="catalog-small__img-wrap">
                                            <?$arImgConfig = [
                                                'TYPE' => 'catalog_small',
                                                'ADDITIONAL_IMG_CLASS' => 'catalog-small__img',
                                                //'ADDITIONAL_WRAPPER_CLASS' => ($arParams['IMG_CORNER'] == 'Y' ? 'catalog-block__item--img-corner' : ''),
                                            ];?>
                                            <?if ($arElement['FIELDS']['PREVIEW_PICTURE']) $arElement['PREVIEW_PICTURE'] = $arElement['FIELDS']['PREVIEW_PICTURE'];?>
                                            <?=TSolution\Product\Image::showImg(
                                                array_merge(
                                                    [
                                                        'ITEM' => array_merge($arElement, ['PROPERTIES' => []]),
                                                        'PARAMS' => $arParams,
                                                    ],
                                                    $arImgConfig
                                                )
                                            )?>
                                        </div>
                                        <div class="catalog-small__name">
                                            <?$name = (isset($arElement["OFFER_FIELDS"]["NAME"]) ? $arElement["OFFER_FIELDS"]["NAME"] : $arElement["NAME"]);?>
                                            <?if($arParams['SKU_DETAIL_ID'] && isset($arElement["OFFER_FIELDS"]["ID"]))
                                                $arElement["DETAIL_PAGE_URL"] .= '?oid='.$arElement["OFFER_FIELDS"]["ID"];?>
                                            <a href="<?=$arElement["DETAIL_PAGE_URL"]?>" class="dark_link switcher-title"><span class="lineclamp-3"><?=$name;?></span></a>
                                        </div>
                                    </div>
                                </div>
                            <?}
                            unset($arElement);?>
                        </div>
                    <?endif;?>
                </div>
            <?endforeach;?>
        </div>
    </div>
</div>
<script type="text/javascript">
    $(document).ready(function(){
        InitOwlSlider();

        var allSection = $('.compare-sections__item');

        allSection.each(function(index){
            var section = $(this);
            var $sliderProducts = section.find('.catalog-compare__items'),
            $sliderProps = section.find('.catalog-compare__props-slider'),
            $propsLines = $sliderProps.find(".catalog-compare__prop-line"),
            $sliderProductsItems = $sliderProducts.find(".owl-item"),
            $sliderPropsItems = $sliderProps.find(".owl-item");

            //change products slider
            $sliderProducts.on('change.owl.carousel', function(event){
                if(event.namespace && event.property.name === 'position')
                {
                    var target = event.relatedTarget.relative(event.property.value, true);

                    $sliderProductsItems.removeClass("sync");
                    $sliderProductsItems.eq(target).addClass("sync");

                    if(target != $sliderProps.find(".owl-item.sync").index())
                        $sliderProps.owlCarousel('to', target, 500, true);
                }
            });

            //change props slider
            $sliderProps.on('change.owl.carousel', function(event) {
                if (event.namespace && event.property.name === 'position')
                {
                    var target = event.relatedTarget.relative(event.property.value, true);

                    //show props title
                    $sliderPropsItems.removeClass("active-title sync");
                    $sliderProps.find(".owl-item:nth-child(" + (target + 1) + ")").addClass("active-title");
                    $sliderPropsItems.eq(target).addClass("sync");

                    if($sliderProducts.find(".owl-item.sync").index() != target)
                        $sliderProducts.owlCarousel('to', target, 500, true);
                }
            });


            tableEqualHeight($sliderProps, $sliderPropsItems);
            $(window).on('resize', function(){
                tableEqualHeight($sliderProps, $sliderPropsItems);
            });

            $propsLines.hover(
                function() {
                    var owlItemsActive = $sliderProps.find(".owl-item.active"),
                        index = $(this).index();

                    $sliderPropsItems.each(function(i, element) {
                        $(this).find(".catalog-compare__prop-line").eq(index).addClass("hover-prop");
                    });

                    owlItemsActive.each(function(i, element) {
                        // set border-left
                        if (i === 0) {
                            $(this).find(".catalog-compare__prop-line").eq(index).addClass("border-left");
                        }
                        // set border-right
                        if (i === owlItemsActive.length - 1) {
                            $(this).find(".catalog-compare__prop-line").eq(index).addClass("border-right");
                        }
                    });
                },
                function(){
                    $propsLines.removeClass("hover-prop border-left border-right");
                }
            );
        });

        stickyCompareItems();

        if($(".catalog-compare[data-delcookie]").length){
            $.removeCookie("compare_section");
        }
    })
</script>
<?if ($isAjax){
    die();
}?>
</div>
<script type="text/javascript">
    var CatalogCompareObj = new BX.Iblock.Catalog.CompareClass("bx_catalog_compare_block");
</script>
