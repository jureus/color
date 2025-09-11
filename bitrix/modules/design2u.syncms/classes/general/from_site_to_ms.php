<?

use Bitrix\Catalog\GroupLangTable;
use Bitrix\Catalog\PriceTable;
use Bitrix\Catalog\ProductTable;
use Bitrix\Catalog\MeasureTable;
use Bitrix\Main\DB\SqlExpression;
use Design2u\Syncms\Configuration;
use Bitrix\Main\Loader;
use Bitrix\Sale\Order;
use Bitrix\Main\Security\Random;
use Bitrix\Main\Config\Option;
use Design2u\Syncms\Configurations\Main as MainConfigurations;
use Design2u\Syncms\Configurations\Orders as OrderConfigurations;
use Design2u\Syncms\Configurations\Products as ProductConfigurations;
use Design2u\Syncms\Helper;
use Design2u\Syncms\MS\Endpoints\Bundle;
use Design2u\Syncms\MS\Endpoints\Country;
use Design2u\Syncms\MS\Endpoints\CustomEntity;
use Design2u\Syncms\MS\Endpoints\PriceType;
use Design2u\Syncms\Ms\Endpoints\Currency;
use Design2u\Syncms\MS\Endpoints\Service as ServiceMS;
use Design2u\Syncms\Ms\Endpoints\Uom;
use Design2u\Syncms\MS\Endpoints\Product;
use Design2u\Syncms\MS\Endpoints\Variant;
use Design2u\Syncms\MS\EntityFactory;
use Design2u\Syncms\Services\Collection;
use Design2u\Syncms\Site\Catalog as CatalogHelper;

Loader::includeModule("catalog");
Loader::includeModule("iblock");
Loader::includeModule("sale");

class CSyncProductsToMs
{
    public $order_id;
    private $iblock_id;
    private $offers_iblock_id;
    private $offers_link_prop_id;
    private $sync_description;
    private $mas_prod_props;
    private $attributesMS = [];
    private $mas_standart_prod_props;
    private $currencies;
    private $setting_offer_props;
    private int $sync_nds;
    private int $sync_ves_kg;
    private array $prices;
    private ProductConfigurations $productConfigurations;
    private OrderConfigurations $orderConfigurations;
    private array $arMsPriceTypes;

    function __construct()
    {
        $this->productConfigurations = new ProductConfigurations();
        $this->orderConfigurations = new OrderConfigurations();

        $this->sync_description = intval(Option::get(Helper::MODULE_ID, "aprixit_sync_prod_description"));
        $this->sync_nds = COption::GetOptionInt(Helper::MODULE_ID, "aprixit_sync_prod_nds");
        $this->sync_ves_kg = COption::GetOptionInt(Helper::MODULE_ID, "aprixit_sync_prod_ves_kg");
        $this->prices = CAprixitPropsDB::GetPrices();
        $this->mas_prod_props = CAprixitPropsDB::GetProdProps();
        $this->currencies = Currency::createByDefaultConnection()->getHashTableCurrenciesByIsoCodes();

        $this->iblock_id = (new MainConfigurations())->getCatalogID();
        $arSkuDataIDs = (new CatalogHelper())->getRelationSKUIBlockIDByIDCatalog($this->iblock_id);

        $arMSPriceTypes = PriceType::createByDefaultConnection()
            ->jsonGet()
            ->getResponse();

        $this->arMsPriceTypes = [];
        if (!empty($arMSPriceTypes)) {
            $this->arMsPriceTypes = Collection::collect($arMSPriceTypes)
                ->mapWithKeys(fn ($arPrice) => [
                    $arPrice['id'] => $arPrice['meta']
                ])
                ->toArray();
        }

        $this->getSitePropMSMapping();
        $this->offers_link_prop_id = $arSkuDataIDs['SKU_PROPERTY_ID'];
        $this->offers_iblock_id = $arSkuDataIDs['IBLOCK_ID'];
        $this->splitProps();
    }

