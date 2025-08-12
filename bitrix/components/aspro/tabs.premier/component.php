<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    exit;
}

use Bitrix\Main\Loader;
use Bitrix\Main\Web\Json;

$arResult = $arTabs = $arSections = [];

if (
    !Loader::includeModule('iblock')
    || !Loader::includeModule('aspro.premier')
) {
    return;
}

$context = Bitrix\Main\Context::getCurrent();
$request = $context->getRequest();

// get current mainblock file & code
$arResult['BLOCK_FILE'] = '';
$arResult['BLOCK_CODE'] = 'catalog_tab';
foreach (array_column(debug_backtrace(), 'file') as $file) {
    if (preg_match('/([\/]include[\/]mainpage[\/]components[\/]([^\/]*)[\/].*)/', $file, $arMatch)) {
        // $arResult['BLOCK_FILE'] = '/'.ltrim(str_replace($_SERVER['DOCUMENT_ROOT'], '', $file), DIRECTORY_SEPARATOR);
        $arResult['BLOCK_FILE'] = '/'.ltrim(SITE_DIR.$arMatch[1], DIRECTORY_SEPARATOR);
        $arResult['BLOCK_CODE'] = $arMatch[2];
    }
}

// is ajax
$bAjax = TSolution::checkAjaxRequest() && $request['AJAX_REQUEST'] === 'Y';
if ($bAjax) {
    $GLOBALS['arTheme'] = TSolution\Functions::getSolutionOptions(TSolution::GetFrontParametrsValues(SITE_ID), SITE_ID);
}

// if mainblock pagination
$arParams['CHECK_REQUEST_BLOCK'] = TSolution::checkRequestBlock($arResult['BLOCK_CODE']);
$arParams['COMPATIBLE_MODE'] = 'Y';

// if ajax mainblock pagination
$arParams['AJAX_REQUEST'] = $bAjax && $arParams['CHECK_REQUEST_BLOCK'] ? 'Y' : 'N';
if ($arParams['AJAX_REQUEST'] === 'Y') {
    // $APPLICATION->ShowCss();
    // $APPLICATION->ShowHeadScripts();

    // $APPLICATION->ShowAjaxHead();

    // not load core.js in CJSCore:Init()
    CJSCore::markExtensionLoaded('core');

    // not load main.popup.bundle.js, ui.font.opensans.css
    $arParams['DISABLE_INIT_JS_IN_COMPONENT'] = 'Y';
    $arParams['ajax'] = 'y';
}

$arParams['COMPONENT_CALL_INDEX'] = TSolution\Functions::getComponentCallIndex($arParams['COMPONENT_TEMPLATE']);

// globals filter
if (
    !strlen($arParams['FILTER_NAME'])
    || !preg_match('/^[A-Za-z_][A-Za-z01-9_]*$/', $arParams['FILTER_NAME'])
) {
    $arParams['FILTER_NAME'] = 'mainTabsFilter';
}
$arrFilter = is_array($GLOBALS[$arParams['FILTER_NAME']]) ? $GLOBALS[$arParams['FILTER_NAME']] : [];

// top section
$arTopSection = [];
if (
    $arParams['SECTION_ID']
    || $arParams['SECTION_CODE']
) {
    $arTopSectionFilter = [
        'IBLOCK_ID' => $arParams['IBLOCK_ID'],
        'ACTIVE' => 'Y',
        'GLOBAL_ACTIVE' => 'Y',
        'ACTIVE_DATE' => 'Y',
    ];
    if ($arParams['SECTION_ID']) {
        $arTopSectionFilter['ID'] = $arParams['SECTION_ID'];
    } elseif ($arParams['SECTION_CODE']) {
        $arTopSectionFilter['CODE'] = $arParams['SECTION_CODE'];
    }

    if (
        $arTopSection = TSolution\Cache::CIBLockSection_GetList(
            [
                'SORT' => 'ASC',
                'CACHE' => [
                    'TAG' => TSolution\Cache::GetIBlockCacheTag($arParams['IBLOCK_ID']),
                    'MULTI' => 'N',
                ],
            ],
            $arTopSectionFilter,
            false,
            ['ID', 'CODE', 'DEPTH_LEVEL']
        )
    ) {
        $topSectionDepthLevel = $arTopSection['DEPTH_LEVEL'];
    }
}

