<?php

namespace Design2u\Syncms\Controller;

use Bitrix\Catalog\MeasureTable;
use Bitrix\Main\Application;
use Bitrix\Main\Config\Option;
use Bitrix\Main\DB\Exception;
use Bitrix\Main\Engine\Controller;
use \Bitrix\Main\Error;
use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Web\Json;
use Design2u\Syncms\Configuration;
use Design2u\Syncms\Configurations\Main as MainConfiguration;
use Design2u\Syncms\Configurations\Products as ProductSettings;
use Design2u\Syncms\Helper;
use Design2u\Syncms\Logger\SettingLogger;
use Design2u\Syncms\MS\Endpoints\Product;
use Design2u\Syncms\MS\Endpoints\ProductFolder;
use Design2u\Syncms\MS\Endpoints\Store;
use Design2u\Syncms\MS\Endpoints\Uom;
use Design2u\Syncms\MS\Endpoints\Variant;
use Design2u\Syncms\MS\MSConnect;
use Design2u\Syncms\Services\Collection;
use Design2u\Syncms\Services\MS\ProductFolders;
use Design2u\Syncms\Site\Catalog;
use Design2u\Syncms\Site\IBlock;

class Products extends Controller
{
    use HasSettingsLogger, HasCommonMethods;

    public function getFullTreeSections(array $listSectionsFromSettings = []): array
    {
        $listSections = ProductFolder::createByDefaultConnection()
            ->setExpand('productFolder')
            ->setLimit(100)
            ->getAllEntities();

        $formatListSections = [];
        $normalizedExternalValues = [];
        foreach ($listSections as $arSectionMS) {
            $formatListSections[$arSectionMS['externalCode']] = [
                "id" => $arSectionMS['externalCode'],
                "text" => $arSectionMS['name'],
                "path" => $arSectionMS['pathName'],
                "productFolder" => !empty($arSectionMS['productFolder']) ? [
                    "text" => $arSectionMS['productFolder']['name'],
                    "id" => $arSectionMS['productFolder']['externalCode']
                ] : []
            ];

            if (!empty($arSectionMS['pathName'])) {
                $checkedPathName = $arSectionMS['pathName'] . "/" . $arSectionMS['name'];
            } else {
                $checkedPathName = $arSectionMS['name'];
            }

            if (!empty($listSectionsFromSettings) &&
                in_array($checkedPathName, $listSectionsFromSettings)
            ) {
                $normalizedExternalValues[] = $arSectionMS['externalCode'];
            }
        }

        $arTreeSection = [];

        $mutableFormatListSections = $formatListSections;

        Helper::constructFlatSectionsToTree($mutableFormatListSections, $arTreeSection);

        return [
            "listTreeMSSections" => $arTreeSection,
            "listFlatMSSections" => $formatListSections,
            "normalizedExternalValues" => $normalizedExternalValues
        ];
    }

    public function getListEnumToSyncActiveSettings(): array
    {
        $listBooleanAttributes = Product::createByDefaultConnection()
            ->getFormatAttributesByType(["boolean"]);


        $returnListEnum = [
            [
                "code" => "notset",
                "value" => Loc::getMessage('DONT_CHANGE_ACTIVE')
            ],
            [
                "code" => "archived",
                "value" => Loc::getMessage('BY_ARCHIVED')
            ],
            [
                "code" => "byquant",
                "value" => Loc::getMessage('BY_QUANTITY')
            ],

        ];

        if (!empty($listBooleanAttributes)) {
            foreach ($listBooleanAttributes as $attr) {
                $returnListEnum[] = [
                    "value" => Loc::getMessage("PREFIX_NAME_ENUM") . Helper::checkAndCorrectEncoding($attr['name']),
                    "code" => $attr['id']
                ];
            }
        } else {
            $returnListEnum[] = [
                "value" => Loc::getMessage('BOOLEAN_PROPS_NOT_FOUND'),
                "code" => 'notsetdubl'
            ];
        }

        return $returnListEnum;
    }

