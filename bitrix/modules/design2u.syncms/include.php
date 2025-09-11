<?
global $DB, $MESS, $APPLICATION;

IncludeModuleLangFile(__FILE__);

$DBType = strtolower($DB->type);

define ("WORK_DIR", $_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/design2u.syncms/uploads/');
define ("COUNT_STEP_PRODUCT", COption::GetOptionInt('design2u.syncms', 'aprixit_sync_product_steps'));
define ("COUNT_STEP_BUNDLE", COption::GetOptionInt('design2u.syncms', 'aprixit_sync_bundle_steps'));
define ("COUNT_STEP_VARIANT", COption::GetOptionInt('design2u.syncms', 'aprixit_sync_variant_steps'));
define ("COUNT_STEP_QUANTITY", COption::GetOptionInt('design2u.syncms', 'aprixit_sync_quantity_steps'));
define ("COUNT_STEP_FOLDERS", COption::GetOptionInt('design2u.syncms', 'aprixit_sync_folder_steps'));
define ("COUNT_STEP_IMAGES", COption::GetOptionInt('design2u.syncms', 'aprixit_sync_images_steps'));
define ("IMG_DIR", $_SERVER["DOCUMENT_ROOT"]."/upload/design2u.syncms/img/");
define ("IMG_DIR_SECOND", $_SERVER["DOCUMENT_ROOT"]."/upload/design2u.syncms/img_second/");

CModule::AddAutoloadClasses(
	"design2u.syncms",
	array(
		"CAprixitHelp" => "classes/general/help.php",
		"ApiMS" => "classes/general/api_ms.php",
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
	)
);

?>