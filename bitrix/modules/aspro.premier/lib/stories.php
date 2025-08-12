<?php

namespace Aspro\Premier;

use Aspro\Functions\CAsproPremier as SolutionFunctions;
use Aspro\Premier\CustomFilter as SolutionCondition;
use Bitrix\Main\Component\ParameterSigner;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Web\Json;
use CPremier as Solution;
use CPremierCache as SolutionCache;
use CPremierRegionality as SolutionRegionality;

class Stories
{
    public static function getStoriesElements($iblockID, &$arSections)
    {
        if ($handler = SolutionFunctions::getCustomFunc(__FUNCTION__)) {
            call_user_func_array($handler, [$iblockID, &$arSections]);

            return;
        }

        $arSectionsIDs = array_keys($arSections);
        $arElementsFilter = [
            'IBLOCK_ID' => $iblockID,
            'IBLOCK_SECTION_ID' => $arSectionsIDs,
            'ACTIVE' => 'Y',
        ];
        $arElementsSelect = [
            'ID',
            'PREVIEW_PICTURE',
            'IBLOCK_SECTION_ID',
            'PROPERTY_BTN_TEXT',
            'PROPERTY_BTN_CLASS',
            'PROPERTY_BTN_LINK',
        ];

        foreach (GetModuleEvents(Solution::moduleID, 'BeforeAsproGetStoriesElements', true) as $arEvent) {
            ExecuteModuleEventEx($arEvent, [$arParams, &$arElementsFilter, &$arElementsSelect]);
        }

        $arElements = SolutionCache::CIBLockElement_GetList(['SORT' => 'ASC', 'MULTI' => 'Y', 'CACHE' => ['TAG' => SolutionCache::GetIBlockCacheTag($iblockID)]], $arElementsFilter, false, false, $arElementsSelect);
        foreach (GetModuleEvents(Solution::moduleID, 'AfterAsproGetStoriesElements', true) as $arEvent) {
            ExecuteModuleEventEx($arEvent, [$arParams, &$arElements]);
        }

        if (!$arElements) {
            $arSections = [];

            return;
        }

        /* get PROPERTY_BTN_CLASS full info */
        $arPropertyBtnClassEnum = [];
        $arFilterProp = [
            'IBLOCK_ID' => $iblockID,
            'CODE' => 'BTN_CLASS',
        ];

        $rsPropertyBtnClassEnum = \CIBlockPropertyEnum::GetList(
            [],
            $arFilterProp
        );
        while ($arProperty = $rsPropertyBtnClassEnum->Fetch()) {
            $arPropertyBtnClassEnum[$arProperty['ID']] = $arProperty['XML_ID'];
        }

        foreach ($arElements as &$arElement) {
            if ($arElement['PREVIEW_PICTURE']) {
                $arElement['PREVIEW_PICTURE'] = \CFile::GetPath($arElement['PREVIEW_PICTURE']);
            }

            if ($arElement['PROPERTY_BTN_CLASS_ENUM_ID'] && $arPropertyBtnClassEnum && $arPropertyBtnClassEnum[$arElement['PROPERTY_BTN_CLASS_ENUM_ID']]) {
                $arElement['PROPERTY_BTN_CLASS_VALUE'] = $arPropertyBtnClassEnum[$arElement['PROPERTY_BTN_CLASS_ENUM_ID']];
            }

            if (static::isStoryHasLinkedElements((int) $arElement['ID'], (int) $iblockID)) {
                $arElement['BUTTON_LINKED_ITEMS'] = Loc::getMessage('LINKED_ITEMS_BUTTON_TEXT');
            }

            $arSections[$arElement['IBLOCK_SECTION_ID']]['CHILDS'][] = $arElement;
        }
        unset($arElement);

        /* unset section with empty childs */
        foreach ($arSections as $key => $arSection) {
            if ($arSection['ELEMENT_CNT'] && !$arSection['CHILDS']) {
                unset($arSections[$key]);
            }
        }
    }

