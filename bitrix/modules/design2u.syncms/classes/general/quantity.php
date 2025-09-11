<?

use Bitrix\Main\Config\Option;
use Design2u\Syncms\Helper;
use Design2u\Syncms\Logger\QuantityLogger;
use Bitrix\Main\Localization\Loc;
use Design2u\Syncms\MS\Endpoints\ProductFolder;
use Design2u\Syncms\MS\Endpoints\Stock;
use Design2u\Syncms\MS\Endpoints\Store;
use Design2u\Syncms\Services\Collection;
use Design2u\Syncms\Site\Catalog as CatalogHelper;
use Design2u\Syncms\Site\Options;
use Bitrix\Catalog\Model\Product;

Bitrix\Main\Loader::includeModule("catalog");
Bitrix\Main\Loader::includeModule("iblock");

class CSyncQuantity
{
    private $quantityMS;
    private $stores;
    private $sync_store;
    private $sync_quant;
    private $lines_by_stores_site;
    private $id_active_prop;
    private $iblock_id;
    private $offers_iblock_id;
    private $quantityLogger;
    private array $listFoldersForUpload;
    private array $formatListProductFoldersMS = [];

    function __construct()
    {
        $this->listFoldersForUpload = Options::getListSettingsByOptionName('aprixit_sync_prod_folders_ms');
        if (!empty($this->listFoldersForUpload)) {
            $this->listFoldersForUpload = Helper::getClearListSectionsByListSectionsPathName($this->listFoldersForUpload);
        }

        if (!empty($this->listFoldersForUpload)) {
            $this->formatListProductFoldersMS = $this->getFormatProductFoldersMS();
        }
        $this->iblock_id = COption::GetOptionInt('design2u.syncms', 'aprixit_sync_id_iblock_prod');
        $this->limit = COUNT_STEP_QUANTITY;
        $this->prod_sklads_ms = CAprixitPropsDB::GetSkladsMSSelected();
        $this->sync_store = COption::GetOptionInt("design2u.syncms", "aprixit_sync_prod_sklad");
        $this->sync_quant = COption::GetOptionInt("design2u.syncms", "aprixit_sync_prod_quant_sync");

        $arCatalog = CCatalogSku::GetInfoByIBlock($this->iblock_id);
        $this->offers_iblock_id = $arCatalog['IBLOCK_ID'];

        $name_act_prop = COption::GetOptionString("design2u.syncms", "aprixit_sync_name_active_prop");
        if ($name_act_prop == 'notsetdubl') {
            $name_act_prop = 'notset';
        }
        $this->id_active_prop = $name_act_prop;

        $isCollectDetailLogs = Option::get(Helper::MODULE_ID, 'isCollectDetailLogs', 0);
        $this->quantityLogger = new QuantityLogger($_SERVER['DOCUMENT_ROOT'], !!$isCollectDetailLogs);

        if ($this->sync_store) {
            $this->SyncStores();
        }

        $this->lines_by_stores_site = [];
        $this->quantityMS = [];
    }

    public function getFormatProductFoldersMS(): array
    {
        if (empty($this->listFoldersForUpload)) {
            return [];
        }

        $listFoldersMS = ProductFolder::createByDefaultConnection()
            ->setFilter([
                "name" => Collection::collect($this->listFoldersForUpload)->map(function ($pathName) {
                    if (str_contains($pathName, "/")) {
                        $arPathName = explode("/", $pathName);
                        return $arPathName[count($arPathName) - 1];
                    }

                    return $pathName;
                })->toArray()
            ])->jsonGet()
            ->getResponseField('rows');

        $formatMSFolders = Collection::collect($listFoldersMS)->map(function ($arMSFolder) {
            return [
                "href" => $arMSFolder["meta"]["href"],
                "name" => $arMSFolder["name"],
                "pathName" => $arMSFolder["pathName"] ?? ""
            ];
        })->toArray();

        $arResult = [];
        foreach ($this->listFoldersForUpload as $pathNameSettingsSection) {
            $arPathName = explode("/", $pathNameSettingsSection);
            $nameProductFolder = $arPathName[count($arPathName) - 1];

            if (count($arPathName) > 1) {
                $arResult[] = Collection::collect($formatMSFolders)->filter(function ($msFolder) use ($nameProductFolder, $arPathName) {
                    array_pop($arPathName);
                    return ($msFolder["name"] == $nameProductFolder) && ($msFolder["pathName"] == implode("/", $arPathName));
                })->first();
            } else {
                $arResult[] = Collection::collect($formatMSFolders)->filter(function ($msFolder) use ($nameProductFolder, $arPathName) {
                    array_pop($arPathName);
                    return $msFolder["name"] == $nameProductFolder;
                })->first();
            }
        }

        return $arResult;
    }