    private function getSitePropMSMapping(): void
    {
        $arResult = [];
        $listRelationPropsSKU = $this->productConfigurations->getSkuPropsRelations();
        $characteristicsMetadata = Variant::createByDefaultConnection()
            ->setPersonalPartHref('metadata')
            ->jsonGet()
            ->getResponseField("characteristics");

        foreach ($listRelationPropsSKU as $key_p => $prop_id) {
            foreach ($characteristicsMetadata as $mass_prop) {
                if ($mass_prop['id'] == $prop_id) {
                    $arResult[$key_p]['id'] = $prop_id;
                    $arResult[$key_p]['name'] = $mass_prop['name'];
                    break;
                }
            }
        }
        $this->setting_offer_props = $arResult;
    }

    private function splitProps(): void
    {
        $this->mas_standart_prod_props = [];
        foreach ($this->mas_prod_props as $id_prop_site => $id_prop_ms) {
            if (in_array($id_prop_ms, ['volume', 'code', 'article', 'weight', 'country'])) {
                $this->mas_standart_prod_props[$id_prop_site] = $id_prop_ms;
                unset($this->mas_prod_props[$id_prop_site]);
            }
        }
    }

    private function generateMassAttributes($props): array
    {
        $result = [];
        foreach ($props as $prop) {
            if ((array_key_exists($prop['ID'], $this->mas_prod_props) || array_key_exists($prop['ID'], $this->mas_standart_prod_props)) && !empty($prop['VALUE'])) {

                $val = '';
                if ($prop["PROPERTY_TYPE"] == 'S' && !empty($prop['USER_TYPE_SETTINGS']['TABLE_NAME'])) {
                    if (is_array($prop['VALUE'])) {
                        $val = $prop['VALUE'][0];
                    } else {
                        $val = $prop['VALUE'];
                    }
                } else if (in_array($prop["PROPERTY_TYPE"], ['L', 'S', 'N'])) {
                    $val = $prop['VALUE'];
                } else if (in_array($prop["PROPERTY_TYPE"], ['E'])) {
                    $res_prop = CIBlockElement::GetByID($prop['VALUE']);
                    if ($ar_res_prop = $res_prop->GetNext()) {
                        $val = $ar_res_prop['NAME'];
                    }
                }

                $val = trim(strval($val));

                if (array_key_exists($prop['ID'], $this->mas_prod_props)) {
                    if ($this->attributesMS[$this->mas_prod_props[$prop['ID']]]['type'] == 'boolean') {
                        $val = (bool)$val;
                    }
                    if ($this->attributesMS[$this->mas_prod_props[$prop['ID']]]['type'] == 'long') {
                        $val = (int)$val;
                    }
                    if ($this->attributesMS[$this->mas_prod_props[$prop['ID']]]['type'] == 'double') {
                        $val = (double)$val;
                    }

                    $result['attributes'][] = [
                        'id' => $this->mas_prod_props[$prop['ID']],
                        'meta' => Product::createAttributeMetadataByID($this->mas_prod_props[$prop['ID']]),
                        'value' => $val
                    ];
                } else if (array_key_exists($prop['ID'], $this->mas_standart_prod_props)) {
                    if ($this->mas_standart_prod_props[$prop['ID']] == 'country') {
                        if (array_key_exists($val, $this->attributesMS['country']['variants'])) {
                            $result[$this->mas_standart_prod_props[$prop['ID']]] = $this->attributesMS['country']['variants'][$val];
                        } else {
                            $result_post_country = Country::createByDefaultConnection()
                                ->setAllBodyFields([
                                    'name' => $val
                                ])
                                ->jsonPost()
                                ->getResponse();

                            $result[$this->mas_standart_prod_props[$prop['ID']]]['meta'] = $result_post_country['meta'];
                        }
                    } else {
                        $result[$this->mas_standart_prod_props[$prop['ID']]] = $val;
                    }
                }
            }
        }

        foreach ($result['attributes'] as &$attribute) {
            if ($this->attributesMS[$attribute['id']]['type'] == 'customentity') {

                $attribute['meta'] = Product::createAttributeMetadataByID($attribute['id']);

                if (array_key_exists($attribute['value'], $this->attributesMS[$attribute['id']]['variants'])) {
                    $attribute['value'] = $this->attributesMS[$attribute['id']]['variants'][$attribute['value']];
                } else {
                    $attribute['value'] = $this->createItemCustomEntity($this->attributesMS[$attribute['id']]['id_spisok'], $attribute['value']);
                }
            }
        }

        return $result;
    }

