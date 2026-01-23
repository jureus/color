<?

use Bitrix\Main\Config\Option;
use Bitrix\Main\Event;
use Bitrix\Sale\Order;
use Design2u\Syncms\Agents\ConcurrencyGuard;
use Design2u\Syncms\Configurations\Products as SyncCatalogSettings;
use Design2u\Syncms\DB\Services\ExternalCodeCache;
use Design2u\Syncms\Exceptions\SkipProcessException;
use Design2u\Syncms\Helper;
use Design2u\Syncms\Logger\SectionLogger;
use Design2u\Syncms\Logger\ProductLogger;
use Design2u\Syncms\Logger\VariantLogger;
use Design2u\Syncms\Logger\BundleLogger;
use Design2u\Syncms\Logger\ImageLogger;
use Design2u\Syncms\Logger\QuantityLogger;
use Design2u\Syncms\Logger\OrderLogger;
use Design2u\Syncms\Logger\DiscountLogger;
use Bitrix\Iblock\InheritedProperty\IblockValues;
use Bitrix\Main\Localization\Loc;
use Design2u\Syncms\Logger\Logger;
use Design2u\Syncms\MS\Endpoints\CustomerOrder;
use Design2u\Syncms\Services\Flow\Facades\Synchronization;
use Design2u\Syncms\Site\Options;

class StartSync
{
    public static function __callStatic($name, $arguments)
    {
        return false;
    }

    public static function isRunAgent(): bool
    {
        if ($_ENV["DEBUG"] == 'Y') {
            return true;
        }

        $isShutDownAgents = Option::get(Helper::MODULE_ID, "isShutDownAgents", "N");

        return $isShutDownAgents == 'N';
    }

    public static function checkRetryCountCallAgent(string $nameSettingIDAgent, Logger $logger): void
    {
        $res_agent = CAgent::GetById(COption::GetOptionInt(Helper::MODULE_ID, $nameSettingIDAgent))->Fetch();
        if ($res_agent['RETRY_COUNT'] > 1) {
            $logger->info(Loc::getMessage('PREV_ERROR_STEP'));
        }
    }

    public static function testEnvironment(): array
    {
        $phpVersion = Helper::getPhpVersion();

        return [
            'testPhpVersion' => !!preg_match(Helper::TEST_VERSION_PATTERN, $phpVersion)
        ];
    }

    public static function processException(Throwable $exception, Logger $logger): void
    {
        $logger->info(Loc::getMessage('TITLE_EXCEPTION_ERROR') . ': ' . $exception->getMessage());
        $logger->infoDetail(Loc::getMessage('TITLE_EXCEPTION_SOURCE') . ': ' . $exception->getFile() . ': ' . $exception->getLine());
        $logger->infoDetail(Loc::getMessage('TITLE_EXCEPTION_BACKTRACE') . ': ' . $exception->getTraceAsString());
    }

    public static function checkEnvironmentAndLog(Logger $logger): void
    {
        $resultTestEnvironment = self::testEnvironment();

        if (!$resultTestEnvironment['testPhpVersion']) {
            $logger->info(Loc::getMessage('ERROR_PHP_VERSION_CRON'));
        }
    }

    public static function StartFolders($by_cron = false): string
    {
        $isCollectDetailLogs = Option::get(Helper::MODULE_ID, 'isCollectDetailLogs', 0);
        $sectionLogger = new SectionLogger($_SERVER['DOCUMENT_ROOT'], !!$isCollectDetailLogs);

        try {
            $catalogSettings = new SyncCatalogSettings();

            if (!$catalogSettings->getIsSyncGeneralCatalog()) {
                throw (new SkipProcessException())->setReason(Loc::getMessage('SKIP_CATALOG_SYNCHRONIZATION'));
            }

            if (!self::isRunAgent()) {
                return 'StartSync::StartFolders();';
            }

            self::checkEnvironmentAndLog($sectionLogger);

            if (!Option::get(Helper::MODULE_ID, "aprixit_sync_start_prod", 0) &&
                (Option::get(Helper::MODULE_ID, "aprixit_sync_prod_regim_temp") == 1)
            ) {
                Option::set(Helper::MODULE_ID, "aprixit_sync_start_prod", 1);
            }

            $by_agent = (COption::GetOptionInt(Helper::MODULE_ID, "aprixit_sync_type_start") == 0 && !$by_cron);
            $check_cron = (COption::GetOptionInt(Helper::MODULE_ID, "aprixit_sync_type_start") == 1 && $by_cron) || $by_agent;

            if (COption::GetOptionInt(Helper::MODULE_ID, "aprixit_sync_start_prod") == 1 && empty(COption::GetOptionInt(Helper::MODULE_ID, "aprixit_sync_prod_save_razd")) && $check_cron) {
                StartSync::CheckControlAprixAgents();

                $step_save = COption::GetOptionInt(Helper::MODULE_ID, "aprixit_step_folders");
                if ($step_save != '' && is_numeric($step_save)) {
                    $step = $step_save;
                } else {
                    $step = 0;
                }

                $workMS = new CSyncProducts([], true);

                $error = $workMS->checkRequiredFields();

                if (!$error) {
                    $sectionLogger->info(Loc::getMessage('PRODUCTS_START_LOG', ["#STEP#" => $step]));

                    if ($step == 0 && !Option::get(Helper::MODULE_ID, "aprixit_sync_prod_deactivate_folders")) {
                        Synchronization::setLogger($sectionLogger);
                        Synchronization::syncActionProductFoldersByMSSections();
                    }

                    $result_step = $workMS->genMassFolders()->synkFolders($step);

                    $step++;
                    if ($result_step == 3) {
                        COption::SetOptionInt(Helper::MODULE_ID, "aprixit_step_folders", $step);
                    } else if ($result_step == 2) {
                        COption::SetOptionInt(Helper::MODULE_ID, "aprixit_step_folders", 0);
                        COption::SetOptionInt(Helper::MODULE_ID, "aprixit_sync_start_prod", 2);
                    }

                    $step--;
                    $sectionLogger->info(Loc::getMessage('PRODUCTS_STOP_LOG', ["#STEP#" => $step]));

                } else {
                    $sectionLogger->info($error);
//                    CAprixitHelp::ShowAdminError($error, "IBLOCK_ID_EMPTY");
                }
            } elseif (Option::get(Helper::MODULE_ID, "aprixit_sync_start_prod") == 1) {
                Option::set(Helper::MODULE_ID, "aprixit_sync_start_prod", 2);
            }
        } catch (SkipProcessException $skipProcessException) {
            $sectionLogger->info($skipProcessException->getReason());
        } catch (Throwable $e) {
            self::processException($e, $sectionLogger);
        }

        return 'StartSync::StartFolders();';
    }