    private function GetLinesStoresSite($ids)
    {
        if (!empty($ids)) {
            $rsStore = CCatalogStoreProduct::GetList(['SORT' => 'ID'], ['PRODUCT_ID' => $ids], false, false, ['*']);
            while ($arStore = $rsStore->Fetch()) {
                $this->lines_by_stores_site[$arStore['PRODUCT_ID']][$arStore['STORE_ID']] = $arStore['ID'];
            }
        }
    }

    private function SyncStores()
    {
        global $APPLICATION;
        $this->stores = [];
        $msStores = Store::createByDefaultConnection()
            ->jsonGet()
            ->getResponseField('rows');
        
        $formatMsStores = [];
        foreach ($msStores as $msStore) {
            $this->stores[$msStore['id']]['XML_ID'] = $msStore['externalCode'];
            $formatMsStores[$msStore['externalCode']] = [
                'TITLE' => Helper::checkAndCorrectEncoding($msStore['name']),
                'XML_ID' => $msStore['externalCode'],
                'ADDRESS' => Helper::checkAndCorrectEncoding($msStore['address'])
            ];
        }

        if (!empty($formatMsStores)) {
            $siteStores = CCatalogStore::GetList(
                [],
                [
                    'XML_ID' => array_keys($formatMsStores)
                ],
                false,
                false,
                []
            );
            $hashTableSiteStores = [];
            while ($siteStore = $siteStores->Fetch()) {
                $hashTableSiteStores[$siteStore['XML_ID']] = $siteStore['ID'];
            }

            foreach ($formatMsStores as $extCodeMS => $arFieldsMS) {
                if (isset($hashTableSiteStores[$extCodeMS])) {
                    foreach ($this->stores as &$arIds) {
                        if ($arIds['XML_ID'] == $extCodeMS) {
                            $arIds['ID'] = $hashTableSiteStores[$extCodeMS];
                        }
                    }

                    if (CCatalogStore::Update($hashTableSiteStores[$extCodeMS], $arFieldsMS) == false) {
                        $this->quantityLogger->info(Loc::getMessage('LOG_ERROR_SKLAD_UPDATE') . $APPLICATION->LAST_ERROR . ' ID - ' . $hashTableSiteStores[$extCodeMS]);
                    }
                } else {
                    if ($idNewStore = CCatalogStore::Add($arFieldsMS)) {
                        foreach ($this->stores as &$arIds) {
                            if ($arIds['XML_ID'] == $extCodeMS) {
                                $arIds['ID'] = $idNewStore;
                            }
                        }
                    } else {
                        $formatTitleStore = !empty($arFieldsMS['TITLE']) ? ' (' . $arFieldsMS['TITLE'] . ')' : '';
                        $this->quantityLogger->info(Loc::getMessage('LOG_ERROR_SKLAD_ADD') . $APPLICATION->LAST_ERROR . $formatTitleStore);
                    }
                }
            }
        }
    }

