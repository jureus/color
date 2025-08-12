<?
namespace Aspro\Premier\Itemaction;

use Bitrix\Main\Localization\Loc,
	Bitrix\Main\Loader,
	Bitrix\Main\Config\Option,
	Bitrix\Main\SystemException,
	CPremier as Solution,
	CPremierCache as SolutionCache;
use Bitrix\Sale;

Loc::loadMessages(__FILE__);

class Basket extends Base {
	use Trait\User,
		Trait\Site,
		Trait\Element;

	protected static $siteId = '';
	protected static $userId = false;
	protected static $bModified = true;

	// used for overload
	public static function __callStatic($name, $arguments) {
		if (method_exists(static::class, $name)) {
			return static::{$name}(...$arguments);
		}
	}

	public static function getFUserId(): int {
		if (!Loader::includeModule('sale')) {
			throw new SystemException(Loc::getMessage('ITEMACTION_BASKET_ERROR_MODULE_SALE'));
		}

		$userId = static::getUserId();

		return $userId ? \Bitrix\Sale\Fuser::getIdByUserId($userId) : \Bitrix\Sale\Fuser::getId();
	}

	public static function getItems(): array {
		static $result;

		if (static::$bModified) {
			$result = [
				'BASKET' => [],
				'DELAY' => [],
				'NOT_AVAILABLE' => [],
			];

			if (Loader::includeModule('sale')) {
				$arServicesProducts = Service::getServicesProducts();

				$basket = \Bitrix\Sale\Basket::loadItemsForFUser(static::getFUserId(), static::getSiteId());
				foreach ($basket as $basketItem) {
					$basketId = $basketItem->getId();
					$productId = $basketItem->getProductId();

					// exclude services with linked products
					if (!isset($arServicesProducts[$basketId])) {
						if ($basketItem->canBuy()) {
							if ($basketItem->isDelay()) {
								$result['DELAY'][$productId] += $basketItem->getQuantity();
							}
							else {
								$result['BASKET'][$productId] += $basketItem->getQuantity();
							}
						}
						else {
							$result['NOT_AVAILABLE'][$productId] += $basketItem->getQuantity();
						}
					}
				}
			}

			static::$bModified = false;
		}

		return $result;
	}

	// private method for overload in child classes
	private static function addItem(int $id, float $quantity, array $arPropsOptions = []) {
		$result = [
			'changed_services' => [],
		];

		if ($id <= 0) {
			throw new SystemException(Loc::getMessage('ITEMACTION_BASKET_ERROR_ITEM_ID'));
		}

		$arItem = static::getElement($id);
		if (!$arItem) {
			throw new SystemException(Loc::getMessage('ITEMACTION_BASKET_ERROR_ITEM'));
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
            'appendQuantity' => $appendQuantity,
		] = $arPropsOptions;

		$basket = \Bitrix\Sale\Basket::loadItemsForFUser(static::getFUserId(), static::getSiteId());

        $properties = null;
        if ($bAddProps) {
            $properties = [];

            $mxResult = \CCatalogSku::GetProductInfo($id);
            if (is_array($mxResult)) {
                if ($propsList || strlen($skuTreeProps)) {
                    $properties = \CIBlockPriceTools::GetOfferProperties(
                        $id,
                        $mxResult['IBLOCK_ID'],
                        $propsList,
                        $skuTreeProps
                    );
                }
            } else {
                if ($propsList) {
                    $properties = \CIBlockPriceTools::CheckProductProperties(
                        $iblockId,
                        $id,
                        $propsList,
                        $propsValues,
                        $bPartProps
                    );
                }

                if (!is_array($properties)) {
                    throw new SystemException(Loc::getMessage('ITEMACTION_BASKET_CATALOG_PARTIAL_BASKET_PROPERTIES_ERROR'));
                }
            }
        }

		if ($basketItem = static::getExistsItem($basket, $id, $properties)) {
            $currentQuantity = $appendQuantity ? $basketItem->getField('QUANTITY') : 0;

            $basketItem->setField('QUANTITY', $currentQuantity + $quantity);
            $basketItem->setField('DELAY', 'N');
        } else {
            $providerClass = 'CCatalogProductProvider';
            if (
                Loader::includeModule('catalog')
                && class_exists('\Bitrix\Catalog\Product\Basket')
                && method_exists('\Bitrix\Catalog\Product\Basket', 'getDefaultProviderName')
            ) {
                $providerClass = \Bitrix\Catalog\Product\Basket::getDefaultProviderName();
            }

            $arFields = [
                'QUANTITY' => $quantity,
                'CURRENCY' => \Bitrix\Currency\CurrencyManager::getBaseCurrency(),
                'LID' => self::getSiteId(),
                'PRODUCT_PROVIDER_CLASS' => $providerClass,
            ];

            $basketItem = $basket->createItem('catalog', $id);
            $basketItem->setFields($arFields);

            if ($bAddProps) {
                $basketItemPropertyCollection = $basketItem->getPropertyCollection();

                foreach ($properties as $arProperty) {
                    $propertyItem = $basketItemPropertyCollection->createItem();
                    $propertyItem->setFields($arProperty);
                }
            }
        }

        $r = $basket->save();
		if (!$r->isSuccess()) {
			throw new SystemException(implode('. ', $r->getErrorMessages()));
		}
		else {
			// add linked services
			$request = \Bitrix\Main\Application::getInstance()->getContext()->getRequest();
			$request->addFilter(new \Bitrix\Main\Web\PostDecodeFilter);

			$services = $request->get('services');
			if (
				$services &&
				is_array($services)
			) {
				foreach ($services as $service) {
					$serviceId = intval($service['ID'] ?? 0);
					$quantity = floatval($service['quantity'] ?? 0);

					if (
						$serviceId > 0 &&
						$quantity > 0
					) {
						Service::addItem($serviceId, $id, $quantity);
						$result['changed_services'][] = Service::joinId($serviceId, $id);
					}
				}
			}
		}

		static::$bModified = true;

		return $result;
	}

