<?php

use Bitrix\Main\Loader;
use Bitrix\Main\LoaderException;

// PHP
try {
	Loader::includeModule('main');
	Loader::includeModule('highloadblock');
	Loader::includeModule('iblock');

	/**
	 * Загрузка своих классов по PSR-4
	 * Папка controller и её содержимое загружается по правилам модулей БУС (поэтому именована не по PSR-4)
	 * потому что система контроллеров требует именно так
	 */
	Loader::registerNamespace('Axi', AXI_ENGINE_CLASSES_PATH);

	if (!\Axi\App::isProd()) {
		\Bitrix\Main\Loader::includeModule('ggrachdev.debugbar');
	}
} catch (LoaderException $exception) {
	ShowError($exception->getMessage());
}

// JS standalone extensions (для ГР и доработок)
$arModuleJsConfig = [
	'axi'           => [],
	'axi.translate' => [],
	'axi.ym'        => [
		'rel' => ['axi'],
	],
	'axi.wait'      => [
		'js'  => 'waitMe.min.js',
		'css' => 'waitMe.min.css',
		'rel' => ['axi'],
	],
	'axi.dadata' => [
		'js'  => 'jquery.suggestions.min.js',
		'css' => 'suggestions.css',
		'rel' => ['jquery'],
	],
];
$moduleJsPath     = '/local/modules/axi.engine/js';
foreach ($arModuleJsConfig as $ext => $arExt) {
	$js  = $arExt['js'] ?? 'script.js';
	$css = $arExt['css'] ?? 'style.css';

	CJSCore::RegisterExt($ext, [
		'js'  => "{$moduleJsPath}/{$ext}/{$js}",
		'css' => "{$moduleJsPath}/{$ext}/{$css}",
		'rel' => $arExt['rel'] ?? [],
	]);
}

// JS mix extensions (для эксклюзивов)
$arMixJsConfig = [
	'axi.vendor'        => [],
	'axi.vendor.axios'  => [],
	'axi.vendor.form'   => [],
	'axi.vendor.modal'  => [],
	'axi.vendor.popup'  => [],
	'axi.vendor.slider' => [],

	'axi.axios'    => ['axi.vendor.axios'],
	'axi.slider'   => ['axi.vendor.slider'],
	'axi.popup'    => ['axi.vendor.popup'],
	'axi.form'     => ['axi.vendor.form', 'axi.axios'],
	'axi.modal'    => ['axi.vendor.modal', 'axi.axios', 'sidepanel'],
	'axi.core'     => ['axi.vendor', 'axi.modal', 'axi.popup'],
	'axi.showMore' => ['axi.axios'],
	'axi.like'     => ['axi.axios'],
	'axi.share'    => [],
	'axi.map'      => [],

	'axi.index' => [],
];
$mixJsPath     = '/local/_assets/ext';
foreach ($arMixJsConfig as $ext => $arRel) {
	CJSCore::RegisterExt($ext, [
		'js'  => "{$mixJsPath}/{$ext}/ext.js",
		'css' => "{$mixJsPath}/{$ext}/ext.css",
		'rel' => $arRel,
	]);
}

//Bitrix\Main\UI\Extension::load(['axi.core']);

CJSCore::Init(["jquery3"]);
\Axi\App::getInstance();
\Axi\Seo\Redirect::autorun();
\Axi\Security::autorun();
