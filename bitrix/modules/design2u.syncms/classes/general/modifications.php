<?

use Bitrix\Highloadblock\HighloadBlockTable;
use Design2u\Syncms\Configuration;
use Bitrix\Catalog\Model\Price;
use Bitrix\Iblock\PropertyTable;
use Design2u\Syncms\DB\Services\ExternalCodeCache;
use Design2u\Syncms\Helper;
use Bitrix\Main\Config\Option;
use Design2u\Syncms\Logger\VariantLogger;
use Design2u\Syncms\MS\Endpoints\Currency;
use Bitrix\Main\Localization\Loc;
use Design2u\Syncms\MS\Endpoints\Variant;
use Design2u\Syncms\Services\Collection;
use Design2u\Syncms\Site\Catalog as CatalogHelper;

class CSyncModifications
{
    private $limit;
    private $id_active_prop;
    private $ms_modifications;
    private $iblock_id;
    private $offers_iblock_id;
    private $offers_propery_id;
    private $mas_prices;
    private $currencies;
    private $offers_props_site;
    private $mas_offer_prop_codes;
    private $dubl_ves_gab;
    private $dubl_nds_flag;
    private $include_nds_flag;
    private $set_empty_props;
    private $update_flag;
    private $create_flag;
    private $typeBindsBarcodesSKU;
    private $bindsBarcodesSKU;
    private VariantLogger $variantLogger;
    private int $dubl_name_offer;
    private int $sync_barcodes;

    function __construct()
    {
        $this->limit = (int)Option::get(Helper::MODULE_ID, 'aprixit_sync_variant_steps');
        $this->iblock_id = COption::GetOptionInt(Helper::MODULE_ID, 'aprixit_sync_id_iblock_prod');
        $arCatalog = CCatalogSku::GetInfoByIBlock($this->iblock_id);
        $this->offers_iblock_id = $arCatalog['IBLOCK_ID'];
        $this->offers_propery_id = $arCatalog['SKU_PROPERTY_ID'];
        $this->currencies = Currency::createByDefaultConnection()->getHashTableCurrenciesByIDs();
        $this->mas_offer_prop_codes = CAprixitPropsDB::GetOfferProps();
        $this->dubl_ves_gab = COption::GetOptionInt(Helper::MODULE_ID, 'aprixit_sync_dubl_ves_gab');
        $this->dubl_name_offer = COption::GetOptionInt(Helper::MODULE_ID, "aprixit_sync_dubl_prod_props");
        $this->update_flag = COption::GetOptionInt(Helper::MODULE_ID, "aprixit_sync_update_prod_flag");
        $this->create_flag = COption::GetOptionInt(Helper::MODULE_ID, "aprixit_sync_webhooks_prod");
        $this->dubl_nds_flag = COption::GetOptionInt(Helper::MODULE_ID, "aprixit_sync_prod_dubl_nds") && COption::GetOptionInt(Helper::MODULE_ID, "aprixit_sync_prod_nds");
        $this->include_nds_flag = COption::GetOptionInt(Helper::MODULE_ID, 'aprixit_sync_include_nds');
        $this->sync_barcodes = COption::GetOptionInt(Helper::MODULE_ID, "aprixit_sync_barcodes");
        $this->set_empty_props = COption::GetOptionInt(Helper::MODULE_ID, "aprixit_sync_prod_props_set_empty");

        $this->typeBindsBarcodesSKU = Configuration::get('typeBindsSKUBarcodes');
        $this->bindsBarcodesSKU = Configuration::getJson('bindsSKUBarcodes');

        $mas_prices = CAprixitPropsDB::GetPrices();
        $this->mas_prices = !empty($mas_prices) ? $mas_prices : [];

        $name_act_prop = COption::GetOptionString(Helper::MODULE_ID, "aprixit_sync_name_active_prop");
        if ($name_act_prop == 'notsetdubl') {
            $name_act_prop = 'notset';
        }
        $this->id_active_prop = $name_act_prop;
        $this->GetOfferProps();

        $isCollectDetailLogs = Option::get(Helper::MODULE_ID, 'isCollectDetailLogs', 0);
        $this->variantLogger = new VariantLogger($_SERVER['DOCUMENT_ROOT'], !!$isCollectDetailLogs);
    }

//    public function getData($step = 0): int
    public function getData($nextHref = ""): array
    {
//        $result = $this->GetModificationsMS($step);
        $result = $this->getFormatVariantsFromMS($nextHref);
        if (!empty($this->ms_modifications)) {
            $this->GetOffersSite();
            $this->GetGeneralProductsData();
            $this->GetPrices();
            $this->GenerateMassProps();
            if ($this->sync_barcodes) {
                $this->Getbarcodes();
            }
        }

        return $result;
    }

