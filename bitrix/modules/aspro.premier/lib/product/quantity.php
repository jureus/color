<?php

namespace Aspro\Premier\Product;

use Aspro\Functions\CAsproPremier as SolutionFunctions;
use Bitrix\Main\Config\Option;
use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\SystemException;
use CPremier as Solution;
use CPremierCache as Cache;
use CPremierRegionality as Regionality;

class Quantity
{
    public const statusCode = [
        'instock' => 'instock',
        'outstock' => 'nostock',
    ];

    public static function getFloat($quantity)
    {
        return floatval($quantity);
    }

    public static function getPositive($quantity)
    {
        return $quantity > 0 ? $quantity : 0;
    }

    protected static function getUserGroupsIds()
    {
        static $arGroupsIds;

        if (!isset($arGroupsIds)) {
            $res = \CUser::GetUserGroupList($GLOBALS['USER']->GetID());
            while ($arGroup = $res->Fetch()) {
                $arGroupsIds[] = $arGroup['GROUP_ID'];
            }
        }

        return $arGroupsIds;
    }

    public static function canShow()
    {
        static $result;

        if (!isset($result)) {
            $result = false;

            if (!Basket::isShopWindowMode()) {
                $arSHOW_QUANTITY_FOR_GROUPS = ($tmp = Option::get(Solution::moduleID, 'SHOW_QUANTITY_FOR_GROUPS', '', SITE_ID)) ? explode(',', $tmp) : [];
                if ($arSHOW_QUANTITY_FOR_GROUPS) {
                    $userGroupsIds = static::getUserGroupsIds();
                    $result = array_intersect($userGroupsIds, $arSHOW_QUANTITY_FOR_GROUPS);
                }
            }
        }

        return $result;
    }

    public static function canShowCount()
    {
        static $result;

        if (!isset($result)) {
            $result = false;

            if (static::canShow()) {
                $arSHOW_QUANTITY_COUNT_FOR_GROUPS = ($tmp = Option::get(Solution::moduleID, 'SHOW_QUANTITY_COUNT_FOR_GROUPS', '', SITE_ID)) ? explode(',', $tmp) : [];
                if ($arSHOW_QUANTITY_COUNT_FOR_GROUPS) {
                    $userGroupsIds = static::getUserGroupsIds();
                    $result = array_intersect($userGroupsIds, $arSHOW_QUANTITY_COUNT_FOR_GROUPS);
                }
            }
        }

        return $result;
    }

    public static function useWordExpression()
    {
        return Option::get(Solution::moduleID, 'USE_WORD_EXPRESSION', 'Y', SITE_ID) != 'N';
    }

