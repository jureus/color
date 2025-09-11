<?

use Bitrix\Main\Web\HttpClient,
    Bitrix\Highloadblock as HL,
    Bitrix\Main\Config\Option,
    Design2u\Syncms\Helper,
    Design2u\Syncms\Logger\Logger,
    Design2u\Syncms\Logger\OrderLogger,
    Design2u\Syncms\Logger\ProductLogger,
    Design2u\Syncms\Logger\SectionLogger,
    Design2u\Syncms\Logger\BundleLogger,
    Bitrix\Main\Loader,
    Bitrix\Main\Web\Json,
    Bitrix\Main\Localization\Loc;

Loader::includeModule("highloadblock");

class CAprixitHelp
{
    public static function GetStep($res_ms): int
    {
        if (empty($res_ms)) {
            
            return 4;
        } else if (!empty($res_ms['errors'][0]['error'])) {
            
            return 1;
        } else if (empty($res_ms['meta']['nextHref'])) {
            
            return 2;
        } else {
            
            return 3;
        }
    }

    public static function Lock($script): void
    {
        COption::SetOptionString('design2u.syncms', 'lock_' . $script, date("Y-m-d H:i:s"));
    }

    public static function UnLock($script): void
    {
        COption::SetOptionString('design2u.syncms', 'lock_' . $script, '');
    }

    public static function CheckNotWorkedHook($href): bool
    {
        $id_hooks = CAprixitPropsDB::GetTempWebhooks();
        $arHref = explode('/', $href);
        $id_webhook = end($arHref);
        if (!in_array($id_webhook, $id_hooks)) {
            
            return true;
        }

        return false;
    }

    public static function ClearConnections(): void
    {
        $entityHL = self::GetHighloadBlockEntity();
        $rsData = $entityHL::getList(array(
            'select' => array('ID')
        ))->fetchAll();

        foreach ($rsData as $hl_item) {
            $entityHL::delete($hl_item['ID']);
        }
    }

    public static function SetHighloadConnection($xml, $url, $type = ""): void
    {
        $entityHL = self::GetHighloadBlockEntity();

        $arListConnections = $entityHL::getList(array('select' => array('*'), 'order' => array('ID' => 'ASC'), 'filter' => array('UF_URL' => $url)))->fetchAll();
        $res_connection = array_pop($arListConnections);

        if ($res_connection != NULL) {
            $entityHL::update($res_connection['ID'], array(
                'UF_XML' => $xml,
                'UF_TYPE' => $type,
                'UF_URL' => $url,
            ));
        } else {
            $entityHL::add(array(
                'UF_XML' => $xml,
                'UF_TYPE' => $type,
                'UF_URL' => $url,
            ));
        }
    }