    private function CheckActive($prod_with_offers_ids)
    {
        if (!empty($prod_with_offers_ids)) {
            $arSelect = ["ID", "EXTERNAL_ID", "QUANTITY"];
            $res_offers = CCatalogSKU::getOffersList($prod_with_offers_ids, $this->iblock_id, [], $arSelect, []);
            foreach ($res_offers as $id_gen_prod => $mass_offers) {
                $quant = 0;
                foreach ($mass_offers as $if_offer => $offer) {
                    if (!empty($this->quantityMS[$if_offer])) {
                        $quant += $this->quantityMS[$if_offer]['BASE_QUANTITY']['QUANTITY'];
                    } else {
                        $quant += $offer['QUANTITY'];
                    }
                }
                if ($quant > 0) {
                    $this->quantityMS[$id_gen_prod]["FIELDS_SET"]["ACTIVE"] = "Y";
                } else {
                    $this->quantityMS[$id_gen_prod]["FIELDS_SET"]["ACTIVE"] = "N";
                }
            }
        }

        foreach ($this->quantityMS as &$position) {
            if (empty($position["FIELDS_SET"]["ACTIVE"])) {
                if ($position['BASE_QUANTITY']['QUANTITY'] > 0) {
                    $position["FIELDS_SET"]["ACTIVE"] = "Y";
                } else {
                    $position["FIELDS_SET"]["ACTIVE"] = "N";
                }
            } else {
                if (!isset($position['BASE_QUANTITY']['QUANTITY'])) {
                    $position['BASE_QUANTITY']['QUANTITY'] = 0;
                }

                if (!isset($position['BASE_QUANTITY']['QUANTITY_RESERVED'])) {
                    $position['BASE_QUANTITY']['QUANTITY_RESERVED'] = 0;
                }
            }
        }
    }

    private function getRawMSItemsByHrefAndSectionPosition(string $nextHref = '', int $productFolderPosition = 0): array
    {
        $msStocksService = Stock::createByDefaultConnection();

        if (!empty($nextHref)) {
            $msStocksService
                ->setFullPath($nextHref);
        } else {
            $msStocksService
                ->setLimit($this->limit)
                ->setFilter([
                    "stockMode" => "all"
                ]);

            if (!empty($this->listFoldersForUpload) && !empty($this->formatListProductFoldersMS)) {
                $filterHrefByProductFolder = $this->formatListProductFoldersMS[$productFolderPosition]['href'];
                $msStocksService
                    ->setFilter([
                        "productFolder" => $filterHrefByProductFolder
                    ]);
            }
        }

        $quantityResponse = $msStocksService
            ->jsonGet();

        $stockRows = $quantityResponse->getResponseField("rows");
        $stocksMeta = $quantityResponse->getResponseField("meta");

        $nextHref = $stocksMeta['nextHref'] ?? '';
        $nextSectionPosition = $productFolderPosition;
        $syncStatus = "process";

        if (empty($nextHref) && empty($this->formatListProductFoldersMS)) {
            $syncStatus = "end";
        } elseif (empty($nextHref) && (count($this->formatListProductFoldersMS) > ($productFolderPosition + 1))) {
            $nextSectionPosition++;
        } elseif (empty($nextHref) && (count($this->formatListProductFoldersMS) == ($productFolderPosition + 1))) {
            $syncStatus = "end";
        }

        return [
            "nextSectionPosition" => $nextSectionPosition,
            "syncStatus" => $syncStatus,
            "nextHref" => $nextHref,
            "rows" => $stockRows
        ];
    }