    public static function StartProducts($by_cron = false): string
    {
        $isCollectDetailLogs = Option::get(Helper::MODULE_ID, 'isCollectDetailLogs', 0);
        $productLogger = new ProductLogger($_SERVER['DOCUMENT_ROOT'], !!$isCollectDetailLogs);

        try {
            $catalogSettings = new SyncCatalogSettings();

            if (!$catalogSettings->getIsSyncGeneralCatalog()) {
                throw (new SkipProcessException())->setReason(Loc::getMessage('SKIP_CATALOG_SYNCHRONIZATION'));
            }

            if (!self::isRunAgent()) {
                return 'StartSync::StartProducts();';
            }

            self::checkEnvironmentAndLog($productLogger);

            $by_agent = (COption::GetOptionInt(Helper::MODULE_ID, "aprixit_sync_type_start") == 0 && !$by_cron);
            $check_cron = (COption::GetOptionInt(Helper::MODULE_ID, "aprixit_sync_type_start") == 1 && $by_cron) || $by_agent;

            if (COption::GetOptionInt(Helper::MODULE_ID, "aprixit_sync_start_prod") == 2 && $check_cron) {

                StartSync::CheckControlAprixAgents();
                $productsSyncMeta = Options::getJson('productsSyncMeta');
                $sectionNumberStep = Option::get(Helper::MODULE_ID, "productSectionNumber", 0);

                if (empty($productsSyncMeta)) {
                    (new ExternalCodeCache())->dropAll();
                    $ipropValues = new IblockValues(COption::GetOptionInt(Helper::MODULE_ID, 'aprixit_sync_id_iblock_prod'));
                    $ipropValues->clearValues();
                }

                $workMS = new CSyncProducts([], true);

                $error = $workMS->checkRequiredFields();

                if (!$error) {
                    $currentStep = 0;
                    if (!empty($productsSyncMeta)) {
                        $currentStep = Helper::getCurrentPageByParams($productsSyncMeta["limit"], $productsSyncMeta["size"], $productsSyncMeta["offset"]);
                    }

                    if ($sectionNumberStep > 0) {
                        $currentStep = $currentStep . "." . $sectionNumberStep;
                    }

                    $productLogger->info(Loc::getMessage('PRODUCTS_START_LOG', ["#STEP#" => $currentStep]));

                    self::checkRetryCountCallAgent("aprixit_agent_products", $productLogger);

                    $workMS->getProductsMS($productsSyncMeta["nextHref"] ?? "", $sectionNumberStep);

                    $arMetaSyncStep = $workMS->getMetaStepSynchronization();
                    $sectionNumber = $workMS->getSectionChunkNumber();
                    $syncProcess = $workMS->getStatusProductSynch();

                    $workMS->getProductsSite();
                    $workMS->startSynk();

                    if ($syncProcess == 'end') {
                        Options::setJson("productsSyncMeta", []);
                        Option::set(Helper::MODULE_ID, "productSectionNumber", 0);
                        Option::set(Helper::MODULE_ID, "aprixit_sync_start_prod", 3);
                    } else {
                        Options::setJson("productsSyncMeta", $arMetaSyncStep);
                        Option::set(Helper::MODULE_ID, "productSectionNumber", $sectionNumber);
                    }

                    $productLogger->info(Loc::getMessage('PRODUCTS_STOP_LOG', ["#STEP#" => $currentStep]));
                } else {
                    $productLogger->info($error);
//                    CAprixitHelp::ShowAdminError($error, "IBLOCK_ID_EMPTY");
                }
            }
        } catch (SkipProcessException $skipProcessException) {
            $productLogger->info($skipProcessException->getReason());
        } catch (Throwable $e) {
            self::processException($e, $productLogger);
        }

        return 'StartSync::StartProducts();';
    }

