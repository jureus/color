<?php

namespace Axi\Sms;

use Bitrix\Main\Web\HttpClient;
use Bitrix\Main\Web\Json;


class Lcabs
{
	private const BASE_URL = 'http://lcab.sms-usluga.ru/json/v1.0';
	private const TOKEN = 'сгенерировать в ЛК';

	/**
	 * @var HttpClient
	 */
	private HttpClient $obHttpClient;

	private array $arRequest;

	public function __construct($arRequest)
	{
		$this->obHttpClient = new HttpClient();
		$this->obHttpClient->setHeader('Content-Type', 'application/json');
		$this->obHttpClient->setHeader('X-Token', self::TOKEN);

		$this->arRequest             = $arRequest;
		$this->arRequest['timeZone'] = 'Asia/Novokuznetsk';
	}

	public function sendText($justCheck = false): array
	{
		if (empty($this->arRequest['messages'][0]['recipient'])) {
			return ['error' => ['descr' => 'Не указан получатель сообщения']];
		}
		if (empty($this->arRequest['messages'][0]['text'])) {
			return ['error' => ['descr' => 'Нет сообщения']];
		}

		$url = self::BASE_URL . "/sms/send/text";

		if ($justCheck) {
			$this->arRequest['validate'] = true;
		}

		$jsonBody     = Json::encode($this->arRequest);
		$responseJson = $this->obHttpClient->post($url, $jsonBody);

		return Json::decode($responseJson);
	}
}
