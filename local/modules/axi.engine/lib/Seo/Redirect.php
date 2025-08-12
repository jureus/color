<?php

/**
 * Компонент для настройки редиректов на сайте
 * Включается в настройках модуля - seo.redirect
 *
 * для дебага тоьлко ваших редиректов на сайте создайте куку seoredirectdebug с любым значением
 * лог будет писаться в "/__seo_redirect_{ваш_ip}.log"
 *
 * если настройка модуля seo.redirectLog == true,
 * то лог будет глобальный "seo_redirect.log" с ротацией по датам в папке "/_logs"
 */

namespace Axi\Seo;

use Axi\App;
use Axi\Fields;
use Axi\Iblock\Element;
use Bitrix\Main\Context;
use CSite;

class Redirect
{
	private static array $arDebug = [];
	private static bool $needRedirect = false;
	private static bool $needLog = false;
	private static bool $needDebug = false;

	private static function addToDebug($key, $value): void
	{
		if (is_array($value) || is_object($value)) {
			$value = print_r($value, true);
		}
		self::$arDebug[] = "{$key}: {$value}";
	}

	public static function autorun(): void
	{
		if (php_sapi_name() == 'cli') {
			return;
		}

		$arParams = App::getSetting('seo', 'redirectParams');

		self::do($arParams);
	}

	private static function log(): void
	{
		if (!self::$needDebug && !self::$needLog) {
			return;
		}

		$requestIp       = App::getClientIp();
		self::$arDebug[] = "REQUEST_IP: {$requestIp}";

		if (self::$needLog) {
			logtf(self::$arDebug, 'seo_redirect.log');
		}
		if (self::$needDebug) {
			dtf(self::$arDebug, "__seo_redirect_{$requestIp}.log");
		}
	}

	public static function do(array $arParams = []): void
	{
		self::$needRedirect = \Axi\App::getSetting('seo', 'redirect');
		self::$needLog      = \Axi\App::getSetting('seo', 'redirectLog');
		self::$needDebug    = !empty($_COOKIE['seoredirectdebug']);
		if (!self::$needRedirect && !self::$needLog && !self::$needDebug) {
			return;
		}

		/* Параметры по умолчанию оптимальны для Битрикс */
		$defaultParams = [
			'IGNORE_POST'             => 'Y',
			'IGNORE_AJAX'             => 'Y',
			'IGNORE_REQUEST'          => [
				'ajax_action',
				'is_ajax',
				'ajax',
			],
			'IGNORE_REQUEST_BY_VALUE' => [
				'ajax_action' => 'Y',
				'is_ajax'     => 'Y',
				'ajax'        => 'Y',
			],
			'IGNORE_URLS'             => [
				'/bitrix',
			],
			'USE_HTTPS'               => 'Y',
			'USE_WWW'                 => 'N',
			'REMOVE_INDEX'            => 'Y',
			'REMOVE_DOUBLE_SLASH'     => 'Y',
			'ADD_TRAILING_SLASH'      => 'Y',
			'REMOVE_GET_PARAMS'       => [],
		];

		foreach ($defaultParams as $key => $param) {
			if (!isset($arParams[$key])) {
				$arParams[$key] = $param;
			}
		}

		$context = Context::getCurrent();
		$request = $context->getRequest();

		if ($arParams['IGNORE_POST'] == 'Y' && $request->isPost()) {
			return;
		}

		if ($arParams['IGNORE_AJAX'] == 'Y' && $request->isAjaxRequest()) {
			return;
		}

		if (is_array($arParams['IGNORE_REQUEST'])) {
			foreach ($arParams['IGNORE_REQUEST'] as $queryKey) {
				if (isset($_REQUEST[$queryKey])) {
					return;
				}
			}
		}

		if (is_array($arParams['IGNORE_REQUEST_BY_VALUE'])) {
			foreach ($arParams['IGNORE_REQUEST_BY_VALUE'] as $queryKey => $queryVal) {
				if (isset($_REQUEST[$queryKey]) && ($_REQUEST[$queryKey] == $queryVal)) {
					return;
				}
			}
		}

		$cururl = App::getInstance()->getUri();
		$cururl = urldecode($cururl);

		/* Если сайт на тестовом домене */
		if (is_array($arParams['TEST_URLS'])) {
			foreach ($arParams['TEST_URLS'] as $ignoreUrl) {
				if (mb_strpos($cururl, $ignoreUrl) !== false) {
					$arParams = array_merge($arParams, $arParams['TEST_PARAMS']);
				}
			}
		}

		if (is_array($arParams['IGNORE_URLS'])) {
			foreach ($arParams['IGNORE_URLS'] as $ignoreUrl) {
				if (mb_strpos($cururl, $ignoreUrl) !== false) {
					return;
				}
			}
		}

		$newurl = self::setUrl($cururl, $arParams);
		self::addToDebug('REDIRECT PREPARED: ' . __LINE__, $newurl);

		if (!self::$needRedirect && (self::$needDebug || self::$needLog)) {
			self::addToDebug('ONLY DEBUG!!!: ' . __LINE__, $newurl);
		}

		if ($cururl != $newurl) {
			self::addToDebug('REDIRECT DO: ' . __LINE__, $newurl);
			self::log();

			if (self::$needRedirect) {
				LocalRedirect($newurl, true, "301 Moved Permanently");
			}
		}
	}

