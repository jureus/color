<?php

namespace Axi\Http;

use Bitrix\Main\Context;
use Bitrix\Main\HttpResponse;
use Bitrix\Main\Type\DateTime;

class Response extends HttpResponse
{
	public static function getLastModified(HttpResponse $bxResponse): ?DateTime
	{
		return $bxResponse->lastModified;
	}
	public static function process304()
	{
		$context  = Context::getCurrent();
		$request  = $context->getRequest();
		$response = $context->getResponse();
		$root = \Bitrix\Main\Application::getDocumentRoot();
		$uri = $request->getRequestUri();
		$file = explode('?', $root . $uri)[0];

		if (!is_file($file)) {
			$file = $root . $request->getRequestedPageDirectory() . 'index.php';
		}
		if (is_file($file)) {
			$fileTimestamp = date("d.m.Y H:i:s", filemtime($file));
		} else {
			$fileTimestamp = date("d.m.Y H:i:s");
		}
		$lastModifiedDateTime = new DateTime($fileTimestamp);
		$response->setLastModified($lastModifiedDateTime);

		$lastModifiedDateTime = self::getLastModified($response);

		$ifModifiedSince = strtotime($request->getHeaders()->get('if-modified-since'));
		if (!empty($ifModifiedSince) && !empty($lastModifiedDateTime)) {
			if ($lastModifiedDateTime->getTimestamp() < $ifModifiedSince) {
				$response->setStatus("304 Not Modified");
			}
		}
	}
}
