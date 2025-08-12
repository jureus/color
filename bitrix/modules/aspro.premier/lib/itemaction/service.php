<?
namespace Aspro\Premier\Itemaction;

use Bitrix\Main\Localization\Loc,
	Bitrix\Main\Loader,
	Bitrix\Main\Config\Option,
	Bitrix\Main\SystemException,
	CPremier as Solution,
	CPremierCache as SolutionCache;

Loc::loadMessages(__FILE__);

class Service extends Basket {
	const SERVICE_BLOCK_PROPERTY_CODE_PRODUCT = 'BUY_PRODUCT_PROP';
	const BASKET_PROPERTY_CODE_SERVICE_PRODUCT = 'ASPRO_BUY_PRODUCT_ID';

	protected static $siteId = '';
	protected static $userId = '';
	protected static $bModified = true;

	// used for overload
	public static function __callStatic($name, $arguments) {
		if (method_exists(static::class, $name)) {
			return static::{$name}(...$arguments);
		}
	}

	public static function joinId(int $id, int $productId): string {
		return $id.'_'.$productId;
	}

	public static function splitId(string $id): array {
		$tmp = explode('_', $id);
		return [
			'id' => $tmp[0],
			'productId' => $tmp[1],
		];
	}

	public static function getItems(): array {
		static $result;

		if (static::$bModified) {
			$result = [];

			if (Loader::includeModule('sale')) {
				$arServicesProducts = static::getServicesProducts();
				$arBasketProductsIds = [];

				$basket = \Bitrix\Sale\Basket::loadItemsForFUser(static::getFUserId(), static::getSiteId());
				foreach ($basket as $basketItem) {
					$productId = $basketItem->getProductId();
					$arBasketProductsIds[] = $productId;
				}

				foreach ($basket as $basketItem) {
					$basketId = $basketItem->getId();

					if (isset($arServicesProducts[$basketId])) {
						$arServiceProduct = $arServicesProducts[$basketId];

						if (
							!$basketItem->canBuy() ||
							!in_array($arServiceProduct['PRODUCT_ID'], $arBasketProductsIds)
						) {
							$basketItem->delete();
							continue;
						}

						$result[static::joinId($arServiceProduct['SERVICE_ID'], $arServiceProduct['PRODUCT_ID'])] += $basketItem->getQuantity();
					}
				}

				foreach ($arServicesProducts as $basketId => $arServiceProduct) {
					if (!$basketId) {
						\Bitrix\Sale\Internals\BasketPropertyTable::delete($arServiceProduct['ID']);
					}
					elseif (!in_array($arServiceProduct['PRODUCT_ID'], $arBasketProductsIds)) {
						\CSaleBasket::Delete($basketId);
					}
				}
			}

			static::$bModified = false;
		}

		return $result;
	}

