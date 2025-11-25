<?php

namespace Axi\Handler;

use CIBlockElement;
use Axi\Iblock\Element;
use Bitrix\Main\Application;
use Bitrix\Main\Event;
use Bitrix\Catalog\StoreProductTable;

class Catalog
{
	private static array $deletedProductIds = [];

	public static function PriceOnAfterAdd(Event $event): void
	{
		self::PriceOnAfterAddAndUpdate($event);
	}

	public static function PriceOnAfterUpdate(Event $event): void
	{
		self::PriceOnAfterAddAndUpdate($event);
	}

	public static function PriceOnAfterAddAndUpdate(Event $event): void
	{
		$app = Application::getInstance();
		// $app->addBackgroundJob(['\Axi\Models\Catalog', 'updatePriceProperty']);
	}

	public static function MeasureRatioOnBeforeUpdate(&$eventObject)
	{
		$productId = $eventObject->getParameter('fields')['PRODUCT_ID'];
		$result    = new \Bitrix\Main\ORM\EventResult;

		$arFilter = [
			'ID'     => $productId,
			'ACTIVE' => 'Y',
		];

		$arProperties = [
			'PROP_377',
		];

		$arElement = Element::fetchItem($arFilter, [], $arProperties);

		if ($arElement["IBLOCK_ID"] == \Axi\Models\Catalog::CATALOG_IBLOCK_ID && !empty($arElement["PROP_377"])) {
			$result->modifyFields(['RATIO' => $arElement["PROP_377"]]);
		}

		return $result;
	}

	public static function OnStoreProductAdd($id, $arFields): void
	{
		$productId = (int)($arFields['PRODUCT_ID'] ?? 0);
		if (!empty($productId)) {
			Iblock::checkProductIrreducibleBalance($productId);
		}
	}

	public static function OnStoreProductUpdate($id, $arFields): void
	{
		$productId = (int)($arFields['PRODUCT_ID'] ?? 0);
		if (!empty($productId)) {
			Iblock::checkProductIrreducibleBalance($productId);
		}
	}

	public static function OnBeforeStoreProductDelete($id): void
	{
		$storeProduct = StoreProductTable::getList([
			'select' => ['PRODUCT_ID'],
			'filter' => ['=ID' => $id],
			'limit'  => 1,
		])->fetch();

		if ($storeProduct && !empty($storeProduct['PRODUCT_ID'])) {
			self::$deletedProductIds[$id] = (int)$storeProduct['PRODUCT_ID'];
		}
	}

	public static function OnStoreProductDelete($id): void
	{
		if (isset(self::$deletedProductIds[$id])) {
			$productId = self::$deletedProductIds[$id];
			unset(self::$deletedProductIds[$id]);
			Iblock::checkProductIrreducibleBalance($productId);
		}
	}
}