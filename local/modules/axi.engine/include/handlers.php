<?php

/**
 * Регистрируем обработчики событий
 */
$em = \Bitrix\Main\EventManager::getInstance();

// Events
$arEventsMap = [
	"main"                  => [
		"OnPageStart",
		"onMainGeoIpHandlersBuildList",
		"OnBeforeProlog",
		"OnEndBufferContent",
		"OnEpilog",
	],
	"iblock"                => [
		"OnBeforeIBlockSectionUpdate",
		"OnAfterIBlockElementAdd",
		"OnAfterIBlockElementUpdate",
	],
	"catalog"               => [
		"Bitrix\Catalog\Model\Price::OnAfterUpdate",
		"Bitrix\Catalog\Model\Price::OnAfterAdd",
		"\Bitrix\Catalog\MeasureRatio::OnBeforeUpdate",
		"OnStoreProductAdd",
		"OnStoreProductUpdate",
		"OnBeforeStoreProductDelete",
		"OnStoreProductDelete",
	],
	"sale"                  => [
		"onSaleDeliveryRestrictionsClassNamesBuildList",
		"onSalePaySystemRestrictionsClassNamesBuildList",
		"OnSaleBasketBeforeSaved",
		"OnSaleBasketItemBeforeSaved",
		"OnSaleBasketSaved",
		"OnSaleOrderBeforeSaved",
		"OnSaleOrderSaved",
		"OnSaleComponentOrderJsData",
		"OnOrderNewSendEmail",
	],
	"form"                  => [
		"onAfterResultAdd",
	],
	"messageservice"        => [
		"onGetSmsSenders",
	],
	"hlb"                   => [
		"OnAfterAdd",
	],
	"dev2fun.imagecompress" => [
		// "OnBeforePostConvertImage",
	],
];

foreach ($arEventsMap as $module => $arEvent) {
	foreach ($arEvent as $event) {
		$bxModule     = $module == 'hlb' ? '' : $module;
		$moduleClass  = implode('', array_map('ucfirst', explode(".", $module)));
		$functionName = mb_substr($event, strripos($event, '\\'));
		$functionName = str_replace(['::', '\\'], [''], $functionName);

		$em->addEventHandler($bxModule, $event, ["\Axi\Handler\\" . $moduleClass, $functionName]);
	}
}
