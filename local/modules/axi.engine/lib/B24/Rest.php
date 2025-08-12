<?php

namespace Axi\B24;

use Axi\App;
use Axi\Fields;
use Bitrix\Main\Web\HttpClient;
use Bitrix\Main\Web\Json;

class Rest
{
	protected static function getSetting($key)
	{
		return App::getSetting('b24rest', $key);
	}

	protected static function getHook($dst = 'default'): string
	{
		$arHook = self::getSetting('hook');
		if (!empty($arHook[$dst])) {
			$hook = $arHook[$dst];
		}
		if (empty($hook)) {
			throw new \Exception('b24rest.hook.default in .settings.php not set');
		}

		return $hook;
	}

	protected static function getResponsible($type): int
	{
		if (!App::isProd()) {
			$type = 'test';
		}

		$arResponsible = self::getSetting('responsible');
		if (!empty($arResponsible[$type])) {
			$responsible = $arResponsible[$type];
		}
		if (empty($responsible)) {
			throw new \Exception("b24rest.responsible.{$type} in .settings.php not set");
		}

		return (int)$responsible;
	}

	protected static function log($arData, $tag = ''): void
	{
		if (!self::getSetting('debug')) {
			return;
		}

		$logName = 'B24Rest';
		if (!empty($tag)) {
			$logName .= "-{$tag}";
		}
		$logName .= '.log';
		logtf($arData, $logName);
	}

	protected static function getHttpClient(): HttpClient
	{
		$httpClient = new HttpClient();
		$httpClient->setHeader('content-type', 'application/json; charset=utf-8');

		if (self::getSetting('ignoreSSL')) {
			$httpClient->disableSslVerification();
		}

		return $httpClient;
	}

	protected static function query($method, $arData = [], $dst = 'default'): array|string
	{
		$httpClient = self::getHttpClient();
		$hook       = self::getHook($dst);
		$method     .= '.json';
		if (empty($arData)) {
			$httpClient->get($hook . $method);
		} else {
			$isMultipart = !empty($arData['fileContent']);
			$httpClient->post($hook . $method, Json::encode($arData), $isMultipart);
		}

		if (self::getSetting('debug')) {
			$response = $httpClient->getResponse();
			$arDebug  = [
				'$arData'    => $arData,
				'StatusCode' => $response->getStatusCode(),
				'Headers'    => $response->getHeaders(),
				'Body'       => $response->getBody(),
			];
			self::log($arDebug, "{$dst}-{$method}");
		}

		$arResponse = Fields::isJson($httpClient->getResult(), true);
		if (empty($arResponse['result'])) {
			return [];
		}

		return $arResponse['result'];
	}
}