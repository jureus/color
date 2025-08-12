<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

$arDefaultParams = [
	'TYPE_SKU' => 'N',
	'FILTER_HIT_PROP' => 'block',
	'OFFER_TREE_PROPS' => ['-'],
	'SHOW_FAST_VIEW' => 'N',
];
$arParams = array_merge($arDefaultParams, $arParams);

if (!empty($arResult['ITEMS'])) {
	$arSKU = (array)CCatalogSKU::GetInfoByProductIBlock($arParams['IBLOCK_ID']);

	if (!empty($arSKU) && is_array($arSKU)) {
		/* get sku tree props */
		$arParams['SKU_IBLOCK_ID'] = $arSKU['IBLOCK_ID'];
		$arParams['LINK_SKU_PROP_CODE'] = 'CML2_LINK';
		$arParams['USE_CATALOG_SKU'] = true;
		
		$bUseModuleProps = \Bitrix\Main\Config\Option::get("iblock", "property_features_enabled", "N") === "Y";
		if ($bUseModuleProps) {
			$arParams['OFFERS_CART_PROPERTIES'] = \Bitrix\Catalog\Product\PropertyCatalogFeature::getBasketPropertyCodes($arSKU['IBLOCK_ID'], ['CODE' => 'Y']);
			if ($featureProps = \Bitrix\Catalog\Product\PropertyCatalogFeature::getOfferTreePropertyCodes($arSKU["IBLOCK_ID"], array('CODE' => 'Y'))) {
				$arParams['SKU_TREE_PROPS'] = $featureProps;
			}
			if ($featureProps = \Bitrix\Iblock\Model\PropertyFeature::getListPageShowPropertyCodes($arSKU["IBLOCK_ID"], array('CODE' => 'Y'))) {
				$arParams['SKU_PROPERTY_CODE'] = $featureProps;
			}
		}

		if (!$arParams['SKU_TREE_PROPS'] && isset($arParams['OFFERS_CART_PROPERTIES']) && is_array($arParams['OFFERS_CART_PROPERTIES'])) {
			$arParams['SKU_TREE_PROPS'] = $arParams['OFFERS_CART_PROPERTIES'];
		}

		$obSKU = new TSolution\SKU($arParams);
		if ($arParams['SKU_IBLOCK_ID'] && $arParams['SKU_TREE_PROPS']) {
			$arTreeFilter = [
				'=IBLOCK_ID' => $arParams['SKU_IBLOCK_ID'],
				'CODE' => $arParams['SKU_TREE_PROPS']
			];
			$obSKU->getTreePropsByFilter($arTreeFilter, $arSKU);
			$arResult['SKU_CONFIG'] = $obSKU->config;
			$arResult['SKU_CONFIG']['ADD_PICT_PROP'] = $arParams['ADD_PICT_PROP'];
			$arResult['SKU_CONFIG']['SHOW_GALLERY'] = $arParams['SHOW_GALLERY'];
			$arResult['SKU_CONFIG']['ICONS_PROPS'] = [
				'CLASS' => 'md'
			];

			// set only existed values for props
			$arFilterSKU = $GLOBALS[$arParams['FILTER_NAME']];
			if ($arResult['ITEMS']) {
				if ($arFilterSKU && $arFilterSKU['OFFERS_ID']) {
					foreach ($arResult['ITEMS'] as $key => $arItem) {
						if ($arItem['OFFERS']) {
							$arFilteredOffers = array_filter($arItem['OFFERS'], function($arValue) use ($arFilterSKU){
								return in_array($arValue['ID'], $arFilterSKU['OFFERS_ID']);
							});
							if ($arFilteredOffers) {
								$arResult['ITEMS'][$key]['OFFERS'] = $arFilteredOffers;
							}
						}
					}
				}
				$obSKU->setItems($arResult['ITEMS']);
				$obSKU->getNeedValues();
			}

			$obSKU->getPropsValue();
		}
		/* */
	}

	$lastItemKey = end(array_keys($arResult['ITEMS']));
	foreach ($arResult['ITEMS'] as $key => &$arItem) {
		if (($arItem['DETAIL_PICTURE'] && $arItem['PREVIEW_PICTURE']) || (!$arItem['DETAIL_PICTURE'] && $arItem['PREVIEW_PICTURE'])) {
			$arItem['DETAIL_PICTURE'] = $arItem['PREVIEW_PICTURE'];
		}

		$arItem['GALLERY'] = TSolution\Functions::getSliderForItem([
			'TYPE' => 'catalog_block',
			'PROP_CODE' => $arParams['ADD_PICT_PROP'],
			// 'ADD_DETAIL_SLIDER' => false,
			'ITEM' => $arItem,
			'PARAMS' => $arParams,
		]);
		array_splice($arItem['GALLERY'], $arParams['MAX_GALLERY_ITEMS']);
		
		if ($arItem['OFFERS']) {
			if (count($arItem['OFFERS']) > 1) {
				TSolution\Product\Prices::fixOffersMinPrice($arItem['OFFERS'], $arParams);
				$arItem['MIN_PRICE'] = TSolution\Product\Price::getMinPriceFromOffersExt($arItem['OFFERS']);
			}
			else {
				/* get SKU for item */
				if (isset($arItem['OFFER_ID_SELECTED']) && $arItem['OFFER_ID_SELECTED'] > 0) {
					$obSKU->setSelectedItem($arItem['OFFER_ID_SELECTED']);
				}
	
				$obSKU->setItems($arItem['OFFERS']);
				$obSKU->getMatrix();
	
				$arItem['SKU'] = [
					'CURRENT' => $obSKU->currentItem,
					'OFFERS' => $obSKU->items,
					'PROPS' => $obSKU->treeProps
				];
				/* */
			}
		}

		$arItem['LAST_ELEMENT'] = $key == $lastItemKey;
	}
	unset($arItem);

	$arResult['CUSTOM_RESIZE_OPTIONS'] = [];
	if ($arParams['USE_CUSTOM_RESIZE_LIST'] == 'Y') {
		$arIBlockFields = CIBlock::GetFields($arParams['IBLOCK_ID']);
		if ($arIBlockFields['PREVIEW_PICTURE'] && $arIBlockFields['PREVIEW_PICTURE']['DEFAULT_VALUE']) {
			if (
				$arIBlockFields['PREVIEW_PICTURE']['DEFAULT_VALUE']['WIDTH'] &&
				$arIBlockFields['PREVIEW_PICTURE']['DEFAULT_VALUE']['HEIGHT']
			) {
				$arResult['CUSTOM_RESIZE_OPTIONS'] = $arIBlockFields['PREVIEW_PICTURE']['DEFAULT_VALUE'];
			}
		}
	}
}
