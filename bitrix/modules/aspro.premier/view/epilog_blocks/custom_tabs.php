<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    exit;
}

?>

<?if (isset($tabCode) && $customBlocks->items[$tabCode]):?>
    <?if (!isset(${'bShow_'.$tabCode})):?>
        <?${'bShow_'.$tabCode} = true; ?>
    <?else:?>
        <div class="tab-pane<?= !($iTab++) ? ' active' : ''; ?>" id="<?=$tabCode; ?>">
            <?=$customBlocks->items[$tabCode]['HTML']; ?>
        </div>
    <?endif; ?>
<?elseif ($customBlocks->items[$code]):?>
    <div class="detail-block ordered-block <?= $code; ?>" id="<?= $code; ?>">
        <?TSolution\Template\Epilog\Blocks::showBlockTitle($customBlocks->items[$code]['name']); ?>
        <?= $customBlocks->items[$code]['HTML']; ?>
    </div>
<?endif; ?>
