<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    exit;
}

$this->setFrameMode(true);

// get element
$arItemFilter = TSolution::GetCurrentElementFilter($arResult['VARIABLES'], $arParams);

global $APPLICATION;
$APPLICATION->SetAdditionalCSS(SITE_TEMPLATE_PATH.'/css/animation/animate.min.css');
$APPLICATION->AddHeadScript(SITE_TEMPLATE_PATH.'/js/jquery.history.js');

$bShowLeftBlock = (TSolution::getFrontParametrValue('LEFT_BLOCK_NEWS_DETAIL') === 'Y' && !defined('ERROR_404'));
$APPLICATION->SetPageProperty('MENU', $bShowLeftBlock ? 'Y' : 'N');

// cart
$bOrderViewBasket = TSolution::getFrontParametrValue('ORDER_VIEW') === 'Y';

$arElement = TSolution\Cache::CIblockElement_GetList(
    [
        'CACHE' => [
            'TAG' => TSolution\Cache::GetIBlockCacheTag($arParams['IBLOCK_ID']),
            'MULTI' => 'N',
        ],
    ],
    TSolution::makeElementFilterInRegion($arItemFilter),
    false,
    false,
    ['ID', 'IBLOCK_SECTION_ID']
);

// bug fix bitrix for search element
if ($arElement) {
    $strict_check = $arParams['DETAIL_STRICT_SECTION_CHECK'] === 'Y';
    if (!CIBlockFindTools::checkElement($arParams['IBLOCK_ID'], $arResult['VARIABLES'], $strict_check)) {
        $arElement = [];
    }
}
?>
<?if (!$arElement && $arParams['SET_STATUS_404'] !== 'Y'):?>
    <div class="alert alert-warning"><?=GetMessage('ELEMENT_NOTFOUND');?></div>
<?elseif (!$arElement && $arParams['SET_STATUS_404'] === 'Y'):?>
    <?TSolution::goto404Page();?>
<?else:?>
    <?TSolution::CheckComponentTemplatePageBlocksParams($arParams, __DIR__);?>

    <?$this->SetViewTarget('more_text_title');?>
        <?if ($arParams['USE_SHARE'] === 'Y' && $arElement):?>
            <?TSolution\Functions::showHeadingIcons([
                'CONTENT' => TSolution\Functions::showShareBlock(
                    [
                        'INNER_CLASS' => 'item-action__inner item-action__inner--sm',
                        'CLASS' => 'top',
                        'RETURN' => true,
                    ]
                )]);?>
        <?endif;?>
        <?if ($arParams['USE_RSS'] !== 'N'):?>
            <?TSolution\Functions::showHeadingIcons([
                'CONTENT' => TSolution\Functions::ShowRSSIcon([
                    'INNER_CLASS' => 'item-action__inner item-action__inner--sm',
                    'URL' => $arResult['FOLDER'].$arResult['URL_TEMPLATES']['rss'],
                    'RETURN' => true,
                ])
            ]);?>
        <?endif;?>
    <?$this->endViewTarget();?>

    <?$this->__component->__template->SetViewTarget('under_sidebar_content');?>
        <?if ($arSideInfo['SECTIONS']):?>
            <?TSolution\Functions::showBlockHtml([
                'FILE' => '/menu/blog_side.php',
                'PARAMS' => [
                    'SECTIONS' => $arSideInfo['SECTIONS'],
                    'ALL_ARTICLES_ITEM' => [
                        'TEXT' => GetMessage('ALL_ARTICLES'),
                        'LINK' => $arParams['SEF_FOLDER'],
                        'CURRENT' => 'Y',
                        'ELEMENT_COUNT' => $allElementCount,
                    ],
                ],
            ]);?>
        <?endif;?>

        <?TSolution\Functions::showBlockHtml([
            'FILE' => '/menu/blog_side_subscribe.php',
            'PARAMS' => [
                'DOP_CLASS' => 'font_weight--500 color_dark font_normal switcher-title',
            ],
        ]);?>
    <?$this->__component->__template->EndViewTarget();?>

    <?TSolution::AddMeta([
        'og:description' => $arElement['PREVIEW_TEXT'],
        'og:image' => (($arElement['PREVIEW_PICTURE'] || $arElement['DETAIL_PICTURE']) ? CFile::GetPath($arElement['PREVIEW_PICTURE'] ? $arElement['PREVIEW_PICTURE'] : $arElement['DETAIL_PICTURE']) : false),
    ]);?>
    <div class="detail detail-maxwidth <?= $templateName = $component->{'__template'}->{'__name'};?>" itemscope itemtype="http://schema.org/NewsArticle">
        <?php
        // grupper
        $arParams['GRUPPER_PROPS'] = TSolution::getFrontParametrValue('GRUPPER_PROPS');

        // element
        $sViewElementTemplate = ($arParams['ELEMENT_TYPE_VIEW'] == 'FROM_MODULE' ? TSolution::getFrontParametrValue('SERVICES_PAGE_DETAIL') : $arParams['ELEMENT_TYPE_VIEW']);
        @include_once 'page_blocks/'.$sViewElementTemplate.'.php';

        if ($arElement['IBLOCK_SECTION_ID']) {
            $arSection = TSolution\Cache::CIBlockSection_GetList(['CACHE' => ['TAG' => TSolution\Cache::GetIBlockCacheTag($arElement['IBLOCK_ID']), 'MULTI' => 'N']], ['ID' => $arElement['IBLOCK_SECTION_ID'], 'ACTIVE' => 'Y'], false, ['ID', 'NAME', 'SECTION_PAGE_URL']);
        }
        ?>
        <div class="bottom-links-block">
            <?// back url?>
            <?TSolution\Functions::showBackUrl([
                'URL' => ((isset($arSection) && $arSection) ? $arSection['SECTION_PAGE_URL'] : $arResult['FOLDER'].$arResult['URL_TEMPLATES']['news']),
                'TEXT' => ($arParams['T_PREV_LINK'] ? $arParams['T_PREV_LINK'] : GetMessage('BACK_LINK')),
            ]);?>
        </div>
    </div>
    <?php
    if (is_array($arElement['IBLOCK_SECTION_ID']) && count($arElement['IBLOCK_SECTION_ID']) > 1) {
        TSolution::CheckAdditionalChainInMultiLevel($arResult, $arParams, $arElement);
    }
    ?>
<?endif;?>