    private function GetOffersSite(): void
    {
        if (!empty($this->ms_modifications)) {
            $res_el_temp = CIBlockElement::GetList([], ["IBLOCK_ID" => $this->offers_iblock_id, "XML_ID" => array_keys($this->ms_modifications)], false, false, ["ID", "XML_ID"]);

            while ($ob = $res_el_temp->GetNext()) {
                $this->ms_modifications[$ob["XML_ID"]]['ID'] = $ob["ID"];
            }
            $dbBarCode = CCatalogStoreBarCode::getList([], ["PRODUCT_ID" => array_column($this->ms_modifications, 'ID')]);
            $barcodes = [];
            while ($arBarCode = $dbBarCode->GetNext()) {
                $barcodes[$arBarCode['PRODUCT_ID']][] = $arBarCode;
            }

            foreach ($this->ms_modifications as &$modification) {
                if (array_key_exists($modification['ID'], $barcodes)) {
                    $modification['SITE_BARCODES'] = $barcodes[$modification['ID']];
                }
            }
        }
    }

    private function addBarcodesArProps(array &$propsForUpdate, array $listBarcodes): void
    {
        $typeBarcodesSynch = $this->typeBindsBarcodesSKU;
        $bindsBarcodesSynch = $this->bindsBarcodesSKU;

        switch ($typeBarcodesSynch) {
            case 'order':
                if (!empty($bindsBarcodesSynch)) {
                    $checkUpdateProps = [];
                    foreach ($listBarcodes as $pos => $arBarcode) {
                        $findBind = array_values(array_filter($bindsBarcodesSynch, function ($bind) use ($pos) {
                            return $bind['codeBC'] == ($pos + 1);
                        }));
                        if (isset($findBind[0])) {
                            $propsForUpdate[$findBind[0]['codeProperty']] = current($arBarcode);
                            $checkUpdateProps[] = $findBind[0]['codeProperty'];
                        }
                    }
                    $listPropsForClear = array_filter($bindsBarcodesSynch, function ($bind) use ($checkUpdateProps) {
                        return !in_array($bind['codeProperty'], $checkUpdateProps);
                    });
                    if (!empty($listPropsForClear)) {
                        foreach ($listPropsForClear as $arBindDB) {
                            $propsForUpdate[$arBindDB['codeProperty']] = false;
                        }
                    }
                }
                break;
            case 'type':
                if (!empty($bindsBarcodesSynch)) {
                    foreach ($bindsBarcodesSynch as $arBindDB) {
                        $findBarCode = array_values(array_filter($listBarcodes, function ($msItemBarcode) use ($arBindDB) {
                            return key($msItemBarcode) == $arBindDB['codeBC'];
                        }));

                        if (!empty($findBarCode)) {
                            $msBarcode = current($findBarCode);
                            $propsForUpdate[$arBindDB['codeProperty']] = $msBarcode;
                        } else {
                            $propsForUpdate[$arBindDB['codeProperty']] = false;
                        }
                    }
                }
                break;
        }
    }

