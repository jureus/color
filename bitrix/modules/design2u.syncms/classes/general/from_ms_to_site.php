<?

use Bitrix\Catalog\Model\Product as CatalogProductModel;
use Bitrix\Catalog\ProductTable;
use Bitrix\Highloadblock as HL;
use Design2u\Syncms\Configuration;
use Bitrix\Catalog\MeasureTable;
use Bitrix\Main\Config\Option;
use Design2u\Syncms\Configurations\Products as MSSyncCatalogSettings;
use Design2u\Syncms\DB\Services\ExternalCodeCache;
use Design2u\Syncms\Helper;
use Design2u\Syncms\Logger\ProductLogger;
use Design2u\Syncms\Logger\SectionLogger;
use Bitrix\Iblock\PropertyTable;
use Bitrix\Main\Localization\Loc;
use Bitrix\Iblock\SectionTable;
use Bitrix\Catalog\Model\Price;
use Bitrix\Main\EventManager;
use Bitrix\Main\Security\Random;
use Bitrix\Iblock\InheritedProperty\IblockValues;
use Design2u\Syncms\MS\Endpoints\Assortment;
use Design2u\Syncms\MS\Endpoints\Currency;
use Design2u\Syncms\MS\Endpoints\ProductFolder;
use Design2u\Syncms\MS\Endpoints\Stock;
use Design2u\Syncms\MS\Endpoints\Store;
use Design2u\Syncms\MS\Endpoints\CustomEntity;
use Design2u\Syncms\MS\Endpoints\Product;
use Design2u\Syncms\MS\Endpoints\Variant;
use Design2u\Syncms\MS\EntityFactory;
use Design2u\Syncms\MS\HttpClient;
use Design2u\Syncms\Services\Collection;
use Design2u\Syncms\Services\Flow\Facades\Synchronization;
use Design2u\Syncms\Services\MS\Bundles;
use Design2u\Syncms\Services\MSEmitter;
use Design2u\Syncms\Site\Catalog as CatalogService;
use Design2u\Syncms\Site\IBlock as IBlockService;
use Design2u\Syncms\Site\Options;
use Design2u\Syncms\Site\Vat;
use Design2u\Syncms\MS\Endpoints\Country;

class CSyncProducts
{
    public const PATH_TEMP_IMAGE_DIRECTORY = '/upload/design2u.syncms/img/';
    public const SIZE_EXT_CODES_CHUNKS = 20;
    public const SIZE_SECTIONS_PATH_NAME_CHUNKS = 20;

    public $productsMS;
    public $productsSite;
    private $iblock_id;
    private $offers_iblock_id;
    private $offers_propery_id;
    private $offers_props_site;
    private $products_props_site;
    private $save_section;
    private $update_flag;
    private $dubl_name_offer;
    private $del_offers_flag;
    private $listVatRates;
    private $dubl_nds_flag;
    private $sync_barcodes;
    private $limit;
    private $is_prev_pict;
    private $is_detail_pict;
    private $sync_store;
    private $lines_by_stores_site;
    private $stores;
    private $mas_offer_prop_codes;
    private $mas_prices;
    private $mas_prod_props;
    private $sync_quant;
    private $sync_description;
    private $mas_standart_prod_props;
    private $can_change_iblock_to_sect;
    private $currencies;
    private $prod_sklads_ms;
    private $set_final_logs;
    private $set_empty_props;
    private $prop_id_mass_img;
    private $prop_id_mass_img_offer;
    private $prop_id_mass_img_first_pict;
    private $prop_id_mass_img_offer_first_pict;
    private $dubl_ves_gab;
    private $ms_country;
    private $set_name;
    private $modificator_log;
    private $type_products;
    private $prod_externals_ms;
    private $id_active_prop;
    private $folders;
    private $typeBindsBarcodesProduct;
    private $bindsBarcodesProduct;
    private $typeBindsBarcodesSKU;
    private $bindsBarcodesSKU;

    private $productLogger;
    private $sectionLogger;
    private $rootDirectory;
    private $msEmitter;
    private string $siteSynchMainProp;
    private string $msSynchMainProp;
    private string $typeSynchronizationItems;
    private string $stepUploadFolders;
    private array $listFoldersForUpload;
    private array $metaStepSynchronization;
    private int $sectionChunkNumber;
    private string $statusProductSynch;
    /**
     * @var "allSelected" | "onlyNested"
     */
    private string $modeProcessingSections;
    private bool $isDontClearMultiSections;
    private bool $isDropPreviousSectionBind;
    private MSSyncCatalogSettings $msSyncCatalogSettings;

    public function __construct($prod_externals_ms = [], $set_final_logs = true, $modificator_log = '', $type_products = 'product')
    {
        $this->rootDirectory = Helper::clearRootPath($_SERVER['DOCUMENT_ROOT']);
        $this->msEmitter = new MSEmitter($this->rootDirectory . self::PATH_TEMP_IMAGE_DIRECTORY);
        $this->productsMS = [];
        $this->productsSite = [];
        $this->modificator_log = $modificator_log;
        $this->type_products = $type_products;
        $this->siteSynchMainProp = Option::get(Helper::MODULE_ID, "siteSynchMainProp", "XML_ID");
        $this->msSynchMainProp = Option::get(Helper::MODULE_ID, "msSynchMainProp", "externalCode");
        $this->typeSynchronizationItems = Option::get(Helper::MODULE_ID, "typeSynchronizationItems", "onlyExtCodes");
        $this->iblock_id = intval(Option::get(Helper::MODULE_ID, 'aprixit_sync_id_iblock_prod'));
        $this->save_section = intval(Option::get(Helper::MODULE_ID, "aprixit_sync_prod_save_razd"));
        $this->update_flag = intval(Option::get(Helper::MODULE_ID, "aprixit_sync_update_prod_flag"));
        $this->dubl_name_offer = intval(Option::get(Helper::MODULE_ID, "aprixit_sync_dubl_prod_props"));
        $this->del_offers_flag = intval(Option::get(Helper::MODULE_ID, "aprixit_sync_del_offers"));
        $this->sync_quant = intval(Option::get(Helper::MODULE_ID, "aprixit_sync_prod_quant_sync"));
        $this->sync_description = intval(Option::get(Helper::MODULE_ID, "aprixit_sync_prod_description"));
        if ((int)Option::get(Helper::MODULE_ID, "aprixit_sync_prod_nds")) {
            $this->listVatRates = (new Vat)->getListVatRateByID();
        }
        $this->dubl_nds_flag = COption::GetOptionInt(Helper::MODULE_ID, "aprixit_sync_prod_dubl_nds");
        $this->include_nds_flag = COption::GetOptionInt(Helper::MODULE_ID, 'aprixit_sync_include_nds');
        $this->sync_barcodes = COption::GetOptionInt(Helper::MODULE_ID, "aprixit_sync_barcodes");
        $this->limit = Option::get(Helper::MODULE_ID, "aprixit_sync_product_steps", 500);
        $this->is_prev_pict = COption::GetOptionInt(Helper::MODULE_ID, "aprixit_sync_prod_upl_pic_anons");
        $this->is_detail_pict = COption::GetOptionInt(Helper::MODULE_ID, "aprixit_sync_prod_upl_pic_det");
        $this->sync_store = COption::GetOptionInt(Helper::MODULE_ID, "aprixit_sync_prod_sklad");
        $this->mas_offer_prop_codes = CAprixitPropsDB::GetOfferProps();
        $this->mas_prod_props = CAprixitPropsDB::GetProdProps();
        $this->prod_externals_ms = $prod_externals_ms;
        $this->prod_sklads_ms = CAprixitPropsDB::GetSkladsMSSelected();
        $this->set_final_logs = $set_final_logs;
        $this->currencies = Currency::createByDefaultConnection()->getHashTableCurrenciesByIDs();
        $this->set_empty_props = COption::GetOptionInt(Helper::MODULE_ID, "aprixit_sync_prod_props_set_empty");
        $this->listFoldersForUpload = Options::getListSettingsByOptionName('aprixit_sync_prod_folders_ms');
        if (!empty($this->listFoldersForUpload)) {
            $this->listFoldersForUpload = Helper::getClearListSectionsByListSectionsPathName($this->listFoldersForUpload);
        }
        $this->modeProcessingSections = Option::get(Helper::MODULE_ID, "modeProcessingSections", "onlyNested");
        $this->create_products = COption::GetOptionInt(Helper::MODULE_ID, "aprixit_sync_webhooks_prod");
        $this->dubl_ves_gab = COption::GetOptionInt(Helper::MODULE_ID, 'aprixit_sync_dubl_ves_gab');
        $this->set_name = COption::GetOptionInt(Helper::MODULE_ID, "aprixit_sync_set_name");

        $this->typeBindsBarcodesProduct = Configuration::get('typeBindsBarcodes');
        $this->bindsBarcodesProduct = Configuration::getJson('bindsBarcodes');
        $this->typeBindsBarcodesSKU = Configuration::get('typeBindsSKUBarcodes');
        $this->bindsBarcodesSKU = Configuration::getJson('bindsSKUBarcodes');
        $this->msSyncCatalogSettings = new MSSyncCatalogSettings();
        $this->lines_by_stores_site = [];

        $this->stepUploadFolders = Option::get(Helper::MODULE_ID, 'aprixit_sync_folder_steps', 1000);

        $this->metaStepSynchronization = [];

        if (in_array('country', $this->mas_prod_props)) {
            $arRawCountries = Country::createByDefaultConnection()->jsonGet()->getResponseField('rows');
            $this->ms_country = array_column($arRawCountries, 'name', 'id');
        }

        if (COption::GetOptionInt(Helper::MODULE_ID, 'aprixit_sync_prod_upl_pic_det') || COption::GetOptionInt(Helper::MODULE_ID, 'aprixit_sync_prod_upl_pic_anons')) {
            $this->prop_id_mass_img = COption::GetOptionInt(Helper::MODULE_ID, 'aprixit_sync_prod_prop_pict');
            $this->prop_id_mass_img_offer = COption::GetOptionInt(Helper::MODULE_ID, 'aprixit_sync_offer_prop_pict');

            if (substr($this->prop_id_mass_img, 0, 5) == '11111') {
                $this->prop_id_mass_img = substr($this->prop_id_mass_img, 5);
                $this->prop_id_mass_img_first_pict = true;
            } else {
                $this->prop_id_mass_img_first_pict = false;
            }

            if (substr($this->prop_id_mass_img_offer, 0, 5) == '11111') {
                $this->prop_id_mass_img_offer = substr($this->prop_id_mass_img_offer, 5);
                $this->prop_id_mass_img_offer_first_pict = true;
            } else {
                $this->prop_id_mass_img_offer_first_pict = false;
            }
        }

        $name_act_prop = COption::GetOptionString(Helper::MODULE_ID, "aprixit_sync_name_active_prop");
        if ($name_act_prop == 'notsetdubl') {
            $name_act_prop = 'notset';
        }
        $this->id_active_prop = $name_act_prop;

        $mas_prices = CAprixitPropsDB::GetPrices();
        if (!empty($mas_prices)) {
            $this->mas_prices = $mas_prices;
        } else {
            $this->mas_prices = [];
        }

        $this->can_change_iblock_to_sect = false;
        $temp_info_iblock = CIBlock::GetFields($this->iblock_id);
        if ($temp_info_iblock['IBLOCK_SECTION']['DEFAULT_VALUE']['KEEP_IBLOCK_SECTION_ID'] == 'Y') {
            $this->can_change_iblock_to_sect = true;
        }

        $arRelationIBlocks = (new CatalogService())->getRelationSKUIBlockIDByIDCatalog($this->iblock_id);
        $this->offers_iblock_id = $arRelationIBlocks['IBLOCK_ID'];
        $this->offers_propery_id = $arRelationIBlocks['SKU_PROPERTY_ID'];

        $this->isDontClearMultiSections = !!Option::get(Helper::MODULE_ID, "isDontClearMultiSections");
        $this->isDropPreviousSectionBind = !!Option::get(Helper::MODULE_ID, "isDropPreviousSectionBind");

        $isCollectDetailLogs = Option::get(Helper::MODULE_ID, 'isCollectDetailLogs', 0);
        $this->productLogger = new ProductLogger($_SERVER['DOCUMENT_ROOT'], (bool)$isCollectDetailLogs);
        $this->sectionLogger = new SectionLogger($_SERVER['DOCUMENT_ROOT'], (bool)$isCollectDetailLogs);

        $this->productLogger->infoDetail(Loc::getMessage('DETAIL_LOG_PROD_INIT_STRUCTURES_TITLE'), [], [basename(__FILE__), __LINE__]);

        $this->splitProps();
        $this->checkProps();
        $this->getOfferandProdProps();
    }

    private function splitProps(): void
    {
        $this->mas_standart_prod_props = [];
        foreach ($this->mas_prod_props as $id_prop_site => $id_prop_ms) {
            if (strripos($id_prop_site, 'standart-aprix-field-') !== false) {
                $this->mas_standart_prod_props[substr($id_prop_site, 21)] = $id_prop_ms;
                unset($this->mas_prod_props[$id_prop_site]);
            }
        }
    }

    private function checkProps(): void
    {
        $this->productLogger->infoDetail(Loc::getMessage('DETAIL_LOG_BEGIN_CHECK_PROPS'));
        $res_props_site_temp = PropertyTable::getList([
            'filter' => [
                "IBLOCK_ID" => $this->iblock_id,
                "ID" => array_keys($this->mas_prod_props)
            ]
        ])->fetchAll();
        $res_props_site = [];
        foreach ($res_props_site_temp as $prop_site) {
            $res_props_site[$prop_site['ID']] = $prop_site['PROPERTY_TYPE'];
        }

        $msProductAttributes = Product::createByDefaultConnection()
            ->getAttributes()
            ->getResponseField("rows");

        $res_props_ms = Collection::collect($msProductAttributes)
            ->mapWithKeys(fn($msAttribute) => [
                $msAttribute["id"] => $msAttribute["type"]
            ])
            ->toArray();

        foreach ($this->mas_prod_props as $id_prop_site => $id_prop_ms) {
            if (($res_props_site[$id_prop_site] == 'F' && $res_props_ms[$id_prop_ms] != 'file') || ($res_props_site[$id_prop_site] != 'F' && $res_props_ms[$id_prop_ms] == 'file')) {
                unset($this->mas_prod_props[$id_prop_site]);
            } else if ($res_props_site[$id_prop_site] != 'L' && $res_props_ms[$id_prop_ms] == 'boolean') {
                unset($this->mas_prod_props[$id_prop_site]);
            }
        }
    }

    public function checkRequiredFields(): string
    {
        if (empty($this->iblock_id)) {
            return Loc::getMessage('IBLOCK_ID_EMPTY');
        }

        return "";
    }

    private function isFirstLevelSection(array $msSection): bool
    {
        if (empty($this->listFoldersForUpload)) {
            return empty($msSection['productFolder']);
        }

        if ($this->modeProcessingSections == 'onlyNested') {
            return in_array($msSection['pathName'], $this->listFoldersForUpload);
        } else {
            $isFind = false;
            foreach ($this->listFoldersForUpload as $optionNameMSFolder) {
                if (str_contains($optionNameMSFolder, '/')) {
                    $arPathNameSettingsTitle = explode("/", $optionNameMSFolder);
                    $cleanTitleSettingsFolderName = $arPathNameSettingsTitle[count($arPathNameSettingsTitle) - 1];
                    array_pop($arPathNameSettingsTitle);
                    $prevPathName = implode("/", $arPathNameSettingsTitle);
                } else {
                    $cleanTitleSettingsFolderName = $optionNameMSFolder;
                    $prevPathName = "";
                }

                if ($msSection['name'] == $cleanTitleSettingsFolderName && $msSection['pathName'] == $prevPathName) {
                   $isFind = true;
                    break;
                }
            }

            return $isFind;
        }
    }

