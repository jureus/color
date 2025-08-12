<?php

namespace Aspro\SmartSearch;

use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;

Loc::loadMessages(__FILE__);

class SearchTitleInput extends \CBitrixComponent
{
    public function onPrepareComponentParams($arParams)
    {
        if (!strlen($arParams['INPUT']) ?? '') {
            $arParams['INPUT'] = '#title-search-input';
        }

        $arParams['MIN_QUERY_LEN'] = intval($arParams['MIN_QUERY_LEN'] ?? 0);
        $arParams['MIN_QUERY_LEN'] = $arParams['MIN_QUERY_LEN'] > 0 ? $arParams['MIN_QUERY_LEN'] : 2;

        return $arParams;
    }

    public function executeComponent()
    {
        $this->setFrameMode(true);

        $this->arResult = [
            'suggest' => [
                'enabled' => false,
            ],
            'history' => [
                'enabled' => false,
            ],
        ];

        $isAjax = $this->request->isPost() && $this->request->getPost('ajax_call') === 'y';
        if ($isAjax) {
            return;
        }

        // check is class exists for old versions of module
        $isSearchInstalled = Loader::includeModule('search') && Loader::includeModule('aspro.smartsearch') && class_exists('\Aspro\SmartSearch\Config');
        if ($isSearchInstalled) {
            $bEnabled = Config::getEnabled(SITE_ID);

            if ($bEnabled) {
                $bShowSuggest = Config::getShowSuggest(SITE_ID);
                if ($bShowSuggest) {
                    $this->arResult['suggest']['enabled'] = 1;
                    $this->arResult['suggest']['params'] = [];
                    $this->arResult['suggest']['load'] = [
                        'ext' => [
                            'aspro.smartsearch.suggest',
                        ],
                    ];
                }

                $bShowHistory = Config::getShowHistory(SITE_ID);
                if ($bShowHistory) {
                    $this->arResult['history']['enabled'] = 1;
                    $this->arResult['history']['params'] = [
                        'min_query_len' => $this->arParams['MIN_QUERY_LEN'],
                    ];
                    $this->arResult['history']['hash'] = History::getInstance()->getHash();
                    $this->arResult['history']['load'] = [
                        'ext' => [
                            'aspro.smartsearch.history',
                        ],
                    ];
                }
            }
        }

        $GLOBALS['APPLICATION']->AddHeadScript($this->GetPath().'/script.js');

        $this->includeComponentTemplate();
    }
}