    public function getFormatVariantsFromMS(string $nextHref = ""): array
    {
        $msVariantClient = Variant::createByDefaultConnection();

        if (empty($nextHref)) {
            $msVariantClient
                ->setLimit($this->limit);

            if ($this->id_active_prop == 'archived') {
                $msVariantClient
                    ->setFilter([
                        "archived" => [
                            "false", "true"
                        ]
                    ]);
            }
        } else {
            $msVariantClient
                ->setFullPath($nextHref);
        }

        $arResponseVariants = $msVariantClient->jsonGet();
        $arRowsResponse = $arResponseVariants->getResponseField("rows");
        $arMetaResponse = $arResponseVariants->getResponseField("meta");

        if (!empty($arRowsResponse)) {
            $this->ms_modifications = Collection::collect($arRowsResponse)
                ->filter(fn ($arMSVariant) => $arMSVariant['meta']['type'] == 'variant')
                ->mapWithKeys(function ($arMSVariant) {
                    $arFormatVariant = [];

                    $arCharacteristics = Collection::collect($arMSVariant['characteristics'])
                        ->filter(fn ($arCharacteristic) => array_key_exists($arCharacteristic['id'], $this->offers_props_site))
                        ->map(fn ($arCharacteristic) => [
                            'id' => $arCharacteristic['id'],
                            'value' => Helper::checkAndCorrectEncoding($arCharacteristic['value'])
                        ])
                        ->toArray();

                    if (!empty($arCharacteristics)) {
                        $arFormatVariant["characteristics"] = $arCharacteristics;
                    }

                    $arFormatVariant['salePrices'] = $arMSVariant['salePrices'];
                    $arFormatVariant['barcodes'] = $this->getFilteredBarcodes($arMSVariant['barcodes']);
                    $arFormatVariant['all_barcodes'] = $arMSVariant['barcodes'] ?? [];
                    $arFormatVariant['productHref'] = $arMSVariant['product']['meta']['href'];
                    $arFormatVariant['href'] = $arMSVariant['meta']['href'];
                    $arFormatVariant['FIELDS_SET']['EXTERNAL_ID'] = $arMSVariant['externalCode'];
                    $arFormatVariant['FIELDS_SET']['IBLOCK_ID'] = $this->offers_iblock_id;

                    if ($this->id_active_prop == 'archived') {
                        $arFormatVariant['FIELDS_SET']['ACTIVE'] = $arMSVariant['archived'] ? 'N' : 'Y';
                    }
                    if ($this->dubl_name_offer) {
                        $arFormatVariant['FIELDS_SET']['NAME'] = Helper::checkAndCorrectEncoding($arMSVariant['name']);
                    }

                    return [
                        $arMSVariant['externalCode'] => $arFormatVariant
                    ];
                })
                ->toArray();
        }

        $arReturn = [
            "nextStep" => "end"
        ];

        if ($arMetaResponse['nextHref']) {
            $arReturn = [
                "nextStep" => "process",
                "nextHref" => $arMetaResponse['nextHref']
            ];
        }

        return $arReturn;
    }

    private function getBarcodes(): void
    {
        $this->getBarcodesSite();
    }

    private function setBarCodes($offer): void
    {
        foreach ($offer['SITE_BARCODES'] as $barcode) {
            if (!in_array($barcode['BARCODE'], $offer['barcodes'])) {
                CCatalogStoreBarCode::delete($barcode['ID']);
            }
        }
        foreach ($offer['barcodes'] as $barcode_ms) {
            if (!empty($offer['SITE_BARCODES'])) {
                $barcodes_site = array_column($offer['SITE_BARCODES'], 'BARCODE');
                if (!in_array($barcode_ms, $barcodes_site)) {
                    continue;
                }
            }
            CCatalogStoreBarCode::Add([
                "PRODUCT_ID" => $offer["ID"],
                "BARCODE" => $barcode_ms
            ]);
        }
    }

    private function getBarcodesSite(): void
    {
        $dbBarCode = CCatalogStoreBarCode::getList([], ["PRODUCT_ID" => array_column($this->ms_modifications, "ID")]);
        $barcodes = [];
        while ($arBarCode = $dbBarCode->GetNext()) {
            $barcodes[$arBarCode['PRODUCT_ID']][] = $arBarCode;
        }

        foreach ($this->ms_modifications as $xml_offer => $offer) {
            if (array_key_exists($offer['ID'], $barcodes)) {
                $this->ms_modifications[$xml_offer]['SITE_BARCODES'] = $barcodes[$offer['ID']];
            }
        }
    }

