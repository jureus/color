<?php

use Aspro\SmartSearch;
use Bitrix\Main\Config\Option;
use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;

Loc::loadMessages(__FILE__);

class SmartSearchTitle extends CBitrixComponent
{
    public function onPrepareComponentParams($arParams)
    {
        if (!strlen($arParams['PAGE']) ?? '') {
            $arParams['PAGE'] = SITE_DIR.'search/';
        }
        $arParams['PAGE'] = str_replace('#SITE_DIR#', SITE_DIR, $arParams['PAGE']);

        $arParams['NUM_CATEGORIES'] = intval($arParams['NUM_CATEGORIES'] ?? 0);
        $arParams['NUM_CATEGORIES'] = $arParams['NUM_CATEGORIES'] > 0 ? $arParams['NUM_CATEGORIES'] : 1;

        $arParams['TOP_COUNT'] = intval($arParams['TOP_COUNT'] ?? 0);
        $arParams['TOP_COUNT'] = $arParams['TOP_COUNT'] > 0 ? $arParams['TOP_COUNT'] : 5;

        if (!in_array($arParams['ORDER'] ?? '', ['date', 'rank'])) {
            $arParams['ORDER'] = 'date';
        }

        $arParams['USE_LANGUAGE_GUESS'] = 'N' == ($arParams['USE_LANGUAGE_GUESS'] ?? '') ? 'N' : 'Y';
        $arParams['CHECK_DATES'] = 'Y' === ($arParams['CHECK_DATES'] ?? '') ? 'Y' : 'N';
        $arParams['SHOW_OTHERS'] = 'Y' === ($arParams['SHOW_OTHERS'] ?? '') ? 'Y' : 'N';

        $arParams['INPUT_ID'] = $arParams['INPUT_ID'] ?? '';

        $arParams['ONLY_RESULT'] = 'Y' === ($arParams['ONLY_RESULT'] ?? '') ? 'Y' : 'N';

        return $arParams;
    }