    public static function GetHighloadBlockEntity()
    {
        $arListConnections = HL\HighloadBlockTable::getList(array('filter' => array('TABLE_NAME' => 'aprix_connections')))->fetchAll();
        $hldata = array_pop($arListConnections);

        if ($hldata != NULL) {

            return HL\HighloadBlockTable::compileEntity($hldata)->getDataClass();
        } else {
            $result = HL\HighloadBlockTable::add(array(
                'NAME' => 'AprixConnections',
                'TABLE_NAME' => 'aprix_connections',
            ));
            $id = $result->getId();
            $UFObject = 'HLBLOCK_' . $id;

            $arAprixFields = array(
                'UF_XML' => array(
                    'ENTITY_ID' => $UFObject,
                    'FIELD_NAME' => 'UF_XML',
                    'USER_TYPE_ID' => 'string',
                    'MANDATORY' => 'Y',
                    "EDIT_FORM_LABEL" => array('ru' => 'XML_ID', 'en' => 'XML_ID'),
                    "LIST_COLUMN_LABEL" => array('ru' => 'XML_ID', 'en' => 'XML_ID'),
                    "LIST_FILTER_LABEL" => array('ru' => 'XML_ID', 'en' => 'XML_ID'),
                    "ERROR_MESSAGE" => array('ru' => '', 'en' => ''),
                    "HELP_MESSAGE" => array('ru' => '', 'en' => ''),
                ),
                'UF_URL' => array(
                    'ENTITY_ID' => $UFObject,
                    'FIELD_NAME' => 'UF_URL',
                    'USER_TYPE_ID' => 'string',
                    'MANDATORY' => 'Y',
                    "EDIT_FORM_LABEL" => array('ru' => 'URL', 'en' => 'URL'),
                    "LIST_COLUMN_LABEL" => array('ru' => 'URL', 'en' => 'URL'),
                    "LIST_FILTER_LABEL" => array('ru' => 'URL', 'en' => 'URL'),
                    "ERROR_MESSAGE" => array('ru' => '', 'en' => ''),
                    "HELP_MESSAGE" => array('ru' => '', 'en' => ''),
                ),
                'UF_TYPE' => array(
                    'ENTITY_ID' => $UFObject,
                    'FIELD_NAME' => 'UF_TYPE',
                    'USER_TYPE_ID' => 'string',
                    'MANDATORY' => 'N',
                    "EDIT_FORM_LABEL" => array('ru' => 'TYPE', 'en' => 'TYPE'),
                    "LIST_COLUMN_LABEL" => array('ru' => 'TYPE', 'en' => 'TYPE'),
                    "LIST_FILTER_LABEL" => array('ru' => 'TYPE', 'en' => 'TYPE'),
                    "ERROR_MESSAGE" => array('ru' => '', 'en' => ''),
                    "HELP_MESSAGE" => array('ru' => '', 'en' => ''),
                )
            );

            foreach ($arAprixFields as $arAprixField) {
                $obUserField = new CUserTypeEntity;
                $obUserField->Add($arAprixField);
            }
            $arListConnections = HL\HighloadBlockTable::getList(array('filter' => array('TABLE_NAME' => 'aprix_connections')))->fetchAll();
            $hldata = array_pop($arListConnections);
            if ($hldata != NULL) {

                return HL\HighloadBlockTable::compileEntity($hldata)->getDataClass();
            }
        }
    }

    public static function SetDateStart(): void
    {
        COption::SetOptionString('design2u.syncms', 'date_start_cron', date("Y-m-d H:i:s"));
    }

    public static function CheckUnLocked($script): bool
    {
        $date_locked = COption::GetOptionString('design2u.syncms', 'lock_' . $script);
        if (!empty($date_locked)) {
            $date_locked = new DateTime($date_locked);
            $date_locked->add(new DateInterval('PT15M'));
            $date_locked = $date_locked->format('Y-m-d H:i:s');

            return strtotime($date_locked) > time() ? false : true;
        } else {
            if (($script == 'clearlogs' || $script == 'clearwebhooks') && (strtotime("02:01:00") > strtotime(date("H:i:s")) || strtotime("02:10:00") < strtotime(date("H:i:s")))) {

                return false;
            }

            return true;
        }
    }

    public static function ShowNote($text): string
    {
        return '<span class="zn_vopros">?<span class="aprixit_podskazka">' . $text . '</span></span>';
    }

    public static function ShowAdminError($message, $id): void
    {
        if (COption::GetOptionInt("design2u.syncms", "aprixit_sync_show_error_admin")) {
            \CAdminNotify::Add([
                "MESSAGE" => Loc::getMessage('MODULE_APRIX') . $message,
                "TAG" => $id,
                "MODULE_ID" => "design2u.syncms",
                "ENABLE_CLOSE" => "Y",
                "NOTIFY_TYPE" => \CAdminNotify::TYPE_ERROR
            ]);
        }
    }