    private function getFilteredBarcodes($barcodes): array
    {
        $result = [];
        foreach ($barcodes as $barcode) {
            if (array_key_exists('ean13', $barcode)) {
                $result[] = $barcode['ean13'];
            }
        }

        return $result;
    }

    private function GetGeneralProductsData(): void
    {
        $rawCacheRows = (new ExternalCodeCache())
            ->getExtCodesByLinks(array_column($this->ms_modifications, 'productHref'));

        $hashMapXMLToUrl = Collection::collect($rawCacheRows)
            ->mapWithKeys(fn ($row) => [
                $row["UF_XML"] => $row["UF_URL"]
            ])
            ->toArray();

        $listFoundProducts = (new CatalogHelper())->getListProductsByFilter([
            "ELEMENT_XML_ID" => array_keys($hashMapXMLToUrl),
            "ELEMENT_IBLOCK_ID" => $this->iblock_id
        ], [
            'WEIGHT',
            'WIDTH',
            'LENGTH',
            'HEIGHT',
            'VAT_ID',
            'MEASURE'
        ]);

        $temp_href_id = [];
        $temp_prod_props = CAprixitPropsDB::GetProdProps();
        foreach ($listFoundProducts as $idProduct => $arProduct) {
            $hrefEntity = $hashMapXMLToUrl[$arProduct['ELEMENT_XML_ID']];
            if (!empty($hrefEntity)) {
                $temp_href_id[$hrefEntity]['PROPERTIES'][$this->offers_propery_id] = $idProduct;
                if ($this->dubl_ves_gab) {
                    if (array_key_exists('standart-aprix-field-WEIGHT', $temp_prod_props) && ($this->set_empty_props || !empty($arProduct['WEIGHT']))) {
                        $temp_href_id[$hrefEntity]['CATALOG_SET']['WEIGHT'] = $arProduct['WEIGHT'];
                    }
                    if (array_key_exists('standart-aprix-field-WIDTH', $temp_prod_props) && ($this->set_empty_props || !empty($arProduct['WEIGHT']))) {
                        $temp_href_id[$hrefEntity]['CATALOG_SET']['WIDTH'] = $arProduct['WIDTH'];
                    }
                    if (array_key_exists('standart-aprix-field-LENGTH', $temp_prod_props) && ($this->set_empty_props || !empty($arProduct['WEIGHT']))) {
                        $temp_href_id[$hrefEntity]['CATALOG_SET']['LENGTH'] = $arProduct['LENGTH'];
                    }
                    if (array_key_exists('standart-aprix-field-HEIGHT', $temp_prod_props) && ($this->set_empty_props || !empty($arProduct['WEIGHT']))) {
                        $temp_href_id[$hrefEntity]['CATALOG_SET']['HEIGHT'] = $arProduct['HEIGHT'];
                    }
                }
                $temp_href_id[$hrefEntity]['FIELDS_SET'] = [];
                if (!$this->dubl_name_offer) {
                    $temp_href_id[$hrefEntity]['FIELDS_SET']['NAME'] = Helper::checkAndCorrectEncoding($arProduct['NAME']);
                }
                if ($this->dubl_nds_flag) {
                    $temp_href_id[$hrefEntity]['CATALOG_SET']['VAT_ID'] = $arProduct['VAT_ID'];
                }
                if ($this->include_nds_flag) {
                    $temp_href_id[$hrefEntity]['CATALOG_SET']['VAT_INCLUDED'] = 'Y';
                }

                $arPresetJson = Configuration::getJson('bindsMeasures');
                if (!empty($arPresetJson)) {
                    $idSiteUOM = $arProduct['MEASURE'];
                    $arExistBindsOption = Collection::collect($arPresetJson)
                        ->filter(fn ($arBinds) => $idSiteUOM == $arBinds['idSite'])
                        ->values()
                        ->toArray();

                    if (!empty($arExistBindsOption)) {
                        $temp_href_id[$hrefEntity]['CATALOG_SET']['MEASURE'] = $arExistBindsOption[0]['idSite'];
                    }
                }
            }
        }

        $this->variantLogger->infoSmart($this->ms_modifications, 'MS_MODIFICATIONS');
        foreach ($this->ms_modifications as &$offer) {
            $offer['PROPERTIES'] = $temp_href_id[$offer['productHref']]['PROPERTIES'];
            if ($this->dubl_ves_gab) {
                $offer['CATALOG_SET'] = $temp_href_id[$offer['productHref']]['CATALOG_SET'];
            }
            if (!empty($temp_href_id[$offer['productHref']]['FIELDS_SET'])) {
                $offer['FIELDS_SET'] = array_merge($offer['FIELDS_SET'], $temp_href_id[$offer['productHref']]['FIELDS_SET']);
            }
            unset($offer['productHref']);
        }
    }

