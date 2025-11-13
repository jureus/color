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
	'axi'                     => [],
	'axi.translate'           => [],
	'axi.ym'                  => [
		'rel' => ['axi'],
	],
	'axi.wait'                => [
		'js'  => 'waitMe.min.js',
		'css' => 'waitMe.min.css',
		'rel' => ['axi'],
	],
	'axi.dadata'              => [
		'js'  => 'jquery.suggestions.min.js',
		'css' => 'suggestions.css',
		'rel' => ['jquery'],
	],
	'axi.datetimepicker'      => [
		'js'        => [
			'bootstrap-datetimepicker.min.js',
			'bootstrap-datetimepicker.ru.js',
		],
		'css'       => 'bootstrap-datetimepicker.min.css',
		'rel'       => ['jquery'],
		'lang'      => '/local/modules/axi.engine/lang/' . LANGUAGE_ID . '/lib/datetimepicker.php',
		'skip_core' => true
	],
	'axi.datetimepicker_init' => [
		'js'        => 'datetimepicker_init.min.js',
		'css'       => 'datetimepicker_init.min.css',
		'rel'       => ['jquery', 'axi.datetimepicker'],
		'skip_core' => true
	],
];
$moduleJsPath     = '/local/modules/axi.engine/js';
foreach ($arModuleJsConfig as $ext => $arExt) {
	$basePath = "{$moduleJsPath}/{$ext}";

	$jsPaths = [];
	$jsFiles = (array)($arExt['js'] ?? 'script.js');
	foreach ($jsFiles as $file) {
		$jsPaths[] = "{$basePath}/{$file}";
	}

	$cssPaths = [];
	$cssFiles = (array)($arExt['css'] ?? 'style.css');
	foreach ($cssFiles as $file) {
		$cssPaths[] = "{$basePath}/{$file}";
	}

	$registerParams = [
		'js'  => $jsPaths,
		'css' => $cssPaths,
		'rel' => $arExt['rel'] ?? [],
	];

	if (!empty($arExt['skip_core'])) {
		$registerParams['skip_core'] = true;
	}

	if (!empty($arExt['lang'])) {
		$registerParams['lang'] = $arExt['lang'];
	}

	CJSCore::RegisterExt($ext, $registerParams);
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
