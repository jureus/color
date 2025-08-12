<?

TSolution\Utils::getThemeParams($arParams, ['SHOW_TITLE_IN_BLOCK', 'TITLE_POSITION', 'ELEMENTS_IN_ROW']);
TSolution\Utils::setBottomPagerByLinesCount($arParams);

foreach ($arResult['ITEMS'] as $key => &$arItem) {
    $arItem['DETAIL_PAGE_URL'] = TSolution::FormatNewsUrl($arItem);    
	TSolution::getFieldImageData($arResult['ITEMS'][$key], array('PREVIEW_PICTURE'));
}
unset($arItem);
?>