    public static function getStoriesSections($arParams)
    {
        if ($handler = SolutionFunctions::getCustomFunc(__FUNCTION__)) {
            return call_user_func_array($handler, [$arParams]);
        }

        $arSectionsFilter = [
            'IBLOCK_ID' => $arParams['IBLOCK_ID'],
            'ACTIVE' => 'Y',
            'GLOBAL_ACTIVE' => 'Y',
            'CNT_ACTIVE' => 'Y',
        ];
        $arSectionsSelect = [
            'ID',
            'NAME',
            'PICTURE',
            'IBLOCK_ID',
            'UF_REGION',
        ];

        /* set region filter for sections */
        $arRegion = SolutionRegionality::getRegions();
        if (
            $arRegion
            && \Bitrix\Main\Config\Option::get(Solution::moduleID, 'REGIONALITY_FILTER_ITEM', 1000, SITE_ID) === 'Y'
        ) {
            $arSectionsFilter[] = [
                'LOGIC' => 'OR',
                ['UF_REGION' => ''],
                ['UF_REGION' => $arRegion['ID']],
            ];
        }

        foreach (GetModuleEvents(Solution::moduleID, 'BeforeAsproGetStoriesSections', true) as $arEvent) {
            ExecuteModuleEventEx($arEvent, [$arParams, &$arSectionsFilter, &$arSectionsSelect]);
        }

        $arSections = SolutionCache::CIBLockSection_GetList([$arParams['SORT_DATA']['SORT'] => $arParams['SORT_DATA']['SORT_ORDER'], $arParams['SORT_DATA']['SORT_2'] => $arParams['SORT_DATA']['SORT_ORDER_2'],  'CACHE' => ['MULTI' => 'N', 'GROUP' => 'ID', 'TAG' => SolutionCache::GetIBlockCacheTag($arParams['IBLOCK_ID'])]], $arSectionsFilter, true, $arSectionsSelect);

        if ($arSections) {
            foreach ($arSections as $sectionKey => $arSection) {
                if ($arSection['PICTURE']) {
                    $arSections[$sectionKey]['PICTURE'] = \CFile::GetPath($arSection['PICTURE']);
                }
                if ($arSection['ELEMENT_CNT'] > 0) {
                    $arSections[$sectionKey]['CHILDS'] = [];
                } else {
                    unset($arSections[$sectionKey]);
                }
            }

            if ($arSections) {
                static::getStoriesElements($arParams['IBLOCK_ID'], $arSections);
            }
        }

        foreach (GetModuleEvents(Solution::moduleID, 'AfterAsproGetStoriesSections', true) as $arEvent) {
            ExecuteModuleEventEx($arEvent, [$arParams, &$arSections]);
        }

        /* hack for json_encode */
        if ($arSections) {
            $arTmpSections = $arSections;
            $arSections = [];

            foreach ($arTmpSections as $arTmpSection) {
                $arSections[] = $arTmpSection;
            }
        }

        return $arSections;
    }

    protected static function isStoryHasLinkedElements(int $id, int $iblockID): bool
    {
        $item = SolutionCache::CIBlockElement_GetList(
            [
                'SORT' => 'ASC',
                'MULTI' => 'Y',
                'CACHE' => [
                    'TAG' => SolutionCache::GetIBlockCacheTag($iblockID),
                ],
            ],
            [
                'ID' => $id,
                'IBLOCK_ID' => $iblockID,
                [
                    'LOGIC' => 'OR',
                    '!PROPERTY_LINK_GOODS' => false,
                    '!PROPERTY_LINK_GOODS_FILTER' => false,
                ],
            ],
            false,
            [
                'nTopCount' => 1,
            ],
            ['ID', 'PROPERTY_LINK_GOODS', 'PROPERTY_LINK_GOODS_FILTER']
        );

        if (empty($item)) {
            return false;
        }

        $item = reset($item);

        if ($item['PROPERTY_LINK_GOODS_FILTER_VALUE']) {
            if ($customFilter = Json::decode(htmlspecialchars_decode($item['PROPERTY_LINK_GOODS_FILTER_VALUE']))) {
                try {
                    $cond = new SolutionCondition();
                    $filter = $cond->parseCondition($customFilter, []);
                    if (!empty($filter)) {
                        return true;
                    }
                } catch (\Bitrix\Main\SystemException $exception) {
                    return false;
                }
            }
        }

        if ($item['PROPERTY_LINK_GOODS_VALUE']) {
            return true;
        }

        return false;
    }

    public static function getPopoverContent(array $filter = [], array $params = []): ?string
    {
        $GLOBALS['APPLICATION']->RestartBuffer();
        $GLOBALS['APPLICATION']->ShowAjaxHead();

        if (empty($filter)) {
            return null;
        }

        $GLOBALS['arrStoryFilter'] = $filter;
        SolutionFunctions::showBlockHtml([
            'FILE' => 'popover/story_items.php',
            'PARAMS' => [
                'BUTTON_CLOSE_TITLE' => Loc::getMessage('BUTTON_CLOSE_TITLE'),
                'FILTER_NAME' => 'arrStoryFilter',
                'TITLE' => Loc::getMessage('LINKED_ITEMS_BUTTON_TEXT'),
                'SORT' => $params['SORT'] ?? 'SORT',
                'ORDER' => $params['ORDER'] ?? 'ASC',
                'COUNT' => $params['COUNT'] ?? '20',
            ],
        ]);

        $html = ob_get_contents();
        $GLOBALS['APPLICATION']->EndBufferContent($html);

        return $html;
    }

    public static function getComponentSignedParams(array $arParams): string
    {
        $signer = new ParameterSigner();
        $signedParams = $signer->signParameters('stories', [
            'IBLOCK_ID' => $arParams['IBLOCK_ID'],
            'STORIES_SORT' => [
                'SORT' => $arParams['SORT'] ?: 'SORT',
                'SORT_ORDER' => $arParams['SORT_ORDER'] ?: 'ASC',
                'SORT_2' => $arParams['SORT_2'] ?: 'ID',
                'SORT_ORDER_2' => $arParams['SORT_ORDER_2'] ?: 'ASC',
            ],
            'ITEMS_PARAMS' => [
                'SORT' => $arParams['STORY_PRODUCTS_SORT_FIELD'] ?: 'SORT',
                'ORDER' => $arParams['STORY_PRODUCTS_SORT_ORDER'] ?: 'ASC',
                'COUNT' => $arParams['STORY_PRODUCTS_ITEMS_COUNT'] ?: '20',
            ],
        ]);

        return $signedParams;
    }
}