	public static function setUrl(string $url, array $arParams): string
	{
		$newurl = $url;
		self::addToDebug("START " . __LINE__, $newurl);

		if (!empty($arParams['HTTP_HOST'])) {
			$newurl = self::setHost($newurl, $arParams['HTTP_HOST']);
			self::addToDebug("HTTP_HOST " . __LINE__, $newurl);
		}

		if (!empty($arParams['FILE_CSV'])) {
			$newurl = self::redirectByFile($newurl, $arParams['FILE_CSV']);
			self::addToDebug("FILE_CSV " . __LINE__, $newurl);
		}

		if ($arParams['USE_HTTPS'] == 'Y') {
			$newurl = self::setHttps($newurl);
			self::addToDebug("USE_HTTPS " . __LINE__, $newurl);
		}

		if ($arParams['USE_WWW'] == 'Y') {
			$newurl = self::addWWW($newurl);
		} else {
			$newurl = self::removeWWW($newurl);
		}
		self::addToDebug("USE_WWW " . __LINE__, $newurl);

		if ($arParams['REMOVE_INDEX'] == 'Y') {
			$newurl = self::removeIndex($newurl);
			self::addToDebug("REMOVE_INDEX " . __LINE__, $newurl);
		}

		if ($arParams['REMOVE_DOUBLE_SLASH'] == 'Y') {
			$newurl = self::removeDoubleSlash($newurl);
			self::addToDebug("REMOVE_DOUBLE_SLASH " . __LINE__, $newurl);
		}

		if ($arParams['CORRECT_AMP'] == 'Y') {
			$newurl = self::correctAmp($newurl);
			self::addToDebug("CORRECT_AMP " . __LINE__, $newurl);
		}

		if ($arParams['ADD_TRAILING_SLASH'] == 'Y') {
			$newurl = self::addTrilingSlash($newurl);
			self::addToDebug("ADD_TRAILING_SLASH " . __LINE__, $newurl);
		}

		if (is_array($arParams['REMOVE_GET_PARAMS'])) {
			$newurl = self::removeGetParams($newurl, $arParams['REMOVE_GET_PARAMS']);
			self::addToDebug("REMOVE_GET_PARAMS " . __LINE__, $newurl);
		}

		if (is_array($arParams['IBLOCKS'])) {
			foreach ($arParams['IBLOCKS'] as $urlDir => $iblockId) {
				if (0 < (int)$iblockId) {
					$newurl = self::iblockSef($newurl, $urlDir, (int)$iblockId);
				}
			}
			self::addToDebug("IBLOCKS " . __LINE__, $newurl);
		}

		if (is_array($arParams['FUNCTIONS'])) {
			foreach ($arParams['FUNCTIONS'] as $fn) {
				self::addToDebug('FUNCTION CHECK ' . __LINE__, $newurl);
				if (!method_exists('\Axi\Seo\Redirect', $fn)) {
					continue;
				}
				self::addToDebug('FUNCTION RUN ' . __LINE__, $newurl);
				$newurl = self::$fn($newurl, $arParams);
			}
		}

		return $newurl;
	}

	public static function setHttps(string $url): string
	{
		return str_replace('http://', 'https://', $url);
	}

	public static function setHost(string $url, string $targetHost): string
	{
		$host = App::getInstance()->getServerName();
		if ($targetHost != $host) {
			$url = str_replace($host, $targetHost, $url);
		}

		return $url;
	}

	public static function addWWW(string $url): string
	{
		if (mb_strpos($url, '://www.') === false) {
			return str_replace('://', '://www.', $url);
		}

		return $url;
	}

	public static function removeWWW(string $url): string
	{
		return str_replace('://www.', '://', $url);
	}

	public static function removeIndex(string $url): string
	{
		return str_replace(
			[
				'index.html',
				'index.php',
			],
			'',
			$url
		);
	}

