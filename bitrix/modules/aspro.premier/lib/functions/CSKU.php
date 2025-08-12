<?php

namespace Aspro\Premier\Functions;

use Aspro\Premier\Product;
use Bitrix\Highloadblock\HighloadBlockTable;
use Bitrix\Iblock;
use Bitrix\Main;
use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Type\Collection;
use CPremier as Solution;
use CPremierCache as SolutionCache;

Loc::loadMessages(__FILE__);

if (!class_exists('CSKU')) {
    /**
     * Class for manipulate sku items.
     */
    class CSKU
    {
        /**
         * @var string MODULE_ID solution CODE
         * @var string linkCodeProp Code linked property
         * @var number selectedItem ID selected item after sort
         * @var array  linkedProp All info linked property
         * @var array  treeProps Tree props by item
         * @var array  props All tree props form params
         * @var array  items All items
         * @var array  currentItem Selected item
         * @var array  config Params
         * @var array  pricesType
         * @var array  matrix
         */
        public const MODULE_ID = Solution::moduleID;

        public $props = [];
        public $needPropValues = [];
        public $items = [];
        public $linkedProp = [];
        public $treeProps = [];
        public $currentItem = [];
        public $config = [];
        public $pricesType = [];
        public $matrix = [];
        public $linkCodeProp = '';
        private $selectedItem = 0;

        protected static $highLoadInclude;
        public static $LINK_PROP = 'CML2_LINK';

        public function __construct(array $arOptions = [])
        {
            $arDefaultOptions = [
                'USE_CATALOG_SKU' => false,
                'ORDER_VIEW' => false,
                'SHOW_ONE_CLICK_BUY' => 'N',
                'USE_REGION' => 'N',
                'DISPLAY_COMPARE' => false,
                'SHOW_FAVORITE' => false,
                'DISPLAY_UNSUBSCRIBE' => 'N',
                'USE_FAST_VIEW_PAGE_DETAIL' => 'NO',
                'LINK_SKU_PROP_CODE' => 'LINK_SKU',
                'LINK_SKU_PROP_CODE' => 'CML2_LINK',
                'LINK_SKU_PROP_CODE' => '',
                'SKU_SORT_FIELD' => 'sort',
                'SKU_SORT_ORDER' => 'asc',
                'SKU_SORT_FIELD2' => 'name',
                'SKU_SORT_ORDER2' => 'asc',
                'SKU_PROPERTY_CODE' => ['FILTER_PRICE', 'FORM_ORDER', 'PRICE_CURRENCY'],
                'SKU_TREE_PROPS' => [],
                'SKU_SHOW_PREVIEW_PICTURE_PROPS' => explode(',', Solution::GetBackParametrsValues(SITE_ID)['CATALOG_SKU_SHOW_PREVIEW_PICTURE_PROPS']),
                'STORES' => [],
                'SHOW_HINTS' => 'N',
                'ADD_PROPERTIES_TO_BASKET' => 'N',
                'PARTIAL_PRODUCT_PROPERTIES' => 'N',
                'OFFERS_CART_PROPERTIES' => [],
                'USE_PRODUCT_QUANTITY' => 'Y',
                'PROPERTIES_DISPLAY_TYPE' => 'TABLE',

                'USE_STORE' => 'Y',
                'SHOW_EMPTY_STORE' => 'Y',
                'CATALOG_SHOW_AMOUNT_STORES' => 'Y',
                'SHOW_GENERAL_STORE_INFORMATION' => 'N',
                'USE_MIN_AMOUNT' => 'N',
                'MIN_AMOUNT' => 10,
                'FIELDS' => [],
                'USER_FIELDS' => [],
                'STORE_PATH' => '',
                'MAIN_TITLE' => '',
                'STORES_FILTER' => [],
                'STORES_FILTER_ORDER' => [],
                'PRICE_VAT_INCLUDE' => 'Y',
                'CONVERT_CURRENCY' => 'Y',
                'CURRENCY_ID' => 'RUB',
                'CACHE_GROUPS' => 'N',
                'CACHE_TIME' => '86400',
                'COMPATIBLE_MODE' => 'Y',
                'USE_PRICE_COUNT' => true,
                'SHOW_PRICE_COUNT' => 1,
                'IBINHERIT_TEMPLATES' => [],
                'SET_SKU_TITLE' => 'Y',
            ];

            if ($arOptions['SKU_PROPERTY_CODE']) {
                $arOptions['SKU_PROPERTY_CODE'] = array_merge(
                    $arDefaultOptions['SKU_PROPERTY_CODE'],
                    $arOptions['SKU_PROPERTY_CODE']
                );
            }

            $arOptions['SKU_SORT_FIELD'] = $arOptions['OFFERS_SORT_FIELD'] ?? $arOptions['SKU_SORT_FIELD'];
            $arOptions['SKU_SORT_ORDER'] = $arOptions['OFFERS_SORT_ORDER'] ?? $arOptions['SKU_SORT_ORDER'];
            $arOptions['SKU_SORT_FIELD2'] = $arOptions['OFFERS_SORT_FIELD2'] ?? $arOptions['SKU_SORT_FIELD2'];
            $arOptions['SKU_SORT_ORDER2'] = $arOptions['OFFERS_SORT_ORDER2'] ?? $arOptions['SKU_SORT_ORDER2'];

            $arConfig = array_merge($arDefaultOptions, $arOptions);
            $arConfig['USE_PRICE_COUNT'] = $arConfig['USE_PRICE_COUNT'] ? 'Y' : 'N';

            if ($arConfig['IBINHERIT_TEMPLATES']) {
                $arConfig['IBINHERIT_TEMPLATES'] = [
                    'ELEMENT_PAGE_TITLE' => $arConfig['IBINHERIT_TEMPLATES']['SKU_PAGE_TITLE'] ?? $arConfig['IBINHERIT_TEMPLATES']['ELEMENT_PAGE_TITLE'] ?? '',
                    'ELEMENT_PREVIEW_PICTURE_FILE_ALT' => $arConfig['IBINHERIT_TEMPLATES']['SKU_PREVIEW_PICTURE_FILE_ALT'] ?? $arConfig['IBINHERIT_TEMPLATES']['ELEMENT_PREVIEW_PICTURE_FILE_ALT'] ?? '',
                    'ELEMENT_PREVIEW_PICTURE_FILE_TITLE' => $arConfig['IBINHERIT_TEMPLATES']['SKU_PREVIEW_PICTURE_FILE_TITLE'] ?? $arConfig['IBINHERIT_TEMPLATES']['ELEMENT_PREVIEW_PICTURE_FILE_TITLE'] ?? '',
                ];
            }

            $this->linkCodeProp = self::$LINK_PROP;
            if ($arConfig['LINK_SKU_PROP_CODE']) {
                $this->linkCodeProp = $arConfig['LINK_SKU_PROP_CODE'];
            }
            $this->config = \array_intersect_key($arConfig, $arDefaultOptions);
        }

        public function getLinkCodeProp()
        {
            return $this->linkCodeProp;
        }

        public static function hasSKU($arItem, $arParams)
        {
            if (Solution::isSaleMode()) {
                return isset($arItem['OFFERS']) && $arItem['OFFERS'];
            } elseif (is_array($arParams) && $arParams) {
                $arFilter = [
                    'PROPERTY_'.self::$LINK_PROP => $arItem['ID'],
                    'ACTIVE' => 'Y',
                    'IBLOCK_ID' => $arParams['SKU_IBLOCK_ID'],
                ];

                return (bool) SolutionCache::CIBlockElement_GetList(
                    [
                        'CACHE' => [
                            'TAG' => SolutionCache::GetIBlockCacheTag($arFilter['IBLOCK_ID']),
                            'GROUP' => 'ID',
                            'MULTI' => 'N',
                        ],
                    ],
                    $arFilter,
                    false,
                    false,
                    ['ID']
                );
            }

            return false;
        }

        /**
         * Check visible and value in LINK_SKU property.
         *
         * @param array $arProperties DISPLAY_PROPERTIES
         *
         * @return bool
         */
        private function checkItemLinkProp(array $arProperties = [])
        {
            $bCheck = false;
            if (
                $arProperties
                && (
                    isset($arProperties[$this->linkCodeProp])
                    && \is_array($arProperties[$this->linkCodeProp])
                    && $arProperties[$this->linkCodeProp]['VALUE']
                )
            ) {
                $bCheck = true;
            }

            return $bCheck;
        }

        /**
         * Set $this->linkedProp from LINK_SKU property.
         *
         * @param array $arProperties DISPLAY_PROPERTIES
         */
        public function setLinkedPropFromDisplayProps(array $arProperties = [])
        {
            if ($this->checkItemLinkProp($arProperties)) {
                $this->linkedProp = $arProperties[$this->linkCodeProp];
                unset($this->linkedProp['LINK_ELEMENT_VALUE']);
            } else {
                $this->linkedProp = [];
            }
        }

        /**
         * Set $this->linkedProp from custom array.
         */
        public function setLinkedPropFromArray(array $arFields = [])
        {
            $this->linkedProp = $arFields;
        }

        /**
         * Use CIBlockPriceTools::GetCatalogPrices in $this->pricesType.
         */
        public function getCatalogPricesType(array $arPricesCode = [])
        {
            $this->pricesType = \CIBlockPriceTools::GetCatalogPrices(false, $arPricesCode);
        }

        /**
         * Use CIBlockPriceTools::GetItemPrices for $this->items.
         */
        public function setCatalogPrices()
        {
            $arCurrencyParams = [];
            $bPriceVat = $this->config['PRICE_VAT_INCLUDE'] === true || $this->config['PRICE_VAT_INCLUDE'] === 'true';
            if ($this->config['CONVERT_CURRENCY'] === 'Y') {
                $arCurrencyParams['CURRENCY_ID'] = $this->config['CURRENCY_ID'];
            }

            if ($this->items && $this->pricesType) {
                foreach ($this->items as $key => $arItem) {
                    $this->items[$key]['PRICES'] = \CIBlockPriceTools::GetItemPrices($arItem['IBLOCK_ID'], $this->pricesType, $arItem, $bPriceVat, $arCurrencyParams);
                }
            }
        }

        /**
         * Set OID for offers detail page url.
         */
        public function setDetailURL(string $url): void
        {
            if ($this->items) {
                $oid = Solution::GetFrontParametrValue('CATALOG_OID');
                foreach ($this->items as $key => $arItem) {
                    if (!$arItem['DETAIL_PAGE_URL']) {
                        $this->items[$key]['DETAIL_PAGE_URL'] = $url.'?'.$oid.'='.$arItem['ID'];
                    }
                }
            }
        }

        /**
         * Reset items variables.
         */
        private function resetItems()
        {
            $this->items = [];
            $this->currentItem = [];
            $this->treeProps = [];
            $this->matrix = [];
        }

        /**
         * Set all items from Offers.
         *
         * @param array $arItems Offers
         */
        public function setItems(array $arItems)
        {
            $this->resetItems();
            $this->items = $this->setKeyArrayById($arItems);

            // $this->getMatrix();
        }

        /**
         * Set key by ItemID.
         *
         * @return array
         */
        public function setKeyArrayById(array $arItems)
        {
            $arFormatedItems = [];
            foreach ($arItems as $arItem) {
                $arFormatedItems[$arItem['ID']] = $arItem;
            }

            return $arFormatedItems;
        }

        /**
         * Get all items from sku iblock by property LINK_SKU.
         *
         * @return array [['SECTION_ID' => ['ITEMS' => []]] | []
         */
        public function getItemsByProperty()
        {
            $this->resetItems();
            if ($this->linkedProp && $this->linkedProp['VALUE']) {
                $arFilter = [
                    'ID' => $this->linkedProp['VALUE'],
                    'ACTIVE' => 'Y',
                    'IBLOCK_ID' => $this->linkedProp['LINK_IBLOCK_ID'],
                ];
                $this->getItemsByFilter($arFilter);
                $this->getItemsProps();
                $this->getMatrix();
            }
        }

        /**
         * Get all items by filter.
         *
         * @return array
         */
        public function getItemsByFilter(array $arFilter = [], array $arSelect = [], bool $bNeedSort = true)
        {
            $this->resetItems();
            $arDefaultSelect = ['ID', 'IBLOCK_ID', 'NAME', 'SORT', 'PREVIEW_PICTURE', 'DETAIL_PICTURE'];
            if (!$arFilter['IBLOCK_ID']) {
                return [];
            }
            $iblockID = $arFilter['IBLOCK_ID'];
            if ($bNeedSort) {
                $arSort = [
                    $this->config['SKU_SORT_FIELD'] => $this->config['SKU_SORT_ORDER'],
                    $this->config['SKU_SORT_FIELD2'] => $this->config['SKU_SORT_ORDER2'],
                ];
            } else {
                $arSort = [
                    'ID' => 'ASC',
                ];
            }
            $arSelect = array_merge($arDefaultSelect, $arSelect);
            $this->items = SolutionCache::CIBlockElement_GetList(
                array_merge(
                    $arSort,
                    [
                        'CACHE' => [
                            'TAG' => SolutionCache::GetIBlockCacheTag($iblockID),
                            'GROUP' => 'ID',
                            'MULTI' => 'N',
                        ],
                    ]
                ),
                $arFilter,
                false,
                false,
                $arSelect
            );
        }

        /**
         * Get properties by loop items.
         *
         * @return array
         */
        public function getItemsProps(?int $iblockID = null)
        {
            if ($this->items && $this->config['SKU_PROPERTY_CODE']) {
                $arProps = [];
                \CIBlockElement::GetPropertyValuesArray(
                    $arProps,
                    $iblockID ?? $this->linkedProp['LINK_IBLOCK_ID'],
                    [
                        'ID' => \array_keys($this->items),
                    ],
                    [
                        'CODE' => $this->config['SKU_PROPERTY_CODE'],
                    ]
                );
                if ($arProps) {
                    foreach ($arProps as $key => $arProp) {
                        if ($this->items[$key]) {
                            $this->items[$key]['DISPLAY_PROPERTIES'] = $arProp;

                            if (!$this->items[$key]['DISPLAY_PROPERTIES']['CML2_ARTICLE'] && $this->items[$key]['DISPLAY_PROPERTIES']['ARTICLE']) {
                                $this->items[$key]['DISPLAY_PROPERTIES']['CML2_ARTICLE'] = $this->items[$key]['DISPLAY_PROPERTIES']['ARTICLE'];
                            }
                        }
                    }
                }
            }
        }

        /**
         * Get tree props value in item.
         *
         * @return array
         */
        public function getMatrix()
        {
            if ($this->items) {
                $arMatrix = $arRow = [];
                $arPropsCode = array_keys($this->props);

                $arMatrixFields = array_fill_keys($arPropsCode, false);

                foreach ($this->items as $key => $arItem) {
                    foreach ($arPropsCode as $codeProp) {
                        $arCell = [
                            'VALUE' => 0,
                            'SORT' => PHP_INT_MAX,
                            'NA' => true,
                        ];
                        if (isset($arItem['DISPLAY_PROPERTIES'][$codeProp])) {
                            $arMatrixFields[$codeProp] = true;
                            $arCell['NA'] = false;

                            if ($this->props[$codeProp]['USER_TYPE'] == 'directory') {
                                $intValue = $this->props[$codeProp]['XML_MAP'][$arItem['DISPLAY_PROPERTIES'][$codeProp]['VALUE']];
                                $arCell['VALUE'] = $intValue;
                            } elseif ($this->props[$codeProp]['PROPERTY_TYPE'] == 'L') {
                                $arCell['VALUE'] = intval($arItem['DISPLAY_PROPERTIES'][$codeProp]['VALUE_ENUM_ID']);
                            } elseif ($this->props[$codeProp]['PROPERTY_TYPE'] == 'E') {
                                $arCell['VALUE'] = intval($arItem['DISPLAY_PROPERTIES'][$codeProp]['VALUE']);
                            }
                            $arCell['SORT'] = $this->props[$codeProp]['VALUES'][$arCell['VALUE']]['SORT'];
                        }
                        $arRow[$codeProp] = $arCell;
                    }
                    $arMatrix[$key] = $arRow;

                    \CIBlockPriceTools::clearProperties($this->items[$key]['DISPLAY_PROPERTIES'], \array_keys($this->props));
                }

                $this->matrix = [
                    'ITEMS' => $arMatrix,
                    'FIELDS' => $arMatrixFields,
                ];

                $this->setFormattedTreeProps();
                $this->clearHiddenProps();
            }
        }

        /**
         * Remove props in treeProps with flag 'VISIBLE' => 'N'.
         *
         * @return array
         */
        private function clearHiddenProps()
        {
            if ($this->treeProps) {
                $this->treeProps = array_filter($this->treeProps, function ($value) {
                    return $value['VISIBLE'] !== 'N';
                });
            }
        }

        /**
         * Set tree props with value by matrix.
         *
         * @return array
         */
        private function setFormattedTreeProps()
        {
            $arPropSKU = $arItem['OFFERS_PROPS_JS'] = $arSortFields = [];

            foreach (array_keys($this->props) as $codeProp) {
                $boolExist = $this->matrix['FIELDS'][$codeProp];

                foreach ($this->matrix['ITEMS'] as $keyOffer => $arRow) {
                    if ($boolExist) {
                        if (!isset($this->items[$keyOffer]['TREE'])) {
                            $this->items[$keyOffer]['TREE'] = [];
                        }
                        $this->items[$keyOffer]['TREE']['PROP_'.$this->props[$codeProp]['ID']] = (int) $this->matrix['ITEMS'][$keyOffer][$codeProp]['VALUE'];
                        $this->items[$keyOffer]['SKU_SORT_'.$codeProp] = $this->matrix['ITEMS'][$keyOffer][$codeProp]['SORT'];

                        $arSortFields['SKU_SORT_'.$codeProp] = SORT_NUMERIC;

                        $arPropSKU[$codeProp][$this->matrix['ITEMS'][$keyOffer][$codeProp]['VALUE']] = $this->props[$codeProp]['VALUES'][$this->matrix['ITEMS'][$keyOffer][$codeProp]['VALUE']];
                    } else {
                        unset($this->matrix['ITEMS'][$keyOffer][$codeProp]);
                    }
                }
                if ($arPropSKU[$codeProp] && array_column($arPropSKU[$codeProp], 'ID')) {
                    Collection::sortByColumn($arPropSKU[$codeProp], ['SORT' => [SORT_NUMERIC, SORT_ASC], 'NAME' => [SORT_NUMERIC, SORT_ASC]]); // sort sku prop values

                    $this->treeProps[$codeProp] = [
                        'ID' => $this->props[$codeProp]['ID'],
                        'CODE' => $this->props[$codeProp]['CODE'],
                        'NAME' => $this->props[$codeProp]['NAME'],
                        'SORT' => $this->props[$codeProp]['SORT'],
                        'HINT' => $this->props[$codeProp]['HINT'],
                        'PROPERTY_TYPE' => $this->props[$codeProp]['PROPERTY_TYPE'],
                        'USER_TYPE' => $this->props[$codeProp]['USER_TYPE'],
                        'LINK_IBLOCK_ID' => $this->props[$codeProp]['LINK_IBLOCK_ID'],
                        'SHOW_MODE' => $this->props[$codeProp]['SHOW_MODE'],
                        'SHOW_PREVIEW_PICTURE' => $this->props[$codeProp]['SHOW_PREVIEW_PICTURE'],
                        'VALUES' => $arPropSKU[$codeProp],
                    ];
                }
            }

            $this->setActivePropsValue();
        }

        /**
         * Set selected item ID.
         *
         * @param number $number ID item
         */
        public function setSelectedItem($number)
        {
            if ((int) $number) {
                $this->selectedItem = $number;
            }
        }

        /**
         * Set active class in props value by selected item.
         *
         * @return array
         */
        private function setActivePropsValue()
        {
            $arFilter = [];
            $arCurrentOffer = current($this->items);
            if ($this->selectedItem && $this->items[$this->selectedItem]) {
                $arCurrentOffer = $this->items[$this->selectedItem];
            }
            $this->currentItem = $arCurrentOffer;

            foreach ($this->treeProps as $key => $arProp) {
                $strName = 'PROP_'.$arProp['ID'];
                $arShowValues = $this->GetRowValues($arFilter, $strName);

                if (in_array($arCurrentOffer['TREE'][$strName], $arShowValues)) {
                    $arFilter[$strName] = $arCurrentOffer['TREE'][$strName];
                } else {
                    $arFilter[$strName] = $arShowValues[0];
                }

                $this->UpdateRow($arFilter[$strName], $arShowValues, $this->treeProps[$key]);
            }
        }

        /**
         * Get visible props value.
         *
         * @param array $arFilter
         */
        public static function GetCanBuy($arFilter, $arItem)
        {
            $boolSearch = false;
            $boolOneSearch = true;

            foreach ($arItem['OFFERS'] as $arOffer) {
                $boolOneSearch = true;
                foreach ($arFilter as $propName => $filter) {
                    if ($filter !== $arOffer['TREE'][$propName]) {
                        $boolOneSearch = false;
                        break;
                    }
                }

                if ($boolOneSearch) {
                    $boolSearch = true;
                    break;
                }
            }

            return $boolSearch;
        }

        /**
         * Set active class in props value by selected item.
         *
         * @param array  $arFilter
         * @param string $index    Property code
         *
         * @return array
         */
        private function GetRowValues($arFilter, $index)
        {
            $arValues = [];
            $boolSearch = false;
            $boolOneSearch = true;

            if (!$arFilter) {
                if ($this->items) {
                    foreach ($this->items as $arOffer) {
                        if (!in_array($arOffer['TREE'][$index], $arValues)) {
                            $arValues[] = $arOffer['TREE'][$index];
                        }
                    }
                }
                $boolSearch = true;
            } else {
                if ($this->items) {
                    foreach ($this->items as $arOffer) {
                        $boolOneSearch = true;
                        foreach ($arFilter as $propName => $filter) {
                            if ($filter !== $arOffer['TREE'][$propName]) {
                                $boolOneSearch = false;
                                break;
                            }
                        }
                        if ($boolOneSearch) {
                            if (!in_array($arOffer['TREE'][$index], $arValues)) {
                                $arValues[] = $arOffer['TREE'][$index];
                            }
                            $boolSearch = true;
                        }
                    }
                }
            }

            return $boolSearch ? $arValues : false;
        }

        /**
         * Update classes in tree props value.
         *
         * @param array $arFilter
         *
         * @return array
         */
        private function UpdateRow($arFilter, $arShowValues, &$arProp)
        {
            $isCurrent = false;
            $showI = 0;

            if ($arProp['VALUES']) {
                foreach ($arProp['VALUES'] as $key => &$arValue) {
                    $value = $arValue['ID'];
                    // $isCurrent = ($value === $arFilter && $value != 0);
                    $isCurrent = ($value === $arFilter);

                    /*if (in_array($value, $arCanBuyValues)) {
                        $arProp['VALUES'][$key]['CLASS'] = ($isCurrent ? 'active' : '');
                    } else {
                        $arProp['VALUES'][$key]['CLASS'] = ($isCurrent ? 'active missing' : 'missing');
                    }*/
                    $arProp['VALUES'][$key]['CLASS'] = ($isCurrent ? 'active' : '');

                    $arProp['VALUES'][$key]['STYLE'] = 'style="display: none"';
                    // $arProp['VALUES'][$key]['VISIBLE'] = 'N';

                    if (in_array($value, $arShowValues)) {
                        $arProp['VALUES'][$key]['STYLE'] = '';
                        $arProp['VALUES'][$key]['VISIBLE'] = '';

                        if ($value != 0) {
                            ++$showI;
                        }
                    }

                    if ($isCurrent) {
                        $arProp['VALUE'] = $arProp['VALUES'][$key]['NAME'];
                    }

                    if ($arProp['SHOW_PREVIEW_PICTURE']) {
                        $this->setPropertyImgFromSkuPreviewImage($arValue, $arProp);
                    }
                }
                if (!$showI) {
                    $arProp['STYLE'] = 'style="display: none"';
                    // $arProp['VISIBLE'] = 'N';
                    $arProp['VISIBLE'] = '';
                } else {
                    $arProp['STYLE'] = 'style=""';
                    $arProp['VISIBLE'] = '';
                }
            }
        }

        private function setPropertyImgFromSkuPreviewImage(&$arValue, $arProp)
        {
            foreach ($this->items as $arItem) {
                if ($arValue['ID'] == $arItem['TREE']['PROP_'.$arProp['ID']]) {
                    $picture = $arItem['PREVIEW_PICTURE_FIELD'] ?: $arItem['PREVIEW_PICTURE'];

                    if ($picture) {
                        $arValue['PICT'] = $picture;
                        break;
                    }
                }
            }
        }

        /**
         * Get tree props list by filter.
         *
         * @param array $skuInfo [
         *                       IBLOCK_ID => int,
         *                       PRODUCT_IBLOCK_ID => int,
         *                       SKU_PROPERTY_ID => int,
         *                       VERSION => int
         *                       ]
         *
         * @return array
         */
        public function getTreePropsByFilter(array $arFilter = [], array $skuInfo = [], array $defaultFields = [])
        {
            $requireFields = [
                'ID',
                'UF_XML_ID',
                'UF_NAME',
            ];
            if (!$defaultFields['PICT']) {
                $defaultFields['PICT'] = SITE_TEMPLATE_PATH.'/images/noimage.png';
            }
            $propertyIterator = Iblock\PropertyTable::getList([
                'select' => [
                    'ID', 'IBLOCK_ID', 'CODE', 'NAME', 'SORT', 'LINK_IBLOCK_ID', 'PROPERTY_TYPE', 'USER_TYPE', 'USER_TYPE_SETTINGS', 'HINT',
                ],
                'filter' => [
                    array_merge(
                        $arFilter,
                        [
                            '=PROPERTY_TYPE' => [
                                Iblock\PropertyTable::TYPE_LIST,
                                Iblock\PropertyTable::TYPE_ELEMENT,
                                Iblock\PropertyTable::TYPE_STRING,
                            ],
                            '=ACTIVE' => 'Y',
                            '=MULTIPLE' => 'N',
                        ]
                    ),
                ],
                'order' => [
                    'SORT' => 'ASC', 'ID' => 'ASC',
                ],
            ]);
            while ($propInfo = $propertyIterator->fetch()) {
                $propInfo['ID'] = (int) $propInfo['ID'];
                if ($skuInfo && $propInfo['ID'] == $skuInfo['SKU_PROPERTY_ID']) {
                    continue;
                }
                $propInfo['CODE'] = (string) $propInfo['CODE'];
                if ($propInfo['CODE'] === '') {
                    $propInfo['CODE'] = $propInfo['ID'];
                }

                $propInfo['SORT'] = (int) $propInfo['SORT'];
                $propInfo['USER_TYPE'] = (string) $propInfo['USER_TYPE'];

                if ($propInfo['PROPERTY_TYPE'] == Iblock\PropertyTable::TYPE_STRING) {
                    if ($propInfo['USER_TYPE'] != 'directory') {
                        continue;
                    }
                    $propInfo['USER_TYPE_SETTINGS'] = (string) $propInfo['USER_TYPE_SETTINGS'];
                    if ($propInfo['USER_TYPE_SETTINGS'] == '') {
                        continue;
                    }
                    $propInfo['USER_TYPE_SETTINGS'] = Solution::unserialize($propInfo['USER_TYPE_SETTINGS']);
                    if (!isset($propInfo['USER_TYPE_SETTINGS']['TABLE_NAME']) || empty($propInfo['USER_TYPE_SETTINGS']['TABLE_NAME'])) {
                        continue;
                    }
                    if (self::$highLoadInclude === null) {
                        self::$highLoadInclude = Loader::includeModule('highloadblock');
                    }
                    if (!self::$highLoadInclude) {
                        continue;
                    }

                    $highBlock = HighloadBlockTable::getList([
                        'filter' => ['=TABLE_NAME' => $propInfo['USER_TYPE_SETTINGS']['TABLE_NAME']],
                    ])->fetch();
                    if (!isset($highBlock['ID'])) {
                        continue;
                    }

                    $entity = HighloadBlockTable::compileEntity($highBlock);
                    $fieldsList = $entity->getFields();
                    if (empty($fieldsList)) {
                        continue;
                    }

                    $flag = true;
                    foreach ($requireFields as $fieldCode) {
                        if (!isset($fieldsList[$fieldCode]) || empty($fieldsList[$fieldCode])) {
                            $flag = false;
                            break;
                        }
                    }
                    unset($fieldCode);
                    if (!$flag) {
                        continue;
                    }
                    $propInfo['USER_TYPE_SETTINGS']['FIELDS_MAP'] = $fieldsList;
                    $propInfo['USER_TYPE_SETTINGS']['ENTITY'] = $entity;
                }

                switch ($propInfo['PROPERTY_TYPE']) {
                    case Iblock\PropertyTable::TYPE_ELEMENT:
                        $showMode = 'pict';
                        break;
                    case Iblock\PropertyTable::TYPE_LIST:
                        $showMode = 'text';
                        break;
                    case Iblock\PropertyTable::TYPE_STRING:
                        $showMode = (isset($fieldsList['UF_FILE']) ? 'pict' : 'text');
                        break;
                }
                $propInfo['SHOW_MODE'] = $showMode;

                if ($showMode === 'pict') {
                    $propInfo['DEFAULT_VALUES']['PICT'] = $defaultFields['PICT'];

                    if (in_array($propInfo['CODE'], $this->config['SKU_SHOW_PREVIEW_PICTURE_PROPS'])) {
                        $propInfo['SHOW_PREVIEW_PICTURE'] = true;
                    }
                }

                $this->props[$propInfo['CODE']] = $propInfo;
            }
            unset($propInfo);
        }

        /**
         * Get only need value in props list.
         *
         * @return array $this->needPropValues
         */
        public function getNeedValues($with_offers = true)
        {
            if ($this->items) {
                if ($with_offers) {
                    foreach ($this->items as $arItem) {
                        if ($arItem['OFFERS']) {
                            foreach ($arItem['OFFERS'] as $arOffer) {
                                if (!$arOffer['DISPLAY_PROPERTIES']) {
                                    continue;
                                }
                                foreach ($arOffer['DISPLAY_PROPERTIES'] as $arProperty) {
                                    if (isset($arOffer['DISPLAY_PROPERTIES'][$arProperty['CODE']])) {
                                        if (!isset($this->needPropValues[$arProperty['ID']])) {
                                            $this->needPropValues[$arProperty['ID']] = [];
                                        }

                                        $valueID = $arProperty['PROPERTY_TYPE'] === Iblock\PropertyTable::TYPE_LIST
                                            ? $arOffer['DISPLAY_PROPERTIES'][$arProperty['CODE']]['VALUE_ENUM_ID']
                                            : $arOffer['DISPLAY_PROPERTIES'][$arProperty['CODE']]['VALUE'];

                                        if (is_array($valueID)) {
                                            $valueID = reset($valueID);
                                        }

                                        $this->needPropValues[$arProperty['ID']][$valueID] = $valueID;
                                        unset($valueID);
                                    }
                                }
                            }
                        }
                    }
                } else {
                    foreach ($this->items as $arItem) {
                        if (!$arItem['DISPLAY_PROPERTIES']) {
                            continue;
                        }
                        foreach ($arItem['DISPLAY_PROPERTIES'] as $arProperty) {
                            if (isset($arItem['DISPLAY_PROPERTIES'][$arProperty['CODE']])) {
                                if (!isset($this->needPropValues[$arProperty['ID']])) {
                                    $this->needPropValues[$arProperty['ID']] = [];
                                }

                                $valueID = $arProperty['PROPERTY_TYPE'] === Iblock\PropertyTable::TYPE_LIST
                                    ? $arItem['DISPLAY_PROPERTIES'][$arProperty['CODE']]['VALUE_ENUM_ID']
                                    : $arItem['DISPLAY_PROPERTIES'][$arProperty['CODE']]['VALUE'];

                                if (is_array($valueID)) {
                                    $valueID = reset($valueID);
                                }

                                $this->needPropValues[$arProperty['ID']][$valueID] = $valueID;
                                unset($valueID);
                            }
                        }
                    }
                }
            }
        }

        /**
         * Get offer tree for select offer.
         *
         * @return string
         */
        public static function getOfferTreeJson($offers)
        {
            $obOffersTree = [];
            foreach ($offers as $key => $value) {
                $obOffersTree[] = [
                    'ID' => $value['ID'],
                    'TREE' => $value['TREE'],
                ];
            }

            return Main\Web\Json::encode($obOffersTree);
        }

        /**
         * Get value in props list.
         *
         * @return array $this->props
         */
        public function getPropsValue()
        {
            if (!$this->props) {
                return;
            }
            $useFilterValues = !empty($this->needPropValues) && is_array($this->needPropValues);
            foreach ($this->props as $key => $arProp) {
                $values = [];
                $valuesExist = false;
                $pictMode = ($arProp['SHOW_MODE'] == 'pict');
                $needValuesExist = !empty($this->needPropValues[$arProp['ID']]) && is_array($this->needPropValues[$arProp['ID']]);

                if ($useFilterValues && !$needValuesExist) {
                    continue;
                }
                switch ($arProp['PROPERTY_TYPE']) {
                    case Iblock\PropertyTable::TYPE_LIST:
                        if ($needValuesExist) {
                            foreach (array_chunk($this->needPropValues[$arProp['ID']], 500) as $pageIds) {
                                $iterator = Iblock\PropertyEnumerationTable::getList([
                                    'select' => ['ID', 'VALUE', 'SORT'],
                                    'filter' => ['=PROPERTY_ID' => $arProp['ID'], '@ID' => $pageIds],
                                    'order' => ['SORT' => 'ASC', 'VALUE' => 'ASC'],
                                ]);
                                while ($row = $iterator->fetch()) {
                                    $row['ID'] = (int) $row['ID'];
                                    $values[$row['ID']] = [
                                        'ID' => $row['ID'],
                                        'NAME' => $row['VALUE'],
                                        'SORT' => (int) $row['SORT'],
                                        'PICT' => false,
                                    ];
                                    $valuesExist = true;
                                }
                                unset($row, $iterator);
                            }
                            unset($pageIds);
                        } else {
                            $iterator = Iblock\PropertyEnumerationTable::getList([
                                'select' => ['ID', 'VALUE', 'SORT'],
                                'filter' => ['=PROPERTY_ID' => $arProp['ID']],
                                'order' => ['SORT' => 'ASC', 'VALUE' => 'ASC'],
                            ]);
                            while ($row = $iterator->fetch()) {
                                $row['ID'] = (int) $row['ID'];
                                $values[$row['ID']] = [
                                    'ID' => $row['ID'],
                                    'NAME' => $row['VALUE'],
                                    'SORT' => (int) $row['SORT'],
                                    'PICT' => false,
                                ];
                                $valuesExist = true;
                            }
                            unset($row, $iterator);
                        }
                        break;
                    case Iblock\PropertyTable::TYPE_STRING:
                        if (self::$highLoadInclude === null) {
                            self::$highLoadInclude = Loader::includeModule('highloadblock');
                        }
                        if (!self::$highLoadInclude) {
                            continue 2;
                        }
                        $xmlMap = [];
                        $sortExist = isset($arProp['USER_TYPE_SETTINGS']['FIELDS_MAP']['UF_SORT']);

                        $directorySelect = ['ID', 'UF_NAME', 'UF_XML_ID'];
                        $directoryOrder = [];
                        if ($pictMode) {
                            $directorySelect[] = 'UF_FILE';
                        }
                        if ($sortExist) {
                            $directorySelect[] = 'UF_SORT';
                            $directoryOrder['UF_SORT'] = 'ASC';
                        }
                        $directoryOrder['UF_NAME'] = 'ASC';
                        $sortValue = 100;

                        /** @var Main\Entity\Base $entity */
                        $entity = $arProp['USER_TYPE_SETTINGS']['ENTITY'];
                        if (!($entity instanceof Main\Entity\Base)) {
                            continue 2;
                        }
                        $entityDataClass = $entity->getDataClass();
                        $entityGetList = [
                            'select' => $directorySelect,
                            'order' => $directoryOrder,
                        ];

                        if ($needValuesExist) {
                            foreach (array_chunk($this->needPropValues[$arProp['ID']], 500) as $pageIds) {
                                $entityGetList['filter'] = ['=UF_XML_ID' => $pageIds];
                                $iterator = $entityDataClass::getList($entityGetList);
                                while ($row = $iterator->fetch()) {
                                    $row['ID'] = (int) $row['ID'];
                                    $row['UF_SORT'] = ($sortExist ? (int) $row['UF_SORT'] : $sortValue);
                                    $sortValue += 100;

                                    if ($pictMode) {
                                        if (!empty($row['UF_FILE'])) {
                                            $arFile = \CFile::GetFileArray($row['UF_FILE']);
                                            if (!empty($arFile)) {
                                                $row['PICT'] = [
                                                    'ID' => (int) $arFile['ID'],
                                                    'SRC' => $arFile['SRC'],
                                                    'WIDTH' => (int) $arFile['WIDTH'],
                                                    'HEIGHT' => (int) $arFile['HEIGHT'],
                                                ];
                                            }
                                        }
                                        if (empty($row['PICT'])) {
                                            $row['PICT'] = $arProp['DEFAULT_VALUES']['PICT'];
                                        }
                                    }
                                    $values[$row['ID']] = [
                                        'ID' => $row['ID'],
                                        'NAME' => $row['UF_NAME'],
                                        'SORT' => (int) $row['UF_SORT'],
                                        'XML_ID' => $row['UF_XML_ID'],
                                        'PICT' => ($pictMode ? $row['PICT'] : false),
                                    ];
                                    $valuesExist = true;
                                    $xmlMap[$row['UF_XML_ID']] = $row['ID'];
                                }
                                unset($row, $iterator);
                            }
                            unset($pageIds);
                        } else {
                            $iterator = $entityDataClass::getList($entityGetList);
                            while ($row = $iterator->fetch()) {
                                $row['ID'] = (int) $row['ID'];
                                $row['UF_SORT'] = ($sortExist ? (int) $row['UF_SORT'] : $sortValue);
                                $sortValue += 100;

                                if ($pictMode) {
                                    if (!empty($row['UF_FILE'])) {
                                        $arFile = \CFile::GetFileArray($row['UF_FILE']);
                                        if (!empty($arFile)) {
                                            $row['PICT'] = [
                                                'ID' => (int) $arFile['ID'],
                                                'SRC' => $arFile['SRC'],
                                                'WIDTH' => (int) $arFile['WIDTH'],
                                                'HEIGHT' => (int) $arFile['HEIGHT'],
                                            ];
                                        }
                                    }
                                    if (empty($row['PICT'])) {
                                        $row['PICT'] = $arProp['DEFAULT_VALUES']['PICT'];
                                    }
                                }
                                $values[$row['ID']] = [
                                    'ID' => $row['ID'],
                                    'NAME' => $row['UF_NAME'],
                                    // 'NAME' => 333,
                                    'SORT' => (int) $row['UF_SORT'],
                                    'XML_ID' => $row['UF_XML_ID'],
                                    'PICT' => ($pictMode ? $row['PICT'] : false),
                                ];
                                $valuesExist = true;
                                $xmlMap[$row['UF_XML_ID']] = $row['ID'];
                            }
                            unset($row, $iterator);
                        }

                        $values[0] = [
                            'ID' => 0,
                            'SORT' => PHP_INT_MAX,
                            'NA' => true,
                            'NAME' => $arProp['DEFAULT_VALUES']['NAME'],
                            'XML_ID' => '',
                            'PICT' => ($pictMode ? $arProp['DEFAULT_VALUES']['PICT'] : false),
                        ];

                        if ($valuesExist) {
                            $arProp['XML_MAP'] = $xmlMap;
                        }
                        break;
                }
                if (!$valuesExist) {
                    continue;
                }
                $arProp['VALUES'] = $values;
                $arProp['VALUES_COUNT'] = count($values);

                $this->props[$arProp['CODE']] = $arProp;
            }
        }

        public static function setSku2ItemValues(array &$arItem, array $arParams, bool $bStoreFirstSKU = false): void
        {
            $arItem['HAS_SKU'] = !isset($arItem['SKU']) || $arItem['SKU']['PROPS'];
            if ($arItem['HAS_SKU']) {
                $arItem['PRICES'] = [];
                $arItem['PRICES'][] = Product\Price::getMinPriceFromOffersExt($arItem['OFFERS']);
            }

            if ($arItem['HAS_SKU'] && $bStoreFirstSKU) {
                $arItem['SKU']['CURRENT']['NAME'] = $arItem['NAME'];
            }
        }
    }
}
