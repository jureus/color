<?php

namespace Axi\Bot;

use Axi\App;
use Bitrix\Main\Web\HttpClient;
use Bitrix\Main\Web\Json;

class Discord
{
	public const URL = "https://www.web-axioma.ru/api/mailwarning/";

	public static function send($message): void
	{
		$arSite = App::getInstance()->getSiteData();

		$obHttp = new HttpClient();
		$obHttp->disableSslVerification();
		$sPost = Json::encode([
			'HOST'    => $arSite['SERVER_NAME'],
			'MESSAGE' => $message,
		]);
		$obHttp->post(self::URL, $sPost);
	}
}