    public function getFormatProductsAttributes(): array
    {
        $listUserAttributes = Product::createByDefaultConnection()
            ->getAttributes()
            ->getResponseField("rows");
        $arFormatAttributes = [];
        if (!empty($listUserAttributes)) {
            $listEnabledTypes = ['file', 'customentity', 'string', 'text', 'boolean', 'long', 'double'];
            foreach ($listUserAttributes as $msAttribute) {
                if (in_array($msAttribute['type'], $listEnabledTypes)) {
                    switch ($msAttribute['type']) {
                        case "string":
                            $type = Loc::getMessage("PROP_TYPE_S");
                            break;
                        case "customentity":
                            $type = Loc::getMessage("PROP_TYPE_L");
                            break;
                        case "file":
                            $type = Loc::getMessage("PROP_TYPE_F");
                            break;
                        case "text":
                            $type = Loc::getMessage("PROP_TYPE_T");
                            break;
                        case "boolean":
                            $type = Loc::getMessage("PROP_TYPE_B");
                            break;
                        case "long":
                            $type = Loc::getMessage("PROP_TYPE_C");
                            break;
                        case "double":
                            $type = Loc::getMessage("PROP_TYPE_D");
                            break;
                        default:
                            $type = "";
                    }
                    $arFormatAttributes[] = [
                        "value" => Helper::checkAndCorrectEncoding($msAttribute['name']) . $type,
                        "code" => $msAttribute["id"]
                    ];
                }
            }
        }

        $arFormatAttributes[] = [
            "value" => Loc::getMessage("PROP_CODE"),
            "code" => "code",
        ];

        $arFormatAttributes[] = [
            "value" => Loc::getMessage("PROP_VOLUME"),
            "code" => "volume",
        ];

        $arFormatAttributes[] = [
            "value" => Loc::getMessage("PROP_WEIGHT"),
            "code" => "weight",
        ];

        $arFormatAttributes[] = [
            "value" => Loc::getMessage("PROP_ARTICLE"),
            "code" => "article",
        ];

        $arFormatAttributes[] = [
            "value" => Loc::getMessage("PROP_COUNTRY"),
            "code" => "country",
        ];

        return $arFormatAttributes;
    }

    public function getFormatVariantAttributes(): array
    {
        $arFormatAttributes = [];
        $arVariantsCharacteristics = Variant::createByDefaultConnection()
            ->getAllMetadata()
            ->getResponseField("characteristics");

        if (!empty($arVariantsCharacteristics)) {
            $listEnabledTypes = ["string", "customentity"];

            foreach ($arVariantsCharacteristics as $arCharacteristic) {
                if (in_array($arCharacteristic["type"], $listEnabledTypes)) {
                    switch ($arCharacteristic["type"]) {
                        case "string":
                            $type = Loc::getMessage("PROP_TYPE_S");
                            break;
                        case "customentity":
                            $type = Loc::getMessage("PROP_TYPE_L");
                            break;
                    }
                    $arFormatAttributes[] = [
                        "code" => $arCharacteristic["id"],
                        "value" => Helper::checkAndCorrectEncoding($arCharacteristic["name"]) . $type
                    ];
                }
            }
        }

        return $arFormatAttributes;
    }

    public function getListEnumPictures(int $iblockID): array
    {
        $arReturn = [
            [
                "code" => 0,
                "value" => Loc::getMessage('SYNC_ORDER_NOT_SELECTED')
            ]
        ];

        $listFileProps = (new IBlock($iblockID))
            ->getListProps(
                ["F"],
                ["MULTIPLE" => "Y"]
            );

        if (!empty($listFileProps)) {
            foreach ($listFileProps as $arSiteProp) {
                $arReturn[] = [
                    "value" => $arSiteProp["NAME"] . Loc::getMessage('WITH_FIRST_PICTURE'),
                    "code" => '11111' . $arSiteProp["ID"]
                ];

                $arReturn[] = [
                    "value" => $arSiteProp["NAME"] . Loc::getMessage('WITHOUT_FIRST_PICTURE'),
                    "code" => $arSiteProp["ID"]
                ];
            }
        }

        return $arReturn;
    }

