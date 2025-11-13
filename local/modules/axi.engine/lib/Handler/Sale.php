<?php

namespace Axi\Handler;

use Axi\File;
use Axi\Models\Basket;
use Bitrix\Sale\Order;
use Axi\Seo\YandexMetrkia;
use Axi\Regionality;
use Axi\App;
use Axi\Iblock\Element;
use Bitrix\Main\Event;
use Bitrix\Main\EventResult;
use Bitrix\Catalog\StoreTable;
use Bitrix\Catalog\StoreProductTable;

class Sale
{
	public static function isSelectedShopActive(): bool
	{
		$shopIdCookie = App::getCookie(Regionality::COOKIE_SELECTED_SHOP_ID);

		if (empty($shopIdCookie)) {
			return false;
		}

		$arFilter = [
			'IBLOCK_ID'            => Regionality::REGIONALITY_IBLOCK_ID,
			'PROPERTY_STORES_LINK' => $shopIdCookie
		];

		$arSelect = [
			'ACTIVE'
		];

		$arStore = Element::fetchItem($arFilter, $arSelect);

		return !empty($arStore) && $arStore['ACTIVE'] === 'Y';
	}

	public static function onSaleDeliveryRestrictionsClassNamesBuildList(): EventResult
	{
		$arClasses = [
			'\Axi\Sale\Restrictions\ForUserGroup',
			'\Axi\Restrictions\Delivery\ExcludeDeliverySystem',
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

	public static function OnSaleComponentOrderJsData(&$arResult, &$arParams): void
	{
		$obBasket = \Bitrix\Sale\Basket::loadItemsForFUser(\Bitrix\Sale\Fuser::getId(), SITE_ID);

		if ($obBasket->isEmpty()) {
			$arResult['JS_DATA']['AVAILABLE_STORES'] = [];
			return;
		}

		$arProductIds = [];
		foreach ($obBasket as $obItem) {
			$arProductIds[] = $obItem->getProductId();
		}
		$arProductIds = array_unique($arProductIds);

		$arStores = [];
		$obStore  = StoreTable::getList([
			'filter' => [
				'ACTIVE' => 'Y'
			],
			'select' => [
				'ID'
			],
		]);
		while ($arStore = $obStore->fetch()) {
			$arStores[$arStore['ID']] = [];
		}

		if (empty($arStores)) {
			$arResult['JS_DATA']['AVAILABLE_STORES'] = [];
			return;
		}

		$obStoreProducts = StoreProductTable::getList([
			'filter' => [
				'STORE_ID'   => array_keys($arStores),
				'PRODUCT_ID' => $arProductIds,
			],
			'select' => [
				'STORE_ID',
				'PRODUCT_ID',
				'AMOUNT'
			],
		]);

		while ($arRow = $obStoreProducts->fetch()) {
			$arStores[$arRow['STORE_ID']][$arRow['PRODUCT_ID']] = $arRow['AMOUNT'];
		}

		$arAvailableStores = [];
		foreach ($arStores as $storeId => $arAmounts) {
			$bAllAvailable = true;
			foreach ($obBasket as $obItem) {
				$productId = $obItem->getProductId();
				$quantity  = $obItem->getQuantity();

				if (($arAmounts[$productId] ?? 0) < $quantity) {
					$bAllAvailable = false;
					break;
				}
			}

			if ($bAllAvailable) {
				$arAvailableStores[] = $storeId;
			}
		}

		$arResult['JS_DATA']['AVAILABLE_STORES'] = $arAvailableStores;
	}

	public static function OnOrderNewSendEmail($orderID, &$eventName, &$arFields): void
	{
		$oborder = Order::load($orderID);

		if (empty($oborder)) {
			return;
		}

		$deliveryPrice = $oborder->getDeliveryPrice();
		$currency      = $oborder->getCurrency();

		if ($deliveryPrice > 0) {
			$arFields['ORDER_PRICE_DELIVERY'] = \CurrencyFormat($deliveryPrice, $currency);
		} else {
			$arFields['ORDER_PRICE_DELIVERY'] = 'Бесплатно';
		}
	}
}