// elements filter
$arFilter = ['ACTIVE' => 'Y',  'IBLOCK_ID' => $arParams['IBLOCK_ID'], 'SECTION_GLOBAL_ACTIVE' => 'Y'];

if ($arTopSection) {
    $arFilter['SECTION_ID'] = $arTopSection['ID'];
    $arFilter['INCLUDE_SUBSECTIONS'] = 'Y';
}

if ($arParams['ELEMENTS_SOURCE'] === 'CUSTOM_FILTER') {
    if (
        isset($arParams['CUSTOM_FILTER'])
        && is_string($arParams['CUSTOM_FILTER'])
    ) {
        try {
            $arTmpFilter = Json::decode(htmlspecialchars_decode($arParams['CUSTOM_FILTER']));
        } catch (Exception $e) {
            $arTmpFilter = [];
        }

        $cond = new TSolution\Condition();
        try {
            $arParams['CUSTOM_FILTER'] = $cond->parseCondition($arTmpFilter, []);
        } catch (Exception $e) {
            $arParams['CUSTOM_FILTER'] = [];
        }
    } else {
        $arParams['CUSTOM_FILTER'] = [];
    }

    if (
        $arParams['CUSTOM_FILTER']
        && is_array($arParams['CUSTOM_FILTER'])
    ) {
        $arFilter[] = $arParams['CUSTOM_FILTER'];
    }
} else {
    $arFilter['!PROPERTY_SHOW_ON_INDEX_PAGE'] = false;
}

$bOrderViewBasket = (trim($GLOBALS['arTheme']['ORDER_VIEW']['VALUE']) === 'Y');

$arParams['ORDER_VIEW'] = $bOrderViewBasket;
$arParams['DISPLAY_TOP_PAGER'] = $arParams['DISPLAY_BOTTOM_PAGER'] = 'N';
$arParams['ID_FOR_TABS'] = 'Y';
$arParams['NO_USE_SHCEMA_ORG'] = 'Y';
$arParams['MOBILE_SCROLLED'] = true;
$arParams['SHOW_PROPS'] = TSolution::GetFrontParametrValue('SHOW_PROPS_BLOCK');
$arParams['SHOW_ONE_CLICK_BUY'] = TSolution::GetFrontParametrValue('SHOW_ONE_CLICK_BUY');
$arParams['SHOW_GALLERY'] = TSolution::GetFrontParametrValue('SHOW_CATALOG_GALLERY_IN_LIST');
$arParams['MAX_GALLERY_ITEMS'] = TSolution::GetFrontParametrValue('MAX_GALLERY_ITEMS');
$arParams['ADD_PICT_PROP'] = TSolution::GetFrontParametrValue('GALLERY_PROPERTY_CODE');
$arParams['USE_FAST_VIEW_PAGE_DETAIL'] = TSolution::GetFrontParametrValue('USE_FAST_VIEW_PAGE_DETAIL');
$arParams['DISPLAY_COMPARE'] = TSolution::GetFrontParametrValue('CATALOG_COMPARE');

$arParams['INDEX_PAGE_OPTIONS'] = $arParams['INDEX_PAGE_OPTIONS'] ?? 'CATALOG_TAB';

$blockOptions = TSolution\Mainpage\Factory::create()->getThemeBlockOptions($arParams["INDEX_PAGE_OPTIONS"]);
$blockTemplateOptions = $blockOptions['TEMPLATE']['LIST'][$blockOptions['TEMPLATE']['VALUE']];

$rowsCount = $arParams['COUNT_ROWS'];
$bShowMore = $arParams['COUNT_ROWS'] === 'SHOW_MORE';
if ($arParams['COUNT_ROWS'] === 'FROM_THEME') {
    $rowsCount = $blockTemplateOptions['ADDITIONAL_OPTIONS']['LINES_COUNT']['VALUE'];
    $bShowMore = $blockTemplateOptions['ADDITIONAL_OPTIONS']['LINES_COUNT']['VALUE'] === 'SHOW_MORE';
}
if (intval($rowsCount) <= 0) {
    $rowsCount = 1;
}

$linesCount = $bShowMore ? 1 : ($rowsCount ?: 1);

