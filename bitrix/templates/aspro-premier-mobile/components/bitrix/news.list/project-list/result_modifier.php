<?
TSolution\Utils::getThemeParams($arParams, ['SHOW_TITLE_IN_BLOCK', 'TITLE_POSITION', 'WIDE', 'ELEMENTS_IN_ROW']);
TSolution\Utils::setBottomPagerByLinesCount($arParams);

$arSectionsIDs = array();
foreach ($arResult['ITEMS'] as $key => &$arItem) {
	$arItem['DETAIL_PAGE_URL'] = TSolution::FormatNewsUrl($arItem);
			
	TSolution::getFieldImageData($arResult['ITEMS'][$key], array('PREVIEW_PICTURE'));
	if ($SID = $arItem['IBLOCK_SECTION_ID']) {
		$arSectionsIDs[] = $SID;
	}
}
unset($arItem);

if ($arSectionsIDs) {
	$arResult['SECTIONS'] = TSolution\Cache::CIBLockSection_GetList(array('SORT' => 'ASC', 'NAME' => 'ASC', 'CACHE' => array('TAG' => TSolution\Cache::GetIBlockCacheTag($arParams['IBLOCK_ID']), 'GROUP' => 'ID', 'MULTI' => 'N')), array('IBLOCK_ID' => $arParams['IBLOCK_ID'], 'ID' => $arSectionsIDs, 'ACTIVE' => 'Y', 'ACTIVE_DATE' => 'Y'), false, array('ID', 'NAME'));
}
?>