    public static function SetlogWebhook($type, $type_mess, $entity_href): void
    {
        $isCollectDetailLogs = Option::get(Helper::MODULE_ID, 'isCollectDetailLogs', 0);
        $orderLogger = new OrderLogger($_SERVER['DOCUMENT_ROOT'], !!$isCollectDetailLogs);
        $productsLogger = new ProductLogger($_SERVER['DOCUMENT_ROOT'], !!$isCollectDetailLogs);
        $sectionLogger = new SectionLogger($_SERVER['DOCUMENT_ROOT'], !!$isCollectDetailLogs);
        $bundleLogger = new BundleLogger($_SERVER['DOCUMENT_ROOT'], !!$isCollectDetailLogs);

        if ($type == 'PRODUCT') {
            $productsLogger->info(Loc::getMessage($type_mess, array("#HREF#" => $entity_href)));
        } else if ($type == 'ORDER') {
            $orderLogger->info(Loc::getMessage($type_mess, array("#HREF#" => $entity_href)));
        } else if ($type == 'FOLDER') {
            $sectionLogger->info(Loc::getMessage($type_mess, array("#HREF#" => $entity_href)));
        } else if ($type == 'BUNDLE') {
            $bundleLogger->info(Loc::getMessage($type_mess, array("#HREF#" => $entity_href)));
        }
    }

    public static function CheckOrderFromDate($order_date): bool
    {
        $setting_date = COption::GetOptionString("design2u.syncms", "aprixit_sync_order_from_date");
        if (!empty($setting_date)) {
            global $DB;
            $res = $DB->CompareDates($order_date, $setting_date);
            if ($res == 1 || $res == 0) {

                return true;
            } else {

                return false;
            }
        } else {
            return true;
        }
    }