    private function GetPrices(): void
    {
        $mas_prices_temp = array_flip($this->mas_prices);
        foreach ($this->ms_modifications as &$modification) {
            foreach ($modification['salePrices'] as $salePrice) {
                if (array_key_exists($salePrice['priceType']['id'], $mas_prices_temp)) {
                    if ($salePrice['value']) {
                        $modification['PRICES'][$mas_prices_temp[$salePrice['priceType']['id']]]['PRICE'] = $salePrice['value'] / 100;
                    }
                    $id_cur_tov = Helper::extractIDFromPersonalHref($salePrice['currency']['meta']['href']);
                    $modification['PRICES'][$mas_prices_temp[$salePrice['priceType']['id']]]['CURRENCY'] = $this->currencies[$id_cur_tov];
                }
            }
            unset($modification['salePrices']);
        }
    }

    private function GenerateMassProps(): void
    {
        foreach ($this->ms_modifications as &$modification) {
            $props = [];
            if (is_array($modification['characteristics']) || is_object($modification['characteristics'])) {
                foreach ($modification['characteristics'] as $charact) {

                    if (strpos(strval($charact['value']), '####') !== false) {
                        continue;
                    }
                    $id_prop_ms = $charact['id'];

                    if (in_array($this->offers_props_site[$id_prop_ms]['TYPE'], ['L', 'A', 'E'])) {
                        if (!empty($this->offers_props_site[$id_prop_ms]['VARIANTS'][$charact['value']])) {
                            $props[$this->offers_props_site[$id_prop_ms]['ID']] = $this->offers_props_site[$id_prop_ms]['VARIANTS'][$charact['value']];
                        } else if ($this->offers_props_site[$id_prop_ms]['TYPE_MS'] == 'boolean' && !empty($this->offers_props_site[$id_prop_ms]['VARIANTS'])) {

                            if ($charact['value']) {
                                foreach ($this->offers_props_site[$id_prop_ms]['VARIANTS'] as $variant) {
                                    $props[$this->offers_props_site[$id_prop_ms]['ID']] = $variant;
                                    break;
                                }
                            } else {
                                $props[$this->offers_props_site[$id_prop_ms]['ID']] = '';
                            }

                        } else {
                            $cerated_prop_id = $this->CreatePropVariant($this->offers_props_site[$id_prop_ms], $charact['value']);
                            if ($cerated_prop_id) {

                                $this->offers_props_site[$id_prop_ms]['VARIANTS'][$charact['value']] = $cerated_prop_id;
                                $source = $this->offers_props_site[$id_prop_ms]['SOURCE'];
                                $must_set_variant = array_filter($this->offers_props_site, function ($prop_site) use ($source) {
                                    return $source == $prop_site['SOURCE'];
                                });
                                foreach ($must_set_variant as $key => $value) {
                                    if (empty($this->offers_props_site[$key]['VARIANTS'][$charact['value']])) {
                                        $this->offers_props_site[$key]['VARIANTS'][$charact['value']] = $cerated_prop_id;
                                    }
                                }

                                $props[$this->offers_props_site[$id_prop_ms]['ID']] = $this->offers_props_site[$id_prop_ms]['VARIANTS'][$charact['value']];
                            }
                        }
                    } else if (in_array($this->offers_props_site[$id_prop_ms]['TYPE'], ['S', 'F', 'N'])) {
                        $props[$this->offers_props_site[$id_prop_ms]['ID']] = $charact['value'];
                    }
                }
                unset($modification['characteristics']);

                if ($this->set_empty_props) {
                    foreach ($this->offers_props_site as $mass_prop) {
                        if (!array_key_exists($mass_prop['ID'], $props)) {
                            $props[$mass_prop['ID']] = '';
                        }
                    }
                }

                $modification['PROPERTIES'] = $modification['PROPERTIES'] ?? [];
                $modification['PROPERTIES'] = array_replace($modification['PROPERTIES'], $props);
            }
        }
    }

