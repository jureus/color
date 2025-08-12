<?php

namespace Axi\Handler;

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
}