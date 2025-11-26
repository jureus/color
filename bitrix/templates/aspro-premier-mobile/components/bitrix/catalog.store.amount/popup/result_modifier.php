<?php

use Bitrix\Main\Type\Collection;
use Bitrix\Catalog\StoreProductTable;
use Bitrix\Catalog\StoreTable;
use Axi\Models\Catalog;
use Axi\Regionality;
use Axi\Iblock\Element;
use Axi\Iblock\Section;

$arSelect = [
	'ID',
	'PRODUCT_AMOUNT',
	'ADDRESS',
	'SORT',
	'TITLE',
	'GPS_N',
	'GPS_S',
	'SCHEDULE',
	'EMAIL',
	'DESCRIPTION',
	'UF_METRO',
	'UF_PHONES',
];

$isSet         = ($arParams['IS_SET'] ?? 'N') === 'Y';
$setProductIds = [];
$setItemsData  = [];
if ($isSet && !empty($arParams['SET_ITEMS']) && is_array($arParams['SET_ITEMS'])) {
	foreach ($arParams['SET_ITEMS'] as $item) {
		$productId = (int)($item['ID'] ?? 0);
		$quantity  = (float)($item['QUANTITY'] ?? 1);
		if ($productId > 0) {
			$setProductIds[]          = $productId;
			$setItemsData[$productId] = [
				'ID'       => $productId,
				'QUANTITY' => $quantity > 0 ? $quantity : 1,
			];
		}
	}

	$setProductIds = array_values(array_unique($setProductIds));

	if (empty($setProductIds)) {
		$isSet        = false;
		$setItemsData = [];
	}
}

$arParams['FIELDS'] = array_merge($arParams['FIELDS'] ?? [], $arParams['USER_FIELDS'] ?? []);

if ($arParams['FIELDS']) {
	foreach ($arParams['FIELDS'] as $key => $field) {
		if ($field) {
			if (
				!in_array($field, $arSelect) &&
				!in_array($field, ['COORDINATES'])
			) {
				$arSelect[] = $field;
			}
		}
		else {
			unset($arParams['FIELDS'][$key]);
		}
	}
}