$arParams['SHOW_TITLE'] = $blockOptions['INDEX_BLOCK_OPTIONS']['BOTTOM']['SHOW_TITLE']['VALUE'] == 'Y';

if ($arParams['ELEMENT_IN_ROW'] === 'FROM_THEME') {
    $arParams['ELEMENT_IN_ROW'] = $blockTemplateOptions['ADDITIONAL_OPTIONS']['ELEMENTS_COUNT']['VALUE'];
}
if (intval($arParams['ELEMENT_IN_ROW']) <= 0) {
    $arParams['ELEMENT_IN_ROW'] = 5;
}

if ($arParams['SHOW_TABS'] === 'FROM_THEME') {
    $arParams['SHOW_TABS'] = $blockOptions['INDEX_BLOCK_OPTIONS']['BOTTOM']['SHOW_TABS']['VALUE'];
}

if ($arParams['IMG_CORNER'] === 'FROM_THEME') {
    $arParams['IMG_CORNER'] = $blockTemplateOptions['ADDITIONAL_OPTIONS']['IMG_CORNER']['VALUE'];
}

if ($arParams['BORDERED'] == 'FROM_THEME') {
    $arParams['BORDERED'] = $blockTemplateOptions['ADDITIONAL_OPTIONS']['BORDERED']['VALUE'];
}

if (!$arParams['PAGE_ELEMENT_COUNT'] || $arParams['PAGE_ELEMENT_COUNT'] == 'FROM_THEME') {
    $arParams['PAGE_ELEMENT_COUNT'] = $linesCount * $arParams['ELEMENT_IN_ROW'];
}

if ($arParams['IMAGES_POSITION'] == 'FROM_THEME') {
    $arParams['IMAGES_POSITION'] = $blockTemplateOptions['ADDITIONAL_OPTIONS']['IMAGES_POSITION']['VALUE'];
}

$arParams['DISPLAY_BOTTOM_PAGER'] = $bShowMore ? 'Y' : 'N';
$arParams['PAGER_TEMPLATE'] = 'ajax';

$arParams['TYPE_TEMPLATE'] = $arParams['TYPE_TEMPLATE'] ? $arParams['TYPE_TEMPLATE'] : 'catalog_block';
$arParams['IS_MOBILE_TEMPLATE'] = TSolution::isMobileTemplate();

foreach ($arParams as $key => $value) {
    if (strpos($key, '~')) {
        unset($arParams[$key]);
    }
}

