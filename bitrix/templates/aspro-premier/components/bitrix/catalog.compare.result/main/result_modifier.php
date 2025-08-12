<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    exit;
}
use Bitrix\Main\Type\Collection;

$arParams['TYPE_SKU'] = 'N';

$arResult['ALL_FIELDS'] = [];
$existShow = !empty($arResult['SHOW_FIELDS']);
$existDelete = !empty($arResult['DELETED_FIELDS']);
if ($existShow || $existDelete) {
    if ($existShow) {
        foreach ($arResult['SHOW_FIELDS'] as $propCode) {
            $arResult['SHOW_FIELDS'][$propCode] = [
                'CODE' => $propCode,
                'IS_DELETED' => 'N',
                'ACTION_LINK' => str_replace('#CODE#', $propCode, $arResult['~DELETE_FEATURE_FIELD_TEMPLATE']),
                'SORT' => $arResult['FIELDS_SORT'][$propCode],
            ];
        }
        unset($propCode);
        $arResult['ALL_FIELDS'] = $arResult['SHOW_FIELDS'];
        if ($arResult['ALL_FIELDS']['PREVIEW_PICTURE'] || $arResult['ALL_FIELDS']['DETAIL_PICTURE']) {
            unset($arResult['ALL_FIELDS']['PREVIEW_PICTURE'],$arResult['ALL_FIELDS']['DETAIL_PICTURE']);
        }
    }
    if ($existDelete) {
        foreach ($arResult['DELETED_FIELDS'] as $propCode) {
            $arResult['ALL_FIELDS'][$propCode] = [
                'CODE' => $propCode,
                'IS_DELETED' => 'Y',
                'ACTION_LINK' => str_replace('#CODE#', $propCode, $arResult['~ADD_FEATURE_FIELD_TEMPLATE']),
                'SORT' => $arResult['FIELDS_SORT'][$propCode],
            ];
        }
        unset($propCode, $arResult['DELETED_FIELDS']);
    }
    Collection::sortByColumn($arResult['ALL_FIELDS'], ['SORT' => SORT_ASC]);
}

$arResult['ALL_PROPERTIES'] = [];
$existShow = !empty($arResult['SHOW_PROPERTIES']);
$existDelete = !empty($arResult['DELETED_PROPERTIES']);

foreach ($arResult['ITEMS'] as $itemID => $item) {
    if ($item['DISPLAY_PROPERTIES']) {
        $arResult['ITEMS'][$itemID]['DISPLAY_PROPERTIES'] = TSolution::PrepareItemProps($item['DISPLAY_PROPERTIES']);
        $arResult['ITEMS'][$itemID]['OFFER_DISPLAY_PROPERTIES'] = TSolution::PrepareItemProps($item['OFFER_DISPLAY_PROPERTIES']);

        TSolution\LinkableProperty::resolve($arResult['ITEMS'][$itemID]['DISPLAY_PROPERTIES'], $item['IBLOCK_ID'], $item['IBLOCK_SECTION_ID']);
        TSolution\LinkableProperty::resolve($arResult['ITEMS'][$itemID]['OFFER_DISPLAY_PROPERTIES'], $item['OFFER_FIELDS']['IBLOCK_ID'], $item['IBLOCK_SECTION_ID']);

        foreach ($item['DISPLAY_PROPERTIES'] as $propCode => $arProp) {
            if ($arProp['VALUE']) {
                $arResult['SHOW_PROPERTIES'][$propCode]['VALUE'] = $arProp['VALUE'];
            }
        }
    }

    $arResult['ITEMS'][$itemID]['SHOW_MORE'] = $arResult['ITEMS'][$itemID]['PRODUCT_ANALOG'] = ($item['PROPERTIES']['OUT_OF_PRODUCTION']['VALUE'] ?? 'N') === 'Y' && !empty($item['PROPERTIES']['PRODUCT_ANALOG']['VALUE']);
    if ($arResult['ITEMS'][$itemID]['PRODUCT_ANALOG'] && !empty($item['PROPERTIES']['PRODUCT_ANALOG_FILTER']['VALUE'])) {
        $arResult['ITEMS'][$itemID]['PRODUCT_ANALOG_FILTER'] = $item['PROPERTIES']['PRODUCT_ANALOG_FILTER']['VALUE'];
    }

    if ($SID = $item['IBLOCK_SECTION_ID']) {
        $arSectionsIDs[] = $SID;
    }
}

if ($existShow || $existDelete) {
    if ($existShow) {
        foreach ($arResult['SHOW_PROPERTIES'] as $propCode => $arProp) {
            $arResult['SHOW_PROPERTIES'][$propCode]['IS_DELETED'] = 'N';
            $arResult['SHOW_PROPERTIES'][$propCode]['ACTION_LINK'] = str_replace('#CODE#', $propCode, $arResult['~DELETE_FEATURE_PROPERTY_TEMPLATE']);
        }
        $arResult['ALL_PROPERTIES'] = $arResult['SHOW_PROPERTIES'];
    }
    unset($arProp, $propCode);
    if ($existDelete) {
        foreach ($arResult['DELETED_PROPERTIES'] as $propCode => $arProp) {
            $arResult['DELETED_PROPERTIES'][$propCode]['IS_DELETED'] = 'Y';
            $arResult['DELETED_PROPERTIES'][$propCode]['ACTION_LINK'] = str_replace('#CODE#', $propCode, $arResult['~ADD_FEATURE_PROPERTY_TEMPLATE']);
            $arResult['ALL_PROPERTIES'][$propCode] = $arResult['DELETED_PROPERTIES'][$propCode];
        }
        unset($arProp, $propCode, $arResult['DELETED_PROPERTIES']);
    }
    Collection::sortByColumn($arResult['ALL_PROPERTIES'], ['SORT' => SORT_ASC, 'ID' => SORT_ASC]);
}

