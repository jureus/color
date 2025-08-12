<?php

include_once 'const.php';
require_once $_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/prolog_before.php';

$application = Bitrix\Main\Application::getInstance();

$request = $application->getContext()->getRequest();
$session = $application->getSession();

$optionName = htmlspecialcharsbx($request->getPost('NAME'));
$optionValue = htmlspecialcharsbx($request->getPost('VALUE'));


if ($optionName && strlen($optionValue)) {
    if (Bitrix\Main\Loader::includeModule('aspro.premier')) {
        $sessionTheme = $session->get('THEME');
        $sessionTheme[SITE_ID][$optionName] = $optionValue;

        $session->set('THEME', $sessionTheme);
    }
}
