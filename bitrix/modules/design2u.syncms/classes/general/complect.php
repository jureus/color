<?

use Bitrix\Catalog\Model\Product;
use Bitrix\Main\Loader;
use Bitrix\Main\Config\Option;
use Design2u\Syncms\Helper;
use Design2u\Syncms\Logger\BundleLogger;
use Bitrix\Main\Localization\Loc;
use Design2u\Syncms\MS\Endpoints\Bundle;
use Design2u\Syncms\MS\Endpoints\Product as MSProduct;
use Design2u\Syncms\MS\Endpoints\Variant;
use Design2u\Syncms\Services\Collection;
use Design2u\Syncms\Site\Catalog as CatalogHelper;
use Design2u\Syncms\Site\Options;

Loader::includeModule("catalog");
Loader::includeModule("iblock");

class CSyncComplect
{
    public const SIZE_EXT_CODES_CHUNKS = 20;
    public const SIZE_SECTIONS_PATH_NAME_CHUNKS = 20;

	private $complect_externals_ms;
	private $modificator_log;
	private $id_active_prop;
    private $limit;
    private $complectsMS;
    private $iblock_id;
    private $offers_iblock_id;
    private $set_final_logs;
    private $bundleLogger;
    private array $listFoldersForUpload;
    private array $metaStepSynchronization;
    private int $sectionChunkNumber;
    private string $statusProductSynch;

    function __construct($complect_externals_ms = [], $set_final_logs = true, $modificator_log = '')
    {
        $this->complectsMS = [];
        $this->complect_externals_ms = $complect_externals_ms;
        $this->modificator_log = $modificator_log;
        $this->listFoldersForUpload = Options::getListSettingsByOptionName('aprixit_sync_prod_folders_ms');
        $this->set_final_logs = $set_final_logs;

        $name_act_prop = COption::GetOptionString(Helper::MODULE_ID, "aprixit_sync_name_active_prop");
        if ($name_act_prop == 'notsetdubl') {
            $name_act_prop = 'notset';
        }
        $this->id_active_prop = $name_act_prop;
        $this->limit = min((int) Option::get(Helper::MODULE_ID, 'aprixit_sync_bundle_steps'), 100);

        $this->iblock_id = COption::GetOptionInt(Helper::MODULE_ID, 'aprixit_sync_id_iblock_prod');
        $arCatalog = CCatalogSku::GetInfoByIBlock($this->iblock_id);
        $this->offers_iblock_id = $arCatalog['IBLOCK_ID'];

        $isCollectDetailLogs = Option::get(Helper::MODULE_ID, 'isCollectDetailLogs', 0);
        $this->bundleLogger = new BundleLogger($_SERVER['DOCUMENT_ROOT'], !!$isCollectDetailLogs);
    }

