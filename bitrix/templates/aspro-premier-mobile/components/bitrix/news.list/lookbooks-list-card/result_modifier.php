<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

if ($arResult['ITEMS']) {
    foreach ($arResult['ITEMS'] as $key => &$arItem) {
        $arItem['DETAIL_PAGE_URL'] = TSolution::FormatNewsUrl($arItem);
        
        if ($arParams['SHOW_SECTION_NAME'] == 'Y' && $arItem['IBLOCK_SECTION_ID']) {
            $arSectionsIDs[] = $arItem['IBLOCK_SECTION_ID'];
        }
        
        TSolution::getFieldImageData($arResult['ITEMS'][$key], array('PREVIEW_PICTURE'));
    }
    unset($arItem);

    if ($arSectionsIDs) {
        $arResult['SECTIONS'] = TSolution\Cache::CIBLockSection_GetList(array('SORT' => 'ASC', 'NAME' => 'ASC', 'CACHE' => array('TAG' => TSolution\Cache::GetIBlockCacheTag($arParams['IBLOCK_ID']), 'GROUP' => 'ID', 'MULTI' => 'N')), array('IBLOCK_ID' => $arParams['IBLOCK_ID'], 'ID' => $arSectionsIDs, 'ACTIVE' => 'Y', 'GLOBAL_ACTIVE' => 'Y', 'ACTIVE_DATE' => 'Y'), false, array('ID', 'NAME'));
    }
}

$arParams['FILTER_NAME_GOODS'] = ($arParams['FILTER_NAME_GOODS'] ? $arParams['FILTER_NAME_GOODS'] : 'arGoodsFilter');