    private function CreatePropVariant($prop, $value)
    {
        if ($prop['TYPE'] == 'A') {
            $hlFindItems = HighloadBlockTable::getList(['filter' => ['TABLE_NAME' => $prop["SOURCE"]]])->fetchAll();
            $hldata = array_pop($hlFindItems);
            $entityClass = HighloadBlockTable::compileEntity($hldata)->getDataClass();
            $entityClass::add([
                'UF_XML_ID' => $value,
                'UF_NAME' => $value
            ]);

            return $value;
        } else if ($prop['TYPE'] == 'E') {
            $obNewElement = new CIBlockElement();

            $id_element = $obNewElement->Add([
                "NAME" => $value,
                "IBLOCK_ID" => $prop['SOURCE'],
                "CODE" => Helper::transliterate($value)
            ]);
            if ($id_element == false) {
                $id_element = $obNewElement->Add([
                    "NAME" => $value,
                    "IBLOCK_ID" => $prop['SOURCE'],
                    "CODE" => Helper::transliterate($value) . "_2"
                ]);
            }

            return $id_element;
        }

        return (new CIBlockPropertyEnum())->Add([
            'PROPERTY_ID' => $prop['ID'],
            'VALUE' => $value
        ]);
    }

    private function GetOfferProps(): void
    {
        $result_for_offers = [];
        $properties = PropertyTable::getList(['filter' => ["IBLOCK_ID" => [$this->offers_iblock_id], "PROPERTY_TYPE" => ['L', 'S', 'E', 'F', 'N']]])->fetchAll();

        foreach ($properties as $prop_fields) {

            if (array_key_exists($prop_fields["ID"], $this->mas_offer_prop_codes)) {
                $id_prop_ms = $this->mas_offer_prop_codes[$prop_fields["ID"]];
                $result_for_offers[$id_prop_ms]['ID'] = $prop_fields["ID"];
                $result_for_offers[$id_prop_ms]['TYPE'] = $prop_fields["PROPERTY_TYPE"];
                if ($prop_fields["PROPERTY_TYPE"] == 'S' && !empty($prop_fields['USER_TYPE_SETTINGS_LIST']['TABLE_NAME'])) {
                    $result_for_offers[$id_prop_ms]['TYPE'] = 'A';
                } else {
                    $result_for_offers[$id_prop_ms]['TYPE'] = $prop_fields["PROPERTY_TYPE"];
                }

                if ($prop_fields["PROPERTY_TYPE"] == 'L') {
                    $res_variants = CIBlockPropertyEnum::GetList(['SORT' => 'ASC'], ["IBLOCK_ID" => $prop_fields['IBLOCK_ID'], "CODE" => $prop_fields["CODE"]]);
                    while ($variant = $res_variants->GetNext()) {
                        $result_for_offers[$id_prop_ms]['VARIANTS'][htmlspecialchars_decode($variant['VALUE'])] = $variant['ID'];
                    }
                } else if ($prop_fields["PROPERTY_TYPE"] == 'S' && !empty($prop_fields['USER_TYPE_SETTINGS_LIST']['TABLE_NAME'])) {
                    $hlFindItems = HighloadBlockTable::getList([
                        'filter' => ['TABLE_NAME' => $prop_fields["USER_TYPE_SETTINGS_LIST"]["TABLE_NAME"]]
                    ])->fetchAll();
                    $hldata = array_pop($hlFindItems);
                    if ($hldata != NULL) {
                        $entityClass = HighloadBlockTable::compileEntity($hldata)->getDataClass();
                        $res_variants_spr = $entityClass::getList([
                            'select' => ['*'],
                            'order' => ['ID' => 'ASC'],
                            'filter' => []
                        ])->fetchAll();
                        $result_for_offers[$id_prop_ms]["SOURCE"] = $prop_fields['USER_TYPE_SETTINGS_LIST']['TABLE_NAME'];

                        foreach ($res_variants_spr as $res_var) {
                            if (!empty($res_var['UF_XML_ID'])) {
                                $result_for_offers[$id_prop_ms]['VARIANTS'][htmlspecialchars_decode($res_var['UF_XML_ID'])] = htmlspecialchars_decode($res_var['UF_XML_ID']);
                            }
                        }
                    }
                } else if ($prop_fields["PROPERTY_TYPE"] == 'E') {

                    $result_for_offers[$id_prop_ms]['SOURCE'] = $prop_fields['LINK_IBLOCK_ID'];

                    $res = CIBlockElement::GetList(
                        ["SORT" => "ASC"],
                        ["IBLOCK_ID" => IntVal($prop_fields['LINK_IBLOCK_ID'])],
                        false,
                        false,
                        ["ID", "NAME"]
                    );
                    while ($el_temp = $res->GetNext()) {
                        $result_for_offers[$id_prop_ms]['VARIANTS'][htmlspecialchars_decode($el_temp['NAME'])] = $el_temp['ID'];
                    }

                }
            }
        }
        $this->offers_props_site = $result_for_offers;
    }