    public static function GetProgressBarProducts(): void
    {
        $check_can_start_product = true;
        if (empty(COption::GetOptionInt('design2u.syncms', 'aprixit_sync_count_step_prod')) || empty(COption::GetOptionInt('design2u.syncms', 'aprixit_sync_id_iblock_prod')) || !AprixitSyncProps::CheckStartWebhookProducts()) {
            $check_can_start_product = false;
        }
        echo Loc::getMessage('APRIXIT_UPD_SETTINGS'); ?><br/><br/>
        <? if (!in_array(COption::GetOptionInt("design2u.syncms", "aprixit_sync_start_prod"), array(1, 2, 3, 4, 5, 6))) {
        ?>

        <? if (COption::GetOptionInt("design2u.syncms", "aprixit_auth") != 1 || $check_can_start_product == false) {
            echo Loc::getMessage('REQUIRE_MUST_SET_DOP_SETTINGS');
        } ?>

        <input type="submit"
               <? if ((COption::GetOptionInt("design2u.syncms", "aprixit_auth") != 1 && COption::GetOptionInt("design2u.syncms", "aprixit_sync_start_prod") != 2) || $check_can_start_product == false){
               ?>disabled title="<?= Loc::getMessage('TITLE_NOT_ACTIVE_START'); ?>"<?
        } ?> value='<?= Loc::getMessage("PROD_SET_START_PRODUCTS"); ?>' class="adm-btn-save" name="sync_start_prod">
    <?
    } else {
        ?>
        <?//temp
        if (COption::GetOptionInt("design2u.syncms", "aprixit_sync_prod_regim_temp") != 1) {
            ?>
            <input type="submit" value='<?= Loc::getMessage("PROD_STOP"); ?>' name="sync_stop_prod">
        <?
        } ?>
    <?
    } ?>
        <? if (in_array(COption::GetOptionInt("design2u.syncms", "aprixit_sync_start_prod"), array(1, 2, 3, 4, 5, 6))) {
        ?>
        <div class="progress-bars-rz">
        <?

        $prog_width = 350;

        if (empty(COption::GetOptionInt("design2u.syncms", "aprixit_sync_prod_save_razd"))) {
            $res_prog_folder = self::GetProgresMass('productfolder');
            if (!$res_prog_folder['EMPTY']) {
                CAdminMessage::ShowMessage(array(
                    "MESSAGE" => $res_prog_folder['MESSAGE'],
                    "DETAILS" => "#PROGRESS_BAR#",
                    "HTML" => true,
                    "PROGRESS_WIDTH" => $prog_width,
                    "TYPE" => "PROGRESS",
                    "PROGRESS_TOTAL" => 100,
                    "PROGRESS_VALUE" => $res_prog_folder['PROGRESS_VALUE'],
                ));
            }
        }

        $res_prog_product = self::GetProgresMass('product');
        CAdminMessage::ShowMessage(array(
            "MESSAGE" => $res_prog_product['MESSAGE'],
            "DETAILS" => "#PROGRESS_BAR#",
            "HTML" => true,
            "PROGRESS_WIDTH" => $prog_width,
            "TYPE" => "PROGRESS",
            "PROGRESS_TOTAL" => 100,
            "PROGRESS_VALUE" => $res_prog_product['PROGRESS_VALUE'],
        ));

        $res_variant = self::GetProgresMass('variant');
        if (!$res_variant['EMPTY']) {
            CAdminMessage::ShowMessage(array(
                "MESSAGE" => $res_variant['MESSAGE'],
                "DETAILS" => "#PROGRESS_BAR#",
                "HTML" => true,
                "PROGRESS_WIDTH" => $prog_width,
                "TYPE" => "PROGRESS",
                "PROGRESS_TOTAL" => 100,
                "PROGRESS_VALUE" => $res_variant['PROGRESS_VALUE'],
            ));
        }

        $res_bundle = self::GetProgresMass('bundle');
        if (!$res_bundle['EMPTY']) {
            CAdminMessage::ShowMessage(array(
                "MESSAGE" => $res_bundle['MESSAGE'],
                "DETAILS" => "#PROGRESS_BAR#",
                "HTML" => true,
                "PROGRESS_WIDTH" => $prog_width,
                "TYPE" => "PROGRESS",
                "PROGRESS_TOTAL" => 100,
                "PROGRESS_VALUE" => $res_bundle['PROGRESS_VALUE'],
            ));
        }

        $res_quantity = self::GetProgresMass('quantity');
        if (!$res_quantity['EMPTY'] && (COption::GetOptionInt("design2u.syncms", "aprixit_sync_prod_quant_sync") || COption::GetOptionInt("design2u.syncms", "aprixit_sync_prod_sklad"))) {

            CAdminMessage::ShowMessage(array(
                "MESSAGE" => $res_quantity['MESSAGE'],
                "DETAILS" => "#PROGRESS_BAR#",
                "HTML" => true,
                "PROGRESS_WIDTH" => $prog_width,
                "TYPE" => "PROGRESS",
                "PROGRESS_TOTAL" => 100,
                "PROGRESS_VALUE" => $res_quantity['PROGRESS_VALUE'],
            ));
        }

        $res_img = self::GetProgresMass('img');
        if (!$res_img['EMPTY'] && (COption::GetOptionInt("design2u.syncms", "aprixit_sync_prod_upl_pic_anons") || COption::GetOptionInt("design2u.syncms", "aprixit_sync_prod_upl_pic_det"))) {

            CAdminMessage::ShowMessage(array(
                "MESSAGE" => $res_img['MESSAGE'],
                "DETAILS" => "#PROGRESS_BAR#",
                "HTML" => true,
                "PROGRESS_WIDTH" => $prog_width,
                "TYPE" => "PROGRESS",
                "PROGRESS_TOTAL" => 100,
                "PROGRESS_VALUE" => $res_img['PROGRESS_VALUE'],
            ));
        }

        ?>
        </div><?
    }
    }

