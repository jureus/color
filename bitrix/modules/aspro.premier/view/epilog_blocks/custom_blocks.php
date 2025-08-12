<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    exit;
}?>


<div class="detail-block ordered-block <?= $code; ?>" id="<?= $code; ?>">
    <?TSolution\Template\Epilog\Blocks::showBlockTitle($customBlocks->items[$code]['name']); ?>
    <?= $customBlocks->items[$code]['HTML']; ?>
</div>