    public function StartSync(): void
    {
        $num_added = 0;
        $num_updated = 0;
        if (is_array($this->ms_modifications) && !empty($this->ms_modifications)) {
            $price_result = Price::getList([
                "order" => ['ID' => 'DESC'],
                "filter" => [
                    "PRODUCT_ID" => array_column($this->ms_modifications, 'ID')
                ]
            ]);

            $prices_from_site = [];
            while ($price = $price_result->fetch()) {
                if (empty($prices_from_site[$price['PRODUCT_ID']][$price['CATALOG_GROUP_ID']])) {
                    $prices_from_site[$price['PRODUCT_ID']][$price['CATALOG_GROUP_ID']] = $price['ID'];
                } else {
                    Price::delete($price['ID']);
                }
            }

            foreach ($this->ms_modifications as $modification) {
                $obModification = new CIBlockElement();

                if (!empty($modification['ID']) && $this->update_flag) {
                    $this->variantLogger->infoDetail("el->Update (offer), id - " . $modification['ID'], [], [basename(__FILE__), __LINE__]);

                    if ($obModification->Update($modification['ID'], $modification['FIELDS_SET'], false, true, true, false) == false) {
                        $this->variantLogger->infoDetail(Loc::getMessage('LOG_ERROR_OFFER_UPDATE') . $obModification->LAST_ERROR . ' ID - ' . $modification['ID'] . ' ' . $modification['FIELDS_SET']['NAME'], [], [basename(__FILE__), __LINE__]);
                    } else {
                        $num_updated++;
                    }
                } else if (empty($modification['ID']) && $this->create_flag) {
                    $this->variantLogger->infoDetail("el->Add (offer)", [], [basename(__FILE__), __LINE__]);
                    $this->variantLogger->infoDetail($modification['FIELDS_SET'], [], [basename(__FILE__), __LINE__]);
                    if ($modification['ID'] = $obModification->Add($modification['FIELDS_SET'])) {
                        $num_added++;
                    } else {
                        $this->variantLogger->infoDetail(Loc::getMessage('LOG_ERROR_OFFER_CREATE') . $obModification->LAST_ERROR . ' ' . $modification['FIELDS_SET']['NAME'], [], [basename(__FILE__), __LINE__]);
                    }
                }

                if (!empty($modification['ID'])) {
                    (new ExternalCodeCache())->setLinkByXmlIDRow($modification['FIELDS_SET']['EXTERNAL_ID'], $modification['href'], 'offer');
//                    CAprixitHelp::SetHighloadConnection($modification['FIELDS_SET']['EXTERNAL_ID'], $modification['href'], 'offer');

                    $this->variantLogger->infoSmart($modification, 'modification');

                    $this->addBarcodesArProps($modification['PROPERTIES'], $modification['all_barcodes']);

                    CIBlockElement::SetPropertyValuesEx($modification['ID'], $this->offers_iblock_id, $modification['PROPERTIES']);
                    $modification['CATALOG_SET'] = isset($modification['CATALOG_SET']) ? $modification['CATALOG_SET'] : [];

                    $saveResult = (new CatalogHelper())
                        ->addOrUpdateProduct(array_merge(['ID' => $modification['ID']], $modification['CATALOG_SET']));

                    if (!$saveResult->isSuccess()) {
                        $this->variantLogger->info(Loc::getMessage("ERROR_ADD_ITEM_CATALOG", [
                            "#ID#" => $modification['ID'],
                            "#LIST_ERRORS#" => implode("; ", $saveResult->getErrorMessages())
                        ]));
                    }

                    foreach ($modification['PRICES'] as $key_price => $price_product) {
                        if (!empty($prices_from_site[$modification['ID']][$key_price])) {
                            if ($price_product['PRICE'] > 0 || !$this->set_empty_props) {
                                $set_mas_price = [
                                    'PRODUCT_ID' => $modification['ID'],
                                    'CATALOG_GROUP_ID' => $key_price,
                                    'PRICE' => $price_product['PRICE'],
                                    'CURRENCY' => $price_product['CURRENCY']
                                ];
                                if (empty($set_mas_price['CURRENCY'])) {
                                    unset($set_mas_price['CURRENCY']);
                                }
                                $result = Price::update($prices_from_site[$modification['ID']][$key_price], $set_mas_price);

                                $errors = $result->GetErrors();
                                if (!empty($errors)) {
                                    foreach ($errors as $error) {
                                        $this->variantLogger->info(Loc::getMessage('LOG_ERROR_OFFER_PRICE_UPDATE_TITLE', ["#OFFER_ID#" => $modification['ID']]) . $error->getMessage());
                                    }
                                }
                            } else if ($this->set_empty_props) {
                                Price::delete($prices_from_site[$modification['ID']][$key_price]);
                            }
                        } else if ($price_product['PRICE'] > 0 || !$this->set_empty_props) {
                            $set_mas_price = [
                                'PRODUCT_ID' => $modification['ID'],
                                'CATALOG_GROUP_ID' => $key_price,
                                'PRICE' => $price_product['PRICE'],
                                'CURRENCY' => $price_product['CURRENCY']
                            ];
                            if (empty($set_mas_price['CURRENCY'])) {
                                unset($set_mas_price['CURRENCY']);
                            }
                            $result = Price::add($set_mas_price);

                            $errors = $result->GetErrors();
                            if (!empty($errors)) {
                                foreach ($errors as $error) {
                                    $this->variantLogger->info(Loc::getMessage('LOG_ERROR_OFFER_PRICE_ADD', ["#PROD_ID#" => $modification['ID']]) . $error->getMessage());
                                }
                            }
                        }
                    }

                    $this->setBarCodes($modification);
                }
            }

            if ($num_added > 0) {
                $this->variantLogger->info(Loc::getMessage('OFFERS_ADD') . $num_added);
            }

            if ($num_updated > 0) {
                $this->variantLogger->info(Loc::getMessage('OFFERS_UPDATE') . $num_updated);
            }
        }
    }

    public function getMsModifications()
    {
        return $this->ms_modifications;
    }
}

?>