if ($arParams['SHOW_TABS'] === 'N') {
    $arItems = TSolution\Cache::CIBlockElement_GetList(
        [
            'CACHE' => [
                'MULTI' => 'Y',
                'TAG' => TSolution\Cache::GetIBlockCacheTag($arParams['IBLOCK_ID']),
            ],
        ],
        array_merge($arFilter, $arrFilter),
        false,
        false,
        ['ID']
    );

    if ($arItems) {
        $arTabs[] = [
            'CODE' => 'all',
            'FILTER' => array_merge($arFilter, $arrFilter),
        ];
    } else {
        // no elements
        return;
    }
} else {
    if ($arParams['TABS_FILTER'] === 'SECTION') {
        $arItems = TSolution\Cache::CIBlockElement_GetList(
            [
                'CACHE' => [
                    'MULTI' => 'Y',
                    'TAG' => TSolution\Cache::GetIBlockCacheTag($arParams['IBLOCK_ID']),
                ],
            ],
            array_merge($arFilter, $arrFilter),
            false,
            false,
            ['ID', 'IBLOCK_SECTION_ID']
        );

        if ($arItems) {
            $topSectionDepthLevel = $arTopSection ? $arTopSection['DEPTH_LEVEL'] : 0;
            $arSectionsID = [];

            foreach ($arItems as $arItem) {
                if ($arItem['IBLOCK_SECTION_ID']) {
                    $arSectionsID = array_merge($arSectionsID, (array) $arItem['IBLOCK_SECTION_ID']);
                }
            }

            if ($arSectionsID) {
                $arSectionsFilter = ['IBLOCK_ID' => $arParams['IBLOCK_ID'], 'ACTIVE' => 'Y', 'GLOBAL_ACTIVE' => 'Y', 'ACTIVE_DATE' => 'Y'];
                $arSectionsTmp = TSolution\Cache::CIBLockSection_GetList(['SORT' => 'ASC', 'CACHE' => ['TAG' => TSolution\Cache::GetIBlockCacheTag($arParams['IBLOCK_ID'])]], array_merge($arSectionsFilter, ['ID' => $arSectionsID]), false, ['ID', 'LEFT_MARGIN', 'RIGHT_MARGIN', 'CODE']);

                if ($arSectionsTmp) {
                    foreach ($arSectionsTmp as $arSection) {
                        if (!empty($arSection)) {
                            $arSections[] = TSolution\Cache::CIBLockSection_GetList(['SORT' => 'ASC', 'CACHE' => ['TAG' => TSolution\Cache::GetIBlockCacheTag($arParams['IBLOCK_ID']), 'MULTI' => 'N']], array_merge($arSectionsFilter, ['<=LEFT_BORDER' => $arSection['LEFT_MARGIN'], '>=RIGHT_BORDER' => $arSection['RIGHT_MARGIN'], 'DEPTH_LEVEL' => $topSectionDepthLevel + 1]), false, ['ID', 'NAME', 'CODE']);
                        }

                        if ($arSections) {
                            foreach ($arSections as $arSectionTmp) {
                                if (!$arTabs[$arSectionTmp['ID']]) {
                                    $arTabs[$arSectionTmp['ID']]['CODE'] = $arSectionTmp['ID'];
                                    $arTabs[$arSectionTmp['ID']]['TITLE'] = $arSectionTmp['NAME'];
                                    $arTabs[$arSectionTmp['ID']]['SORT'] = $arSectionTmp['SORT'];

                                    $arTabs[$arSectionTmp['ID']]['FILTER'] = array_merge(
                                        $arFilter,
                                        $arrFilter,
                                        [
                                            'INCLUDE_SUBSECTIONS' => 'Y',
                                            'SECTION_ID' => $arSectionTmp['ID'],
                                        ]
                                    );
                                }
                            }
                        }
                    }

                    uasort($arTabs, function ($a, $b) {
                        return $a['SORT'] <=> $b['SORT'];
                    });
                }
            }
        } else {
            // no elements
            return;
        }
    } elseif ($arParams['HIT_PROP']) {
        // get items grouped by HIT_PROP values
        $arItems = TSolution\Cache::CIBlockElement_GetList(
            [
                'CACHE' => [
                    'MULTI' => 'Y',
                    'TAG' => TSolution\Cache::GetIBlockCacheTag($arParams['IBLOCK_ID']),
                    'GROUP' => ['PROPERTY_HIT_ENUM_ID'],
                ],
            ],
            array_merge($arFilter, $arrFilter, ['!PROPERTY_'.$arParams['HIT_PROP'] => false]),
            false,
            false,
            ['ID', 'PROPERTY_'.$arParams['HIT_PROP']]
        );

        if ($arItems) {
            // get some HIT_PROP values
            $arShowProp = [];
            $rsProp = CIBlockPropertyEnum::GetList(
                [
                    'sort' => 'asc',
                    'id' => 'desc',
                ],
                [
                    'ACTIVE' => 'Y',
                    'IBLOCK_ID' => $arParams['IBLOCK_ID'],
                    'CODE' => $arParams['HIT_PROP'],
                    'ID' => array_keys($arItems),
                ]
            );
            while ($arProp = $rsProp->Fetch()) {
                $arShowProp[$arProp['EXTERNAL_ID']] = $arProp['VALUE'];
            }

            if ($arShowProp) {
                foreach ($arShowProp as $key => $prop) {
                    $arFilterProp = ['PROPERTY_'.$arParams['HIT_PROP'].'_VALUE' => [$prop]];
                    $arTabs[$key] = [
                        'CODE' => $key,
                        'TITLE' => $prop,
                        'FILTER' => array_merge($arFilterProp, $arFilter),
                    ];
                }
            } else {
                return;
            }

            $arParams['PROP_CODE'] = $arParams['HIT_PROP'];
        } else {
            // no elements
            return;
        }
    } else {
        return;
    }
}

$arResult['TABS'] = $arTabs ?: [[]];

$this->IncludeComponentTemplate();
