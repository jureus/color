<?php

namespace Axi;

use Axi\Seo\UserAgent;
use Axi\Iblock\Element;
use Axi\Traits\Singleton;
use Bitrix\Main\Loader;
use Bitrix\Main\Service\GeoIp;
use Bitrix\Sale\Location\LocationTable;
use Bitrix\Sale\Location\TypeTable;
use CStatEvent;
use CStatEventType;

class Regionality
{
	public const DEFAULT_CITY = "Москва";
	public const LANG = "ru";
	public const REGIONALITY_IBLOCK_ID = 1;
	public const SUGGEST_LIMIT = 20;
	public const COOKIE_SELECTED_CITY = "GEO_SELECTED_CITY";
	public const COOKIE_SELECTED_SHOP_ID = "GEO_SELECTED_SHOP_ID";

	private array $arData = [];
	private string $currentCity;
	private string $currentShop;
	private string $currentIp;
	private bool $isStatModuleexist;

	use Singleton;

	private function __construct()
	{
		$this->currentCity = App::getCookie(self::COOKIE_SELECTED_CITY);
		$this->currentShop = App::getCookie(self::COOKIE_SELECTED_SHOP_ID);
		$this->currentIp   = GeoIp\Manager::getRealIp();

		if (UserAgent::isBot()) {
			self::addStat('Bot request');

			$this->currentCity = self::DEFAULT_CITY;
		} elseif (!$this->currentCity) {
			self::addStat('User request');

			$this->loadDataByIP();
			$this->currentCity = $this->getData('cityName') ?? self::DEFAULT_CITY;
		}

		return $this;
	}

	private static function addStat($event): void
	{
		if (Loader::includeModule('statistic')) {
			$statTypeId = CStatEventType::ConditionSet('Geo', $event, $arEventType);
			CStatEvent::Add($statTypeId, "", "", "");
		}
	}

	private function loadDataByIP(): void
	{
		$obCache = new Cache("365day", ['IP' => $this->currentIp]);
		if ($obCache->startCache()) {
			$geoResult = GeoIp\Manager::getDataResult($this->currentIp, self::LANG);

			self::addStat('User request NEW');
			if ($geoResult instanceof GeoIp\Result && $geoResult->isSuccess()) {
				$geoData = $geoResult->getGeoData();
				if (self::isCityExistInLocations($geoData->cityName)) {
					self::addStat('User request GUESS');

					$this->arData = [
						"ip"            => $geoData->ip,
						"countryName"   => $geoData->countryName,
						"regionName"    => $geoData->regionName,
						"subRegionName" => $geoData->subRegionName,
						"cityName"      => $geoData->cityName,
						"countryCode"   => $geoData->countryCode,
					];
				}
			}

			if ($this->arData) {
				$obCache->endCache($this->arData);
			} else {
				$obCache->abortCache();
			}
		} else {
			$this->arData = (array)$obCache->getCacheData();
		}
	}

	private static function isCityExistInLocations($city): bool
	{
		$arLocations = self::getLocations($city);

		return count($arLocations) > 0;
	}

	public static function getLocations($city = "", $isSuggest = false): array
	{
		$arTypes = self::getLocationTypes();

		if ($isSuggest) {
			$city = "%$city%";
		}

		$arFilter = [
			'TYPE_ID'          => $arTypes['CITY'],
			'NAME.LANGUAGE_ID' => self::LANG,
		];

		if ($city) {
			$arFilter['NAME_LANG'] = $city;
		}

		$arSelect = [
			'ID',
			'DEPTH_LEVEL',
			'COUNTRY_ID',
			'CITY_ID',
			'NAME_LANG' => 'NAME.NAME',
		];

		return LocationTable::getList(
			[
				'filter' => $arFilter,
				'select' => $arSelect,
				'limit'  => self::SUGGEST_LIMIT,
				'order'  => ['NAME_LANG' => 'ASC'],
			]
		)->fetchAll();
	}

	public static function getLocationTypes(): array
	{
		$arTypesRaw = TypeTable::getList(
			[
				'filter' => ['CODE' => ['COUNTRY', 'REGION', 'CITY']],
				'select' => ['ID', 'CODE'],
			]
		)->fetchAll();

		return array_column($arTypesRaw, 'ID', 'CODE');
	}

	public function getData($param = null)
	{
		return !empty($param) ? $this->arData[$param] : $this->arData;
	}

	public function getCurrentCity()
	{
		return $this->currentCity;
	}

	public function setCurrentCity($city): void
	{
		if (self::isCityExistInLocations($city)) {
			App::setCookie(self::COOKIE_SELECTED_CITY, $city);
			$this->currentCity = $city;
		}
	}

	public function getCurrentIp(): bool|string
	{
		return $this->currentIp;
	}

	public function getCurrentShopName(): string
	{
		if (empty($this->currentShop)) {
			return 'Все магазины';
		}

		$arFilter = [
			'IBLOCK_ID'             => self::REGIONALITY_IBLOCK_ID,
			'PROPERTY_STORES_LINK' => $this->currentShop,
		];

		$arSelect = [
			'ACTIVE',
		];

		$arStore = Element::fetchItem($arFilter, $arSelect);

		if (empty($arStore['NAME'])) {
			return 'Все магазины';
		}

		return $arStore['NAME'];
	}
}
