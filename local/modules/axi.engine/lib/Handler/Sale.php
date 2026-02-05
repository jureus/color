<?php

namespace Axi\Handler;

use Axi\File;
use CIBlockElement;
use Axi\Models\Basket;
use Bitrix\Sale\Order;
use Axi\Seo\YandexMetrkia;
use Axi\Regionality;
use Axi\App;
use Axi\Iblock\Element;
use Bitrix\Main\Event;
use Bitrix\Sale\BasketBase;
use Bitrix\Main\EventResult;
use Bitrix\Catalog\ProductTable;
use Bitrix\Catalog\StoreTable;
use Bitrix\Catalog\StoreProductTable;

class Sale
{
	public const SELF_PICKUP_EVENT = 'ORDER_SELF_PICKUP';
	public const PICKUP_TIME_PROP_CODE = 'DATE';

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
		/** @var BasketBase $basket */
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
		/** @var BasketBase $basket */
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

		$basketItems = self::buildBasketItemsData($obBasket);
		if (empty($basketItems)) {
			$arResult['JS_DATA']['AVAILABLE_STORES'] = [];
			return;
		}

		$arProductIds = [];
		foreach ($basketItems as $item) {
			if (!empty($item['IS_SET']) && !empty($item['SET_ITEMS'])) {
				foreach ($item['SET_ITEMS'] as $setItem) {
					$arProductIds[] = $setItem['ID'];
				}
			} else {
				$arProductIds[] = $item['PRODUCT_ID'];
			}
		}
		$arProductIds = array_unique($arProductIds);

