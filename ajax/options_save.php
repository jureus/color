<?php

use Bitrix\Main\SystemException;
use Bitrix\Main\Web\Json;

include_once 'const.php';
require_once $_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/prolog_before.php';

$result = [
    'STATUS' => 'OK',
    'MESSAGE' => 'CONFIG_SAVE_SUCCESS',
];

try {
    $options = new Aspro\Premier\Mainpage\Options(SITE_ID);
    $options->setParamsFromSession();
} catch (SystemException $error) {
    $result['STATUS'] = 'ERROR';
    $result['MESSAGE'] = $error->getMessage();
}

exit(Json::encode($result));
