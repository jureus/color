<?
global $DB, $MESS, $APPLICATION;

use Bitrix\Main\Loader;

IncludeModuleLangFile(__FILE__);

Loader::includeModule("highloadblock");
Loader::includeModule("catalog");
Loader::includeModule("iblock");
Loader::includeModule("sale");

$DBType = strtolower($DB->type);

define ("IMG_DIR", $_SERVER["DOCUMENT_ROOT"]."/upload/design2u.syncms/img/");
define ("IMG_DIR_SECOND", $_SERVER["DOCUMENT_ROOT"]."/upload/design2u.syncms/img_second/");

CModule::AddAutoloadClasses(
	"design2u.syncms",
	[
        "CAprixitHelp" => "classes/general/help.php",
        "CAprixitPropsDB" => "classes/".$DBType."/props_db.php",
        "AprixitSyncProps" => "classes/general/get_props.php",
        "CSyncProducts" => "classes/general/from_ms_to_site.php",
        "CSyncOrders" => "classes/general/order_to_ms.php",
        "CSyncOrderToSite" => "classes/general/order_to_site.php",
        "CSyncDiscounts" => "classes/general/universal_sync_discounts.php",
        "StartSync" => "classes/general/sync_agent.php",
        "CSyncProductsToMs" => "classes/general/from_site_to_ms.php",
        "CSyncPaymentToSite" => "classes/general/payment_to_site.php",
        "CSyncPaymentToMS" => "classes/general/payment_to_ms.php",
        "CSyncDemandToSite" => "classes/general/demand_to_site.php",
        "CSyncDemandToMS" => "classes/general/demand_to_ms.php",
        "CSyncComplect" => "classes/general/complect.php",
        "CSyncQuantity" => "classes/general/quantity.php",
        "CSyncModifications" => "classes/general/modifications.php",
        "CSyncImages" => "classes/general/images.php",
    ]
);

?>