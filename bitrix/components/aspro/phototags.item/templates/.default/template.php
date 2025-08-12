<?
use Bitrix\Main\Localization\Loc;

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

Loc::loadMessages(__FILE__);
$this->setFrameMode(true);

$uniqId = 'aspro_photoags__item--'.$arResult['RAND'];

// collect tags with products
$arJsTags = [];
foreach ($arResult['PHOTOS'] as $photoId => $arPhoto) {
	$field = $arPhoto['FIELD'];

	foreach ($arPhoto['TAGS'] as $tagId) {
		$arTag = $arResult['TAGS'][$tagId] ?? [];
		if ($arTag) {
			$productId = $arTag['PRODUCT_ID'];
			$arProduct = $productId && isset($arResult['PRODUCTS'][$productId]) ? $arResult['PRODUCTS'][$productId] : [];
			if ($arProduct) {
				$arTag = [
					'id' => $tagId,
					'xmlId' => $arTag['XML_ID'],
					'fileId' => $arTag['FILE_ID'],
					'field' => $field,
					'x' => round(floatval($arTag['X']), $arResult['COORDS_PRECISION']),
					'y' => round(floatval($arTag['Y']), $arResult['COORDS_PRECISION']),
					'productId' => $productId,
					'title' => $arProduct['NAME'],
				];

				$arJsTags[$tagId] = $arTag;
			}
		}
	}
}
?>
<div id="<?=$uniqId?>" class="aspro_photoags__item"></div>