	// private method to overload in child classes
	private static function addItem(int $id, int $productId, float $quantity, array $arPropsOptions = []) {
		if ($id <= 0) {
			throw new SystemException(Loc::getMessage('ITEMACTION_BASKET_ERROR_ITEM_ID'));
		}

		$arItem = static::getElement($id);
		if (!$arItem) {
			throw new SystemException(Loc::getMessage('ITEMACTION_BASKET_ERROR_ITEM'));
		}

		if ($productId <= 0) {
			throw new SystemException(Loc::getMessage('ITEMACTION_SERVICE_ERROR_PRODUCT_ID'));
		}

		$arProduct = static::getElement($productId);
		if (!$arProduct) {
			throw new SystemException(Loc::getMessage('ITEMACTION_SERVICE_ERROR_PRODUCT'));
		}

		$iblockId = $arItem['IBLOCK_ID'];

		if (!Loader::includeModule('sale')) {
			throw new SystemException(Loc::getMessage('ITEMACTION_BASKET_ERROR_MODULE_SALE'));
		}

		[
			'bAddProps' => $bAddProps, 
			'bPartProps' => $bPartProps,
			'propsList' => $propsList, 
			'skuTreeProps' => $skuTreeProps,
			'propsValues' => $propsValues,
		] = $arPropsOptions;

		$res = \Bitrix\Sale\Internals\BasketTable::getList([
			'order' => [
				'NAME' => 'asc',
				'ID' => 'asc'
			],
			'filter' => [
				'LID' => static::getSiteId(),
				'FUSER_ID' => static::getFUserId(),
				'ORDER_ID' => null,
				'PRODUCT_ID' => $productId,
			],
			'limit' => 1,
			'select' => [
				'ID',
				'SORT',
			],
		]);
		if ($basketItemProduct = $res->fetchObject()) {
			$bAddProps = true;
			$propsList = is_array($propsList) ? $propsList : [];
			$propsValues = is_array($propsValues) ? $propsValues : [];

			$propsList[] = static::SERVICE_BLOCK_PROPERTY_CODE_PRODUCT;
			$propsValues[static::SERVICE_BLOCK_PROPERTY_CODE_PRODUCT] = $productId;
		}
		else {
			throw new SystemException(Loc::getMessage('ITEMACTION_SERVICE_ERROR_ADD_PRODUCT_FIRST'));
		}

		if ($bAddProps) {
			$properties = [];

			$mxResult = \CCatalogSku::GetProductInfo($id);
			if (is_array($mxResult)) {
				if (
					$propsList || 
					strlen($skuTreeProps)
				) {
					$properties = \CIBlockPriceTools::GetOfferProperties(
						$id,
						$mxResult['IBLOCK_ID'],
						$propsList,
						$skuTreeProps
					);
				}
			}
			else {
				if ($propsList) {
					$properties = \CIBlockPriceTools::CheckProductProperties(
						$iblockId,
						$id,
						$propsList,
						$propsValues,
						$bPartProps
					);
				}

				$properties = is_array($properties) ? $properties : [];
				$properties[] = [
					'NAME' => 'link_id',
					'CODE' => static::BASKET_PROPERTY_CODE_SERVICE_PRODUCT,
					'VALUE' => $productId,
				];

				if (!is_array($properties)) {
					throw new SystemException(Loc::getMessage('ITEMACTION_SERVICE_CATALOG_PARTIAL_BASKET_PROPERTIES_ERROR'));
				}
			}
		}

		$basket = \Bitrix\Sale\Basket::loadItemsForFUser(static::getFUserId(), static::getSiteId());

		if ($basketItem = $basket->getExistsItem('catalog', $id, $properties)) {
			$basketItem->setField('QUANTITY', $quantity);
			$basketItem->setField('DELAY', 'N');
			$basketItem->setField('SORT', $basketItemProduct->getSort());
		}
		else {
			$providerClass = 'CCatalogProductProvider';
			if (
				Loader::includeModule('catalog') &&
				class_exists('\Bitrix\Catalog\Product\Basket') && 
				method_exists('\Bitrix\Catalog\Product\Basket', 'getDefaultProviderName')
			) {
				$providerClass = \Bitrix\Catalog\Product\Basket::getDefaultProviderName();
			}

			$arFields = [
				'QUANTITY' => $quantity,
				'CURRENCY' => \Bitrix\Currency\CurrencyManager::getBaseCurrency(),
				'LID' => static::getSiteId(),
				'PRODUCT_PROVIDER_CLASS' => $providerClass,
				'SORT' => $basketItemProduct->getSort(),
			];

			$basketItem = $basket->createItem('catalog', $id);
			$basketItem->setFields($arFields);
		}

		if ($bAddProps) {
			$basketItemPropertyCollection = $basketItem->getPropertyCollection();

			foreach ($properties as $arProperty) {
				$propertyItem = $basketItemPropertyCollection->getPropertyItemByValue($arProperty);
				if (!$propertyItem) {
					$propertyItem = $basketItemPropertyCollection->createItem();
				}

				$propertyItem->setFields($arProperty);
			}
		}

		$r = $basket->save();
		if (!$r->isSuccess()) {
			throw new SystemException(implode('. ', $r->getErrorMessages()));
		}
		
		static::$bModified = true;
	}