    public function fetchBundleComponents(): array
    {
        $result = [];
        if (!empty($this->complect_externals_ms)) {
            $iblocks = [$this->iblock_id];
            if (!empty($this->offers_iblock_id)) {
                $iblocks[] = $this->offers_iblock_id;
            }

            $arBundles = (new CatalogHelper())
                ->getListProductsByFilter([
                    "ELEMENT_XML_ID" => $this->complect_externals_ms,
                    "ELEMENT_IBLOCK_ID" => $iblocks
                ]);

            $bundlePerItems = [];
            foreach ($arBundles as $idBundle => $arBundle) {
                $result_set = CCatalogProductSet::getAllSetsByProduct($idBundle, CCatalogProductSet::TYPE_SET);
                $arSet = Collection::collect($result_set)->first();
                foreach ($arSet['ITEMS'] as $set_item) {
                    $bundlePerItems[$arBundle['ELEMENT_XML_ID']][$set_item['ITEM_ID']] = $set_item['QUANTITY'];
                }
            }

            foreach ($bundlePerItems as $bundleXMLID => $arSiteItemsPerQuantity) {
                $arProducts = (new CatalogHelper())
                    ->getListProductsByFilter([
                        "ID" => array_keys($arSiteItemsPerQuantity),
                        "ELEMENT_IBLOCK_ID" => $iblocks
                    ]);

                $offers = [];
                $products = [];
                foreach ($arProducts as $arProduct) {
                    if ($arProduct['TYPE'] == 1) {
                        $products[$arProduct['ELEMENT_XML_ID']] = $arProduct;
                    } else if ($arProduct['TYPE'] == 4) {
                        $offers[$arProduct['ELEMENT_XML_ID']] = $arProduct;
                    }
                }

                if (!empty($offers)) {
                    $msVariants = Variant::createByDefaultConnection()
                        ->setFilter([
                            "externalCode" => Collection::collect($offers)->column("ELEMENT_XML_ID")->toArray()
                        ])
                        ->jsonGet()
                        ->getResponseField('rows');
                    foreach ($msVariants as $variant) {
                        $result[$bundleXMLID]['components'][] = [
                            'assortment' => ['meta' => $variant['meta']],
                            'quantity' => $arSiteItemsPerQuantity[$offers[$variant['externalCode']]['ID']]
                        ];
                    }
                }

                if (!empty($products)) {
                    $msProducts = MSProduct::createByDefaultConnection()
                        ->setFilter([
                            "externalCode" => Collection::collect($products)->column("ELEMENT_XML_ID")->toArray()
                        ])
                        ->jsonGet()
                        ->getResponseField("rows");

                    foreach ($msProducts as $product_ms) {
                        $result[$bundleXMLID]['components'][] = [
                            'assortment' => ['meta' => $product_ms['meta']],
                            'quantity' => $arSiteItemsPerQuantity[$products[$product_ms['externalCode']]['ID']]
                        ];
                    }
                }
            }
        }

        return $result;
    }

    private function constructProductFilterForMSRequest(array $listExtCodes = []): array
    {
        $baseFilterParams = [];
        if ($this->id_active_prop == 'archived') {
            $baseFilterParams['archived'] = [
                'true',
                'false'
            ];
        }

        $arReturn = [];
        if (!empty($listExtCodes) || !empty($this->listFoldersForUpload)) {
            $extCodeChunks = !empty($listExtCodes) ? array_chunk($listExtCodes, self::SIZE_EXT_CODES_CHUNKS) : [[]];
            $sectionCodeChunks = !empty($this->listFoldersForUpload) ? array_chunk($this->listFoldersForUpload, self::SIZE_SECTIONS_PATH_NAME_CHUNKS) : [[]];

            foreach ($extCodeChunks as $chunkExtCode) {
                foreach ($sectionCodeChunks as $chunkSectionCode) {
                    $arReturn[] = array_merge($baseFilterParams, [
                        'externalCode' => $chunkExtCode,
                        'pathName' => Collection::collect($chunkSectionCode)->map(function ($pathNameMS) {
                            return $pathNameMS;
                        })->toArray()
                    ]);
                }
            }
        }

        if (empty($arReturn)) {
            $arReturn[] = $baseFilterParams;
        }

        return $arReturn;
    }

