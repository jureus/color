<?
namespace Aspro\Premier\Agents\Stickers;

use Bitrix\Main\Config\Option,
	CPremier as Solution;

abstract class Base {
	protected static function getNameClass() {
		return static::class;
	}

	protected static function getCatalogIblockId(string $siteId) {
		return Option::get(Solution::moduleID, 'CATALOG_IBLOCK_ID', '', $siteId);
	}

	protected static function getIBlockID(string $code, string $siteId): ?int {
		$db = \CIBlock::GetList(
			[],
			[
				'ACTIVE' => 'Y',
				'CODE' => '%_' . $code,
				'LID' => $siteId,
			],
		);
		while ($arIblock = $db->Fetch()) {
			return $arIblock['ID'];
		}

		return null;
	}

	protected static function getStickerId(string $siteId, string $externalId) {
		$catalogIblockId = static::getCatalogIblockId($siteId);

		$rsResult = \CIBlockProperty::GetPropertyEnum('HIT', [], ['IBLOCK_ID' => $catalogIblockId, 'EXTERNAL_ID' => $externalId]);
		if ($arEnum = $rsResult->GetNext()) {
			return $arEnum['ID'];
		}

		return 0;
	}

	protected static function getStickers(string $iblockId, string $idElement) :array {
		$arValues = [];

		$rsResult = \CIBlockElement::GetProperty($iblockId, $idElement, [], ['CODE' => 'HIT']);
		while ($arResult = $rsResult->Fetch()) {
			if ($arResult['VALUE']) {
				$arValues[] = $arResult['VALUE'];
			}
		}

		return $arValues;
	}

	protected static function updateStikers(array $arValuesUpdate) {
		if ($arValuesUpdate) {
			foreach ($arValuesUpdate as $idElement => $values) {
				\CIBlockElement::SetPropertyValuesEx($idElement, false, ['HIT' => $values ?: false]);
			}
		}
	}

	protected static function addSticker(string $valueId, array &$arValues) :bool {
		if (!in_array($valueId, $arValues)) {
			$arValues[] = $valueId;

			return true;
		}

		return false;
	}

	protected static function deleteSticker(string $valueId, array &$arValues) :bool {
		$key = array_search($valueId, $arValues);
		if ($key !== false) {
			unset($arValues[$key]);

			return true;
		}

		return false;
	}

	public static function add(string $siteId, $days) {
		$agentName = static::getNameClass().'::run("'.$siteId.'");';

		$time = time() + (60 * 1);
		$time = $time - ($time % 60);

		\CAgent::AddAgent(
			$agentName,
			Solution::moduleID,
			'N',
			60 * 60 * 24 * $days,
			'',
			'Y',
			\ConvertTimeStamp($time, 'FULL'),
			30
		);
	}

	protected static function addOne(string $siteId, int $startElementId) {
		$agentName = static::getNameClass().'::runOne("'.$siteId.'", '.$startElementId.');';

		$time = time() + (60 * 1);
		$time = $time - ($time % 60);

		\CAgent::AddAgent(
			$agentName,
			Solution::moduleID,
			'N',
			60,
			'',
			'Y',
			\ConvertTimeStamp($time, 'FULL'),
			30
		);
	}

	abstract static function updateElements(string $siteId, int $lastElementId = 0);

	public static function run($siteId) {
		$nextElementId = static::updateElements($siteId);
		if ($nextElementId) {
			static::addOne($siteId, $nextElementId);
		}

		return static::getNameClass().'::'.__FUNCTION__.'("'.$siteId.'");';
	}

	public static function runOne(string $siteId, int $lastElementId) {
		$nextElementId = static::updateElements($siteId, $lastElementId);

		if (
			$nextElementId &&
			$nextElementId != $lastElementId
		) {
			return static::getNameClass().'::'.__FUNCTION__.'("'.$siteId.'", '.$nextElementId.');';
		}
		else {
			$agentName = static::getNameClass().'::'.__FUNCTION__.'("'.$siteId.'", '.$lastElementId.');';
			\CAgent::RemoveAgent($agentName);
		}
	}
}
