<?php

namespace Axi;

use Axi\Traits\Singleton;
use Bitrix\Main\Application;
use Bitrix\Main\Config\Option;
use Bitrix\Main\Request;
use Bitrix\Main\Response;
use Bitrix\Main\Server;
use Bitrix\Main\Service\GeoIp\Manager;
use Bitrix\Main\SiteTable;
use Bitrix\Main\Web\Cookie;

final class App
{
	use Singleton;

	public const MODULE_ID = 'axi.engine';

	public const COOKIE_PREFIX = 'AXI';

	private Request $request;
	private Response $response;
	private Server $server;

	private string $hostIP = '';
	private array $arSite = [], $LD = [], $OG = [], $arUtm = [];

	public static function getSetting($scope, $key)
	{
		static $arSettings;

		if (empty($arSettings[$scope])) {
			$moduleConfig       = \Bitrix\Main\Config\Configuration::getInstance(self::MODULE_ID);
			$arSettings[$scope] = $moduleConfig->get($scope);
		}

		return $arSettings[$scope][$key] ?? '';
	}

	private function __construct()
	{
		$context        = Application::getInstance()->getContext();
		$this->request  = $context->getRequest();
		$this->response = $context->getResponse();
		$this->server   = $context->getServer();

		$this->setHostIP();
		$this->setUtm();
	}

	public static function isProd(): bool
	{
		$prodDomain = self::getSetting('app', 'prodDomain');
		if (empty($prodDomain)) {
			throw new \Exception('app.prodDomain in .settings.php not set');
		}

		$app      = App::getInstance();
		$hostName = $app->server->getServerName();
		if (!empty($hostName)) {
			return $hostName == $prodDomain;
		}

		$prodIP = self::getSetting('app', 'prodIP');
		if (empty($prodIP)) {
			throw new \Exception('app.prodIP in .settings.php not set');
		}

		$hostIP = $app->getHostIP();
		if (!empty($hostIP) && $hostIP == $prodIP) {
			$prodDocumentRoot = self::getSetting('app', 'prodDocumentRoot');
			if (empty($prodDocumentRoot)) {
				throw new \Exception('app.prodDocumentRoot in .settings.php not set');
			}

			return $_SERVER['DOCUMENT_ROOT'] == $prodDocumentRoot;
		}

		return false;
	}

	private function setHostIP(): void
	{
		$hostIP = gethostbyname(getHostName());

		if (empty($hostIP) && function_exists('exec')) {
			$hostIP = str_replace(
				PHP_EOL,
				"",
				exec("ifconfig eth0 | grep 'inet ' | awk -F ' ' {'print $2'}")
			);
		}

		$this->hostIP = $hostIP;
	}

	public function getHostIP(): string
	{
		return $this->hostIP;
	}

	public function checkDevMode(): void
	{
		if (self::isProd()) {
			return;
		}

		$isAxitest = str_contains($this->getServerName(), 'axitest.ru');
		if ($isAxitest && Option::get('main', 'update_devsrv') == "N") {
			Option::set('main', 'update_devsrv', 'Y');
		}
		if ($isAxitest && !empty(Option::get('main', 'update_autocheck'))) {
			Option::set('main', 'update_autocheck', null);
		}
	}

	public static function getClientIp(): string
	{
		$bxIp = Manager::getRealIp();

		return (string)str_replace('unknown,', '', $bxIp);
	}

	public function getMainPage(): string
	{
		$mainPage = $this->getProtocol();
		$mainPage .= $this->getServerName();

		return $mainPage;
	}

	public function getDomain(): string
	{
		$host    = $this->getServerName();
		$arParts = explode(".", $host);

		return $arParts[count($arParts) - 2] . "." . $arParts[count($arParts) - 1];
	}

	public function getHost(): string
	{
		return str_replace([':80', ':443'], '', $this->server->getHttpHost());
	}

	public function getServerName(): string
	{
		$serverName = $this->server->getServerName();
		if (empty($serverName)) {
			$serverName = $this->getHost();
		}
		if (empty($serverName)) {
			$serverName = self::getSetting('app', 'prodDomain');
		}

		return $serverName;
	}

	public function getProtocol(): string
	{
		return $this->request->isHttps() ? "https://" : "http://";
	}

