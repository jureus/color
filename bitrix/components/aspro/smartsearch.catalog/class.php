<?php

use Bitrix\Main\Localization\Loc;

Loc::loadMessages(__FILE__);

class SmartSearchCatalog extends CBitrixComponent
{
    public function onPrepareComponentParams($arParams)
    {
        if (!isset($arParams['CACHE_TIME'])) {
            $arParams['CACHE_TIME'] = 3600;
        }

        $arParams['ELEMENT_SORT_FIELD2'] = $arParams['ELEMENT_SORT_FIELD2'] ?? '';
        $arParams['ELEMENT_SORT_ORDER2'] = $arParams['ELEMENT_SORT_ORDER2'] ?? '';
        $arParams['HIDE_NOT_AVAILABLE'] = $arParams['HIDE_NOT_AVAILABLE'] ?? '';
        $arParams['OFFERS_SORT_FIELD2'] = $arParams['OFFERS_SORT_FIELD2'] ?? '';
        $arParams['OFFERS_SORT_ORDER2'] = $arParams['OFFERS_SORT_ORDER2'] ?? '';
        $arParams['USE_TITLE_RANK'] = 'Y' === ($arParams['USE_TITLE_RANK'] ?? '') ? 'Y' : 'N';
        $arParams['USE_SEARCH_RESULT_ORDER'] = 'Y' === ($arParams['USE_SEARCH_RESULT_ORDER'] ?? '') ? 'Y' : 'N';

        return $arParams;
    }

    public function executeComponent()
    {
        // legacy theme component
        $themeComponent = $this->getParent();
        if (!is_object($themeComponent)) {
            $themeComponent = $this;
        }

        $this->arResult = [
            'THEME_COMPONENT' => $themeComponent,
        ];

        $this->InitComponentTemplate();
        $this->ShowComponentTemplate();
    }
}