    public function getAllDBFieldsAndLists(): array
    {
        /*if (!Loader::includeModule("catalog")) {
            throw new \Exception("Module catalog not found");
        }*/
        $idCatalogIBlock = (new MainConfiguration())->getCatalogID();
        $arIBlocks = (new Catalog())->getRelationSKUIBlockIDByIDCatalog($idCatalogIBlock);
        $skuIBlockID = !empty($arIBlocks["IBLOCK_ID"]) ? (int)$arIBlocks["IBLOCK_ID"] : 0;

        /*$skuIBlock = \CCatalog::GetByID($idCatalogIBlock);
        $skuIBlockID = $skuIBlock['OFFERS_IBLOCK_ID'];*/

        $productSettings = new ProductSettings();

        $rawListSections = Option::get(Helper::MODULE_ID, 'aprixit_sync_prod_folders_ms');

        $listFoldersToUpload = [];
        if (Helper::isJsonValid($rawListSections)) {
            $listFoldersToUpload = Json::decode($rawListSections);
            $listFoldersToUpload = Helper::getClearListSectionsByListSectionsPathName($listFoldersToUpload);
        } elseif (!empty($rawListSections)) {
            $listFoldersToUpload = [$rawListSections];
        }

        // Новый формат для разделов
//        $formatSectionsMS = $this->getFullTreeSections($listFoldersToUpload);

        return [
            'isEnabledGeneralSynchronization' => $productSettings->getIsSyncGeneralCatalog(),
            'sync_type_start' => [
                'list' => Helper::arraySimplifyForSelect([
                    "REFERENCE" => [
                        Loc::getMessage("SYNC_TYPE_START_CRON"),
                        Loc::getMessage("SYNC_TYPE_START_AGENT")
                    ],
                    "REFERENCE_ID" => ["1", "0"]
                ]),
                'value' => Option::get(Helper::MODULE_ID, "aprixit_sync_type_start")
            ],
            'sync_prod_regim_temp' => [
                'list' => Helper::arraySimplifyForSelect([
                    "REFERENCE" => [
                        Loc::getMessage("SYNC_PROD_REGIM_TEMP_ONE"),
                        Loc::getMessage("SYNC_PROD_REGIM_TEMP_TSIKL")
                    ],
                    "REFERENCE_ID" => ["0", "1"]
                ]),
                'value' => Option::get(Helper::MODULE_ID, "aprixit_sync_prod_regim_temp")
            ],
            'sync_prod_format' => [
                'list' => Helper::arraySimplifyForSelect([
                    "REFERENCE" => [
                        Loc::getMessage("SYNC_PROD_FORMAT_V4"),
                        Loc::getMessage("SYNC_PROD_FORMAT_V1"),
                        Loc::getMessage("SYNC_PROD_FORMAT_V2"),
                        Loc::getMessage("SYNC_PROD_FORMAT_V3")
                    ],
                    "REFERENCE_ID" => ["00", "11", "10", "01"]
                ]),
                'value' => \AprixitSyncProps::GetProdFormat()
            ],
            'sync_quant_format' => [
                'list' => Helper::arraySimplifyForSelect([
                    "REFERENCE" => [
                        Loc::getMessage("SYNC_QUANT_FORMAT_V4"),
                        Loc::getMessage("SYNC_QUANT_FORMAT_V1"),
                        Loc::getMessage("SYNC_QUANT_FORMAT_V2"),
                        Loc::getMessage("SYNC_QUANT_FORMAT_V3")
                    ],
                    "REFERENCE_ID" => ["00", "11", "10", "01"]
                ]),
                'value' => \AprixitSyncProps::GetQuantFormat()
            ],
            'sync_name_active_prop' => [
                'list' => $this->getListEnumToSyncActiveSettings(),
                'value' => Option::get(Helper::MODULE_ID, 'aprixit_sync_name_active_prop')
            ],
            'sync_prod_description' => [
                'list' => Helper::arraySimplifyForSelect([
                    "REFERENCE" => [
                        Loc::getMessage("SYNC_PROD_DESCRIPTION_1"),
                        Loc::getMessage("SYNC_PROD_DESCRIPTION_2"),
                        Loc::getMessage("SYNC_PROD_DESCRIPTION_3")
                    ],
                    "REFERENCE_ID" => [1, 2, 3]
                ]),
                'value' => Option::get(Helper::MODULE_ID, 'aprixit_sync_prod_description')
            ],
//            'formatSectionsTree' => $formatSectionsMS['listTreeMSSections'],
//            'formatSectionsFlat' => $formatSectionsMS['listFlatMSSections'],
//            'listSelectedSections' => $formatSectionsMS['normalizedExternalValues'],
            'sync_prod_folders_ms' => [
                'list' => Helper::arraySimplifyForSelect(ProductFolders::getListSectionsForSettings()),
                'value' => $listFoldersToUpload
            ],
            'sync_prod_save_razd' => [
                'list' => Helper::arraySimplifyForSelect(\AprixitSyncProps::GetRazd()),
                'value' => Option::get(Helper::MODULE_ID, 'aprixit_sync_prod_save_razd')
            ],
            "isDontClearMultiSections" => !!Option::get(Helper::MODULE_ID, "isDontClearMultiSections"),
            "isAsyncUploadStocks" => !!Option::get(Helper::MODULE_ID, "isAsyncUploadStocks"),
            "isDropPreviousSectionBind" => !!Option::get(Helper::MODULE_ID, "isDropPreviousSectionBind"),
            "isChangeSectionActive" => !!Option::get(Helper::MODULE_ID, "isChangeSectionActive"),
            "sync_prod_regim" => Option::get(Helper::MODULE_ID, "aprixit_sync_prod_regim"),
            'sync_prod_deactivate_folders' => [
                'list' => Helper::arraySimplifyForSelect([
                    "REFERENCE" => [
                        Loc::getMessage("SYNC_PROD_DEACTIVATE_FOLDERS_0"),
                        Loc::getMessage("SYNC_PROD_DEACTIVATE_FOLDERS_1")
                    ],
                    "REFERENCE_ID" => [0, 1]
                ]),
                'value' => Option::get(Helper::MODULE_ID, 'aprixit_sync_prod_deactivate_folders')
            ],
            "modeProcessingSections" => [
                "list" => [
                    [
                        "code" => "allSelected",
                        "value" => Loc::getMessage("SECTIONS_ALL_SELECTED_UPLOAD")
                    ],
                    [
                        "code" => "onlyNested",
                        "value" => Loc::getMessage("SECTIONS_ONLY_NESTED_UPLOAD")
                    ]
                ],
                "value" => Option::get(Helper::MODULE_ID, "modeProcessingSections", "onlyNested")
            ],
            'sync_prod_prop_pict' => [
//                'list' => Helper::arraySimplifyForSelect(\AprixitSyncProps::GetPictProp()),
                'list' => $this->getListEnumPictures($idCatalogIBlock),
                'value' => Option::get(Helper::MODULE_ID, 'aprixit_sync_prod_prop_pict')
            ],
            'sync_offer_prop_pict' => [
//                'list' => Helper::arraySimplifyForSelect(\AprixitSyncProps::GetOfferPictProp()),
                'list' => $this->getListEnumPictures($skuIBlockID),
                'value' => Option::get(Helper::MODULE_ID, 'aprixit_sync_offer_prop_pict')
            ],
            'sync_prod_sklad_kol' => [
                'list' => $this->getFormatMSStores(),
                'value' => \CAprixitPropsDB::GetSkladsMSSelected()
            ],
            'isDisabledUpdatePriceInExtMode' => $productSettings->isDisabledUpdatePriceInExtMode(),
            'prices' => [
                'siteList' => $this->getFormatSitePrices(),
                'msList' => $this->getFormatMSPrices(),
                'value' => \CAprixitPropsDB::GetPrices()
            ],
            'productProps' => [
                'siteList' => Helper::arraySimplifyForSelect(\AprixitSyncProps::GetProdProps()),
                'msList' => $this->getFormatProductsAttributes(),
                'value' => \CAprixitPropsDB::GetProdProps()
            ],
            'skuProps' => [
                'siteList' => Helper::arraySimplifyForSelect(\AprixitSyncProps::GetOfferProps()),
                'msList' => $this->getFormatVariantAttributes(),
                'value' => \CAprixitPropsDB::GetOfferProps()
            ],
            'measures' => $this->getMeasuresSettings(),
            'sync_set_name' => !!Option::get(Helper::MODULE_ID, 'aprixit_sync_set_name'),
            'sync_dubl_ves_gab' => !!Option::get(Helper::MODULE_ID, 'aprixit_sync_dubl_ves_gab'),
            'sync_dubl_prod_props' => !!Option::get(Helper::MODULE_ID, 'aprixit_sync_dubl_prod_props'),
            'sync_del_offers' => !!Option::get(Helper::MODULE_ID, 'aprixit_sync_del_offers'),
            'sync_prod_nds' => !!Option::get(Helper::MODULE_ID, 'aprixit_sync_prod_nds'),
            'sync_include_nds' => !!Option::get(Helper::MODULE_ID, 'aprixit_sync_include_nds'),
            'sync_barcodes' => !!Option::get(Helper::MODULE_ID, 'aprixit_sync_barcodes'),
            'sync_prod_props_set_empty' => !!Option::get(Helper::MODULE_ID, 'aprixit_sync_prod_props_set_empty'),
            'sync_prod_upl_pic_anons' => !!Option::get(Helper::MODULE_ID, 'aprixit_sync_prod_upl_pic_anons'),
            'sync_prod_upl_pic_det' => !!Option::get(Helper::MODULE_ID, 'aprixit_sync_prod_upl_pic_det'),
            'sync_folder_steps' => Option::get(Helper::MODULE_ID, 'aprixit_sync_folder_steps', "0"),
            'sync_product_steps' => Option::get(Helper::MODULE_ID, 'aprixit_sync_product_steps', "0"),
            'sync_bundle_steps' => Option::get(Helper::MODULE_ID, 'aprixit_sync_bundle_steps', "0"),
            'sync_variant_steps' => Option::get(Helper::MODULE_ID, 'aprixit_sync_variant_steps', "0"),
            'sync_quantity_steps' => Option::get(Helper::MODULE_ID, 'aprixit_sync_quantity_steps', "0"),
            'sync_images_steps' => Option::get(Helper::MODULE_ID, 'aprixit_sync_images_steps', "0"),
            'barcodes' => [
                'products' => [
                    'list' => Configuration::getJson('bindsBarcodes'),
                    "type" => Configuration::get('typeBindsBarcodes') ? Configuration::get('typeBindsBarcodes') : 'type'
                ],
                'sku' => [
                    'list' => Configuration::getJson('bindsSKUBarcodes'),
                    "type" => Configuration::get('typeBindsSKUBarcodes') ? Configuration::get('typeBindsSKUBarcodes') : 'type'
                ]
            ],
            'listProductPropsByCodes' => array_map(function ($item) {
                return [
                    "code" => $item['CODE'],
                    "value" => $item['NAME']
                ];
            }, (new IBlock())->getListProps()),
            'listSKUPropsByCodes' => array_map(function ($item) {
                return [
                    "code" => $item['CODE'],
                    "value" => $item['NAME']
                ];
            }, (new IBlock($skuIBlockID))->getListProps())
        ];
    }

