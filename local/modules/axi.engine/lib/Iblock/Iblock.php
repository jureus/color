<?php

namespace Axi\Iblock;

use Bitrix\Iblock\IblockTable;

class Iblock
{
	public const CACHE_TTL = 86400;

	public static function getIdByCode(string $sCode): int
	{
		$obCache = new \Axi\Cache(self::CACHE_TTL, [$sCode]);
		if ($obCache->startCache()) {
			$arResult = IblockTable::getList([
				'filter' => ['=CODE' => $sCode],
			])->fetch();
			$obCache->endCache($arResult);
		} else {
			$arResult = $obCache->getCacheData();
		}

		if (empty($arResult['ID'])) {
			throw new \Exception("IBlock $sCode not found");
		}

		return (int)$arResult['ID'];
	}
}