    /*public static function oldStartModifications($by_cron = false): string
    {
        $isCollectDetailLogs = Option::get(Helper::MODULE_ID, 'isCollectDetailLogs', 0);
        $variantLogger = new VariantLogger($_SERVER['DOCUMENT_ROOT'], !!$isCollectDetailLogs);

        try {
            $catalogSettings = new SyncCatalogSettings();
            if (!$catalogSettings->getIsSyncGeneralCatalog()) {
                throw (new SkipProcessException())->setReason(Loc::getMessage('SKIP_CATALOG_SYNCHRONIZATION'));
            }

            if (!self::isRunAgent()) {
                return 'StartSync::StartModifications();';
            }

            self::checkEnvironmentAndLog($variantLogger);

            $by_agent = (COption::GetOptionInt(Helper::MODULE_ID, "aprixit_sync_type_start") == 0 && !$by_cron);
            $check_cron = (COption::GetOptionInt(Helper::MODULE_ID, "aprixit_sync_type_start") == 1 && $by_cron) || $by_agent;

            if (COption::GetOptionInt(Helper::MODULE_ID, "aprixit_sync_start_prod") == 3 && $check_cron) {
                StartSync::CheckControlAprixAgents();
                $step_save = COption::GetOptionInt(Helper::MODULE_ID, "aprixit_step_variant");
                if ($step_save != '' && is_numeric($step_save)) {
                    $step = $step_save;
                } else {
                    $step = 0;
                }

                $variantLogger->info(Loc::getMessage('PRODUCTS_START_LOG', ["#STEP#" => $step]));

                self::checkRetryCountCallAgent("aprixit_agent_variant", $variantLogger);

                $obj = new CSyncModifications();
                $next_step = $obj->getData($step);
                $obj->StartSync();

                $step++;
                if ($next_step == 3) { //next
                    COption::SetOptionInt(Helper::MODULE_ID, "aprixit_step_variant", $step);
                } else if ($next_step == 2) { //empty
                    COption::SetOptionInt(Helper::MODULE_ID, "aprixit_step_variant", $step);
                    COption::SetOptionInt(Helper::MODULE_ID, "aprixit_sync_start_prod", 4);
                } else if ($next_step == 4) {
                    $variantLogger->info(Loc::getMessage("EMPTY_RESPONSE"));
                    throw new Exception(Loc::getMessage("EMPTY_RESPONSE"));
                }

                $step--;
                $variantLogger->info(Loc::getMessage('PRODUCTS_STOP_LOG', ["#STEP#" => $step]));
            }
        } catch (SkipProcessException $skipProcessException) {
            $variantLogger->info($skipProcessException->getReason());
        } catch (Throwable $e) {
            self::processException($e, $variantLogger);
        }

        return 'StartSync::StartModifications();';
    }*/

    public static function getStepByHref(string $url): int
    {
        if (empty($url)) {
            return 1;
        }

        $parsedUrl = parse_url($url);

        parse_str($parsedUrl['query'], $params);

        $limit = isset($params['limit']) ? (int)$params['limit'] : 1000;
        $offset = isset($params['offset']) ? (int)$params['offset'] : 0;

        if (empty($offset)) {
            return 1;
        }

        return (int)($limit > 0 ? floor($offset / $limit) + 1 : 1);
    }

    public static function StartModifications($by_cron = false): string
    {
        $isCollectDetailLogs = Option::get(Helper::MODULE_ID, 'isCollectDetailLogs', 0);
        $variantLogger = new VariantLogger($_SERVER['DOCUMENT_ROOT'], !!$isCollectDetailLogs);

        try {
            if (!(new SyncCatalogSettings())->getIsSyncGeneralCatalog()) {
                throw (new SkipProcessException())->setReason(Loc::getMessage('SKIP_CATALOG_SYNCHRONIZATION'));
            }

            if (!self::isRunAgent()) {
                return 'StartSync::StartModifications();';
            }

            self::checkEnvironmentAndLog($variantLogger);

            $by_agent = (COption::GetOptionInt(Helper::MODULE_ID, "aprixit_sync_type_start") == 0 && !$by_cron);
            $check_cron = (COption::GetOptionInt(Helper::MODULE_ID, "aprixit_sync_type_start") == 1 && $by_cron) || $by_agent;

            if (COption::GetOptionInt(Helper::MODULE_ID, "aprixit_sync_start_prod") == 3 && $check_cron) {
                StartSync::CheckControlAprixAgents();
                $nextHref = Option::get(Helper::MODULE_ID, "agent_variant_next_href");
                $variantLogger->info($nextHref);
                $currentStep = self::getStepByHref($nextHref);
                $variantLogger->info(Loc::getMessage('PRODUCTS_START_LOG', ["#STEP#" => $currentStep]));

                self::checkRetryCountCallAgent("aprixit_agent_variant", $variantLogger);

                $obj = new CSyncModifications();
                $arNextData = $obj->getData($nextHref);
                $obj->StartSync();

                if ($arNextData['nextStep'] == "process") {
                    Option::set(Helper::MODULE_ID, "agent_variant_next_href", $arNextData["nextHref"]);
                } else {
                    Option::set(Helper::MODULE_ID, "agent_variant_next_href");
                    Option::set(Helper::MODULE_ID, "aprixit_sync_start_prod", 4);
                }

                $variantLogger->info(Loc::getMessage('PRODUCTS_STOP_LOG', ["#STEP#" => $currentStep]));
            }
        } catch (SkipProcessException $skipProcessException) {
            $variantLogger->info($skipProcessException->getReason());
        } catch (Throwable $e) {
            self::processException($e, $variantLogger);
        }

        return 'StartSync::StartModifications();';
    }

