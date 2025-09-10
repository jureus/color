<?php

namespace Axi\Handler;

use CIBlockElement;
use Axi\Iblock\Element;
use Bitrix\Main\Application;
use Bitrix\Main\Event;

class Catalog
{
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
}