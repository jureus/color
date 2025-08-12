<?php

namespace Axi\Seo;

use CIBlock;

class Url
{
	public static function repair($iblockId, $needRepairOneC = false): void
	{
		$arFieldValues = [
			"TRANSLITERATION" => "Y",
			"TRANS_LEN"       => 100,
			"TRANS_CASE"      => "L",
			"TRANS_SPACE"     => "-",
			"TRANS_OTHER"     => "-",
			"TRANS_EAT"       => "Y",
		];
		$arIBFields    = [
			"CODE"         => ["DEFAULT_VALUE" => $arFieldValues],
			"SECTION_CODE" => ["DEFAULT_VALUE" => $arFieldValues],
		];
		CIBlock::SetFields($iblockId, $arIBFields);

		if ($needRepairOneC) {
			\Bitrix\Main\Config\Option::set('catalog', '1C_TRANSLIT_REPLACE_CHAR', '-');
		}

		// with uppercase variants when collation supports - [[:upper:]а-я_ ]
		// limit = 10000 - just run few times
		self::repairSections($iblockId);
		self::repairElements($iblockId);
	}

	public static function repairSections($iblockId): void
	{
		$connection = \Bitrix\Main\Application::getConnection();
		$sqlHelper  = $connection->getSqlHelper();

		$result = $connection->query(
			"SELECT ID, CODE FROM b_iblock_section 
                WHERE IBLOCK_ID = {$iblockId} AND CODE REGEXP '[а-я_ ]'
                LIMIT 10000"
		);
		while ($arRow = $result->fetch()) {
			// именно код, чтобы была возможность сделать склейку
			$newCode        = \Axi\Fields::translit(trim($arRow['CODE']));
			$escapedNewCode = $sqlHelper->forSql($newCode);
			$id             = (int)$arRow['ID'];

			$connection->queryExecute(
				"UPDATE b_iblock_section SET CODE = '{$escapedNewCode}' 
                        WHERE IBLOCK_ID = {$iblockId} AND ID = {$id}"
			);
		}
	}

	public static function repairElements($iblockId): void
	{
		$connection = \Bitrix\Main\Application::getConnection();
		$sqlHelper  = $connection->getSqlHelper();

		$result = $connection->query(
			"SELECT ID, CODE FROM b_iblock_element 
                WHERE IBLOCK_ID = {$iblockId} AND CODE REGEXP '[а-я_ ]'
                LIMIT 10000"
		);
		while ($arRow = $result->fetch()) {
			// именно код, чтобы была возможность сделать склейку
			$newCode        = \Axi\Fields::translit(trim($arRow['CODE']));
			$escapedNewCode = $sqlHelper->forSql($newCode);
			$id             = (int)$arRow['ID'];

			$connection->queryExecute(
				"UPDATE b_iblock_element SET CODE = '{$escapedNewCode}'
                        WHERE IBLOCK_ID = {$iblockId} AND ID = {$id}"
			);
		}
	}
}