    private function createItemCustomEntity(string $idEntity, string $nameAttribute): array
    {
        $result = [];
        $result['meta'] = CustomEntity::createByDefaultConnection()
            ->setPersonalPartHref($idEntity)
            ->setAllBodyFields(['name' => $nameAttribute])
            ->jsonPost()
            ->getResponseField("meta");

        return $result;
    }

    private function getFormatAllProductAttributes(): void
    {
        $arProductAttributes = Product::createByDefaultConnection()
            ->getAttributes()
            ->getResponseField("rows");

        $this->attributesMS = [];

        if (!empty($arProductAttributes)) {
            $this->attributesMS = Collection::collect($arProductAttributes)->mapWithKeys(function ($msAttribute) {
                $arFormatAttribute = [
                    "type" => $msAttribute["type"],
                    "id" => $msAttribute["id"]
                ];

                if ($msAttribute["type"] == 'customentity') {
                    $idCustomEntity = Helper::extractIDFromPersonalHref($msAttribute['customEntityMeta']['href']);
                    $arFormatAttribute["variants"] = $this->getListItemsEntity($idCustomEntity);
                    $arFormatAttribute["id_spisok"] = $idCustomEntity;
                }

                return [
                    $msAttribute['id'] => $arFormatAttribute
                ];
            })->toArray();
        }

        if (in_array('country', $this->mas_standart_prod_props)) {
            $this->attributesMS['country']['variants'] = $this->getListMSCountries();
        }
    }

    private function getListMSCountries(): array
    {
        $listAllCountries = Country::createByDefaultConnection()
            ->getAllEntities();

        if (empty($listAllCountries)) {
            return [];
        }

        return Collection::collect($listAllCountries)
            ->mapWithKeys(fn($arCountry) => [$arCountry["name"] => [
                "meta" => $arCountry["meta"]
            ]])
            ->toArray();
    }

    private function getListItemsEntity(string $idCustomEntity): array
    {
        $rawMSEntities = CustomEntity::createByDefaultConnection()
            ->setPersonalPartHref($idCustomEntity)
            ->getAllEntities();

        if (empty($rawMSEntities)) {
            return [];
        }

        return Collection::collect($rawMSEntities)
            ->mapWithKeys(fn($arMSItem) => [$arMSItem["name"] => [
                "meta" => $arMSItem["meta"]
            ]])->toArray();
    }

    public function checkAndProcessBundles(array $arExtCodesBundles): array
    {
        if (empty($arExtCodesBundles)) {
            return [];
        }

        $complect = new CSyncComplect($arExtCodesBundles, false, '_BY_ORDER');
        $mass_complects = $complect->fetchBundleComponents();
        if (!empty($mass_complects)) {
            return $this->syncProductsAndBundles($arExtCodesBundles, $mass_complects, 'bundle');
        }

        return [];
    }

    private function getHashMapExtCodeToMetaFromMSRows(array $msRows): array
    {
        if (empty($msRows)) {
            return [];
        }

        return Collection::collect($msRows)
            ->mapWithKeys(fn ($arRow) => [
                $arRow['externalCode'] => $arRow['meta']
            ])
            ->toArray();
    }