if ($arParams['SHOW_GENERAL_STORE_INFORMATION'] != 'Y') {
	$arStoresIDs = $arStoresByID = [];

	foreach ($arResult['STORES'] as $key => $arStore) {
		$arStoresIDs[] = $arStore['ID'];
		$arStoresByID[$arStore['ID']] = &$arResult['STORES'][$key];
	}

	if ($arStoresIDs) {
		$dbRes = CCatalogStore::GetList(
			[
				'TITLE' => 'ASC',
				'ID' => 'ASC'
			],
			[
				'ACTIVE' => 'Y',
				'PRODUCT_ID' => $arParams['ELEMENT_ID'],
				'ID' => $arStoresIDs
			],
			false,
			false,
			$arSelect
		);
		while ($store = $dbRes->Fetch()) {
			if ($arStoresByID[$store['ID']]) {
				$arStore =& $arStoresByID[$store['ID']];
	
				$arStore['NUM_AMOUNT'] = $store['PRODUCT_AMOUNT'];
				$arStore['SORT'] = $store['SORT'];
				$arStore['TITLE'] = $store['TITLE'];
				$arStore['ADDRESS'] = $store['ADDRESS'];
				$arStore['EMAIL'] = $store['EMAIL'];
				$arStore['SCHEDULE'] = $store['SCHEDULE'];
				$arStore['GPS_N'] = $store['GPS_N'];
				$arStore['GPS_S'] = $store['GPS_S'];
				$arStore['DESCRIPTION'] = $store['DESCRIPTION'];
				
				$arStore['METRO'] = TSolution::unserialize($store['UF_METRO']);
				$store['UF_PHONES'] = TSolution::unserialize($store['UF_PHONES']);
				$arStore['PHONE'] = $store['UF_PHONES'] ? array_unique(array_merge((array)$arStore['PHONE'], (array)$store['UF_PHONES'])) : $arStore['PHONE'];
	
				unset($arStore);
			}
		}
	}
} else {
	if ($isSet && !empty($setProductIds) && !empty($setItemsData)) {
		$irreducibleBalances = [];

		foreach ($setProductIds as $productId) {
			$irreducibleBalance = null;
			$obProps            = CIBlockElement::GetProperty(
				Catalog::CATALOG_IBLOCK_ID,
				$productId,
				[],
				['CODE' => Catalog::CATALOG_IRREDUCIBLE_BALANCE_PROPERTY]
			);
			if ($arProperty = $obProps->Fetch()) {
				if ($arProperty['VALUE'] !== '') {
					$irreducibleBalance = (int)$arProperty['VALUE'];
				}
			}
			$irreducibleBalances[$productId] = $irreducibleBalance;
		}

		$allStoreIds = [];

		$arFilter = [
			'IBLOCK_ID' => Regionality::REGIONALITY_IBLOCK_ID,
		];

		$arCities = Section::fetchList($arFilter);

		$arFilter = [
			'IBLOCK_ID' => Regionality::REGIONALITY_IBLOCK_ID,
			'ACTIVE'    => 'Y',
		];

		$arElementSelect = [
			'ACTIVE',
			'IBLOCK_SECTION_ID'
		];

		$arProperties = [
			'STORES_LINK'
		];

		$arStores = Element::fetchList($arFilter, $arElementSelect, $arProperties);

		foreach ($arStores as $arStore) {
			$sectionId = $arStore['IBLOCK_SECTION_ID'];
			if (empty($arCities[$sectionId])) {
				continue;
			}

			$storeId = reset($arStore['STORES_LINK']);
			if ($storeId && !in_array($storeId, $allStoreIds)) {
				$allStoreIds[] = (int)$storeId;
			}
		}

		$storeAmounts = [];
		if (!empty($allStoreIds)) {
			$obStoreProducts = StoreProductTable::getList([
				'filter' => [
					'STORE_ID'   => $allStoreIds,
					'PRODUCT_ID' => $setProductIds,
				],
				'select' => [
					'STORE_ID',
					'PRODUCT_ID',
					'AMOUNT'
				],
			]);

			while ($arRow = $obStoreProducts->fetch()) {
				$storeId   = (int)$arRow['STORE_ID'];
				$productId = (int)$arRow['PRODUCT_ID'];
				$amount    = (float)$arRow['AMOUNT'];

				if (!isset($storeAmounts[$storeId])) {
					$storeAmounts[$storeId] = [];
				}
				$storeAmounts[$storeId][$productId] = $amount;
			}
		}

		$availableStoreIds = [];
		foreach ($allStoreIds as $storeId) {
			$isStoreAvailable = true;

			foreach ($setItemsData as $setItem) {
				$productId          = $setItem['ID'];
				$requiredQuantity   = $setItem['QUANTITY'];
				$availableAmount    = $storeAmounts[$storeId][$productId] ?? 0;
				$irreducibleBalance = $irreducibleBalances[$productId] ?? null;

				if ($irreducibleBalance !== null && $irreducibleBalance > 0) {
					if ($availableAmount <= $irreducibleBalance) {
						$isStoreAvailable = false;
						break;
					}
				}

				if ($availableAmount < $requiredQuantity) {
					$isStoreAvailable = false;
					break;
				}
			}

			if ($isStoreAvailable) {
				$availableStoreIds[] = $storeId;
			}
		}

		if (!empty($availableStoreIds)) {
			$arStores = [];
			foreach ($availableStoreIds as $storeId) {
				$obStore = StoreTable::getList([
					'filter' => [
						'ACTIVE'         => 'Y',
						'ID'             => $storeId,
						'ISSUING_CENTER' => 'Y',
					],
					'select' => ['*'],
				]);

				if ($store = $obStore->fetch()) {
					$arStores[$store['ID']] = $store;
				}
			}

			$arResult['STORES'] = [];

			foreach ($availableStoreIds as $storeId) {
				$storeId = (int)$storeId;
				if (!isset($arStores[$storeId])) {
					continue;
				}
				$store = $arStores[$storeId];

				$minAmount = null;
				foreach ($setProductIds as $productId) {
					$amount             = ($storeAmounts[$storeId][$productId] ?? 0);
					$irreducibleBalance = $irreducibleBalances[$productId] ?? null;

					if ($irreducibleBalance !== null && $irreducibleBalance > 0) {
						$amount = max(0, $amount - $irreducibleBalance);
					}

					if ($amount <= 0) {
						$minAmount = 0;
						break;
					}

					if ($minAmount === null || $amount < $minAmount) {
						$minAmount = $amount;
					}
				}

				$arResult['STORES'][] = [
					'ID'          => $storeId,
					'NUM_AMOUNT'  => $minAmount !== null ? $minAmount : 0,
					'AMOUNT'      => $minAmount !== null ? $minAmount : 0,
					'REAL_AMOUNT' => $minAmount !== null ? $minAmount : 0,
					'SORT'        => $store['SORT'] ?? 0,
					'TITLE'       => $store['TITLE'] ?? '',
					'ADDRESS'     => $store['ADDRESS'] ?? '',
					'EMAIL'       => $store['EMAIL'] ?? '',
					'SCHEDULE'    => $store['SCHEDULE'] ?? '',
					'GPS_N'       => $store['GPS_N'] ?? '',
					'GPS_S'       => $store['GPS_S'] ?? '',
					'DESCRIPTION' => $store['DESCRIPTION'] ?? '',
					'METRO'       => TSolution::unserialize($store['UF_METRO'] ?? ''),
					'PHONE'       => TSolution::unserialize($store['UF_PHONES'] ?? '') ?: [],
					'URL'         => $arParams['STORE_PATH'] ? str_replace(
						'#ID#',
						$storeId,
						$arParams['STORE_PATH']
					) : '/contacts/stores/' . $storeId . '/',
					'COORDINATES' => [
						'GPS_N' => $store['GPS_N'] ?? '',
						'GPS_S' => $store['GPS_S'] ?? '',
					],
					'IMAGE_ID'    => $store['IMAGE_ID'] ?? '',
				];

				$arParams['SHOW_GENERAL_STORE_INFORMATION'] = 'N';
			}
		} else {
			$arResult['STORES'] = [];
		}
	}
}

$order = ($arParams['STORES_FILTER_ORDER'] == 'SORT_ASC' ? SORT_ASC : SORT_DESC);
if ($arParams['STORES_FILTER'] == 'TITLE') {
	Collection::sortByColumn($arResult['STORES'], array($arParams['STORES_FILTER'] => $order));
}
else {
	Collection::sortByColumn($arResult['STORES'], array($arParams['STORES_FILTER'] => array(SORT_NUMERIC, $order), 'TITLE' => $order));
}
