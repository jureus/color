<?
use Bitrix\Main\Type\Collection;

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
}
else {
	$arFilter = [
		'ACTIVE' => 'Y',
		'PRODUCT_ID' => $arParams['ELEMENT_ID'],
		'+SITE_ID' => SITE_ID,
		'ISSUING_CENTER' => 'Y',
	];

	$dbRes = CCatalogStore::GetList(
		[
			'TITLE' => 'ASC',
			'ID' => 'ASC'
		],
		$arFilter,
		false,
		false,
		$arSelect
	);
	while ($store = $dbRes->GetNext()) {
		$amount = $store['PRODUCT_AMOUNT'] ?? 0;
		$quantity += $amount;
	}

	unset($arResult['STORES']);
	$arResult['STORES'][0]['NUM_AMOUNT'] = $arResult['STORES'][0]['AMOUNT'] = $quantity;
}

$order = ($arParams['STORES_FILTER_ORDER'] == 'SORT_ASC' ? SORT_ASC : SORT_DESC);
if ($arParams['STORES_FILTER'] == 'TITLE') {
	Collection::sortByColumn($arResult['STORES'], array($arParams['STORES_FILTER'] => $order));
}
else {
	Collection::sortByColumn($arResult['STORES'], array($arParams['STORES_FILTER'] => array(SORT_NUMERIC, $order), 'TITLE' => $order));
}