$arResult['ALL_OFFER_FIELDS'] = [];
$existShow = !empty($arResult['SHOW_OFFER_FIELDS']);
$existDelete = !empty($arResult['DELETED_OFFER_FIELDS']);
if ($existShow || $existDelete) {
    if ($existShow) {
        $arDeletingOfferFields = ['PREVIEW_PICTURE', 'DETAIL_PICTURE', 'NAME', 'ID', 'QUANTITY', 'IBLOCK_ID'];
        foreach ($arResult['SHOW_OFFER_FIELDS'] as $propCode) {
            if (in_array($propCode, $arDeletingOfferFields)) {
                unset($arResult['SHOW_OFFER_FIELDS'][$propCode]);
            } else {
                $arResult['SHOW_OFFER_FIELDS'][$propCode] = [
                    'CODE' => $propCode,
                    'IS_DELETED' => 'N',
                    'ACTION_LINK' => str_replace('#CODE#', $propCode, $arResult['~DELETE_FEATURE_OF_FIELD_TEMPLATE']),
                    'SORT' => $arResult['FIELDS_SORT'][$propCode],
                ];
            }
        }
        unset($propCode);
        $arResult['ALL_OFFER_FIELDS'] = $arResult['SHOW_OFFER_FIELDS'];
    }
    if ($existDelete) {
        foreach ($arResult['DELETED_OFFER_FIELDS'] as $propCode) {
            $arResult['ALL_OFFER_FIELDS'][$propCode] = [
                'CODE' => $propCode,
                'IS_DELETED' => 'Y',
                'ACTION_LINK' => str_replace('#CODE#', $propCode, $arResult['~ADD_FEATURE_OF_FIELD_TEMPLATE']),
                'SORT' => $arResult['FIELDS_SORT'][$propCode],
            ];
        }
        unset($propCode, $arResult['DELETED_OFFER_FIELDS']);
    }
    Collection::sortByColumn($arResult['ALL_OFFER_FIELDS'], ['SORT' => SORT_ASC]);
}

$arResult['ALL_OFFER_PROPERTIES'] = [];
$existShow = !empty($arResult['SHOW_OFFER_PROPERTIES']);
$existDelete = !empty($arResult['DELETED_OFFER_PROPERTIES']);
if ($existShow || $existDelete) {
    if ($existShow) {
        foreach ($arResult['SHOW_OFFER_PROPERTIES'] as $propCode => $arProp) {
            $arResult['SHOW_OFFER_PROPERTIES'][$propCode]['IS_DELETED'] = 'N';
            $arResult['SHOW_OFFER_PROPERTIES'][$propCode]['ACTION_LINK'] = str_replace('#CODE#', $propCode, $arResult['~DELETE_FEATURE_OF_PROPERTY_TEMPLATE']);
        }
        unset($arProp, $propCode);
        $arResult['ALL_OFFER_PROPERTIES'] = $arResult['SHOW_OFFER_PROPERTIES'];
    }
    if ($existDelete) {
        foreach ($arResult['DELETED_OFFER_PROPERTIES'] as $propCode => $arProp) {
            $arResult['DELETED_OFFER_PROPERTIES'][$propCode]['IS_DELETED'] = 'Y';
            $arResult['DELETED_OFFER_PROPERTIES'][$propCode]['ACTION_LINK'] = str_replace('#CODE#', $propCode, $arResult['~ADD_FEATURE_OF_PROPERTY_TEMPLATE']);
            $arResult['ALL_OFFER_PROPERTIES'][$propCode] = $arResult['DELETED_OFFER_PROPERTIES'][$propCode];
        }
        unset($arProp, $propCode, $arResult['DELETED_OFFER_PROPERTIES']);
    }
    Collection::sortByColumn($arResult['ALL_OFFER_PROPERTIES'], ['SORT' => SORT_ASC, 'ID' => SORT_ASC]);
}

$arResult['SECTIONS'] = [];
if ($arParams['USE_COMPARE_GROUP'] === 'Y') {
    if ($arSectionsIDs) {
        $arResult['SECTIONS'] = TSolution\Cache::CIBLockSection_GetList(['SORT' => 'ASC', 'NAME' => 'ASC', 'CACHE' => ['TAG' => TSolution\Cache::GetIBlockCacheTag($arParams['IBLOCK_ID']), 'GROUP' => ['ID'], 'MULTI' => 'N']], ['ID' => $arSectionsIDs, 'ACTIVE' => 'Y'], false, ['ID', 'NAME', 'IBLOCK_ID']);
    }
    // $arRootSectionItems = array();
    foreach ($arResult['ITEMS'] as $arItem) {
        $SID = ($arItem['IBLOCK_SECTION_ID'] ? $arItem['IBLOCK_SECTION_ID'] : 0);
        if ($SID) {
            $arResult['SECTIONS'][$SID]['ITEMS'][$arItem['ID']] = $arItem;
        }
    }
} else {
    $arResult['SECTIONS'][0]['ITEMS'] = $arResult['ITEMS'];
    $arResult['SECTIONS'][0]['ID'] = '0';
}
