<?
namespace Aspro\Premier\Product;

use Bitrix\Main\Loader,
	Bitrix\Main\Localization\Loc,
	Bitrix\Catalog,
	Bitrix\Currency,
	CPremier as Solution,
	CPremierRegionality as SolutionRegionality,
	Aspro\Functions\CAsproPremier as SolutionFunctions,
	Aspro\Premier\Product;

class Service {
	public static function fillPrices(array &$arItems, array $arParams) {
		if (
			!$arItems ||
			!Solution::isSaleMode() ||
			!Loader::includeModule('catalog') ||
			!Loader::includeModule('currency')
		) {
			return;
		}

		$arPriceTypes = \CIBlockPriceTools::GetCatalogPrices($arParams['IBLOCK_ID'], $arParams['PRICE_CODE']);
		$arAllowPriceTypes = \CIBlockPriceTools::GetAllowCatalogPrices($arPriceTypes);
		if (!$arAllowPriceTypes) {
			return;
		}

		$arItemsIDs = array_column($arItems, 'ID');

		$arPrices = [];
		$iterator = Catalog\PriceTable::getList([
			'select' => [
				'ID',
				'PRODUCT_ID',
				'CATALOG_GROUP_ID',
				'PRICE',
				'CURRENCY',
				'QUANTITY_FROM',
				'QUANTITY_TO',
			],
			'filter' => [
				'@PRODUCT_ID' => $arItemsIDs,
				'@CATALOG_GROUP_ID' => $arAllowPriceTypes,
			],
			'order' => [
				'PRODUCT_ID' => 'ASC',
				'CATALOG_GROUP_ID' => 'ASC',
			],
		]);
		while ($row = $iterator->fetch()) {
			if ($row['QUANTITY_FROM'] && $row['QUANTITY_FROM'] !== '1') {
				continue;
			}

			$arPrices[$row['PRODUCT_ID']][$row['CATALOG_GROUP_ID']] = $row;
		}

		$arVatRates = [];
		$iterator = Catalog\VatTable::getList([
			'select' => [
				'ID',
				'RATE',
			],
			'order' => [
				'ID' => 'ASC',
			],
		]);
		while ($row = $iterator->fetch()) {
			$arVatRates[(int)$row['ID']] = (float)$row['RATE'];
		}

		$dbRes = \CCatalogProduct::GetList(
			[
				'ID' => 'DESC',
			],
			[
				'@ID' => $arItemsIDs,
			],
			false,
			[
				'nTopCount' => count($arItemsIDs),
			]
		);
		while ($arProduct = $dbRes->Fetch()) {
			if ($arProduct['AVAILABLE'] === 'Y') {
				$vatRate = (float)$arVatRates[$arProduct['VAT_ID']];

				$arPrices[$arProduct['ID']] = static::getPrices($arProduct, $arPrices[$arProduct['ID']] ?? [], $vatRate, $arParams);

				if ($arPrices[$arProduct['ID']]) {
					$arItems[$arProduct['ID']]['CAN_BUY'] = true;
					$arItems[$arProduct['ID']]['PRICES'] = $arPrices[$arProduct['ID']];
					$arItems[$arProduct['ID']]['SHOW_BUY_BUTTON'] = true;
				}
			}
		}
	}

