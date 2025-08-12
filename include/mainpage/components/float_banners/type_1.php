<?php

if (!include_once ($_SERVER['DOCUMENT_ROOT'].SITE_TEMPLATE_PATH.'/vendor/php/solution.php')) {
    throw new SystemException('Error include solution constants');
}

$blockOptions = TSolution\Mainpage\Factory::create()->getThemeBlockOptions('FLOAT_BANNERS');
$blockTemplateOptions = $blockOptions['TEMPLATE']['LIST'][$blockOptions['TEMPLATE']['VALUE']];

$bShowAll = $blockTemplateOptions['ADDITIONAL_OPTIONS']['LINES_COUNT']['VALUE'] === 'ALL';
$linesCount = $bShowAll ? 9999 : (intval($blockTemplateOptions['ADDITIONAL_OPTIONS']['LINES_COUNT']['VALUE']) ?: 1);
$elementsCount = $blockTemplateOptions['ADDITIONAL_OPTIONS']['ELEMENTS_COUNT']['VALUE'];
?>

<?$APPLICATION->IncludeComponent(
    'aspro:com.banners.premier',
    'banners-fon',
    [
        'IBLOCK_TYPE' => 'aspro_premier_adv',
        'IBLOCK_ID' => '35',
        'NEWS_COUNT' => $linesCount * $elementsCount,
        'TYPE_BANNERS_IBLOCK_ID' => '31',
        'SET_BANNER_FROM_TYPE' => 'N',
        'BANNER_TYPE_THEME' => 'BANNER_IMG_TYPE4',
        'SORT_BY1' => 'SORT',
        'SORT_ORDER1' => 'ASC',
        'SORT_BY2' => 'ID',
        'SORT_ORDER2' => 'ASC',
        'FILTER_NAME' => '',
        'FIELD_CODE' => [
            0 => 'NAME',
            1 => 'PREVIEW_TEXT',
            2 => 'PREVIEW_PICTURE',
            3 => 'DETAIL_PICTURE',
            4 => '',
        ],
        'PROPERTY_CODE' => [
            0 => 'URL',
            1 => 'BANNERS_TAGS',
            2 => 'TOP_TEXT',
            3 => '',
        ],
        'CHECK_DATES' => 'Y',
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
        'ACTIVE_DATE_FORMAT' => 'd.m.Y',
        'SET_TITLE' => 'N',
        'SET_STATUS_404' => 'N',
        'INCLUDE_IBLOCK_INTO_CHAIN' => 'N',
        'ADD_SECTIONS_CHAIN' => 'N',
        'HIDE_LINK_WHEN_NO_DETAIL' => 'N',
        'PARENT_SECTION' => '',
        'PARENT_SECTION_CODE' => '',
        'INCLUDE_SUBSECTIONS' => 'N',
        'PAGER_TEMPLATE' => '.default',
        'DISPLAY_TOP_PAGER' => 'N',
        'DISPLAY_BOTTOM_PAGER' => 'N',
        'PAGER_TITLE' => 'Новости',
        'PAGER_SHOW_ALWAYS' => 'N',
        'PAGER_DESC_NUMBERING' => 'N',
        'PAGER_DESC_NUMBERING_CACHE_TIME' => '3600000',
        'PAGER_SHOW_ALL' => 'N',
        'AJAX_OPTION_ADDITIONAL' => '',
        'COMPONENT_TEMPLATE' => 'banners-fon',
        'WIDE' => 'FROM_THEME',
        'MOBILE_SCROLLED' => true,
        'MAXWIDTH_WRAP' => true,
        'ITEMS_OFFSET' => 'FROM_THEME',
        'ELEMENTS_ROW' => 'FROM_THEME',
        'LINES_COUNT' => 'FROM_THEME',
        'TEXT_POSITION' => 'FROM_THEME',
        'TAGS_POSITION' => 'FROM_THEME',
        'TEXT_CENTER' => 'Y',
        'SHORT_BLOCK' => 'FROM_THEME',
        'CODE_BLOCK' => 'FLOAT_BANNERS',
        'SET_BROWSER_TITLE' => 'N',
        'SET_META_KEYWORDS' => 'N',
        'SET_META_DESCRIPTION' => 'N',
        'SET_LAST_MODIFIED' => 'N',
        'STRICT_SECTION_CHECK' => 'N',
        'PAGER_BASE_LINK_ENABLE' => 'N',
        'SHOW_404' => 'N',
        'MESSAGE_404' => '',
        'THEME' => [
            'TAGS_POSITION' => $blockTemplateOptions['ADDITIONAL_OPTIONS']['TAGS_POSITION']['VALUE'] ?? null,
        ],
        'HORIZONTAL_VIEW' => 'N',
    ],
    false
); ?>
