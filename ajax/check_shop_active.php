<?php

use Axi\Handler\Sale;
use Bitrix\Main\Web\Json;

include_once('const.php');
require_once($_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php');

$arResult = [
	'success' => true,
	'active'  => false,
	'error'   => '',
];

try {
	if (!check_bitrix_sessid()) {
		throw new Exception('Invalid bitrix sessid');
	}

	$request = Bitrix\Main\Application::getInstance()->getContext()->getRequest();
	$shopId  = $request->get('shop_id');

	if (empty($shopId)) {
		throw new Exception('Shop ID is required');
	}

	$arResult['active'] = Sale::isSelectedShopActive();
} catch (Exception $e) {
	$arResult['success'] = false;
	$arResult['error']   = $e->getMessage();
}

die(Json::encode($arResult));