    public static function StartBundles($by_cron = false): string
    {
        $isCollectDetailLogs = Option::get(Helper::MODULE_ID, 'isCollectDetailLogs', 0);
        $bundleLogger = new BundleLogger($_SERVER['DOCUMENT_ROOT'], !!$isCollectDetailLogs);

        try {
            $catalogSettings = new SyncCatalogSettings();

            if (!$catalogSettings->getIsSyncGeneralCatalog()) {
                throw (new SkipProcessException())->setReason(Loc::getMessage('SKIP_CATALOG_SYNCHRONIZATION'));
            }

            if (!self::isRunAgent()) {
                return 'StartSync::StartBundles();';
            }

            self::checkEnvironmentAndLog($bundleLogger);


            $by_agent = (COption::GetOptionInt(Helper::MODULE_ID, "aprixit_sync_type_start") == 0 && !$by_cron);
            $check_cron = (COption::GetOptionInt(Helper::MODULE_ID, "aprixit_sync_type_start") == 1 && $by_cron) || $by_agent;

            if (COption::GetOptionInt(Helper::MODULE_ID, "aprixit_sync_start_prod") == 4 && $check_cron) {
                StartSync::CheckControlAprixAgents();
                $metaPrevResponse = Options::getJson("bundlesSynchMetaResponse");
                $bundlesSynchSectionPosition = Option::get(Helper::MODULE_ID, 'bundlesSynchSectionPosition', 0);

                $currentStep = 0;
                if (!empty($metaPrevResponse)) {
                    $currentStep = Helper::getCurrentPageByParams($metaPrevResponse["limit"], $metaPrevResponse["size"], $metaPrevResponse["offset"]);
                }

                if ($bundlesSynchSectionPosition > 0) {
                    $currentStep = $currentStep . "." . $bundlesSynchSectionPosition;
                }

                $bundleLogger->info(Loc::getMessage('PRODUCTS_START_LOG', ["#STEP#" => $currentStep]));

                self::checkRetryCountCallAgent("aprixit_agent_bundles", $bundleLogger);

                $complect = new CSyncComplect([], true);
                $complect->GetComplectsMS($metaPrevResponse['nextHref'] ?? "", $bundlesSynchSectionPosition);

                $bundlesSynchMetaRequest = $complect->getMetaStepSynchronization();
                $bundlesSynchStatus = $complect->getStatusProductSynch();
                $bundlesSynchSectionPosition = $complect->getSectionChunkNumber();

                $complect->SetProductsToSite('product');
                $complect->SetProductsToSite('bundle');
                $complect->StartSynktoSite();

                if ($bundlesSynchStatus == 'end') {
                    Options::setJson("bundlesSynchMetaResponse", []);
                    Option::set(Helper::MODULE_ID, 'bundlesSynchSectionPosition', 0);
                    COption::SetOptionInt(Helper::MODULE_ID, "aprixit_sync_start_prod", 5);
                } else {
                    Options::setJson("bundlesSynchMetaResponse", $bundlesSynchMetaRequest);
                    Option::set(Helper::MODULE_ID, 'bundlesSynchSectionPosition', $bundlesSynchSectionPosition);
                }

                $bundleLogger->info(Loc::getMessage('PRODUCTS_STOP_LOG', ["#STEP#" => $currentStep]));
            }
        } catch (SkipProcessException $skipProcessException) {
            $bundleLogger->info($skipProcessException->getReason());
        } catch (Throwable $e) {
            self::processException($e, $bundleLogger);
        }

        return 'StartSync::StartBundles();';
    }

