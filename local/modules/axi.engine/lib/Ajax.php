<?php

namespace Axi;

use Bitrix\Main\Application;
use Bitrix\Main\Web\Json;
use JetBrains\PhpStorm\NoReturn;

class Ajax
{
	public static function sendJsonError($message = 'Error'): void
	{
		self::sendJson(false, $message);
	}

	public static function sendJson($success = true, $result = null): void
	{
		global $APPLICATION;

		if (is_object($APPLICATION) && !empty($APPLICATION->buffer_content)) {
			$APPLICATION->RestartBuffer();
		}

		$response = Json::encode(['success' => $success, 'result' => $result]);

		$obApplication = Application::getInstance();
		$obApplication->getContext()->getResponse()->flush($response);
		$obApplication->terminate();
	}

	public static function sendJsonSuccess($message = 'Success'): void
	{
		self::sendJson(true, $message);
	}

	public static function sendJsonAlert($alertText = 'Error'): void
	{
		$alert = [
			'title' => 'Ошибка',
			'text'  => $alertText,
		];

		self::sendJson(false, ['alert' => $alert]);
	}

	public static function isPost($action = false): bool
	{
		$request    = Application::getInstance()->getContext()->getRequest();
		$isPost     = $request->isPost();
		$isAjax     = $request->getPost("AJAX") == "Y";
		$postAction = $request->getPost("ACTION");

		if ($action === false) {
			return $isPost;
		} elseif ($action === true) {
			return $isPost && $isAjax;
		} else {
			if (is_array($action)) {
				return $isPost && $isAjax && in_array($postAction, $action);
			}

			return $isPost && $isAjax && $postAction == $action;
		}
	}
}