    public function genMassFolders(): self
    {
        $this->productLogger->infoDetail(Loc::getMessage('DETAIL_LOG_BEGIN_SECTION_LIST_MS'), [], [basename(__FILE__), __LINE__]);
        $folders = $this->getListAllSectionsMS();

        $folder_externals = [];
        $mas_fold = [];

        foreach ($folders as $key_f => $folder) {
            if ($this->isFirstLevelSection($folder)) {
                $folder_externals[] = $folder['externalCode'];
                $temp_mass = [
                    'FIELDS' => [
                        'NAME' => Helper::checkAndCorrectEncoding($folder['name']),
                        'XML_ID' => $folder['externalCode'],
                        'IBLOCK_ID' => $this->iblock_id,
                        'CODE' => Helper::transliterate($folder['name'], "-"),
                        'ACTIVE' => $folder['archived'] ? 'N' : 'Y'
                    ],
                    'href' => $folder['meta']['href']
                ];
                $mas_fold[0][$folder['externalCode']] = $temp_mass;
                unset($folders[$key_f]);
            }
        }

        $key_to_folder = 0;
        while (!empty($folders)) {
            $isFindFolder = false;
            foreach ($mas_fold[$key_to_folder] as $folder) {
                foreach ($folders as $key_all => $fold_from_all) {
                    if ($folder['href'] == $fold_from_all['productFolder']['meta']['href']) {
                        $folder_externals[] = $fold_from_all['externalCode'];
                        $temp_mass = [
                            'FIELDS' => [
                                'NAME' => Helper::checkAndCorrectEncoding($fold_from_all['name']),
                                'XML_ID' => $fold_from_all['externalCode'],
                                'IBLOCK_ID' => $this->iblock_id,
                                'CODE' => Helper::transliterate($fold_from_all['name'], "-"),
                                'ACTIVE' => $fold_from_all['archived'] ? 'N' : 'Y'
                            ],
                            'href' => $fold_from_all['meta']['href'], 'parentExternal' => $folder['FIELDS']['XML_ID']
                        ];
                        $mas_fold[$key_to_folder + 1][$fold_from_all['externalCode']] = $temp_mass;
                        unset($folders[$key_all]);
                        $isFindFolder = true;
                    }
                }
            }
            $key_to_folder++;

            if (!$isFindFolder) {
                break;
            }
        }

        $rsSect = SectionTable::getList([
            'filter' => [
                'IBLOCK_ID' => $this->iblock_id,
                'XML_ID' => $folder_externals
            ],
            'select' => ['ID', 'XML_ID', 'CODE'],
            'limit' => 999999
        ]);

        while ($arSect = $rsSect->fetch()) {
            foreach ($mas_fold as &$folder_level) {
                if (array_key_exists($arSect['XML_ID'], $folder_level)) {
                    $folder_level[$arSect['XML_ID']]['ID'] = $arSect['ID'];
                    break;
                }
            }
        }

        $this->folders = $mas_fold;

        return $this;
    }

    private function isUploadFolderByListFolderSettings($msFolder): bool
    {
        foreach ($this->listFoldersForUpload as $optionPathName) {
            if (
                ($this->modeProcessingSections == 'allSelected') &&
                empty($msFolder["pathName"]) &&
                (trim($optionPathName) == trim($msFolder["name"]))
            ) {
                return true;
            }

            if (str_starts_with($msFolder['pathName'], $optionPathName)) {
                return true;
            }
        }

        return false;
    }