    public static function StartQuantity($by_cron = false): string
    {
        $isCollectDetailLogs = Option::get(Helper::MODULE_ID, 'isCollectDetailLogs', 0);
        $quantityLogger = new QuantityLogger($_SERVER['DOCUMENT_ROOT'], !!$isCollectDetailLogs);

        try {
            $catalogSettings = new SyncCatalogSettings();

            if (!$catalogSettings->getIsSyncGeneralCatalog()) {
                throw (new SkipProcessException())->setReason(Loc::getMessage('SKIP_CATALOG_SYNCHRONIZATION'));
            }

            if (!self::isRunAgent()) {
                return 'StartSync::StartQuantity();';
            }

            self::checkEnvironmentAndLog($quantityLogger);

            $by_agent = (COption::GetOptionInt(Helper::MODULE_ID, "aprixit_sync_type_start") == 0 && !$by_cron);
            $check_cron = (COption::GetOptionInt(Helper::MODULE_ID, "aprixit_sync_type_start") == 1 && $by_cron) || $by_agent;

            if (COption::GetOptionInt(Helper::MODULE_ID, "aprixit_sync_start_prod") == 5 && $check_cron) {
                StartSync::CheckControlAprixAgents();

                self::checkRetryCountCallAgent("aprixit_agent_quantity", $quantityLogger);

                $sectionPosition = Option::get(Helper::MODULE_ID, "quantityProductFolderPosition", 0);
                $nextHref = Option::get(Helper::MODULE_ID, "quantityNextHref");

                $quantityLogger->info(Loc::getMessage('PRODUCTS_START_LOG', ["#STEP#" => $sectionPosition . " : " . $nextHref]));

                $obj = new CSyncQuantity();
                $resultStructure = $obj->collectQuantityMS($nextHref, $sectionPosition);
                $obj->StartSynk();

                if ($resultStructure["syncStatus"] == "process") {
                    Option::set(Helper::MODULE_ID, "quantityProductFolderPosition", $resultStructure["nextSectionPosition"]);
                    Option::set(Helper::MODULE_ID, "quantityNextHref", $resultStructure["nextHref"]);
                    Option::set(Helper::MODULE_ID, "aprixit_step_quantity", 0);
                } else {
                    Option::set(Helper::MODULE_ID, "quantityProductFolderPosition", 0);
                    Option::set(Helper::MODULE_ID, "quantityNextHref", '');
                    Option::set(Helper::MODULE_ID, "aprixit_step_quantity", '');

                    if ($by_agent) {
                        if (COption::GetOptionInt(Helper::MODULE_ID, "aprixit_sync_prod_regim_temp") == 1) { // 0 - однократное, 1 - цыклическое
                            COption::SetOptionInt(Helper::MODULE_ID, "aprixit_sync_start_prod", COption::GetOptionInt(Helper::MODULE_ID, "aprixit_sync_prod_regim"));
                        } else {
                            COption::SetOptionInt(Helper::MODULE_ID, "aprixit_sync_start_prod", 0);
                        }

                        COption::SetOptionInt(Helper::MODULE_ID, "aprixit_step_folders", 0);
                        COption::SetOptionInt(Helper::MODULE_ID, "aprixit_step_bundle", 0);
                        COption::SetOptionInt(Helper::MODULE_ID, "aprixit_step_prod", 0);
                        COption::SetOptionInt(Helper::MODULE_ID, "aprixit_step_variant", 0);
                    } else {
                        COption::SetOptionInt(Helper::MODULE_ID, "aprixit_sync_start_prod", 6);
                    }
                }

                $quantityLogger->info(Loc::getMessage('PRODUCTS_STOP_LOG', ["#STEP#" => 0]));
            }
        } catch (SkipProcessException $skipProcessException) {
            $quantityLogger->info($skipProcessException->getReason());
        } catch (Throwable $e) {
            self::processException($e, $quantityLogger);
        }

        return 'StartSync::StartQuantity();';
    }

    public static function StartImages($by_cron = false): string
    {
        if (!ConcurrencyGuard::lockImagesThread()) {
            return 'StartSync::StartImages();';
        }

        $isCollectDetailLogs = Option::get(Helper::MODULE_ID, 'isCollectDetailLogs', 0);
        $imageLogger = new ImageLogger($_SERVER['DOCUMENT_ROOT'], !!$isCollectDetailLogs);

        try {
            $catalogSettings = new SyncCatalogSettings();

            if (!$catalogSettings->getIsSyncGeneralCatalog()) {
                throw (new SkipProcessException())->setReason(Loc::getMessage('SKIP_CATALOG_SYNCHRONIZATION'));
            }

            if (!self::isRunAgent()) {
                ConcurrencyGuard::unlockImagesThread();
                return 'StartSync::StartImages();';
            }

            self::checkEnvironmentAndLog($imageLogger);


            $by_agent = (COption::GetOptionInt(Helper::MODULE_ID, "aprixit_sync_type_start") == 0 && !$by_cron);
            $check_cron = (COption::GetOptionInt(Helper::MODULE_ID, "aprixit_sync_type_start") == 1 && $by_cron) || $by_agent;

            if ((COption::GetOptionInt(Helper::MODULE_ID, "aprixit_sync_start_prod") == 6 || $by_agent) && COption::GetOptionInt(Helper::MODULE_ID, "aprixit_sync_update_prod_flag") && $check_cron) {
                StartSync::CheckControlAprixAgents();
                $metaPrevResponse = Options::getJson("imageSynchMetaResponse");
                $imageSynchSectionPosition = Option::get(Helper::MODULE_ID, 'imageSynchSectionPosition', 0);

                self::checkRetryCountCallAgent("aprixit_agent_img", $imageLogger);

                $currentStep = 0;
                if (!empty($metaPrevResponse)) {
                    $currentStep = Helper::getCurrentPageByParams($metaPrevResponse["limit"], $metaPrevResponse["size"], $metaPrevResponse["offset"]);
                }

                if ($imageSynchSectionPosition > 0) {
                    $currentStep = $currentStep . "." . $imageSynchSectionPosition;
                }

                $imageLogger->info(Loc::getMessage('PRODUCTS_START_LOG', ["#STEP#" => $currentStep]));

                $objImg = new CSyncImages();
                $objImg->getImagesMS($metaPrevResponse["nextHref"] ?? "", $imageSynchSectionPosition);

                $imageSynchMetaRequest = $objImg->getMetaStepSynchronization();
                $imageSynchStatus = $objImg->getStatusProductSynch();
                $imageSynchSectionPosition = $objImg->getSectionChunkNumber();

                $objImg->StartSync();

                if ($imageSynchStatus == 'end') {
                    Options::setJson("imageSynchMetaResponse", []);
                    Option::set(Helper::MODULE_ID, "imageSynchSectionPosition", 0);
                    COption::SetOptionInt(Helper::MODULE_ID, "aprixit_step_img", 0);
                } else {
                    Options::setJson("imageSynchMetaResponse", $imageSynchMetaRequest);
                    Option::set(Helper::MODULE_ID, "productSectionNumber", $imageSynchSectionPosition);
                }

                $imageLogger->info(Loc::getMessage('PRODUCTS_STOP_LOG', ["#STEP#" => $currentStep]));
            }
        } catch (SkipProcessException $skipProcessException) {
            $imageLogger->info($skipProcessException->getReason());
        } catch (Throwable $e) {
            self::processException($e, $imageLogger);
        }

        ConcurrencyGuard::unlockImagesThread();
        return 'StartSync::StartImages();';
    }