    public function syncServices(array $arCodeServices): array
    {
        if (empty($arCodeServices)) {
            return [];
        }

        $foundMSServices = ServiceMS::createByDefaultConnection()
            ->setFilter([
                "externalCode" => $arCodeServices
            ])
            ->jsonGet()
            ->getResponseField("rows");

        $arFormatMSServices = $this->getHashMapExtCodeToMetaFromMSRows($foundMSServices);

        $newExtCodes = $arCodeServices;
        if (!empty($foundMSServices)) {
            $arFoundExtCodes = Collection::collect($foundMSServices)
                ->map(fn ($arService) => $arService['externalCode'])
                ->toArray();

            $newExtCodes = array_diff($arCodeServices, $arFoundExtCodes);
        }

        if (!empty($newExtCodes)) {
            $dbFoundServices = ProductTable::getList(
                [
                    'filter' => [
                        'ELEMENT_XML_ID' => $newExtCodes
                    ],
                    'select' => [
                        "ID",
                        "PRICE_ID" => "PRICE.ID",
                        "CURRENCY" => "PRICE.CURRENCY",
                        "PRICE_VALUE" => "PRICE.PRICE",
                        "GROUP_PRICE_ID" => "PRICE.CATALOG_GROUP_ID",
                        "PRICE_QUANTITY_FROM" => "PRICE.QUANTITY_FROM",
                        "PRICE_QUANTITY_TO" => "PRICE.QUANTITY_TO",
                        "ELEMENT_" => 'IBLOCK_ELEMENT',
                    ],
                    'runtime' => [
                        'PRICE' => [
                            'data_type' => PriceTable::class,
                            'reference' => [
                                '=this.ID' => 'ref.PRODUCT_ID',
                            ]
                        ]
                    ]
                ]
            );
            $arFormatSiteServices = [];
            while ($arService = $dbFoundServices->fetch()) {
                $arFormatSiteServices[$arService["ELEMENT_XML_ID"]]["NAME"] = $arService["ELEMENT_NAME"];
                $arFormatSiteServices[$arService["ELEMENT_XML_ID"]]["PRICES"][] = [
                    "GROUP_PRICE_ID" => $arService["GROUP_PRICE_ID"],
                    "PRICE" => $arService["PRICE_VALUE"],
                    "CURRENCY" => $arService["CURRENCY"]
                ];
            }

            if (!empty($arFormatSiteServices)) {
                $arServicePriceRelations = $this->orderConfigurations->getServicePrices();

                $formatPriceRelationSiteToMSID = [];
                if (!empty($arServicePriceRelations)) {
                    $formatPriceRelationSiteToMSID = Collection::collect($arServicePriceRelations)
                        ->mapWithKeys(fn ($arRelation) => [
                            $arRelation['PRICE_ID'] => $arRelation["PRICE_MS_ID"]
                        ])
                        ->toArray();
                }

                $arBody = [];
                foreach ($arFormatSiteServices as $xmlID => $arService) {
                    $arServiceItemBody = [
                        "name" => $arService["NAME"],
                        "externalCode" => (string)$xmlID,
                    ];

                    if (!empty($arService["PRICES"]) && !empty($formatPriceRelationSiteToMSID)) {
                        $arServiceItemBody["salePrices"] = Collection::collect($arService["PRICES"])
                            ->filter(fn ($arPriceSite) => isset($formatPriceRelationSiteToMSID[$arPriceSite["GROUP_PRICE_ID"]]))
                            ->values()
                            ->map(fn ($arPriceSite) => [
                                'priceType' => [
                                    'meta' => $this->arMsPriceTypes[$formatPriceRelationSiteToMSID[$arPriceSite["GROUP_PRICE_ID"]]]
                                ],
                                'value' => floatval($arPriceSite["PRICE"] * 100),
                                'currency' => [
                                    'meta' => Currency::createMetaArrayByID($this->currencies[$arPriceSite["CURRENCY"]])
                                ]
                            ])
                            ->toArray();
                    }

                    $arBody[] = $arServiceItemBody;
                }

                if (!empty($arBody)) {
                    $arAddedServices = ServiceMS::createByDefaultConnection()
                        ->setAllBodyFields($arBody)
                        ->jsonPost()
                        ->getResponse();

                    $arFormatMSServices = array_merge($arFormatMSServices, $this->getHashMapExtCodeToMetaFromMSRows($arAddedServices));
                }
            }
        }

        return $arFormatMSServices;
    }

