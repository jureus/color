<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    exit;
}
if (empty($arResult['CATEGORIES'])) {
    return;
}

$bMaxwidthTheme = $arParams['MAXWIDTH_THEME'] !== 'N';
?>
<div class="search-result-wrapper black-bg-black mt mt--16">
    <div class="search-result search-result--offset scrollbar">
        <div class="line-block line-block--gap line-block--gap-0 line-block--column line-block--align-normal pb pb--12 pb--conditional pt--conditional">
            <?foreach ($arResult['CATEGORIES'] as $category_id => $arCategory):?>
                <?php
                if ($category_id === 'all') {
                    continue;
                }
                ?>
                <?foreach ($arCategory['ITEMS'] as $i => $arItem):?>
                    <?if (isset($arResult['ELEMENTS'][$arItem['ITEM_ID']])):?>
                        <?$arElement = $arResult['ELEMENTS'][$arItem['ITEM_ID']];?>
                        <div class="line-block__item">
                            <a class="search-result__item dark_link button-rounded-x d-block p-block p-block--8 p-inline p-inline--12" href="<?=$arItem['URL'];?>" tabindex="0">
                                <span class="line-block line-block--gap line-block--gap-16">
                                    <?if ($arElement['PICTURE']['src'] ?? false):?>
                                        <span class="line-block__item no-shrinked">
                                            <span class="search-result__item-image image-rounded-x line-block line-block--gap line-block--justify-center">
                                                <img class="img-responsive" src="<?=$arElement['PICTURE']['src'];?>"/>
                                            </span>
                                        </span>
                                    <?endif;?>
                                    <span class="line-block__item">
                                        <span class="search-result__item-text"<?=(isset($arItem['RAW_NAME']) ? ' data-raw="'.htmlspecialcharsbx(strip_tags($arItem['RAW_NAME'])).'"' : '')?>>
                                            <span><?=html_entity_decode($arItem['NAME']);?></span>
                                            <?if (is_array($arElement)):?>
                                                <?php
                                                (new TSolution\Product\Prices(
                                                    $arElement,
                                                    array_merge($arParams, ['SHOW_POPUP_PRICE' => 'N']),
                                                    [
                                                        'WRAPPER_CLASS' => 'title-search-price',
                                                        'PRICE_FONT' => 13,
                                                        'PRICEOLD_FONT' => 12,
                                                        'SHOW_SCHEMA' => false,
                                                        'SHOW_TABLE' => false,
                                                    ]
                                                ))->show();
                                                ?>
                                            <?elseif ($arItem['PARENT']):?>
                                                <div class="item-parent font_13"><?=$arItem['PARENT'];?></div>
                                            <?endif;?>
                                        </span>
                                    </span>
                                </span>
                            </a>
                        </div>
                    <?else:?>
                        <?if ($arItem['MODULE_ID']):?>
                            <div class="line-block__item">
                                <a class="search-result__item dark_link button-rounded-x d-block p-block p-block--8 p-inline p-inline--16" href="<?=$arItem['URL'];?>" tabindex="0">
                                    <span class="line-block line-block--gap line-block--gap-16">
                                        <span class="line-block__item no-shrinked">
                                            <span class="search-result__item-image image-rounded-x line-block line-block--gap line-block--justify-center">
                                                <img class="img-responsive" src="<?=SITE_TEMPLATE_PATH;?>/images/svg/search_sm.svg"/>
                                            </span>
                                        </span>
                                        <span class="line-block__item">
                                            <span class="search-result__item-text"<?=(isset($arItem['RAW_NAME']) ? ' data-raw="'.htmlspecialcharsbx(strip_tags($arItem['RAW_NAME'])).'"' : '')?>><?=html_entity_decode($arItem['NAME']);?></span>
                                        </span>
                                    </span>
                                </a>
                            </div>
                        <?endif;?>
                    <?endif;?>
                <?endforeach;?>
            <?endforeach;?>
        </div>
    </div>

    <?if (isset($arResult["CATEGORIES"]['all']) ):?>
        <div class="search-result search-result--all pt pt--24">
            <?foreach ($arResult["CATEGORIES"]['all']["ITEMS"] as $i => $arItem):?>
                <div class="p-inline p-inline--12">
                    <a class="all_result_title btn btn-default btn-transparent-bg" href="<?=$arItem["URL"]?>">
                        <?=$arItem["NAME"]?>
                    </a>
                </div>
            <?endforeach;?>
        </div>
    <?endif;?>
</div>