    public function getSettingsProductsAction(): ?array
    {
        try {
            return $this->getAllDBFieldsAndLists();
        } catch (\Throwable $exception) {
            throw  new Exception($exception->getTraceAsString());
        }
    }

    public function getMeasuresSettings(): array
    {
        $arResult = [];
        $dbMeasures = MeasureTable::getList();
        $arResult['siteList'] = [];
        while ($rm = $dbMeasures->fetch()) {
            $measureValue = $rm['MEASURE_TITLE'] ?? \CCatalogMeasureClassifier::getMeasureInfoByCode($rm['CODE'])['MEASURE_TITLE'];
            $arResult['siteList'][] = [
                'code' => $rm['ID'],
                'value' => $measureValue
            ];
        }

        $arMSMeasures = Uom::createByDefaultConnection()
            ->jsonGet()
            ->getResponseField('rows');

        $arResult['msList'] = array_map(function ($msUOM) {
            return [
                'code' => $msUOM['id'],
                'value' => $msUOM['name']
            ];
        }, $arMSMeasures);

        $dbMeasures = Configuration::getJson('bindsMeasures');

        foreach ($dbMeasures as $couple) {
            $arResult['value'][$couple['idSite']] = $couple['idMS'];
        }

        return $arResult;
    }

    public function saveProductsSettingsAction(array $params): array
    {
        $productSettings = new ProductSettings();
        $productSettings->switchSyncGeneralCatalog((bool)($params['isEnabledGeneralSynchronization'] == 1 ? 1 : 0));

        // Способ запуска пошаговой синхронизации
        Option::set(Helper::MODULE_ID, "aprixit_sync_type_start", isset($params['syncTypeStart']) ? $params['syncTypeStart'] : "0");

        //Режим обновления товаров
        Option::set(Helper::MODULE_ID, "aprixit_sync_prod_regim_temp", isset($params['syncProdRegimTemp']) ? $params['syncProdRegimTemp'] : "0");
        if (isset($params['syncProdRegimTemp']) && ($params['syncProdRegimTemp'] == 1)) {
            Option::set(Helper::MODULE_ID, "aprixit_sync_start_prod", intval($params['syncProdRegim']));
        }
        // Формат работы с товарами
        Option::set(Helper::MODULE_ID, "aprixit_sync_webhooks_prod", intval(substr($params['syncProdFormat'], 0, 1)));
        Option::set(Helper::MODULE_ID, "aprixit_sync_update_prod_flag", intval(substr($params['syncProdFormat'], 1, 1)));

        // Формат работы с остатками
        Option::set(Helper::MODULE_ID, "aprixit_sync_prod_quant_sync", intval(substr($params['syncQuantFormat'], 0, 1)));
        Option::set(Helper::MODULE_ID, "aprixit_sync_prod_sklad", intval(substr($params['syncQuantFormat'], 1, 1)));

        //Признак активности товарав на сайте
        Option::set(Helper::MODULE_ID, "aprixit_sync_name_active_prop", $params['syncNameActiveProp']);

        //Синхронизировать описание товаров
        Option::set(Helper::MODULE_ID, "aprixit_sync_prod_description", intval($params['syncProdDescription']));

        // Передавать название товара
        Option::set(Helper::MODULE_ID, "aprixit_sync_set_name", ($params['syncSetName'] == 1 ? 1 : 0));

        // Дублировать вес и габариты
        Option::set(Helper::MODULE_ID, "aprixit_sync_dubl_ves_gab", ($params['syncDublVesGab'] == 1 ? 1 : 0));

        // Добвлять характеристики ТП в название ТП
        Option::set(Helper::MODULE_ID, "aprixit_sync_dubl_prod_props", ($params['syncDublProdProps'] == 1 ? 1 : 0));

        // Удалять ТП на сайте, если таковых нет в МС
        Option::set(Helper::MODULE_ID, "aprixit_sync_del_offers", ($params['syncDelOffers'] == 1 ? 1 : 0));

        //Синхронизировать НДС
        Option::set(Helper::MODULE_ID, "aprixit_sync_prod_nds", ($params['syncProdNds'] == 1 ? 1 : 0));

        //Проставлять товарам галочку "НДС включен в цену"
        Option::set(Helper::MODULE_ID, "aprixit_sync_include_nds", ($params['syncIncludeNds'] == 1 ? 1 : 0));

        //Синхронизировать штрихкоды
        Option::set(Helper::MODULE_ID, "aprixit_sync_barcodes", ($params['syncBarcodes'] == 1 ? 1 : 0));

        //Затирание свойства и цены из МС на сайте пустыми значениями
        Option::set(Helper::MODULE_ID, "aprixit_sync_prod_props_set_empty", ($params['syncProdPropsSetEmpty'] == 1 ? 1 : 0));

        //Загружать картинку в превью
        Option::set(Helper::MODULE_ID, "aprixit_sync_prod_upl_pic_anons", ($params['syncProdUplPicAnons'] == 1 ? 1 : 0));

        //Загружать картинку в детальное описание
        Option::set(Helper::MODULE_ID, "aprixit_sync_prod_upl_pic_det", ($params['syncProdUplPicDet'] == 1 ? 1 : 0));

        // Свойство с картинками товара
        if (Option::get(Helper::MODULE_ID, 'aprixit_sync_prod_upl_pic_det') || Option::get('design2u.syncms', 'aprixit_sync_prod_upl_pic_anons')) {
            Option::set(Helper::MODULE_ID, 'aprixit_sync_prod_prop_pict', intval($params['syncProdPropPict']));
        } else {
            Option::set(Helper::MODULE_ID, 'aprixit_sync_prod_prop_pict', 0);
        }

        // Свойство с картинками торг.пред
        if (Option::get(Helper::MODULE_ID, 'aprixit_sync_prod_upl_pic_det') ||
            Option::get(Helper::MODULE_ID, 'aprixit_sync_prod_upl_pic_anons')
        ) {
            Option::set(Helper::MODULE_ID, 'aprixit_sync_offer_prop_pict', intval($params['syncOfferPropPict']));
        } else {
            Option::set(Helper::MODULE_ID, 'aprixit_sync_offer_prop_pict', 0);
        }

        //С какого склада передавать остаток в поле "Доступное количество"
        /*if(!empty($params['syncProdSkladKol'])){
            \CAprixitPropsDB::SetSkladsMSSelected($params['syncProdSkladKol']);
        }else{
            \CAprixitPropsDB::ClearSkladsMSSelected();
        }*/

        // Поля товаров
        if (Option::get(Helper::MODULE_ID, "aprixit_auth") == 1 && !empty($params['productProps'])) {
            \CAprixitPropsDB::SetProdProps(Helper::formatRelatedValuesForDB($params['productProps']));
        } else {
            \CAprixitPropsDB::ClearProdProps();
        }


        // Привязки цен
        if (Option::get(Helper::MODULE_ID, "aprixit_auth") == 1 && !empty($params['prices'])) {
            \CAprixitPropsDB::SetPrices(Helper::formatRelatedValuesForDB($params['prices']));
        } else {
            \CAprixitPropsDB::ClearPrices();
        }

        $productSettings->setIsDisabledUpdatePriceInExtMode(!!$params["isDisabledUpdatePriceInExtMode"]);

        // Привязки SKU
        if (Option::get(Helper::MODULE_ID, "aprixit_auth") == 1 && Option::get(Helper::MODULE_ID, "aprixit_sync_id_iblock_prod") != 0 && !empty($params['offerProps'])) {
            \CAprixitPropsDB::SetOfferProps(Helper::formatRelatedValuesForDB($params['offerProps']));
        } else {
            \CAprixitPropsDB::ClearOfferProps();
        }

        // Сохраняем единицы измерения
        if (!empty($params['measures'])) {
            $arSaveResult = array_map(function ($couple) {
                return [
                    'idSite' => $couple['leftValue'],
                    'idMS' => $couple['rightValue']
                ];
            }, $params['measures']);

            Configuration::setJson('bindsMeasures', $arSaveResult);
        } else {
            Configuration::delete('bindsMeasures');
        }

        // Штрихкоды товаров
        if (!empty($params['barcodesProducts']) && !empty($params['typeBindsBarcodesProducts'])) {
            $arSaveResult = array_map(function ($bindList) {
                return [
                    'codeProperty' => $bindList['leftValue'],
                    'codeBC' => $bindList['rightValue']
                ];
            }, $params['barcodesProducts']);

            $arSaveResult = array_filter($arSaveResult, function ($arBind) {
                return $arBind['codeProperty'] && $arBind['codeBC'];
            });

            Configuration::setJson('bindsBarcodes', $arSaveResult);
            Configuration::set('typeBindsBarcodes', $params['typeBindsBarcodesProducts']);
        } else {
            Configuration::delete('bindsBarcodes');
            Configuration::delete('typeBindsBarcodes');
        }

        // Щтрихкоды для SKU и модификаций
        if (!empty($params['barcodesSKU']) && !empty($params['typeBindsBarcodesSKU'])) {
            $arSaveResult = array_map(function ($bindList) {
                return [
                    'codeProperty' => $bindList['leftValue'],
                    'codeBC' => $bindList['rightValue']
                ];
            }, $params['barcodesSKU']);

            $arSaveResult = array_filter($arSaveResult, function ($arBind) {
                return $arBind['codeProperty'] && $arBind['codeBC'];
            });

            Configuration::setJson('bindsSKUBarcodes', $arSaveResult);
            Configuration::set('typeBindsSKUBarcodes', $params['typeBindsBarcodesSKU']);
        } else {
            Configuration::delete('bindsSKUBarcodes');
            Configuration::delete('typeBindsSKUBarcodes');
        }

        // Шаги
        Option::set(Helper::MODULE_ID, "aprixit_sync_folder_steps", !empty($params['syncFolderSteps']) ? abs(intval($params['syncFolderSteps'])) : 1000);
        Option::set(Helper::MODULE_ID, "aprixit_sync_product_steps", !empty($params['syncProductSteps']) ? abs(intval($params['syncProductSteps'])) : 1000);
        Option::set(Helper::MODULE_ID, "aprixit_sync_bundle_steps", !empty($params['syncBundleSteps']) ? abs(intval($params['syncBundleSteps'])) : 1000);
        Option::set(Helper::MODULE_ID, "aprixit_sync_variant_steps", !empty($params['syncVariantSteps']) ? abs(intval($params['syncVariantSteps'])) : 1000);
        Option::set(Helper::MODULE_ID, "aprixit_sync_quantity_steps", !empty($params['syncQuantitySteps']) ? abs(intval($params['syncQuantitySteps'])) : 1000);
        Option::set(Helper::MODULE_ID, "aprixit_sync_images_steps", !empty($params['syncImagesSteps']) ? abs(intval($params['syncImagesSteps'])) : 1000);

        $this->infoSettingsLogWithUser("SAVE_PRODUCTS_MAIN_SETTINGS");

        return array_merge(
            ['syncIndicator' => \AprixitSyncProps::CheckStartWebhookProducts() ? ["code" => 'enabledProductSync', 'color' => 'green'] : ["code" => 'disabledProductSync', 'color' => 'red']],
            $this->getAllDBFieldsAndLists()
        );
    }