    public function syncProductsAndBundles(array $product_externals, $mass_complects = [], $type_entity = 'product'): array
    {
        if (empty($product_externals)) {
            return [];
        }

        $arChunksExtCode = array_chunk($product_externals, 50);
        $products_ms = [];
        foreach ($arChunksExtCode as $arChunkCodes) {
            $msClient = EntityFactory::getEntity($type_entity)::createByDefaultConnection();

            $rowsMSItems = $msClient
                ->setFilter([
                    "externalCode" => $arChunkCodes
                ])
                ->jsonGet()
                ->getResponseField("rows");

            $products_ms = array_merge($products_ms, $rowsMSItems);
        }

        $arFormatMSProducts = $this->getHashMapExtCodeToMetaFromMSRows($products_ms);
        $externals_ms = [];
        foreach ($products_ms as $prod_ms) {
            $externals_ms[] = $prod_ms['externalCode'];
        }

        $externals = array_diff($product_externals, $externals_ms);

        if (!empty($externals)) {
            if (!empty($this->mas_prod_props) || !empty($this->mas_standart_prod_props)) {
                $this->getFormatAllProductAttributes();
            }

            $arSelect = ["ID", "NAME", "XML_ID", "DETAIL_TEXT", "*"];
            foreach ($this->prices as $key_p => $price) {
                $arSelect[] = "CATALOG_GROUP_" . $key_p;
            }

            $dbFindCatalogItems = ProductTable::getList(
                [
                    'filter' => ['ELEMENT_XML_ID' => $externals],
                    'select' => [
                        'MEASURE',
                        "ELEMENT_" => 'IBLOCK_ELEMENT',
                    ]
                ]
            );
            $arFindItemsCatalog = [];
            while ($rc = $dbFindCatalogItems->fetch()) {
                $arFindItemsCatalog[$rc['ELEMENT_ID']] = [
                    'MEASURE' => $rc['MEASURE'],
                    'XML_ID' => $rc['ELEMENT_XML_ID']
                ];
            }

            $dbDefaultMeasure = MeasureTable::getList([
                'filter' => ['IS_DEFAULT' => 'Y'],
                'select' => ['ID']
            ])->fetch();

            $idDefaultMeasure = $dbDefaultMeasure['ID'];
            $arPresetJsonMeasures = Configuration::getJson('bindsMeasures');

            $res = CIBlockElement::GetList(["SORT" => "ASC"], ["IBLOCK_ID" => $this->iblock_id, "XML_ID" => $externals], false, ["nPageSize" => 200], $arSelect);
            while ($ob = $res->GetNextElement()) {
                $arFields = $ob->GetFields();
                $arProperties = $ob->GetProperties();

                $array_push = [
                    'name' => html_entity_decode($arFields['~NAME']),
                    'externalCode' => $arFields['XML_ID']
                ];

                if (!empty($this->mas_prod_props) || !empty($this->mas_standart_prod_props)) {
                    $props_and_fields = $this->generateMassAttributes($arProperties);

                    $array_push = array_merge($array_push, $props_and_fields);

                    foreach ($this->mas_standart_prod_props as $key_standart_prod_prop => $standart_prod_prop) {

                        if (strripos($key_standart_prod_prop, 'standart-aprix-field-') !== false) {
                            $prod_field = substr($key_standart_prod_prop, 21);
                            if (!empty($arFields['CATALOG_' . $prod_field])) {
                                $array_push[$standart_prod_prop] = $arFields['CATALOG_' . $prod_field];
                            }
                        }
                    }

                    foreach ($this->mas_prod_props as $key_prod_prop => $prod_prop) {
                        if (strripos($key_prod_prop, 'standart-aprix-field-') !== false) {
                            $prod_field = substr($key_prod_prop, 21);
                            if (!empty($arFields['CATALOG_' . $prod_field])) {
                                $attribute = [
                                    'meta' => Product::createAttributeMetadataByID($prod_prop)
                                ];
                                $attr_val = $arFields['CATALOG_' . $prod_field];
                                if ($this->attributesMS[$prod_prop]['type'] == 'customentity') {
                                    if (array_key_exists($attr_val, $this->attributesMS[$prod_prop]['variants'])) {
                                        $attribute['value'] = $this->attributesMS[$prod_prop]['variants'][$attr_val];
                                    } else {
                                        $attribute['value'] = $this->createItemCustomEntity($this->attributesMS[$prod_prop]['id_spisok'], $attr_val);
                                    }
                                } else {
                                    $attribute['value'] = $attr_val;
                                }

                                $array_push['attributes'][] = $attribute;
                            }
                        }
                    }

                    if (empty($array_push['attributes'])) {
                        unset($array_push['attributes']);
                    }
                    if (!empty($array_push['volume'])) {
                        $array_push['volume'] = floatval($array_push['volume']);
                    } else {
                        unset($array_push['volume']);
                    }
                    if (!empty($array_push['weight'])) {
                        $array_push['weight'] = floatval($array_push['weight']);
                        if ($this->sync_ves_kg) {
                            $array_push['weight'] = $array_push['weight'] / 1000;
                        }
                    } else {
                        unset($array_push['weight']);
                    }
                }

                if ($this->sync_description && !empty(trim($arFields['DETAIL_TEXT']))) {
                    $array_push['description'] = strval($arFields['DETAIL_TEXT']);
                }

                if ($this->sync_nds && !empty($arFields['CATALOG_VAT'])) {
                    $array_push['vat'] = floatval($arFields['CATALOG_VAT']);
                }

                //set prices
                foreach ($this->prices as $key_pp => $price_name) {
                    if (!empty($arFields['CATALOG_PRICE_' . $key_pp])) {

                        $array_price = [
                            'priceType' => [
                                'meta' => PriceType::createMetaArrayByID($price_name, ['metadataHref'])
                            ],
                            'value' => floatval($arFields['CATALOG_PRICE_' . $key_pp] * 100)
                        ];
                        if (!empty($this->currencies[$arFields['CATALOG_CURRENCY_' . $key_pp]])) {

                            $array_price['currency'] = [
                                'meta' => Currency::createMetaArrayByID($this->currencies[$arFields['CATALOG_CURRENCY_' . $key_pp]])
                            ];
                        }
                        $array_push['salePrices'][] = $array_price;
                    }
                }

                /* Measures */
                if ($arFindItemsCatalog[$arFields['ID']]) {

                    $idMeasureCatalog = $arFindItemsCatalog[$arFields['ID']]['MEASURE'];
                    $arFindBindOption = array_values(array_filter($arPresetJsonMeasures, function ($arBinds) use ($idMeasureCatalog) {
                        return $arBinds['idSite'] == $idMeasureCatalog;
                    }));

                    if (isset($arFindBindOption[0]['idMS']) && $arFindBindOption[0]['idMS']) {
                        $idMSMeasurePush = $arFindBindOption[0]['idMS'];
                    } else {
                        $arFindBindOptionDefault = array_values(array_filter($arPresetJsonMeasures, function ($arBinds) use ($idDefaultMeasure) {
                            return $arBinds['idSite'] == $idDefaultMeasure;
                        }));

                        if (!empty($arFindBindOptionDefault) && isset($arFindBindOptionDefault[0]['idMS'])) {
                            $idMSMeasurePush = $arFindBindOptionDefault[0]['idMS'];
                        }
                    }

                    if (isset($idMSMeasurePush) && $idMSMeasurePush) {
                        $array_push['uom'] = [
                            'meta' => Uom::createMetaArrayByID($idMSMeasurePush)
                        ];
                    }
                }
                /* END Measures*/

                $msClient = EntityFactory::getEntity($type_entity)::createByDefaultConnection();

                $prod_temp = $msClient
                    ->setFilter([
                        "externalCode" => $array_push['externalCode']
                    ])
                    ->jsonGet()
                    ->getResponseField("rows");

                if (empty($prod_temp) && !empty($array_push['externalCode'])) {
                    if (!empty($mass_complects[$array_push['externalCode']])) {
                        $array_push += $mass_complects[$array_push['externalCode']];
                    }

                    $arAddedItems = EntityFactory::getEntity($type_entity)::createByDefaultConnection()
                        ->setAllBodyFields($array_push)
                        ->jsonPost()
                        ->getResponse();

                    $arFormatMSProducts = array_merge($arFormatMSProducts, $this->getHashMapExtCodeToMetaFromMSRows($arAddedItems));
                }
            }
        }

        return $arFormatMSProducts;
    }

