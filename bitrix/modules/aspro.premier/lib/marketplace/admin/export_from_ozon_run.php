<?php
//<title>Wildberries</title>
/** @global CUser $USER */
/** @var int $IBLOCK_ID */
/** @var string $SETUP_SERVER_NAME */
/** @var string $SETUP_FILE_NAME */
/** @var array $V */
/** @var array|string $XML_DATA */
/** @var bool $firstStep */
/** @var int $CUR_ELEMENT_ID */
/** @var bool $finalExport */
/** @var bool $boolNeedRootSection */

/** @var int $intMaxSectionID */

use Bitrix\Main\Loader,
    Bitrix\Currency,
    Bitrix\Catalog,
    Bitrix\Main\Web\Json,
    Bitrix\Sale;

IncludeModuleLangFile($_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/catalog/export_yandex.php');
IncludeModuleLangFile($_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/aspro.premier/lib/marketplace/ozon.php');
IncludeModuleLangFile(__FILE__);

$SETUP_VARS_LIST = 'FILE_LOG_NAME,IBLOCK_ID,SITE_ID,V,XML_DATA,CLIENT_ID,API_KEY,CUSTOM_FILTER,SETUP_SERVER_NAME,COMPANY_NAME,SETUP_FILE_NAME,USE_HTTPS,FILTER_AVAILABLE,DISABLE_REFERERS,EXPORT_CHARSET,MAX_EXECUTION_TIME,CHECK_PERMISSIONS';
$INTERNAL_VARS_LIST = 'intMaxSectionID,boolNeedRootSection,arSectionIDs,arAvailGroups,curVendoreProp,USE_PRICES_WITH_DISCOUNT,NEED_UPLOAD_STORES,NEED_UPLOAD_PRICES,NEED_UPLOAD_PRODUCTS,stage';

$MAX_EXECUTION_TIME = (isset($MAX_EXECUTION_TIME) ? (int)$MAX_EXECUTION_TIME : 0);
$SETUP_SERVER_NAME = (isset($SETUP_SERVER_NAME) ? trim($SETUP_SERVER_NAME) : '');
$SITE_ID = (isset($SITE_ID) ? (string)$SITE_ID : '');
$CHECK_PERMISSIONS = (isset($CHECK_PERMISSIONS) && $CHECK_PERMISSIONS == 'Y' ? 'Y' : 'N');
$FILTER_AVAILABLE = (isset($FILTER_AVAILABLE) && $FILTER_AVAILABLE == 'Y');
$FILE_LOG_NAME = (isset($FILE_LOG_NAME) && $FILE_LOG_NAME) ? $FILE_LOG_NAME : 'ozon_' . date('d-m-Y') . '.txt';


$USE_PRICES_WITH_DISCOUNT = isset($USE_PRICES_WITH_DISCOUNT) && $USE_PRICES_WITH_DISCOUNT == 'Y';
$NEED_UPLOAD_STORES = isset($NEED_UPLOAD_STORES) && $NEED_UPLOAD_STORES == 'Y';
$NEED_UPLOAD_PRICES = isset($NEED_UPLOAD_PRICES) && $NEED_UPLOAD_PRICES == 'Y';
$NEED_UPLOAD_PRODUCTS = isset($NEED_UPLOAD_PRODUCTS) && $NEED_UPLOAD_PRODUCTS == 'Y';

if (!$CUSTOM_FILTER) {
    $CUSTOM_FILTER = '{}';
}

//if ($MAX_EXECUTION_TIME <= 0) {
    $MAX_EXECUTION_TIME = 0;
//}

$getAllResult = 'N';

if (defined('BX_CAT_CRON') && BX_CAT_CRON == true) {
    $MAX_EXECUTION_TIME = 0;
    $firstStep = true;
    $getAllResult = 'Y';
}

if (defined('CATALOG_EXPORT_NO_STEP') && CATALOG_EXPORT_NO_STEP == true) {
    $MAX_EXECUTION_TIME = 0;
    $firstStep = true;
    $getAllResult = 'Y';
}

if ($MAX_EXECUTION_TIME == 0) {
    set_time_limit(0);
}

global $USER;
$bTmpUserCreated = false;
if (!CCatalog::IsUserExists()) {
    $bTmpUserCreated = true;
    if (isset($USER)) {
        $USER_TMP = $USER;
    }
    $USER = new CUser();
}

$saleIncluded = Loader::includeModule('sale');
if ($saleIncluded) {
    Sale\DiscountCouponsManager::freezeCouponStorage();
}
\CCatalogDiscountSave::Disable();

/** ----------------------------------------------------------------------------------------------------------------- */

use Aspro\Premier\Marketplace\Run\Export_ozon\Main as Run;

$run = new Run($IBLOCK_ID, $CLIENT_ID);

// $rules = new CPremierCondition(); // bug parse with nested rules, e.x 2 or more property brands

// $rules = new Aspro\Premier\CustomFilter();
// $arFilter = $rules->parseCondition(Json::decode(htmlspecialchars_decode($CUSTOM_FILTER)), []);

$run->setOptions([
    // 'usePricesWithDiscount' => $USE_PRICES_WITH_DISCOUNT,
    // 'needUploadStores' => $NEED_UPLOAD_STORES,
    // 'needUploadPrices' => $NEED_UPLOAD_PRICES,
    // 'needUploadProducts' => $NEED_UPLOAD_PRODUCTS,
    'maxExecutionTime' => $MAX_EXECUTION_TIME,
    'startExecTime' => START_EXEC_TIME,
    'logFolder' => '/upload/mp-export-log/ozon_'.$PROFILE_ID,
    'logFileName' => $FILE_LOG_NAME,
    'serverName' => $SETUP_SERVER_NAME,
    'lastId' => $CUR_ELEMENT_ID,
    'stage' => $stage,
    'profileId' => $PROFILE_ID,
    'strActFileName' => $strActFileName,
    'priceType' => $PRICE_TYPE,
]);


$result = $run->export();

$CUR_ELEMENT_ID = $result['lastId'];
$stage = $result['stage'];

$finalExport = $result['finalExport'];

/*
if ($finalExport && file_exists($run->getALogPath())) {
    $strExportErrorMessage = 'See the log file <br />' . $run->getRLogPath();
}
*/

/** ----------------------------------------------------------------------------------------------------------------- */

\CCatalogDiscountSave::Enable();
if ($saleIncluded) {
    Sale\DiscountCouponsManager::unFreezeCouponStorage();
}

if ($bTmpUserCreated) {
    if (isset($USER_TMP)) {
        $USER = $USER_TMP;
        unset($USER_TMP);
    }
}

if (!$finalExport) {
    $run->redirect();
}