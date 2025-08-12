<?php

use Aspro\Premier\PhoneAuth;
use Bitrix\Main\Config\Option;
use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\SystemException;
use CPremier as Solution;

try {
    if (!Loader::includeModule(Solution::moduleID)) {
        throw new SystemException(Loc::getMessage('OCB_C_ERROR_MODULE_NOT_INSTALLED'));
    }

    $siteId = $this->getSiteId();

    $arPersonTypes = [];
    $res = CSalePersonType::GetList(
        ['SORT' => 'ASC'],
        ['LID' => $siteId]
    );
    while ($arRes = $res->Fetch()) {
        $arPersonTypes[$arRes['ID']] = '['.$arRes['ID'].'] '.$arRes['NAME'];
    }

    $arParams['OPTIONS_FROM_MODULE'] = isset($arParams['OPTIONS_FROM_MODULE']) && $arParams['OPTIONS_FROM_MODULE'] === 'N' ? 'N' : 'Y';

    if ($arParams['OPTIONS_FROM_MODULE'] === 'Y') {
        $arParams['SHOW_LICENCE'] = Solution::GetFrontParametrValue('SHOW_LICENCE');
        $arParams['SHOW_OFFER'] = Solution::GetFrontParametrValue('SHOW_OFFER');
        $arParams['SHOW_DELIVERY_NOTE'] = Solution::GetFrontParametrValue('ONECLICKBUY_SHOW_DELIVERY_NOTE');
        $arParams['PROPERTIES'] = (strlen($tmp = Option::get(Solution::moduleID, 'ONECLICKBUY_PROPERTIES', 'FIO,PHONE,EMAIL,COMMENT', $siteId)) ? explode(',', $tmp) : []);
        $arParams['REQUIRED'] = (strlen($tmp = Option::get(Solution::moduleID, 'ONECLICKBUY_REQUIRED_PROPERTIES', 'FIO,PHONE', $siteId)) ? explode(',', $tmp) : []);
        $arParams['DEFAULT_PERSON_TYPE'] = Option::get(Solution::moduleID, 'ONECLICKBUY_PERSON_TYPE', '', $siteId);
        $arParams['DEFAULT_DELIVERY'] = Option::get(Solution::moduleID, 'ONECLICKBUY_DELIVERY', '2', $siteId);
        $arParams['DEFAULT_PAYMENT'] = Option::get(Solution::moduleID, 'ONECLICKBUY_PAYMENT', '1', $siteId);
        $arParams['DEFAULT_CURRENCY'] = Option::get(Solution::moduleID, 'ONECLICKBUY_CURRENCY', '', $siteId);
    }

    $arParams['SHOW_LICENCE'] = isset($arParams['SHOW_LICENCE']) && $arParams['SHOW_LICENCE'] === 'N' ? 'N' : 'Y';
    $arParams['SHOW_OFFER'] = isset($arParams['SHOW_OFFER']) && $arParams['SHOW_OFFER'] === 'Y' ? 'Y' : 'N';
    $arParams['SHOW_DELIVERY_NOTE'] = isset($arParams['SHOW_DELIVERY_NOTE']) && $arParams['SHOW_DELIVERY_NOTE'] === 'Y' ? 'Y' : 'N';
    $arParams['USE_SKU'] = isset($arParams['USE_SKU']) && $arParams['USE_SKU'] === 'Y' ? 'Y' : 'N';
    $arParams['SKU_COUNT'] = isset($arParams['SKU_COUNT']) && intval($arParams['SKU_COUNT']) > 0 ? intval($arParams['SKU_COUNT']) : '10';
    $arParams['BUY_ALL_BASKET'] = isset($arParams['BUY_ALL_BASKET']) && $arParams['BUY_ALL_BASKET'] === 'Y' ? 'Y' : 'N';

    if (!$arParams['PROPERTIES']) {
        $arParams['PROPERTIES'] = ['FIO', 'PHONE', 'EMAIL', 'COMMENT'];
    }

    if (!$arParams['REQUIRED']) {
        $arParams['REQUIRED'] = ['FIO', 'PHONE'];
    }

    if (!in_array('PHONE', $arParams['REQUIRED'])) {
        if (Option::get('main', 'new_user_phone_required', 'N') == 'Y') {
            $arParams['REQUIRED'][] = 'PHONE';

            if (!in_array('PHONE', $arParams['PROPERTIES'])) {
                $arParams['PROPERTIES'][] = 'PHONE';
            }
        }
    }

    if (!in_array('EMAIL', $arParams['REQUIRED'])) {
        if (Option::get('main', 'new_user_email_required', 'Y') == 'Y') {
            $arParams['REQUIRED'][] = 'EMAIL';

            if (!in_array('EMAIL', $arParams['PROPERTIES'])) {
                $arParams['PROPERTIES'][] = 'EMAIL';
            }
        }
    }

    if (!strlen($arParams['DEFAULT_PERSON_TYPE'])) {
        $arParams['DEFAULT_PERSON_TYPE'] = $arPersonTypes ? reset(array_keys($arPersonTypes)) : '';
    }

    if (!strlen($arParams['DEFAULT_CURRENCY'])) {
        $arParams['DEFAULT_CURRENCY'] = Option::get('sale', 'default_currency', 'RUB');
    }

    // get phone auth params
    list($bPhoneAuthSupported, $bPhoneAuthShow, $bPhoneAuthRequired, $bPhoneAuthUse) = PhoneAuth::getOptions();

    if ($bPhoneAuthSupported && $bPhoneAuthShow) {
        echo CJSCore::Init('phone_auth', true);
        TSolution\Extensions::init('phonecode');

        if ($bPhoneAuthRequired) {
            if (!in_array('PHONE', $arParams['REQUIRED'])) {
                $arParams['REQUIRED'][] = 'PHONE';
            }
        }
    }

    $arParams['ELEMENT_ID'] = intval($arParams['ELEMENT_ID']);

    $arResult = [
        'ERRORS' => [],
        'SCRIPT_PATH' => $this->{'__path'},
        'IS_POPUP' => (isset($_REQUEST['form_id']) && $_REQUEST['form_id'] === 'ocb'),
        'SITE_ID' => $siteId,
        'USE_CAPTCHA' => Option::get(Solution::moduleID, 'ONE_CLICK_BUY_CAPTCHA', 'N') === 'Y' ? 'Y' : 'N',
        'USER_ID' => false,
        'USER_FIO' => '',
        'USER_EMAIL' => '',
        'USER_PHONE' => '',
    ];

    global $USER;
    if ($arResult['USER_ID'] = $USER->GetID()) {
        $dbUser = $USER->GetByID($arResult['USER_ID']);
        $arUser = $dbUser->Fetch();
        $arResult['USER_FIO'] = $USER->GetFullName();
        $arResult['USER_EMAIL'] = $USER->GetEmail();
        $arResult['USER_PHONE'] = (!empty($arUser['PERSONAL_PHONE']) ? $arUser['PERSONAL_PHONE'] : $arUser['PERSONAL_MOBILE']);
    }

    if ($this->StartResultCache()) {
        /* get order props */
        CModule::IncludeModule('sale');
        $arProps = [];
        $rsProps = CSaleOrderProps::GetList(
            ['SORT' => 'ASC'],
            [
                'ACTIVE' => 'Y',
                'CODE' => $arParams['PROPERTIES'],
                'PERSON_TYPE_ID' => $arParams['DEFAULT_PERSON_TYPE'],
            ]
        );
        while ($arProp = $rsProps->Fetch()) {
            if ($arProp['CODE'] && ($arProp['TYPE'] == 'TEXT' || $arProp['TYPE'] == 'TEXTAREA' || $arProp['TYPE'] == 'FILE')) {
                $arProps[$arProp['CODE']]['TYPE'] = $arProp['TYPE'];
                $arProps[$arProp['CODE']]['MULTIPLE'] = $arProp['MULTIPLE'];
                $arProps[$arProp['CODE']]['TITLE'] = $arProp['NAME'];
            }
        }
        $arResult['PROPS'] = $arProps;
        $arPropsKeys = array_keys($arProps);
        if (in_array('COMMENT', $arParams['PROPERTIES'])) {
            $arPropsKeys[] = 'COMMENT';
        }
        $arParams['PROPERTIES'] = array_intersect($arParams['PROPERTIES'], $arPropsKeys);

        $this->SetResultCacheKeys(
            [
                'SCRIPT_PATH',
                'PROPS',
            ]
        );

        $this->IncludeComponentTemplate();
    }
} catch (SystemException $e) {
}

return $arResult;
