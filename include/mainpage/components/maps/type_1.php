<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    define('STATISTIC_SKIP_ACTIVITY_CHECK', 'true');
    require $_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/prolog_before.php';
    require $_SERVER['DOCUMENT_ROOT'].SITE_TEMPLATE_PATH.'/vendor/php/solution.php';

    $mainpage = TSolution\Mainpage\Factory::create();
    $indexType = $mainpage->getIndexType();
    $block = $mainpage->getBlockName('MAPS');
    $paramShowTitle = TSolution::getFrontParametrValue("SHOW_TITLE_{$block}_{$indexType}") == 'Y';
    $paramTitlePosition = TSolution::getFrontParametrValue("TITLE_POSITION_{$block}_{$indexType}");
}
?>
<?$APPLICATION->IncludeComponent(
    'aspro:wrapper.block.premier',
    'front_map',
    [
        'CACHE_FILTER' => 'Y',
        'CACHE_GROUPS' => 'N',
        'CACHE_TIME' => '36000000',
        'CACHE_TYPE' => 'A',
        'COMPOSITE_FRAME_MODE' => 'A',
        'COMPOSITE_FRAME_TYPE' => 'AUTO',
        'AJAX_OPTION_STYLE' => 'Y',
        'IBLOCK_TYPE' => 'aspro_premier_content',
        'IBLOCK_ID' => TSolution\Cache::getStaticIBlockID('content', 'shops'),
        'TITLE' => 'Контакты',
        'SHOW_TITLE' => $paramShowTitle,
        'TITLE_POSITION' => $paramTitlePosition,
        'SHOW_PREVIEW_TEXT' => 'Y',
        'RIGHT_TITLE' => 'Перейти в раздел',
        'RIGHT_LINK' => 'contacts/',
        'CODE_BLOCK' => 'MAPS',
        'VIEW_TYPE' => 'STATIC',
        'WIDE' => 'N',
        'COMPONENT_TEMPLATE' => 'front_map',
        'ELEMENT_SORT_FIELD' => 'sort',
        'ELEMENT_SORT_ORDER' => 'asc',
        'ELEMENT_SORT_FIELD2' => 'id',
        'ELEMENT_SORT_ORDER2' => 'desc',
        'FILTER_NAME' => 'arRegionLink',
        'MAP_TYPE' => 'FROM_THEME',
        'SUBTITLE' => '1',
        'OFFSET' => 'Y',
    ],
    false
); ?>
