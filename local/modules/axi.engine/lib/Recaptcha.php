<?php

namespace Axi;

use Axi\Bot\Discord;
use Bitrix\Main\Web\HttpClient;
use Bitrix\Main\Web\Json;
use CSite;

class Recaptcha
{
	private const PUBLIC_KEY = "";
	private const SECRET_KEY = "";

	private const VERIFY_URL = "https://www.google.com/recaptcha/api/siteverify";
	private const TRESHOLD_SCORE = 0.09;

	public static function render(): string
	{
		$pubKey = self::PUBLIC_KEY;

		return <<<HTML
<script src="//www.google.com/recaptcha/api.js?render={$pubKey}" async defer></script>
<script>
    window.Axi.USE_RECAPTCHA = 'Y';
    window.Axi.RECAPTCHA_PUBLIC_KEY = '{$pubKey}';
</script>
HTML;
	}

	public static function verify($token, $action): bool
	{
		$arData = [
			'secret'   => self::SECRET_KEY,
			'response' => $token,
			'remoteip' => App::getInstance()->getRemoteAddress(),
		];

		$obHttp = new HttpClient();
		$obHttp->setHeader('Content-Type', 'application/x-www-form-urlencoded');
		$obHttp->setHeader('Accept', 'application/json');
		$response   = $obHttp->post(self::VERIFY_URL, $arData);
		$arResponse = [];

		$hasError = !Fields::isJson($response);
		if (!$hasError) {
			$arResponse = Json::decode($response);
			$isSuccess  = $arResponse['score'] > self::TRESHOLD_SCORE && $arResponse['action'] == $action;
			$hasError   = !$isSuccess;
		}

		if ($hasError) {
			logtf([$arData, $_REQUEST, $arResponse], "recaptcha_errors.log");

			$arSite  = CSite::GetByID('s1')->Fetch();
			$message =
				"На сайте «{$arSite['SITE_NAME']}» ({$arSite['SERVER_NAME']}) произошла ошибка рекапчи" . PHP_EOL;
			$message .= $response;
			Discord::send($message);
		}

		return !$hasError;
	}
}