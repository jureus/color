<?if(!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    exit;
}?>

<?// options from \Aspro\Functions\CAsproPremier::showBlockHtml?>
<?php
$arDefaultOptions = [
    'FONT' => 12,
];
$arOptions = array_merge($arDefaultOptions, $arConfig['PARAMS']);

$bHasCurrentItem = (isset($arOptions['VALUE']) && $arOptions['VALUE']);
?>
<div class="line-block__item sku-props__inner" <?=$arOptions['STYLE']; ?> data-id="<?=$arOptions['ID']; ?>">
    <div class="sku-props__item">
        <?if (isset($arOptions['NAME']) && $arOptions['NAME']):?>
            <div class="sku-props__title">
            <?php
            echo $arOptions['NAME'];
            if (TSolution::GetFrontParametrValue('SHOW_HINTS') !== 'N' && $arOptions['HINT']) {
                echo '<div class="hint hint--down"><span class="hint__icon rounded bg-theme-hover border-theme-hover bordered"><i>?</i></span><div class="tooltip">'.$arOptions['HINT'].'</div></div>';
            }
            echo ': <span class="sku-props__js-size">'.($bHasCurrentItem ? $arOptions['VALUE'] : '&mdash;').'</span>';
            ?>
            </div>
        <?endif; ?>
        <div class="line-block line-block--flex-wrap line-block--gap line-block--gap-6 sku-props__values ">
            <?foreach ((array) $arOptions['VALUES'] as $key => $arItem):?>
                <div class="line-block__item" <?=$arItem['STYLE']; ?>>
                    <button type="button" class="sku-props__value font_<?= $arOptions['FONT']; ?> <?= $arItem['CLASS'] === 'active' ? 'sku-props__value--active' : ''; ?>" data-onevalue="<?=$arItem['ID']; ?>" data-title="<?=$arItem['NAME']; ?>"><?=$arItem['NAME']; ?></button>
                </div>
            <?endforeach; ?>
        </div>
    </div>
</div>
