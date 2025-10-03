<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    exit;
}

global $APPLICATION;

// options from TSolution\Functions::showBlockHtml
$arOptions = $arConfig['PARAMS'];

$arItems = $arConfig['PARAMS']['ITEMS'];
?>
<div class="bottom-icons-panel swipeignore">
    <?$APPLICATION->ShowViewContent('catalog_element_buy_button');?>
    <?if ($arItems):?>
        <div class="bottom-icons-panel__content<?=count($arItems) > 5 ? '' : ' flexbox--justify-between';?>">
            <?foreach ($arItems as $arItem):?>
                <?php
                $isLink = (bool) strlen($arItem['DISPLAY_URL']);

                $itemClassList = ['bottom-icons-panel__content-link fill-theme-parent bottom-icons-panel__content-link--with-counter'];
                $itemClassList[] = $arItem['IS_SELECTED'] ? 'bottom-icons-panel__content-link--active' : 'dark_link';
                if ($arItem['PROPERTY_TYPE_VALUE']) {
                    $itemClassList[] = 'bottom-icons-panel__content-link--'.$arItem['PROPERTY_TYPE_XML_ID'];
                }
                if ($arItem['IS_BASKET']) {
                    $itemClassList[] = 'basket';
                }
                if (!$isLink) {
                    $itemClassList[] = 'btn--no-btn-appearance';
                }

                $itemClass = TSolution\Utils::implodeClasses($itemClassList);
                ?>

                <?if ($isLink):?>
                    <a href="<?=htmlspecialcharsbx($arItem['DISPLAY_URL']);?>"
                <?else:?>
                    <button type="button"
                <?endif;?>
                        class="<?=$itemClass;?>"
                        title="<?=htmlspecialcharsbx($arItem['DISPLAY_TITLE']);?>"
                        >

                    <?if ($arItem['PROPERTY_IMG_VALUE'] || $arItem['SVG_FROM_SPRITE']):?>
                        <span class="icon-block-with-counter__inner fill-theme-hover fill-theme-target<?= $arItem['IS_SHOW_TEXT'] ? ' bottom-icons-panel__content-picture-wrapper--mb-3' : '';?><?= $arItem['IS_BASKET'] ? ' js-basket-block'.(!$arItem['COUNTER_COUNT'] ? ' header-cart__inner--empty' : '') : '';?>">
                            <?if (!$arItem['PROPERTY_IMG_VALUE'] && $arItem['SVG_FROM_SPRITE']):?>
                                <?=TSolution::showSpriteIconSvg($arItem['SVG_FROM_SPRITE']['PATH'], 'wrapper cat_icons fill-use-svg-888', ['WIDTH' => $arItem['SVG_FROM_SPRITE']['WIDTH'], 'HEIGHT' => $arItem['SVG_FROM_SPRITE']['HEIGHT']]);?>
                            <?else:?>
                                <?$arImg = CFile::ResizeImageGet($arItem['PROPERTY_IMG_VALUE'], ['width' => 60, 'height' => 60], BX_RESIZE_IMAGE_PROPORTIONAL_ALT);?>
                                <?if (is_array($arImg)):?>
                                    <?if (strpos($arImg['src'], '.svg') !== false):?>
                                        <?=TSolution::showIconSvg('cat_icons light-ignore', $arImg['src']);?>
                                    <?else:?>
                                        <img class="bottom-icons-panel__content-picture lazyload" src="<?=$arImg['src'];?>" data-src="<?=$arImg['src'];?>" alt="<?=$arItem['NAME'];?>" title="<?=$arItem['NAME'];?>" />
                                    <?endif;?>
                                <?endif;?>
                            <?endif;?>
                            <?if ($arItem['IS_BASKET']):?>
                                <span class="header-cart__count bg-more-theme count<?= !$arItem['COUNTER_COUNT'] ? ' empted' : '';?>"><?=$arItem['COUNTER_COUNT'];?></span>
                            <?elseif ($arItem['IS_COUNTER']):?>
                                <span class="<?= $arItem['WRAP_COUNTER_CLASS'];?>">
                                    <span class="icon-count bg-more-theme count<?= $arItem['COUNTER_CLASS'];?>"><?=$arItem['COUNTER_COUNT'];?></span>
                                </span>
                            <?endif;?>
                        </span>
                    <?endif;?>
                    <?if ($arItem['IS_SHOW_TEXT']):?>
                        <span class="bottom-icons-panel__content-text font_10 bottom-icons-panel__content-link--display--block"><?=$arItem['NAME'];?></span>
                    <?endif;?>

                <?if ($isLink):?>
                    </a>
                <?else:?>
                    </button>
                <?endif;?>
            <?endforeach;?>
        </div>
    <?endif;?>
</div>
