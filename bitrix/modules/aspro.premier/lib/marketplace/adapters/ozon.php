<?php

/* !!!ATTENTION!!! */
/* This file is UTF-8 ONLY DO NOT CHANGE CHARSET */

namespace Aspro\Premier\Marketplace\Adapters;

use Aspro\Premier\Marketplace\Config\Ozon as Config;
use Aspro\Premier\Marketplace\Helper;
use Aspro\Premier\Marketplace\Maps\Ozon as Map;
use Aspro\Premier\Marketplace\Services\Ozon as OzonService;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Type\Collection;

IncludeModuleLangFile($_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/aspro.premier/lib/marketplace/ozon.php');

class Ozon extends Base
{
    public const REQUIRED_FIELD_COUNTRY = 'COUNTRY';
    public const REQUIRED_FIELD_VENDOR_CODE = 'OFFER_ID';
    public const REQUIRED_FIELD_BARCODE = 'BARCODE';
    public const REQUIRED_FIELD_PRICE = 'PRICE';
    public const REQUIRED_FIELD_IMAGES = 'IMAGES';
    public const REQUIRED_FIELD_WEIGHT = 'WEIGHT'; // Вес с упаковкой, г
    public const REQUIRED_FIELD_WIDTH = 'WIDTH'; // Ширина упаковки, мм
    public const REQUIRED_FIELD_DEPTH = 'DEPTH'; // Длина упаковки, мм
    public const REQUIRED_FIELD_HEIGHT = 'HEIGHT'; // Высота упаковки, мм

    public const NAME_SIZE = 'Размер';
    public const NAME_RUS_SIZE = 'Рос. размер';

    public const PROPERTY_FILTER_CODE_NAME = 'Название';
    public const PROPERTY_FILTER_CODE_NAME_PDF = 'Название файла PDF';
    public const PROPERTY_FILTER_CODE_ARTICLE = 'Артикул';
    public const PROPERTY_FILTER_CODE_BISNES_TYPE = 'Коммерческий тип';
    public const PROPERTY_FILTER_CODE_RICH_JSON = 'Rich-контент JSON';
    public const PROPERTY_FILTER_CODE_OZON_VIDEO_NAME = 'Озон.Видео: название';
    public const PROPERTY_FILTER_CODE_OZON_VIDEO_LINK = 'Озон.Видео: ссылка';
    public const PROPERTY_FILTER_CODE_OZON_VIDEO_LINK2 = 'Озон.Видеообложка: ссылка';
    public const PROPERTY_FILTER_CODE_OZON_VIDEO_ITEMS = 'Озон.Видео: товары на видео';

    public const PROPERTY_TYPE_STRING = 'string';
    public const PROPERTY_TYPE_NUMBER = 'number';
    public const PROPERTY_TYPE_INTEGER = 'integer';
    public const PROPERTY_TYPE_BOOLEAN = 'boolean';

    public const BOOLEAN_TRUE = ['1', 'да', 'истина', 'yes', 'y', 'есть'];

    protected $scopeStructures = [];
    protected $mappingPropertyValues = [];

    public function __construct($client = '', $token = '')
    {
        $this->service = new OzonService($client ?: self::getClientId(), $token ?: self::getToken());
    }

    public function loadMappingPropsValues($mapping)
    {
        $this->mappingPropertyValues = $mapping;
    }

    /**
     * Update item on the Service.
     *
     * @param array $item    See method getBuildItem
     * @param array $payload
     *                       [
     *                       'ELEMENT_ID' => Bitrix element ID
     *                       'ELEMENT_NAME' => Bitrix element NAME
     *                       ]
     */
    public function updateServiceItem(array $item, array $payload): bool
    {
        $this->service->clearErrors();

        $result = $this->service->cardsUpdate([$item]);

        $this->callbackCreateOrUpdate($result, $payload);

        return (bool) $result;
    }

    /**
     * Update item on the Service.
     *
     * @param array $payload
     *                       [
     *                       'ELEMENT_ID' => Bitrix element ID
     *                       'ELEMENT_NAME' => Bitrix element NAME
     *                       ]
     */
    public function updateServiceItems(array $items, array $payload): bool
    {
        $this->service->clearErrors();

        $result = $this->service->cardsUpdate($items);

        $this->callbackCreateOrUpdateItems($result, $payload);

        return (bool) $result;
    }

    /**
     * Create item on the Service.
     *
     * @param array $item    See method getBuildItem
     * @param array $payload
     *                       [
     *                       'ELEMENT_ID' => Bitrix element ID
     *                       'ELEMENT_NAME' => Bitrix element NAME
     *                       ]
     */
    public function createServiceItem(array $item, array $payload): bool
    {
        $this->service->clearErrors();

        $result = $this->service->cardsCreate([$item]);

        $this->callbackCreateOrUpdate($result, $payload);

        return (bool) $result;
    }

    /**
     * Create items on the Service.
     *
     * @param array $payload
     *                       [
     *                       'ELEMENT_ID' => Bitrix element ID
     *                       'ELEMENT_NAME' => Bitrix element NAME
     *                       ]
     */
    public function createServiceItems(array $items, array $payload): bool
    {
        $this->service->clearErrors();

        $result = $this->service->cardsCreate($items);

        $this->callbackCreateOrUpdateItems($result, $payload);

        return (bool) $result;
    }

    /**
     *  Loading prices.
     *
     * @param array $prices
     *                      [
     *                      [
     *                      "offer_id" => 1234567, (int)
     *                      "price" => 1000    (int)
     *                      "old_price" => 1000    (int)
     *                      ],
     *                      ...
     *                      ]
     */
    public function updateServicePrices(array $prices)
    {
        $this->service->clearErrors();

        $result = $this->service->updatePrices($prices);

        if ($this->service->hasErrors()) {
            $this->addErrors($this->service->getErrors());
        }

        $this->addResult([
            'RESULT' => $result,
        ]);
    }

    /**
     * Loading stocks.
     *
     * @param array $stocks
     *                      [
     *                      [
     *                      'offer_id': "656335639",
     *                      'stock': 1,
     *                      'warehouse_id': 7543
     *                      ],
     *                      ...
     *                      ]
     */
    public function updateServiceStocks(array $stocks)
    {
        $result = $this->service->updateStocks($stocks);

        $this->addResult([
            'RESULT' => $result,
        ]);
    }

    /**
     * Get items from Service.
     *
     * @param array $params Filtering params
     *
     * @return array[]
     */
    public function getServiceItems(array $params = []): array
    {
        return $this->service->getCardList($params);
    }

    /**
     * Get categories from Service.
     */
    public function getServiceCategories($all = false): array
    {
        $categories = $this->service->getCategoryTree();

        if (!$categories) {
            return [];
        }

        $categories = $this->encoding($categories);
        $result = [];

        Collection::sortByColumn($categories, 'category_name');
        foreach ($categories as &$category) {
            Collection::sortByColumn($category['children'], 'category_name');
            foreach ($category['children'] as &$categoryDeep) {
                Collection::sortByColumn($categoryDeep['children'], 'category_name');
                foreach ($categoryDeep['children'] as $categoryDeepest) {
                    $result[] = [
                        'ID' => $categoryDeep['description_category_id'],
                        'TYPE_ID' => $categoryDeepest['type_id'],
                        'FULL_NAME' => "{$category['category_name']} > {$categoryDeep['category_name']} > {$categoryDeepest['type_name']}",
                        'NAME' => $categoryDeepest['type_name'],
                    ];
                }
            }
        }
        unset($category, $categoryDeep);

        if ($all) {
            return $categories;
        }

        return $result;
    }

    public function getServiceCategoryProperties(string $categoryId, string $typeId): array
    {
        $arAllAttributes = $this->service->getCategoryAttribute($categoryId, $typeId);

        if ($this->service->hasErrors()) {
            $this->addErrors($this->service->getErrors());
        }

        if (!$arAllAttributes) {
            return [];
        }

        $resultProperties = [];

        foreach ($arAllAttributes as $property) {
            if (in_array($property['name'], $this->getExcludeProps())) {
                continue;
            }
            $resultProperties[$property['id']] = $this->getPrepareProperty($property);
        }

        // change merge because its reset numeric index result array
        // $scopeProperties = array_merge($this->getRequiredCategoryProperties(), $resultProperties);

        $scopeProperties = $this->getRequiredCategoryProperties() + $resultProperties;

        unset($resultProperties);

        return $scopeProperties;
    }

    public function getExcludeProps(): array
    {
        return [
            self::PROPERTY_FILTER_CODE_ARTICLE,
            self::PROPERTY_FILTER_CODE_BISNES_TYPE,
            self::PROPERTY_FILTER_CODE_NAME,
            self::PROPERTY_FILTER_CODE_NAME_PDF,
            self::PROPERTY_FILTER_CODE_RICH_JSON,
            self::PROPERTY_FILTER_CODE_OZON_VIDEO_ITEMS,
            self::PROPERTY_FILTER_CODE_OZON_VIDEO_LINK,
            self::PROPERTY_FILTER_CODE_OZON_VIDEO_LINK2,
            self::PROPERTY_FILTER_CODE_OZON_VIDEO_NAME,
        ];
    }

    public function getIncludePropsType(): array
    {
        return [self::PROPERTY_TYPE_STRING, self::PROPERTY_TYPE_NUMBER, self::PROPERTY_TYPE_BOOLEAN, self::PROPERTY_TYPE_INTEGER];
    }

    /**
     * Get list warehouses.
     */
    public function getServiceWarehouses(): array
    {
        $result = $this->service->getWarehouses();
        if ($this->service->hasErrors()) {
            \CAdminMessage::ShowMessage([
                'DETAILS' => $this->service->getErrorSummary(localize: true),
                'HTML' => true,
                'SKIP_PUBLIC_MODE' => true,
                'TYPE' => 'ERROR',
            ]);

            return [];
        }

        return $result['result'];
    }

    /**
     * Get a list values.
     */
    public function getServicePropertyValues(string $categoryId, string $typeId, string $propId, $last_value_id = 0, $limit = 99): array
    {
        $result = $this->service->getPropertyValues($categoryId, $typeId, $propId, $last_value_id, $limit);

        return $this->encoding($result) ?: [];
    }

    /**
     * Get a list values.
     */
    public function getPropertyValues(string $categoryId, string $typeId, string $propId): array
    {
        $result = $this->getServicePropertyValues($categoryId, $typeId, $propId);

        if ($result['result']) {
            Collection::sortByColumn($result['result'], 'value');

            return $result;
        }

        return [];
    }

    /**
     * Get required properties on the Service.
     *
     * @return array[]
     */
    protected function getRequiredCategoryProperties(): array
    {
        return [
            self::REQUIRED_FIELD_BARCODE => [
                'code' => self::REQUIRED_FIELD_BARCODE,
                'id' => self::REQUIRED_FIELD_BARCODE,
                'type' => self::PROPERTY_TYPE_STRING,
                'name' => 'Штрихкод',
                'is_required' => false,
                'is_number' => false,
                'is_system' => true,
                'is_available' => false,
                'is_nomenclature' => false,
                'is_variation' => false,
                'to_string' => true,
            ],
            self::REQUIRED_FIELD_VENDOR_CODE => [
                'code' => self::REQUIRED_FIELD_VENDOR_CODE,
                'id' => self::REQUIRED_FIELD_VENDOR_CODE,
                'type' => self::PROPERTY_TYPE_STRING,
                'name' => 'Артикул',
                'is_required' => true,
                'is_number' => false,
                'is_system' => true,
                'is_available' => false,
                'is_nomenclature' => false,
                'is_variation' => false,
                'to_string' => true,
            ],
            self::REQUIRED_FIELD_IMAGES => [
                'code' => self::REQUIRED_FIELD_IMAGES,
                'type' => self::PROPERTY_TYPE_STRING,
                'name' => 'Фото',
                'is_required' => false,
                'is_number' => false,
                'is_system' => false,
                'is_available' => false,
                'is_nomenclature' => true,
                'is_variation' => false,
            ],
            self::REQUIRED_FIELD_PRICE => [
                'code' => self::REQUIRED_FIELD_PRICE,
                'id' => self::REQUIRED_FIELD_PRICE,
                'type' => self::PROPERTY_TYPE_STRING,
                'name' => 'Цена',
                'is_required' => true,
                'is_number' => true,
                'is_system' => false,
                'is_available' => false,
                'is_nomenclature' => false,
                'is_variation' => true,
                'to_string' => true,
            ],
            self::REQUIRED_FIELD_WEIGHT => [
                'code' => self::REQUIRED_FIELD_WEIGHT,
                'id' => self::REQUIRED_FIELD_WEIGHT,
                'type' => self::PROPERTY_TYPE_NUMBER,
                'name' => 'Вес с упаковкой, г',
                'is_required' => true,
                'is_number' => true,
                'is_system' => false,
                'is_available' => false,
                'is_nomenclature' => false,
                'is_variation' => true,
            ],
            self::REQUIRED_FIELD_DEPTH => [
                'code' => self::REQUIRED_FIELD_DEPTH,
                'id' => self::REQUIRED_FIELD_DEPTH,
                'type' => self::PROPERTY_TYPE_NUMBER,
                'name' => 'Длина упаковки, мм',
                'is_required' => true,
                'is_number' => true,
                'is_system' => false,
                'is_available' => false,
                'is_nomenclature' => false,
                'is_variation' => true,
            ],
            self::REQUIRED_FIELD_WIDTH => [
                'code' => self::REQUIRED_FIELD_WIDTH,
                'id' => self::REQUIRED_FIELD_WIDTH,
                'type' => self::PROPERTY_TYPE_NUMBER,
                'name' => 'Ширина упаковки, мм',
                'is_required' => true,
                'is_number' => true,
                'is_system' => false,
                'is_available' => false,
                'is_nomenclature' => false,
                'is_variation' => true,
            ],
            self::REQUIRED_FIELD_HEIGHT => [
                'code' => self::REQUIRED_FIELD_HEIGHT,
                'id' => self::REQUIRED_FIELD_HEIGHT,
                'type' => self::PROPERTY_TYPE_NUMBER,
                'name' => 'Высота упаковки, мм',
                'is_required' => true,
                'is_number' => true,
                'is_system' => false,
                'is_available' => false,
                'is_nomenclature' => false,
                'is_variation' => true,
            ],
        ];
    }

    /**
     * Build item for Service.
     *
     * @param array $element Bitrix element property values
     */
    public function getBuildItem(array $element): ?array
    {
        $structure = $this->getBuildScopeStructure($element['IBLOCK_SECTION_ID']);

        $errorValidate = false;
        if (!$this->checkRequiredValues($structure, $element)) {
            $errorValidate = true;
        }

        if (!$this->checkRequiredNomenclatureValues($structure, $element)) {
            $errorValidate = true;
        }

        if (!$this->checkPropertyValues($structure, $element)) {
            $errorValidate = true;
        }

        if ($errorValidate) {
            $this->addResult([
                'ELEMENT_ID' => $element['ID'],
                'ELEMENT_NAME' => $element['NAME'],
                'RESULT' => false,
                'STATUS_CODE' => Config::STATUS_ERROR,
                'WARNINGS' => $this->getGroupErrorSummary("element-item-$element[ID]", PHP_EOL),
            ]);

            return null;
        }

        $characteristics = $this->getBuildItemProperties($structure['common_properties'], $element);
        $variations = $this->getBuildItemProperties($structure['variation_properties'], $element);

        $arVariations = [];
        foreach ($variations as $variation) {
            $arVariations[strtolower($variation['id'])] = $variation['values'][0]['value'];
        }

        $arImgs = $this->getElementImages($structure, $element);

        $item = array_filter([
            'attributes' => $characteristics,
            // 'sizes' => $this->getBuildNomenclatures($structure, $element),
            'description_category_id' => $structure['object'],
            'type_id' => $structure['type_id'],
            'offer_id' => strval($this->getValueFieldWithSku('vendor', $structure, $element)),
            'barcode' => strval($this->getValueFieldWithSku('barcode', $structure, $element)),
            'name' => $element['NAME'],
            'dimension_unit' => 'mm',
            'weight_unit' => 'g',
        ] + $arVariations + $arImgs);
        $item['vat'] = strval((float) $element['CATALOG_VAT'] / 100);

        return $item;
    }

    /**
     * Build the structure on the map.
     *
     * @param int|string $iblockSectionId Bitrix section Id
     */
    protected function getBuildScopeStructure($iblockSectionId): array
    {
        if (isset($this->scopeStructures[$iblockSectionId]) && $this->scopeStructures[$iblockSectionId]) {
            return $this->scopeStructures[$iblockSectionId];
        }

        $mapCategory = $this->getMap($iblockSectionId);

        if (!isset($mapCategory['object']) && $mapCategory) {
            $arSections = array_reverse(Helper::getParentsListBySectionId($iblockSectionId));
            if ($arSections) {
                foreach ($arSections as $arSection) {
                    if ($mapCategoryTmp = $this->getMap($arSection['ID'])) {
                        if (isset($mapCategoryTmp['object'])) {
                            $mapCategory = $mapCategoryTmp;
                            unset($mapCategoryTmp);

                            break;
                        }
                    }
                }
            }
        }

        $countryPropertyCode = $mapCategory['properties'][self::REQUIRED_FIELD_COUNTRY]['bx_property_code'] ?? null;
        $vendorPropertyCode = $mapCategory['properties'][self::REQUIRED_FIELD_VENDOR_CODE]['bx_property_code'] ?? null;
        $vendorSkuPropertyCode = $mapCategory['properties'][self::REQUIRED_FIELD_VENDOR_CODE]['bx_sku_property_code'] ?? null;
        $barcodePropertyCode = $mapCategory['properties'][self::REQUIRED_FIELD_BARCODE]['bx_property_code'] ?? null;
        $barcodeSkuPropertyCode = $mapCategory['properties'][self::REQUIRED_FIELD_BARCODE]['bx_sku_property_code'] ?? null;
        $pricePropertyCode = $mapCategory['properties'][self::REQUIRED_FIELD_PRICE]['bx_property_code'] ?? null;
        $priceSkuPropertyCode = $mapCategory['properties'][self::REQUIRED_FIELD_PRICE]['bx_sku_property_code'] ?? null;

        $allProperties = array_filter($mapCategory['properties'] ?? [], function ($propertyStructure) {
            if (isset($propertyStructure['is_system']) && $propertyStructure['is_system'] === true) {
                return false;
            }

            return true;
        });

        $commonProperties = array_filter($allProperties, function ($propertyStructure) {
            if (
                (isset($propertyStructure['is_variation']) && $propertyStructure['is_variation'] === true)
                || (isset($propertyStructure['is_nomenclature']) && $propertyStructure['is_nomenclature'] === true)
            ) {
                return false;
            }

            return true;
        });

        $variationProperties = array_filter($mapCategory['properties'] ?? [], function ($propertyStructure) {
            if (isset($propertyStructure['is_variation']) && $propertyStructure['is_variation'] === true) {
                return true;
            }

            return false;
        });

        $nomenclatureProperties = array_filter($mapCategory['properties'] ?? [], function ($propertyStructure) {
            if (isset($propertyStructure['is_nomenclature']) && $propertyStructure['is_nomenclature'] === true) {
                return true;
            }

            return false;
        });

        $this->scopeStructures[$iblockSectionId] = [
            'object' => $mapCategory['object'] ?? null,
            'type_id' => $mapCategory['type_id'] ?? null,
            'parent' => $mapCategory['parent'] ?? null,
            'country_field' => $countryPropertyCode,
            'vendor_field' => $vendorPropertyCode,
            'vendor_sku_field' => $vendorSkuPropertyCode,
            'barcode_field' => $barcodePropertyCode,
            'barcode_sku_field' => $barcodeSkuPropertyCode,
            'price_field' => $pricePropertyCode,
            'price_sku_field' => $priceSkuPropertyCode,
            'all_properties' => $allProperties,
            'common_properties' => $commonProperties,
            'nomenclature_properties' => $nomenclatureProperties,
            'variation_properties' => $variationProperties,
        ];

        return $this->scopeStructures[$iblockSectionId];
    }

    /**
     * Get mapping.
     *
     * @param int|string $sectionId Bitrix section id
     */
    protected function getMap($sectionId = null): array
    {
        return $sectionId && $this->mapping[Map::GROUP_SECTIONS][$sectionId]
            ? $this->mapping[Map::GROUP_SECTIONS][$sectionId]
            : $this->mapping[Map::GROUP_SECTIONS]
            ?? [];
    }

    /**
     * Validate required properties.
     *
     * @param array $structure See getBuildScopeStructure
     * @param array $element   Bitrix element property values
     */
    protected function checkRequiredValues(array $structure, array $element): bool
    {
        $error = false;

        $this->beginErrorGroup("element-item-$element[ID]", "$element[NAME][ID:$element[ID]]", [
            'ELEMENT_ID' => $element['ID'],
        ]);

        if (
            !isset($structure['object'])
            || !$structure['object']
        ) {
            $this->addError($this->utf(Loc::getMessage('AS_ERROR_REQUIRED_SECTION')));

            $error = true;
        }

        $this->endErrorGroup();

        return !$error;
    }

    /**
     * Validate required nomenclature properties.
     *
     * @param array $structure See getBuildScopeStructure
     * @param array $element   Bitrix element property values
     */
    protected function checkRequiredNomenclatureValues(array $structure, array $element): bool
    {
        $error = false;

        $this->beginErrorGroup("element-item-$element[ID]", "$element[NAME][ID:$element[ID]]", [
            'ELEMENT_ID' => $element['ID'],
        ]);

        if ($structure['object']) {
            if ($arProps = array_filter($this->getServiceCategoryProperties($structure['object'], $structure['type_id']), fn ($arProp) => $arProp['is_required'])) {
                unset($arProps['OFFER_ID']); // article
                if ($this->isEmptyVendorField($structure, $element)) {
                    $this->addError($this->utf(Loc::getMessage('AS_ERROR_REQUIRED_ARTICLE_MAPPING')));
                    $error = true;
                }

                foreach ($arProps as $arProp) {
                    if (
                        !$structure['all_properties'][$arProp['code']]
                         || (
                             $structure['all_properties'][$arProp['code']]
                             && !$this->getValuePropdWithSku($arProp['code'], $structure, $element)
                         )
                    ) {
                        $this->addError($this->utf(Loc::getMessage('AS_ERROR_REQUIRED_NOT_MAPPING', [
                            '#CODE#' => $this->encoding($arProp['name']),
                        ])));
                        $error = true;
                    }
                }

                if (!$this->getValueFieldWithSku('vendor', $structure, $element)) {
                    $this->addError($this->utf(Loc::getMessage('AS_ERROR_REQUIRED_ARTICLE')));
                    $error = true;
                }
            }
        }

        $this->endErrorGroup();

        return !$error;
    }

    /**
     * Validate properties.
     *
     * @param array $structure See getBuildScopeStructure
     * @param array $element   Bitrix element property values
     */
    protected function checkPropertyValues(array $structure, array $element): bool
    {
        $error = false;

        $this->beginErrorGroup("element-item-$element[ID]", "$element[NAME][ID:$element[ID]]", [
            'ELEMENT_ID' => $element['ID'],
        ]);

        foreach ($structure['all_properties'] as $propertyStructure) {
            $value = $this->getPropertyValue($propertyStructure, $element);
            if (
                $propertyStructure['is_required'] === true
                && !$value
            ) {
                $label =
                    $propertyStructure['name']
                        ?: $propertyStructure['bx_property_label']
                        ?: $propertyStructure['bx_property_code']
                        ?: $propertyStructure['wb_property_code'];

                $this->addError($this->utf(Loc::getMessage('AS_ERROR_REQUIRED', [
                    '#CODE#' => $this->encoding($label),
                ])));

                $error = true;
            }
        }

        $this->endErrorGroup();

        return !$error;
    }

    /**
     * Build value object for property.
     *
     * @param array $propertyStructures See getBuildScopeStructure
     * @param array $element            Bitrix element property values
     */
    protected function getBuildItemProperties(array $propertyStructures, array $element): array
    {
        $result = [];

        foreach ($propertyStructures as $servicePropertyCode => $propertyStructure) {
            $propValue = '';
            $value = $this->getPropertyValue($propertyStructure, $element);
            if ($value) {
                if (is_array($value)) {
                    $arValues = [];
                    foreach ($value as $_value) {
                        $arValues[] = $this->typeCoercionValue($propertyStructure, $_value);
                    }
                    $propValue = implode('/', $arValues);
                } else {
                    $propValue = $this->typeCoercionValue($propertyStructure, $value);
                }
            }

            if ($propValue) {
                $arValue = ['value' => $propValue];
                if ($propertyStructure['dictionary_id']) {
                    $arValue['dictionary_value_id'] = $propValue;
                }

                $result[] = [
                    'id' => $propertyStructure['code'],
                    'values' => [$arValue],
                ];
            }
        }

        return $result;
    }

    /**
     * Get property value element by structure.
     *
     * @param array $propertyStructure See getBuildScopeStructure
     * @param array $element           Bitrix element property values
     *
     * @return string|number
     */
    protected function getPropertyValue(array $propertyStructure, array $element)
    {
        if (Helper::isOffer($element)) {
            $value = $element[$propertyStructure['bx_sku_property_code']]
                ?: $element[$propertyStructure['bx_property_code']]
                ?: $element[$propertyStructure['default_value']] // If default_value is a property
                ?? $propertyStructure['default_value']
                    ?: null;
        } else {
            $value = $element[$propertyStructure['bx_property_code']]
                ?: $element[$propertyStructure['default_value']] // If default_value is a property
                ?? $propertyStructure['default_value']
                    ?: null;
        }

        if ($propertyStructure['dictionary_id']) {
            if ($this->mappingPropertyValues[$propertyStructure['code']]) {
                $isFindedValue = false;

                foreach ($this->mappingPropertyValues[$propertyStructure['code']] as $code => $id) {
                    if (is_array($id)) {
                        if (in_array($value, $id)) {
                            $value = $code;
                            $isFindedValue = true;
                        }
                    } else {
                        if ($value == $id) {
                            $value = $code;
                            $isFindedValue = true;
                        }
                    }

                    if ($isFindedValue) {
                        break;
                    }
                }

                if (!$isFindedValue) {
                    $value = null;
                }

            // $value = array_search($value, $this->mappingPropertyValues[$propertyStructure['code']]);
            } else {
                $value = null;
            }
        }

        if (isset($propertyStructure['is_text']) && $propertyStructure['is_text']) {
            $value = strip_tags($value);
            $value = str_replace(['—'], '-', $value);
        }

        if ($propertyStructure['type'] === 'boolean' && $value) {
            $value = in_array(mb_strtolower(Helper::getPropertyValueByEnumId($value)['VALUE']), $this->encoding(self::BOOLEAN_TRUE)) ? 'true' : 'false';
        }

        return $value;
    }

    protected function typeCoercionValue(array $propertyStructure, $value)
    {
        if ($propertyStructure['is_number']) {
            $value = (int) $value;
            if ($propertyStructure['to_string'] || !$propertyStructure['is_variation']) {
                $value = strval($value);
            }
        } else {
            $value = $this->getBuildItemPropertyValue($propertyStructure['type'], $value);
        }

        return $value;
    }

    /**
     * Additional processing of values by property type.
     *
     * @param string $propertyType  WB property type
     * @param string $propertyValue Value
     */
    protected function getBuildItemPropertyValue(string $propertyType, string $propertyValue): string
    {
        if ($propertyType === 'Основной цвет') {
            return (string) mb_strtolower($propertyValue, 'UTF-8');
        }

        if ($propertyType === 'Доп. цвета') {
            return (string) mb_strtolower($propertyValue, 'UTF-8');
        }

        return (string) $propertyValue;
    }

    /**
     * Build structure images
     *  [
     *      'primary_image' => string
     *      'images' => [...]
     *  ].
     *
     * @param array $structure See getBuildScopeStructure
     * @param array $element   Bitrix element property values
     */
    protected function getElementImages(array $structure, array $element): array
    {
        $arResult = [];

        if ($element['DETAIL_PICTURE']) {
            $arResult['primary_image'] = $element['DETAIL_PICTURE'];
        }
        $structureImages = $structure['nomenclature_properties']['IMAGES'];
        if ($structureImages) {
            $images = $element[$structureImages['bx_sku_property_code']] ?: $element[$structureImages['bx_property_code']];
            if (is_array($images) && $images) {
                $arResult['images'] = array_slice($images, 0, 14);
            }
        }

        return $arResult;
    }

    /**
     * Helper, default values for property.
     */
    private function getPrepareProperty(array $property, array $appended = []): array
    {
        $property['type'] = strtolower($property['type']);
        switch ($property['type']) {
            case 'decimal':
                $propertyType = self::PROPERTY_TYPE_NUMBER;
                break;
            case 'multiline':
                $propertyType = self::PROPERTY_TYPE_STRING;
                break;
            default:
                $propertyType = $property['type'];
        }

        return array_merge([
            'code' => (string) $property['id'],
            'name' => $property['name'],
            'dictionary_id' => $property['dictionary_id'],
            'type' => $propertyType,
            'is_available' => $property['isAvailable'] ?? false,
            'is_number' => $propertyType === self::PROPERTY_TYPE_NUMBER ?? false,
            'is_required' => $property['is_required'] ?? false,
            // 'is_variation' => $property['name'] === self::NAME_SIZE || $property['name'] === self::NAME_RUS_SIZE ?: false,
        ], $appended);
    }

    /**
     * Build structure prices
     *  [
     *      'price' => string
     *      'old_price' => string
     *  ].
     *
     * @param array $element Bitrix element property values
     */
    public function getElementPriceWithDiscount(array $element): array
    {
        $arResult = [];
        $priceCode = $this->scopeStructures[$element['IBLOCK_SECTION_ID']]['price_field'];
        $priceSkuCode = $this->scopeStructures[$element['IBLOCK_SECTION_ID']]['price_sku_field'];

        if ($priceSkuCode && $element[$priceSkuCode]) {
            $priceCode = $priceSkuCode;
        }
        $priceGroup = str_replace('CATALOG_PRICE_', '', $priceCode);

        $priceFilter = [
            '@PRODUCT_ID' => $element['ID'],
            [
                'LOGIC' => 'OR',
                '<=QUANTITY_FROM' => 1,
                '=QUANTITY_FROM' => null,
            ],
            [
                'LOGIC' => 'OR',
                '>=QUANTITY_TO' => 1,
                '=QUANTITY_TO' => null,
            ],
            '=CATALOG_GROUP_ID' => $priceGroup,
        ];

        $price = \Bitrix\Catalog\PriceTable::getList([
            'select' => ['ID', 'PRODUCT_ID', 'CATALOG_GROUP_ID', 'PRICE', 'CURRENCY'],
            'filter' => $priceFilter,
        ])->fetch();

        $arPrice = \CCatalogProduct::GetOptimalPrice(
            $element['ID'],
            1,
            [2],
            'N',
            [
                $price,
            ],
            $element['LID']
        );

        if ($arPrice['DISCOUNT_PRICE']) {
            $arResult = [
                'price' => (string) $arPrice['RESULT_PRICE']['DISCOUNT_PRICE'],
                'old_price' => (string) $arPrice['RESULT_PRICE']['BASE_PRICE'],
            ];
        }

        return $arResult;
    }

    private function getValueFieldWithSku(string $field, array $structure, array $element)
    {
        $value = '';
        if (isset($structure[$field.'_field'])) {
            $value = $element[$structure[$field.'_field']];
        }
        // sku
        if (Helper::isOffer($element) && isset($structure[$field.'_sku_field']) && $element[$structure[$field.'_sku_field']]) {
            $value = $element[$structure[$field.'_sku_field']];
        }

        return $value;
    }

    private function isEmptyVendorField(array $structure, array $element)
    {
        return !$structure['vendor_field'] || (Helper::isOffer($element) && !$structure['vendor_field'] && !$structure['vendor_sku_field']);
    }

    private function getValuePropdWithSku(string $propCode, array $structure, array $element)
    {
        $value = $structure['all_properties'][$propCode]['bx_property_code'] ?: $structure['all_properties'][$propCode]['default_value'];

        // sku
        if (Helper::isOffer($element)) {
            $value = $structure['all_properties'][$propCode]['bx_sku_property_code'] ?: $value;
        }

        return $value;
    }

    public function getLimits(): array
    {
        return $this->service->getLimits();
    }

    /**
     * Get a list values.
     */
    public function getServiceGoods($last_value_id = 0, $limit = 1000): array
    {
        $result = $this->service->getGoods($last_value_id, $limit);

        return $this->encoding($result) ?: [];
    }

    public function getServiceProductList($filter, $limit = 1000): array
    {
        $result = $this->service->getProductList($filter, $limit);

        if ($result['items']) {
            $info = [];
            foreach ($result['items'] as $item) {
                $tmp = [
                    'prices' => [
                        'price' => $item['price'],
                        'old_price' => $item['old_price'],
                        'min_price' => $item['min_price'],
                        'marketing_price' => $item['marketing_price'],
                        'vat' => $item['vat'],
                        'currency_code' => $item['currency_code'],
                    ],
                    'visible' => 'Y', // or $item['statuses']['is_created']
                    'active_product' => $item['visibility_details'],
                    'sources' => $item['sources'],
                    'type_id' => $item['type_id'],
                    'quantity' => 0,
                ];

                if (!empty($item['stocks']['stocks'])) {
                    foreach ($item['stocks']['stocks'] as $sources) {
                        if (!$tmp['fbo'] && $sources['source'] === 'fbo') {
                            $tmp['quantity'] += $sources['present'];
                            $tmp['fbo'] = $sources['sku'];
                        }
                        if (!$tmp['fbs'] && $sources['source'] === 'fbs') {
                            $tmp['quantity'] += $sources['present'];
                            $tmp['fbs'] = $sources['sku'];
                        }
                    }
                }

                $info[$item['id']] = $tmp;
            }
            unset($tmp);

            return $info;
        }

        return $result ?: [];
    }

    public function getServiceProductAttributeValue($filter): string
    {
        $result = $this->service->getProductAttributeValue($filter);

        return $this->encoding(current($result)['value']);
    }

    /**
     * Helper. Callback function after doing save or update service card.
     *
     * @return void
     */
    private function callbackCreateOrUpdate($result, array $payload)
    {
        $hasErrors = $this->service->hasErrors();

        if ($hasErrors) {
            $label = "$payload[ELEMENT_NAME] [ID: $payload[ELEMENT_ID]]";

            $this->beginErrorGroup("element-item-$payload[ELEMENT_ID]", $label, $payload);
            $this->addErrors($this->service->getErrors());
            $this->endErrorGroup();
        }

        if (!$result || $result['error'] === true) {
            $status = Config::STATUS_ERROR;
        } else {
            if ($hasErrors) {
                $status = Config::STATUS_WARNING;
            } else {
                $status = Config::STATUS_SUCCESS;
            }
        }

        $this->addResult(array_merge($payload, [
            'RESULT' => $result ?? false,
            'STATUS_CODE' => $status,
            'WARNINGS' => $hasErrors ? $this->service->getErrorSummary(PHP_EOL) : '',
        ]));
    }

    /**
     * Helper. Callback function after doing save or update service card.
     *
     * @return void
     */
    private function callbackCreateOrUpdateItems($result, array $payload)
    {
        $hasErrors = $this->service->hasErrors();

        if (!$result || $result['error'] === true) {
            $status = Config::STATUS_ERROR;
        } else {
            if ($hasErrors) {
                $status = Config::STATUS_WARNING;
            } else {
                $status = Config::STATUS_SUCCESS;
            }
        }

        foreach ($payload as $arItem) {
            $this->addResult(array_merge($arItem, [
                'RESULT' => $result ?? false,
                'STATUS_CODE' => $status,
                'WARNINGS' => $hasErrors ? $this->service->getErrorSummary(PHP_EOL) : '',
            ]));
        }
    }

    public function getServiceClientId()
    {
        return $this->service->getClientId();
    }

    public function getServiceToken()
    {
        return $this->service->getToken();
    }

    public static function getToken(): string
    {
        return Config::getApiKey();
    }

    public static function getClientId(): string
    {
        return Config::getClientId();
    }
}
