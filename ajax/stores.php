<?
use Bitrix\Main\Localization\Loc,
	Bitrix\Main\SystemException;

TSolution\Extensions::init('contacts');

$amount = json_decode($request['amount'], true) ?? [];
$amount = $GLOBALS['APPLICATION']->ConvertCharsetArray($amount, 'UTF-8', SITE_CHARSET);

if ($amount["ID"] <= 0) {
    throw new SystemException(Loc::getMessage('ERROR_ID_ELEMENT'));
}

$arFields = $amount['PARAMS']['FIELDS'] ?: [];
$arUserFields = $amount['PARAMS']['USER_FIELDS'] ?: [];
$isSet = (!empty($amount['IS_SET']) && $amount['IS_SET'] === 'Y');
$setItems = $amount['SET_ITEMS'] ?? [];
?>
<?$APPLICATION->IncludeComponent(
    "bitrix:catalog.store.amount",
    "popup",
    array(
        "PER_PAGE" => "10",
        "ELEMENT_ID" => $amount["ID"],
        "MAIN_TITLE"  =>  $amount['PARAMS']["TITLE"],
        "STORE_PATH"  =>  $amount['PARAMS']["PATH"],
        "CACHE_GROUPS" => "Y",
        "CACHE_TYPE" => "N",
        "SHOW_EMPTY_STORE" => $amount['PARAMS']['SHOW_EMPTY'],
        "SHOW_GENERAL_STORE_INFORMATION" => $amount['PARAMS']['SHOW_GENERAL'],
        "USE_MIN_AMOUNT" => $amount['PARAMS']["USE_MIN"],
        "MIN_AMOUNT" => $amount['PARAMS']["MIN"],
        "FIELDS" => $arFields,
        "USER_FIELDS" => $arUserFields,
        "USE_STORE_PHONE" => in_array('PHONE', $arFields) ? "Y" : "N",
        "STORES" => $amount['STORES'],
        "STORES_FILTER" => $amount['PARAMS']['FILTER'],
        "STORES_FILTER_ORDER" => $amount['PARAMS']['ORDER'] ?: [],
        "IS_SET" => $isSet ? 'Y' : 'N',
        "SET_ITEMS" => $setItems,
    ),
    false
);?>
<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/epilog_after.php");
?>