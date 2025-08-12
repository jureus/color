<?if(!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

// set params from Theme
if (
	!empty($arParams['THEME']) &&
	is_array($arParams['THEME'])
) {
	$arParams['TAGS_POSITION'] = empty($arParams['THEME']['TAGS_POSITION']) ? $arParams['TAGS_POSITION'] : $arParams['THEME']['TAGS_POSITION'];
}

foreach($arResult['ITEMS'] as $itemID => $arItem) {

    if(
        $arItem['DISPLAY_PROPERTIES']['BANNERS_TAGS'] &&
        ($arItem['DISPLAY_PROPERTIES']['BANNERS_TAGS']['USER_TYPE'] === 'directory' && 
        isset($arItem['DISPLAY_PROPERTIES']['BANNERS_TAGS']['USER_TYPE_SETTINGS']['TABLE_NAME']))
    ) {

        $arProperty['FORMAT'] = array();

        $rsData = \Bitrix\Highloadblock\HighloadBlockTable::getList(
            array(
                'filter' => array(
                    '=TABLE_NAME' => $arItem['DISPLAY_PROPERTIES']['BANNERS_TAGS']['USER_TYPE_SETTINGS']['TABLE_NAME']
                )
            )
        );
        if($arData = $rsData->fetch()){
            $entity = \Bitrix\Highloadblock\HighloadBlockTable::compileEntity($arData);
            $entityDataClass = $entity->getDataClass();
            $arFilter = array(
                'filter' => array(
                    '=UF_XML_ID' => $arItem['DISPLAY_PROPERTIES']['BANNERS_TAGS']['VALUE']
                )
            );
            $rsValues = $entityDataClass::getList($arFilter);
            while($arValue = $rsValues->fetch()){
                $arResult['ITEMS'][$itemID]['TAGS'][] = $arValue;
            }
        }
    }
}