<?php

use Aspro\SmartSearch;
use Bitrix\Main\Config\Option;
use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;

Loc::loadMessages(__FILE__);

class SmartSearchPage extends CBitrixComponent
{
    public function onPrepareComponentParams($arParams)
    {
        if (!isset($arParams['CACHE_TIME'])) {
            $arParams['CACHE_TIME'] = 3600;
        }

        // activation rating
        CRatingsComponentsMain::GetShowRating($arParams);

        $arParams['SHOW_WHEN'] = 'Y' === ($arParams['SHOW_WHEN'] ?? 'N');
        $arParams['SHOW_WHERE'] = 'N' !== ($arParams['SHOW_WHERE'] ?? 'Y');

        if (!is_array($arParams['arrWHERE'] ?? [])) {
            $arParams['arrWHERE'] = [];
        }

        $arParams['PAGE_RESULT_COUNT'] = intval($arParams['PAGE_RESULT_COUNT'] ?? 50);
        if ($arParams['PAGE_RESULT_COUNT'] <= 0) {
            $arParams['PAGE_RESULT_COUNT'] = 50;
        }

        $arParams['PAGER_TITLE'] = trim($arParams['PAGER_TITLE'] ?? '');
        if ($arParams['PAGER_TITLE'] == '') {
            $arParams['PAGER_TITLE'] = Loc::getMessage('ASPRO_SMARTSEARCH_PAGE_SEARCH_RESULTS');
        }

        $arParams['PAGER_SHOW_ALWAYS'] = 'N' !== ($arParams['PAGER_SHOW_ALWAYS'] ?? 'Y');
        $arParams['USE_TITLE_RANK'] = 'Y' === ($arParams['USE_TITLE_RANK'] ?? 'N');
        $arParams['PAGER_TEMPLATE'] = trim($arParams['PAGER_TEMPLATE'] ?? '');

        if ('date' !== ($arParams['DEFAULT_SORT'] ?? 'rank')) {
            $arParams['DEFAULT_SORT'] = 'rank';
        }

        $arParams['FILTER_NAME'] = trim($arParams['FILTER_NAME'] ?? '');

        $arParams['CHECK_DATES'] = 'Y' === ($arParams['CHECK_DATES'] ?? 'N');

        $arParams['CACHE_TYPE'] = trim($arParams['CACHE_TYPE'] ?? 'A');
        if (
            $arParams['CACHE_TYPE'] == 'N'
            || (
                $arParams['CACHE_TYPE'] == 'A'
                && COption::GetOptionString('main', 'component_cache_on', 'Y') == 'N'
            )
        ) {
            $arParams['CACHE_TIME'] = 0;
        }

        $arParams['ONLY_RESULT'] = 'Y' === ($arParams['ONLY_RESULT'] ?? '') ? 'Y' : 'N';

        return $arParams;
    }