    public function collectQuantityMS(string $nextHref = '', int $folderPosition = 0)
    {
        $check_quant = COption::GetOptionInt(Helper::MODULE_ID, "aprixit_sync_prod_quant_sync") || COption::GetOptionInt(Helper::MODULE_ID, "aprixit_sync_prod_sklad");
        if (!$check_quant) {
            return 2;
        }

        $rawStructure = $this->getRawMSItemsByHrefAndSectionPosition($nextHref, $folderPosition);

        $result = [
            "nextSectionPosition" => $rawStructure["nextSectionPosition"],
            "syncStatus" => $rawStructure["syncStatus"],
            "nextHref" => $rawStructure["nextHref"],
        ];

        $msQuantityRows = $rawStructure['rows'];

        $temp_quant = [];
        if (!empty($msQuantityRows)) {
            foreach ($msQuantityRows as $prod) {
                $quantity_bystores = 0;
                $reserve_bystores = 0;
                $in_transit = 0;
                foreach ($prod['stockByStore'] as $quantity_bystore) {
                    $bystore_id = explode('/', $quantity_bystore['meta']['href']);
                    $bystore_id = end($bystore_id);
                    $arPathProd = explode('?', $prod['meta']['href']);
                    $href = array_shift($arPathProd);

                    if (in_array($bystore_id, $this->prod_sklads_ms) || empty($this->prod_sklads_ms)) {
                        $quantity_bystores += $quantity_bystore['stock'];
                        $reserve_bystores += $quantity_bystore['reserve'];
                        $in_transit += $quantity_bystore['inTransit'];
                    }

                    if ($this->sync_store) {
                        $temp_quant[$href]['SKLADS_QUANTITY'][$this->stores[$bystore_id]['ID']] = $quantity_bystore['stock'] - $quantity_bystore['reserve'] + $quantity_bystore['inTransit'];
                    }
                }

                $temp_quant[$href]['BASE_QUANTITY']['QUANTITY'] = floatval($quantity_bystores) - floatval($reserve_bystores) + floatval($in_transit);
                $temp_quant[$href]['BASE_QUANTITY']['QUANTITY_RESERVED'] = floatval($reserve_bystores);
            }

            $hlEntity = CAprixitHelp::GetHighloadBlockEntity();
            $hl_lines = $hlEntity::getList([
                'select' => ['*'],
                'order' => ['ID' => 'ASC'],
                'filter' => ['UF_URL' => array_keys($temp_quant)]
            ])->fetchAll();
            if (!empty($hl_lines)) {
                $hl_lines = array_column($hl_lines, 'UF_XML', 'UF_URL');
            }

            $iblocks = [$this->iblock_id];
            if (!empty($this->offers_iblock_id)) {
                $iblocks[] = $this->offers_iblock_id;
            }

            $arProducts = (new CatalogHelper())
                ->getListProductsByFilter([
                    "ELEMENT_XML_ID" => array_values($hl_lines),
                    "ELEMENT_IBLOCK_ID" => $iblocks
                ]);

            $ids_items_externals = [];
            $temp_ids_for_offers = [];
            foreach ($arProducts as $idProduct => $arProduct) {
                if ($arProduct['TYPE'] == 3) {
                    $temp_ids_for_offers[] = $idProduct;
                }
                $ids_items_externals[$arProduct['ELEMENT_XML_ID']] = $idProduct;
            }

            foreach ($hl_lines as $url => $external) {
                $this->quantityMS[$ids_items_externals[$external]] = $temp_quant[$url];
            }

            if ($this->sync_store) {
                $this->GetLinesStoresSite(array_keys($this->quantityMS));
            }

            if ($this->id_active_prop == "byquant") {
                $this->CheckActive($temp_ids_for_offers);
            }
        }

        return $result;
    }

    public function StartSynk(): void
    {
        $num_updated = 0;

        foreach ($this->quantityMS as $product_id => $set_data) {
            if ($this->sync_quant) {
                $saveResult = (new CatalogHelper())
                    ->addOrUpdateProduct(array_merge(['ID' => $product_id], $set_data['BASE_QUANTITY']));

                if ($saveResult->isSuccess()) {
                    (new CIBlockElement())->Update($product_id, $set_data['FIELDS_SET']);
                    $num_updated++;
                } else {
                    $this->quantityLogger->info(Loc::getMessage("ERROR_ADD_ITEM_CATALOG", [
                        "#ID#" => $product_id,
                        "#LIST_ERRORS#" => implode("; ", $saveResult->getErrorMessages())
                    ]));
                }
            }

            if ($this->sync_store) {
                foreach ($set_data['SKLADS_QUANTITY'] as $id_store => $quant) {
                    if (array_key_exists($product_id, $this->lines_by_stores_site) && !empty($this->lines_by_stores_site[$product_id]) && array_key_exists($id_store, $this->lines_by_stores_site[$product_id])) {
                        CCatalogStoreProduct::Update($this->lines_by_stores_site[$product_id][$id_store], ['PRODUCT_ID' => $product_id, 'STORE_ID' => $id_store, 'AMOUNT' => $quant]);
                    } else {
                        CCatalogStoreProduct::Add([
                            'PRODUCT_ID' => $product_id, 'STORE_ID' => $id_store, 'AMOUNT' => $quant
                        ]);
                    }
                }
                $this->quantityLogger->infoDetail(Loc::getMessage('LOG_PROD_UPDATED_QUANTITY_SKLAD', ["#ID#" => $product_id]), [], [basename(__FILE__), __LINE__]);
            }
        }

        $this->quantityLogger->info(Loc::getMessage('LOG_PROD_UPDATED_QUANTITY_ALL', ["#COUNT#" => $num_updated]));
    }
}

?>