    public static function StartOrders(Event $event): void
    {
        $isCollectDetailLogs = Option::get(Helper::MODULE_ID, 'isCollectDetailLogs', 0);
        $ordersLogger = new OrderLogger($_SERVER['DOCUMENT_ROOT'], !!$isCollectDetailLogs);

        self::checkEnvironmentAndLog($ordersLogger);

        $lockedOrderId = 0;
        try {
            $order = $event->getParameter("ENTITY");

            if ($event->getParameter("IS_NEW") && COption::GetOptionInt(Helper::MODULE_ID, "aprixit_sync_types_from_site_by_order") != 1) {
                return;
            }

            $order_id = $order->getId();
            $lockedOrderId = (int)$order_id;
            if (COption::GetOptionInt(Helper::MODULE_ID, "aprixit_sync_start_orders") == 1 && !$GLOBALS['MS_WEBHOOK'] && CAprixitHelp::CheckOrderFromDate($order->getDateInsert()->format("d.m.Y"))) {
                if (!ConcurrencyGuard::lockOrderThread($lockedOrderId)) {
                    return;
                }
                $interZak = (new CSyncOrders($order_id))
                    ->getSiteOrder()
                    ->getMSOrder();

                if ($interZak->must_create == false || COption::GetOptionInt(Helper::MODULE_ID, "aprixit_sync_types_from_site_by_order") == 1) {
                    $interZak
                        ->setDataToRequest()
                        ->executeSync();
                }
            }
        } catch (SkipProcessException $exception) {
            $ordersLogger->info($exception->getMessage());
        } catch (Throwable $e) {
            self::processException($e, $ordersLogger);
        } finally {
            if ($lockedOrderId > 0) {
                ConcurrencyGuard::unlockOrderThread($lockedOrderId);
            }
        }
    }

    public static function DelPayment(Event $event): void
    {
        $isCollectDetailLogs = Option::get(Helper::MODULE_ID, 'isCollectDetailLogs', 0);
        $ordersLogger = new OrderLogger($_SERVER['DOCUMENT_ROOT'], !!$isCollectDetailLogs);

        self::checkEnvironmentAndLog($ordersLogger);

        try {
            $entity = $event->getParameter('ENTITY');
            if (COption::GetOptionInt(Helper::MODULE_ID, "aprixit_sync_pay_to_ms") && !$GLOBALS['MS_WEBHOOK'] && $entity instanceof Bitrix\Sale\Payment) {
                if (!$entity->isPaid() && !empty($entity->GetField("XML_ID"))) {
                    $objSync = new CSyncPaymentToMS($entity->GetField("XML_ID"));
                    if (CAprixitHelp::CheckOrderFromDate($objSync->created_date)) {
                        $objSync->deletePaymentInMS();
                    }
                }
            }
        } catch (Throwable $e) {
            self::processException($e, $ordersLogger);
        }
    }

