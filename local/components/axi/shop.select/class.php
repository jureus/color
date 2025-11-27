<?php

use Axi\App;
use Axi\Regionality;
use Axi\Iblock\Element;
use Axi\Iblock\Section;
use Bitrix\Main\Engine\ActionFilter;
use Bitrix\Main\Engine\Contract\Controllerable;
use Bitrix\Main\Engine\Response\AjaxJson;
use Bitrix\Sale\Basket;
use Bitrix\Sale\Fuser;

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
	die();
}

class AxiShopSelectComponent extends CBitrixComponent implements Controllerable
{
	private string $currentShopId;

	public function onPrepareComponentParams($arParams): array
	{
		$this->currentShopId = App::getCookie(Regionality::COOKIE_SELECTED_SHOP_ID);

		return $arParams;
	}

	public function setData(): void
	{
		$arFilter = [
			'IBLOCK_ID' => Regionality::REGIONALITY_IBLOCK_ID,
		];

		$arCities = Section::fetchList($arFilter);
		$arCities = ['ALL_STORES' => ['ID' => 'DEFAULT']] + $arCities;

		$arSelect = [
			'ACTIVE',
			'IBLOCK_SECTION_ID'
		];

		$arProperties = [
			'STORES_LINK'
		];

		$arStores = Element::fetchList($arFilter, $arSelect, $arProperties);
		array_unshift($arStores, [
			'ID'                => 0,
			'NAME'              => 'Все магазины',
			'IBLOCK_SECTION_ID' => 'ALL_STORES',
			'STORES_LINK'       => [0],
			'ACTIVE'            => 'Y',
		]);

		foreach ($arStores as $arStore) {
			$sectionId = $arStore['IBLOCK_SECTION_ID'];
			if (empty($arCities[$sectionId])) {
				continue;
			}

			$storeId               = reset($arStore['STORES_LINK']);
			$activityStoreCssClass = ($arStore['ACTIVE'] !== 'Y') ? 'disabled' : '';
			$currentStoreCssClass  = $this->currentShopId == $storeId ? 'current' : '';

			$arCities[$sectionId]['STORES'][] = [
				'ID'                 => $arStore['ID'],
				'NAME'               => $arStore['NAME'],
				'STORE_ID'           => $storeId,
				'ACTIVITY_CSS_CLASS' => $activityStoreCssClass,
				'CURRENT_CSS_CLASS'  => $currentStoreCssClass,
			];
		}

		$this->arResult['STORES'] = $arCities;
	}

	public function executeComponent(): void
	{
		$this->setData();
		$this->includeComponentTemplate();
	}

	public function configureActions(): array
	{
		$arPreFilter = [
			new ActionFilter\Csrf(),
		];

		return [
			'setStore' => [
				'prefilters'  => $arPreFilter,
				'postfilters' => []
			]
		];
	}

	public function setStoreAction($storeId): AjaxJson
	{
		App::setCookie(Regionality::COOKIE_SELECTED_SHOP_ID, $storeId);
		$this->clearCurrentBasket();
		BXClearCache(true, '/catalog/');

		return AjaxJson::createSuccess();
	}

	private function clearCurrentBasket(): void
	{
		$fUserId = Fuser::getId();

		if (empty($fUserId)) {
			return;
		}

		$basket = Basket::loadItemsForFUser($fUserId, SITE_ID);
		if ($basket->isEmpty()) {
			return;
		}

		foreach ($basket as $basketItem) {
			$basketItem->delete();
		}

		$basket->save();
	}
}
