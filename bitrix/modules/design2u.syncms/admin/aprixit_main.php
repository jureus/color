<?
require_once($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_admin_before.php");
require_once($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/design2u.syncms/prolog.php");

use Bitrix\Main\UI\Extension;
use Bitrix\Main\Context;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Loader;
use Design2u\Syncms\Helper;

define('APRIX_ID_MODULE', "design2u.syncms");

if (Loader::includeModule(APRIX_ID_MODULE)) {

    IncludeModuleLangFile(__FILE__);

    $request = Context::getCurrent()->getRequest();

    global $APPLICATION;
    if ($APPLICATION->GetGroupRight(Helper::MODULE_ID) < "W") {
        $APPLICATION->AuthForm(Loc::getMessage("ACCESS_DENIED_AUTH"));
    }

    require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_admin_after.php");
    global $APPLICATION;
    $APPLICATION->SetTitle(Loc::getMessage('PAGE_TITLE'));
    ?>
    <div id="app"></div>
    <?
    Extension::load([
        "ui.buttons",
        "ui.buttons.icons",
        "ui.forms",
        "ui.progressbar",
        "aprix.ms-admin",
        "ui.icons.b24",
        "ui.alerts",
        "ui.progressbar",
        "ui.label"
    ]);
}

require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/epilog_admin.php");
