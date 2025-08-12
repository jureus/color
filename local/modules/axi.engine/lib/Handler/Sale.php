<?php

namespace Axi\Handler;

use Axi\File;
use Axi\Models\Basket;
use Axi\Seo\YandexMetrkia;
use Bitrix\Main\Event;
use Bitrix\Main\EventResult;

class Sale
{
	public static function onSaleDeliveryRestrictionsClassNamesBuildList(): EventResult
	{
		$arClasses = [
			'\Axi\Sale\Restrictions\ForUserGroup',
		];

		return new EventResult(EventResult::SUCCESS, File::getClassesFilePath(($arClasses)));
	}

	public static function onSalePaySystemRestrictionsClassNamesBuildList(): EventResult
	{
		$arClasses = [
			'\Axi\Sale\Restrictions\ForUserGroup',
		];

		return new EventResult(EventResult::SUCCESS, File::getClassesFilePath(($arClasses)));
	}

	public static function OnSaleBasketBeforeSaved(Event $event): void
	{
		/** @var \Bitrix\Sale\BasketBase $basket */
		$basket = $event->getParameter("ENTITY");
		Basket::saveBasket($basket);
	}

	public static function OnSaleBasketItemBeforeSaved(Event $event): void
	{
		/** @var \Bitrix\Sale\BasketItem $basketItem */
		$basketItem = $event->getParameter("ENTITY");
		$basket     = $basketItem->getBasket();
		Basket::saveBasket($basket);
	}

	public static function OnSaleBasketSaved(Event $event): void
	{
		/** @var \Bitrix\Sale\BasketBase $basket */
		$basket         = $event->getParameter("ENTITY");
		$previousBasket = Basket::getSavedBasket($basket);
		YandexMetrkia::registerBasketActions($basket, $previousBasket);
	}

	public static function OnSaleOrderSaved(Event $event): void
	{
		$order = $event->getParameter('ENTITY');

		if (!($order instanceof \Bitrix\Sale\Order)) {
			return;
		}

		$request = \Bitrix\Main\Context::getCurrent()->getRequest();

		if ($order->isNew()) {
			if (!$request->isAdminSection()) {
				YandexMetrkia::registerPurchaseAction($order);
			}
		}
	}
}