    public function syncSKUToVariants(array $offers_externals, array $product_only_offers_externals): array
    {
        if (empty($product_only_offers_externals) || empty($offers_externals)) {
            return [];
        }

        $arChunksExtCodes = array_chunk($offers_externals, 50);
        $variants_ms = [];
        foreach ($arChunksExtCodes as $arChunkCode) {
            $rowsMSVariants = Variant::createByDefaultConnection()
                ->setFilter([
                    "externalCode" => $arChunkCode
                ])
                ->jsonGet()
                ->getResponseField("rows");

            $variants_ms = array_merge($variants_ms, $rowsMSVariants);
        }

        $arFormatVariants = $this->getHashMapExtCodeToMetaFromMSRows($variants_ms);

        $externals_ms = [];
        foreach ($variants_ms as $var_ms) {
            $externals_ms[] = $var_ms['externalCode'];
        }
        $externals = array_diff($offers_externals, $externals_ms);

        $arChunksExtCodes = array_chunk($product_only_offers_externals, 50);
        $products_ms = [];
        foreach ($arChunksExtCodes as $arChunkCode) {
            $rowsMSProducts = Product::createByDefaultConnection()
                ->setFilter([
                    "externalCode" => $arChunkCode
                ])
                ->jsonGet()
                ->getResponseField("rows");

            $products_ms = array_merge($products_ms, $rowsMSProducts);
        }

        if (!empty($externals)) {
            $mass_prod_ext_id = [];
            foreach ($products_ms as $prod_ms) {
                $mass_prod_ext_id[$prod_ms['externalCode']] = ['meta' => $prod_ms['meta']];
            }

            $arSelect = ["PROPERTY_" . $this->offers_link_prop_id . ".XML_ID", "*"];
            foreach ($this->prices as $key_p => $price) {
                $arSelect[] = "CATALOG_GROUP_" . $key_p;
            }
            $res = CIBlockElement::GetList(["SORT" => "ASC"], ["IBLOCK_ID" => (int)$this->offers_iblock_id, "XML_ID" => $externals], false, false, $arSelect);

            while ($ob = $res->GetNextElement()) {

                $arFields = $ob->GetFields();
                $arProps = $ob->GetProperties();

                $characteristics = [];
                $characteristics_all = [];

                foreach ($arProps as $prop) {
                    if (in_array($prop['PROPERTY_TYPE'], ['S', 'L', 'E', 'N']) && $prop['CODE'] != 'CML2_LINK') {

                        if (array_key_exists($prop['ID'], $this->setting_offer_props)) {
                            $name_prop = $this->setting_offer_props[$prop['ID']]['name'];
                        } else {
                            $name_prop = trim($prop['NAME']);
                        }

                        if (!empty($prop['VALUE'])) {

                            if ($prop['PROPERTY_TYPE'] == 'E') {
                                $res_prop = CIBlockElement::GetByID($prop['VALUE']);
                                if ($ar_res_prop = $res_prop->GetNext()) {
                                    $prop['VALUE'] = $ar_res_prop['NAME'];
                                }
                            }

                            $characteristics[] = ["name" => $name_prop, "value" => trim(strval($prop['VALUE']))];
                        }
                        $characteristics_all[] = ["name" => $name_prop, "value" => "####" . Random::getString(10, true)];
                    }
                }
                if (empty($characteristics)) {
                    $characteristics = $characteristics_all;
                }

                $array_push = [
                    'name' => html_entity_decode($arFields['~NAME']),
                    'externalCode' => $arFields['XML_ID'],
                    'product' => $mass_prod_ext_id[$arFields['PROPERTY_' . $this->offers_link_prop_id . '_XML_ID']],
                    'characteristics' => $characteristics
                ];
                foreach ($this->prices as $key_pp => $price_name) {
                    if (!empty($arFields['CATALOG_PRICE_' . $key_pp])) {
                        $array_price = [
                            'priceType' => [
                                'meta' => PriceType::createMetaArrayByID($price_name, ['metadataHref'])
                            ],
                            'value' => floatval($arFields['CATALOG_PRICE_' . $key_pp] * 100)
                        ];
                        if (!empty($this->currencies[$arFields['CATALOG_CURRENCY_' . $key_pp]])) {
                            $array_price['currency'] = [
                                'meta' => Currency::createMetaArrayByID($this->currencies[$arFields['CATALOG_CURRENCY_' . $key_pp]])
                            ];
                        }
                        $array_push['salePrices'][] = $array_price;
                    }
                }

                $arAddedVariants = Variant::createByDefaultConnection()
                    ->setAllBodyFields($array_push)
                    ->jsonPost()
                    ->getResponse();

                $arFormatVariants = array_merge($arFormatVariants, $this->getHashMapExtCodeToMetaFromMSRows($arAddedVariants));
            }
        }

        return $arFormatVariants;
    }
}


?>