    public static function show(string $statusCode, string $status, array $arOptions = [])
    {
        $arDefaultOptions = [
            'USE_SHEMA_ORG' => true,
            'IS_DETAIL' => false,
            'CLASS' => 'status-container status-icon',
            'WRAPPER' => false,
            'WRAPPER_CLASS' => '',
            'SHOW_ICON' => true,
            'ICON_CLASS' => 'status__svg-icon mb mb--1',
            'ICON_WRAPPER' => false,
            'ICON_WRAPPER_CLASS' => '',
            'ICON_SVG_PATH' => SITE_TEMPLATE_PATH.'/images/svg/catalog/item_status_icons.svg#'.$statusCode,
            'ICON_SVG_SIZE' => ['WIDTH' => 13, 'HEIGHT' => 12],
            'ICON_USE_SIZE_IN_PATH' => false,
            'TEXT_CLASS' => 'js-replace-status',
            'TEXT_WRAPPER' => false,
            'TEXT_WRAPPER_CALSS' => '',
        ];

        $bDetail = $arOptions['IS_DETAIL'];
        if ($bDetail) {
            $arDefaultOptions = array_merge(
                $arDefaultOptions,
                [
                    'CLASS' => 'status-container catalog-detail__pseudo-link link-opacity-color link-opacity-color--hover color_222',
                    'WRAPPER' => true,
                    'WRAPPER_CLASS' => 'd-block',
                    'ICON_CLASS' => 'status__svg-icon pseudo-link__icon',
                    'ICON_WRAPPER' => true,
                    'ICON_WRAPPER_CLASS' => 'icon-container line-height-0',
                    'ICON_SVG_PATH' => SITE_TEMPLATE_PATH.'/images/svg/catalog/item_status_icons.svg#'.$statusCode.'_lg',
                    'ICON_SVG_SIZE' => ['WIDTH' => 16, 'HEIGHT' => 16],
                    'ICON_USE_SIZE_IN_PATH' => false,
                    'TEXT_CLASS' => 'js-replace-status status-icon',
                    'TEXT_WRAPPER' => true,
                    'TEXT_WRAPPER_CALSS' => 'catalog-detail__pseudo-link-text',
                ]
            );
        }

        $arOptions = array_merge($arDefaultOptions, $arOptions);

        $bUseSchema = $arOptions['USE_SHEMA_ORG'];

        $class = $arOptions['CLASS'].' '.$statusCode;
        $bWrapper = $arOptions['WRAPPER'];
        $wrapperClass = $arOptions['WRAPPER_CLASS'];

        $bShowIcon = $arOptions['SHOW_ICON'];
        $iconClass = $arOptions['ICON_CLASS'];
        $bIconWrapper = $arOptions['ICON_WRAPPER'];
        $iconWrapperClass = $arOptions['ICON_WRAPPER_CLASS'];

        $textClass = $arOptions['TEXT_CLASS'].' '.$statusCode;
        $bTextWrapper = $arOptions['TEXT_WRAPPER'];
        $textWrapperClass = $arOptions['TEXT_WRAPPER_CALSS'];
        ?>
        <?if ($bUseSchema):?>
            <?=SolutionFunctions::showSchemaAvailabilityMeta($statusCode);?>
        <?endif;?>

        <?if ($bWrapper):?>
            <span class="<?=$wrapperClass;?>">
        <?endif;?>

            <span class="<?=$class;?>" data-state="<?=$statusCode;?>">
                <?if ($bShowIcon && $arOptions['ICON_SVG_PATH']):?>
                    <?if ($bIconWrapper):?>
                        <span class="<?=$iconWrapperClass;?>">
                    <?endif;?>

                        <?=Solution::showSpriteIconSvg(
                            $arOptions['ICON_SVG_PATH'].($arOptions['ICON_SVG_SIZE'] && $arOptions['ICON_USE_SIZE_IN_PATH'] ? '-'.implode('-', $arOptions['ICON_SVG_SIZE']) : ''),
                            $iconClass,
                            $arOptions['ICON_SVG_SIZE'],
                        );?>

                    <?if ($bIconWrapper):?>
                        </span>
                    <?endif;?>
                <?endif;?>

                <?if ($bTextWrapper):?>
                    <span class="<?=$textWrapperClass;?>">
                <?endif;?>

                    <span class="<?=$textClass;?>"><?=$status;?></span>

                <?if ($bTextWrapper):?>
                    </span>
                <?endif;?>
            </span>

        <?if ($bWrapper):?>
            </span>
        <?endif;?>
        <?php
    }

    public static function getStatus($arOptions = ['ITEM' => [], 'PARAMS' => [], 'TOTAL_COUNT' => 0, 'MEASURE_ID' => false, 'IS_DETAIL' => false])
    {
        return static::getStatusFromCatalog($arOptions);
    }

