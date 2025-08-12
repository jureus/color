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
$block = $mainpage->getBlockName('BRANDS');
$viewType = TSolution::getFrontParametrValue("{$indexType}_{$block}_TEMPLATE") ?: 'type_1';

$bShowTitle = TSolution::getFrontParametrValue("SHOW_TITLE_{$block}_{$indexType}");
$titlePosition = TSolution::getFrontParametrValue("TITLE_POSITION_{$block}_{$indexType}");

$bBordered = TSolution::getFrontParametrValue("{$indexType}_{$block}_BORDERED_{$viewType}");
$bFon = TSolution::getFrontParametrValue("{$indexType}_{$block}_FON_{$viewType}");

$bShowMore = TSolution::getFrontParametrValue("{$indexType}_{$block}_LINES_COUNT_{$viewType}") === 'SHOW_MORE';
$elementsCount = intval(TSolution::getFrontParametrValue("{$indexType}_{$block}_ELEMENTS_COUNT_{$viewType}"));
$linesCount = $bShowMore ? 1 : (intval(TSolution::getFrontParametrValue("{$indexType}_{$block}_LINES_COUNT_{$viewType}")) ?: 1);
?>

<?$APPLICATION->IncludeComponent(
    'bitrix:news.list',
    'brands-list-big-img',
    [
        'IBLOCK_TYPE' => 'aspro_premier_content',
        'IBLOCK_ID' => '12',
        'NEWS_COUNT' => $linesCount * $elementsCount,
        'SORT_BY1' => 'SORT',
        'SORT_ORDER1' => 'ASC',
        'SORT_BY2' => 'ACTIVE_FROM',
        'SORT_ORDER2' => 'DESC',
        'FILTER_NAME' => 'arRegionLinkFront',
        'FIELD_CODE' => [
            0 => 'PREVIEW_PICTURE',
            1 => '',
        ],
        'PROPERTY_CODE' => [
            0 => '',
            1 => 'BG_IMAGE',
            2 => '',
        ],
        'CHECK_DATES' => 'Y',
        'DETAIL_URL' => '',
        'AJAX_MODE' => 'N',
        'AJAX_OPTION_JUMP' => 'N',
        'AJAX_OPTION_STYLE' => 'Y',
        'AJAX_OPTION_HISTORY' => 'N',
        'CACHE_TYPE' => 'A',
        'CACHE_TIME' => '36000000',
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
        'DISPLAY_TOP_PAGER' => 'N',
        'DISPLAY_BOTTOM_PAGER' => 'Y',
        'PAGER_TITLE' => '',
        'PAGER_SHOW_ALWAYS' => 'N',
        'PAGER_TEMPLATE' => 'ajax',
        'PAGER_DESC_NUMBERING' => 'N',
        'PAGER_DESC_NUMBERING_CACHE_TIME' => '3600',
        'PAGER_SHOW_ALL' => 'N',
        'DISPLAY_DATE' => 'Y',
        'DISPLAY_NAME' => 'Y',
        'DISPLAY_PICTURE' => 'N',
        'DISPLAY_PREVIEW_TEXT' => 'N',
        'AJAX_OPTION_ADDITIONAL' => '',
        'COMPONENT_TEMPLATE' => 'brands-list-big-img',
        'SET_BROWSER_TITLE' => 'N',
        'SET_META_KEYWORDS' => 'N',
        'SET_META_DESCRIPTION' => 'N',
        'SET_LAST_MODIFIED' => 'N',
        'INCLUDE_SUBSECTIONS' => 'Y',
        'STRICT_SECTION_CHECK' => 'N',
        'TITLE' => 'Бренды',
        'RIGHT_TITLE' => 'Все бренды',
        'RIGHT_LINK' => 'brands/',
        'PAGER_BASE_LINK_ENABLE' => 'N',
        'SHOW_404' => 'N',
        'MESSAGE_404' => '',
        'COMPOSITE_FRAME_MODE' => 'A',
        'COMPOSITE_FRAME_TYPE' => 'AUTO',
        'FRONT_PAGE' => TSolution::IsMainPage(),
        'BORDER' => 'FROM_THEME',
        'BACKGROUND' => 'FROM_THEME',
        'SHOW_TITLE_IN_BLOCK' => 'FROM_THEME',
        'FON' => 'FROM_THEME',
        'BORDERED' => 'FROM_THEME',
        'ELEMENTS_IN_ROW' => 'FROM_THEME',
        'TITLE_POSITION' => 'FROM_THEME',
        'THEME' => [
            'SHOW_TITLE_IN_BLOCK' => $bShowTitle,
            'TITLE_POSITION' => $titlePosition,
            'ELEMENTS_IN_ROW' => $elementsCount,
            'BORDERED' => $bBordered,
            'FON' => $bFon,
            'SHOW_MORE' => $bShowMore,
        ],
        'SLIDER' => 'N',
        'SUBTITLE' => 'Бренды',
        'SHOW_PREVIEW_TEXT' => 'Y',
        'CHECK_REQUEST_BLOCK' => TSolution::checkRequestBlock('brands'),
        'IS_AJAX' => TSolution::checkAjaxRequest(),
        'MOBILE_SCROLLED' => true,
        'MAXWIDTH_WRAP' => 'Y',
        'SHOW_MORE' => 'N',
    ],
    false
);?>
