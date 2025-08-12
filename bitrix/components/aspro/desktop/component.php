<?php
/**
 * Bitrix Framework.
 *
 * @copyright 2001-2023 Bitrix
 */

/*
 * Bitrix vars
 * @global CUser $USER
 * @global CMain $APPLICATION
 * @global CDatabase $DB
 * @param array $arParams
 * @param array $arResult
 * @param CBitrixComponent $this
 */

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    exit;
}

use Aspro\Analyticsorder\Dashboard;
use Aspro\Analyticsorder\Widget;
use Bitrix\Main\Loader;

if (!Loader::includeModule('aspro.analyticsorder')) {
    exit;
}
$this->setFrameMode(false);

$arParams['ID'] = (isset($arParams['ID']) ? preg_replace('/[^a-z0-9_]/i', '', $arParams['ID']) : 'gdholder');

$context = Bitrix\Main\Application::getInstance()->getContext();
$request = $context->getRequest();
$arPost = $request->getPostList()->getValues();

/*
if ($arParams["MULTIPLE"] == "Y")
{
    $arParams["DESKTOP_PAGE"] = (int)($_REQUEST['dt_page'] ?? 0);
}

if (
    in_array($arParams["MODE"], array("SU", "SG"))
    && $arParams["DEFAULT_ID"] <> ''
)
{
    $arUserOptionsDefault = CUserOptions::GetOption("intranet", "~gadgets_".$arParams["DEFAULT_ID"], false, 0);
    if (!$arUserOptionsDefault)
    {
        $arTmp = explode("_", $arParams["DEFAULT_ID"]);
        if (count($arTmp) == 3)
        {
            $DefaultIDWOS = implode("_", array_slice($arTmp, 0, 2));
            $arUserOptionsDefaultWOS = CUserOptions::GetOption("intranet", "~gadgets_".$DefaultIDWOS, false, 0);
            if ($arUserOptionsDefaultWOS)
            {
                CUserOptions::SetOption("intranet", "~gadgets_".$arParams["DEFAULT_ID"], $arUserOptionsDefaultWOS, false, 0);
            }
        }
    }

    $arUserOptionsEntity = CUserOptions::GetOption("intranet", "~gadgets_".$arParams["ID"], false, 0);
    if (!$arUserOptionsEntity)
    {
        $arTmp = explode("_", $arParams["ID"]);
        if (count($arTmp) == 4)
        {
            $IDWOS = implode("_", array_merge(array_slice($arTmp, 0, 2), array($arTmp[3])));

            $arUserOptionsDefaultWOS = CUserOptions::GetOption("intranet", "~gadgets_".$IDWOS, false, 0);
            if ($arUserOptionsDefaultWOS)
            {
                CUserOptions::SetOption("intranet", "~gadgets_".$arParams["ID"], $arUserOptionsDefaultWOS, false, 0);
            }
        }
    }
}

if (array_key_exists("DEFAULT_ID", $arParams) && trim($arParams["DEFAULT_ID"]) <> '')
{
    $user_option_id = 0;
    $arUserOptionsDefault = CUserOptions::GetOption("intranet", "~gadgets_".$arParams["DEFAULT_ID"], false, 0);
}
else
{*/
$user_option_id = false;
$arParams['DEFAULT_ID'] = false;
$arUserOptionsDefault = false;
// }

if (
    !array_key_exists('GADGETS_FIXED', $arParams)
    || !is_array($arParams['GADGETS_FIXED'])
) {
    $arParams['GADGETS_FIXED'] = [];
}

$culture = Bitrix\Main\Context::getCurrent()->getCulture();

$arParams['DATE_TIME_FORMAT'] = $arParams['DATE_TIME_FORMAT'] ?? $culture->getFullDateFormat();
$arParams['DATE_FORMAT'] = $arParams['DATE_FORMAT'] ?? $culture->getLongDateFormat();
$arParams['DATE_FORMAT_NO_YEAR'] = $arParams['DATE_FORMAT_NO_YEAR'] ?? $culture->getDayMonthFormat();

$arParams['G_LIFE_ACTIVE_DATE_FORMAT'] = $arParams['G_LIFE_ACTIVE_DATE_FORMAT'] ?? $culture->getLongDateFormat();
$arParams['G_OFFICIAL_ACTIVE_DATE_FORMAT'] = $arParams['G_OFFICIAL_ACTIVE_DATE_FORMAT'] ?? $culture->getLongDateFormat();
$arParams['GU_BLOG_DATE_TIME_FORMAT'] = $arParams['GU_BLOG_DATE_TIME_FORMAT'] ?? $culture->getDayMonthFormat();
$arParams['GU_FORUM_DATE_TIME_FORMAT'] = $arParams['GU_FORUM_DATE_TIME_FORMAT'] ?? $culture->getDayMonthFormat();
$arParams['GU_WORKGROUPS_DATE_TIME_FORMAT'] = $arParams['GU_WORKGROUPS_DATE_TIME_FORMAT'] ?? $culture->getDayMonthFormat();