    public static function getStatusFromCatalog($arOptions = ['ITEM' => [], 'PARAMS' => [], 'TOTAL_COUNT' => 0, 'MEASURE_ID' => false, 'IS_DETAIL' => false])
    {
        static $arQuantityOptions;

        $arItem = $arOptions['ITEM'];

        if (!isset($arQuantityOptions)) {
            $arQuantityOptions = [
                'EXPRESSION_FOR_EXISTS' => Option::get(Solution::moduleID, 'EXPRESSION_FOR_EXISTS', GetMessage('EXPRESSION_FOR_EXISTS_DEFAULT'), SITE_ID),
                'EXPRESSION_FOR_NOTEXISTS' => Option::get(Solution::moduleID, 'EXPRESSION_FOR_NOTEXISTS', GetMessage('EXPRESSION_FOR_NOTEXISTS_DEFAULT'), SITE_ID),
                'EXPRESSION_FOR_OUT_OF_PRODUCTION_STATUS' => Option::get(Solution::moduleID, 'EXPRESSION_FOR_OUT_OF_PRODUCTION_STATUS', GetMessage('EXPRESSION_FOR_OUT_OF_PRODUCTION_STATUS_DEFAULT'), SITE_ID),
                'EXPRESSION_FOR_MIN' => Option::get(Solution::moduleID, 'EXPRESSION_FOR_MIN', GetMessage('EXPRESSION_FOR_MIN_DEFAULT'), SITE_ID),
                'EXPRESSION_FOR_MID' => Option::get(Solution::moduleID, 'EXPRESSION_FOR_MID', GetMessage('EXPRESSION_FOR_MID_DEFAULT'), SITE_ID),
                'EXPRESSION_FOR_MAX' => Option::get(Solution::moduleID, 'EXPRESSION_FOR_MAX', GetMessage('EXPRESSION_FOR_MAX_DEFAULT'), SITE_ID),
                'MAX_AMOUNT' => Option::get(Solution::moduleID, 'MAX_AMOUNT', '10', SITE_ID),
                'MIN_AMOUNT' => Option::get(Solution::moduleID, 'MIN_AMOUNT', '2', SITE_ID),
            ];
        }

        $status = $statusCode = '';

        if ($arItem['PRODUCT_ANALOG']) {
            if (!$arOptions['IS_DETAIL']) {
                $status = $arQuantityOptions['EXPRESSION_FOR_OUT_OF_PRODUCTION_STATUS'];
                $statusCode = static::statusCode['outstock'];
            }
        } elseif (static::canShow()) {
            $totalCount = $arOptions['TOTAL_COUNT'];
            $statusCode = $totalCount > 0 ? static::statusCode['instock'] : static::statusCode['outstock'];
            $status = $totalCount > 0 ? $arQuantityOptions['EXPRESSION_FOR_EXISTS'] : $arQuantityOptions['EXPRESSION_FOR_NOTEXISTS'];

            if ($totalCount > 0 && static::canShowCount()) {
                if (static::useWordExpression()) {
                    if ($totalCount > $arQuantityOptions['MAX_AMOUNT']) {
                        $status = $arQuantityOptions['EXPRESSION_FOR_MAX'];
                    } elseif ($totalCount < $arQuantityOptions['MIN_AMOUNT'] && $totalCount > 0) {
                        $status = $arQuantityOptions['EXPRESSION_FOR_MIN'];
                    } else {
                        $status = $arQuantityOptions['EXPRESSION_FOR_MID'];
                    }
                } else {
                    $status .= ': '.$totalCount;

                    if ($measureId = $arItem['PRODUCT']['MEASURE'] ?? $arItem['CATALOG_MEASURE'] ?? false) {
                        $status .= ' '.ltrim(Common::showMeasure(Common::getMeasureById($measureId)), '/');
                    }
                }
            }

            if (
                $arOptions['IS_DETAIL']
                && $arOptions['PARAMS']['CATALOG_SHOW_AMOUNT_STORES'] !== 'N'
            ) {
                $dataAmount = [
                    'ID' => $arItem['ID'],
                    'STORES' => array_diff((array) $arOptions['PARAMS']['STORES'], [], ['']),
                    'PARAMS' => [
                        'SHOW_EMPTY' => $arOptions['PARAMS']['SHOW_EMPTY_STORE'],
                        'SHOW_GENERAL' => $arOptions['PARAMS']['SHOW_GENERAL_STORE_INFORMATION'],
                        'USE_MIN' => $arOptions['PARAMS']['USE_MIN_AMOUNT'],
                        'MIN' => $arOptions['PARAMS']['MIN_AMOUNT'],
                        'FIELDS' => array_diff((array) $arOptions['PARAMS']['FIELDS'], [], ['']),
                        'USER_FIELDS' => array_diff((array) $arOptions['PARAMS']['USER_FIELDS'], [], ['']),
                        'PATH' => urlencode($arOptions['PARAMS']['STORE_PATH']),
                        'TITLE' => $arOptions['PARAMS']['MAIN_TITLE'],
                        'FILTER' => $arOptions['PARAMS']['STORES_FILTER'],
                        'ORDER' => $arOptions['PARAMS']['STORES_FILTER_ORDER'],
                    ],
                ];

                $dataAmount = $GLOBALS['APPLICATION']->ConvertCharsetArray($dataAmount, SITE_CHARSET, 'UTF-8');
                $dataAmount = json_encode($dataAmount);
                $dataAmount = htmlspecialcharsbx($dataAmount);

                $bUseStore = $arOptions['PARAMS']['USE_STORE'] === 'Y';

                $status .= ' <span><span class="status-amount--stores link-opacity-color link-opacity-color--hover'.($bUseStore ? ' dotted animate-load color_dark' : '').'"'.($bUseStore ? ' data-event="jqm" data-name="stores" data-param-form_id="stores"' : '').' data-param-amount="'.$dataAmount.'"></span></span>';
            }
        }

        return [
            'NAME' => $status,
            'CODE' => $statusCode,
        ];
    }