		$arProductStoreRestrictions = self::getAllowedStoresByProducts($arProductIds);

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
			if (self::isStoreAvailableForBasket($storeId, $arAmounts, $basketItems, $arProductStoreRestrictions)) {
				$arAvailableStores[] = $storeId;
			}
		}

		$arActiveStoreIds = self::getActiveStoreIdsFromRegionality();
		if (!empty($arActiveStoreIds)) {
			$arAvailableStores = array_intersect($arAvailableStores, $arActiveStoreIds);
		}

		$arResult['JS_DATA']['AVAILABLE_STORES'] = is_array($arAvailableStores) ? $arAvailableStores : [];

		if (!empty($arResult['JS_DATA']['STORE_LIST'])) {
			if (empty($arResult['JS_DATA']['AVAILABLE_STORES'])) {
				$arResult['JS_DATA']['STORE_LIST'] = [];
			} else {
				$arFilteredStoreList = [];
				foreach ($arResult['JS_DATA']['STORE_LIST'] as $storeId => $storeData) {
					$storeIdForCompare = (int)($storeData['ID'] ?? $storeId);
					if (in_array($storeIdForCompare, $arResult['JS_DATA']['AVAILABLE_STORES'], true)) {
						$arFilteredStoreList[$storeId] = $storeData;
					}
				}
				$arResult['JS_DATA']['STORE_LIST'] = $arFilteredStoreList;
			}
		}
	}

	protected static function getAllowedStoresByProducts(array $productIds): array
	{
		if (empty($productIds)) {
			return [];
		}

		$arRestrictions   = array_fill_keys($productIds, null);
		$arProductIblocks = [];

		$arFilter = [
			'ID'     => $productIds,
			'ACTIVE' => 'Y',
		];

		$arProducts = Element::fetchList($arFilter);

		foreach ($arProducts as $arProduct) {
			$productId                    = $arProduct['ID'];
			$arProductIblocks[$productId] = $arProduct['IBLOCK_ID'];
		}

		if (empty($arProductIblocks)) {
			return $arRestrictions;
		}

		$arProductRegions = [];
		foreach ($arProductIblocks as $productId => $iblockId) {
			$obProp = CIBlockElement::GetProperty(
				$iblockId,
				$productId,
				[],
				['CODE' => 'LINK_REGION']
			);

			while ($arProp = $obProp->Fetch()) {
				if (!empty($arProp['VALUE'])) {
					$arProductRegions[$productId][] = $arProp['VALUE'];
				}
			}
		}

		if (empty($arProductRegions)) {
			return $arRestrictions;
		}

		$arRegionIds = [];
		foreach ($arProductRegions as $regionIds) {
			foreach ($regionIds as $regionId) {
				$arRegionIds[] = $regionId;
			}
		}
		$arRegionIds = array_unique($arRegionIds);

		if (empty($arRegionIds)) {
			return $arRestrictions;
		}

		$arRegions = Element::fetchList(
			[
				'IBLOCK_ID' => Regionality::REGIONALITY_IBLOCK_ID,
				'ACTIVE'    => 'Y',
				'ID'        => $arRegionIds,
			],
			[],
			['STORES_LINK']
		);

		$arRegionStores = [];
		foreach ($arRegions as $arRegion) {
			$regionId = (int)$arRegion['ID'];

			if (empty($arRegion['STORES_LINK'])) {
				continue;
			}

			$regionStores = is_array($arRegion['STORES_LINK'])
				? $arRegion['STORES_LINK']
				: [$arRegion['STORES_LINK']];

			foreach ($regionStores as $storeId) {
				if ($storeId === null || $storeId === '') {
					continue;
				}
				$arRegionStores[$regionId][] = (int)$storeId;
			}

			if (!empty($arRegionStores[$regionId])) {
				$arRegionStores[$regionId] = array_values(array_unique($arRegionStores[$regionId]));
			}
		}

		foreach ($arProductRegions as $productId => $regionIds) {
			$productStores = [];
			foreach ($regionIds as $regionId) {
				if (!empty($arRegionStores[$regionId])) {
					$productStores = array_merge($productStores, $arRegionStores[$regionId]);
				}
			}

			if (!empty($productStores)) {
				$arRestrictions[$productId] = $productStores;
			} else {
				$arRestrictions[$productId] = [];
			}
		}

		return $arRestrictions;
	}

	protected static function buildBasketItemsData(BasketBase $basket): array
	{
		$arProductIds = [];
		foreach ($basket as $basketItem) {
			$arProductIds[] = $basketItem->getProductId();
		}
		$arProductIds = array_unique($arProductIds);

		$productTypes = [];
		if (!empty($arProductIds)) {
			$productIterator = ProductTable::getList([
				'select' => ['ID', 'TYPE'],
				'filter' => ['=ID' => $arProductIds],
			]);
			while ($arProduct = $productIterator->fetch()) {
				$productTypes[(int)$arProduct['ID']] = (int)$arProduct['TYPE'];
			}
		}

		$basketItems = [];
		foreach ($basket as $basketItem) {
			$productId = $basketItem->getProductId();
			$item      = [
				'PRODUCT_ID' => $productId,
				'QUANTITY'   => $basketItem->getQuantity(),
				'IS_SET'     => false,
				'SET_ITEMS'  => [],
			];

			if (($productTypes[$productId] ?? ProductTable::TYPE_PRODUCT) === ProductTable::TYPE_SET) {
				$setItems = self::getSetItems($productId);
				if (!empty($setItems)) {
					$item['IS_SET']    = true;
					$item['SET_ITEMS'] = $setItems;
				}
			}

			$basketItems[] = $item;
		}

		return $basketItems;
	}

	protected static function getSetItems(int $setProductId): array
	{
		static $cache = [];

		if (isset($cache[$setProductId])) {
			return $cache[$setProductId];
		}

		$result = [];
		$sets   = \CCatalogProductSet::getAllSetsByProduct($setProductId, \CCatalogProductSet::TYPE_SET);
		if (!empty($sets)) {
			$set = reset($sets);
			if (!empty($set['ITEMS']) && is_array($set['ITEMS'])) {
				foreach ($set['ITEMS'] as $item) {
					$itemId = (int)($item['ITEM_ID'] ?? 0);
					if ($itemId <= 0) {
						continue;
					}
					$quantity = (float)($item['QUANTITY'] ?? 1);
					$result[] = [
						'ID'       => $itemId,
						'QUANTITY' => $quantity > 0 ? $quantity : 1,
					];
				}
			}
		}

		return $cache[$setProductId] = $result;
	}

	protected static function isStoreAvailableForBasket(
		int $storeId,
		array $storeAmounts,
		array $basketItems,
		array $productStoreRestrictions
	): bool {
		foreach ($basketItems as $item) {
			if (!empty($item['IS_SET']) && !empty($item['SET_ITEMS'])) {
				foreach ($item['SET_ITEMS'] as $setItem) {
					$productId       = $setItem['ID'];
					$requiredAmount  = $setItem['QUANTITY'] * $item['QUANTITY'];
					$availableAmount = $storeAmounts[$productId] ?? 0;

					if ($availableAmount < $requiredAmount) {
						return false;
					}

					if (array_key_exists($productId, $productStoreRestrictions)) {
						$allowedStores = $productStoreRestrictions[$productId];
						if (
							$allowedStores !== null
							&& (empty($allowedStores) || !in_array($storeId, $allowedStores, true))
						) {
							return false;
						}
					}
				}
			} else {
				$productId       = $item['PRODUCT_ID'];
				$requiredAmount  = $item['QUANTITY'];
				$availableAmount = $storeAmounts[$productId] ?? 0;

				if ($availableAmount < $requiredAmount) {
					return false;
				}

				if (array_key_exists($productId, $productStoreRestrictions)) {
					$allowedStores = $productStoreRestrictions[$productId];
					if (
						$allowedStores !== null
						&& (empty($allowedStores) || !in_array($storeId, $allowedStores, true))
					) {
						return false;
					}
				}
			}
		}

		return true;
	}

	public static function getActiveStoreIdsFromRegionality(): array
	{
		$arFilter = [
			'IBLOCK_ID' => Regionality::REGIONALITY_IBLOCK_ID,
			'ACTIVE'    => 'Y',
		];

		$arProperties = [
			'STORES_LINK'
		];

		$arStores = Element::fetchList($arFilter, [], $arProperties);

		$arActiveStoreIds = [];
		foreach ($arStores as $arStore) {
			if (!empty($arStore['STORES_LINK']) && is_array($arStore['STORES_LINK'])) {
				foreach ($arStore['STORES_LINK'] as $storeId) {
					$arActiveStoreIds[] = $storeId;
				}
			} elseif (!empty($arStore['STORES_LINK'])) {
				$arActiveStoreIds[] = $arStore['STORES_LINK'];
			}
		}

		return array_unique($arActiveStoreIds);
	}

	public static function OnOrderNewSendEmail($orderID, &$eventName, &$arFields): void
	{
		$oborder = Order::load($orderID);

		if (empty($oborder)) {
			return;
		}

		$isSelfPickup = self::isSelfPickupOrder($oborder);
		if (!empty($isSelfPickup)) {
			$pickupStore = self::getSelfPickupStoreData($oborder);
			if (!empty($pickupStore)) {
				$arFields['PICKUP_STORE_ADDRESS'] = $pickupStore['ADDRESS'] ?? '';
			}

			$pickupTime = self::getOrderPropertyValueByCode($oborder, self::PICKUP_TIME_PROP_CODE);
			if (!empty($pickupTime)) {
				$arFields['ORDER_PICKUP_TIME'] = $pickupTime;
			}

			$eventName = self::SELF_PICKUP_EVENT;
		}

		$deliveryPrice = $oborder->getDeliveryPrice();
		$currency      = $oborder->getCurrency();

		if ($deliveryPrice > 0) {
			$arFields['ORDER_PRICE_DELIVERY'] = \CurrencyFormat($deliveryPrice, $currency);
		} else {
			$arFields['ORDER_PRICE_DELIVERY'] = 'Бесплатно';
		}
	}

	public static function isSelfPickupOrder(Order $order): bool
	{
		$obShipmentCollection = $order->getShipmentCollection();
		foreach ($obShipmentCollection as $obShipment) {
			if ($obShipment->isSystem()) {
				continue;
			}

			$deliveryName = $obShipment->getField('DELIVERY_NAME');
			if (mb_stripos($deliveryName, 'самовывоз') !== false) {
				return true;
			}
		}

		return false;
	}

	public static function getSelfPickupStoreData(Order $order): false|array
	{
		$obShipmentCollection = $order->getShipmentCollection();

		foreach ($obShipmentCollection as $obShipment) {
			if ($obShipment->isSystem()) {
				continue;
			}

			$storeId = $obShipment->getStoreId();
			if (empty($storeId)) {
				continue;
			}

			$store = StoreTable::getRow([
				'filter' => [
					'ID' => $storeId
				],
				'select' => [
					'ADDRESS',
				],
			]);

			if (!empty($store)) {
				return $store;
			}
		}

		return false;
	}

	public static function getOrderPropertyValueByCode(Order $order, string $propertyCode): ?string
	{
		$obPropertyCollection = $order->getPropertyCollection();
		$propertyValueItem    = $obPropertyCollection->getItemByOrderPropertyCode($propertyCode);
		if (empty($propertyValueItem)) {
			foreach ($obPropertyCollection as $propertyItem) {
				$propCode = $propertyItem->getField('CODE');
				if ($propCode == $propertyCode) {
					$propertyValueItem = $propertyItem;
					break;
				}
			}
		}

		if (empty($propertyValueItem)) {
			return null;
		}

		return $propertyValueItem->getValue();
	}
}