$arResult = [];

if ($USER->IsAuthorized() && $APPLICATION->GetFileAccessPermission($APPLICATION->GetCurPage(true)) > 'R' && !$arParams['DEFAULT_ID']) {
    $arResult['PERMISSION'] = 'X';
} elseif (
    $USER->IsAuthorized()
    && $arParams['DEFAULT_ID']
    && (
        $USER->IsAdmin()
        || (
            CModule::IncludeModule('socialnetwork')
            && CSocNetUser::IsCurrentUserModuleAdmin()
        )
    )
) {
    $arResult['PERMISSION'] = 'X';
} elseif ($USER->IsAuthorized() && 'Y' == $arParams['CAN_EDIT']) {
    $arResult['PERMISSION'] = 'W';
} else {
    $arResult['PERMISSION'] = 'R';
}

$arParams['PERMISSION'] = $arResult['PERMISSION'];
$arResult['DEFAULT_COLUMNS'] = 12;

if ($USER->IsAuthorized() && $arResult['PERMISSION'] > 'R' && check_bitrix_sessid()) {
    if ($request->isPost()) {
        if (isset($arPost['holderid']) && $arPost['holderid'] == $arParams['ID']) {
            $gdid = $arPost['gid'] ?? '';
            $p = mb_strpos($gdid, '@');
            if (false === $p) {
                $gadget_id = $gdid;
                $gdid = $gdid.'@'.rand();
            } else {
                $gadget_id = mb_substr($gdid, 0, $p);
            }

            $arGadget = Widget::GetById($gadget_id);
            if (
                $arGadget
                && (
                    !is_array($arParams['GADGETS'])
                    || in_array($arGadget['ID'], $arParams['GADGETS'])
                    || in_array('ALL', $arParams['GADGETS'])
                )
            ) {
                $arUserOptions = [];
                if (
                    'add' == $arPost['action']
                    || 'update' == $arPost['action']
                ) {
                    $arUserOptions = CUserOptions::GetOption('intranet', '~gadgets_'.$arParams['ID'], $arUserOptionsDefault, $user_option_id);

                    if (
                        'Y' == $arParams['MULTIPLE']
                        && array_key_exists($arParams['DESKTOP_PAGE'], $arUserOptions)
                    ) {
                        $arUserOptionsTmp = $arUserOptions;
                        $arUserOptions = $arUserOptions[$arParams['DESKTOP_PAGE']];
                    }

                    if (!$arUserOptions && !$user_option_id) {
                        if (in_array($APPLICATION->GetCurPage(), [SITE_DIR.'index.php', SITE_DIR, '/'])) {
                            $tmp_desktop_id = 'mainpage';
                        } elseif (in_array($APPLICATION->GetCurPage(), [SITE_DIR.'desktop.php', '/desktop.php'])) {
                            $tmp_desktop_id = 'dashboard';
                        }

                        if ($tmp_desktop_id) {
                            $arUserOptions = CUserOptions::GetOption('intranet', '~gadgets_'.$tmp_desktop_id);
                        }
                    }
                    if (!isset($arUserOptions['GADGETS']) || !is_array($arUserOptions['GADGETS'])) {
                        $arUserOptions['GADGETS'] = [];
                    }
                }

                if (isset($arPost['action']) && 'add' === $arPost['action']) {
                    $bUniqueGadgetAlreadyUsed = false;
                    foreach ($arUserOptions['GADGETS'] as $tempid => $tempgadget) {
                        $p = mb_strpos($tempid, '@');
                        $gadget_id_tmp = (false === $p ? $tempid : mb_substr($tempid, 0, $p));

                        if ($gadget_id_tmp == $gadget_id) {
                            $arGadget = Widget::GetById($gadget_id_tmp);
                            if (
                                array_key_exists('UNIQUE', $arGadget)
                                && $arGadget['UNIQUE']
                            ) {
                                $bUniqueGadgetAlreadyUsed = true;
                            }
                        }

                        if (0 == $tempgadget['COLUMN']) {
                            ++$arUserOptions['GADGETS'][$tempid]['ROW'];
                        }
                    }

                    if (!$bUniqueGadgetAlreadyUsed) {
                        $arUserOptions['GADGETS'][$gdid] = ['COLUMN' => 0, 'ROW' => 0];

                        if ('Y' == $arParams['MULTIPLE']) {
                            $arUserOptionsTmp[$arParams['DESKTOP_PAGE']] = $arUserOptions;
                            $arUserOptions = $arUserOptionsTmp;
                        }
                        CUserOptions::SetOption('intranet', '~gadgets_'.$arParams['ID'], $arUserOptions, false, $user_option_id);
                    }
                    LocalRedirect($_SERVER['REQUEST_URI']);
                } elseif (isset($arPost['action']) && 'update' == $arPost['action']) {
                    $arUserOptions['GADGETS'][$gdid]['SETTINGS'] = $_POST['settings'];

                    if ('Y' == $arParams['MULTIPLE']) {
                        $arUserOptionsTmp[$arParams['DESKTOP_PAGE']] = $arUserOptions;
                        $arUserOptions = $arUserOptionsTmp;
                    }

                    CUserOptions::SetOption('intranet', '~gadgets_'.$arParams['ID'], $arUserOptions, false, $user_option_id);

                    LocalRedirect($_SERVER['REQUEST_URI']);
                }
            }
        }
    }
}