    public function executeComponent()
    {
        $this->setFrameMode(false);

        $isSearchInstalled = Loader::includeModule('search') && Loader::includeModule('aspro.smartsearch');
        if (!$isSearchInstalled) {
            ShowError(Loc::getMessage('ASPRO_SMARTSEARCH_PAGE_SEARCH_MODULE_UNAVAILABLE'));

            return;
        }

        $bEnabled = SmartSearch\Config::getEnabled(SITE_ID);
        if (
            !$bEnabled
            && $this->arParams['ONLY_RESULT'] === 'Y'
        ) {
            $this->arResult = [];

            return $this->arResult;
        }

        CPageOption::SetOptionString('main', 'nav_page_in_session', 'N');

        if ($this->arParams['FILTER_NAME'] === '' || !preg_match('/^[A-Za-z_][A-Za-z01-9_]*$/', $this->arParams['FILTER_NAME'])) {
            $arFILTERCustom = [];
        } else {
            $arFILTERCustom = $GLOBALS[$this->arParams['FILTER_NAME']];
            if (!is_array($arFILTERCustom)) {
                $arFILTERCustom = [];
            }
        }

        $exFILTER = CSearchParameters::ConvertParamsToFilter($this->arParams, 'arrFILTER');

        // options
        if (isset($_REQUEST['tags'])) {
            $tags = trim($_REQUEST['tags']);
        } else {
            $tags = false;
        }

        $q = trim($_REQUEST['q'] ?? '');
        $spell = trim($_REQUEST['spell'] ?? '');

        if (
            $this->arParams['SHOW_WHEN']
            && isset($_REQUEST['from'])
            && is_string($_REQUEST['from'])
            && mb_strlen($_REQUEST['from'])
            && CheckDateTime($_REQUEST['from'])
        ) {
            $from = $_REQUEST['from'];
        } else {
            $from = '';
        }

        if (
            $this->arParams['SHOW_WHEN']
            && isset($_REQUEST['to'])
            && is_string($_REQUEST['to'])
            && mb_strlen($_REQUEST['to'])
            && CheckDateTime($_REQUEST['to'])
        ) {
            $to = $_REQUEST['to'];
        } else {
            $to = '';
        }

        $where = $this->arParams['SHOW_WHERE'] ? trim($_REQUEST['where'] ?? '') : '';

        $how = trim($_REQUEST['how'] ?? '');
        if ($how == 'd') {
            $how = 'd';
        } elseif ($how == 'r') {
            $how = '';
        } elseif ($this->arParams['DEFAULT_SORT'] === 'date') {
            $how = 'd';
        } else {
            $how = '';
        }

        if ($this->arParams['USE_TITLE_RANK']) {
            if ($how == 'd') {
                $aSort = ['DATE_CHANGE' => 'DESC', 'CUSTOM_RANK' => 'DESC', 'TITLE_RANK' => 'DESC', 'RANK' => 'DESC'];
            } else {
                $aSort = ['CUSTOM_RANK' => 'DESC', 'TITLE_RANK' => 'DESC', 'RANK' => 'DESC', 'DATE_CHANGE' => 'DESC'];
            }
        } else {
            if ($how == 'd') {
                $aSort = ['DATE_CHANGE' => 'DESC', 'CUSTOM_RANK' => 'DESC', 'RANK' => 'DESC'];
            } else {
                $aSort = ['CUSTOM_RANK' => 'DESC', 'RANK' => 'DESC', 'DATE_CHANGE' => 'DESC'];
            }
        }

        $arrDropdown = [];

        $obCache = new CPHPCache();

        if ($obCache->StartDataCache($this->arParams['CACHE_TIME'], $this->GetCacheID(), '/'.SITE_ID.$this->GetRelativePath())) {
            // Getting of the Information block types
            $arIBlockTypes = [];
            if (Loader::includeModule('iblock')) {
                $rsIBlockType = CIBlockType::GetList(['sort' => 'asc'], ['ACTIVE' => 'Y']);
                while ($arIBlockType = $rsIBlockType->Fetch()) {
                    if ($ar = CIBlockType::GetByIDLang($arIBlockType['ID'], LANGUAGE_ID)) {
                        $arIBlockTypes[$arIBlockType['ID']] = $ar['~NAME'];
                    }
                }
            }

            // Creating of an array for drop-down list
            foreach ($this->arParams['arrWHERE'] as $code) {
                list($module_id, $part_id) = explode('_', $code, 2);
                if ($module_id != '') {
                    if ($part_id == '') {
                        switch ($module_id) {
                            case 'forum':
                                $arrDropdown[$code] = Loc::getMessage('ASPRO_SMARTSEARCH_PAGE_SEARCH_FORUM');
                                break;
                            case 'blog':
                                $arrDropdown[$code] = Loc::getMessage('ASPRO_SMARTSEARCH_PAGE_SEARCH_BLOG');
                                break;
                            case 'socialnetwork':
                                $arrDropdown[$code] = Loc::getMessage('ASPRO_SMARTSEARCH_PAGE_SEARCH_SOCIALNETWORK');
                                break;
                            case 'intranet':
                                $arrDropdown[$code] = Loc::getMessage('ASPRO_SMARTSEARCH_PAGE_SEARCH_INTRANET');
                                break;
                            case 'crm':
                                $arrDropdown[$code] = Loc::getMessage('ASPRO_SMARTSEARCH_PAGE_SEARCH_CRM');
                                break;
                            case 'disk':
                                $arrDropdown[$code] = Loc::getMessage('ASPRO_SMARTSEARCH_PAGE_SEARCH_DISK');
                                break;
                        }
                    } else {
                        // if there is additional information specified besides ID then
                        switch ($module_id) {
                            case 'iblock':
                                if (isset($arIBlockTypes[$part_id])) {
                                    $arrDropdown[$code] = $arIBlockTypes[$part_id];
                                }
                                break;
                        }
                    }
                }
            }

            $obCache->EndDataCache($arrDropdown);
        } else {
            $arrDropdown = $obCache->GetVars();
        }

        $this->arResult = [
            'FORM_ACTION' => htmlspecialcharsbx($this->arParams['PAGE']),
            'DROPDOWN' => htmlspecialcharsex($arrDropdown),
            'REQUEST' => [
                'HOW' => htmlspecialcharsbx($how),
                '~FROM' => $from,
                'FROM' => htmlspecialcharsbx($from),
                '~TO' => $to,
                'TO' => htmlspecialcharsbx($to),

                'WHERE' => htmlspecialcharsbx($where),

                '~QUERY' => false,
                'QUERY' => false,

                '~TAGS_ARRAY' => [],
                'TAGS_ARRAY' => [],
                '~TAGS' => false,
                'TAGS' => false,
            ],
            'URL' => $GLOBALS['APPLICATION']->GetCurPage().'?q='.urlencode($q).($spell ? '&amp;spell=1' : '').'&amp;where='.urlencode($where).($tags !== false ? '&amp;tags='.urlencode($tags) : ''),
        ];

        if (strlen($q)) {
            $this->arResult['REQUEST'] = array_merge(
                $this->arResult['REQUEST'],
                [
                    '~QUERY' => $q,
                    'QUERY' => htmlspecialcharsex($q),
                ]
            );

            // alt_query
            $altQuery = '';
            if (
                $this->arParams['USE_LANGUAGE_GUESS'] !== 'N'
                && !$spell
            ) {
                $altQuery = SmartSearch\Language::correct($q);
                if (
                    strlen($altQuery)
                    && $q !== $altQuery
                ) {
                    $this->arResult['REQUEST']['~ORIGINAL_QUERY'] = $this->arResult['REQUEST']['~QUERY'];
                    $this->arResult['REQUEST']['ORIGINAL_QUERY'] = $this->arResult['REQUEST']['QUERY'];
                    $this->arResult['REQUEST']['~QUERY'] = $altQuery;
                    $this->arResult['REQUEST']['QUERY'] = htmlspecialcharsex($altQuery);
                }
            }

            // add to search history
            if ($bEnabled) {
                if (!isset($_REQUEST['ajax_call'])) {
                    $history = null;
                    try {
                        $history = SmartSearch\History::getInstance()->addItem([
                            'QUERY' => $q,
                            'ALT_QUERY' => $altQuery,
                        ]);
                    } catch (Exception $e) {
                    }
                }
            }
        }

        if ($tags !== false) {
            $this->arResult['REQUEST']['~TAGS_ARRAY'] = [];
            $arTags = explode(',', $tags);
            foreach ($arTags as $tag) {
                $tag = trim($tag);
                if ($tag != '') {
                    $this->arResult['REQUEST']['~TAGS_ARRAY'][$tag] = $tag;
                }
            }
            $this->arResult['REQUEST']['TAGS_ARRAY'] = htmlspecialcharsex($this->arResult['REQUEST']['~TAGS_ARRAY']);
            $this->arResult['REQUEST']['~TAGS'] = implode(',', $this->arResult['REQUEST']['~TAGS_ARRAY']);
            $this->arResult['REQUEST']['TAGS'] = htmlspecialcharsex($this->arResult['REQUEST']['~TAGS']);
        } else {
            $this->arResult['REQUEST']['~TAGS_ARRAY'] = [];
            $this->arResult['REQUEST']['TAGS_ARRAY'] = [];
            $this->arResult['REQUEST']['~TAGS'] = false;
            $this->arResult['REQUEST']['TAGS'] = false;
        }

        if (isset($this->arResult['REQUEST']['~ORIGINAL_QUERY'])) {
            $this->arResult['ORIGINAL_QUERY_URL'] = $GLOBALS['APPLICATION']->GetCurPage()
                .'?q='.urlencode($this->arResult['REQUEST']['~ORIGINAL_QUERY'])
                .'&amp;spell=1'
                .'&amp;where='.urlencode($this->arResult['REQUEST']['WHERE'])
                .($this->arResult['REQUEST']['HOW'] == 'd' ? '&amp;how=d' : '')
                .($this->arResult['REQUEST']['FROM'] ? '&amp;from='.urlencode($this->arResult['REQUEST']['~FROM']) : '')
                .($this->arResult['REQUEST']['TO'] ? '&amp;to='.urlencode($this->arResult['REQUEST']['~TO']) : '')
                .($tags !== false ? '&amp;tags='.urlencode($tags) : '')
            ;
        }

        $templatePage = '';
        $arReturn = false;
        if ($this->InitComponentTemplate($templatePage)) {
            $template = &$this->GetTemplate();
            $this->arResult['FOLDER_PATH'] = $folderPath = $template->GetFolder();

            if ($folderPath != '') {
                $arFilter = [
                    'SITE_ID' => SITE_ID,
                    'QUERY' => $this->arResult['REQUEST']['~QUERY'],
                    'TAGS' => $this->arResult['REQUEST']['~TAGS'],
                ];
                $arFilter = array_merge($arFILTERCustom, $arFilter);
                if ($where != '') {
                    list($module_id, $part_id) = explode('_', $where, 2);
                    $arFilter['MODULE_ID'] = $module_id;
                    if ($part_id != '') {
                        $arFilter['PARAM1'] = $part_id;
                    }
                }
                if ($this->arParams['CHECK_DATES']) {
                    $arFilter['CHECK_DATES'] = 'Y';
                }
                if ($from) {
                    $arFilter['>=DATE_CHANGE'] = $from;
                }
                if ($to) {
                    $arFilter['<=DATE_CHANGE'] = $to;
                }

                $obPage = new SmartSearch\Component\Page();
                $obPage->SetOptions([
                    'USE_LANGUAGE_GUESS' => $this->arParams['USE_LANGUAGE_GUESS'] !== 'N' && !$spell,
                ]);

                // When restart option is set we will ignore error on query with only stop words
                $obPage->SetOptions([
                    'ERROR_ON_EMPTY_STEM' => $this->arParams['RESTART'] != 'Y',
                    'NO_WORD_LOGIC' => $this->arParams['NO_WORD_LOGIC'] == 'Y',
                ]);

                // $exFILTER['STEMMING'] = false;

                if ($bEnabled) {
                    $obPage->Search($arFilter, $aSort, $exFILTER);
                }

                $this->arResult['ERROR_CODE'] = $obPage->errorno;
                $this->arResult['ERROR_TEXT'] = $obPage->error;

                $this->arResult['SEARCH'] = [];
                if ($obPage->errorno == 0) {
                    $obPage->NavStart($this->arParams['PAGE_RESULT_COUNT'], false);
                    $ar = $bEnabled ? $obPage->GetNext() : [];

                    // Search restart
                    if (!$ar && ($this->arParams['RESTART'] == 'Y') && $obPage->Query->bStemming) {
                        $exFILTER['STEMMING'] = false;

                        $obPage = new SmartSearch\Component\Page();
                        $obPage->SetOptions([
                            'USE_LANGUAGE_GUESS' => $this->arParams['USE_LANGUAGE_GUESS'] !== 'N' && !$spell,
                        ]);

                        if ($bEnabled) {
                            $obPage->Search($arFilter, $aSort, $exFILTER);
                        }

                        $this->arResult['ERROR_CODE'] = $obPage->errorno;
                        $this->arResult['ERROR_TEXT'] = $obPage->error;

                        if ($obPage->errorno == 0) {
                            $obPage->NavStart($this->arParams['PAGE_RESULT_COUNT'], false);
                            $ar = $bEnabled ? $obPage->GetNext() : [];
                        }
                    }

                    $arReturn = [];
                    while ($ar) {
                        $ar['RAW_TITLE'] = $ar['TITLE'];
                        $arReturn[$ar['ID']] = $ar['ITEM_ID'];
                        $ar['CHAIN_PATH'] = $GLOBALS['APPLICATION']->GetNavChain($ar['URL'], 0, $folderPath.'/chain_template.php', true, false);
                        $ar['URL'] = htmlspecialcharsbx($ar['URL']);
                        $ar['TAGS'] = [];
                        if (!empty($ar['~TAGS_FORMATED'])) {
                            foreach ($ar['~TAGS_FORMATED'] as $name => $tag) {
                                if ($this->arParams['TAGS_INHERIT'] == 'Y') {
                                    $arTags = $this->arResult['REQUEST']['~TAGS_ARRAY'];
                                    $arTags[$tag] = $tag;
                                    $tags = implode(',', $arTags);
                                } else {
                                    $tags = $tag;
                                }
                                $ar['TAGS'][] = [
                                    'URL' => $GLOBALS['APPLICATION']->GetCurPageParam('tags='.urlencode($tags), ['tags']),
                                    'TAG_NAME' => htmlspecialcharsex($name),
                                ];
                            }
                        }

                        $this->arResult['SEARCH'][] = $ar;
                        $ar = $obPage->GetNext();
                    }

                    $obPage->fetchNames($this->arResult['SEARCH']);

                    // update search history results count
                    if ($bEnabled) {
                        if (isset($history) && $history) {
                            $history->setResultsCount(count($arReturn)); // number of results = $obPage->NavRecordCount
                            $history->save();
                        }
                    }

                    $navComponentObject = null;
                    $this->arResult['NAV_STRING'] = $obPage->GetPageNavStringEx($navComponentObject, $this->arParams['PAGER_TITLE'], $this->arParams['PAGER_TEMPLATE'], $this->arParams['PAGER_SHOW_ALWAYS']);
                    $this->arResult['NAV_CACHED_DATA'] = $navComponentObject->GetTemplateCachedData();
                    $this->arResult['NAV_RESULT'] = $obPage;
                }

                $this->arResult['TAGS_CHAIN'] = [];
                $url = [];
                foreach ($this->arResult['REQUEST']['~TAGS_ARRAY'] as $key => $tag) {
                    $url_without = $this->arResult['REQUEST']['~TAGS_ARRAY'];
                    unset($url_without[$key]);
                    $url[$tag] = $tag;
                    $result = [
                        'TAG_NAME' => $tag,
                        'TAG_PATH' => $GLOBALS['APPLICATION']->GetCurPageParam('tags='.urlencode(implode(',', $url)), ['tags']),
                        'TAG_WITHOUT' => $GLOBALS['APPLICATION']->GetCurPageParam('tags='.urlencode(implode(',', $url_without)), ['tags']),
                    ];
                    $this->arResult['TAGS_CHAIN'][] = $result;
                }

                if ($this->arParams['ONLY_RESULT'] === 'Y') {
                    return $this->arResult;
                }

                $this->ShowComponentTemplate();
            }
        } else {
            $this->__ShowError(str_replace('#PAGE#', $templatePage, str_replace('#NAME#', $this->__templateName, "Can not find '#NAME#' template with page '#PAGE#'")));
        }

        return $arReturn;
    }
}
