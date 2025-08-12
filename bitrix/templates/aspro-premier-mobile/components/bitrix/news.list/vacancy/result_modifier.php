<?
$linkedMode = (isset($arParams['LINKED_MODE']) && $arParams['LINKED_MODE'] == "Y");

if ($arResult['ITEMS']) {
	$arSectionsIDs = array();

	foreach ($arResult['ITEMS'] as $key => $arItem) {
		if (!$linkedMode) {
			if ($SID = $arItem['IBLOCK_SECTION_ID']) {
				$arSectionsIDs[] = $SID;
			}
		}

		$arResult['ITEMS'][$key]['DETAIL_PAGE_URL'] = TSolution::FormatNewsUrl($arItem);

		if (strlen($arItem['DISPLAY_PROPERTIES']['REDIRECT']['VALUE'])) {
			unset($arResult['ITEMS'][$key]['DISPLAY_PROPERTIES']['REDIRECT']);
		}

		TSolution::getFieldImageData($arResult['ITEMS'][$key], array('PREVIEW_PICTURE'));
	}


	if ($arSectionsIDs) {
		$arResult['SECTIONS'] = TSolution\Cache::CIBLockSection_GetList(
			[
				'SORT' => 'ASC', 
				'NAME' => 'ASC', 
				'CACHE' => [
					'TAG' => TSolution\Cache::GetIBlockCacheTag($arParams['IBLOCK_ID']), 
					'GROUP' => ['ID'], 
					'MULTI' => 'N',
				]
			], 
			[
				'ID' => $arSectionsIDs, 
				'ACTIVE' => 'Y'
			]
		);
	}

	// group elements by sections
	foreach ($arResult['ITEMS'] as $arItem) {
		$SID = ($arItem['IBLOCK_SECTION_ID']  && !$linkedMode ? $arItem['IBLOCK_SECTION_ID'] : 0);
		$arResult['SECTIONS'][$SID]['ITEMS'][$arItem['ID']] = $arItem;
	}

	// unset empty sections
	if (is_array($arResult['SECTIONS'])) {
		foreach ($arResult['SECTIONS'] as $i => $arSection) {
			if (!$arSection['ITEMS']) {
				unset($arResult['SECTIONS'][$i]);
			}
		}
	}
}
