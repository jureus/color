<?php

namespace Axi\Handler;

use Axi\AdminPanel;
use Axi\App;
use Bitrix\Main\EventResult;
use Axi\Page;
use Axi\Seo\Page404;
use Axi\Http\Response;
use Bitrix\Sale\Order;

class Main
{
	public static function OnPageStart(): void
	{
		App::getInstance()->checkDevMode();
	}

	public static function OnBeforeProlog(): void
	{
		// For ASPRO example
		 Page::addCustomMeta();
	}

	public static function OnEpilog(): void
	{
		// Response::process304();
		// Page::setCanonical();
		/*
		if (defined('ERROR_404')) {
			Page404::setRobots();
			Page404::addToReport();
		}
		*/
	}

	public static function OnEndBufferContent(&$content): void
	{
		$context = \Bitrix\Main\Context::getCurrent();
		$request = $context->getRequest();
		if ($request->isPost()
		    || $request->isAjaxRequest()
		    || $request->isJson()
		) {
			return;
		}

		if ($request->isAdminSection()) {
			AdminPanel::replaceRenewLink($content);

			return;
		}

		// For ASPRO example
		 Page::removeLogoLinkOnMainPage($content);
		// Page::replaceformLicenceLink($content);
	}

	public static function OnBeforeEventAdd(&$event, &$lid, &$arFields, &$message_id)
	{
		$blockedEvents = [
			'SALE_STATUS_CHANGED_F',
			'SALE_ORDER_PAID',
		];

		if (in_array($event, $blockedEvents)) {
			$orderId = $arFields['ORDER_ID'];
			$obOrder = Order::load($orderId);

			if (empty($obOrder)) {
				return false;
			}

			if (Sale::isSelfPickupOrder($obOrder)) {
				return false;
			}
		}
	}

	public static function onMainGeoIpHandlersBuildList(): EventResult
	{
		return new EventResult(
			EventResult::SUCCESS,
			[
				'\Axi\Providers\GeoIp\Dadata' => '/local/modules/axi.engine/lib/Providers/GeoIp/Dadata.php',
			],
			'main'
		);
	}
}
