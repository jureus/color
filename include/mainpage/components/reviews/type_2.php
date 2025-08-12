<?php
use Bitrix\Main\SystemException;

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    include_once '../../../../ajax/const.php';
    require $_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/prolog_before.php';
}

if (!include_once ($_SERVER['DOCUMENT_ROOT'].SITE_TEMPLATE_PATH.'/vendor/php/solution.php')) {
    throw new SystemException('Error include solution constants');
}

$mainpage = TSolution\Mainpage\Factory::create();
$indexType = $mainpage->getIndexType();
$block = $mainpage->getBlockName('REVIEWS');
$viewType = TSolution::getFrontParametrValue("{$indexType}_{$block}_TEMPLATE") ?: 'type_1';

$bShowTitle = TSolution::getFrontParametrValue("SHOW_TITLE_{$block}_{$indexType}");
$titlePosition = TSolution::getFrontParametrValue("TITLE_POSITION_{$block}_{$indexType}");

$bBoredered = TSolution::getFrontParametrValue("{$indexType}_{$block}_BORDERED_{$viewType}");
$bFon = TSolution::getFrontParametrValue("{$indexType}_{$block}_FON_{$viewType}");
$elementsCount = intval(TSolution::getFrontParametrValue("{$indexType}_{$block}_ELEMENTS_COUNT_{$viewType}"));
?>

<?$APPLICATION->IncludeComponent(
    'bitrix:news.list',
    'reviews-list',
    [
        'IBLOCK_TYPE' => 'aspro_premier_content',
        'IBLOCK_ID' => '7',
        'NEWS_COUNT' => '5',
        'SORT_BY1' => 'SORT',
        'SORT_ORDER1' => 'ASC',
        'SORT_BY2' => 'ID',
        'SORT_ORDER2' => 'DESC',
        'FILTER_NAME' => 'arRegionLinkFront',
        'FIELD_CODE' => [
            0 => 'NAME',
            1 => 'PREVIEW_TEXT',
            2 => 'PREVIEW_PICTURE',
            3 => 'DETAIL_PICTURE',
            4 => '',
        ],
        'PROPERTY_CODE' => [
            0 => 'RATING',
            1 => 'POST',
            2 => '',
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
        'DISPLAY_BOTTOM_PAGER' => 'N',
        'PAGER_TITLE' => '',
        'PAGER_SHOW_ALWAYS' => 'N',
        'PAGER_DESC_NUMBERING' => 'N',
        'PAGER_DESC_NUMBERING_CACHE_TIME' => '3600000',
        'PAGER_SHOW_ALL' => 'N',
        'AJAX_OPTION_ADDITIONAL' => '',
        'SET_BROWSER_TITLE' => 'N',
        'SET_META_KEYWORDS' => 'N',
        'SET_META_DESCRIPTION' => 'N',
        'TITLE' => 'Отзывы',
        'RIGHT_TITLE' => 'Все отзывы',
        'RIGHT_LINK' => 'company/reviews/',
        'COMPONENT_TEMPLATE' => 'reviews-list',
        'SET_LAST_MODIFIED' => 'N',
        'STRICT_SECTION_CHECK' => 'N',
        'SHOW_DETAIL_LINK' => 'Y',
        'PAGER_BASE_LINK_ENABLE' => 'N',
        'SHOW_404' => 'N',
        'MESSAGE_404' => '',
        'SHOW_DATE' => 'N',
        'VIEW_TYPE' => 'type_2',
        'SHOW_TITLE_IN_BLOCK' => 'FROM_THEME',
        'TITLE_POSITION' => 'FROM_THEME',
        'ELEMENTS_IN_ROW' => 'FROM_THEME',
        'BORDERED' => 'FROM_THEME',
        'FON' => 'FROM_THEME',
        'SHOW_PREVIEW_TEXT' => 'Y',
        'COMPOSITE_FRAME_MODE' => 'A',
        'COMPOSITE_FRAME_TYPE' => 'AUTO',
        'THEME' => [
            'SHOW_TITLE_IN_BLOCK' => $bShowTitle,
            'TITLE_POSITION' => $titlePosition,
            'ELEMENTS_IN_ROW' => $elementsCount,
            'BORDERED' => $bBoredered,
            'FON' => $bFon,
            'VIEW_TYPE' => $viewType,
        ],
        'SUBTITLE' => '',
    ],
    false
);?>