	public static function getPrices(array $arProduct, array $arPrices, float $vatRate, array $arParams) {
		if ($handler = SolutionFunctions::getCustomFunc(__FUNCTION__)) {
			return call_user_func_array($handler, [$arParams, $arPrices, $arProduct, $vatRate]);
		}

		$userGroups = $GLOBALS['USER'] ? $GLOBALS['USER']->GetUserGroupArray() : [];
		$baseCurrency = Currency\CurrencyManager::getBaseCurrency();

		$currencyConvert = $arParams['CONVERT_CURRENCY'] === 'Y';
		$resultCurrency = ($currencyConvert ? $arParams['CURRENCY_ID'] : null);
		
		$percentVat = $vatRate * 0.01;
		$percentPriceWithVat = 1 + $percentVat;
		$vatInclude = $arProduct['VAT_INCLUDED'] === 'Y';
		
		foreach ($arPrices as &$rawPrice) {
			$priceType = (int)$rawPrice['CATALOG_GROUP_ID'];
			$currency = $rawPrice['CURRENCY'];
			$price = (float)$rawPrice['PRICE'];
			if (!$vatInclude) {
				$price *= $percentPriceWithVat;
			}

			$changeCurrency = $currencyConvert && $currency !== $resultCurrency;
			if ($changeCurrency) {
				$price = \CCurrencyRates::ConvertCurrency($price, $currency, $resultCurrency);
				$currency = $resultCurrency;
			}

			$priceRow = [
				'ID' => $rawPrice['ID'],
				'PRICE_ID' => $rawPrice['CATALOG_GROUP_ID'],
				'CURRENCY' => $currency,
				'VALUE' => $price,
				'DISCOUNT_VALUE' => $price,
				'DISCOUNT_DIFF' => 0,
			];

			$discounts = [];
			if (\CIBlockPriceTools::isEnabledCalculationDiscounts()) {
				\CCatalogDiscountSave::Disable();

				$discounts = \CCatalogDiscount::GetDiscount(
					$arProduct['ID'],
					$arParams['IBLOCK_ID'],
					array($priceType),
					$userGroups,
					'N',
					SITE_ID,
					array()
				);

				\CCatalogDiscountSave::Enable();
			}

			$discountPrice = \CCatalogProduct::CountPriceWithDiscount(
				$price,
				$currency,
				$discounts
			);

			if ($discountPrice !== false) {
				if ($arParams['PRICE_VAT_INCLUDE'] === 'Y') {
					$priceRow['DISCOUNT_VALUE'] = $discountPrice;
				}
				else {
					$price /= $percentPriceWithVat;
					$discountPrice /= $percentPriceWithVat;
					$priceRow['VALUE'] = $price;
					$priceRow['DISCOUNT_VALUE'] = $discountPrice;
				}

				if (
					empty($discounts)
					|| ($priceRow['VALUE'] <= $priceRow['DISCOUNT_VALUE'])
				) {
					$priceRow['VALUE'] = $priceRow['DISCOUNT_VALUE'];
				}
				else {
					$priceRow['DISCOUNT_DIFF'] = $priceRow['VALUE'] - $priceRow['DISCOUNT_VALUE'];
				}
			}

			if ($currency == $baseCurrency) {
				$priceRow['PRICE_SCALE'] = $priceRow['DISCOUNT_VALUE'];
			}
			else {
				$priceRow['PRICE_SCALE'] = \CCurrencyRates::ConvertCurrency(
					$priceRow['DISCOUNT_VALUE'],
					$currency,
					$baseCurrency
				);
			}

			$priceRow['PRINT_VALUE'] = \CCurrencyLang::CurrencyFormat(
				$priceRow['VALUE'],
				$currency
			);

			$priceRow['PRINT_DISCOUNT_VALUE'] = \CCurrencyLang::CurrencyFormat(
				$priceRow['DISCOUNT_VALUE'],
				$currency
			);
	
			$rawPrice = $priceRow;
		}
		unset($rawPrice);

		// event for manipulation item prices
		foreach(GetModuleEvents(Solution::moduleID, 'OnAsproItemGetServicePrices', true) as $arEvent) {
			ExecuteModuleEventEx($arEvent, array($arParams, $arPrices, $arProduct));
		}

		$arMinPrice = null;
		foreach ($arPrices as &$rawPrice) {
			$rawPrice['MIN_PRICE'] = 'N';

			if ($arMinPrice === null || $arMinPrice['PRICE_SCALE'] > $rawPrice['PRICE_SCALE']) {
				$arMinPrice =& $rawPrice;
			}
		}

		if ($arMinPrice) {
			$arMinPrice['MIN_PRICE'] = 'Y';
		}
		unset($arMinPrice);
		
		return $arPrices;
	}

