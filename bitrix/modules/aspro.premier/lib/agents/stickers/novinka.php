<? 
namespace Aspro\Premier\Agents\Stickers;

use Bitrix\Main\Config\Option,
	Bitrix\Main\Type\Date as BXDate,
	CPremier as Solution;

class Novinka extends Base {
	public static function updateElements(string $siteId, int $lastElementId = 0) {
		$stickerCode = Option::get(Solution::moduleID, 'STICKER_NEW', 'NEW', $siteId);
		$step =  Option::get(Solution::moduleID, 'COUNT_GOODS_STEP_NEW', 100, $siteId);
		$interval = Option::get(Solution::moduleID, 'STICKER_NEW_TIME', 30, $siteId);

		$iblockId = static::getCatalogIblockId($siteId);
		$valueId = static::getStickerId($siteId, $stickerCode);
	   
		if(!$iblockId || !$valueId) {
			return false;
		}

		$arValuesUpdate = [];
		$rsItems = \CIBlockElement::GetList(
			['id' => 'ASC'],
			[
				'IBLOCK_ID' => $iblockId,
				'>ID' => $lastElementId,
				'ACTIVE' => 'Y',
				'ACTIVE_DATE' => 'Y',
			],
			false,
			['nTopCount' => $step],
			[
				'ID',
				'CREATED_DATE',
			]
		);
		while ($arItem = $rsItems->Fetch()) {
			$createdDate = new BXDate($arItem['CREATED_DATE'], 'Y.m.d');
			$dateInterval = $createdDate->getDiff(new BXDate());
			$arValues = static::getStickers($iblockId, $arItem['ID']);
			
			if ($interval > $dateInterval->days) {
				if (static::addSticker($valueId, $arValues)) {
					$arValuesUpdate[$arItem['ID']] = $arValues;
				}
			}
			else {
				if (static::deleteSticker($valueId, $arValues)) {
					$arValuesUpdate[$arItem['ID']] = $arValues;
				}
			}

			$lastElementId = $arItem['ID'];
		}

		static::updateStikers($arValuesUpdate);

		return $lastElementId;
	}
}