$gdAjax = (string) ($arPost['gd_ajax'] ?? '');
if ($gdAjax === $arParams['ID']) {
    if ($USER->IsAuthorized() && $arResult['PERMISSION'] > 'R' && check_bitrix_sessid()) {
        $APPLICATION->RestartBuffer();

        $gdAjaxAction = (string) ($arPost['gd_ajax_action'] ?? '');
        switch ($gdAjaxAction) {
            case 'get_settings':
                $gdid = $_REQUEST['gid'];

                $p = strpos($gdid, '@');
                if (false === $p) {
                    break;
                }

                $gadget_id = mb_substr($gdid, 0, $p);

                // closed by an admin
                if (is_array($arParams['GADGETS']) && !in_array($gadget_id, $arParams['GADGETS']) && !in_array('ALL', $arParams['GADGETS'])) {
                    break;
                }

                // get user settings of the gadget
                $arGadget = Widget::GetById($gadget_id, true, $arParams);

                if ($arGadget) {
                    // get params values
                    $arGadgetParams = $arGadget['USER_PARAMETERS'];
                    foreach ($arParams as $id => $p) {
                        $pref = 'GU_'.$gadget_id.'_';
                        $idParam = substr($id, strlen($pref));
                        if (0 === strpos($id, $pref) && isset($arGadgetParams[$idParam])) {
                            $arGadgetParams[$idParam]['VALUE'] = $p;
                        }
                    }

                    foreach (Widget::getSettings($gadget_id, $arParams) as $p => $v) {
                        if (isset($arGadgetParams[$p])) {
                            $arGadgetParams[$p]['VALUE'] = $v;
                        }
                    }

                    echo CUtil::PhpToJSObject($arGadgetParams);
                }
                break;

            case 'clear_settings':
                if (!Dashboard::isColumnsEqualDefaultColumns($arPost['gd_columns'])) {
                    $gdAjax .= Dashboard::appendWithColumns($arPost['gd_columns']);
                }

                CUserOptions::DeleteOption('intranet', '~gadgets_'.$gdAjax, false, $user_option_id);
                if (
                    in_array($arParams['MODE'], ['SU', 'SG'])
                    && '' != $arParams['DEFAULT_ID']
                ) {
                    $arTmp = explode('_', $arParams['ID']);
                    if (4 == count($arTmp)) {
                        $IDWOS = implode('_', array_merge(array_slice($arTmp, 0, 2), [$arTmp[3]]));
                        CUserOptions::DeleteOption('intranet', '~gadgets_'.$IDWOS, false, 0);
                    }
                }

                // send statistics
                if(\Aspro\Analyticsorder\GS::isEnabled()){
                    if(\Aspro\Analyticsorder\GS::register()){
                        \Aspro\Analyticsorder\GS::sendData(
                            \Aspro\Analyticsorder\GS::mkData(array('sites', 'options'))
                        );
                    }
                }

                break;
        }
    } else {
        echo GetMessage('CMDESKTOP_AUTH_ERR');
    }
    CMain::FinalActions();
}

$arResult['GADGETS'] = [];
$arResult['ID'] = $arParams['ID'];
$arParams['UPD_URL'] = $arResult['UPD_URL'] = POST_FORM_ACTION_URI;

