<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    exit;
}

// options from TSolution\Functions::showBlockHtml
$arOptions = $arConfig['PARAMS'];
?>
<div class="comments-offer-card bordered outer-rounded-x p p--20 mt mt--24"></div>

<!-- noindex -->
<template id="comments-offer-card">
    <div class="comments-offer-card__wrapper line-block line-block--gap line-block--gap-20 line-block--flex-wrap line-block--align-flex-start">
        <div class="comments-offer-card__image mi mi--auto no-shrinked">
            <div class="line-block line-block--gap height-100">
                <img class="image-rounded-x">
            </div>
        </div>

        <div class="comments-offer-card__text">
            <div class="comments-offer-card__title fw-500"></div>
            <div class="comments-offer-card__properties mt mt--8"></div>
        </div>

        <div class="comments-offer-card__anchor flex-1">
            <button type="button" class="btn--no-btn-appearance choise dotted ml ml--auto font_13" data-block=".sku-props--detail">
                <?= $arOptions['T_SELECT_CURRENT_OFFER']; ?>
            </button>
        </div>
    </div>
</template>
<!-- /noindex -->
