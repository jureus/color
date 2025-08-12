<?php

if (!include_once ($_SERVER['DOCUMENT_ROOT'].SITE_TEMPLATE_PATH.'/vendor/php/solution.php')) {
    throw new SystemException('Error include solution constants');
}

$blockOptions = TSolution\Mainpage\Factory::create()->getThemeBlockOptions('NEWS');
$blockTemplateOptions = $blockOptions['TEMPLATE']['LIST'][$blockOptions['TEMPLATE']['VALUE']];

$bShowMore = $blockTemplateOptions['ADDITIONAL_OPTIONS']['LINES_COUNT']['VALUE'] === 'SHOW_MORE';
$linesCount = $bShowMore ? 1 : (intval($blockTemplateOptions['ADDITIONAL_OPTIONS']['LINES_COUNT']['VALUE']) ?: 1);
$elementsCount = $blockTemplateOptions['ADDITIONAL_OPTIONS']['ELEMENTS_COUNT']['VALUE'];
?>

<?$APPLICATION->IncludeComponent(
    'bitrix:news.list',
    'news-list-simple',
    [
        'IBLOCK_TYPE' => 'aspro_premier_content',
        'IBLOCK_ID' => '18',
        'NEWS_COUNT' => $linesCount * $elementsCount,
        'SORT_BY1' => 'ACTIVE_FROM',
        'SORT_ORDER1' => 'DESC',
        'SORT_BY2' => 'SORT',
        'SORT_ORDER2' => 'ASC',
        'FILTER_NAME' => 'arFrontFilter',
        'FIELD_CODE' => [
            0 => 'NAME',
            1 => 'PREVIEW_TEXT',
            2 => 'PREVIEW_PICTURE',
            3 => 'ACTIVE_FROM',
            4 => '',
        ],
        'PROPERTY_CODE' => [
            0 => 'VIDEO_IFRAME',
            1 => 'VIDEO',
            2 => 'REDIRECT',
            3 => 'PERIOD',
            4 => 'SALE_NUMBER',
            5 => '',
        ],
        'CHECK_DATES' => 'Y',
        'SHOW_SECTION' => 'N',
        'DETAIL_URL' => '',
        'AJAX_MODE' => 'N',
        'AJAX_OPTION_JUMP' => 'N',
        'AJAX_OPTION_STYLE' => 'Y',
        'AJAX_OPTION_HISTORY' => 'N',
        'CACHE_TYPE' => 'A',
        'CACHE_TIME' => '3600000',
        'CACHE_FILTER' => 'Y',
        'CACHE_GROUPS' => 'N',
        'PREVIEW_TRUNCATE_LEN' => '',
        'ACTIVE_DATE_FORMAT' => 'j F Y',
        'SET_TITLE' => 'N',
        'SET_STATUS_404' => 'N',
        'INCLUDE_IBLOCK_INTO_CHAIN' => 'N',
        'ADD_SECTIONS_CHAIN' => 'N',
        'HIDE_LINK_WHEN_NO_DETAIL' => 'N',
        'PARENT_SECTION' => '',
        'PARENT_SECTION_CODE' => '',
        'INCLUDE_SUBSECTIONS' => 'N',
        'PAGER_TEMPLATE' => 'ajax',
        'DISPLAY_TOP_PAGER' => 'N',
        'DISPLAY_BOTTOM_PAGER' => 'Y',
        'PAGER_TITLE' => '',
        'PAGER_SHOW_ALWAYS' => 'N',
        'PAGER_DESC_NUMBERING' => 'N',
        'PAGER_DESC_NUMBERING_CACHE_TIME' => '3600000',
        'PAGER_SHOW_ALL' => 'N',
        'AJAX_OPTION_ADDITIONAL' => '',
        'SET_BROWSER_TITLE' => 'N',
        'SET_META_KEYWORDS' => 'N',
        'SET_META_DESCRIPTION' => 'N',
        'TITLE' => 'Новости',
        'RIGHT_TITLE' => 'Все новости',
        'RIGHT_LINK' => 'company/news/',
        'COMPONENT_TEMPLATE' => 'news-list',
        'SET_LAST_MODIFIED' => 'N',
        'STRICT_SECTION_CHECK' => 'N',
        'SHOW_DETAIL_LINK' => 'Y',
        'PAGER_BASE_LINK_ENABLE' => 'N',
        'SHOW_404' => 'N',
        'MESSAGE_404' => '',
        'SHOW_DATE' => 'Y',
        'SHOW_PREVIEW' => false,
        'SHOW_PREVIEW_TEXT' => 'Y',
        'SHOW_SECTION_NAME' => 'Y',
        'ELEMENTS_IN_ROW' => 'FROM_THEME',
        'BORDERED' => 'FROM_THEME',
        'FON' => 'FROM_THEME',
        'SHOW_TITLE_IN_BLOCK' => 'FROM_THEME',
        'TITLE_POSITION' => 'FROM_THEME',
        'CHECK_REQUEST_BLOCK' => TSolution::checkRequestBlock('news'),
        'IS_AJAX' => TSolution::checkAjaxRequest(),
        'COMPOSITE_FRAME_MODE' => 'A',
        'COMPOSITE_FRAME_TYPE' => 'AUTO',
        'MAXWIDTH_WRAP' => 'Y',
        'THEME' => [
            'BORDERED' => $blockTemplateOptions['ADDITIONAL_OPTIONS']['BORDERED']['VALUE'],
            'FON' => $blockTemplateOptions['ADDITIONAL_OPTIONS']['FON']['VALUE'],
            'ELEMENTS_IN_ROW' => $blockTemplateOptions['ADDITIONAL_OPTIONS']['ELEMENTS_COUNT']['VALUE'],
            'SHOW_TITLE_IN_BLOCK' => $blockOptions['INDEX_BLOCK_OPTIONS']['BOTTOM']['SHOW_TITLE']['VALUE'],
            'TITLE_POSITION' => $blockOptions['INDEX_BLOCK_OPTIONS']['BOTTOM']['TITLE_POSITION']['VALUE'],
            'SHOW_MORE' => $bShowMore,
        ],
    ],
    false
); ?>