	public static function addTrilingSlash(string $url): string
	{
		$newurl = $url;
		$arUrl  = parse_url($newurl);
		if (substr($arUrl['path'], -1) != '/') {
			if (!file_exists($_SERVER['DOCUMENT_ROOT'] . $arUrl['path'])) {
				$newurl = str_replace($arUrl['path'], $arUrl['path'] . '/', $newurl);
			}
		}

		return $newurl;
	}

	public static function removeDoubleSlash(string $url): string
	{
		$newurl = $url;
		while (mb_strpos($newurl, '//') !== false) {
			$newurl = str_replace('//', '/', $newurl);
		}

		return str_replace(':/', '://', $newurl);
	}

	public static function redirectByFile(string $url, string $file): string
	{
		$newurl = $url;
		if (file_exists($file)) {
			$arRedirects           = file($file);
			$preparedRedirectsKeys = [];
			if (is_array($arRedirects)) {
				$preparedRedirects = [];
				foreach ($arRedirects as $redirect) {
					$arRedirect = explode(';', $redirect);
					if (!empty($arRedirect[0]) && !empty($arRedirect[1])
					    && (trim($arRedirect[0]) !== trim($arRedirect[1]))
					) {
						$preparedRedirects[$arRedirect[0]] = $arRedirect[1];
						$preparedRedirectsKeys[]           = $arRedirect[0];
					}
				}

				if (!empty($preparedRedirects)) {
					$preparedRedirectsKeys = array_unique($preparedRedirectsKeys);
					array_multisort(array_map('strlen', $preparedRedirectsKeys), $preparedRedirectsKeys);
					$preparedRedirectsKeys = array_reverse($preparedRedirectsKeys);
					$arUrl                 = parse_url($newurl);
					$comparedUrl           = trim($arUrl['path'] . '?' . $arUrl['query'], '?');
					foreach ($preparedRedirectsKeys as $key) {
						$arUrl      = parse_url($key);
						$compareStr = trim($arUrl['path'] . '?' . $arUrl['query'], '?');
						if (preg_match('|^' . $compareStr . '|', $comparedUrl)) {
							$newurl = $preparedRedirects[$key];
							break;
						}
					}
				}
			}
		}

		return $newurl;
	}

	public static function correctAmp(string $url): string
	{
		$newurl = str_replace('&amp;', '&', $url);

		return $newurl;
	}

	public static function removeGetParams(string $url, array $getParams): string
	{
		$newurl = $url;
		if (count($getParams) == 0) {
			return $newurl;
		}
		[$path, $query] = explode('?', $newurl);
		if (mb_strlen($query) == 0) {
			return $newurl;
		}
		$curGetParams = explode('&', $query);
		$newQuery     = '?';
		foreach ($curGetParams as $curGetParam) {
			[$param, $value] = explode('=', $curGetParam);
			if (!in_array($param, $getParams)) {
				$newQuery .= $param . '=' . $value . '&';
			}
		}
		$newurl = trim($path . '?' . $newQuery, '?&');

		return $newurl;
	}