    public static function getTotalCount($arOptions = ['ITEM' => [], 'PARAMS' => []])
    {
        return static::getTotalCountFromCatalog($arOptions);
    }

    public static function getTotalCountFromCatalog($arOptions = ['ITEM' => [], 'PARAMS' => []])
    {
        $totalCount = 0;

        $arItem = $arOptions['ITEM'];
        $arParams = $arOptions['PARAMS'];

        // normalize STORES
        if ($arParams['STORES']) {
            foreach ($arParams['STORES'] as $key => $store) {
                if (!$store) {
                    unset($arParams['STORES'][$key]);
                }
            }
        }

        if ($arParams['USE_REGION'] === 'Y' && $arParams['STORES']) {
            $arSelect = ['ID', 'PRODUCT_AMOUNT'];
            $arFilter = ['ID' => $arParams['STORES'], '>PRODUCT_AMOUNT' => 0];

            if ($arItem['OFFERS']) {
                $arOffers = array_column($arItem['OFFERS'], 'ID');

                if ($arOffers) {
                    $quantity = 0;

                    $rsStore = static::CCatalogStore_GetList([], array_merge($arFilter, ['PRODUCT_ID' => $arOffers]), false, false, $arSelect);
                    foreach ($rsStore as $arStore) {
                        $quantity += $arStore['PRODUCT_AMOUNT'];
                    }

                    $totalCount = $quantity;
                }
            } elseif (isset($arItem['PRODUCT']['TYPE']) && $arItem['PRODUCT']['TYPE'] == 2) {
                if (!$arItem['SET_ITEMS']) {
                    $arItem['SET_ITEMS'] = [];

                    if ($arSets = \CCatalogProductSet::getAllSetsByProduct($arItem['ID'], 1)) {
                        $arSets = reset($arSets);

                        foreach ($arSets['ITEMS'] as $v) {
                            $v['ID'] = $v['ITEM_ID'];
                            unset($v['ITEM_ID']);
                            $arItem['SET_ITEMS'][] = $v;
                        }
                    }
                }

                $arProductSet = $arItem['SET_ITEMS'] ? array_column($arItem['SET_ITEMS'], 'ID') : [];

                if ($arProductSet) {
                    $arSelect[] = 'ELEMENT_ID';
                    $quantity = [];
                    $totalCount = 0;

                    $rsStore = static::CCatalogStore_GetList([], array_merge($arFilter, ['PRODUCT_ID' => $arProductSet]), false, false, $arSelect);
                    foreach ($rsStore as $arStore) {
                        $quantity[$arStore['ELEMENT_ID']] += $arStore['PRODUCT_AMOUNT'];
                    }
                    if ($quantity) {
                        foreach ($arItem['SET_ITEMS'] as $v) {
                            if (!$v['QUANTITY']) {
                                continue;
                            }
                            $quantity[$v['ID']] /= $v['QUANTITY'];
                            $quantity[$v['ID']] = floor($quantity[$v['ID']]);
                        }
                        $totalCount = min($quantity);
                    }
                }
            } else {
                $quantity = 0;
                $rsStore = static::CCatalogStore_GetList([], array_merge($arFilter, ['PRODUCT_ID' => $arItem['ID']]), false, false, $arSelect);
                foreach ($rsStore as $arStore) {
                    $quantity += $arStore['PRODUCT_AMOUNT'];
                }

                $totalCount = $quantity;
            }
        } else {
            if ($arItem['OFFERS']) {
                foreach ($arItem['OFFERS'] as $arOffer) {
                    $totalCount += static::getPositive($arOffer['CATALOG_QUANTITY']);
                }
            } else {
                $catalogQuantity = $arItem['~CATALOG_QUANTITY'] && $arItem['~CATALOG_QUANTITY'] != $arItem['CATALOG_QUANTITY'] ? $arItem['~CATALOG_QUANTITY'] : $arItem['CATALOG_QUANTITY'];
                $totalCount += static::getPositive($catalogQuantity);
            }
        }

        // event for manipulation total quantity
        foreach (GetModuleEvents(Solution::moduleID, 'OnAspro'.ucfirst(__FUNCTION__), true) as $arEvent) {
            ExecuteModuleEventEx($arEvent, [$arItem, $arParams, &$totalCount]);
        }

        return static::getFloat($totalCount);
    }

