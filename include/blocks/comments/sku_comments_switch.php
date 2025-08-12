<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true ) die();

//options from TSolution\Functions::showBlockHtml
$arOptions = $arConfig['PARAMS'];
?>
<div class="comments-block__offer-filter flexbox<?=$arOptions['HIDE_BLOCK'] ? ' hidden' : '';?>">
    <div class="comments-offer-filter flexbox--align-self-start p p--2 button-rounded-x">
        <div class="line-block line-block--gap line-block--gap-0 line-block--column-to-375">
            <input form="review-sort-form" type="hidden" name="OFFER_ID" value="<?=$arConfig['OID'];?>">
            <label class="comments-offer-filter__button btn relative">
                <input form="review-sort-form"
                    class="review-sort-form__input comments-offer-filter__button-input absolute visibility-hidden"
                    type="radio"
                    name="reviewsVariantMode"
                    value="all"
                    <?=$arOptions['SHOW_ALL_OFFERS'] ? 'checked' : '';?>
                >
                <?=$arConfig['LANG']['T_OFFERS_FILTER_ALL'];?>
            </label>

            <label class="comments-offer-filter__button comments-offer-filter__button--countable btn relative"
                data-count='<?=$arConfig['DATA_COUNT'];?>'
                data-suffix="<?=$arConfig['OFFER_COUNT'];?>"
            >
                <input form="review-sort-form"
                    class="review-sort-form__input comments-offer-filter__button-input comments-offer-filter__button-input--current absolute visibility-hidden"
                    type="radio"
                    name="reviewsVariantMode"
                    value="offer"
                    <?=!$arOptions['SHOW_ALL_OFFERS'] ? 'checked' : '';?>
                    <?=!$arConfig['OFFER_COUNT'] ? 'disabled' : '';?>
                >
                <?=$arConfig['LANG']['T_OFFERS_FILTER_CURRENT_OFFER'];?>
            </label>
        </div>
    </div>

    <?TSolution\Functions::showBlockHtml([
        'FILE' => 'comments/sku_in_comments.php',
        'PARAMS' => [
            'T_SELECT_CURRENT_OFFER' => $arConfig['LANG']['T_SELECT_CURRENT_OFFER'],
        ]
    ]);?>
</div>
