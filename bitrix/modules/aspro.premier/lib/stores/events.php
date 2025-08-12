<?
namespace Aspro\Premier\Stores;

use Bitrix\Main\Loader,
	Aspro\Premier\Stores\Property,
	Aspro\Premier\Product\Quantity;

class Events {
	static string $delProductID = '';
	static array $updateProductInfo = [];

	static public function OnCatalogStoreAdd($id, $arFields) {
		if (!Property::checkLiveHandlers()) {
			return;
		}

		$arStoreFields = Property::getOneBXStore($id);
		$hlStoreId = Property::getHLStoreId($id);
		if ($hlStoreId) {
			Property::updateHLStore($hlStoreId, $arStoreFields);
		}
		else {
			Property::addHLStore($arStoreFields);
		}
	}

	static public function OnCatalogStoreUpdate($id, $arFields) {
		if (!Property::checkLiveHandlers()) {
			return;
		}

		$arStoreFields = Property::getOneBXStore($id);
		$hlStoreId = Property::getHLStoreId($id);
		if ($hlStoreId) {
			Property::updateHLStore($hlStoreId, $arStoreFields);
		}
		else {
			Property::addHLStore($arStoreFields);
		}
	}

	static public function OnCatalogStoreDelete($id) {
		if (!Property::checkLiveHandlers()) {
			return;
		}

		$hlStoreId = Property::getHLStoreId($id);
		if ($hlStoreId) {
			Property::deleteHLStore($hlStoreId);
		}
	}

	static public function OnStoreProductAdd($id, $arFields) {
		if (!Property::checkLiveHandlers()) {
			return;
		}

		if (
			isset($arFields['PRODUCT_ID']) &&
			$arFields['PRODUCT_ID']
		) {
			Property::setStoreFilterProp([
				'PRODUCT_ID' => $arFields['PRODUCT_ID'],
				'FROM_EVENT' => true,
			]);
		}
	}

	static public function OnStoreProductUpdate($id, $arFields) {
		if (!Property::checkLiveHandlers()) {
			return;
		}

		if (
			isset($arFields['PRODUCT_ID']) &&
			$arFields['PRODUCT_ID']
		) {
			if (
				isset(static::$updateProductInfo[$id]) &&
				isset($arFields['AMOUNT']) &&
				static::$updateProductInfo[$id] !== $arFields['AMOUNT'] &&
				(
					(
						static::$updateProductInfo[$id] == 0 ||
						$arFields['AMOUNT'] == 0
					)
				)
			) {
				Property::setStoreFilterProp([
					'PRODUCT_ID' => $arFields['PRODUCT_ID'],
					'FROM_EVENT' => true,
				]);
				
				unset(static::$updateProductInfo[$id]);
			}
		}
	}

	static public function OnBeforeStoreProductUpdate($id, $arFields) {
		if (!Property::checkLiveHandlers()) {
			return;
		}

		if (
			isset($arFields['PRODUCT_ID']) &&
			$arFields['PRODUCT_ID'] &&
			isset($arFields['STORE_ID'])
		) {
			$arStoreProductInfo = Quantity::CCatalogStore_GetList(
				[],
				[
					'PRODUCT_ID' => $arFields['PRODUCT_ID'],
					'ID' => $arFields['STORE_ID'],
				],
				false,
				false,
				[
					'ID',
					'PRODUCT_AMOUNT',
					'PRODUCT_ID',
					'STORE_ID',
				]
			);
			if (!empty($arStoreProductInfo) && is_array($arStoreProductInfo)) {
				static::$updateProductInfo[$id] = reset($arStoreProductInfo)['PRODUCT_AMOUNT'];
			}
		}
	}

	static public function OnBeforeStoreProductDelete($id) {
		if (!Property::checkLiveHandlers()) {
			return;
		}

		Loader::IncludeModule('catalog');

		$rsStoreProduct = \Bitrix\Catalog\StoreProductTable::getlist([
			'filter' => ['=ID' => $id],
			'select' => ['PRODUCT_ID'],
		]);
		if ($arStoreProduct = $rsStoreProduct->fetch()) {
			static::$delProductID = $arStoreProduct['PRODUCT_ID'];
		}
	}

	static public function OnStoreProductDelete($id) {
		if (!Property::checkLiveHandlers()) {
			return;
		}

		if (!empty(static::$delProductID)) {
			Property::setStoreFilterProp(
				[
					'PRODUCT_ID' => static::$delProductID,
					'FROM_EVENT' => true,
				]
			);

			static::$delProductID = '';
		}
	}

	static public function OnAfterIBlockElementUpdate($arFields) {
		if (!Property::checkLiveHandlers()) {
			return;
		}

		if (isset($arFields['ID']) && $arFields['ID']) {
			Property::setStoreFilterProp([
				'PRODUCT_ID' => $arFields['ID'],
				'FROM_EVENT' => true,
			]);
		}
	}

	static public function OnProductSetUpdate($id, $arFields) {
		if (!Property::checkLiveHandlers()) {
			return;
		}

		Loader::IncludeModule('catalog');

		$setItem = \CCatalogProductSet::getSetByID($id);
		if ($setItem && isset($setItem['ITEM_ID']) && $setItem['ITEM_ID']) {
			Property::setStoreFilterProp([
				'PRODUCT_ID' => $setItem['ITEM_ID'],
				'FROM_EVENT' => true,
			]);
		}
	}

	static public function OnProductSetAdd($id, $arFields) {
		if (!Property::checkLiveHandlers()) {
			return;
		}

		Loader::IncludeModule('catalog');

		$setItem = \CCatalogProductSet::getSetByID($id);
		if ($setItem && isset($setItem['ITEM_ID']) && $setItem['ITEM_ID']) {
			Property::setStoreFilterProp([
				'PRODUCT_ID' => $setItem['ITEM_ID'],
				'FROM_EVENT' => true,
			]);
		}
	}
}
