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
$block = $mainpage->getBlockName('STORIES');
$viewType = TSolution::getFrontParametrValue("{$indexType}_{$block}_TEMPLATE") ?: 'type_1';

$bShowTitle = TSolution::getFrontParametrValue("SHOW_TITLE_{$block}_{$indexType}");
$titlePosition = TSolution::getFrontParametrValue("TITLE_POSITION_{$block}_{$indexType}");
?>
<?$APPLICATION->IncludeComponent(
    'bitrix:catalog.section.list',
    'front_stories_rectangular',
    [
        'IBLOCK_TYPE' => 'aspro_premier_content',
        'IBLOCK_ID' => '10',
        'COMPONENT_TEMPLATE' => 'front_stories',
        'SECTION_ID' => '',
        'SECTION_CODE' => '',
        'COUNT_ELEMENTS' => 'Y',
        'COUNT_ELEMENTS_FILTER' => 'CNT_ACTIVE',
        'TOP_DEPTH' => '2',
        'SECTION_FIELDS' => [
            0 => 'NAME',
            1 => 'PICTURE',
            2 => '',
        ],
        'SECTION_USER_FIELDS' => [
            0 => '',
            1 => '',
        ],
        'FILTER_NAME' => '',
        'SECTION_URL' => '',
        'CACHE_TYPE' => 'A',
        'CACHE_TIME' => '36000000',
        'CACHE_GROUPS' => 'Y',
        'CACHE_FILTER' => 'N',
        'ADD_SECTIONS_CHAIN' => 'N',
        'COMPOSITE_FRAME_MODE' => 'A',
        'COMPOSITE_FRAME_TYPE' => 'AUTO',
        'ADDITIONAL_COUNT_ELEMENTS_FILTER' => 'additionalCountFilter',
        'HIDE_SECTIONS_WITH_ZERO_COUNT_ELEMENTS' => 'N',
        'SORT' => 'SORT',
        'SORT_ORDER' => 'ASC',
        'SORT_2' => 'ID',
        'SORT_ORDER_2' => 'ASC',
        'TITLE_POSITION' => 'FROM_THEME',
        'SHOW_TITLE_IN_BLOCK' => 'FROM_THEME',
        'THEME' => [
            'TITLE_POSITION' => $titlePosition,
            'SHOW_TITLE_IN_BLOCK' => $bShowTitle,
        ],
        'TITLE' => 'Истории',
        'RIGHT_TITLE' => 'Все истории',
        'RIGHT_LINK' => '',
    ],
    false
);?>