    public static function GetProgresMass($type): array
    {
        switch ($type) {
            case 'product':
                $step_save = COption::GetOptionInt("design2u.syncms", "aprixit_step_prod");
                break;
            case 'bundle':
                $step_save = COption::GetOptionInt("design2u.syncms", "aprixit_step_bundle");
                break;
            case 'quantity':
                $step_save = COption::GetOptionInt("design2u.syncms", "aprixit_step_quantity");
                break;
            case 'variant':
                $step_save = COption::GetOptionInt("design2u.syncms", "aprixit_step_variant");
                break;
            case 'img':
                $step_save = COption::GetOptionInt("design2u.syncms", "aprixit_step_img");
                break;
            default:
                $step_save = COption::GetOptionInt("design2u.syncms", "aprixit_step_folders");
                break;
        }

        if ($step_save != '' && is_numeric($step_save)) {
            $step = $step_save;
        } else {
            $step = 0;
        }

        $filter = '';
        $folder_ms = COption::GetOptionString('design2u.syncms', 'aprixit_sync_prod_folders_ms');
        if (!empty($folder_ms) && $folder_ms != false) {
            if ($type == 'quantity') {
                $filter = 'productFolder=' . urlencode(self::GetUrlFolderMS()) . ";";
            } else {
                $filter = 'pathName~=' . urlencode($folder_ms) . ";";
            }
        }

        if (COption::GetOptionString("design2u.syncms", "aprixit_sync_name_active_prop") == 'archived' && $type != 'quantity') {
            $filter .= "archived=true;archived=false;";
        }
        if ($type == 'quantity') {
            $filter .= "stockMode=all;";
        }
        $filter = "&filter=" . $filter;

        if ($type == 'quantity') {
            $res = ApiMS::httpGet("report/stock/bystore?limit=1" . $filter);
        } else if ($type == 'variant') {
            $url = 'entity/variant?filter=';
            if (COption::GetOptionString("design2u.syncms", "aprixit_sync_name_active_prop") == 'archived') {
                $url .= 'archived=true;archived=false;';
            }
            $res = ApiMS::httpGet($url . "&limit=1");
        } else if ($type == 'img') {
            $res = ApiMS::httpGet("entity/product?limit=1" . $filter);
        } else {
            $res = ApiMS::httpGet("entity/" . $type . "?limit=1" . $filter);
        }

        $must_setted_positions = $res['meta']['size'];

        switch ($type) {
            case 'product':
                $setted_positions = $step * COUNT_STEP_PRODUCT;
                break;
            case 'bundle':
                $setted_positions = $step * COUNT_STEP_BUNDLE;
                break;
            case 'quantity':
                $setted_positions = $step * COUNT_STEP_QUANTITY;
                break;
            case 'variant':
                $setted_positions = $step * COUNT_STEP_VARIANT;
                break;
            case 'img':
                $setted_positions = $step * COUNT_STEP_IMAGES;
                break;
            default:
                $setted_positions = $step * COUNT_STEP_FOLDERS;
                break;
        }

        if ($setted_positions > $must_setted_positions) {
            $setted_positions = $must_setted_positions;
        }

        if (!empty($must_setted_positions)) {
            $percent = round($setted_positions / ($must_setted_positions / 100), 0, PHP_ROUND_HALF_DOWN);
        } else {
            $percent = 100;
        }

        switch ($type) {
            case 'product':
                $srt = Loc::getMessage('TITLE_PROGRESS_BAR', array("#STEP#" => $step, "#SETTED_POSITION#" => $setted_positions, "#MUST_SETTED_POSITIONS#" => $must_setted_positions));
                break;
            case 'bundle':
                $srt = Loc::getMessage('TITLE_PROGRESS_BAR_BUNDLE', array("#STEP#" => $step, "#SETTED_POSITION#" => $setted_positions, "#MUST_SETTED_POSITIONS#" => $must_setted_positions));
                break;
            case 'quantity':
                $srt = Loc::getMessage('TITLE_PROGRESS_BAR_QUANTITY', array("#STEP#" => $step, "#SETTED_POSITION#" => $setted_positions, "#MUST_SETTED_POSITIONS#" => $must_setted_positions));
                break;
            case 'variant':
                $srt = Loc::getMessage('TITLE_PROGRESS_BAR_VARIANT', array("#STEP#" => $step, "#SETTED_POSITION#" => $setted_positions, "#MUST_SETTED_POSITIONS#" => $must_setted_positions));
                break;
            case 'img':
                $srt = Loc::getMessage('TITLE_PROGRESS_BAR_IMG', array("#STEP#" => $step, "#SETTED_POSITION#" => $setted_positions, "#MUST_SETTED_POSITIONS#" => $must_setted_positions));
                break;
            default:
                $srt = Loc::getMessage('TITLE_PROGRESS_BAR_FOLDER', array("#STEP#" => $step, "#SETTED_POSITION#" => $setted_positions, "#MUST_SETTED_POSITIONS#" => $must_setted_positions));
                break;
        }

        $result = array(
            'MESSAGE' => $srt,
            'PROGRESS_VALUE' => $percent
        );
        if ($must_setted_positions == 0) {
            $result['EMPTY'] = true;
        } else {
            $result['EMPTY'] = false;
        }

        return $result;
    }

