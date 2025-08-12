<?php

namespace Axi\Handler;

use Bitrix\Main\Event;

class Dev2funImagecompress
{
	// не имеет смысла, т.к. функционал исключений добавили в модуль
	public static function OnBeforePostConvertImage(Event $event): void
	{
		$arExclude = [
			'apple-icon',
			'android-icon',
			'ms-icon',
			'favicon',
		];

		$arParameters = $event->getParameters();
		if (is_array($arParameters[0])) {
			foreach ($arParameters[0] as $k => $image) {
				foreach ($arExclude as $excludeItem) {
					if (mb_substr_count($image, $excludeItem) > 0) {
						unset($arParameters[0][$k]);
					}
				}
			}
		}
	}
}