	// private method for overload in child classes
	private static function removeItem(int $id) {
		$result = [
			'changed_services' => [],
		];

		if ($id <= 0) {
			throw new SystemException(Loc::getMessage('ITEMACTION_BASKET_ERROR_ITEM_ID'));
		}

		$arItem = static::getElement($id);
		if (!$arItem) {
			throw new SystemException(Loc::getMessage('ITEMACTION_BASKET_ERROR_ITEM'));
		}

		$iblockId = $arItem['IBLOCK_ID'];

		if (!Loader::includeModule('sale')) {
			throw new SystemException(Loc::getMessage('ITEMACTION_BASKET_ERROR_MODULE_SALE'));
		}

		$basket = \Bitrix\Sale\Basket::loadItemsForFUser(static::getFUserId(), static::getSiteId());

		// remove linked services
		$arServicesProducts = Service::getServicesProducts();
		foreach ($arServicesProducts as $basketId => $arServicesProduct) {
			if ($arServicesProduct['PRODUCT_ID'] == $id) {
				Service::removeItem($arServicesProduct['SERVICE_ID'], $id);
				$result['changed_services'][] = Service::joinId($arServicesProduct['SERVICE_ID'], $id);
			}
		}

		if ($basketItem = $basket->getExistsItem('catalog', $id)) {
			$basketItem->delete();
		}
		else {
			$dbBasketItems = \CSaleBasket::GetList(
				array("NAME" => "ASC", "ID" => "ASC"),
				array("PRODUCT_ID" => $id, "FUSER_ID" => \CSaleBasket::GetBasketUserID(), "LID" => SITE_ID, "ORDER_ID" => "NULL"),
				false, false, array("ID", "DELAY")
			)->Fetch();
			if(!empty($dbBasketItems)){
				\CSaleBasket::Delete($dbBasketItems["ID"]);
			}
		}

		$r = $basket->save();
		if (!$r->isSuccess()) {
			throw new SystemException(implode('. ', $r->getErrorMessages()));
		}

		static::$bModified = true;

		return $result;
	}

	public static function clear() {
        if (Loader::includeModule('sale')) {
            $basket = \Bitrix\Sale\Basket::loadItemsForFUser(static::getFUserId(), static::getSiteId());
            foreach ($basket as $basketItem) {
                if ($basketItem->canBuy()) {
                    if (!($basketItem->isDelay())) {
						$basketItem->delete();
                    }
                }
            }

			$basket->save();
        } else {
            $arItems = static::getItems()['BASKET'];
            foreach ($arItems as $id => $quantity) {
                static::removeItem($id);
            }
        }
	}

	public static function getCount(): int {
		$items = static::getItems();

		return count($items['BASKET'] ?? []);
	}

	public static function getTitle(): string {
		$items = static::getItems();
		$count = count($items['BASKET']);

		if ($count) {
			return '';
		}
		else {
			return Loc::getMessage('ITEMACTION_BASKET_EMPTY_TITLE');
		}
	}

    protected static function getExistsItem(Sale\Basket $basket, int $productId, ?array $properties): ?Sale\BasketItem
    {
        $foundItem = null;
        foreach ($basketItems = $basket->getBasketItems() as $key => $basketItem) {
            if ((int) $basketItem->getField('PRODUCT_ID') !== $productId) {
                continue;
            }

            if ($basketItem->getField('MODULE') !== 'catalog') {
                continue;
            }


            if ($key === array_key_first($basketItems)) {
                $foundItem = $basketItem;
            }

            /** @var Sale\BasketPropertiesCollection $basketPropertyCollection */
            $basketPropertyCollection = $basketItem->getPropertyCollection();
            if ($properties) {
                if ($basketPropertyCollection->isPropertyAlreadyExists($properties)) {
                    return $basketItem;
                }
            } elseif (!count($basketPropertyCollection)) {
                return $basketItem;
            }
        }

        return $foundItem;
    }
}
