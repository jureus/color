<?
namespace Aspro\Premier\Itemaction\Trait;

use Bitrix\Main\Loader,
	CPremier as Solution,
	CPremierCache as SolutionCache;

trait Element {
	protected static function getElement(int $id): array {
		Loader::includeModule('iblock');

		$arItem = \CIBlockElement::GetByID($id)->Fetch();

		return $arItem ?: [];
	}

	protected static function modifyItem(int &$id, int &$iblockId, array &$arItem) {
		if (Solution::isSaleMode()) {
			if (Loader::includeModule('catalog')) {
				$mxResult = \CCatalogSku::GetProductInfo($id);
				if (is_array($mxResult)) {
					$iblockId = $mxResult['IBLOCK_ID'];
				}
			}
		} else {
			if ($id && $iblockId) {
				$arElement = SolutionCache::CIBlockElement_GetList(
					[
						'CACHE' => [
							'MULTI' => 'N',
							'TAG' => SolutionCache::GetIBlockCacheTag($iblockId),
						]
					],
					[
						'IBLOCK_ID' => $iblockId,
						'ID' => $id,
					],
					false, 
					false, 
					[
						'ID',
						'IBLOCK_ID',
						'PROPERTY_CML2_LINK',
					]
				);
				if ($arElement) {
					if (isset($arElement['PROPERTY_CML2_LINK_VALUE'])) {
						$id = $arElement['PROPERTY_CML2_LINK_VALUE'];
						$arItem = static::getElement($id);
						$iblockId = $arItem['IBLOCK_ID'];
					}
				}
			}
		}
	}
}