    public static function getStoresAmount(array $ids, array $stores = [])
    {
        $arResult = [];

        if (!Loader::includeModule('catalog')) {
            throw new SystemException('Error include catalog');
        }

        if (!$stores) {
            $stores = explode(',', Solution::GetFrontParametrValue('STORES'));

            $arRegion = Regionality::getCurrentRegion();
            if ($arRegion) {
                if (
                    array_key_exists('LIST_STORES', $arRegion)
                    && $arRegion['LIST_STORES']
                ) {
                    if (reset($arRegion['LIST_STORES']) !== 'component') {
                        $stores = $arRegion['LIST_STORES'];
                    }
                }
            }
        }

        if ($stores) {
            foreach ($stores as $i => $store) {
                if (!$store) {
                    unset($stores[$i]);
                }
            }

            $stores = array_values($stores);
        }

        foreach ($ids as $id) {
            if ($id <= 0) {
                continue;
            }

            $iterator = \Bitrix\Catalog\Model\Product::getList([
                'select' => [
                    'ID',
                    'QUANTITY',
                    'TYPE',
                    'BUNDLE',
                ],
                'filter' => [
                    '=ID' => $id,
                ],
            ]);
            $arProduct = $iterator->fetch();
            if (!$arProduct) {
                continue;
            }

            $arResult[$id] = '';
            if ($stores) {
                $arProductStores = [];

                if (!$arProduct['TYPE']) {
                    $arProduct['TYPE'] = 1;
                }

                if ($arProduct['TYPE'] == 2) {
                    if ($arSets = \CCatalogProductSet::getAllSetsByProduct($id, 1)) {
                        $arSets = reset($arSets);

                        $arProductSet = $arSets['ITEMS'] ? array_column($arSets['ITEMS'], 'ITEM_ID') : [];

                        $arFilter = [
                            'PRODUCT_ID' => $arProductSet,
                            'ISSUING_CENTER' => 'Y',
                        ];
                        if ($stores) {
                            $arFilter['ID'] = $stores;
                        }

                        $arQuantity = [];
                        $rsStore = static::CCatalogStore_GetList(
                            [],
                            $arFilter,
                            false,
                            false,
                            [
                                'ID',
                                'ELEMENT_ID',
                                'PRODUCT_AMOUNT',
                            ]
                        );
                        foreach ($rsStore as $arStore) {
                            if (!isset($arQuantity[$arStore['ID']])) {
                                $arQuantity[$arStore['ID']] = [];
                            }

                            $arQuantity[$arStore['ID']][$arStore['ELEMENT_ID']] = $arStore['PRODUCT_AMOUNT'];
                        }

                        if ($arQuantity) {
                            foreach ($arQuantity as $storeId => &$q) {
                                foreach ($arSets['ITEMS'] as $v) {
                                    $q[$v['ITEM_ID']] /= $v['QUANTITY'];
                                    $q[$v['ITEM_ID']] = floor($q[$v['ITEM_ID']]);
                                }

                                $q = min($q);
                                if ($q > 0) {
                                    $arProductStores[] = $storeId;
                                }
                            }
                            unset($q);
                        }
                    }
                } elseif ($arProduct['TYPE'] == 3) {
                    $res = \CCatalogSKU::getOffersList([$arProduct['ID']], 0, [], ['ID'], []);
                    if ($res && $res[$arProduct['ID']]) {
                        $arOffersIds = array_keys($res[$arProduct['ID']]);

                        $arFilter = [
                            'PRODUCT_ID' => $arOffersIds,
                            'ISSUING_CENTER' => 'Y',
                        ];
                        if ($stores) {
                            $arFilter['ID'] = $stores;
                        }

                        $rsStore = static::CCatalogStore_GetList(
                            [],
                            $arFilter,
                            false,
                            false,
                            [
                                'ID',
                                'PRODUCT_AMOUNT',
                            ]
                        );
                        foreach ($rsStore as $arStore) {
                            if ($arStore['PRODUCT_AMOUNT'] > 0) {
                                $arProductStores[] = $arStore['ID'];
                            }
                        }
                    }
                } else {
                    $arFilter = [
                        'PRODUCT_ID' => $arProduct['ID'],
                        'ISSUING_CENTER' => 'Y',
                    ];
                    if ($stores) {
                        $arFilter['ID'] = $stores;
                    }

                    $rsStore = static::CCatalogStore_GetList(
                        [],
                        $arFilter,
                        false,
                        false,
                        [
                            'ID',
                            'PRODUCT_AMOUNT',
                        ]
                    );
                    foreach ($rsStore as $arStore) {
                        if ($arStore['PRODUCT_AMOUNT'] > 0) {
                            $arProductStores[] = $arStore['ID'];
                        }
                    }
                }

                $arProductStores = array_unique($arProductStores);

                if ($arProductStores) {
                    $count = count($arProductStores);
                    $amount_shops = SolutionFunctions::declOfNum(
                        $count,
                        [
                            Loc::getMessage('CATALOG_STORES_AMOUNT_SHOPS0'),
                            Loc::getMessage('CATALOG_STORES_AMOUNT_SHOPS1'),
                            Loc::getMessage('CATALOG_STORES_AMOUNT_SHOPS2'),
                        ]
                    );

                    $arResult[$id] = Loc::getMessage('CATALOG_STORES_AMOUNT', [
                        '#AMOUNT_SHOPS#' => $amount_shops,
                    ]);
                } else {
                    $arResult[$id] = Loc::getMessage('CATALOG_STORES_NO_AMOUNT');
                }
            }
        }

        return $arResult;
    }