$parts = explode('?', $arResult['UPD_URL'], 2);
if (2 == count($parts)) {
    $string = $parts[0].'?';
    $arTmp = [];
    $params = explode('&', $parts[1]);
    foreach ($params as $param) {
        $tmp = explode('=', $param);
        if (2 == count($tmp)) {
            if ('logout' != $tmp[0]) {
                $arTmp[] = $param;
            }
        } else {
            $arTmp[] = $param;
        }
    }
    $string .= implode('&', $arTmp);
    $arParams['UPD_URL'] = $arResult['UPD_URL'] = $string;
}

$arGDList = [];

$arUserOptions = Widget::readSettings($arParams);

$arResult['DESKTOPS'] = [];

$arResult['COLS'] = 0;
if (is_array($arUserOptions) && array_key_exists('COLS', $arUserOptions)) {
    $arResult['COLS'] = (int) $arUserOptions['COLS'];
}

if ($arResult['COLS'] <= 0) {
    $arResult['COLS'] = (
        intval($arParams['COLUMNS']) > 0
        && intval($arParams['COLUMNS']) < 10
    )
        ? intval($arParams['COLUMNS'])
        : 3;
}

if (
    is_array($arUserOptions)
    && array_key_exists('arCOLUMN_WIDTH', $arUserOptions)
    && is_array($arUserOptions['arCOLUMN_WIDTH'])
) {
    for ($i = 0, $intCount = count($arUserOptions['arCOLUMN_WIDTH']); $i < $intCount; ++$i) {
        $arResult['COLUMN_WIDTH'][$i] = htmlspecialcharsbx($arUserOptions['arCOLUMN_WIDTH'][$i]);
    }
} else {
    for ($i = 0; $i < $arResult['COLS']; ++$i) {
        $arResult['COLUMN_WIDTH'][$i] = htmlspecialcharsbx($arParams['COLUMN_WIDTH_'.$i]);
    }
}

if (
    is_array($arUserOptions)
    && array_key_exists('NAME', $arUserOptions)
    && '' != $arUserOptions['NAME']
) {
    $arResult['DESKTOP_NAME'] = $arUserOptions['NAME'];
}

$arGroups = [
    'other' => [
        'NAME' => GetMessage('CMDESKTOP_GROUP_OTHER'),
        'DESCRIPTION' => GetMessage('CMDESKTOP_GROUP_OTHER_DESCR'),
        'GADGETS' => [],
    ],
    'admin_content' => [
        'NAME' => GetMessage('CMDESKTOP_GROUP_ADMIN_CONTENT'),
        'DESCRIPTION' => GetMessage('CMDESKTOP_GROUP_ADMIN_CONTENT_DESCR'),
        'GADGETS' => [],
    ],
    'admin_services' => [
        'NAME' => GetMessage('CMDESKTOP_GROUP_ADMIN_SERVICES'),
        'DESCRIPTION' => GetMessage('CMDESKTOP_GROUP_ADMIN_SERVICES_DESCR'),
        'GADGETS' => [],
    ],
    'admin_store' => [
        'NAME' => GetMessage('CMDESKTOP_GROUP_ADMIN_STORE'),
        'DESCRIPTION' => GetMessage('CMDESKTOP_GROUP_ADMIN_STORE_DESCR'),
        'GADGETS' => [],
    ],
    'admin_statistics' => [
        'NAME' => GetMessage('CMDESKTOP_GROUP_ADMIN_STATISTICS'),
        'DESCRIPTION' => GetMessage('CMDESKTOP_GROUP_ADMIN_STATISTICS_DESCR'),
        'GADGETS' => [],
    ],
    'admin_settings' => [
        'NAME' => GetMessage('CMDESKTOP_GROUP_ADMIN_SETTINGS'),
        'DESCRIPTION' => GetMessage('CMDESKTOP_GROUP_ADMIN_SETTINGS_DESCR'),
        'GADGETS' => [],
    ],
    'aspro_orders' => [
        'NAME' => GetMessage('CMDESKTOP_GROUP_ASPRO_ORDERS'),
        'DESCRIPTION' => GetMessage('CMDESKTOP_GROUP_ASPRO_ORDERS'),
        'GADGETS' => [],
    ],
];

foreach (GetModuleEvents('aspro.analyticsorder', 'OnFillGadgetGroups', true) as $arEvent) {
    ExecuteModuleEventEx($arEvent, [&$arGroups]);
}

$arResult['ALL_GADGETS'] = [];
$arGadgets = Widget::GetList(true);

