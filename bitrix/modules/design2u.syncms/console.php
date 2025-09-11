<?php

use Bitrix\Main\Config\Option;
use Bitrix\Main\Loader;
use Design2u\Syncms\Helper;

define("NOT_CHECK_PERMISSIONS", true);
define("NO_AGENT_CHECK", true);

$_SERVER["DOCUMENT_ROOT"] = __DIR__ . '/../../..';

require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php");

if (Loader::includeModule("design2u.syncms")) {
//    Option::set(Helper::MODULE_ID, "isShutDownAgents", "Y");
    print_r("Step before: " . Option::get(Helper::MODULE_ID, "aprixit_sync_start_prod"));
    StartSync::StartFolders();
    StartSync::StartProducts();
    StartSync::StartModifications();
    StartSync::StartBundles();
    StartSync::StartQuantity();
    print_r("Step before: " . Option::get(Helper::MODULE_ID, "aprixit_sync_start_prod"));
}