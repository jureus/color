<?php

if (!include_once($_SERVER['DOCUMENT_ROOT'].SITE_TEMPLATE_PATH.'/vendor/php/solution.php')) {
    throw new Exception("Solution module required");
}

$arOptions = $arConfig['PARAMS'];
?>
<div class="p-inline p-inline--20 pb pb--16">
    <div class="line-block line-block--gap">
        <div class="link-opacity-color font_16 fw-500">
            <?=$arOptions['TITLE'];?>
        </div>

        <div class="line-block line-block--gap line-block--align-flex-end line-block--justify-end flex-1">
            <button type="button" class="btn--no-btn-appearance btn--no-ripple _close" title="<?=$arOptions['BUTTON_CLOSE_TITLE'];?>">
                <?=TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/header_icons.svg#close-14-14', 'wrapper fill-grey-hover', [
                    'WIDTH' => 14,
                    'HEIGHT' => 14,
                ]);?>
            </button>
        </div>
    </div>
</div>

<?if ($arOptions['FILTER_NAME']):?>
    <div class="scrollbar">
        <div class="xpopover-content">
            <?php
            $config = [
                'FILE' => 'detail_linked_goods.php',
                'COMPONENT_TEMPLATE' => 'catalog_list_simple',
                'PARAMS' => [
                    'ACTION_VARIABLE' => 'STORY',
                    'AJAX' => 'N',
                    'DISPLAY_BOTTOM_PAGER' => 'N',
                    'ELEMENT_SORT_FIELD' => $arOptions['SORT'],
                    'ELEMENT_SORT_ORDER' => $arOptions['ORDER'],
                    'FILTER_NAME' => $arOptions['FILTER_NAME'],
                    'LINKED_CATALOG_COUNT' => $arOptions['COUNT'],
                    'NO_USE_SHCEMA_ORG' => 'Y',
                    'POPUP_PRICE_STICKY' => 'Y',
                    'TYPE_SKU' => 'TYPE_2',
                ],
            ];

            TSolution\Functions::showBlockHtml($config);
            ?>
        </div>
    </div>
<?endif;?>
