<?
$arSectionsIDs = array();

TSolution\Utils::getThemeParams($arParams, ['SHOW_TITLE_IN_BLOCK', 'TITLE_POSITION', 'ELEMENTS_IN_ROW']);
TSolution\Utils::setBottomPagerByLinesCount($arParams);

foreach ($arResult['ITEMS'] as $key => &$arItem) {
	$arItem['DETAIL_PAGE_URL'] = TSolution::FormatNewsUrl($arItem);

	if ($arParams['SHOW_SECTION_NAME'] == 'Y' && $arItem['IBLOCK_SECTION_ID']) {
		$arSectionsIDs[] = $arItem['IBLOCK_SECTION_ID'];
	}

	TSolution::getFieldImageData($arResult['ITEMS'][$key], array('PREVIEW_PICTURE'));
}
unset($arItem);

if ($arSectionsIDs && $arParams['SHOW_SECTION_NAME'] == 'Y') {
	$arResult['SECTIONS'] = TSolution\Cache::CIBLockSection_GetList(array('SORT' => 'ASC', 'NAME' => 'ASC', 'CACHE' => array('TAG' => TSolution\Cache::GetIBlockCacheTag($arParams['IBLOCK_ID']), 'GROUP' => 'ID', 'MULTI' => 'N')), array('IBLOCK_ID' => $arParams['IBLOCK_ID'], 'ID' => $arSectionsIDs, 'ACTIVE' => 'Y', 'GLOBAL_ACTIVE' => 'Y', 'ACTIVE_DATE' => 'Y'), false, array('ID', 'NAME'));
}

// // get root sections for front filter
// if ($arResult['ITEMS']) {
// 	$arSectionsRoot = $arAllSections = $arSectionsDepth = [];
// 	$arItems = [];
// 	$arResult["ITEMS"] = array_column($arResult["ITEMS"], NULL, "ID");
// 	$arElementIds = array_keys($arResult['ITEMS']); //array_column($arResult["ITEMS"], NULL, "ID"); 

// 	$arAllSections = _GetElementSectionsArray($arElementIds);

// 	foreach ($arAllSections as $sectionValue) {
// 		$arResult['ITEMS'][$sectionValue['IBLOCK_ELEMENT_ID']]['ALL_IBLOCK_SECTIONS'][] = $sectionValue["ID"];
// 		$arItems[$sectionValue['ID']][] = $arResult['ITEMS'][$sectionValue['IBLOCK_ELEMENT_ID']];

// 		if ($sectionValue['DEPTH_LEVEL'] == 1) {
// 			$arSectionsRoot[$sectionValue['ID']] = $sectionValue;
// 		} else {
// 			$arSectionsDepth[$sectionValue['ID']] = $sectionValue;
// 		}
// 	}

// 	if ($arSectionsDepth) {
// 		foreach ($arSectionsDepth as $arSection) {
// 			$arSectionTmp = TSolution\Cache::CIBLockSection_GetList(
// 				[
// 					'CACHE' => [
// 						'TAG' => TSolution\Cache::GetIBlockCacheTag($arParams['IBLOCK_ID']),
// 						'MULTI' => 'N'
// 					]
// 				],
// 				[
// 					'IBLOCK_ID' => $arSection['IBLOCK_ID'],
// 					'<=LEFT_BORDER' => $arSection['LEFT_MARGIN'],
// 					'>=RIGHT_BORDER' => $arSection['RIGHT_MARGIN'],
// 					'ACTIVE' => 'Y',
// 					'DEPTH_LEVEL' => 1
// 				],
// 				false,
// 				['ID', 'IBLOCK_ID', 'DEPTH_LEVEL', 'NAME', 'SORT']
// 			);
// 			if ($arSectionTmp) {
// 				$arSectionsRoot[$arSectionTmp['ID']] = $arSectionTmp;
// 				$arSectionsByRoot[$arSectionTmp['ID']][$arSection['ID']] = $arSection['ID'];
// 			}
// 		}
// 	}

// 	//sort root sections
// 	if ($arSectionsRoot) {
// 		\Bitrix\Main\Type\Collection::sortByColumn($arSectionsRoot, ["SORT" => [SORT_NUMERIC, SORT_ASC], "ID" => [SORT_NUMERIC, SORT_ASC]]);

// 		foreach ($arSectionsRoot as $arSection) {
// 			$arResult['SECTIONS'][$arSection['ID']] = $arSection;
// 			if ($arSectionsByRoot[$arSection['ID']]) {
// 				$arTmpItems = [];
// 				foreach ($arSectionsByRoot[$arSection['ID']] as $key => $id) {
// 					$arSectionPath = [$arSection['NAME']];
// 					if (!$arTmpItems && $arItems[$id]) {
// 						$arTmpItems = $arItems[$id];
// 					} elseif ($arTmpItems && $arItems[$id]) {
// 						$arTmpItems = array_merge($arTmpItems, $arItems[$id]);
// 					}
// 				}
// 				$arResult['SECTIONS'][$arSection['ID']]['ITEMS'] = $arTmpItems;
// 			} else {
// 				$arResult['SECTIONS'][$arSection['ID']]['ITEMS'] = $arItems[$arSection['ID']];
// 			}
// 			// $arResult['SECTIONS'][$arSection['ID']]['ITEMS_COUNT'] = count($arResult['SECTIONS'][$arSection['ID']]['ITEMS']);
// 		}
// 	}
// }

// function _GetElementSectionsArray(array $elementsIds)
// {
// 	$arSections = [];
// 	$resGroups = CIBlockElement::GetElementGroups($elementsIds, true, array("ID", "NAME", "SORT", "IBLOCK_ID", "IBLOCK_ELEMENT_ID", "DEPTH_LEVEL", "RIGHT_MARGIN", "LEFT_MARGIN"));
// 	while ($arGroup = $resGroups->Fetch()) {
// 		$arSections[] = $arGroup;
// 	}
// 	return $arSections;
// }