    public function SetProductFolder($href): void
    {
        $folder = ProductFolder::createByDefaultConnection()
            ->setFullPath($href)
            ->setExpand("productFolder")
            ->jsonGet()
            ->getResponse();

        $mas_fold_external["CHILD"] = $folder['externalCode'];
        if (!empty($folder['productFolder']['externalCode'])) {
            $mas_fold_external["PARENT"] = $folder['productFolder']['externalCode'];
        }

        if (!empty($this->listFoldersForUpload)) {
            if (!$this->isUploadFolderByListFolderSettings($folder)) {
                return;
            }
        }

        $arFilter = [
            'IBLOCK_ID' => $this->iblock_id,
            'XML_ID' => $mas_fold_external
        ];
        $rsSect = CIBlockSection::GetList(['left_margin' => 'asc'], $arFilter);
        $mass_set_sect = [
            'FIELDS' => [
                'NAME' => $folder['name'],
                'CODE' => Helper::transliterate($folder['name'], "-"),
                'XML_ID' => $folder['externalCode'],
                'IBLOCK_ID' => $this->iblock_id
            ]
        ];

        $mass_set_sect['FIELDS']['ACTIVE'] = $folder['archived'] ? 'N' : 'Y';

        while ($arSect = $rsSect->GetNext()) {
            if ($mas_fold_external['PARENT'] == $arSect['XML_ID']) {
                $mass_set_sect['FIELDS']['IBLOCK_SECTION_ID'] = $arSect['ID'];
            } else if ($mas_fold_external['CHILD'] == $arSect['XML_ID']) {
                $mass_set_sect['ID'] = $arSect['ID'];
            }
        }

        if (
            empty($mas_fold_external['PARENT']) ||
            !empty($mass_set_sect['FIELDS']['IBLOCK_SECTION_ID']) ||
            !empty($this->listFoldersForUpload)
        ) {

            $elSection = new CIBlockSection();
            if (!empty($mass_set_sect['ID'])) {
                unset($mass_set_sect['FIELDS']['CODE']);
                if (!$this->msSyncCatalogSettings->isChangeActiveSections()) {
                    unset($mass_set_sect['FIELDS']['ACTIVE']);
                }
                if ($elSection->Update($mass_set_sect['ID'], $mass_set_sect['FIELDS'], false, false)) {
                    $this->sectionLogger->info(Loc::getMessage('LOG_RAZD_UPDATE_W') . ' ID - ' . $mass_set_sect['ID']);
                } else {
                    throw new Exception(Loc::getMessage('LOG_ERROR_RAZD_UPDATE') . $elSection->LAST_ERROR . ' ID - ' . $mass_set_sect['ID']);
                }
            } else {
                if ($id_section = $elSection->Add($mass_set_sect['FIELDS'], false, false)) {
                    $this->sectionLogger->info(Loc::getMessage('LOG_PROD_DOB_RAZD_W') . ' ID - ' . $id_section);
                } else {
                    $mass_set_sect['FIELDS']['CODE'] .= Random::getString(3, true);
                    if ($id_section = $elSection->Add($mass_set_sect['FIELDS'], false, false)) {
                        $this->sectionLogger->info(Loc::getMessage('LOG_PROD_DOB_RAZD_W') . ' ID - ' . $id_section);
                    } else {
                        $name_razd = '';
                        if (!empty($mass_set_sect['FIELDS']['NAME'])) {
                            $name_razd = ' (' . $mass_set_sect['FIELDS']['NAME'] . ')';
                        }
                        throw new Exception(Loc::getMessage('LOG_ERROR_RAZD_ADD_W') . $elSection->LAST_ERROR . ' ' . $name_razd);
                    }
                }
            }
        } else {
            $name_razd = '';
            if (!empty($mass_set_sect['FIELDS']['NAME'])) {
                $name_razd = ' (' . $mass_set_sect['FIELDS']['NAME'] . ')';
            }
            $this->sectionLogger->info(Loc::getMessage('LOG_ERROR_RAZD_NOT_PARENT', ["#FOLD_NAME#" => $name_razd]));
        }

        CIBlockSection::Resort($this->iblock_id);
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

        if (Option::get(Helper::MODULE_ID, "isAdvancedConfig", 0)) {
            $typeAdvancedConfig = Option::get(Helper::MODULE_ID, "typeConfig", 0);
            if ($typeAdvancedConfig == 'oneMS_ManySites') {
                $propFilterProducts = Option::get(Helper::MODULE_ID, "multiSiteProductsFilterProp", 0);
                $multiSiteProductsFilterDictionary = Option::get(Helper::MODULE_ID, "multiSiteProductsFilterDictionary", 0);
                $multiSiteProductsFilterDictionaryEntity = Option::get(Helper::MODULE_ID, "multiSiteProductsFilterDictionaryEntity", 0);
                if ($propFilterProducts && $multiSiteProductsFilterDictionary && $multiSiteProductsFilterDictionaryEntity) {
                    $baseFilterParams[Product::createPersonalLinkAttributeByID($propFilterProducts)] = CustomEntity::createPersonalLinkByIDWithSubEntity($multiSiteProductsFilterDictionary, $multiSiteProductsFilterDictionaryEntity);
                }
            }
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

    public function getProductsMS(string $nextHref = "", int $sectionChunkNumber = 0): void
    {
        $this->productLogger->infoDetail(Loc::getMessage('DETAIL_LOG_GET_MS_PRODUCTS'), [], [basename(__FILE__), __LINE__]);
        if (empty($this->save_section)) {
            $this->productLogger->infoDetail(Loc::getMessage('DETAIL_LOG_BEGIN_SECTION_GEN'), [], [basename(__FILE__), __LINE__]);
            $this->genMassFolders();
        }

        if ($this->sync_store) {
            $this->productLogger->infoDetail(Loc::getMessage('DETAIL_LOG_BEGIN_CHECK_STORES'), [], [basename(__FILE__), __LINE__]);
            Synchronization::setLogger($this->productLogger);
            $this->stores = Synchronization::storesToSite();
        }

        if (empty($this->prod_externals_ms)) {
            $this->ClearPictureFolder();

            /** @var HttpClient $msEntityClient */
            $msEntityClient = EntityFactory
                ::getEntity($this->type_products)
                ::createByDefaultConnection();

            if (!empty($nextHref)) {
                $msEntityClient->setFullPath($nextHref);
                $arChunksFilter = $this->constructProductFilterForMSRequest();
            } else {
                $msEntityClient->setLimit($this->limit);
                $arChunksFilter = $this->constructProductFilterForMSRequest();

                if (isset($arChunksFilter[$sectionChunkNumber])) {
                    foreach ($arChunksFilter[$sectionChunkNumber] as $codeFilterField => $valueFilterField) {
                        $msEntityClient->setFilter([
                            $codeFilterField => $valueFilterField
                        ], $codeFilterField == 'pathName' ? "~=" : false);
                    }
                }
            }

            $msResponse = $msEntityClient->jsonGet();
            $tempProducts = $msResponse->getResponse();
            $this->metaStepSynchronization = $tempProducts["meta"];
            $this->sectionChunkNumber = !empty($tempProducts["meta"]["nextHref"]) ? $sectionChunkNumber : ($sectionChunkNumber + 1);

            if (empty($tempProducts["meta"]["nextHref"]) && !isset($arChunksFilter[$sectionChunkNumber + 1])) {
                $this->statusProductSynch = "end";
            } else {
                $this->statusProductSynch = "process";
            }
        } else {
            $arChunksFilter = $this->constructProductFilterForMSRequest($this->prod_externals_ms);
            if (!empty($arChunksFilter)) {
                $tempProducts = [];
                foreach ($arChunksFilter as $arFieldsToFilter) {
                    $msEntityClient = EntityFactory
                        ::getEntity($this->type_products)
                        ::createByDefaultConnection();
                    foreach ($arFieldsToFilter as $codeFilterField => $valueFilterField) {
                        $msEntityClient->setFilter([
                            $codeFilterField => $valueFilterField
                        ], $codeFilterField == 'pathName' ? "~=" : false);
                    }
                    $msResponse = $msEntityClient->jsonGet();
                    $msRowsResponse = $msResponse->getResponseField('rows');
                    $tempProducts = array_merge($tempProducts, $msRowsResponse);
                }
            } else {
                $msEntityClient = EntityFactory
                    ::getEntity($this->type_products)
                    ::createByDefaultConnection();

                $msResponse = $msEntityClient->jsonGet();
                $msRowsResponse = $msResponse->getResponseField('rows');
                $tempProducts = $msRowsResponse;
            }
        }

        if (empty($this->prod_externals_ms)) {
            $tempProducts = $tempProducts['rows'];
        }

        foreach ($tempProducts as $temp_prod) {
            $this->productsMS[$temp_prod['externalCode']]['FIELDS_SET']['NAME'] = Helper::checkAndCorrectEncoding($temp_prod['name']);
            $this->productsMS[$temp_prod['externalCode']]['FIELDS_SET']['EXTERNAL_ID'] = $temp_prod['externalCode'];
            if ($this->set_empty_props || !empty($temp_prod['description'])) {
                $temp_prod['description'] = Helper::checkAndCorrectEncoding($temp_prod['description']);
                $temp_prod['description'] = empty($temp_prod['description']) ? false : $temp_prod['description'];
                if ($this->sync_description == 2) {
                    $this->productsMS[$temp_prod['externalCode']]['FIELDS_SET']['DETAIL_TEXT'] = $temp_prod['description'];
                } else if ($this->sync_description == 3) {
                    $this->productsMS[$temp_prod['externalCode']]['FIELDS_SET']['PREVIEW_TEXT'] = $temp_prod['description'];
                }
            }

            $this->productsMS[$temp_prod['externalCode']]['variantsCount'] = intval($temp_prod['variantsCount']);
            $this->productsMS[$temp_prod['externalCode']]['id'] = $temp_prod['id'];
            $this->productsMS[$temp_prod['externalCode']]['href'] = $temp_prod['meta']['href'];

            if ($this->typeSynchronizationItems == 'extCodeAndUserFields') {
                $this->productsMS[$temp_prod['externalCode']][$this->msSynchMainProp] = $temp_prod[$this->msSynchMainProp];
            }

            if (($this->is_prev_pict || $this->is_detail_pict) && !empty($this->prod_externals_ms)) {
                if ($temp_prod['images']['meta']['size'] > 0) {

                    $arProductImages = Product::createByDefaultConnection()
                        ->setFullPath($temp_prod['images']['meta']['href'])
                        ->jsonGet()
                        ->getResponseField("rows");

                    $firstProductImage = Collection::collect($arProductImages)->first();

                    $mass_img = $this->msEmitter->downloadAndGetImage($firstProductImage ? $firstProductImage['meta']['downloadHref'] : "");
                    if (!empty($this->prop_id_mass_img)) {

                        if (!$this->prop_id_mass_img_first_pict) {
                            $arProductImages = Collection::collect($arProductImages)
                                ->filter(fn ($image, $key) => $key > 0)
                                ->toArray();
                        }

                        $mass_prop_img = [$this->prop_id_mass_img => []];
                        foreach ($arProductImages as $temp_img_ms) {
                            $temp_img_gen = $this->msEmitter->downloadAndGetImage($temp_img_ms['meta']['downloadHref']);
                            if ($temp_img_gen != false && substr($temp_img_gen['name'], -1) != '.') {
                                $mass_prop_img[$this->prop_id_mass_img][] = ["VALUE" => $temp_img_gen, "DESCRIPTION" => $temp_img_gen['name']];
                                $this->productsMS[$temp_prod['externalCode']]['del_imgs'][] = IMG_DIR . $temp_img_gen['name'];
                            }
                        }
                    }

                    if (!empty($mass_prop_img)) {
                        $this->productsMS[$temp_prod['externalCode']]['SET_PICTURES'] = $mass_prop_img;
                    }

                    if ($mass_img != false && substr($mass_img['name'], -1) != '.') {
                        if ($this->is_prev_pict) {
                            $this->productsMS[$temp_prod['externalCode']]['FIELDS_SET']['PREVIEW_PICTURE'] = $mass_img;
                        }
                        if ($this->is_detail_pict) {
                            $this->productsMS[$temp_prod['externalCode']]['FIELDS_SET']['DETAIL_PICTURE'] = $mass_img;
                        }
                    } else {
                        $res_el_temp = CIBlockElement::GetList([], ["IBLOCK_ID" => $this->iblock_id, "XML_ID" => $temp_prod['externalCode']], false, ["nPageSize" => 1], ["ID"]);
                        $id_err_el = "";
                        if ($ob = $res_el_temp->GetNext()) {
                            $id_err_el = "ID - " . $ob['ID'] . ' ';
                        }
                        $this->productLogger->info(Loc::getMessage("LOG_ERROR_RAZSH") . $id_err_el . $temp_prod['name']);
                    }
                    if (!empty($mass_img['name'])) {
                        $this->productsMS[$temp_prod['externalCode']]['del_img'] = IMG_DIR . $mass_img['name'];
                    }
                } else {
                    if ($this->is_prev_pict) {
                        $this->productsMS[$temp_prod['externalCode']]['FIELDS_SET']['PREVIEW_PICTURE'] = ['del' => 'Y'];
                    }
                    if ($this->is_detail_pict) {
                        $this->productsMS[$temp_prod['externalCode']]['FIELDS_SET']['DETAIL_PICTURE'] = ['del' => 'Y'];
                    }
                }
            }

            if (empty($this->save_section)) {
                $this->productsMS[$temp_prod['externalCode']]['hrefFolder'] = $temp_prod['productFolder']['meta']['href'];
            }

            if ($this->id_active_prop != 'notset') {
                if ($this->id_active_prop == 'archived') {
                    if ($temp_prod['archived'] == true) {
                        $this->productsMS[$temp_prod['externalCode']]['FIELDS_SET']['ACTIVE'] = 'N';
                        $this->productsMS[$temp_prod['externalCode']]['NOT_ADD'] = true;
                    } else {
                        $this->productsMS[$temp_prod['externalCode']]['FIELDS_SET']['ACTIVE'] = 'Y';
                    }
                } else if ($this->id_active_prop != 'byquant') {
                    $this->productsMS[$temp_prod['externalCode']]['FIELDS_SET']['ACTIVE'] = 'N';
                    if (!empty($temp_prod['attributes']) && $this->id_active_prop) {
                        foreach ($temp_prod['attributes'] as $attr) {
                            if ($attr['id'] == $this->id_active_prop && $attr['value'] == 1) {
                                $this->productsMS[$temp_prod['externalCode']]['FIELDS_SET']['ACTIVE'] = 'Y';
                                break;
                            }
                        }
                    }
                }
            }

            // prod props
            $this->productsMS[$temp_prod['externalCode']]['attributes'] = [];
            $this->productsMS[$temp_prod['externalCode']]['all_ms_attributes'] = array_map(function ($msAttribute) {
                return [
                    'id' => $msAttribute['id'],
                    'value' => $msAttribute['value']
                ];
            }, !empty($temp_prod['attributes']) ? $temp_prod['attributes'] : []);

            foreach ($temp_prod['attributes'] as $mod) {
                if (!empty($mod['download']['href'])) {
                    $set_val = [
                        'VALUE' => $this->msEmitter->downloadAndGetImage($mod['download']['href']),
                        'DESCRIPTION' => ''
                    ];
                    $this->productsMS[$temp_prod['externalCode']]['del_imgs'][] = IMG_DIR . $set_val['VALUE']['name'];
                } else if (empty($mod['value']['name'])) {
                    $set_val = $mod['value'];
                } else {
                    $set_val = $mod['value']['name'];
                }

                if (array_key_exists($mod['id'], $this->products_props_site)) {
                    $this->productsMS[$temp_prod['externalCode']]['attributes'][] = ['id' => $mod['id'], 'value' => Helper::checkAndCorrectEncoding($set_val)];
                } else if (in_array($mod['id'], $this->mas_standart_prod_props)) {
                    $this->productsMS[$temp_prod['externalCode']]['CATALOG_SET'][array_search($mod['id'], $this->mas_standart_prod_props)] = $set_val;
                }
            }

            // prop site <=> standart field ms
            foreach ($this->mas_prod_props as $id_prop_ms) {
                if (!empty($temp_prod[$id_prop_ms])) {
                    if ($id_prop_ms == 'country') {
                        $key_country = Helper::extractIDFromPersonalHref($temp_prod[$id_prop_ms]['meta']['href']);
                        $this->productsMS[$temp_prod['externalCode']]['attributes'][] = ['id' => $id_prop_ms, 'value' => Helper::checkAndCorrectEncoding($this->ms_country[$key_country])];
                    } else {
                        $this->productsMS[$temp_prod['externalCode']]['attributes'][] = ['id' => $id_prop_ms, 'value' => Helper::checkAndCorrectEncoding($temp_prod[$id_prop_ms])];
                    }
                }
            }

            foreach ($this->mas_standart_prod_props as $id_prop_site => $id_prop_ms) {
                if (!empty($temp_prod[$id_prop_ms])) {
                    $this->productsMS[$temp_prod['externalCode']]['CATALOG_SET'][$id_prop_site] = $temp_prod[$id_prop_ms];
                } elseif ($this->set_empty_props && empty($this->productsMS[$temp_prod['externalCode']]['CATALOG_SET'][$id_prop_site])) {
                    $this->productsMS[$temp_prod['externalCode']]['CATALOG_SET'][$id_prop_site] = false;
                }
            }

            $this->productsMS[$temp_prod['externalCode']]['barcodes'] = $this->getFilteredBarcodes($temp_prod['barcodes']);
            $this->productsMS[$temp_prod['externalCode']]['all_barcodes'] = $this->getAllBarcodes($temp_prod['barcodes']);

            if ($this->sync_quant && !empty($this->prod_externals_ms)) {
                if (empty($this->prod_sklads_ms)) {
                    $arFoundAssortment = Assortment::createByDefaultConnection()
                        ->setFilter([
                            "id" => $temp_prod['id']
                        ])
                        ->jsonGet()
                        ->getResponseField("rows");

                    $msAssortmentProduct = Collection::collect($arFoundAssortment)->first();

                    if (!empty($msAssortmentProduct)) {
                        $this->productsMS[$temp_prod['externalCode']]['CATALOG_SET']['QUANTITY'] = floatval($msAssortmentProduct['quantity']);
                        $this->productsMS[$temp_prod['externalCode']]['CATALOG_SET']['QUANTITY_RESERVED'] = floatval($msAssortmentProduct['reserve']);
                    }
                } else {
                    $arFoundStocksProduct = Stock::createByDefaultConnection()
                        ->setGroupBy("product")
                        ->setFilter([
                            "stockMode" => "all",
                            "product" => $temp_prod['meta']['href']
                        ])
                        ->jsonGet()
                        ->getResponseField("rows");

                    if (!empty($arFoundStocksProduct)) {
                        $arMSStocksProduct = Collection::collect($arFoundStocksProduct)->first();
                        $quantity_bystores = 0;
                        $reserve_bystores = 0;
                        $in_transit = 0;
                        if (!empty($arMSStocksProduct['stockByStore'])) {
                            foreach ($arMSStocksProduct['stockByStore'] as $quantity_bystore) {
                                $bystore_id = Helper::extractIDFromPersonalHref($quantity_bystore['meta']['href']);
                                if (in_array($bystore_id, $this->prod_sklads_ms)) {
                                    $quantity_bystores += $quantity_bystore['stock'];
                                    $reserve_bystores += $quantity_bystore['reserve'];
                                    $in_transit += $quantity_bystore['inTransit'];
                                }
                            }
                        }
                        $this->productsMS[$temp_prod['externalCode']]['CATALOG_SET']['QUANTITY'] = floatval($quantity_bystores) - floatval($reserve_bystores) + $in_transit;
                        $this->productsMS[$temp_prod['externalCode']]['CATALOG_SET']['QUANTITY_RESERVED'] = floatval($reserve_bystores);
                    }
                }
            }

            $mas_prices_temp = array_flip($this->mas_prices);
            foreach ($temp_prod['salePrices'] as $salePrice) {
                if (array_key_exists($salePrice['priceType']['id'], $mas_prices_temp)) {
                    $this->productsMS[$temp_prod['externalCode']]['PRICES'][$mas_prices_temp[$salePrice['priceType']['id']]]['price'] = $salePrice['value'] / 100;
                    $id_cur_tov = Helper::extractIDFromPersonalHref($salePrice['currency']['meta']['href']);
                    $this->productsMS[$temp_prod['externalCode']]['PRICES'][$mas_prices_temp[$salePrice['priceType']['id']]]['currency'] = $this->currencies[$id_cur_tov];
                }
            }

            if (!empty($this->listVatRates)) {
                if (empty($this->listVatRates[$temp_prod['vat'] ?? 0])) {
                    $this->listVatRates[$temp_prod['vat']] = (new Vat())->addNewVat($temp_prod['vat']);
                }
                $this->productsMS[$temp_prod['externalCode']]['CATALOG_SET']['VAT_ID'] = $this->listVatRates[$temp_prod['vat']];
            }

            if ($this->sync_store && !empty($this->prod_externals_ms)) {
                $this->productsMS[$temp_prod['externalCode']]['STORES_QUANTITY'] = $this->getQuantityByStores($temp_prod['meta']['href']);
            }

            /* Measures */
            if ($temp_prod['uom']['meta']['href']) {
                $isChangeMeasure = false;
                $arPresetJson = Configuration::getJson('bindsMeasures');
                if ($arPresetJson && !empty($arPresetJson)) {
                    $arHrefUom = explode('/', $temp_prod['uom']['meta']['href']);
                    $idMsUOM = $arHrefUom[count($arHrefUom) - 1];
                    $arExistBindsOption = array_values(array_filter($arPresetJson, function ($arBinds) use ($idMsUOM) {
                        return $idMsUOM == $arBinds['idMS'];
                    }));

                    if (!empty($arExistBindsOption)) {
                        $this->productsMS[$temp_prod['externalCode']]['CATALOG_SET']['MEASURE'] = $arExistBindsOption[0]['idSite'];
                        $isChangeMeasure = true;
                    }
                }

                if (!$isChangeMeasure) {
                    $dbDefaultMeasure = MeasureTable::getList([
                        'filter' => [
                            'IS_DEFAULT' => 'Y'
                        ],
                        'select' => [
                            'ID'
                        ]
                    ])->fetch();

                    $this->productsMS[$temp_prod['externalCode']]['CATALOG_SET']['MEASURE'] = $dbDefaultMeasure['ID'] > 0 ? $dbDefaultMeasure['ID'] : false;
                }
            } /* END Measures */
        }
    }

    private function ClearPictureFolder(): void
    {
        $files = glob(IMG_DIR . '*');
        foreach ($files as $file) {
            if (is_file($file))
                unlink($file);
        }
    }

    public function updateStocksByMSRows(array $rowsAssortment): void
    {
        $result = Collection::collect($rowsAssortment)->mapWithKeys(function ($msRowItem) {
            return [
                $msRowItem['externalCode'] => [
                    'QUANTITY' => $msRowItem['quantity'],
                    'QUANTITY_RESERVED' => $msRowItem['reserve']
                ]
            ];
        })->toArray();

        if (!empty(array_keys($result))) {
            $idIblocks = [
                $this->iblock_id
            ];
            if (!empty($this->offers_iblock_id)) {
                $idIblocks[] = $this->offers_iblock_id;
            }

            $dbProductTable = ProductTable::getList([
                'order' => [
                    "ID" => "DESC"
                ],
                'filter' => [
                    "=IBLOCK_ELEMENT.XML_ID" => array_keys($result),
                    "=IBLOCK_ELEMENT.IBLOCK_ID" => $idIblocks
                ],
                "select" => [
                    "ID", "IBLOCK_ELEMENT.XML_ID"
                ]
            ]);
            $ids_items = [];
            while ($ar_res = $dbProductTable->fetch()) {
                $this->productsSite[$ar_res['CATALOG_PRODUCT_IBLOCK_ELEMENT_XML_ID']] = ['ID' => $ar_res['ID']];

                if ($this->sync_quant) {
                    $updateResult = (new CatalogService())
                        ->updateQuantityByID(
                            $ar_res['ID'],
                            $result[$ar_res['CATALOG_PRODUCT_IBLOCK_ELEMENT_XML_ID']]['QUANTITY'],
                            $result[$ar_res['CATALOG_PRODUCT_IBLOCK_ELEMENT_XML_ID']]['QUANTITY_RESERVE']
                        );

                    if ($updateResult->isSuccess()) {
                        $this->productLogger->info(Loc::getMessage('LOG_PROD_UPDATED_QUANTITY' . $this->modificator_log, ["#ID#" => $ar_res['ID']]));
                    } else {
                        throw new Exception('Error update quantity by ID');
                    }

                    if ($this->id_active_prop == 'byquant' && isset($result[$ar_res['CATALOG_PRODUCT_IBLOCK_ELEMENT_XML_ID']]['QUANTITY'])) {
                        $ids_items[] = $ar_res['ID'];
                        if ($result[$ar_res['CATALOG_PRODUCT_IBLOCK_ELEMENT_XML_ID']]['QUANTITY'] > 0) {
                            IBlockService::activateProduct($ar_res['ID']);
                        } else {
                            IBlockService::deactivateProduct($ar_res['ID']);
                        }
                    }
                }
            }

            if (!empty($ids_items)) {
                $offers_db = CIBlockElement::GetList(
                    ['ID' => 'ASC'],
                    ['IBLOCK_ID' => $this->offers_iblock_id, 'ID' => $ids_items],
                    false,
                    false,
                    ['ID', 'IBLOCK_ID', 'NAME']
                );
                $ids_offer_items = [];
                while ($ar_offer = $offers_db->Fetch()) {
                    $ids_offer_items[] = $ar_offer['ID'];
                }
                $prods_db = CIBlockElement::GetList(
                    ['ID' => 'ASC'],
                    ['IBLOCK_ID' => $this->iblock_id, 'ID' => $ids_items],
                    false,
                    false,
                    ['ID', 'IBLOCK_ID', 'NAME']
                );
                $ids_prod_items = [];
                while ($ar_prod = $prods_db->Fetch()) {
                    $ids_prod_items[] = $ar_prod['ID'];
                }

                $res_prod_offers = CCatalogSKU::getProductList($ids_offer_items, $this->offers_iblock_id);
                $res_prod_offers = !empty($res_prod_offers) ? $res_prod_offers : [];

                $product_ids = array_unique(array_merge(array_column($res_prod_offers, 'ID'), $ids_prod_items));

                if (!empty($product_ids)) {
                    $res_offers = CCatalogSKU::getOffersList($product_ids, $this->iblock_id, [], ['ID', 'ACTIVE'], []);
                    foreach ($res_offers as $prod_id => $offers) {
                        $active = 'N';
                        foreach ($offers as $offer) {
                            if ($offer['ACTIVE'] == 'Y') {
                                $active = 'Y';
                                break;
                            }
                        }
                        if ($active == 'Y') {
                            IBlockService::activateProduct($prod_id);
                        } else {
                            IBlockService::deactivateProduct($prod_id);
                        }
                    }
                }
            }

            if ($this->sync_store) {
                $this->getLinesStoresSite();
                Synchronization::setLogger($this->productLogger);
                $this->stores = Synchronization::storesToSite();
                $arExceptionEntities = ['service'];
                foreach ($rowsAssortment as $position) {
                    if (!empty($this->productsSite[$position['externalCode']]) && !in_array($position['meta']['type'], $arExceptionEntities)) {
                        $prod_temp['STORES_QUANTITY'] = $this->getQuantityByStores($position['meta']['href'], $position['meta']['type']);
                        $this->setQuantityByStores($prod_temp, $this->productsSite[$position['externalCode']]['ID']);
                        $this->productLogger->info(Loc::getMessage('LOG_PROD_UPDATED_QUANTITY_SKLAD' . $this->modificator_log, ["#ID#" => $this->productsSite[$position['externalCode']]['ID']]));
                    }
                }
            }
        }
    }

    public function GetAssortmentByEnter($url_enter): void
    {
        $codeEntityFromURL = Helper::getCodeEntityFromHref($url_enter);

        /** @var HttpClient $entityHTTPClient */
        $entityHTTPClient = EntityFactory
            ::getEntity($codeEntityFromURL)
            ::createByDefaultConnection();

        $arEntity = $entityHTTPClient
            ->setFullPath($url_enter)
            ->setExpand("products,materials,positions")
            ->jsonGet()
            ->getResponse();

        $listEntitiesByCodes = [];
        if (isset($arEntity['products']) && !empty($arEntity['products']['rows'])) {
            foreach ($arEntity['products']['rows'] as $arProduct) {
                $listEntitiesByCodes[$arProduct['assortment']['meta']['type']][] = Helper::extractIDFromPersonalHref($arProduct['assortment']['meta']['href']);
            }
        }

        if (isset($arEntity['materials']) && !empty($arEntity['materials']['rows'])) {
            foreach ($arEntity['materials']['rows'] as $arProduct) {
                $listEntitiesByCodes[$arProduct['assortment']['meta']['type']][] = Helper::extractIDFromPersonalHref($arProduct['assortment']['meta']['href']);
            }
        }

        if (isset($arEntity['positions']) && !empty($arEntity['positions']['rows'])) {
            foreach ($arEntity['positions']['rows'] as $arProduct) {
                $listEntitiesByCodes[$arProduct['assortment']['meta']['type']][] = Helper::extractIDFromPersonalHref($arProduct['assortment']['meta']['href']);
            }
        }

        if (empty($listEntitiesByCodes)) {
            return;
        }

        $arIDsProductsToAssortmentFilter = [];
        foreach ($listEntitiesByCodes as $codeEntity => $arIDs) {
            switch ($codeEntity) {
                case 'variant':
                case 'product':
                    $arIDsProductsToAssortmentFilter = array_merge($arIDsProductsToAssortmentFilter, $arIDs);
                    break;
                case 'bundle':
                    $listChunksIDs = array_chunk($arIDs, 50);
                    foreach ($listChunksIDs as $chunkBundleIDs) {
                        $arIDsProductsToAssortmentFilter = array_merge(
                            $arIDsProductsToAssortmentFilter,
                            (new Bundles())->getComponentItemsByBundleIDs($chunkBundleIDs, ["product", "variant"])
                        );
                    }
                    break;
            }
        }

        if (!empty($arIDsProductsToAssortmentFilter)) {
            $listIDsChunks = array_chunk($arIDsProductsToAssortmentFilter, 100);
            foreach ($listIDsChunks as $idsChunk) {
                $msAssortmentClient = Assortment::createByDefaultConnection();
                $arFilter = [
                    'id' => array_unique($idsChunk)
                ];
                if (!empty($this->prod_sklads_ms)) {
                    $arFilter['stockStore'] = array_map(function ($storeID) {
                        return Store::createPersonalLinkByID($storeID);
                    }, $this->prod_sklads_ms);
                }
                $msAssortmentClient->setFilter($arFilter);
                $rowsAssortment = $msAssortmentClient
                    ->jsonGet()
                    ->getResponseField('rows');

                if (!empty($rowsAssortment)) {
                    $this->updateStocksByMSRows($rowsAssortment);
                }
            }
        }
    }

    private function getLinesStoresSite(): void
    {
        $ids = [];
        foreach ($this->productsSite as $prod_site) {
            $ids[] = $prod_site['ID'];
            if (!empty($prod_site['offers'])) {
                foreach ($prod_site['offers'] as $offer_id) {
                    $ids[] = $offer_id;
                }
            }
        }
        if (!empty($ids)) {
            $rsStore = CCatalogStoreProduct::GetList(['SORT' => 'ID'], ['PRODUCT_ID' => $ids], false, false, ['*']);
            while ($arStore = $rsStore->Fetch()) {
                $this->lines_by_stores_site[$arStore['PRODUCT_ID']][$arStore['STORE_ID']] = $arStore;
            }
        }
    }

    private function getQuantityByStores($productMS, $type = 'product'): array
    {
        $arFoundVariantStocks = Stock::createByDefaultConnection()
            ->setFilter([
                "stockMode" => "all",
                $type => $productMS
            ])
            ->jsonGet()
            ->getResponseField("rows");

        $res_quant = [];
        foreach ($arFoundVariantStocks as $row_store) {
            if ($type == $row_store['meta']['type']) {
                foreach ($row_store['stockByStore'] as $store_ms) {
                    $id = Helper::extractIDFromPersonalHref($store_ms['meta']['href']);
                    $res_quant[$this->stores[$id]['ID']] = floatval($store_ms['stock']) - floatval($store_ms['reserve']);
                }
            }
        }

        return $res_quant;
    }

    private function getAllSectionsOfProduct(): void
    {
        $listIDs = array_map(function ($item) {
            return $item['ID'];
        }, $this->productsSite);

        if (!empty($listIDs)) {
            $dbSections = CIBlockElement::GetElementGroups(
                $listIDs,
                true,
                [
                    "NAME",
                    "XML_ID",
                    "CODE",
                    "ID",
                    "IBLOCK_ELEMENT_ID"
                ]
            );
            $listBindsSections = [];
            while ($rs = $dbSections->Fetch()) {
                $listBindsSections[$rs['IBLOCK_ELEMENT_ID']][] = [
                    'XML_ID' => $rs['XML_ID'],
                    'ID' => $rs['ID']
                ];
            }

            foreach ($this->productsSite as &$product) {
                $product['SECTIONS'] = $listBindsSections[$product['ID']];
            }
        }
    }

    public function getProductsSite(): void
    {
        $this->productLogger->infoDetail(Loc::getMessage('DETAIL_LOG_GET_SITE_PRODUCTS'), [], [basename(__FILE__), __LINE__]);

        if (!empty($this->productsMS)) {

            $mas_props_file = [];
            $mas_pictures = [];
            if ($this->is_prev_pict) {
                $mas_pictures[] = 'PREVIEW_PICTURE';
            }
            if ($this->is_detail_pict) {
                $mas_pictures[] = 'DETAIL_PICTURE';
            }

            if (!empty($this->mas_prod_props)) {
                $properties = CIBlockProperty::GetList(["sort" => "asc", "name" => "asc"], ["ACTIVE" => "Y", "IBLOCK_ID" => $this->iblock_id, "PROPERTY_TYPE" => 'F']);
                while ($prop_fields = $properties->GetNext()) {
                    if (array_key_exists($prop_fields["ID"], $this->mas_prod_props)) {
                        $mas_props_file[] = "PROPERTY_" . $prop_fields["ID"];
                    }
                }
            }

            $arSelect = array_merge(
                [
                    'ID',
                    'IBLOCK_ID',
                    'EXTERNAL_ID',
                    'CODE',
                    'IBLOCK_SECTION_ID'
                ],
                $mas_props_file,
                $mas_pictures
            );

            $res_product = CIBlockElement::GetList([
                'SORT' => 'ASC'
            ], [
                "IBLOCK_ID" => $this->iblock_id,
                "EXTERNAL_ID" => array_keys($this->productsMS)
            ],
                false,
                false,
                $arSelect
            );
            while ($product = $res_product->GetNext()) {
                $this->productsSite[$product['EXTERNAL_ID']] = $product;
            }

            if (
                ($this->typeSynchronizationItems == 'extCodeAndUserFields') &&
                $this->siteSynchMainProp &&
                (count($this->productsMS) > count($this->productsSite))
            ) {
                if (!in_array("PROPERTY_" . $this->siteSynchMainProp, $arSelect)) {
                    $arSelect[] = "PROPERTY_" . $this->siteSynchMainProp;
                }

                $listUserFieldsValuesForSecondSearch = Collection::collect($this->productsMS)
                    ->map(function ($msItem) {
                        return $msItem[$this->msSynchMainProp];
                    })
                    ->filter(function ($fieldValue) {
                        return $fieldValue;
                    })
                    ->values()
                    ->toArray();

                if (!empty($listUserFieldsValuesForSecondSearch)) {
                    $res_product = CIBlockElement::GetList(
                        ['SORT' => 'ASC'],
                        [
                            "IBLOCK_ID" => $this->iblock_id,
                            "PROPERTY_" . $this->siteSynchMainProp => $listUserFieldsValuesForSecondSearch
                        ],
                        false,
                        false,
                        $arSelect
                    );

                    while ($product = $res_product->GetNext()) {
                        $this->productsSite[$product['EXTERNAL_ID']] = $product;
                        $this->productsSite[$product['EXTERNAL_ID']][$this->siteSynchMainProp] = $product["PROPERTY_" . $this->siteSynchMainProp . "_VALUE"];
                    }
                }
            }

            if (!empty(array_keys($this->productsSite))) {
                $iblocks = [$this->iblock_id];
                if (!empty($this->offers_iblock_id)) {
                    $iblocks[] = $this->offers_iblock_id;
                }

                $db_res_quant = CatalogProductModel::getList([
                    "order" => ["ID" => "DESC"],
                    "filter" => [
                        "ELEMENT_XML_ID" => array_keys($this->productsSite),
                        "ELEMENT_IBLOCK_ID" => $iblocks
                    ],
                    "select" => [
                        "ID",
                        "TYPE",
                        "QUANTITY",
                        "QUANTITY_RESERVED",
                        "ELEMENT_XML_ID" => "IBLOCK_ELEMENT.XML_ID",
                        "ELEMENT_IBLOCK_ID" => "IBLOCK_ELEMENT.IBLOCK_ID",
                    ]
                ]);

                if ($this->id_active_prop == 'byquant') {
                    while ($ar_res_quant = $db_res_quant->fetch()) {
                        if (!isset($this->productsMS[$ar_res_quant['ELEMENT_XML_ID']]['CATALOG_SET']['QUANTITY'])) {
                            $this->productsMS[$ar_res_quant['ELEMENT_XML_ID']]['CATALOG_SET']['QUANTITY'] = $ar_res_quant['QUANTITY'];
                            $this->productsMS[$ar_res_quant['ELEMENT_XML_ID']]['CATALOG_SET']['QUANTITY_RESERVED'] = $ar_res_quant['QUANTITY_RESERVED'];
                        }
                    }
                }
            }

            $this->getAllSectionsOfProduct();
            $this->CheckFiles();
            $this->getOffersSite();

            if ($this->sync_barcodes) {
                $this->getBarcodesSite();
            }

            if ($this->sync_store) {
                $this->getLinesStoresSite();
            }
        }
    }

    private function getBarcodesSite(): void
    {
        $ids_products = array_column($this->productsSite, 'ID');
        $ids_offers = [];
        foreach ($this->productsSite as $product) {
            foreach ($product['offers'] as $id_offer) {
                $ids_offers[] = $id_offer;
            }
        }

        $all_ids = array_merge($ids_products, $ids_offers);

        $dbBarCode = CCatalogStoreBarCode::getList([], ["PRODUCT_ID" => $all_ids]);
        $barcodes = [];
        while ($arBarCode = $dbBarCode->GetNext()) {
            $barcodes[$arBarCode['PRODUCT_ID']][] = $arBarCode;
        }

        foreach ($this->productsSite as $xml => $productSite) {
            if (array_key_exists($productSite['ID'], $barcodes)) {
                $this->productsSite[$xml]['SITE_BARCODES'] = $barcodes[$productSite['ID']];
            }
            foreach ($productSite['offers_all_data'] as $xml_offer => $offer) {
                if (array_key_exists($offer['ID'], $barcodes)) {
                    $this->productsSite[$xml]['offers_all_data'][$xml_offer]['SITE_BARCODES'] = $barcodes[$offer['ID']];
                }
            }
        }
    }

    private function CheckFiles(): void
    {
        $this->productLogger->infoDetail(Loc::getMessage('DETAIL_LOG_BEGIN_FILE_CHECK'), [], [basename(__FILE__), __LINE__]);

        foreach ($this->productsSite as $external_prod => $prod_site) {
            $msPreviewPicture = $this->productsMS[$external_prod]['FIELDS_SET']['PREVIEW_PICTURE'];
            $msDetailPicture = $this->productsMS[$external_prod]['FIELDS_SET']['DETAIL_PICTURE'];

            if (!empty($msPreviewPicture) && !empty($msPreviewPicture['tmp_name'])) {
                if (md5_file($_SERVER["DOCUMENT_ROOT"] . CFile::GetPath($prod_site['PREVIEW_PICTURE'])) == md5_file($msPreviewPicture['tmp_name'])) {
                    unset($this->productsMS[$external_prod]['FIELDS_SET']['PREVIEW_PICTURE']);
                }
            }

            if (!empty($msDetailPicture) && !empty($msDetailPicture['tmp_name'])) {
                if (md5_file($_SERVER["DOCUMENT_ROOT"] . CFile::GetPath($prod_site['DETAIL_PICTURE'])) == md5_file($msDetailPicture['tmp_name'])) {
                    unset($this->productsMS[$external_prod]['FIELDS_SET']['DETAIL_PICTURE']);
                }
            }

            foreach ($this->mas_prod_props as $id_prop_site => $id_prop_ms) {
                if (!empty($prod_site['PROPERTY_' . $id_prop_site . '_VALUE'])) {
                    $res_search = array_search($id_prop_ms, array_column($this->productsMS[$external_prod]['attributes'], 'id'));
                    if (false !== $res_search) {
                        if (md5_file($_SERVER["DOCUMENT_ROOT"] . CFile::GetPath($prod_site['PROPERTY_' . $id_prop_site . '_VALUE'])) == md5_file($this->productsMS[$external_prod]['attributes'][$res_search]['value']['VALUE']['tmp_name'])) {
                            unset($this->productsMS[$external_prod]['attributes'][$res_search]);
                        }
                    }
                }
            }

            if (!empty($this->prop_id_mass_img)) {
                $res = CIBlockElement::GetProperty($this->iblock_id, $prod_site['ID'], ["sort" => "asc"], ["ID" => $this->prop_id_mass_img]);
                $must_upd_picts = false;
                $key_num = 0;
                while ($ob = $res->GetNext()) {
                    if (!empty($ob['VALUE']) &&
                        !empty($this->productsMS[$external_prod]['SET_PICTURES'][$this->prop_id_mass_img][$key_num]['VALUE']['tmp_name'])
                    ) {
                        if (md5_file($_SERVER['DOCUMENT_ROOT'] . CFile::GetPath($ob['VALUE'])) != md5_file($this->productsMS[$external_prod]['SET_PICTURES'][$this->prop_id_mass_img][$key_num]['VALUE']['tmp_name'])) {
                            $must_upd_picts = true;
                            break;
                        }
                        $key_num++;
                    } elseif (empty($this->productsMS[$external_prod]['SET_PICTURES'][$this->prop_id_mass_img][$key_num]['VALUE']['tmp_name'])) {
                        $must_upd_picts = false;
                    } else {
                        $must_upd_picts = true;
                    }
                }

                if (!empty($this->productsMS[$external_prod]['SET_PICTURES'][$this->prop_id_mass_img][$key_num++])) {
                    $must_upd_picts = true;
                }

                if (!$must_upd_picts) {
                    unset($this->productsMS[$external_prod]['SET_PICTURES']);
                }
            }

            foreach ($prod_site['offers_all_data'] as $offer_site) {
                $modification_ms = $this->productsMS[$external_prod]['modifications'][$offer_site['EXTERNAL_ID']];

                if (!empty($modification_ms)) {
                    if (!empty($offer_site['PREVIEW_PICTURE']) && isset($modification_ms['FIELDS_SET']['PREVIEW_PICTURE']['tmp_name'])) {
                        if (md5_file($_SERVER["DOCUMENT_ROOT"] . CFile::GetPath($offer_site['PREVIEW_PICTURE'])) == md5_file($modification_ms['FIELDS_SET']['PREVIEW_PICTURE']['tmp_name'])) {
                            unset($this->productsMS[$external_prod]['modifications'][$offer_site['EXTERNAL_ID']]['FIELDS_SET']['PREVIEW_PICTURE']);
                        }
                    }

                    if (!empty($offer_site['DETAIL_PICTURE']) && isset($modification_ms['FIELDS_SET']['DETAIL_PICTURE']['tmp_name'])) {
                        if (md5_file($_SERVER["DOCUMENT_ROOT"] . CFile::GetPath($offer_site['DETAIL_PICTURE'])) == md5_file($modification_ms['FIELDS_SET']['DETAIL_PICTURE']['tmp_name'])) {
                            unset($this->productsMS[$external_prod]['modifications'][$offer_site['EXTERNAL_ID']]['FIELDS_SET']['DETAIL_PICTURE']);
                        }
                    }

                    if (!empty($this->prop_id_mass_img_offer)) {
                        if (!empty($modification_ms['SET_PICTURES'][$this->prop_id_mass_img_offer])) {
                            $res = CIBlockElement::GetProperty($this->offers_iblock_id, $offer_site['ID'], ["sort" => "asc"], ["ID" => $this->prop_id_mass_img_offer]);
                            $must_upd_picts = false;
                            $key_num = 0;
                            while ($ob = $res->GetNext()) {
                                if (!empty($ob['VALUE'])) {
                                    if (md5_file($_SERVER['DOCUMENT_ROOT'] . CFile::GetPath($ob['VALUE'])) != md5_file($modification_ms['SET_PICTURES'][$this->prop_id_mass_img_offer][$key_num]['VALUE']['tmp_name'])) {
                                        $must_upd_picts = true;
                                        break;
                                    }
                                    $key_num++;
                                } else {
                                    $must_upd_picts = true;
                                }
                            }

                            if (!empty($modification_ms['SET_PICTURES'][$this->prop_id_mass_img_offer][$key_num++])) {
                                $must_upd_picts = true;
                            }

                            if (!$must_upd_picts) {
                                unset($this->productsMS[$external_prod]['modifications'][$offer_site['EXTERNAL_ID']]['SET_PICTURES']);
                            }
                        } else {
                            unset($this->productsMS[$external_prod]['modifications'][$offer_site['EXTERNAL_ID']]['SET_PICTURES']);
                        }
                    }
                }
            }
        }
    }

    private function getOffersSite(): void
    {
        $temp_prod_ids = [];
        foreach ($this->productsSite as $prod) {
            $temp_prod_ids[] = $prod['ID'];
        }
        $mas_pictures = [];
        if ($this->is_prev_pict) {
            $mas_pictures[] = 'PREVIEW_PICTURE';
        }
        if ($this->is_detail_pict) {
            $mas_pictures[] = 'DETAIL_PICTURE';
        }
        $arSelect = array_merge(["ID", "EXTERNAL_ID", "PREVIEW_PICTURE", "QUANTITY", "QUANTITY_RESERVED"], $mas_pictures);

        $res_offers = CCatalogSKU::getOffersList($temp_prod_ids, $this->iblock_id, [], $arSelect, []);

        foreach ($this->productsSite as &$product) {
            if (!empty($res_offers[$product['ID']])) {
                $mas_offers_by_product = $res_offers[$product['ID']];
                foreach ($mas_offers_by_product as $offer) {
                    $product['offers'][$offer['EXTERNAL_ID']] = $offer['ID'];
                    $product['offers_all_data'][$offer['EXTERNAL_ID']] = $offer;
                }
            }
        }
    }

    public function getModificationsMS(): void
    {
        $this->productLogger->infoDetail(Loc::getMessage('DETAIL_LOG_BEFORE_COLLECT_MODIFICATIONS'), [], [basename(__FILE__), __LINE__]);

        foreach ($this->productsMS as &$productMS) {
            if (empty($productMS['id']) || empty($productMS['variantsCount'])) {
                continue;
            }

            $arFoundModificationsByFilter = Variant::createByDefaultConnection()
                ->setLimit(1000)
                ->setFilter([
                    "productid" => $productMS['id'],
                    "archived" => [
                        "false", "true"
                    ]
                ])
                ->jsonGet()
                ->getResponseField("rows");

            foreach ($arFoundModificationsByFilter as $modification) {

                $productMS['modifications'][$modification['externalCode']]['FIELDS_SET']['NAME'] = $this->dubl_name_offer ? Helper::checkAndCorrectEncoding($modification['name']) : $productMS['FIELDS_SET']['NAME'];
                $productMS['modifications'][$modification['externalCode']]['FIELDS_SET']['EXTERNAL_ID'] = $modification['externalCode'];
                $productMS['modifications'][$modification['externalCode']]['barcodes'] = $this->getFilteredBarcodes($modification['barcodes']);
                $productMS['modifications'][$modification['externalCode']]['all_barcodes'] = $this->getAllBarcodes($modification['barcodes']);
                $productMS['modifications'][$modification['externalCode']]['href'] = $modification['meta']['href'];

                foreach ($modification['characteristics'] as $mod) {
                    if (array_key_exists($mod['id'], $this->offers_props_site)) {
                        $productMS['modifications'][$modification['externalCode']]['characteristics'][] = ['id' => $mod['id'], 'value' => Helper::checkAndCorrectEncoding($mod['value'])];
                    }
                }

                if ($this->is_prev_pict || $this->is_detail_pict) {
                    if ($modification['images']['meta']['size'] > 0) {

                        $arVariantImages = Variant::createByDefaultConnection()
                            ->setFullPath($modification['images']['meta']['href'])
                            ->jsonGet()
                            ->getResponseField("rows");

                        $firstVariantImage = Collection::collect($arVariantImages)->first();

                        $mass_img = $this->msEmitter->downloadAndGetImage($firstVariantImage ? $firstVariantImage['meta']['downloadHref'] : "");

                        if (!empty($this->prop_id_mass_img_offer)) {

                            if (!$this->prop_id_mass_img_offer_first_pict) {
                                $arVariantImages = Collection::collect($arVariantImages)
                                    ->filter(fn ($image, $key) => $key > 0)
                                    ->toArray();
                            }

                            $mass_prop_img = [$this->prop_id_mass_img_offer => []];
                            foreach ($arVariantImages as $temp_img_ms) {
                                $temp_img_gen = $this->msEmitter->downloadAndGetImage($temp_img_ms['meta']['downloadHref']);
                                if ($temp_img_gen != false && substr($temp_img_gen['name'], -1) != '.') {
                                    $mass_prop_img[$this->prop_id_mass_img_offer][] = ["VALUE" => $temp_img_gen, "DESCRIPTION" => $temp_img_gen['name']];
                                    $productMS['modifications'][$modification['externalCode']]['del_imgs'][] = IMG_DIR . $temp_img_gen['name'];
                                }
                            }
                        }

                        if (!empty($mass_prop_img)) {
                            $productMS['modifications'][$modification['externalCode']]['SET_PICTURES'] = $mass_prop_img;
                        }

                        if ($mass_img != false && substr($mass_img['name'], -1) != '.') {
                            if ($this->is_prev_pict) {
                                $productMS['modifications'][$modification['externalCode']]['FIELDS_SET']['PREVIEW_PICTURE'] = $mass_img;
                            }
                            if ($this->is_detail_pict) {
                                $productMS['modifications'][$modification['externalCode']]['FIELDS_SET']['DETAIL_PICTURE'] = $mass_img;
                            }
                        } else {
                            $res_el_temp = CIBlockElement::GetList([], ["IBLOCK_ID" => $this->offers_iblock_id, "XML_ID" => $modification['externalCode']], false, ["nPageSize" => 1], ["ID"]);
                            $id_err_el = "";
                            if ($ob = $res_el_temp->GetNext()) {
                                $id_err_el = "ID - " . $ob['ID'] . ' ';
                            }
                            $this->productLogger->info(Loc::getMessage("LOG_ERROR_RAZSH") . $id_err_el);
                        }
                        if (!empty($mass_img['name'])) {
                            $productMS['modifications'][$modification['externalCode']]['del_img'] = IMG_DIR . $mass_img['name'];
                        }
                    } else {
                        if ($this->is_prev_pict) {
                            $productMS['modifications'][$modification['externalCode']]['FIELDS_SET']['PREVIEW_PICTURE'] = ['del' => 'Y'];
                        }
                        if ($this->is_detail_pict) {
                            $productMS['modifications'][$modification['externalCode']]['FIELDS_SET']['DETAIL_PICTURE'] = ['del' => 'Y'];
                        }
                    }
                }

                if (!empty($productMS['CATALOG_SET']['MEASURE'])) {
                    $productMS['modifications'][$modification['externalCode']]['CATALOG_SET']['MEASURE'] = $productMS['CATALOG_SET']['MEASURE'];
                }

                $arVariantAssortments = Assortment::createByDefaultConnection()
                    ->setFilter([
                        "id" => $modification['id']
                    ])
                    ->jsonGet()
                    ->getResponseField("rows");

                $variantAssortment = Collection::collect($arVariantAssortments)->first();

                if ($this->sync_quant) {
                    if (empty($this->prod_sklads_ms)) {
                        if (!empty($variantAssortment)) {
                            $productMS['modifications'][$modification['externalCode']]['CATALOG_SET']['QUANTITY'] = $variantAssortment['quantity'];
                            $productMS['modifications'][$modification['externalCode']]['CATALOG_SET']['QUANTITY_RESERVED'] = $variantAssortment['reserve'];
                        }
                    } else {
                        $arFoundStockVariant = Stock::createByDefaultConnection()
                            ->setGroupBy("variant")
                            ->setFilter([
                                "stockMode" => "all",
                                "variant" => $modification['meta']['href']
                            ])
                            ->jsonGet()
                            ->getResponseField("rows");

                        if (!empty($arFoundStockVariant)) {
                            $arMSStockVariant = Collection::collect($arFoundStockVariant)->first();
                            $quantity_bystores = 0;
                            $reserve_bystores = 0;
                            $in_transit = 0;
                            if (!empty($arMSStockVariant['stockByStore'])) {
                                foreach ($arMSStockVariant['stockByStore'] as $quantity_bystore) {
                                    $bystore_id = Helper::extractIDFromPersonalHref($quantity_bystore['meta']['href']);
                                    if (in_array($bystore_id, $this->prod_sklads_ms)) {
                                        $quantity_bystores += $quantity_bystore['stock'];
                                        $reserve_bystores += $quantity_bystore['reserve'];
                                        $in_transit += $quantity_bystore['inTransit'];
                                    }
                                }
                            }
                            $productMS['modifications'][$modification['externalCode']]['CATALOG_SET']['QUANTITY'] = $quantity_bystores - $reserve_bystores + $in_transit;
                            $productMS['modifications'][$modification['externalCode']]['CATALOG_SET']['QUANTITY_RESERVED'] = $reserve_bystores;
                        }
                    }
                } else if ($this->id_active_prop == 'byquant') {
                    $productMS['modifications'][$modification['externalCode']]['CATALOG_SET']['QUANTITY'] = $this->productsSite[$productMS['EXTERNAL_ID']]['offers_all_data'][$modification['externalCode']]['QUANTITY'];
                    $productMS['modifications'][$modification['externalCode']]['CATALOG_SET']['QUANTITY_RESERVED'] = $this->productsSite[$productMS['EXTERNAL_ID']]['offers_all_data'][$modification['externalCode']]['QUANTITY_RESERVED'];
                }

                $mas_prices_temp = array_flip($this->mas_prices);
                foreach ($variantAssortment['salePrices'] as $salePrice) {
                    if (array_key_exists($salePrice['priceType']['id'], $mas_prices_temp)) {
                        if ($salePrice['value']) {
                            $productMS['modifications'][$modification['externalCode']]['PRICES'][$mas_prices_temp[$salePrice['priceType']['id']]]['price'] = $salePrice['value'] / 100;
                        } else {
                            $productMS['modifications'][$modification['externalCode']]['PRICES'][$mas_prices_temp[$salePrice['priceType']['id']]]['price'] = $productMS['PRICES'][$mas_prices_temp[$salePrice['priceType']['id']]]["price"];
                        }
                        $id_cur_tov = Helper::extractIDFromPersonalHref($salePrice['currency']['meta']['href']);
                        $productMS['modifications'][$modification['externalCode']]['PRICES'][$mas_prices_temp[$salePrice['priceType']['id']]]['currency'] = $this->currencies[$id_cur_tov];
                    }
                }

                if (!empty($this->listVatRates) && !empty($this->dubl_nds_flag)) {
                    $productMS['modifications'][$modification['externalCode']]['CATALOG_SET']['VAT_ID'] = $productMS['CATALOG_SET']['VAT_ID'];
                }

                if ($this->sync_store) {
                    $productMS['modifications'][$modification['externalCode']]['id'] = $modification['id'];
                    $productMS['modifications'][$modification['externalCode']]['STORES_QUANTITY'] = $this->getQuantityByStores($modification['meta']['href'], 'variant');
                }

                $productMS['modifications'][$modification['externalCode']]['FIELDS_SET']['ACTIVE'] = $modification['archived'] ? 'N' : 'Y';
            }
        }
    }

    private function getOfferandProdProps(): void
    {
        $result_for_offers = [];
        $result_for_products = [];

        $properties = PropertyTable::getList([
            'filter' => [
                "IBLOCK_ID" => [$this->offers_iblock_id, $this->iblock_id],
                "PROPERTY_TYPE" => ['L', 'S', 'E', 'F', 'N']
            ]
        ])->fetchAll();

        $arProductAttributes = Product::createByDefaultConnection()
            ->getAttributes()
            ->getResponseField("rows");

        $res_props_ms = Collection::collect($arProductAttributes)
            ->mapWithKeys(fn ($msAttribute) => [
                $msAttribute['id'] => $msAttribute['type']
            ])
            ->toArray();

        foreach ($properties as $prop_fields) {
            if (array_key_exists($prop_fields["ID"], $this->mas_offer_prop_codes) || array_key_exists($prop_fields["ID"], $this->mas_prod_props)) {
                if ($prop_fields['IBLOCK_ID'] == $this->offers_iblock_id) {
                    $id_prop_ms = $this->mas_offer_prop_codes[$prop_fields["ID"]];
                    $result_for_offers[$id_prop_ms]['ID'] = $prop_fields["ID"];
                    $result_for_offers[$id_prop_ms]['TYPE'] = $prop_fields["PROPERTY_TYPE"];
                    if ($prop_fields["PROPERTY_TYPE"] == 'S' && !empty($prop_fields['USER_TYPE_SETTINGS_LIST']['TABLE_NAME'])) {
                        $result_for_offers[$id_prop_ms]['TYPE'] = 'A';
                    }
                } else {
                    $id_prop_ms = $this->mas_prod_props[$prop_fields["ID"]];
                    $result_for_products[$id_prop_ms]['ID'] = $prop_fields["ID"];
                    $result_for_products[$id_prop_ms]['TYPE_MS'] = $res_props_ms[$id_prop_ms];
                    $result_for_products[$id_prop_ms]['TYPE'] = $prop_fields["PROPERTY_TYPE"];
                    if ($prop_fields["PROPERTY_TYPE"] == 'S' && !empty($prop_fields['USER_TYPE_SETTINGS_LIST']['TABLE_NAME'])) {
                        $result_for_products[$id_prop_ms]['TYPE'] = 'A';
                    }
                }
                if ($prop_fields["PROPERTY_TYPE"] == 'L') {
                    $res_variants = CIBlockPropertyEnum::GetList(['SORT' => 'ASC'], ["IBLOCK_ID" => $prop_fields['IBLOCK_ID'], "CODE" => $prop_fields["CODE"]]);
                    while ($variant = $res_variants->GetNext()) {
                        if ($prop_fields['IBLOCK_ID'] == $this->offers_iblock_id) {
                            $result_for_offers[$id_prop_ms]['VARIANTS'][htmlspecialchars_decode($variant['VALUE'])] = $variant['ID'];
                        } else {
                            $result_for_products[$id_prop_ms]['VARIANTS'][htmlspecialchars_decode($variant['VALUE'])] = $variant['ID'];
                        }
                    }
                } else if ($prop_fields["PROPERTY_TYPE"] == 'S' && !empty($prop_fields['USER_TYPE_SETTINGS_LIST']['TABLE_NAME'])) {
                    $arUserTypeSettingsListEntities = HL\HighloadBlockTable::getList([
                        'filter' => [
                            'TABLE_NAME' => $prop_fields["USER_TYPE_SETTINGS_LIST"]["TABLE_NAME"]
                        ]
                    ])->fetchAll();
                    $hldata = array_pop($arUserTypeSettingsListEntities);
                    if ($hldata != NULL) {
                        $entityClass = HL\HighloadBlockTable::compileEntity($hldata)->getDataClass();
                        $res_variants_spr = $entityClass::getList([
                            'select' => ['*'],
                            'order' => ['ID' => 'ASC'],
                            'filter' => []
                        ])->fetchAll();

                        if ($prop_fields['IBLOCK_ID'] == $this->offers_iblock_id) {
                            $result_for_offers[$id_prop_ms]["SOURCE"] = $prop_fields['USER_TYPE_SETTINGS_LIST']['TABLE_NAME'];
                        } else {
                            $result_for_products[$id_prop_ms]["SOURCE"] = $prop_fields['USER_TYPE_SETTINGS_LIST']['TABLE_NAME'];
                        }

                        foreach ($res_variants_spr as $res_var) {
                            if (!empty($res_var['UF_XML_ID'])) {
                                if ($prop_fields['IBLOCK_ID'] == $this->offers_iblock_id) {
                                    $result_for_offers[$id_prop_ms]['VARIANTS'][htmlspecialchars_decode($res_var['UF_XML_ID'])] = htmlspecialchars_decode($res_var['UF_XML_ID']);
                                } else {
                                    $result_for_products[$id_prop_ms]['VARIANTS'][htmlspecialchars_decode($res_var['UF_XML_ID'])] = htmlspecialchars_decode($res_var['UF_XML_ID']);
                                }
                            }
                        }
                    } else {
                        unset($this->mas_prod_props[$prop_fields["ID"]]);
                    }
                } else if ($prop_fields["PROPERTY_TYPE"] == 'E') {
                    if ($prop_fields['IBLOCK_ID'] == $this->offers_iblock_id) {
                        $result_for_offers[$id_prop_ms]['SOURCE'] = $prop_fields['LINK_IBLOCK_ID'];
                    } else {
                        $result_for_products[$id_prop_ms]['SOURCE'] = $prop_fields['LINK_IBLOCK_ID'];
                    }

                    $res = CIBlockElement::GetList(
                        ["SORT" => "ASC"],
                        ["IBLOCK_ID" => IntVal($prop_fields['LINK_IBLOCK_ID'])],
                        false,
                        false,
                        ["ID", "NAME"]
                    );
                    while ($el_temp = $res->GetNext()) {
                        if ($prop_fields['IBLOCK_ID'] == $this->offers_iblock_id) {
                            $result_for_offers[$id_prop_ms]['VARIANTS'][htmlspecialchars_decode($el_temp['NAME'])] = $el_temp['ID'];
                        } else {
                            $result_for_products[$id_prop_ms]['VARIANTS'][htmlspecialchars_decode($el_temp['NAME'])] = $el_temp['ID'];
                        }
                    }
                }
            }
        }

        $this->offers_props_site = $result_for_offers;
        $this->products_props_site = $result_for_products;
    }

    private function setQuantityByStores($productMS, $id_product): void
    {
        foreach ($productMS['STORES_QUANTITY'] as $id_store => $quant) {
            if (
                array_key_exists($id_product, $this->lines_by_stores_site) &&
                isset($this->lines_by_stores_site[$id_product]) &&
                is_array($this->lines_by_stores_site[$id_product]) &&
                array_key_exists($id_store, $this->lines_by_stores_site[$id_product])
            ) {
                CCatalogStoreProduct::Update($this->lines_by_stores_site[$id_product][$id_store]['ID'], ['PRODUCT_ID' => $id_product, 'STORE_ID' => $id_store, 'AMOUNT' => $quant]);
            } else {
                CCatalogStoreProduct::Add(['PRODUCT_ID' => $id_product, 'STORE_ID' => $id_store, 'AMOUNT' => $quant]);
            }
        }
    }

    public function getListAllSectionsMS(): array
    {
        return ProductFolder::createByDefaultConnection()
            ->setLimit($this->stepUploadFolders)
            ->getAllEntities();
    }

    public function synkFolders($step_folder)
    {
        $step_limit = 500;
        $skip = $step_limit * $step_folder;
        $num_added_razd = 0;
        $num_upd_razd = 0;

        foreach ($this->folders as $key_level => $level) {
            foreach ($level as $external => $folder) {

                $skip--;
                if ($skip < 0) {

                    $elSection = new CIBlockSection();
                    $fields = $folder['FIELDS'];
                    if (!empty($folder['parentExternal'])) {
                        $fields = array_merge($fields, ['IBLOCK_SECTION_ID' => $this->folders[$key_level - 1][$folder['parentExternal']]['ID'], 'ACTIVE' => 'Y']);
                    } else {
                        $fields = array_merge($fields, ['IBLOCK_SECTION_ID' => '', 'ACTIVE' => 'Y']);
                    }
                    if (!empty($folder['ID'])) {
                        unset($fields['CODE']);
                        if (!$this->msSyncCatalogSettings->isChangeActiveSections()) {
                            unset($fields['ACTIVE']);
                        }

                        if ($elSection->Update($folder['ID'], $fields, false, false)) {
                            $num_upd_razd++;
                        } else {
                            $this->sectionLogger->info(Loc::getMessage('LOG_ERROR_RAZD_UPDATE') . $elSection->LAST_ERROR . ' ID - ' . $folder['ID']);
                        }
                    } else {
                        if ($id_section = $elSection->Add($fields, false, false)) {
                            $this->folders[$key_level][$external]['ID'] = $id_section;
                            $this->sectionLogger->info(Loc::getMessage('LOG_PROD_DOB_RAZD') . $id_section);
                            $num_added_razd++;
                        } else {
                            $fields['CODE'] .= Random::getString(3, true);
                            if ($id_section = $elSection->Add($fields, false, false)) {
                                $this->folders[$key_level][$external]['ID'] = $id_section;
                                $num_added_razd++;
                            } else {
                                $name_razd = '';
                                if (!empty($fields['NAME'])) {
                                    $name_razd = ' (' . $fields['NAME'] . ')';
                                }
                                throw new Exception(Loc::getMessage('LOG_ERROR_RAZD_ADD') . $elSection->LAST_ERROR . $name_razd);
                            }
                        }
                    }

                    $step_limit--;
                    if ($step_limit <= 0) {
                        break 2;
                    }
                }
            }
        }

        $this->sectionLogger->info(Loc::getMessage('LOG_PROD_OBNOVLENO') . $num_upd_razd . Loc::getMessage('LOG_PROD_RAZDELOV'));
        $this->sectionLogger->info(Loc::getMessage('LOG_PROD_CREATE') . $num_added_razd . Loc::getMessage('LOG_PROD_RAZDELOV'));

        CIBlockSection::Resort($this->iblock_id);

        return $step_limit == 0 ? 3 : 2;
    }

    private function findParentSection($href)
    {
        foreach ($this->folders as $level) {
            foreach ($level as $folder) {
                if ($href == $folder['href']) {
                    return $folder['ID'];
                }
            }
        }

        return false;
    }

    private function createElement($fields, $check_error = true, $type_el = 'product')
    {
        $obNewElement = new CIBlockElement();

        $is_webhook = !empty($_GET['requestId']) ? ' by webhook' : '';

        $this->productLogger->infoDetail("obNewElement->Add (" . $type_el . ")" . $is_webhook, [], [basename(__FILE__), __LINE__]);

        $handlers = EventManager::getInstance()->findEventHandlers(Helper::MODULE_ID, "OnBeforeAprixCreateElementinSite");
        foreach ($handlers as $event) {
            ExecuteModuleEventEx($event, ["CREATE", &$fields]);
        }

        $res = $obNewElement->Add($fields);
        if ($res == false && $check_error) {
            $type_error = '';
            if ($type_el == 'product') {
                $type_error = Loc::getMessage('LOG_ERROR_PROD_CREATE');
            } else if ($type_el == 'offer') {
                $type_error = Loc::getMessage('LOG_ERROR_OFFER_CREATE');
            }

            $name = !empty($fields['NAME']) ? ' (' . $fields['NAME'] . ')' : "";

            throw new Exception($type_error . $obNewElement->LAST_ERROR . $name);
        }

        (new ExternalCodeCache())->setLinkByXmlIDRow($fields['EXTERNAL_ID'], $this->productsMS[$fields['EXTERNAL_ID']]['href'], $type_el);

        return $res;
    }

    private function createPropVariant($prop, $value)
    {
        if ($prop['TYPE'] == 'A') {
            $arListHLEntities = HL\HighloadBlockTable::getList(['filter' => ['TABLE_NAME' => $prop["SOURCE"]]])->fetchAll();
            $hldata = array_pop($arListHLEntities);

            $entityClass = HL\HighloadBlockTable::compileEntity($hldata)->getDataClass();
            $entityClass::add([
                'UF_XML_ID' => $value,
                'UF_NAME' => $value
            ]);

            return $value;
        }

        if ($prop['TYPE'] == 'E') {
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

        $ibpenum = new CIBlockPropertyEnum();

        return $ibpenum->Add([
            'PROPERTY_ID' => $prop['ID'],
            'VALUE' => $value
        ]);
    }

    private function generateMassProps($characteristics, $prop_for)
    {
        if ($prop_for == 'offer') {
            $props_site = &$this->offers_props_site;
        } else if ($prop_for == 'product') {
            $props_site = &$this->products_props_site;
        }

        $props = [];
        if (is_array($characteristics) || is_object($characteristics)) {
            foreach ($characteristics as $charact) {

                if (strpos(strval($charact['value']), '####') !== false) {
                    continue;
                }

                $id_prop_ms = $charact['id'];


                if (in_array($props_site[$id_prop_ms]['TYPE'], ['L', 'A', 'E'])) {
                    if (!empty($props_site[$id_prop_ms]['VARIANTS'][$charact['value']])) {
                        $props[$props_site[$id_prop_ms]['ID']] = $props_site[$id_prop_ms]['VARIANTS'][$charact['value']];
                    } else if ($props_site[$id_prop_ms]['TYPE_MS'] == 'boolean' && !empty($props_site[$id_prop_ms]['VARIANTS'])) {

                        if ($charact['value']) {
                            foreach ($props_site[$id_prop_ms]['VARIANTS'] as $variant) {
                                $props[$props_site[$id_prop_ms]['ID']] = $variant;
                                break;
                            }
                        } else {
                            $props[$props_site[$id_prop_ms]['ID']] = '';
                        }
                    } else {
                        $cerated_prop_id = $this->createPropVariant($props_site[$id_prop_ms], $charact['value']);
                        if ($cerated_prop_id) {
                            $source = $props_site[$id_prop_ms]['SOURCE'];
                            $must_set_variant = array_filter($props_site, function ($prop_site) use ($source) {
                                return $source == $prop_site['SOURCE'];
                            });
                            foreach ($must_set_variant as $key => $value) {
                                if (empty($props_site[$key]['VARIANTS'][$charact['value']])) {
                                    $props_site[$key]['VARIANTS'][$charact['value']] = $cerated_prop_id;
                                }
                            }

                            $props[$props_site[$id_prop_ms]['ID']] = $props_site[$id_prop_ms]['VARIANTS'][$charact['value']];
                        }
                    }
                } else if (in_array($props_site[$id_prop_ms]['TYPE'], ['S', 'F', 'N'])) {
                    $props[$props_site[$id_prop_ms]['ID']] = $charact['value'];
                }
            }
        }

        if ($this->set_empty_props) {
            foreach ($props_site as $mass_prop) {
                if (!array_key_exists($mass_prop['ID'], $props)) {
                    $props[$mass_prop['ID']] = '';
                }
            }
        }

        return $props;
    }

    private function getAllBarcodes($barcodes)
    {
        return !empty($barcodes) ? $barcodes : [];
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

    private function setBarCodes($prod_xml, $offer_xml = ""): void
    {
        if (empty($offer_xml)) {
            $product_site = $this->productsSite[$prod_xml];
            $product_ms = $this->productsMS[$prod_xml];
        } else {
            $product_site = $this->productsSite[$prod_xml]['offers_all_data'][$offer_xml];
            $product_ms = $this->productsMS[$prod_xml]['modifications'][$offer_xml];
        }

        foreach ($product_site['SITE_BARCODES'] as $barcode) {
            if (!in_array($barcode['BARCODE'], $product_ms['barcodes'])) {
                CCatalogStoreBarCode::delete($barcode['ID']);
            }
        }

        foreach ($product_ms['barcodes'] as $barcode_ms) {
            if (!empty($product_site['SITE_BARCODES'])) {
                $barcodes_site = array_column($product_site['SITE_BARCODES'], 'BARCODE');
                if (in_array($barcode_ms, $barcodes_site)) {
                    continue;
                }
            }

            CCatalogStoreBarCode::Add(["PRODUCT_ID" => $product_site["ID"], "BARCODE" => $barcode_ms]);
        }
    }

    private function addBarcodesArProps(&$propsForUpdate, $listBarcodes, $entity): void
    {
        $typeBarcodesSynch = ($entity == 'products' ? $this->typeBindsBarcodesProduct : $this->typeBindsBarcodesSKU);
        $bindsBarcodesSynch = ($entity == 'products' ? $this->bindsBarcodesProduct : $this->bindsBarcodesSKU);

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

    private function updateProduct($arProductSiteID, $productMS)
    {
        $ret_result = true;

        $el = new CIBlockElement();

        $props_for_product = $this->generateMassProps($productMS['attributes'], 'product');
        if (!empty($productMS['SET_PICTURES'])) {
            if (is_array($productMS['SET_PICTURES'][$this->prop_id_mass_img]) && empty($productMS['SET_PICTURES'][$this->prop_id_mass_img])) {
                $productMS['SET_PICTURES'][$this->prop_id_mass_img] = ["VALUE" => "", "DESCRIPTION" => ""];
            }
            $props_for_product = array_replace($props_for_product, $productMS['SET_PICTURES']);
        }
        $this->addBarcodesArProps($props_for_product, $productMS['all_barcodes'], 'products');
        CIBlockElement::SetPropertyValuesEx($arProductSiteID['ID'], $this->iblock_id, $props_for_product);

        $is_webhook = '';
        if (!empty($_GET['requestId'])) {
            $is_webhook = ' by webhook';
        }
        $this->productLogger->infoDetail("el->Update (prod), id - " . $arProductSiteID['ID'] . $is_webhook, [], [basename(__FILE__), __LINE__]);

        if ($el->Update($arProductSiteID['ID'], $productMS['FIELDS_SET']) == false) {
            throw new Exception(Loc::getMessage('LOG_ERROR_PROD_UPDATE') . $el->LAST_ERROR . ' ID - ' . $arProductSiteID['ID'] . ' ' . $productMS['FIELDS_SET']['NAME']);
        } else {
            $this->setBarCodes($productMS['FIELDS_SET']['EXTERNAL_ID']);

            (new ExternalCodeCache())->setLinkByXmlIDRow($productMS['FIELDS_SET']['EXTERNAL_ID'], $productMS['href'], 'product');

            $handlers = EventManager::getInstance()->findEventHandlers(Helper::MODULE_ID, "OnAprixAfterUpdateProduct");
            foreach ($handlers as $event) {
                ExecuteModuleEventEx($event, [$arProductSiteID['ID'], $productMS]);
            }
        }

        $prod_on_site = $this->productsSite[$productMS['FIELDS_SET']['EXTERNAL_ID']];
        if (!empty($productMS['modifications'])) {
            foreach ($productMS['modifications'] as $uid => $modification) {
                $props = [$this->offers_propery_id => $prod_on_site['ID']];
                $props = array_replace($props, $this->generateMassProps($modification['characteristics'], 'offer'));
                if (!empty($modification['SET_PICTURES'])) {
                    if (is_array($modification['SET_PICTURES'][$this->prop_id_mass_img_offer]) && empty($modification['SET_PICTURES'][$this->prop_id_mass_img_offer])) {
                        $modification['SET_PICTURES'][$this->prop_id_mass_img_offer] = ["VALUE" => "", "DESCRIPTION" => ""];
                    }
                    $props = array_replace($props, $modification['SET_PICTURES']);
                }

                if (!empty($prod_on_site['offers'][$uid])) {
                    $this->addBarcodesArProps($props, $modification['all_barcodes'], 'sku');
                    CIBlockElement::SetPropertyValuesEx($prod_on_site['offers'][$uid], $this->offers_iblock_id, $props);
                    $el = new CIBlockElement();

                    $this->productLogger->infoDetail("el->Update (offer), id - " . $prod_on_site['offers'][$uid], [], [basename(__FILE__), __LINE__]);

                    if ($this->id_active_prop == 'byquant' && isset($modification['CATALOG_SET']['QUANTITY'])) {
                        if ($modification['CATALOG_SET']['QUANTITY'] > 0) {
                            $modification['FIELDS_SET']['ACTIVE'] = 'Y';
                        } else if ($modification['CATALOG_SET']['QUANTITY'] <= 0) {
                            $modification['FIELDS_SET']['ACTIVE'] = 'N';
                        }
                    }

                    if (!$this->set_name) {
                        unset($modification['FIELDS_SET']['NAME']);
                    }

                    if ($el->Update($prod_on_site['offers'][$uid], $modification['FIELDS_SET'], false, true, true, false) == false) {
                        throw new Exception(Loc::getMessage('LOG_ERROR_OFFER_UPDATE') . $el->LAST_ERROR . ' ID - ' . $prod_on_site['offers'][$uid] . ' ' . $modification['FIELDS_SET']['NAME']);
                    } else {
                        (new ExternalCodeCache())->setLinkByXmlIDRow($modification['FIELDS_SET']['EXTERNAL_ID'], $modification['href'], 'offer');

                        $handlers = EventManager::getInstance()->findEventHandlers(Helper::MODULE_ID, "OnAprixAfterUpdateOffer");
                        foreach ($handlers as $event) {
                            ExecuteModuleEventEx($event, [$prod_on_site['offers'][$uid], $modification]);
                        }
                    }
                } else {
                    $fields = [
                        'IBLOCK_ID' => $this->offers_iblock_id,
                        'PROPERTY_VALUES' => $props
                    ];
                    $offer_id = $this->createElement(array_merge($fields, $modification['FIELDS_SET']), true, 'offer');
                    $this->productsSite[$productMS['FIELDS_SET']['EXTERNAL_ID']]['offers'][$modification['FIELDS_SET']['EXTERNAL_ID']] = $offer_id;
                    $this->productsSite[$productMS['FIELDS_SET']['EXTERNAL_ID']]['offers_all_data'][$modification['FIELDS_SET']['EXTERNAL_ID']]['ID'] = $offer_id;


                    $handlers = EventManager::getInstance()->findEventHandlers(Helper::MODULE_ID, "OnAprixAfterCreateOffer");
                    foreach ($handlers as $event) {
                        ExecuteModuleEventEx($event, [$offer_id, $modification]);
                    }
                }
                $this->setBarCodes($productMS['FIELDS_SET']['EXTERNAL_ID'], $modification['FIELDS_SET']['EXTERNAL_ID']);
            }
        }

        if ($this->del_offers_flag && !empty($this->prod_externals_ms)) {
            foreach ($prod_on_site['offers'] as $key_offer => $offer_id) {
                if (empty($productMS['modifications']) || !array_key_exists($key_offer, $productMS['modifications'])) {
                    CIBlockElement::Delete($offer_id);
                    unset($this->productsSite[$productMS['FIELDS_SET']['EXTERNAL_ID']]['offers'][$key_offer]);
                }
            }
        }

        return $ret_result;
    }

    private function getAllQuantityModifications(array $arModificationsProducts): float
    {
        $resultQuantity = 0;
        foreach ($arModificationsProducts as $arMSModification) {
            if (isset($arMSModification['CATALOG_SET']['QUANTITY'])) {
                $resultQuantity += floatval($arMSModification['CATALOG_SET']['QUANTITY']);
            }
        }

        return $resultQuantity;
    }

    public function getSiteItem(string $extCodeMS, array $arProductMS): array
    {
        if (!empty($this->productsSite[$extCodeMS])) {
            return $this->productsSite[$extCodeMS];
        }

        if ($this->typeSynchronizationItems == 'extCodeAndUserFields') {
            foreach ($this->productsSite as $arSite) {
                if (
                    !empty($arSite[$this->siteSynchMainProp]) &&
                    !empty($arProductMS[$this->msSynchMainProp]) &&
                    ($arSite[$this->siteSynchMainProp] == $arProductMS[$this->msSynchMainProp])
                ) {
                    return $arSite;
                }
            }
        }

        return [];
    }

    public function isSkipUpdatePriceByExtModeCondition(array $arPrices): bool
    {
        $isDisabledUpdatePriceInExtMode = $this->msSyncCatalogSettings->isDisabledUpdatePriceInExtMode();

        $arExtPrices = Collection::collect($arPrices)
            ->filter(fn ($arPrice) => (($arPrice['QUANTITY_FROM'] > 0) || ($arPrice['QUANTITY_TO'] > 0)))
            ->toArray();

        if ($isDisabledUpdatePriceInExtMode && !empty($arExtPrices)) {
            return true;
        }

        return false;
    }

    public function processProductPrice($idProduct, array $listPricesForUpload): void
    {
        if (empty($listPricesForUpload)) {
            return;
        }

        $dbPrices = Price::getList([
            "order" => [
                'ID' => 'DESC'
            ],
            "filter" => [
                "PRODUCT_ID" => $idProduct
            ]
        ]);

        $prices_from_site = [];
        $listAllPrices = [];
        while ($price = $dbPrices->fetch()) {
            $prices_from_site[$price['CATALOG_GROUP_ID']][] = $price['ID'];
            $listAllPrices[$price['CATALOG_GROUP_ID']][] = $price;
        }

        foreach ($listPricesForUpload as $key_price => $price_product) {
            if (!empty($prices_from_site[$key_price])) {

                if ($this->isSkipUpdatePriceByExtModeCondition($listAllPrices[$key_price])) {
                    $this->productLogger->infoDetail(Loc::getMessage("SKIP_UPDATE_PRICE_PRODUCT", [
                        "#PRODUCT_ID#" => $idProduct
                    ]));

                    continue;
                }

                if ($price_product['price'] > 0 || !$this->set_empty_props) {
                    $set_mas_price = [
                        'PRODUCT_ID' => $idProduct,
                        'CATALOG_GROUP_ID' => $key_price,
                        'PRICE' => $price_product['price'],
                        'CURRENCY' => $price_product['currency']
                    ];
                    if (empty($set_mas_price['CURRENCY'])) {
                        unset($set_mas_price['CURRENCY']);
                    }
                    $result = Price::update($prices_from_site[$key_price][0], $set_mas_price);

                    $errors = $result->GetErrors();
                    if (!empty($errors)) {
                        foreach ($errors as $error) {
                            $this->productLogger->info(Loc::getMessage('LOG_ERROR_PROD_PRICE_UPDATE', ["#PROD_ID#" => $idProduct]) . $error->getMessage());
                        }
                    }
                } else if ($this->set_empty_props) {
                    Price::delete($prices_from_site[$key_price][0]);
                }
            } else if ($price_product['price'] > 0 || !$this->set_empty_props) {
                $set_mas_price = [
                    'PRODUCT_ID' => $idProduct,
                    'CATALOG_GROUP_ID' => $key_price,
                    'PRICE' => $price_product['price'],
                    'CURRENCY' => $price_product['currency']
                ];
                if (empty($set_mas_price['CURRENCY'])) {
                    unset($set_mas_price['CURRENCY']);
                }
                $result = Price::add($set_mas_price);

                $errors = $result->GetErrors();
                if (!empty($errors)) {
                    foreach ($errors as $error) {
                        $this->productLogger->info(Loc::getMessage('LOG_ERROR_PROD_PRICE_ADD', ["#PROD_ID#" => $idProduct]) . $error->getMessage());
                    }
                }
            }
        }
    }

    public function getListSitePricesModification(array $listIDsModifications, array $msPriceModifications): array
    {
        if (empty($msPriceModifications)) {
            return [];
        }

        $price_result = Price::getList([
            "order" => ['ID' => 'DESC'],
            "filter" => [
                "PRODUCT_ID" => $listIDsModifications
            ]
        ]);

        $prices_from_site = [];
        $listAllPricesModifications = [];

        while ($price = $price_result->fetch()) {
            $prices_from_site[$price['PRODUCT_ID']][$price['CATALOG_GROUP_ID']][] = $price['ID'];
            $listAllPricesModifications[$price['PRODUCT_ID']][$price['CATALOG_GROUP_ID']][] = $price;
        }

        return [
            "prices_from_site" => $prices_from_site,
            "listAllPricesModifications" => $listAllPricesModifications,
        ];
    }

    public function processModificationPrice(int $skuID, array $msPriceModifications, array $pricesFromSite, array $listAllPricesModifications): void
    {
        foreach ($msPriceModifications as $key_price => $price_product) {
            if (!empty($pricesFromSite[$skuID][$key_price])) {

                if ($this->isSkipUpdatePriceByExtModeCondition($listAllPricesModifications[$skuID][$key_price])) {
                    $this->productLogger->infoDetail(Loc::getMessage("SKIP_UPDATE_PRICE_SKU", [
                        "#SKU_ID#" => $skuID
                    ]));

                    continue;
                }

                if ($price_product['price'] > 0 || !$this->set_empty_props) {
                    $set_mas_price = [
                        'PRODUCT_ID' => $skuID,
                        'CATALOG_GROUP_ID' => $key_price,
                        'PRICE' => $price_product['price'],
                        'CURRENCY' => $price_product['currency']
                    ];

                    if (empty($set_mas_price['CURRENCY'])) {
                        unset($set_mas_price['CURRENCY']);
                    }

                    $result = Price::update($pricesFromSite[$skuID][$key_price][0], $set_mas_price);

                    $errors = $result->GetErrors();
                    if (!empty($errors)) {
                        foreach ($errors as $error) {
                            $this->productLogger->info(Loc::getMessage('LOG_ERROR_OFFER_PRICE_UPDATE', ["#PROD_ID#" => $skuID]) . $error->getMessage());
                        }
                    }

                } else if ($this->set_empty_props) {
                    Price::delete($pricesFromSite[$skuID][$key_price][0]);
                }
            } else if ($price_product['price'] > 0 || !$this->set_empty_props) {
                $set_mas_price = [
                    'PRODUCT_ID' => $skuID,
                    'CATALOG_GROUP_ID' => $key_price,
                    'PRICE' => $price_product['price'],
                    'CURRENCY' => $price_product['currency']
                ];
                if (empty($set_mas_price['CURRENCY'])) {
                    unset($set_mas_price['CURRENCY']);
                }

                $result = Price::add($set_mas_price);

                $errors = $result->GetErrors();
                if (!empty($errors)) {
                    foreach ($errors as $error) {
                        $this->productLogger->info(Loc::getMessage('LOG_ERROR_OFFER_PRICE_ADD', ["#PROD_ID#" => $skuID]) . $error->getMessage());
                    }
                }
            }
        }
    }

    public function startSynk(): void
    {
        $this->productLogger->infoDetail(Loc::getMessage('DETAIL_LOG_BEFORE_PRODUCT_START_SYNC'), [], [basename(__FILE__), __LINE__]);
        $this->CheckFiles();

        $num_updated = 0;
        $num_added = 0;
        $num_prod_not_folder = 0;
        $action_prod = '';
        foreach ($this->productsMS as $keyMS => $productMS) {
            $id_product = '';

            if ($this->sync_quant && !empty($productMS['modifications'])) {
                $modificationQuantity = $this->getAllQuantityModifications($productMS['modifications']);

                if ($modificationQuantity > 0) {
                    $productMS['CATALOG_SET']['QUANTITY'] = $modificationQuantity;
                }
            }

            if ($this->id_active_prop == 'byquant' && !empty($this->prod_externals_ms) && isset($productMS['CATALOG_SET']['QUANTITY'])) {
                $productMS['FIELDS_SET']['ACTIVE'] = $productMS['CATALOG_SET']['QUANTITY'] > 0 ? 'Y' : 'N';
            }

            $siteProduct = $this->getSiteItem($keyMS, $productMS);
            if (empty($siteProduct) && empty($productMS['NOT_ADD'])) {
                if ($this->create_products) {

                    $action_prod = 'ADD';
                    $fields = [
                        'IBLOCK_ID' => $this->iblock_id
                    ];

                    if (empty($this->save_section)) {
                        if (empty($productMS['hrefFolder']) || empty($this->folders)) {
                            $fields['IBLOCK_SECTION_ID'] = $this->can_change_iblock_to_sect ? $this->iblock_id : false;
                        } else if ($parent_sect_id = $this->findParentSection($productMS['hrefFolder'])) {
                            $fields['IBLOCK_SECTION_ID'] = $parent_sect_id;
                        } else {
                            $fields['IBLOCK_SECTION_ID'] = $this->can_change_iblock_to_sect ? $this->iblock_id : false;
                        }
                    } else {
                        if ($this->save_section == 99999999) {
                            $fields['IBLOCK_SECTION_ID'] = $this->can_change_iblock_to_sect ? $this->iblock_id : false;
                        } else {
                            $fields['IBLOCK_SECTION_ID'] = $this->save_section;
                        }
                        $productMS['FIELDS_SET']['ACTIVE'] = 'N';
                    }

                    $productMS['FIELDS_SET']['CODE'] = Helper::transliterate($productMS['FIELDS_SET']['NAME'], "-");

                    $handlers = EventManager::getInstance()->findEventHandlers(Helper::MODULE_ID, "OnAprixBeforeAddProduct");
                    foreach ($handlers as $event) {
                        ExecuteModuleEventEx($event, [&$productMS]);
                    }

                    $id_product = $this->createElement(array_merge($fields, $productMS['FIELDS_SET']), false);
                    if ($id_product == false) {
                        $productMS['FIELDS_SET']['CODE'] = $productMS['FIELDS_SET']['CODE'] . Random::getStringByArray(3, ["abcdefghijklnmopqrstuvwxyz"]);
                        $id_product = $this->createElement(array_merge($fields, $productMS['FIELDS_SET']));
                    }

                    if ($id_product) {
                        $this->productSite[$productMS['FIELDS_SET']['EXTERNAL_ID']]['ID'] = $id_product;
                        $this->setBarCodes($productMS['FIELDS_SET']['EXTERNAL_ID']);

                        $num_added++;
                        if (!empty($_GET['requestId'])) {
                            $this->productLogger->info(Loc::getMessage('LOG_PROD_ADDED' . $this->modificator_log, ["#ID#" => $id_product]));
                        }

                        $props_for_product = $this->generateMassProps($productMS['attributes'], 'product');
                        if (!empty($productMS['SET_PICTURES'])) {
                            $props_for_product = array_replace($props_for_product, $productMS['SET_PICTURES']);
                        }
                        CIBlockElement::SetPropertyValuesEx($id_product, $this->iblock_id, $props_for_product);

                        $handlers = EventManager::getInstance()->findEventHandlers(Helper::MODULE_ID, "OnAprixAfterAddProduct");
                        foreach ($handlers as $event) {
                            ExecuteModuleEventEx($event, [$id_product, $productMS]);
                        }

                        if (is_array($productMS['modifications']) || is_object($productMS['modifications'])) {
                            foreach ($productMS['modifications'] as $uid => $modification) {
                                $props = [$this->offers_propery_id => $id_product];
                                $props = array_replace($props, $this->generateMassProps($modification['characteristics'], 'offer'));
                                if (!empty($modification['SET_PICTURES'])) {
                                    $props = array_replace($props, $modification['SET_PICTURES']);
                                }

                                $fields = [
                                    'IBLOCK_ID' => $this->offers_iblock_id,
                                    'PROPERTY_VALUES' => $props
                                ];

                                if ($this->id_active_prop == 'byquant' && isset($modification['CATALOG_SET']['QUANTITY'])) {
                                    $modification['FIELDS_SET']['ACTIVE'] = $modification['CATALOG_SET']['QUANTITY'] > 0 ? 'Y' : 'N';
                                }

                                $offer_id = $this->createElement(array_merge($fields, $modification['FIELDS_SET']), true, 'offer');
                                $this->productsSite[$productMS['FIELDS_SET']['EXTERNAL_ID']]['offers'][$uid] = $offer_id;
                                $this->productsSite[$productMS['FIELDS_SET']['EXTERNAL_ID']]['offers_all_data'][$uid]['ID'] = $offer_id;

                                $this->setBarCodes($productMS['FIELDS_SET']['EXTERNAL_ID'], $modification['FIELDS_SET']['EXTERNAL_ID']);

                                $handlers = EventManager::getInstance()->findEventHandlers(Helper::MODULE_ID, "OnAprixAfterAddOffer");
                                foreach ($handlers as $event) {
                                    ExecuteModuleEventEx($event, [$offer_id, $modification]);
                                }
                            }
                        }
                    }
                }
                $siteProduct = $this->getSiteItem($keyMS, $productMS);
            } else if ($this->update_flag && !empty($siteProduct)) {

                $action_prod = 'UPDATE';

                $id_product = $siteProduct['ID'];

                if (empty($siteProduct['CODE'])) {
                    $productMS['FIELDS_SET']['CODE'] = Helper::transliterate($productMS['FIELDS_SET']['NAME'], "-");
                }

                if (empty($this->save_section)) {
                    if (empty($productMS['hrefFolder']) || empty($this->folders)) {
                        $productMS['FIELDS_SET']['IBLOCK_SECTION_ID'] = $this->can_change_iblock_to_sect ? $this->iblock_id : false;
                    } else if ($parent_sect_id = $this->findParentSection($productMS['hrefFolder'])) {
                        $productMS['FIELDS_SET']['IBLOCK_SECTION_ID'] = $parent_sect_id;

                        if (
                            $this->isDontClearMultiSections &&
                            !empty($this->productsSite[$keyMS]['SECTIONS'])
                        ) {
                            $productMS['FIELDS_SET']['IBLOCK_SECTION'] = Collection::collect($this->productsSite[$keyMS]['SECTIONS'])
                                ->map(fn ($section) => $section['ID'])
                                ->merge([$parent_sect_id])
                                ->unique()
                                ->values()
                                ->toArray();

                            if ($this->isDropPreviousSectionBind && (count($productMS['FIELDS_SET']['IBLOCK_SECTION']) > 1)) {
                                $oldProductFolderSectionID = $this->productsSite[$productMS['FIELDS_SET']['EXTERNAL_ID']]['IBLOCK_SECTION_ID'] ?? 0;
                                $productMS['FIELDS_SET']['IBLOCK_SECTION'] = Collection::collect($productMS['FIELDS_SET']['IBLOCK_SECTION'])
                                    ->filter(fn ($idSection) => $idSection != $oldProductFolderSectionID)
                                    ->unique()
                                    ->values()
                                    ->toArray();
                            }
                        }
                    } else {
                        $productMS['FIELDS_SET']['IBLOCK_SECTION_ID'] = $this->can_change_iblock_to_sect ? $this->iblock_id : false;
                    }
                }

                if (!$this->set_name) {
                    unset($productMS['FIELDS_SET']['NAME']);
                }

                $handlers = EventManager::getInstance()->findEventHandlers(Helper::MODULE_ID, "OnAprixBeforeUpdateProduct");
                foreach ($handlers as $event) {
                    ExecuteModuleEventEx($event, [$siteProduct['ID'], &$productMS]);
                }

                if ($this->updateProduct($siteProduct, $productMS)) {
                    $num_updated++;
                    if (!empty($_GET['requestId'])) {
                        $this->productLogger->info(Loc::getMessage('LOG_PROD_UPDATED' . $this->modificator_log, ["#ID#" => $siteProduct['ID']]));
                    }
                }
            } elseif (!empty($siteProduct)) {
                $id_product = $siteProduct['ID'];
            }

            if ($id_product) {
                if ((($action_prod == 'ADD' && $this->create_products) || ($action_prod == 'UPDATE' && $this->update_flag)) == false) {
                    unset($productMS['PRICES']);
                    if (!empty($productMS['CATALOG_SET'])) {
                        $temp_mass_quant = [];
                        if (!empty($productMS['CATALOG_SET']['QUANTITY'])) {
                            $temp_mass_quant['QUANTITY'] = $productMS['CATALOG_SET']['QUANTITY'];
                        }
                        if (!empty($productMS['CATALOG_SET']['QUANTITY_RESERVED'])) {
                            $temp_mass_quant['QUANTITY_RESERVED'] = $productMS['CATALOG_SET']['QUANTITY_RESERVED'];
                        }
                        $productMS['CATALOG_SET'] = $temp_mass_quant;
                    }
                }

                if (empty($productMS['CATALOG_SET'])) {
                    $productMS['CATALOG_SET'] = [];
                }

                if ($this->include_nds_flag) {
                    $productMS['CATALOG_SET']['VAT_INCLUDED'] = 'Y';
                }

                $saveResult = (new CatalogService())
                    ->addOrUpdateProduct(array_merge(['ID' => $id_product], $productMS['CATALOG_SET']));

                if ($saveResult->isSuccess()) {

                    if (!empty($_GET['requestId']) && $this->sync_quant) {
                        $this->productLogger->info(Loc::getMessage('LOG_PROD_UPDATED_QUANTITY' . $this->modificator_log, ["#ID#" => $id_product]));
                    }

                    $this->processProductPrice($id_product, $productMS['PRICES'] ?? []);

                    if (is_array($productMS['modifications']) || is_object($productMS['modifications'])) {
                        $modifications_ids = [];
                        foreach ($productMS['modifications'] as $uidforprice => $mod_id) {
                            $modifications_ids[] = $siteProduct['offers'][$uidforprice];
                        }

                        $arFormatPrices = $this->getListSitePricesModification($modifications_ids, $productMS['modifications']);
                        $prices_from_site = !empty($arFormatPrices) ? $arFormatPrices['prices_from_site'] : [];
                        $listAllPricesModifications = !empty($arFormatPrices) ? $arFormatPrices['listAllPricesModifications'] : [];

                        foreach ($productMS['modifications'] as $uid => $modification) {
                            $offer_id = $siteProduct['offers'][$uid];

                            if (empty($modification['CATALOG_SET'])) {
                                $modification['CATALOG_SET'] = [];
                            }

                            if ($this->dubl_ves_gab) {
                                $temp_catalof_fields = [];
                                if (isset($productMS['CATALOG_SET']['WEIGHT'])) {
                                    $temp_catalof_fields['WEIGHT'] = $productMS['CATALOG_SET']['WEIGHT'];
                                }
                                if (isset($productMS['CATALOG_SET']['WIDTH'])) {
                                    $temp_catalof_fields['WIDTH'] = $productMS['CATALOG_SET']['WIDTH'];
                                }
                                if (isset($productMS['CATALOG_SET']['HEIGHT'])) {
                                    $temp_catalof_fields['HEIGHT'] = $productMS['CATALOG_SET']['HEIGHT'];
                                }
                                if (isset($productMS['CATALOG_SET']['LENGTH'])) {
                                    $temp_catalof_fields['LENGTH'] = $productMS['CATALOG_SET']['LENGTH'];
                                }
                                if (!empty($temp_catalof_fields)) {
                                    $modification['CATALOG_SET'] = array_merge($modification['CATALOG_SET'], $temp_catalof_fields);
                                }
                            }

                            if ($this->include_nds_flag) {
                                $modification['CATALOG_SET']['VAT_INCLUDED'] = 'Y';
                            }

                            $saveResultSKU = (new CatalogService())
                                ->addOrUpdateProduct(array_merge(['ID' => $offer_id], $modification['CATALOG_SET']));

                            if ($saveResultSKU->isSuccess()) {
                                $this->processModificationPrice(
                                    $offer_id,
                                    $modification['PRICES'] ?? [],
                                    $prices_from_site,
                                    $listAllPricesModifications
                                );
                            } else {
                                throw new Exception(Loc::getMessage("ERROR_ADD_ITEM_CATALOG", [
                                    "#ID#" => $offer_id,
                                    "#LIST_ERRORS#" => implode("; ", $saveResultSKU->getErrorMessages())
                                ]));
                            }
                        }
                    }

                    if ($this->sync_store) {
                        $this->setQuantityByStores($productMS, $id_product);
                        foreach ($productMS['modifications'] as $uid => $modification) {
                            $offer_id = $siteProduct['offers'][$uid];
                            $this->setQuantityByStores($modification, $offer_id);
                        }

                        if (!empty($_GET['requestId'])) {
                            $this->productLogger->info(Loc::getMessage('LOG_PROD_UPDATED_QUANTITY_SKLAD' . $this->modificator_log, ["#ID#" => $id_product]));
                        }
                    }
                } else {
                    throw new Exception(Loc::getMessage("ERROR_ADD_ITEM_CATALOG", [
                        "#ID#" => $id_product,
                        "#LIST_ERRORS#" => implode("; ", $saveResult->getErrorMessages())
                    ]));
                }
            }

            $this->unLinkAllImagesForDelete($productMS);
        }

        if ($this->set_final_logs) {
            if ($num_updated > 0) {
                $this->productLogger->info(Loc::getMessage('LOG_PROD_OBNOVLENO_ALL') . $num_updated);
            }
            if ($num_added > 0) {
                $this->productLogger->info(Loc::getMessage('LOG_PROD_CREATE_ALL') . $num_added);
            }
            if ($num_prod_not_folder > 0) {
                $this->productLogger->info(Loc::getMessage('LOG_PROD_NOT_FOLDER') . $num_prod_not_folder);
            }

        }

        $ipropValues = new IblockValues(COption::GetOptionInt(Helper::MODULE_ID, 'aprixit_sync_id_iblock_prod'));
        $ipropValues->clearValues();
    }

    public function unLinkAllImagesForDelete(array $arProductMS): void
    {
        if (!empty($arProductMS['del_img'])) {
            unlink($arProductMS['del_img']);
        }
        if (!empty($arProductMS['del_imgs'])) {
            foreach ($arProductMS['del_imgs'] as $del_img) {
                if (!empty($del_img)) {
                    unlink($del_img);
                }
            }
        }
        foreach ($arProductMS['modifications'] as $modification) {
            if (!empty($modification['del_img'])) {
                unlink($modification['del_img']);
            }
            foreach ($modification['del_imgs'] as $del_img_mod) {
                if (!empty($del_img_mod)) {
                    unlink($del_img_mod);
                }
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

    public function getFolders()
    {
        return $this->folders;
    }

    public function getSiteItems(): array
    {
        return $this->productsSite;
    }

    public function getMSItems(): array
    {
        return $this->productsMS;
    }
}
?>
