<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

$arUserAgents = [
    'HTTP_X_ORIGINAL_USER_AGENT',
    'HTTP_X_DEVICE_USER_AGENT',
    'HTTP_X_OPERAMINI_PHONE_UA',
    'HTTP_X_BOLT_PHONE_UA',
    'HTTP_X_MOBILE_UA',
    'HTTP_USER_AGENT',
];
$arBadValues = ['MSIE', 'Windows', 'Trident'];

$strUserAgent = 'Unknown';
foreach ($arUserAgents as $strValue):
    if (!empty($_SERVER[$strValue])):
        $strUserAgent = $_SERVER[$strValue];
    endif;
endforeach;


$boolBad = false;
foreach ($arBadValues as $strValue):
    if (substr_count($strUserAgent, 'ms-office')):
        break;
    endif;
    $boolBad = substr_count($strUserAgent, $strValue) > 0;
endforeach;

if ($boolBad):
    $arResult = ['SITE_INFO' => CSite::GetByID(SITE_ID)->Fetch()];
    $this->IncludeComponentTemplate();
    die;
endif;