    public function GetComplectsMS(string $nextHref = '', int $sectionPositionNumber = 0)
    {
        if (empty($this->complect_externals_ms)) {

            $msEntityClient = Bundle::createByDefaultConnection();

            if (!empty($nextHref)) {
                $msEntityClient->setFullPath($nextHref);
                $arChunksFilter = $this->constructProductFilterForMSRequest();
            } else {
                $msEntityClient->setLimit($this->limit);
                $arChunksFilter = $this->constructProductFilterForMSRequest();

                if (isset($arChunksFilter[$sectionPositionNumber])) {
                    foreach ($arChunksFilter[$sectionPositionNumber] as $codeFilterField => $valueFilterField) {
                        $msEntityClient->setFilter([
                            $codeFilterField => $valueFilterField
                        ], $codeFilterField == 'pathName' ? "~=" : false);
                    }
                }
            }

            $msListBundles = $msEntityClient->jsonGet()->getResponse();
            $this->metaStepSynchronization = $msListBundles["meta"];
            $this->sectionChunkNumber = !empty($msListBundles["meta"]["nextHref"]) ? $sectionPositionNumber : ($sectionPositionNumber + 1);

            if (empty($msListBundles["meta"]["nextHref"]) && !isset($arChunksFilter[$sectionPositionNumber + 1])) {
                $this->statusProductSynch = "end";
            } else {
                $this->statusProductSynch = "process";
            }

        } else {
            $arChunksFilter = $this->constructProductFilterForMSRequest($this->complect_externals_ms);

            if (!empty($arChunksFilter)) {
                $msListBundles = [];
                foreach ($arChunksFilter as $arFieldsToFilter) {
                    $msEntityClient = Bundle::createByDefaultConnection();

                    foreach ($arFieldsToFilter as $codeFilterField => $valueFilterField) {
                        $msEntityClient->setFilter([
                            $codeFilterField => $valueFilterField
                        ], $codeFilterField == 'pathName' ? "~=" : false);
                    }

                    $msResponse = $msEntityClient->jsonGet();
                    $msRowsResponse = $msResponse->getResponseField('rows');
                    $msListBundles = array_merge($msListBundles, $msRowsResponse);
                }
            } else {
                $msEntityClient = Bundle::createByDefaultConnection();

                $msResponse = $msEntityClient->jsonGet();
                $msRowsResponse = $msResponse->getResponseField('rows');
                $msListBundles = $msRowsResponse;
            }
        }

        if (empty($this->complect_externals_ms)) {
            $msListBundles = $msListBundles['rows'];
        }

        foreach ($msListBundles as $msBundle) {
            $msComponents = Bundle::createByDefaultConnection()
                ->setFullPath($msBundle['components']['meta']['href'])
                ->setExpand("assortment")
                ->jsonGet()
                ->getResponseField("rows");

            if (!empty($msComponents)) {
                $msBundle['components'] = $msComponents;
                $this->complectsMS[$msBundle['externalCode']] = $msBundle;
            }
        }
    }

    private function getExternalsProdByBundle(): array
    {
        $externals_products = [];
        foreach ($this->complectsMS as $complect) {
            if (!empty($complect['components'])) {
                foreach ($complect['components'] as $item) {
                    $externals_products[] = $item['assortment']['externalCode'];
                }
            }
        }

        return array_unique($externals_products);
    }

    public function SetProductsToSite($type)
    {
        $externals_products = [];
        if ($type == 'product') {
            $externals_products = $this->getExternalsProdByBundle();
        } else if ($type == 'bundle') {
            $externals_products = array_column($this->complectsMS, 'externalCode');
        }

        if (!empty($externals_products)) {
            $workMS = new CSyncProducts(
                $externals_products,
                false,
                '_BY_BUNDLE',
                $type
            );
            $workMS->getProductsMS();
            $workMS->getProductsSite();
            $workMS->getModificationsMS();
            $workMS->startSynk();
        }
    }

    private function GetIdsByExternals($iblock)
    {
        $externals_products = array_merge(array_column($this->complectsMS, 'externalCode'), $this->getExternalsProdByBundle());

        $res = CIBlockElement::GetList(["SORT" => "ASC"], ["IBLOCK_ID" => $iblock, "EXTERNAL_ID" => $externals_products], false, false, ["ID", "EXTERNAL_ID"]);
        $externals_and_ids = [];
        while ($ob = $res->GetNext()) {
            $externals_and_ids[$ob['EXTERNAL_ID']] = $ob['ID'];
        }

        return $externals_and_ids;
    }

