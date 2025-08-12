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
$block = $mainpage->getBlockName('VK');
$viewType = TSolution::getFrontParametrValue("{$indexType}_{$block}_TEMPLATE") ?: 'type_1';

$bShowTitle = TSolution::getFrontParametrValue("SHOW_TITLE_{$block}_{$indexType}");
$titlePosition = TSolution::getFrontParametrValue("TITLE_POSITION_{$block}_{$indexType}");

$bWide = TSolution::getFrontParametrValue("{$indexType}_{$block}_WIDE_{$viewType}");
$bOffset = TSolution::getFrontParametrValue("{$indexType}_{$block}_OFFSET_{$viewType}");
$elementsCount = intval(TSolution::getFrontParametrValue("{$indexType}_{$block}_ELEMENTS_COUNT_{$viewType}"));
?>
<?$APPLICATION->IncludeComponent(
    'aspro:wrapper.block.premier',
    'front_vk',
    [
        'COMPONENT_TEMPLATE' => 'front_vk',
        'VK_TITLE_BLOCK' => 'FROM_THEME',
        'VK_TITLE_ALL_BLOCK' => 'FROM_THEME',
        'VK_TEXT_LENGTH' => 'FROM_THEME',
        'SHOW_TITLE' => 'FROM_THEME',
        'MOBILE_SCROLLED' => true,
        'MAXWIDTH_WRAP' => true,
        'CACHE_TYPE' => 'A',
        'CACHE_TIME' => '86400',
        'CACHE_GROUPS' => 'N',
        'COMPOSITE_FRAME_MODE' => 'A',
        'COMPOSITE_FRAME_TYPE' => 'AUTO',
        'CACHE_FILTER' => 'N',
        'API_TOKEN_VK' => 'FROM_THEME',
        'GROUP_ID_VK' => 'FROM_THEME',
        'ELEMENTS_IN_ROW' => 'FROM_THEME',
        'WIDE' => 'FROM_THEME',
        'OFFSET' => 'FROM_THEME',
        'FON' => 'FROM_THEME',
        'VIEW_TYPE' => 'square',
        'THEME' => [
            'VK_TEXT_LENGTH' => TSolution::getFrontParametrValue('VK_TEXT_LENGTH'),
            'API_TOKEN_VK' => TSolution::getFrontParametrValue('API_TOKEN_VK'),
            'GROUP_ID_VK' => TSolution::getFrontParametrValue('GROUP_ID_VK'),
            'SHOW_TITLE' => $bShowTitle,
            'TITLE_POSITION_VK' => $titlePosition,
            'WIDE' => $bWide,
            'OFFSET' => $bOffset,
            'ELEMENTS_IN_ROW' => $elementsCount,
        ],
        'TITLE' => 'Мы ВКонтакте',
        'SHOW_TITLE_IN_BLOCK' => 'FROM_THEME',
        'TITLE_POSITION' => 'FROM_THEME',
        'BORDERED' => 'N',
    ],
    false
);?>
