<?php

namespace Axi\Providers\GeoIp;

use Bitrix\Main\Service\GeoIp\Base;
use Bitrix\Main\Service\GeoIp\Data;
use Bitrix\Main\Service\GeoIp\ProvidingData;
use Bitrix\Main\Service\GeoIp\Result;
use Bitrix\Main\Web\HttpClient;
use Bitrix\Main\Web\Json;

class Dadata extends Base
{
	public function getTitle(): string
	{
		return "DaData GeoIp";
	}

	public function getDescription(): string
	{
		return "<a href='https://dadata.ru/api/iplocate/' target='_blank'>https://dadata.ru/api/iplocate/</a>";
	}

	public function getDataResult($ip, $lang = ''): ?Result
	{
		$dataResult = new Result();
		$geoData    = new Data();

		$geoData->ip = $ip;

		$arLocation = $this->sendRequest($ip);
		if ($arLocation) {
			$arData               = $arLocation['data'];
			$geoData->countryName = $arData['country'];
			$geoData->countryCode = $arData['country_iso_code'];
			$geoData->regionName  = $arData['region_with_type'];
			$geoData->regionCode  = $arData['region_iso_code'];
			$geoData->regionKladr = $arData['region_kladr_code'];
			$geoData->regionFias  = $arData['region_fias_id'];
			$geoData->cityName    = $arData['city'];
			$geoData->cityKladr   = $arData['city_kladr_id'];
			$geoData->cityFias    = $arData['city_fias_id'];
			$geoData->latitude    = $arData['geo_lat'];
			$geoData->longitude   = $arData['geo_lon'];
			$dataResult->setGeoData($geoData);
		}

		return $dataResult;
	}

	private function sendRequest($ip, $timeout = 3)
	{
		$key = !empty($this->config['KEY']) ? $this->config['KEY'] : '';

		$obHttpClient = new HttpClient();
		$obHttpClient->setHeader("Content-Type", "application/json")
		             ->setHeader("Accept", "application/json")
		             ->setHeader("Authorization", "Token " . $key);
		$obHttpClient->setTimeout($timeout);

		$url       = "https://suggestions.dadata.ru/suggestions/api/4_1/rs/iplocate/address";
		$data      = ["ip" => $ip];
		$sResponse = $obHttpClient->post($url, Json::encode($data));

		return Json::decode($sResponse)['location'];
	}

	/**
	 * @param array $postFields  $_POST
	 *
	 * @return array Field CONFIG for saving to DB in admin edit form.
	 */
	public function createConfigField(array $postFields): array
	{
		return [
			'KEY' => $postFields['KEY'] ?? '',
		];
	}

	/**
	 * @return array Set of fields description for administration purposes.
	 */
	public function getConfigForAdmin(): array
	{
		return [
			[
				'NAME'  => 'KEY',
				'TITLE' => 'Ключ API',
				'TYPE'  => 'TEXT',
				'VALUE' => htmlspecialcharsbx($this->config['KEY']),
			],
		];
	}

	/**
	 * @return ProvidingData Geolocation information witch handler can return.
	 */
	public function getProvidingData(): ProvidingData
	{
		$result              = new ProvidingData();
		$result->countryName = true;
		$result->countryCode = true;
		$result->regionName  = true;
		$result->regionCode  = true;
		$result->cityName    = true;
		$result->latitude    = true;
		$result->longitude   = true;
		$result->timezone    = false;

		return $result;
	}

	/**
	 * Languages supported by handler ISO 639-1
	 *
	 * @return array
	 */
	public function getSupportedLanguages(): array
	{
		return ['ru'];
	}
}