	public static function showImage($arOptions = []) {
		global $APPLICATION;
		$arDefaultOptions = [
			'TYPE' => '',
			'CONTENT_TOP' => '',
			'CONTENT_BOTTOM' => '',
			'WRAP_LINK' => true,
			'ADDITIONAL_WRAPPER_CLASS' => '',
			'ADDITIONAL_IMG_CLASS' => '',
			'RETURN' => false,
			'ITEM' => [],
			'PARAMS' => [],
			'STICKY' => false,
			'FV_WITH_ICON' => 'N',
			'FV_WITH_TEXT' => 'Y',
			'FV_BTN_CLASS' => 'btn btn-xs btn-default',
			'FV_FORM_NAME' => 'fast_view_services',
		];
		$arConfig = array_merge($arDefaultOptions, $arOptions);

		if ($handler = SolutionFunctions::getCustomFunc(__FUNCTION__)) {
			return call_user_func_array($handler, [$arConfig]);
		}

		$arParams = $arConfig['PARAMS'];
		$arItem = $arConfig['ITEM'];
		?>
		<?ob_start();?>
			<div class="image-list <?=$arConfig['ADDITIONAL_WRAPPER_CLASS'];?>">
				<div class="image-list-wrapper js-image-block<?=($arConfig['STICKY'] ? ' sticky-block' : '')?>">
					<?Product\Common::showFastView([
						'ITEM' => $arItem,
						'PARAMS' => $arParams,
						'WITH_ICON' => $arConfig['FV_WITH_ICON'],
						'WITH_TEXT' => $arConfig['FV_WITH_TEXT'],
						'BTN_CLASS' => $arConfig['FV_BTN_CLASS'],
						'FORM_NAME' => $arConfig['FV_FORM_NAME'],
					]);?>
					<?if($arParams['SHOW_GALLERY'] != 'N'):?>
						<?Product\Image::showSectionGallery([
							'TYPE' => $arConfig['TYPE'],
							'ADDITIONAL_IMG_CLASS' => $arConfig['ADDITIONAL_IMG_CLASS'],
							'ITEM' => $arItem,
							'PARAMS' => $arParams,
						]);?>
					<?else:?>
						<?Product\Image::showImg([
							'TYPE' => $arConfig['TYPE'],
							'WRAP_LINK' => $arConfig['WRAP_LINK'],
							'ADDITIONAL_IMG_CLASS' => $arConfig['ADDITIONAL_IMG_CLASS'],
							'ITEM' => $arItem,
							'PARAMS' => $arParams,
						]);?>
					<?endif;?>
				</div>
				<?if ($arConfig['CONTENT_BOTTOM']):?>
					<?=$arConfig['CONTENT_BOTTOM'];?>
				<?endif;?>
			</div>
		<?
		$html = ob_get_contents();
		ob_end_clean();

		// event for manipulation
		foreach (GetModuleEvents(Solution::moduleID, 'OnAspro'.ucfirst(__FUNCTION__), true) as $arEvent) {
			ExecuteModuleEventEx($arEvent, array($arConfig, &$html));
		}

		if ($arConfig['RETURN']) {
			return $html;
		}
		else {
			echo $html;
		}
	}

	public static function getCanBuy($arItem) {
		if (Solution::isSaleMode()) {
			return isset($arItem['CAN_BUY']) && $arItem['CAN_BUY'];
		}

		if (!empty($arItem['PROPERTIES']['FORM_ORDER']['VALUE_XML_ID'])) {
			return $arItem['PROPERTIES']['FORM_ORDER']['VALUE_XML_ID'] == 'YES';
		}

		return false;
	}
}