	public function getSubDomain(): ?string
	{
		$host    = $this->getServerName();
		$domain  = $this->getDomain();
		$arParts = array_filter(explode(".", str_replace($domain, "", $host)));

		return $arParts[0];
	}

	public function getUrl(): string
	{
		$url = $this->getProtocol();
		$url .= $this->getServerName();
		$url .= $this->request->getRequestedPage();

		return $url;
	}

	public function getUri(): string
	{
		$url = $this->getProtocol();
		$url .= $this->getServerName();
		$url .= $this->server->getRequestUri();

		return $url;
	}

	public function getDir(): string
	{
		return $this->request->getRequestedPageDirectory();
	}

	public function getPage(): ?string
	{
		return $this->request->getRequestedPage();
	}

	public function getRoot(): ?string
	{
		return $this->server->getDocumentRoot();
	}

	public function getSiteData($siteId = ''): array
	{
		if (empty($siteId) && defined('SITE_ID')) {
			$siteId = SITE_ID;
		}
		if (empty($siteId)) {
			$arFirstSite = SiteTable::getList([
				'select' => ['LID'],
				'order'  => ['LID' => 'ASC'],
			])->fetch();
			$siteId      = $arFirstSite['LID'];
		}

		if (empty($this->arSite[$siteId])) {
			$arBxSite = SiteTable::getById($siteId)->fetch();
			if (!empty($arBxSite)) {
				if (!self::isProd()) {
					$arBxSite['SITE_NAME'] .= " [TEST]";
				}

				if (empty($arBxSite['SITE_NAME'])) {
					$arBxSite['SITE_NAME'] = 'Название сайта не указано!';
				}
				if (empty($arBxSite['SERVER_NAME'])) {
					$arBxSite['SERVER_NAME'] = $this->getServerName();
				}
				if (empty($arBxSite['SERVER_HOST'])) {
					$arBxSite['SERVER_HOST'] = $this->server->getServerAddr();
					if (empty($arBxSite['SERVER_HOST']) || $arBxSite['SERVER_HOST'] == '127.0.0.1') {
						$arBxSite['SERVER_HOST'] = gethostbyname($arBxSite['SERVER_NAME']);
					}
				}

				$this->arSite[$siteId] = $arBxSite;
			}
		}

		return $this->arSite[$siteId] ?? [];
	}

	public function getRefferer(): ?string
	{
		return $this->server->get('HTTP_REFERER');
	}

	public function getRemoteAddress(): ?string
	{
		return $this->server->get('REMOTE_ADDR');
	}

	public function getReferer(): ?string
	{
		return $this->server->get('HTTP_REFERER');
	}

	private function setUtm(): void
	{
		$arParams = [
			"utm_source",
			"utm_medium",
			"utm_campaign",
			"utm_content",
			"utm_term",
		];
		foreach ($arParams as $param) {
			if (isset($_GET[$param])) {
				$type = INPUT_GET;
			} elseif (isset($_COOKIE[$param])) {
				$type = INPUT_COOKIE;
			} else {
				$type = -1;
			}

			if ($type >= 0) {
				$value = filter_input($type, $param, FILTER_SANITIZE_STRING);
				setcookie($param, $value, time() + 3600 * 24 * 30, "/");
				$this->arUtm[mb_strtoupper($param)] = $value;
			}
		}
	}

	public function getUtm(): array
	{
		return $this->arUtm;
	}

	public function getLD(): array
	{
		return $this->LD;
	}

	public function addLD($ld): void
	{
		$this->LD[] = $ld;
	}

	public function getOG(): array
	{
		return $this->OG;
	}

	public function addOG($og): void
	{
		$this->OG = array_merge($this->OG, $og);
	}

	public function setOG($key, $value): void
	{
		$this->OG[$key] = $value;
	}

	public static function getCookie($name)
	{
		$name = self::COOKIE_PREFIX . "_{$name}";

		return $_COOKIE[$name] ?? "";
	}

	public static function setCookie($name, $value, $expires = null): void
	{
		$app = self::getInstance();

		$name   = self::COOKIE_PREFIX . "_{$name}";
		$cookie = new Cookie($name, $value, $expires, false);
		$cookie->setHttpOnly(false);

		$app->response->addCookie($cookie);
	}
}
