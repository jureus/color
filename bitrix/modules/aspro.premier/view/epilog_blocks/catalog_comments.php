<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    exit;
}

$bTab = isset($tabCode) && $tabCode === 'catalog_comments';
?>
<?// reviews filter?>
<?ob_start(); ?>
<?Bitrix\Main\Composite\Engine::getInstance()->startDynamicWithID('area'); ?>
    <div class="comments-block__wrapper line-block line-block--gap line-block--gap-70">
        <div class="comments-block line-block__item flex-1">
            <?$APPLICATION->IncludeComponent(
                'bitrix:catalog.comments',
                'catalog',
                [
                    'CACHE_TYPE' => $arParams['CACHE_TYPE'],
                    'CACHE_TIME' => $arParams['CACHE_TIME'],
                    'CACHE_GROUPS' => $arParams['CACHE_GROUPS'],
                    'COMMENTS_COUNT' => ($arParams['MESSAGES_PER_PAGE'] ?: 5),
                    'ELEMENT_CODE' => '',
                    'ELEMENT_ID' => $arResult['ID'],
                    'OFFER_ID' => $templateData['CURRENT_OFFER_ID'],
                    'AVAILABLE_OFFERS' => $templateData['AVAILABLE_OFFERS'] ? implode(',', $templateData['AVAILABLE_OFFERS']) : '',
                    'XML_ID' => $templateData['XML_ID'].(isset($templateData['OFFERS_INFO']) && isset($templateData['OFFERS_INFO']['OFFERS']) && count($templateData['OFFERS_INFO']['OFFERS']) ? '%' : ''),
                    'IBLOCK_ID' => $arParams['IBLOCK_ID'],
                    'IBLOCK_TYPE' => 'aspro_max_catalog',
                    'SHOW_DEACTIVATED' => 'N',
                    'TEMPLATE_THEME' => 'blue',
                    'URL_TO_COMMENT' => '',
                    'AJAX_POST' => 'Y',
                    'WIDTH' => '',
                    'COMPONENT_TEMPLATE' => 'catalog',
                    'BLOG_USE' => 'Y',
                    'PATH_TO_SMILE' => '/bitrix/images/blog/smile/',
                    'EMAIL_NOTIFY' => $arParams['DETAIL_BLOG_EMAIL_NOTIFY'],
                    'SHOW_SPAM' => 'Y',
                    'SHOW_RATING' => 'Y',
                    'RATING_TYPE' => 'like_graphic_catalog_reviews',
                    'MAX_IMAGE_SIZE' => $arParams['MAX_IMAGE_SIZE'],
                    'MAX_IMAGE_COUNT' => $arParams['MAX_IMAGE_COUNT'] ?: 0,
                    'NO_USE_IMAGE' => $arParams['NO_USE_IMAGE'],
                    'BLOG_URL' => $arParams['BLOG_URL'],
                    'REVIEW_COMMENT_REQUIRED' => $arParams['REVIEW_COMMENT_REQUIRED'],
                    'REVIEW_FILTER_BUTTONS' => $arParams['REVIEW_FILTER_BUTTONS'],
                    'REAL_CUSTOMER_TEXT' => $arParams['REAL_CUSTOMER_TEXT'],
                ],
                false,
                ['HIDE_ICONS' => 'Y']
            ); ?>
        </div>

        <?if ($arParams['USE_REVIEW'] !== 'N'):?>
            <div class="comments-block__reviews-info catalog-detail__right-column right_reviews_info line-block__item flex-1">
                <div class="comments-block__reviews-info-inner catalog-detail__cell-block sticky-block bordered outer-rounded-x p p--24<?=$templateData['RATING'] ? '' : ' hidden'; ?>">
                    <div class="rating-wrapper flexbox flexbox--row">
                        <div class="votes_block nstar with-text">
                            <div class="item-rating rating__star-svg rating__star-svg--filled">
                                <?= TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/catalog/item_icons.svg#star-big', '', [
                                    'WIDTH' => 24,
                                    'HEIGHT' => 24,
                                ]); ?>
                            </div>
                        </div>

                        <div class="rating-value font_24">
                            <span class="count"><?=$templateData['RATING']; ?></span>
                        </div>
                    </div>

                    <button type="button" class="btn btn-default btn-transparent-bg show-comment blog-comment-action__link">
                        <?=GetMessage('ADD_REVIEW'); ?>
                    </button>
                </div>
            </div>
        <?endif; ?>
    </div>
<?Bitrix\Main\Composite\Engine::getInstance()->finishDynamicWithID('area', ''); ?>
<?php
if ($templateData['SCHEMA_ORG']) {
    $templateData['SCHEMA_ORG'] = array_merge($templateData['SCHEMA_ORG'], TSolution\Comment\Review::getArraySchema($arResult['NAME'], (int)$templateData['REVIEWS_COUNT'], (float)$templateData['RATING']));
} else {
    TSolution\Comment\Review::showMicrodata($arResult['NAME']);
}
?>
<?$html_catalog_comments = ob_get_clean(); ?>

<?$bShowComments = ($arParams['SHOW_REVIEW'] !== 'N' && trim($html_catalog_comments) && strpos($html_catalog_comments, 'error') === false); ?>

<?if ($bShowComments):?>
    <?if ($bTab):?>
        <?if (!isset($bShow_catalog_comments)):?>
            <?$bShow_catalog_comments = true; ?>
        <?else:?>
            <div class="tab-pane EXTENDED<?= !($iTab++) ? ' active' : ''; ?>" id="catalog_comments">
                <?=$html_catalog_comments; ?>
            </div>
        <?endif; ?>
    <?else:?>
        <div class="detail-block ordered-block catalog_comments EXTENDED" id="catalog_comments">
            <?TSolution\Template\Epilog\Blocks::showBlockTitle(
                title: $arParams['~T_CATALOG_COMMENTS'],
                suffix: '<span class="element-count-wrapper" aria-hidden="true">'
                            .'<span class="element-count secondary-color font_14 hidden"></span>'
                        .'</span>',
                class: 'ordered-block__title'
            ); ?>
            <?=$html_catalog_comments; ?>
        </div>
    <?endif; ?>
    <?TSolution\Extensions::init('uniform'); ?>
<?endif; ?>