foreach ($arGadgets as $gadget) {
    // skip if prohibited by settings
    if (is_array($arParams['GADGETS']) && !in_array($gadget['ID'], $arParams['GADGETS']) && !in_array('ALL', $arParams['GADGETS'])) {
        continue;
    }

    if ('SU' != $arParams['MODE'] && 'SG' != $arParams['MODE'] && ((isset($gadget['SU_ONLY']) && true == $gadget['SU_ONLY']) || (isset($gadget['SG_ONLY']) && true == $gadget['SG_ONLY']))) {
        continue;
    }
    if (isset($gadget['OO_ONLY']) && true == $gadget['OO_ONLY'] && !$USER->CanDoOperation('view_other_settings')) {
        continue;
    }
    if ('AI' != $arParams['MODE'] && true == $gadget['AI_ONLY']) {
        continue;
    }

    if ('SU' == $arParams['MODE'] && true != $gadget['SU_ONLY'] && true != $gadget['SU']) {
        continue;
    }

    if ('SG' == $arParams['MODE'] && true != $gadget['SG_ONLY'] && true != $gadget['SG']) {
        continue;
    }

    if ('AI' == $arParams['MODE'] && isset($gadget['AI_ONLY']) && true != $gadget['AI_ONLY'] && true != $gadget['AI']) {
        continue;
    }

    if (isset($gadget['DISABLED']) && true === $gadget['DISABLED']) {
        continue;
    }
    if (isset($gadget['EXTRANET_ONLY']) && true == $gadget['EXTRANET_ONLY'] && (!CModule::IncludeModule('extranet') || !CExtranet::IsExtranetSite())) {
        continue;
    }
    if (isset($gadget['SEARCH_ONLY']) && true == $gadget['SEARCH_ONLY'] && !IsModuleInstalled('search')) {
        continue;
    }
    if (isset($gadget['FORUM_ONLY']) && true == $gadget['FORUM_ONLY'] && !IsModuleInstalled('forum')) {
        continue;
    }
    if (isset($gadget['BLOG_ONLY']) && true == $gadget['BLOG_ONLY'] && !IsModuleInstalled('blog')) {
        continue;
    }
    if (isset($gadget['PHOTOGALLERY_ONLY']) && true == $gadget['PHOTOGALLERY_ONLY'] && !IsModuleInstalled('photogallery')) {
        continue;
    }
    if (isset($gadget['WEBDAV_ONLY']) && true == $gadget['WEBDAV_ONLY'] && !IsModuleInstalled('webdav')) {
        continue;
    }
    if (isset($gadget['DISK_ONLY']) && true == $gadget['DISK_ONLY'] && !IsModuleInstalled('disk')) {
        continue;
    }
    if (isset($gadget['SALE_ONLY']) && true == $gadget['SALE_ONLY'] && !IsModuleInstalled('sale')) {
        continue;
    }
    if (isset($gadget['SALE_ONLY']) && true == $gadget['SALE_ONLY'] && isset($gadget['AI_ONLY']) && true == $gadget['AI_ONLY'] && 'D' == $APPLICATION->GetGroupRight('sale')) {
        continue;
    }
    if (isset($gadget['STATISTIC_ONLY']) && true == $gadget['STATISTIC_ONLY'] && !IsModuleInstalled('statistic')) {
        continue;
    }
    if (isset($gadget['STATISTIC_ONLY']) && true == $gadget['STATISTIC_ONLY'] && isset($gadget['AI_ONLY']) && true == $gadget['AI_ONLY'] && 'D' == $APPLICATION->GetGroupRight('statistic')) {
        continue;
    }
    if (isset($gadget['IBLOCK_ONLY']) && true == $gadget['IBLOCK_ONLY'] && !IsModuleInstalled('iblock')) {
        continue;
    }
    if (isset($gadget['LANGUAGE_ONLY_RU']) && true == $gadget['LANGUAGE_ONLY_RU'] && LANGUAGE_ID != 'ru') {
        continue;
    }
    if (isset($gadget['IBLOCK_ONLY']) && true == $gadget['IBLOCK_ONLY'] && isset($gadget['AI_ONLY']) && true == $gadget['AI_ONLY']) {
        if (CModule::IncludeModule('iblock')) {
            $dbIBlock = CIBlock::GetList([], ['MIN_PERMISSION' => (IsModuleInstalled('workflow') ? 'U' : 'W')]);
            $arIBlock = $dbIBlock->Fetch();
        } else {
            $arIBlock = false;
        }

        if (!$arIBlock) {
            continue;
        }
    }
    if (
        isset($gadget['SUPPORT_ONLY']) && true == $gadget['SUPPORT_ONLY']
        && (
            !CModule::IncludeModule('support')
            || !$USER->IsAuthorized()
            || (!CTicket::IsSupportClient() && !CTicket::IsAdmin() && !CTicket::IsSupportTeam())
        )
    ) {
        continue;
    }
    if (isset($gadget['WIKI_ONLY']) && true == $gadget['WIKI_ONLY'] && !IsModuleInstalled('wiki')) {
        continue;
    }
    if (isset($gadget['CRM_ONLY']) && true == $gadget['CRM_ONLY'] && !IsModuleInstalled('crm')) {
        continue;
    }
    if (isset($gadget['VOTE_ONLY']) && true == $gadget['VOTE_ONLY'] && (!IsModuleInstalled('vote') || !CBXFeatures::IsFeatureEnabled('Vote'))) {
        continue;
    }
    if (isset($gadget['TASKS_ONLY']) && true == $gadget['TASKS_ONLY'] && !CBXFeatures::IsFeatureEnabled('Tasks')) {
        continue;
    }
    if (isset($gadget['MESSENGER_ONLY']) && true == $gadget['MESSENGER_ONLY'] && !CBXFeatures::IsFeatureEnabled('WebMessenger')) {
        continue;
    }
    if (isset($gadget['ABSENCE_ONLY']) && true == $gadget['ABSENCE_ONLY'] && !CBXFeatures::IsFeatureEnabled('StaffAbsence')) {
        continue;
    }
    if (isset($gadget['STAFF_CHANGES_ONLY']) && true == $gadget['STAFF_CHANGES_ONLY'] && !CBXFeatures::IsFeatureEnabled('StaffChanges')) {
        continue;
    }
    if (isset($gadget['COMMON_DOCS_ONLY']) && true == $gadget['COMMON_DOCS_ONLY'] && !CBXFeatures::IsFeatureEnabled('CommonDocuments')) {
        continue;
    }
    if (isset($gadget['COMPANY_PHOTO_ONLY']) && true == $gadget['COMPANY_PHOTO_ONLY'] && !CBXFeatures::IsFeatureEnabled('CompanyPhoto')) {
        continue;
    }
    if (isset($gadget['COMPANY_CALENDAR_ONLY']) && true == $gadget['COMPANY_CALENDAR_ONLY'] && !CBXFeatures::IsFeatureEnabled('CompanyCalendar')) {
        continue;
    }
    if (isset($gadget['CALENDAR_ONLY']) && true == $gadget['CALENDAR_ONLY'] && !CBXFeatures::IsFeatureEnabled('Calendar')) {
        continue;
    }
    if (isset($gadget['COMPANY_VIDEO_ONLY']) && true == $gadget['COMPANY_VIDEO_ONLY'] && !CBXFeatures::IsFeatureEnabled('CompanyVideo')) {
        continue;
    }
    if (isset($gadget['WORKGROUPS_ONLY']) && true == $gadget['WORKGROUPS_ONLY'] && !CBXFeatures::IsFeatureEnabled('Workgroups')) {
        continue;
    }
    if (isset($gadget['FRIENDS_ONLY']) && true == $gadget['FRIENDS_ONLY'] && !CBXFeatures::IsFeatureEnabled('Friends')) {
        continue;
    }

    if ($USER->IsAuthorized() && $arResult['PERMISSION'] < 'W' && true == $gadget['SELF_PROFILE_ONLY'] && 'SU' == $arParams['MODE'] && intval($arParams['USER_ID']) > 0 && $arParams['USER_ID'] != $USER->GetID()) {
        continue;
    }

    if (isset($gadget['BLOG_ONLY']) && true == $gadget['BLOG_ONLY'] && isset($gadget['SU_ONLY']) && true == $gadget['SU_ONLY'] && intval($arParams['USER_ID']) > 0 && CModule::IncludeModule('socialnetwork') && !CSocNetFeatures::IsActiveFeature(SONET_ENTITY_USER, $arParams['USER_ID'], 'blog')) {
        continue;
    }

    if (isset($gadget['BLOG_ONLY']) && true == $gadget['BLOG_ONLY'] && isset($gadget['SG_ONLY']) && true == $gadget['SG_ONLY'] && intval($arParams['SOCNET_GROUP_ID']) > 0 && CModule::IncludeModule('socialnetwork') && !CSocNetFeatures::IsActiveFeature(SONET_ENTITY_GROUP, $arParams['SOCNET_GROUP_ID'], 'blog')) {
        continue;
    }

    if (isset($gadget['FORUM_ONLY']) && true == $gadget['FORUM_ONLY'] && isset($gadget['SU_ONLY']) && true == $gadget['SU_ONLY'] && intval($arParams['USER_ID']) > 0 && CModule::IncludeModule('socialnetwork') && !CSocNetFeatures::IsActiveFeature(SONET_ENTITY_USER, $arParams['USER_ID'], 'forum')) {
        continue;
    }

    if (isset($gadget['FORUM_ONLY']) && true == $gadget['FORUM_ONLY'] && isset($gadget['SG_ONLY']) && true == $gadget['SG_ONLY'] && intval($arParams['SOCNET_GROUP_ID']) > 0 && CModule::IncludeModule('socialnetwork') && !CSocNetFeatures::IsActiveFeature(SONET_ENTITY_GROUP, $arParams['SOCNET_GROUP_ID'], 'forum')) {
        continue;
    }

    if (isset($gadget['SEARCH_ONLY']) && true == $gadget['SEARCH_ONLY'] && isset($gadget['SU_ONLY']) && true == $gadget['SU_ONLY'] && intval($arParams['USER_ID']) > 0 && CModule::IncludeModule('socialnetwork') && !CSocNetFeatures::IsActiveFeature(SONET_ENTITY_USER, $arParams['USER_ID'], 'search')) {
        continue;
    }

    if (isset($gadget['SEARCH_ONLY']) && true == $gadget['SEARCH_ONLY'] && isset($gadget['SG_ONLY']) && true == $gadget['SG_ONLY'] && intval($arParams['SOCNET_GROUP_ID']) > 0 && CModule::IncludeModule('socialnetwork') && !CSocNetFeatures::IsActiveFeature(SONET_ENTITY_GROUP, $arParams['SOCNET_GROUP_ID'], 'search')) {
        continue;
    }

    if (
        isset($gadget['WIKI_ONLY'])
        && true == $gadget['WIKI_ONLY']
        && isset($gadget['SG_ONLY'])
        && true == $gadget['SG_ONLY']
        && isset($arParams['SOCNET_GROUP_ID'])
        && intval($arParams['SOCNET_GROUP_ID']) > 0
        && CModule::IncludeModule('socialnetwork')
        && (
            !CSocNetFeatures::IsActiveFeature(SONET_ENTITY_GROUP, $arParams['SOCNET_GROUP_ID'], 'wiki')
            || !CSocNetFeaturesPerms::CanPerformOperation($USER->GetID(), SONET_ENTITY_GROUP, $arParams['SOCNET_GROUP_ID'], 'wiki', 'view', CSocNetUser::IsCurrentUserModuleAdmin())
        )
    ) {
        continue;
    }

    if (!isset($gadget['GROUP']['ID']) || '' == $gadget['GROUP']['ID']) {
        $gadget['GROUP']['ID'] = 'other';
    }

    if (
        !isset($gadget['TOTALLY_FIXED'])
        || !$gadget['TOTALLY_FIXED']
    ) {
        if (!isset($gadget['GROUP']['ID']) || !is_array($gadget['GROUP']['ID'])) {
            $arGroups[$gadget['GROUP']['ID']]['GADGETS'][] = $gadget['ID'];
        } else {
            foreach ($gadget['GROUP']['ID'] as $group_id) {
                if (
                    (
                        in_array($arParams['MODE'], ['SU', 'SG'])
                        && 'sonet' != $group_id
                    )
                    || (
                        !in_array($arParams['MODE'], ['SU', 'SG'])
                        && 'sonet' == $group_id
                    )
                    || (
                        'AI' == $arParams['MODE']
                        && 'admin' != $group_id
                    )
                    || (
                        'AI' != $arParams['MODE']
                        && 'admin' == $group_id
                    )
                ) {
                    continue;
                }

                $arGroups[$group_id]['GADGETS'][] = $gadget['ID'];
            }
        }
    }

    $arResult['ALL_GADGETS'][$gadget['ID']] = $gadget;
}