	// private method to overload in child classes
	private static function removeItem(int $id, int $productId) {
		if ($id <= 0) {
			throw new SystemException(Loc::getMessage('ITEMACTION_BASKET_ERROR_ITEM_ID'));
		}

		$arItem = static::getElement($id);
		if (!$arItem) {
			throw new SystemException(Loc::getMessage('ITEMACTION_BASKET_ERROR_ITEM'));
		}

		if ($productId <= 0) {
			throw new SystemException(Loc::getMessage('ITEMACTION_SERVICE_ERROR_PRODUCT_ID'));
		}

		$arProduct = static::getElement($productId);
		if (!$arProduct) {
			throw new SystemException(Loc::getMessage('ITEMACTION_SERVICE_ERROR_PRODUCT'));
		}

		$iblockId = $arItem['IBLOCK_ID'];

		if (!Loader::includeModule('sale')) {
			throw new SystemException(Loc::getMessage('ITEMACTION_BASKET_ERROR_MODULE_SALE'));
		}

		$basket = \Bitrix\Sale\Basket::loadItemsForFUser(static::getFUserId(), static::getSiteId());
		$arServicesProducts = static::getServicesProducts();

		$res = \Bitrix\Sale\Internals\BasketTable::getList([
			'order' => [
				'NAME' => 'asc',
				'ID' => 'asc'
			],
			'filter' => [
				'LID' => static::getSiteId(),
				'FUSER_ID' => static::getFUserId(),
				'ORDER_ID' => null,
				'PRODUCT_ID' => $productId,
			],
			'limit' => 1,
			'select' => [
				'ID',
				'SORT',
			],
		]);
		if ($basketItemProduct = $res->fetchObject()) {
			foreach ($arServicesProducts as $basketId => $arServicesProduct) {
				if (
					$arServicesProduct['SERVICE_ID'] == $id &&
					$arServicesProduct['PRODUCT_ID'] == $productId
				) {
					\CSaleBasket::Delete($basketId);

					break;
				}
			}
		}

		$r = $basket->save();
		if (!$r->isSuccess()) {
			throw new SystemException(implode('. ', $r->getErrorMessages()));
		}
	
		static::$bModified = true;
	}

	public static function clear() {
		$arItems = static::getItems();
		foreach ($arItems as $tmp => $quantity) {
			[$id, $productId] = explode('_', $tmp);
			static::removeItem($id, $productId);
		}	
	}

	public static function getCount(): int {
		return count(static::getItems());
	}

	public static function getTitle(): string {
		return '';
	}

	public static function getServicesProducts(): array {
		static $arServicesProducts;

		if (static::$bModified) {
			$arServicesProducts = [];

			if (Loader::includeModule('sale')) {
				$res = \Bitrix\Sale\Internals\BasketPropertyTable::getList([
					'filter' => [
						'CODE' => static::BASKET_PROPERTY_CODE_SERVICE_PRODUCT,
						'BASKET.FUSER_ID' => static::getFUserId(),
						'BASKET.LID' => static::getSiteId(),
						'BASKET.ORDER_ID' => NULL,
					],
					'select' => [
						'ID',
						'BASKET_ID',
						'VALUE',
						'SERVICE_ID' => 'BASKET.PRODUCT_ID',
					],
				]);
				while ($arBasketItemProperty = $res->fetch()) {
					if ($arBasketItemProperty['VALUE'] > 0) {
						$arServicesProducts[$arBasketItemProperty['BASKET_ID']] = [
							'ID' => $arBasketItemProperty['ID'],
							'BASKET_ID' => $arBasketItemProperty['BASKET_ID'],
							'SERVICE_ID' => $arBasketItemProperty['SERVICE_ID'],
							'PRODUCT_ID' => $arBasketItemProperty['VALUE'],
						];
					}
				}
			}
		}

		return $arServicesProducts;
	}
}