    public static function GetLogFiles($dir): array
    {
        $path = $_SERVER["DOCUMENT_ROOT"] . "/upload/design2u.syncms/logs/" . $dir . "/";
        if (!is_dir($path)) {
            mkdir($path);
        }

        $files = scandir($path);
        $result = array();
        foreach ($files as $file) {
            if ($file != '.' && $file != '..') {
                $result[] = $file;
            }
        }

        usort($result, "CAprixitHelp::Cmp");
        $result = array_reverse($result);

        ?>
        <ul>
        <? foreach ($result as $log_file) { ?>
        <li><a href="/upload/design2u.syncms/logs/<? echo $dir . '/' . $log_file ?>" download><?= $log_file ?></a></li>
    <?
    } ?>
        </ul><?

        return $result;
    }

    public static function Cmp($a, $b): int
    {
        if ($a == $b) {

            return 0;
        }

        return (strtotime(substr($a, 0, 10)) < strtotime(substr($b, 0, 10))) ? -1 : 1;
    }

    public static function ClearLogs($by_cron = false): string
    {
        if ((COption::GetOptionInt("design2u.syncms", "aprixit_sync_type_start") == 1 && $by_cron) || (COption::GetOptionInt("design2u.syncms", "aprixit_sync_type_start") == 0 && !$by_cron)) {

            $dirs = array("detail_order_logs", "detail_product_logs", "detail_folder_logs", "detail_bundles_logs", "detail_quantity_logs", "detail_variant_logs");
            foreach ($dirs as $dir) {
                $log_files = self::GetLogFiles($dir);
                if (count($log_files) > 10) {
                    for ($i = 10; $i < count($log_files); $i++) {
                        unlink($_SERVER["DOCUMENT_ROOT"] . "/upload/design2u.syncms/logs/" . $dir . "/" . $log_files[$i]);
                    }
                }
            }

            $files = array("log_orders.txt", "log_products.txt", "log_discounts.txt", "log_folders.txt", "log_img.txt");
            foreach ($files as $file_log) {
                if (file_exists($_SERVER["DOCUMENT_ROOT"] . "/upload/design2u.syncms/logs/" . $file_log)) {
                    $text_log = file_get_contents($_SERVER["DOCUMENT_ROOT"] . "/upload/design2u.syncms/logs/" . $file_log);
                    if (strlen($text_log) > 100000) {
                        $res_text = substr($text_log, 0, 100000);
                        file_put_contents($_SERVER["DOCUMENT_ROOT"] . "/upload/design2u.syncms/logs/" . $file_log, $res_text);
                    }
                }
            }

            $listEntitiesLogsForDelete = [
                "bundles",
                "discounts",
                "images",
                "orders",
                "products",
                "quantity",
                "sections",
                "settings",
                "variants",
            ];

            $logDetailSaveCountDay = Option::get(Helper::MODULE_ID, 'logSaveCountDay', "5");
            $logSaveCountDay = Option::get(Helper::MODULE_ID, 'mainLogSaveCountDay', "10");
            foreach ($listEntitiesLogsForDelete as $codeEntity) {
                Logger::clearLogsByDate($logSaveCountDay, $logDetailSaveCountDay, $_SERVER['DOCUMENT_ROOT'], $codeEntity);
            }
        }

        return "CAprixitHelp::ClearLogs();";
    }

    public static function CheckStrCharset($str)
    {
        if (mb_strtoupper(LANG_CHARSET) == 'UTF-8' || empty($str)) {

            return $str;
        } else {

            return mb_convert_encoding($str, 'windows-1251', 'UTF-8');
        }
    }

