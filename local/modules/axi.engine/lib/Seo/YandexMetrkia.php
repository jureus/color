<?php

namespace Axi\Seo;

use Axi\App;
use Axi\Models\Catalog;
use Axi\Models\YandexMetricaActionTable;
use Bitrix\Main\Loader;
use Bitrix\Sale\BasketItemBase;
use CIBlockElement;
use CIBlockSection;

class YandexMetrkia
{
	public static function isActive(): bool
	{
		return \Axi\App::getSetting('seo', 'ymec')
		       && Loader::includeModule('catalog');
	}

	/**
	 * @see https://yandex.ru/support/metrica/ecommerce/data.html#about__action_data
	 *
	 * @param string $type  detail|add|remove|purchase
	 * @param array $arProducts  [id*, price, quantity, coupon][]
	 * @param array|null $arAction  [id,coupon,goal_id,revenue] only for purchase
	 *
	 * @return void
	 * @throws \Exception
	 */
	public static function registerAction(string $type, array $arProducts, ?array $arAction = []): void
	{
		if (!self::isActive()) {
			return;
		}

		App::setCookie('YM_HAS_ACTION', 'Y', time() + 86400);

		$arData = [
			'products' => self::prepareProducts($arProducts),
		];

		if (!empty($arAction)) {
			$arData['actionField'] = $arAction;
		}

		$arAction = [
			'ecommerce' => [
				'currencyCode' => \Bitrix\Currency\CurrencyManager::GetBaseCurrency(),
				$type          => $arData,
			],
		];

		if ($type == 'detail') {
			self::renderPush($arAction);
		} else {
			YandexMetricaActionTable::register($arAction);
		}
	}

	public static function renderPush($arAction): void
	{
		$sAction = \Bitrix\Main\Web\Json::encode($arAction);

		echo <<<SCRPT
<script type="text/javascript">
    window.dataLayer.push(JSON.parse('{$sAction}'));
</script>
SCRPT;
	}

	/**
	 * Call in catalog.element
	 *
	 * @param $productId
	 *
	 * @return void
	 * @throws \Exception
	 */
	public static function registerDetailAction($productId): void
	{
		\Axi\Seo\YandexMetrkia::registerAction('detail', [
			[
				'id' => $productId,
			],
		]);
	}

	public static function registerBasketActions(
		\Bitrix\Sale\BasketBase $basket,
		\Bitrix\Sale\BasketBase $previousBasket
	): void {
		if (!self::isActive()) {
			return;
		}

		$previousBasketItems = $previousBasket->getBasketItems();
		$basketItems         = $basket->getBasketItems();

		foreach ($previousBasketItems as $previousBasketItem) {
			$basketItem = $basket->getItemById($previousBasketItem->getId());

			if (!$basketItem) {
				$arProduct = self::getBasketItemData($previousBasketItem);
				\Axi\Seo\YandexMetrkia::registerAction('remove', [$arProduct]);
				continue;
			}

			$diff = $basketItem->getQuantity() - $previousBasketItem->getQuantity();
			if ($diff != 0) {
				$actionType            = $diff > 0 ? 'add' : 'remove';
				$arProduct             = self::getBasketItemData($basketItem);
				$arProduct['quantity'] = abs($diff);
				\Axi\Seo\YandexMetrkia::registerAction($actionType, [$arProduct]);
			}
		}

		foreach ($basketItems as $basketItem) {
			$previousBasketItem = $previousBasket->getItemById($basketItem->getId());
			if (!$previousBasketItem) {
				$arProduct = self::getBasketItemData($basketItem);
				\Axi\Seo\YandexMetrkia::registerAction('add', [$arProduct]);
			}
		}
	}

	public static function registerPurchaseAction(\Bitrix\Sale\Order $order): void
	{
		if (!self::isActive()) {
			return;
		}

		$basket       = $order->getBasket();
		$discountData = $order->getDiscount()->getApplyResult();
		$arCoupon     = array_keys($discountData['COUPON_LIST']);
		$coupon       = implode(',', $arCoupon);

		$basketItems = $basket->getBasketItems();
		$arProducts  = [];
		foreach ($basketItems as $basketItem) {
			$arItem = self::getBasketItemData($basketItem);
			if ($coupon) {
				$arItem['coupon'] = $coupon;
			}
			$arProducts[] = $arItem;
		}

		$arAction = [
			'id'      => $order->getId(),
			'revenue' => $order->getPrice(),
		];
		if ($coupon) {
			$arAction['coupon'] = $coupon;
		}

		\Axi\Seo\YandexMetrkia::registerAction('purchase', $arProducts, $arAction);
	}

	/**
	 * @see https://yandex.ru/support/metrica/ecommerce/data.html#about__product_data
	 *
	 * @param array $arProducts  [id*, price, quantity, coupon]
	 *
	 * @return array [id,name,brand,category,coupon,price,quantity][]
	 */
	public static function prepareProducts(array $arProducts): array
	{
		$arResult = [];
		foreach ($arProducts as $arProduct) {
			if (empty($arProduct['id'])) {
				continue;
			}
			$arProductData = self::getProductData($arProduct['id']);
			if (empty($arProductData)) {
				continue;
			}

			$arResult[] = array_merge($arProductData, $arProduct);
		}

		return $arResult;
	}

	public static function getBasketItemData(BasketItemBase $basketItem): array
	{
		return [
			'id'       => $basketItem->getProductId(),
			'quantity' => $basketItem->getQuantity(),
			'price'    => $basketItem->getPrice(),
		];
	}

	public static function getProductData($productId, $iblockId = IBLOCK_CATALOG): array
	{
		$arProduct = CIBlockElement::GetByID($productId)->GetNext();
		if (empty($arProduct)) {
			return [];
		}

		$arResult = [
			'id'    => $arProduct['ID'],
			'name'  => $arProduct['NAME'],
			'price' => Catalog::getProductPrice($productId),
		];

		$category = self::getCategoryPath($iblockId, $arProduct['IBLOCK_SECTION_ID']);
		if (!empty($category)) {
			$arResult['category'] = $category;
		}

		return $arResult;
	}

	public static function getCategoryPath($iblockId, $sectionId): string
	{
		$categoryPath  = [];
		$categoriesRes = CIBlockSection::GetNavChain($iblockId, $sectionId);

		while ($category = $categoriesRes->GetNext()) {
			$categoryPath[] = $category['NAME'];
		}

		return implode('/', $categoryPath);
	}
}