    public function executeComponent()
    {
        $this->setFrameMode(true);

        $this->arResult = [
            'FORM_ACTION' => htmlspecialcharsbx($this->arParams['PAGE']),
        ];

        $isAjax = $this->request->isPost() && $this->request->getPost('ajax_call') === 'y';
        if ($isAjax) {
            $isSelf = $this->request->getPost('INPUT_ID') === null || $this->request->getPost('INPUT_ID') === $this->arParams['INPUT_ID'];
            if (!$isSelf) {
                return;
            }

            $query = Bitrix\Main\Text\Encoding::convertEncodingToCurrent(ltrim($this->request->getPost('q')));
            if (!strlen($query)) {
                CMain::FinalActions();
                exit;
            }

            $this->arResult = array_merge(
                $this->arResult,
                [
                    'query' => $query,
                    'CATEGORIES' => [],
                    'count' => 0,
                ]
            );

            $isSearchInstalled = Loader::includeModule('search') && Loader::includeModule('aspro.smartsearch');
            if ($isSearchInstalled) {
                $bEnabled = SmartSearch\Config::getEnabled(SITE_ID);
                if (
                    !$bEnabled
                    && $this->arParams['ONLY_RESULT'] === 'Y'
                ) {
                    $this->arResult = [];

                    return $this->arResult;
                }

                $bUseGuessKeyboardLayot = $this->arParams['USE_LANGUAGE_GUESS'] !== 'N';
                $bUseTranslit = Option::get(SmartSearch\General::moduleId, 'USE_TRANSLIT', 'Y', SITE_ID) !== 'N';
                $bUseSynonyms = Option::get(SmartSearch\General::moduleId, 'USE_SYNONYMS', 'Y', SITE_ID) !== 'N';

                // phrase (legacy)
                $this->arResult['phrase'] = stemming_split($query, LANGUAGE_ID);

                // alt_query (legacy)
                $this->arResult['alt_query'] = '';

                if ($bEnabled) {
                    // alt_query (legacy)
                    if ($bUseGuessKeyboardLayot) {
                        $altQuery = SmartSearch\Language::correct($query);
                        if ($query !== $altQuery) {
                            $this->arResult['alt_query'] = $altQuery;
                        }
                    }

                    $this->arResult['combinations'] = SmartSearch\Language::getCombinations(
                        $this->arResult['query'],
                        [
                            'use_guess_keyboard_layout' => $bUseGuessKeyboardLayot,
                            'use_translit' => $bUseTranslit,
                            'use_synonyms' => $bUseSynonyms,
                        ]
                    );

                    for ($i = 0; $i < $this->arParams['NUM_CATEGORIES']; ++$i) {
                        $bCustom = true;

                        if (is_array($this->arParams['CATEGORY_'.$i] ?? '')) {
                            foreach ($this->arParams['CATEGORY_'.$i] as $categoryCode) {
                                if (mb_strpos($categoryCode, 'custom_') !== 0) {
                                    $bCustom = false;
                                    break;
                                }
                            }
                        } else {
                            $bCustom = (mb_strpos($this->arParams['CATEGORY_'.$i] ?? '', 'custom_') === 0);
                        }

                        if ($bCustom) {
                            continue;
                        }

                        $categoryTitle = trim($this->arParams['CATEGORY_'.$i.'_TITLE'] ?? '');
                        if (!strlen($categoryTitle)) {
                            if (is_array($this->arParams['CATEGORY_'.$i] ?? '')) {
                                $categoryTitle = implode(', ', $this->arParams['CATEGORY_'.$i]);
                            } else {
                                $categoryTitle = trim($this->arParams['CATEGORY_'.$i] ?? '');
                            }
                        }

                        if (!strlen($categoryTitle)) {
                            continue;
                        }

                        $this->arResult['CATEGORIES'][$i] = [
                            'TITLE' => htmlspecialcharsbx($categoryTitle),
                            'ITEMS' => [],
                        ];

                        if ($isSearchInstalled) {
                            $exFILTER = [
                                0 => CSearchParameters::ConvertParamsToFilter($this->arParams, 'CATEGORY_'.$i),
                            ];
                            $exFILTER[0]['LOGIC'] = 'OR';

                            if ($this->arParams['CHECK_DATES'] === 'Y') {
                                $exFILTER['CHECK_DATES'] = 'Y';
                            }

                            $arOthersFilter[] = $exFILTER;

                            $j = 0;
                            $obTitle = new SmartSearch\Component\Title();
                            $obTitle->setMinWordLength($_REQUEST['l'] ?? 1);
                            $obTitle->setCombinations($this->arResult['combinations']);

                            if (
                                $obTitle->Search(
                                    $this->arResult['query'],
                                    $this->arParams['TOP_COUNT'],
                                    $exFILTER,
                                    false,
                                    $this->arParams['ORDER']
                                )
                            ) {
                                while ($ar = $obTitle->Fetch()) {
                                    ++$this->arResult['count'];
                                    ++$j;

                                    if ($j > $this->arParams['TOP_COUNT']) {
                                        // make more item
                                        $params = [
                                            'q' => $this->arResult['query'],
                                        ];

                                        $url = CHTTP::urlAddParams(
                                            str_replace('#SITE_DIR#', SITE_DIR, $this->arParams['PAGE']),
                                            $params,
                                            ['encode' => true]
                                        ).CSearchTitle::MakeFilterUrl('f', $exFILTER);

                                        $this->arResult['CATEGORIES'][$i]['MORE'] = [
                                            'NAME' => Loc::getMessage('CC_BST_MORE'),
                                            'URL' => htmlspecialcharsex($url),
                                            'TYPE' => 'all',
                                        ];
                                    }

                                    $this->arResult['CATEGORIES'][$i]['ITEMS'][] = [
                                        'NAME' => $ar['NAME'],
                                        'URL' => htmlspecialcharsbx($ar['URL']),
                                        'MODULE_ID' => $ar['MODULE_ID'],
                                        'PARAM1' => $ar['PARAM1'],
                                        'PARAM2' => $ar['PARAM2'],
                                        'ITEM_ID' => $ar['ITEM_ID'],
                                        'CUSTOM_RANK' => $ar['CUSTOM_RANK'],
                                        'RAW_NAME' => $ar['TITLE'],
                                    ];
                                }

                                $obTitle->fetchNames($this->arResult['CATEGORIES'][$i]['ITEMS']);
                            }

                            if (!$this->arResult['CATEGORIES'][$i]['ITEMS']) {
                                unset($this->arResult['CATEGORIES'][$i]);
                            }
                        }
                    }

                    if (
                        $this->arParams['SHOW_OTHERS'] === 'Y'
                        && $isSearchInstalled
                    ) {
                        $this->arResult['CATEGORIES']['others'] = [
                            'TITLE' => htmlspecialcharsbx($this->arParams['CATEGORY_OTHERS_TITLE']),
                            'ITEMS' => [],
                        ];

                        $obTitle = new SmartSearch\Component\Title();
                        $obTitle->setMinWordLength($_REQUEST['l'] ?? 1);
                        if (
                            $obTitle->Search(
                                $this->arResult['query'],
                                $this->arParams['TOP_COUNT'],
                                $arOthersFilter,
                                true,
                                $this->arParams['ORDER']
                            )
                        ) {
                            while ($ar = $obTitle->Fetch()) {
                                ++$this->arResult['count'];

                                $this->arResult['CATEGORIES']['others']['ITEMS'][] = [
                                    'NAME' => $ar['NAME'],
                                    'URL' => htmlspecialcharsbx($ar['URL']),
                                    'MODULE_ID' => $ar['MODULE_ID'],
                                    'PARAM1' => $ar['PARAM1'],
                                    'PARAM2' => $ar['PARAM2'],
                                    'ITEM_ID' => $ar['ITEM_ID'],
                                    'CUSTOM_RANK' => $ar['CUSTOM_RANK'],
                                ];
                            }
                        }

                        if (!$j) {
                            unset($this->arResult['CATEGORIES']['others']);
                        }
                    }

                    if ($this->arResult['count']) {
                        $this->arResult['CATEGORIES_ITEMS_EXISTS'] = $this->arResult['count'] > 0;

                        $arWeights = $this->mkRankWeights();
                        SmartSearch\Ranking::countDistance($this->arResult, $arWeights);

                        $arOrder = $this->mkRankOrder();
                        SmartSearch\Ranking::sort($this->arResult, $arOrder);

                        foreach ($this->arResult['CATEGORIES'] as &$arCategory) {
                            if ($arCategory['MORE']) {
                                $arCategory['ITEMS'] = array_slice($arCategory['ITEMS'], 0, $this->arParams['TOP_COUNT']);
                                $arCategory['ITEMS'][] = $arCategory['MORE'];
                                unset($arCategory['MORE']);
                            }
                        }
                        unset($arCategory);

                        if (
                            !empty($this->arResult['CATEGORIES'])
                            && $isSearchInstalled
                        ) {
                            $this->arResult['CATEGORIES']['all'] = [
                                'TITLE' => '',
                                'ITEMS' => [],
                            ];

                            $params = [
                                'q' => $this->arResult['query'],
                            ];
                            $url = CHTTP::urlAddParams(
                                str_replace('#SITE_DIR#', SITE_DIR, $this->arParams['PAGE']),
                                $params,
                                ['encode' => true]
                            );
                            $this->arResult['CATEGORIES']['all']['ITEMS'][] = [
                                'NAME' => Loc::getMessage('CC_BST_ALL_RESULTS'),
                                'URL' => $url,
                            ];
                        }
                    }
                }

                if ($this->arParams['ONLY_RESULT'] === 'Y') {
                    return $this->arResult;
                }
            }

            $GLOBALS['APPLICATION']->RestartBuffer();
            $this->includeComponentTemplate('ajax');
            CMain::FinalActions();
            exit;
        } else {
            // TODO: reload default JCTitleSearch by JCSmartSearchTitle
            // $GLOBALS['APPLICATION']->AddHeadScript($this->GetPath().'/script.js');
            // CUtil::InitJSCore(['ajax']);

            $this->includeComponentTemplate();
        }
    }

    public function mkRankWeights()
    {
        $result = [
            'fields' => [
                'NAME' => [
                    'type' => 0, // 0 - full value, 1 - intersect (default), 2 - exist
                    'baseCosts' => [0, 0, 0, 0], // deleteCost, insertCost, replaceCost, transposeCost
                    'extCost' => 0.1,
                ],
            ],
            'properties' => [
            ],
        ];

        return $result;
    }

    public function mkRankOrder(): array
    {
        $arOrder = [
            'CUSTOM_RANK' => SORT_DESC,
        ];

        if ($this->arParams['ORDER'] === 'date') {
            $arOrder['DATE_CHANGE'] = SORT_DESC;
        }

        $arOrder['DISTANCE1'] = SORT_DESC;
        $arOrder['DISTANCE2'] = SORT_ASC;
        $arOrder['DISTANCE3'] = SORT_ASC;
        $arOrder['NAME'] = SORT_ASC;

        return $arOrder;
    }
}