$arResult['GROUPS'] = [];
foreach ($arGroups as $arGroup) {
    if (!empty($arGroup['GADGETS'])) {
        $arResult['GROUPS'][] = $arGroup;
    }
}

$arResult['GADGETS'] = [];
$arResult['GADGETS_LIST'] = [];
for ($i = 0; $i < $arResult['COLS']; ++$i) {
    $arResult['GADGETS'][$i] = [];
}

// saved layout
if (is_array($arUserOptions)) {
    $bForceRedirect = false;
    if (array_key_exists('GADGETS', $arUserOptions) && is_array($arUserOptions['GADGETS'])) {
        foreach ($arUserOptions['GADGETS'] as $gdid => $gadgetUserSettings) {
            $gadgetUserSettings = $arUserOptions['GADGETS'][$gdid];

            $p = mb_strpos($gdid, '@');
            if (false === $p) {
                $gadget_id = $gdid;
                $gdid = $gdid.'@'.rand();
            } else {
                $gadget_id = mb_substr($gdid, 0, $p);
            }

            if (isset($arResult['ALL_GADGETS'][$gadget_id]) && $arResult['ALL_GADGETS'][$gadget_id]) {
                $arGadgetParams = $gadgetUserSettings['SETTINGS'] ?? [];

                $arGadget = $arResult['ALL_GADGETS'][$gadget_id];
                foreach ($arParams as $id => $p) {
                    $pref = 'G_'.$gadget_id.'_';
                    if (0 === mb_strpos($id, $pref)) {
                        $arGadgetParams[mb_substr($id, mb_strlen($pref))] = $p;
                    }

                    $pref = 'GU_'.$gadget_id.'_';
                    if (0 === mb_strpos($id, $pref) && !isset($arGadgetParams[mb_substr($id, mb_strlen($pref))])) {
                        $arGadgetParams[mb_substr($id, mb_strlen($pref))] = $p;
                    }
                }

                if (intval($gadgetUserSettings['COLUMN']) <= 0 || intval($gadgetUserSettings['COLUMN']) >= $arResult['COLS']) {
                    $gadgetUserSettings['COLUMN'] = 0;
                }

                $arGCol = &$arResult['GADGETS'][$gadgetUserSettings['COLUMN']];

                if (isset($arGCol[$gadgetUserSettings['ROW']])) {
                    ksort($arGCol, SORT_NUMERIC);
                    $ks = array_keys($arGCol);
                    $gadgetUserSettings['ROW'] = $ks[count($ks) - 1] + 1;
                }

                $arGadget['ID'] = $gdid;
                $arGadget['GADGET_ID'] = $arResult['GADGETS_LIST'][] = $gadget_id;
                $arGadget['TITLE'] = htmlspecialcharsbx($arGadget['NAME']);
                $arGadget['SETTINGS'] = $arGadgetParams;

                if (
                    is_array($arGadgetParams)
                    && array_key_exists('TITLE_STD', $arGadgetParams)
                    && '' != $arGadgetParams['TITLE_STD']
                ) {
                    $arGadget['TITLE'] = htmlspecialcharsbx($arGadgetParams['TITLE_STD']);
                }

                $arGadget['HIDE'] = $gadgetUserSettings['HIDE'] ?? false;
                if ($arParams['PERMISSION'] > 'R') {
                    $arGadget['USERDATA'] = &$arUserOptions['GADGETS'][$gdid]['USERDATA'];
                } else {
                    $arGadget['USERDATA'] = $arUserOptions['GADGETS'][$gdid]['USERDATA'];
                }
                $arGadget['CONTENT'] = Widget::GetContent($arGadget, $arParams);
                $arResult['GADGETS'][$gadgetUserSettings['COLUMN']][$gadgetUserSettings['ROW']] = $arGadget;

                if (isset($arGadget['FORCE_REDIRECT']) && $arGadget['FORCE_REDIRECT']) {
                    $bForceRedirect = true;
                }
            } else {
                unset($arUserOptions['GADGETS'][$gdid]);
            }
        }
    }
    /*
    for($i=0; $i<$arResult["COLS"]; $i++)
        ksort($arResult["GADGETS"][$i], SORT_NUMERIC);
    */

    $arResult['GADGETS_LIST'] = array_unique($arResult['GADGETS_LIST']);

    /*if($bForceRedirect)
    {
        if ($arParams["MULTIPLE"] == "Y")
        {
            $arUserOptionsTmp[$arParams["DESKTOP_PAGE"]] = $arUserOptions;
            $arUserOptions = $arUserOptionsTmp;
        }
        CUserOptions::SetOption("intranet", "~gadgets_".$arParams["ID"], $arUserOptions, false, $user_option_id);
        LocalRedirect($APPLICATION->GetCurPageParam(($arParams["MULTIPLE"]=="Y"?"dt_page=".$arParams["DESKTOP_PAGE"]:""), array("dt_page")));
    }*/
}

$APPLICATION->AddHeadScript('/bitrix/js/main/utils.js');
$APPLICATION->AddHeadScript('/bitrix/js/main/popup_menu.js');
$APPLICATION->AddHeadScript('/bitrix/js/main/ajax.js');

CUtil::InitJSCore(['ajax']);

$this->IncludeComponentTemplate();