    public static function httpGet($url)
    {
        $httpClient = new HttpClient();
        $httpClient->setHeader('Content-Type', 'application/json', true);
        $httpClient->setHeader('Accept-Encoding', 'gzip', true);
        $httpClient->setAuthorization(COption::GetOptionString("design2u.syncms", "aprixit_login"), COption::GetOptionString("design2u.syncms", "aprixit_pass"));
        $response = $httpClient->get($url);
        $res = Json::decode($response);

        return $res;
    }

    public static function GetUrlFolderMS()
    {
        $path = COption::GetOptionString('design2u.syncms', 'aprixit_sync_prod_folders_ms');
        if (!empty($path)) {
            $url = "entity/productfolder?filter=";
            $mass_path = explode("/", $path);
            if (count($mass_path) > 1) {
                $url .= "name=" . urlencode(array_pop($mass_path)) . ';';
                $url .= "pathName=" . urlencode(implode("/", $mass_path)) . ';';
            } else {
                $url .= "name=" . urlencode(array_pop($mass_path)) . ';';
            }
            $res = ApiMS::httpGet($url);

            return $res['rows'][0]['meta']['href'];
        } else {

            return "";
        }
    }

    public static function SetLogProducts($text, $also_admin_log = true): void
    {
        if (COption::GetOptionInt('design2u.syncms', 'aprixit_sync_prod_log') == 1) {
            if ($also_admin_log) {
                $text_admin = date('d.m.Y H:i:s') . ' - ' . $text . "<br />";
                $text_admin .= self::GetLogProducts();
                file_put_contents($_SERVER["DOCUMENT_ROOT"] . "/upload/design2u.syncms/logs/log_products.txt", $text_admin);
            }

            $put = '';
            if (is_array($text)) {
                $put .= date('d.m.Y H:i:s') . ' - ' . print_r($text, true) . "\r\n";
            } else {
                $put .= date('d.m.Y H:i:s') . ' - ' . $text . "\r\n";
            }
            file_put_contents($_SERVER["DOCUMENT_ROOT"] . "/upload/design2u.syncms/logs/detail_product_logs/" . date('d.m.Y') . ".txt", $put, FILE_APPEND);
        }
    }

    public static function GetLogProducts()
    {
        if (file_exists($_SERVER["DOCUMENT_ROOT"] . "/upload/design2u.syncms/logs/log_products.txt")) {

            return file_get_contents($_SERVER["DOCUMENT_ROOT"] . "/upload/design2u.syncms/logs/log_products.txt");
        } else {

            return "";
        }
    }

    public static function SetLogOrder($text, $also_admin_log = true): void
    {
        if (COption::GetOptionInt('design2u.syncms', 'aprixit_sync_order_log') == 1) {
            if ($also_admin_log) {
                $text_admin = date('d.m.Y H:i:s') . ' - ' . $text . "<br />";
                $text_admin .= self::GetLogOrder();
                file_put_contents($_SERVER["DOCUMENT_ROOT"] . "/upload/design2u.syncms/logs/log_orders.txt", $text_admin);
            }

            $put = '';
            if (is_array($text)) {
                $put .= date('d.m.Y H:i:s') . ' - ' . print_r($text, true) . "\r\n";
            } else {
                $put .= date('d.m.Y H:i:s') . ' - ' . $text . "\r\n";
            }
            file_put_contents($_SERVER["DOCUMENT_ROOT"] . "/upload/design2u.syncms/logs/detail_order_logs/" . date('d.m.Y') . ".txt", $put, FILE_APPEND);
        }
    }

    public static function GetLogOrder()
    {
        if (file_exists($_SERVER["DOCUMENT_ROOT"] . "/upload/design2u.syncms/logs/log_orders.txt")) {

            return file_get_contents($_SERVER["DOCUMENT_ROOT"] . "/upload/design2u.syncms/logs/log_orders.txt");
        } else {

            return "";
        }
    }
}

?>