    /**
     * This method is simply wrapper on CCatalogStore::GetList
     * which uses methods of "d7 core" if module version support them.
     */
    public static function CCatalogStore_GetList(
        $arOrder = ['SORT' => 'ASC'],
        $arFilter = [],
        $arGroupBy = false,
        $arNavStartParams = false,
        $arSelectFields = [],
    ) {
        $arRes = $dbRes = [];
        $arResultGroupBy = ['GROUP' => $arGroupBy['GROUP'], 'MULTI' => $arGroupBy['MULTI'], 'RESULT' => $arSelectFields['RESULT']];
        $arGroupBy = (isset($arGroupBy['BX']) ? $arGroupBy['BX'] : $arGroupBy);

        if (Solution::checkVersionModule('17.0.4', 'catalog')) {
            $getListParams = $arRuntimeFields = [];
            $storeClass = empty($arSelectFields) ? '\Bitrix\Catalog\StoreTable' : '\Bitrix\Catalog\StoreProductTable';
            $oldFieldsList = [
                'PRODUCT_AMOUNT' => 'AMOUNT',
                'ID' => 'STORE_ID',
                'ELEMENT_ID' => 'PRODUCT_ID',
            ];

            if (!empty($arFilter)) {
                $getListParams['filter'] = $arFilter;

                foreach ($arSelectFields as $arField) {
                    if (isset($oldFieldsList[$arField]) && !isset($arRuntimeFields[$arField])) {
                        $arRuntimeFields[$arField] = new \Bitrix\Main\Entity\ExpressionField($arField, $oldFieldsList[$arField]);
                    }
                }
            }
            if (!empty($arGroupBy)) {
                $getListParams['group'] = $arGroupBy;
            }

            if (!empty($arOrder)) {
                $getListParams['order'] = $arOrder;
            }

            if (!empty($arSelectFields)) {
                $getListParams['select'] = $arSelectFields;
                $getListParams['filter']['STORE.ACTIVE'] = 'Y';

                if ($getListParams['filter']['ISSUING_CENTER']) {
                    $getListParams['filter']['STORE.ISSUING_CENTER'] = $getListParams['filter']['ISSUING_CENTER'];
                    unset($getListParams['filter']['ISSUING_CENTER']);
                }

                foreach ($arSelectFields as $arField) {
                    if (isset($oldFieldsList[$arField]) && !isset($arRuntimeFields[$arField])) {
                        $arRuntimeFields[$arField] = new \Bitrix\Main\Entity\ExpressionField($arField, $oldFieldsList[$arField]);
                    }
                }
            }

            if (!empty($arRuntimeFields)) {
                $getListParams['runtime'] = array_values($arRuntimeFields);
            }

            if (!empty($arNavStartParams)) {
                if (isset($arNavStartParams['nPageSize'])) {
                    $getListParams['limit'] = $arNavStartParams['nPageSize'];
                }

                if (isset($arNavStartParams['iNumPage'])) {
                    $getListParams['offset'] = $arNavStartParams['iNumPage'];
                }
            }

            $dbRes = $storeClass::getList($getListParams);
        } else {
            $dbRes = \CCatalogStore::GetList($arOrder, $arFilter, $arGroupBy, $arNavStartParams, $arSelectFields);
        }

        while ($item = $dbRes->Fetch()) {
            $arRes[] = $item;
        }

        if ($arResultGroupBy['MULTI'] || $arResultGroupBy['GROUP'] || $arResultGroupBy['RESULT']) {
            $arRes = Cache::GroupArrayBy($arRes, $arResultGroupBy);
        }

        return $arRes;
    }
}
