<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    exit;
}
if (empty($arResult['CATEGORIES'])) {
    return;
}
?>
<div class="search-result-wrapper white-bg mt mt--8 button-rounded-x rounded--bottom-to-992 shadow">
    <div class="search-result scrollbar p-inline p-inline--8">
        <div class="p-inline--to-992 p-inline--4">
            <div class="line-block line-block--gap line-block--gap-0 line-block--column line-block--align-normal pt pt--8">
                <?foreach ($arResult['CATEGORIES'] as $category_id => $arCategory):?>
                    <?foreach ($arCategory['ITEMS'] as $i => $arItem):?>
                        <?if ($category_id !== 'all'):?>
                            <?if ($arItem['MODULE_ID'] === 'iblock' && $arItem['ITEM_ID']):?>
                                <?if (strpos($arItem['ITEM_ID'], 'S') === false):?>
                                    <?if (isset($arResult['ELEMENTS'][$arItem['ITEM_ID']])):?>
                                        <?$arElement = $arResult['ELEMENTS'][$arItem['ITEM_ID']];?>
                                        <div class="line-block__item">
                                            <a class="bx_item_block search-result__item rounded-x dark_link  button-rounded-x pt pt--8 pb pb--8 p-inline p-inline--12 d-block" href="<?=$arItem['URL'];?>">
                                                <span class="line-block line-block--gap line-block--gap-16">
                                                    <?if (isset($arElement['PICTURE']) && is_array($arElement['PICTURE'])):?>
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
                                    <?endif;?>
                                <?else:?>
                                    <?$sectionId = str_replace('S', '', $arItem['ITEM_ID']);?>
                                    <?if (isset($arResult['SECTIONS'][$sectionId])):?>
                                        <?$arSection = $arResult['SECTIONS'][$sectionId];?>
                                        <div class="line-block__item">
                                            <a class="bx_item_block search-result__item rounded-x dark_link  button-rounded-x pt pt--8 pb pb--8 pl pl--16 pr pr--16 d-block" href="<?=$arItem['URL'];?>">
                                                <span class="line-block line-block--gap line-block--gap-16">
                                                    <?if (is_array($arSection['PICTURE'])):?>
                                                        <span class="line-block__item no-shrinked">
                                                            <span class="search-result__item-image image-rounded-x line-block line-block--gap line-block--justify-center">
                                                                <img class="img-responsive" src="<?=$arSection['PICTURE']['src'];?>"/>
                                                            </span>
                                                        </span>
                                                    <?endif;?>
                                                    <span class="line-block__item">
                                                        <span class="search-result__item-text"<?=(isset($arItem['RAW_NAME']) ? ' data-raw="'.htmlspecialcharsbx(strip_tags($arItem['RAW_NAME'])).'"' : '')?>>
                                                            <span><?=html_entity_decode($arItem['NAME']);?></span>
                                                            <?if ($arItem['PARENT']):?>
                                                                <div class="item-parent font_13"><?=$arItem['PARENT'];?></div>
                                                            <?endif;?>
                                                        </span>
                                                    </span>
                                                </span>
                                            </a>
                                        </div>
                                    <?endif;?>
                                <?endif;?>
                            <?elseif ($arItem['TYPE'] !== 'all'):?>
                                <div class="line-block__item">
                                    <a class="bx_item_block search-result__item rounded-x dark_link  button-rounded-x pt pt--8 pb pb--8 pl pl--16 pr pr--16 d-block" href="<?=$arItem['URL'];?>">
                                        <span class="line-block line-block--gap line-block--gap-16">
                                            <span class="line-block__item">
                                                <span class="search-result__item-text">
                                                    <span><?=html_entity_decode($arItem['NAME']);?></span>
                                                    <?if ($arItem['PARENT']):?>
                                                        <div class="item-parent font_13"><?=$arItem['PARENT'];?></div>
                                                    <?endif;?>
                                                </span>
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
    </div>

    <?if (isset($arResult["CATEGORIES"]['all']) ):?>
        <div class="search-result search-result--all pt pt--20 pb pb--8 p-inline p-inline--8">
            <div class="p-inline--to-992 p-inline--4">
                <?foreach ($arResult["CATEGORIES"]['all']["ITEMS"] as $i => $arItem):?>
                    <div class="p-inline p-inline--12 pb pb--12">
                        <a class="all_result_title btn btn-default btn-transparent-bg" href="<?=$arItem["URL"]?>">
                            <?=$arItem["NAME"]?>
                        </a>
                    </div>
                <?endforeach;?>
            </div>
        </div>
    <?endif;?>
</div>