	public static function iblockSef(string $url, string $urlDir, int $iblockId): string
	{
		self::addToDebug('iblockSef ' . __LINE__, [$url, $urlDir, $iblockId]);

		if (mb_strpos($url, '/' . $urlDir . '/') === false) {
			return $url;
		}

		if ($iblockId <= 0) {
			return $url;
		}

		[$uri, $get] = explode('?', $url);
		$urlStart = mb_substr($uri, 0, mb_strpos($uri, $urlDir));
		$urlPath  = mb_substr($uri, mb_strpos($uri, $urlDir));;
		self::addToDebug('iblockSef ' . __LINE__, [$urlStart, $urlPath, $get]);

		$urlPartsFull = explode('/', trim($urlPath, '/'));
		$urlParts     = [];
		if (is_array($urlPartsFull)) {
			$collectPart       = 'parts';
			$urlParts['parts'] = [];
			foreach ($urlPartsFull as $key => $uriPart) {
				if (trim($uriPart) == '') {
					continue;
				}

				if (in_array($uriPart, ['search', 'filter'])) {
					$collectPart = 'after';
				}

				$urlParts[$collectPart][] = $uriPart;
			}
		}
		self::addToDebug('iblockSef ' . __LINE__, $urlParts);

		if (count($urlParts['parts']) < 2) {
			return $url;
		}

		$newurl      = $uri;
		$urlLastPart = end($urlParts['parts']);
		$arFilter    = [
			"IBLOCK_ID"             => $iblockId,
			"ACTIVE"                => "Y",
			"SECTION_ACTIVE"        => "Y",
			"SECTION_GLOBAL_ACTIVE" => "Y",
			"CODE"                  => $urlLastPart,
		];
		self::addToDebug('IBLOCK ELEMENT FILTER ' . __LINE__, $arFilter);

		$element = \Axi\Iblock\Element::fetchItem($arFilter, ['DETAIL_PAGE_URL']);
		self::addToDebug('IBLOCK ELEMENT' . __LINE__, $element);

		if (!empty($element['DETAIL_PAGE_URL'])) {
			self::addToDebug('IBLOCK ELEMENT URL ' . __LINE__, $element['DETAIL_PAGE_URL']);
			$newurl = $urlStart . '/' . $element['DETAIL_PAGE_URL'];
		} else {
			$arFilterSection = [
				"IBLOCK_ID"     => $iblockId,
				"ACTIVE"        => "Y",
				"GLOBAL_ACTIVE" => "Y",
				"CODE"          => $urlLastPart,
			];
			self::addToDebug('IBLOCK ELEMENT SECTION FILTER ' . __LINE__, $arFilterSection);

			$sectionList = \Axi\Iblock\Section::fetchList($arFilterSection, ['SECTION_PAGE_URL']);
			self::addToDebug('IBLOCK ELEMENT SECTION LIST ' . __LINE__, $sectionList);

			if (!empty($sectionList)) {
				$section = array_shift($sectionList);
				self::addToDebug('IBLOCK ELEMENT SECTION ' . __LINE__, $section);
			}

			if (!empty($section['SECTION_PAGE_URL'])) {
				self::addToDebug('IBLOCK ELEMENT SECTION URL ' . __LINE__, $section['SECTION_PAGE_URL']);

				$newurl = $urlStart . '/' . $section['SECTION_PAGE_URL'];
				if (!empty($urlParts['after'])) {
					$newurl .= '/' . implode('/', $urlParts['after']) . '/';
				}
			}
		}
		if (!empty($get)) {
			$newurl .= '?' . $get;
		}

		return self::removeDoubleSlash($newurl);
	}

	public static function protectTestPhp($url, $arParams)
	{
		/*  Это пример функции
			редиректа на главную
			при обращении на test.php
			если пользователь не администратор
		*/
		global $USER;
		if (mb_strpos($url, '/test.php') === false) {
			return $url;
		}
		if ($USER->IsAdmin()) {
			return $url;
		}

		return '/';
	}

	public static function urlToLower($url): string
	{
		if (CSite::InDir('/bitrix/')
		    || CSite::InDir('/local/')
		) {
			return $url;
		}

		[$uri, $get] = explode('?', $url);

		if (!preg_match('/[А-яA-Z_ ]/', $uri)) {
			return $url;
		}

		$newurl = Fields::translit($uri, 100, '/.');
		if (!empty($get)) {
			$newurl .= "?{$get}";
		}
		if ($newurl !== $url) {
			$app      = App::getInstance();
			$siteLink = $app->getMainPage();
			$newurl   = $siteLink . $newurl;
			logtf([
				'referer'      => $app->getReferer(),
				'original-url' => $url,
				'new-url'      => $newurl,
			], 'Redirect-urlToLower.log');

			return $newurl;
		}

		return $url;
	}

	public static function catalogRedirect($url): string
	{
		if (!CSite::InDir('/catalog/')) {
			return $url;
		}

		[$uri, $get] = explode('?', $url);

		$urlPartsFull = explode('/', trim($uri, '/'));
		$urlParts     = [];
		$collectPart  = false;
		foreach ($urlPartsFull as $uriPart) {
			if ($uriPart == 'catalog') {
				$collectPart = true;
			}
			if (in_array($uriPart, ['search', 'filter', 'reviews'])) {
				$collectPart = false;
			}
			if ($collectPart) {
				$urlParts[] = $uriPart;
			}
		}

		if (count($urlParts) > 2) {
			$urlLastPart = end($urlParts);

			$arFilter  = [
				"ACTIVE" => "Y",
				'CODE'   => $urlLastPart,
			];
			$arElement = Element::fetchItem($arFilter, ['DETAIL_PAGE_URL']);
			if (empty($arElement['DETAIL_PAGE_URL'])) {
				return $url;
			}

			$newurl = $arElement['DETAIL_PAGE_URL'];
			if (!empty($get)) {
				$newurl .= "?{$get}";
			}
			if ($newurl !== $url) {
				$app      = App::getInstance();
				$siteLink = $app->getMainPage();
				$newurl   = $siteLink . $newurl;
				logtf([
					'referer'      => $app->getReferer(),
					'original-url' => $url,
					'new-url'      => $newurl,
				], 'Redirect-catalogRedirect.log');

				return $newurl;
			}
		}

		return $url;
	}
}