    public function StartSynktoSite()
    {
        $externals_and_ids = $this->GetIdsByExternals($this->offers_iblock_id) + $this->GetIdsByExternals($this->iblock_id);

        $num_bundle_updated = 0;
        $num_bundle_added = 0;
        foreach ($this->complectsMS as $extgernalComplect => $complect) {
            $items = [];
            foreach ($complect['components'] as $item_by_complect) {
                if (!empty($externals_and_ids[$item_by_complect['assortment']['externalCode']])) {
                    $items[] = [
                        'ITEM_ID' => $externals_and_ids[$item_by_complect['assortment']['externalCode']],
                        'QUANTITY' => intval($item_by_complect['quantity']),
                        'SORT' => 100,
                    ];
                }
            }

            if (!empty($externals_and_ids[$extgernalComplect])) {
                $complect_id = $externals_and_ids[$extgernalComplect];
                $arSaveSet = [
                    'TYPE' => 1,
                    'ITEM_ID' => $complect_id
                ];

                if (!empty($items)) {
                    $arSaveSet['ITEMS'] = $items;
                }

                $set_id = 0;

                if ((new CatalogHelper())->getTypeCatalogProduct($complect_id) == CCatalogProduct::TYPE_SET) {
                    $rsElem = CCatalogProductSet::getList([],
                        ['TYPE' => CCatalogProductSet::TYPE_SET, 'ITEM_ID' => $complect_id],
                        false,
                        false,
                        ['*']
                    );
                    if ($set = $rsElem->Fetch()) {
                        $set_id = $set['ID'];
                    }

                    CCatalogProductSet::update($set_id, $arSaveSet);

                    $arErrors = CCatalogProductSet::getErrors();
                    if (!empty($arErrors)) {
                        $this->bundleLogger->info(Loc::getMessage("LOG_BUNDLE_ERROR_UPDATE_COMPLECT", ["#ERROR_LINE#" => $arErrors[0]['text']]));
                        $this->bundleLogger->infoSmart($arErrors, Loc::getMessage("LOG_BUNDLE_TITLE_ERROR_UPDATE_LINK"));
                    }

                    CAprixitHelp::SetHighloadConnection($extgernalComplect, $complect['meta']['href'], 'bundle');
                    if (!empty($_GET['requestId'])) {
                        $this->bundleLogger->info(Loc::getMessage('LOG_BUNDLE_UPDATED' . $this->modificator_log, ["#ID#" => $set_id]));
                    }
                    $num_bundle_updated++;
                } else {
                    $set_id = CCatalogProductSet::add($arSaveSet);

                    $arErrors = CCatalogProductSet::getErrors();
                    if (!empty($arErrors)) {
                        $this->bundleLogger->info(Loc::getMessage("LOG_BUNDLE_ERROR_CREATE_COMPLECT", ["#ERROR_LINE#" => $arErrors[0]['text']]));
                        $this->bundleLogger->infoSmart($arErrors, Loc::getMessage("LOG_BUNDLE_TITLE_ERROR_CREATE_LINK"));
                    }

                    CAprixitHelp::SetHighloadConnection($extgernalComplect, $complect['meta']['href'], 'bundle');
                    if (!empty($_GET['requestId'])) {
                        $this->bundleLogger->info(Loc::getMessage('LOG_BUNDLE_ADDED' . $this->modificator_log, ["#ID#" => $set_id]));
                    }
                    $num_bundle_added++;
                }
                CCatalogProductSet::recalculateSetsByProduct($set_id);
            }
        }

        if ($this->set_final_logs) {
            if ($num_bundle_updated > 0) {
                $this->bundleLogger->info(Loc::getMessage('LOG_BUNDLE_OBNOVLENO_ALL') . $num_bundle_updated);
            }
            if ($num_bundle_added > 0) {
                $this->bundleLogger->info(Loc::getMessage('LOG_BUNDLE_CREATE_ALL') . $num_bundle_added);
            }
        }
    }

    public function getMetaStepSynchronization(): array
    {
        return $this->metaStepSynchronization;
    }

    public function getSectionChunkNumber(): int
    {
        return $this->sectionChunkNumber;
    }

    public function getStatusProductSynch(): string
    {
        return $this->statusProductSynch;
    }
}

?>