    public static function SetPayment(Event $event): void
    {
        $isCollectDetailLogs = Option::get(Helper::MODULE_ID, 'isCollectDetailLogs', 0);
        $ordersLogger = new OrderLogger($_SERVER['DOCUMENT_ROOT'], !!$isCollectDetailLogs);

        self::checkEnvironmentAndLog($ordersLogger);

        try {
            $entity = $event->getParameter('ENTITY');
            if (COption::GetOptionInt(Helper::MODULE_ID, "aprixit_sync_pay_to_ms") && !$GLOBALS['MS_WEBHOOK'] && !$GLOBALS['SET_XML']) {
                if (empty($entity->GetField("XML_ID"))) {
                    $GLOBALS['SET_XML'] = true;
                    $entity->setField("XML_ID", md5(rand(1, 999999)));
                    $entity->save();
                    unset($GLOBALS['SET_XML']);
                }

                $objSync = new CSyncPaymentToMS($entity->GetField("XML_ID"));
                if (CAprixitHelp::CheckOrderFromDate($objSync->created_date)) {
                    $objSync->setData();
                    $objSync->setPaymentToMS();
                }
            }
        } catch (Throwable $e) {
            self::processException($e, $ordersLogger);
        }
    }

    public static function DelShipment(Event $event): void
    {
        $isCollectDetailLogs = Option::get(Helper::MODULE_ID, 'isCollectDetailLogs', 0);
        $ordersLogger = new OrderLogger($_SERVER['DOCUMENT_ROOT'], !!$isCollectDetailLogs);

        self::checkEnvironmentAndLog($ordersLogger);

        try {
            $entity = $event->getParameter('ENTITY');
            if (COption::GetOptionInt(Helper::MODULE_ID, "aprixit_sync_demand_to_ms") && !$GLOBALS['MS_WEBHOOK'] && $entity instanceof Bitrix\Sale\Shipment) {
                if (!$entity->isShipped() && $entity->GetField("SYSTEM") != 'Y' && !empty($entity->GetField("XML_ID"))) {
                    $objSync = new CSyncDemandToMS($entity->GetField("XML_ID"));
                    if (CAprixitHelp::CheckOrderFromDate($objSync->created_date)) {
                        $objSync->deleteShipmentInMS();
                    }
                }
            }
        } catch (Throwable $e) {
            self::processException($e, $ordersLogger);
        }
    }

    public static function SetShipment(Event $event): void
    {
        $isCollectDetailLogs = Option::get(Helper::MODULE_ID, 'isCollectDetailLogs', 0);
        $ordersLogger = new OrderLogger($_SERVER['DOCUMENT_ROOT'], !!$isCollectDetailLogs);

        self::checkEnvironmentAndLog($ordersLogger);

        try {
            $entity = $event->getParameter('ENTITY');
            if (COption::GetOptionInt(Helper::MODULE_ID, "aprixit_sync_demand_to_ms") && !$GLOBALS['MS_WEBHOOK'] && $entity->GetField("SYSTEM") != 'Y') {
                $objSync = new CSyncDemandToMS($entity->GetField("XML_ID"));
                if (CAprixitHelp::CheckOrderFromDate($objSync->created_date)) {
                    $objSync->setData();
                    $objSync->setShipmentToMS();
                }
            }
        } catch (Throwable $e) {
            self::processException($e, $ordersLogger);
        }
    }

    public static function StartOrdersAgent($by_cron = false): string
    {
        $isCollectDetailLogs = Option::get(Helper::MODULE_ID, 'isCollectDetailLogs', 0);
        $ordersLogger = new OrderLogger($_SERVER['DOCUMENT_ROOT'], !!$isCollectDetailLogs);

        self::checkEnvironmentAndLog($ordersLogger);

        try {
            StartSync::CheckControlAprixAgents();

            if (COption::GetOptionInt(Helper::MODULE_ID, "aprixit_sync_types_from_site_by_order") == 2 && ((COption::GetOptionInt(Helper::MODULE_ID, "aprixit_sync_type_start") == 1 && $by_cron) || (COption::GetOptionInt(Helper::MODULE_ID, "aprixit_sync_type_start") == 0 && !$by_cron))) {

                global $DB;
                $date_last = date($DB->DateFormatToPHP(CSite::GetDateFormat()), mktime(date("H"), date("i") - 40, date("s"), date("m"), date("d"), date("Y")));
                $filter_orders = ['>=DATE_UPDATE' => $date_last];

                $setting_date = COption::GetOptionString(Helper::MODULE_ID, "aprixit_sync_order_from_date");
                if (!empty($setting_date)) {
                    $filter_orders['>=DATE_INSERT'] = $setting_date;
                }

                $rsSales = CSaleOrder::GetList(["ID" => "ASC"], $filter_orders, false, false, ['ID']);
                $orders_ids = [];
                while ($arSales = $rsSales->Fetch()) {
                    $orders_ids[] = $arSales['ID'];
                }

                if (empty($orders_ids)) {
                    return "StartSync::StartOrdersAgent();";
                }

                $foundOrders = CustomerOrder::createByDefaultConnection()
                    ->getOrdersByExtCodes($orders_ids);

                $ms_order_externals = [];
                foreach ($foundOrders['rows'] as $order_ms) {
                    $ms_order_externals[] = $order_ms['externalCode'];
                }
                foreach ($orders_ids as $order_id) {
                    if (!in_array($order_id, $ms_order_externals)) {
                        $lockedOrderId = (int)$order_id;
                        if (!ConcurrencyGuard::lockOrderThread($lockedOrderId)) {
                            continue;
                        }
                        try {
                            $order = Order::load($order_id);
                            $order_id = $order->getId();
                            $price_order = $order->getPrice();
                            $price_deliv = $order->getDeliveryPrice();

                            if (COption::GetOptionInt(Helper::MODULE_ID, "aprixit_sync_start_orders") == 1 && !$GLOBALS['MS_WEBHOOK'] && $price_order != $price_deliv) {
                                (new CSyncOrders($order_id))
                                    ->getSiteOrder()
                                    ->getMSOrder()
                                    ->setDataToRequest()
                                    ->executeSync();
                            }
                        } finally {
                            ConcurrencyGuard::unlockOrderThread($lockedOrderId);
                        }
                    }
                }
            }
        } catch (Throwable $e) {
            self::processException($e, $ordersLogger);
        }

        return "StartSync::StartOrdersAgent();";
    }