    public function saveProductFolderSettingsAction(array $params): array
    {
        // Символьные коды разделов МС из которого загружаются товары
        /*if (isset($params['listSelectedSections'])) {
            $jsonLine = is_array($params['listSelectedSections']) ? Json::encode($params['listSelectedSections']) : Json::encode([$params['listSelectedSections']]);
            Option::set(Helper::MODULE_ID, "aprixit_sync_prod_folders_ms", $jsonLine);
        } else {
            Option::set(Helper::MODULE_ID, "aprixit_sync_prod_folders_ms", Json::encode([]));
        }*/

        // Раздел МС из которого загружаются товары
        if (isset($params['syncProdFoldersMs'])) {
            if (is_array($params['syncProdFoldersMs'])) {
                $cleanListFolders = Helper::getClearListSectionsByListSectionsPathName($params['syncProdFoldersMs']);
                $jsonLine = Json::encode($cleanListFolders);
            } else {
                $jsonLine = Json::encode([$params['syncProdFoldersMs']]);
            }
            Option::set(Helper::MODULE_ID, "aprixit_sync_prod_folders_ms", $jsonLine);
        } else {
            Option::set(Helper::MODULE_ID, "aprixit_sync_prod_folders_ms", Json::encode([]));
        }

        //Разделы на сайте, которых нет в МС
        Option::set(Helper::MODULE_ID, "aprixit_sync_prod_deactivate_folders", intval($params['syncProdDeactivateFolders']));
        Option::set(Helper::MODULE_ID, "modeProcessingSections", (string)$params['modeProcessingSections']);

        Option::set(Helper::MODULE_ID, "isDontClearMultiSections", ($params['isDontClearMultiSections'] == 1 ? 1 : 0));
        Option::set(Helper::MODULE_ID, "isDropPreviousSectionBind", ($params['isDropPreviousSectionBind'] == 1 ? 1 : 0));
        Option::set(Helper::MODULE_ID, "isChangeSectionActive", ($params['isChangeSectionActive'] == 1 ? 1 : 0));

        // Режим синхронизации и запись
        if (ctype_digit($params['syncProdRegim'])) {
            Option::set(Helper::MODULE_ID, "aprixit_sync_prod_regim", intval($params['syncProdRegim']));
            if (ctype_digit($params['syncProdSaveRazd']) && Option::get(Helper::MODULE_ID, "aprixit_sync_prod_regim") == 2) {
                Option::set(Helper::MODULE_ID, "aprixit_sync_prod_save_razd", intval($params['syncProdSaveRazd']));
            } else if (Option::get(Helper::MODULE_ID, "aprixit_sync_prod_regim") == 1) {
                Option::set(Helper::MODULE_ID, "aprixit_sync_prod_save_razd", false);
            }
        }

        $this->infoSettingsLogWithUser("SAVE_PRODUCTS_SECTION_SETTINGS");

        return $this->getAllDBFieldsAndLists();
    }

    public function saveStocksSettingsAction(array $params): array
    {
        //С какого склада передавать остаток в поле "Доступное количество"
        if (!empty($params['syncProdSkladKol'])) {
            \CAprixitPropsDB::SetSkladsMSSelected($params['syncProdSkladKol']);
        } else {
            \CAprixitPropsDB::ClearSkladsMSSelected();
        }

        Option::set(Helper::MODULE_ID, "isAsyncUploadStocks", ($params['isAsyncUploadStocks'] == 1 ? 1 : 0));

        $this->infoSettingsLogWithUser("SAVE_PRODUCTS_STOCKS_SETTINGS");

        return $this->getAllDBFieldsAndLists();
    }

    public function configureActions()
    {
        return [
            'saveProductsSettings' => [],
            'getSettingsProducts' => [],
            'saveProductFolderSettings' => [],
            'saveStocksSettings' => []
        ];
    }
}