    public static function StartKontragents($arFields): void
    {
        $isCollectDetailLogs = Option::get(Helper::MODULE_ID, 'isCollectDetailLogs', 0);
        $ordersLogger = new OrderLogger($_SERVER['DOCUMENT_ROOT'], !!$isCollectDetailLogs);

        self::checkEnvironmentAndLog($ordersLogger);

        try {
            if ($arFields["RESULT"] && ($arFields['ID'] > 0) && ($arFields['ACTIVE'] == "Y")) {
                if (COption::GetOptionInt(Helper::MODULE_ID, "aprixit_sync_start_orders") == 1 && !$GLOBALS['MS_WEBHOOK']) {
                    Synchronization::setLogger($ordersLogger);
                    Synchronization::counterpartyToMSByOnlyUserID($arFields['ID']);
                }
            }

        } catch (Throwable $e) {
            self::processException($e, $ordersLogger);
        }
    }

    public static function StartDisc($by_cron = false): string
    {
        $isCollectDetailLogs = Option::get(Helper::MODULE_ID, 'isCollectDetailLogs', 0);
        $discountLogger = new DiscountLogger($_SERVER['DOCUMENT_ROOT'], !!$isCollectDetailLogs);

        self::checkEnvironmentAndLog($discountLogger);

        try {
            if (COption::GetOptionInt(Helper::MODULE_ID, "aprixit_sync_start_disc") == 1 && ((COption::GetOptionInt(Helper::MODULE_ID, "aprixit_sync_type_start") == 1 && $by_cron) || (COption::GetOptionInt(Helper::MODULE_ID, "aprixit_sync_type_start") == 0 && !$by_cron))) {
                StartSync::CheckControlAprixAgents();
                $interZak = new CSyncDiscounts(
                    COption::GetOptionInt('design2u.syncms', 'aprixit_sync_id_iblock_prod')
                );
                $interZak->getFormatMSDiscounts();
                $interZak->GetDiscountsSite();
                $interZak->StartSynk();
            }

        } catch (Throwable $e) {
            self::processException($e, $discountLogger);
        }

        return 'StartSync::StartDisc();';
    }

    public static function CheckControlAprixAgents(): void
    {
        $res_agent = CAgent::GetById(COption::GetOptionInt(Helper::MODULE_ID, "aprixit_check_agents"))->Fetch();
        if ($res_agent['ACTIVE'] == 'N') {
            CAgent::Update(
                COption::GetOptionInt(Helper::MODULE_ID, "aprixit_check_agents"),
                [
                    'ACTIVE' => 'Y',
                    'RETRY_COUNT' => 0,
                    'NEXT_EXEC' => date('d.m.Y H:i:s', strtotime('+' . rand(1, 10) . ' min'))
                ]
            );
        }
    }

    public static function CheckAprixAgents(): string
    {
        $res = CAgent::GetList(["ID" => "DESC"], ["MODULE_ID" => Helper::MODULE_ID]);
        while ($agent = $res->Fetch()) {
            if ($agent['ACTIVE'] == 'N') {
                CAgent::Update($agent['ID'], [
                        'ACTIVE' => 'Y',
                        'RETRY_COUNT' => 0,
                        'NEXT_EXEC' => date('d.m.Y H:i:s', strtotime('+' . rand(1, 10) . ' min'))
                    ]
                );
            }
        }

        return "StartSync::CheckAprixAgents();";
    }

    public static function newStartQuantity(): string
    {
        $msAssortment = \Design2u\Syncms\MS\Endpoints\Assortment::createByDefaultConnection();
        /*$resultAsyncTask = $msAssortment
            ->createNewAsyncTask();

        print_r($resultAsyncTask->getUrlResultTask());*/

        /*$task = $msAssortment
            ->getStatusTaskByID("858a28fd-0c15-11f0-0a80-0456002750b1");*/

        $downloadResult = $msAssortment
            ->downloadByResultHref(
                "https://api.moysklad.ru/api/remap/1.2/async/00966aab-21df-11f0-0a80-0f73001ef9cb/result",
                \Bitrix\Main\Application::getDocumentRoot() . '/upload/design2u.syncms/hash.json'
            );

//        print_r($downloadResult);

        return 'some return line';
    }
}

?>