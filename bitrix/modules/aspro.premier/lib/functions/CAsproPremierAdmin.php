<?php

namespace Aspro\Functions;

use Bitrix\Main\Application;
use Bitrix\Main\Config\Option;
use Bitrix\Main\IO;
use Bitrix\Main\Localization\Loc;
use CPremier as Solution;

Loc::loadMessages(__FILE__);

if (class_exists('CAsproPremierAdmin')) {
    return;
}

class CAsproPremierAdmin
{
    public $request;
    public $siteID;
    public $tabOptions;

    public function __construct($request, $optionsSiteID, $tabOptions)
    {
        $this->request = $request;
        $this->siteID = $optionsSiteID;
        $this->tabOptions = $tabOptions;
    }

    public function checkList($arOption)
    {
        if ($arOption['TYPE'] == 'selectbox' && $arOption['LIST']) {
            foreach ($arOption['LIST'] as $listItemKey => $listItem) {
                if (is_array($listItem)) {
                    $this->checkAll($listItem, $listItemKey);
                }
            }
            unset($listItemKey, $listItem);
        }
    }

    public function checkAll($arOption, $optionListKey = '')
    {
        foreach (
            [
                'DEPENDENT_PARAMS',
                'ADDITIONAL_OPTIONS',
                'TOGGLE_OPTIONS:OPTIONS',
            ] as $param
        ) {
            $this->checkParams($arOption, $param, $optionListKey);
        }
        unset($param);
    }

    public function checkParams($arOption, $needKey, $optionListKey)
    {
        $arCheckedParams = $this->getCurrentKey($arOption, $needKey);
        if ($arCheckedParams) {
            foreach ($arCheckedParams as $paramCode => $arParam) {
                $paramCode = $paramCode.($optionListKey ? '_'.$optionListKey : '');
                if (!is_array($this->request[$paramCode.'_'.$this->siteID])) {
                    $newVal = htmlspecialcharsback(htmlspecialcharsbx($this->request[$paramCode.'_'.$this->siteID], ENT_COMPAT, false));
                } else {
                    $newVal = $this->request[$paramCode.'_'.$this->siteID];
                }
                $this->setOption($paramCode, $arParam, $optionListKey, $newVal);
            }
            unset($paramCode, $arParam);
        }
    }

    public function setOption($optionCode, $arOption, $optionListKey, &$newVal)
    {
        $this->setThemeColorsOptions($optionCode);

        if ($optionCode == 'CUSTOM_FONT') {
            $newVal = $this->getCustomFontVal($optionCode, $newVal);
        }

        if ($optionCode == 'PRIORITY_SECTION_DESCRIPTION_SOURCE') {
            $priority = isset($this->request[$optionCode.'_'.$this->siteID]) ? (is_array($this->request[$optionCode.'_'.$this->siteID]) ? htmlspecialcharsbx(implode(',', $this->request[$optionCode.'_'.$this->siteID])) : htmlspecialcharsbx($this->request[$optionCode.'_'.$this->siteID])) : '';
            if (!strlen($priority)) {
                $priority = $arOption['DEFAULT'];
            }
            $arPriority = explode(',', $priority);
            if (!in_array('SMARTSEO', $arPriority)) {
                $arPriority[] = 'SMARTSEO';
            }
            if (!in_array('SOTBIT_SEOMETA', $arPriority)) {
                $arPriority[] = 'SOTBIT_SEOMETA';
            }
            if (!in_array('IBLOCK', $arPriority)) {
                $arPriority[] = 'IBLOCK';
            }
            $newVal = implode(',', $arPriority);
        }

        if ($arOption['TYPE'] == 'checkbox') {
            $newVal = $this->getCheckBoxVal($newVal);
        } elseif ($arOption['TYPE'] == 'file') {
            $arValueDefault = serialize([]);
            $newVal = Solution::unserialize(Option::get(Solution::moduleID, $optionCode, $arValueDefault, $this->siteID));
            if (
                isset($_REQUEST[$optionCode.'_'.$this->siteID.'_del'])
                || (
                    isset($_FILES[$optionCode.'_'.$this->siteID])
                    && strlen($_FILES[$optionCode.'_'.$this->siteID]['tmp_name']['0'])
                )
            ) {
                $arValues = $newVal;
                $arValues = (array) $arValues;
                foreach ($arValues as $fileID) {
                    \CFile::Delete($fileID);
                }
                unset($fileID);

                $newVal = serialize([]);
            }

            if (
                isset($_FILES[$optionCode.'_'.$this->siteID])
                && (
                    strlen($_FILES[$optionCode.'_'.$this->siteID]['tmp_name']['n0'])
                    || strlen($_FILES[$optionCode.'_'.$this->siteID]['tmp_name']['0'])
                )
            ) {
                $arValues = [];
                $absFilePath = (strlen($_FILES[$optionCode.'_'.$this->siteID]['tmp_name']['n0']) ? $_FILES[$optionCode.'_'.$this->siteID]['tmp_name']['n0'] : $_FILES[$optionCode.'_'.$this->siteID]['tmp_name']['0']);
                $arOriginalName = (strlen($_FILES[$optionCode.'_'.$this->siteID]['name']['n0']) ? $_FILES[$optionCode.'_'.$this->siteID]['name']['n0'] : $_FILES[$optionCode.'_'.$this->siteID]['name']['0']);
                if (file_exists($absFilePath)) {
                    $arFile = \CFile::MakeFileArray($absFilePath);
                    $arFile['name'] = $arOriginalName; // for original file extension

                    if ($bIsIco = strpos($arOriginalName, '.ico') !== false) {
                        $script_files = Option::get('fileman', '~script_files', 'php,php3,php4,php5,php6,phtml,pl,asp,aspx,cgi,dll,exe,ico,shtm,shtml,fcg,fcgi,fpl,asmx,pht,py,psp,var');
                        $arScriptFiles = explode(',', $script_files);
                        if (($p = array_search('ico', $arScriptFiles)) !== false) {
                            unset($arScriptFiles[$p]);
                        }

                        $tmp = implode(',', $arScriptFiles);
                        Option::set('fileman', '~script_files', $tmp);
                    }

                    if ($fileID = \CFile::SaveFile($arFile, Solution::class)) {
                        $arValues[] = $fileID;
                    }

                    if ($bIsIco) {
                        Option::set('fileman', '~script_files', $script_files);
                    }
                }

                $newVal = serialize($arValues);
            }

            if (!isset($_FILES[$optionCode.'_'.$this->siteID]) || (!strlen($_FILES[$optionCode.'_'.$this->siteID]['tmp_name']['n0']) && !strlen($_FILES[$optionCode.'_'.$this->siteID]['tmp_name']['0']) && !isset($_REQUEST[$optionCode.'_'.$this->siteID.'_del']))) {
                // return;
            }

            if ($optionCode === 'FAVICON_IMAGE') {
                // copy favicon for search bots
                Solution::CopyFaviconToSiteDir($newVal, $this->siteID);
            }

            if (is_array($newVal)) {
                $newVal = serialize($newVal);
            }

            Option::set(Solution::moduleID, $optionCode, $newVal, $this->siteID);
            unset($this->tabOptions[$optionCode]);
        } elseif ($arOption['TYPE'] == 'selectbox') {
            $this->checkList($arOption);

            if (isset($arOption['SUB_PARAMS']) && $arOption['SUB_PARAMS']) {
                if (!$newVal) {
                    $newVal = Option::get(Solution::moduleID, $optionCode, $arOption['DEFAULT'], $this->siteID);
                }

                if (isset($arOption['LIST']) && $arOption['LIST']) {
                    $arSubValues = [];
                    foreach ($arOption['LIST'] as $key2 => $value) {
                        if ($arOption['SUB_PARAMS'][$key2] && $key2 == $newVal) {
                            /* get custom blocks */
                            $arNewOptions = CAsproPremier::getCustomBlocks($this->siteID, $optionCode === 'MOBILE_INDEX_TYPE');
                            if ($arNewOptions) {
                                $arOption['SUB_PARAMS'][$key2] += $arNewOptions;
                            }

                            foreach ($arOption['SUB_PARAMS'][$key2] as $key3 => $arSubValue) {
                                if ($_REQUEST[$key2.'_'.$key3.'_'.$this->siteID]) {
                                    $arSubValues[$key3] = $_REQUEST[$key2.'_'.$key3.'_'.$this->siteID];
                                    unset($this->tabOptions[$key2.'_'.$key3]);
                                } else {
                                    if ($arSubValue['TYPE'] == 'checkbox' && $key2 == $newVal && !isset($arSubValue['VISIBLE'])) {
                                        $arSubValues[$key3] = 'N';
                                    }
                                    if ($this->tabOptions[$key2.'_'.$key3]) {
                                        unset($this->tabOptions[$key2.'_'.$key3]);
                                    }
                                }

                                // set special options for index components
                                if (isset($arSubValue['INDEX_BLOCK_OPTIONS'])) {
                                    if (isset($arSubValue['INDEX_BLOCK_OPTIONS']['TOP']) && $arSubValue['INDEX_BLOCK_OPTIONS']['TOP']) {
                                        foreach ($arSubValue['INDEX_BLOCK_OPTIONS']['TOP'] as $topOptionKey => $topOption) {
                                            $code_tmp = $topOptionKey.'_'.$key3.'_'.$key2;
                                            if ($_REQUEST[$code_tmp.'_'.$this->siteID]) {
                                                Option::set(Solution::moduleID, $code_tmp, $_REQUEST[$code_tmp.'_'.$this->siteID], $this->siteID);
                                            } else {
                                                Option::set(Solution::moduleID, $code_tmp, 'N', $this->siteID);
                                            }
                                        }
                                        unset($topOptionKey, $topOption);
                                    }
                                    if (isset($arSubValue['INDEX_BLOCK_OPTIONS']['BOTTOM']) && $arSubValue['INDEX_BLOCK_OPTIONS']['BOTTOM']) {
                                        foreach ($arSubValue['INDEX_BLOCK_OPTIONS']['BOTTOM'] as $bottomOptionKey => $bottomOption) {
                                            $code_tmp = $bottomOptionKey.'_'.$key3.'_'.$key2;
                                            if ($_REQUEST[$code_tmp.'_'.$this->siteID]) {
                                                Option::set(Solution::moduleID, $code_tmp, $_REQUEST[$code_tmp.'_'.$this->siteID], $this->siteID);
                                            } else {
                                                Option::set(Solution::moduleID, $code_tmp, '0', $this->siteID);

                                                if ($bottomOption['TYPE'] === 'checkbox') {
                                                    Option::set(Solution::moduleID, $code_tmp, 'N', $this->siteID);
                                                } else {
                                                    Option::set(Solution::moduleID, $code_tmp, '0', $this->siteID);
                                                }
                                            }
                                        }
                                        unset($bottomOptionKey, $bottomOption);
                                    }
                                }

                                // set default template index components
                                if (isset($arSubValue['TEMPLATE']) && $arSubValue['TEMPLATE']) {
                                    $code_tmp = $key2.'_'.$key3.'_TEMPLATE';
                                    if ($_REQUEST[$code_tmp.'_'.$this->siteID]) {
                                        Option::set(Solution::moduleID, $code_tmp, $_REQUEST[$code_tmp.'_'.$this->siteID], $this->siteID);
                                    }

                                    if ($arSubValue['TEMPLATE']['LIST']) {
                                        $arTmpDopConditions = [];
                                        foreach ($arSubValue['TEMPLATE']['LIST'] as $skey => $arSValue) {
                                            if ($arSValue['ADDITIONAL_OPTIONS']) {
                                                foreach ($arSValue['ADDITIONAL_OPTIONS'] as $additionalOptionKey => $additionalOption) {
                                                    $strCodeTmp = $key2.'_'.$key3.'_'.$additionalOptionKey.'_'.$skey;
                                                    if ($_REQUEST[$strCodeTmp.'_'.$this->siteID]) {
                                                        $additionalOptionVal = $_REQUEST[$strCodeTmp.'_'.$this->siteID];
                                                    } else {
                                                        if ($additionalOption['TYPE'] === 'checkbox') {
                                                            $additionalOptionVal = 'N';
                                                        } else {
                                                            $additionalOptionVal = $additionalOption['DEFAULT'];
                                                        }
                                                    }

                                                    Option::set(Solution::moduleID, $strCodeTmp, $additionalOptionVal, $this->siteID);
                                                }
                                                unset($additionalOptionKey, $additionalOption);
                                            }
                                        }
                                        unset($skey, $arSValue);
                                    }
                                }
                            }
                            unset($key3, $arSubValue);

                            // sort order prop for main page
                            $param = 'SORT_ORDER_'.$optionCode.'_'.$key2;
                            if (isset($_REQUEST[$param.'_'.$this->siteID])) {
                                Option::set(Solution::moduleID, $param, $_REQUEST[$param.'_'.$this->siteID], $this->siteID);
                            }
                        }
                    }
                    unset($key2, $value);

                    if ($arSubValues) {
                        Option::set(Solution::moduleID, 'NESTED_OPTIONS_'.$optionCode.'_'.$newVal, serialize($arSubValues), $this->siteID);
                    }
                }
            }
        } elseif ($arOption['TYPE'] == 'multiselectbox') {
            $newVal = htmlspecialcharsbx(implode(',', (array) $newVal));
        }

        if (
            $optionCode == 'YA_COUNTER_ID'
            && strlen($newVal)
        ) {
            $newVal = htmlspecialcharsbx(str_replace('yaCounter', '', $newVal));
        }

        if (is_array($newVal)) {
            $newVal = htmlspecialcharsbx(implode(',', $newVal));
        }

        Option::set(Solution::moduleID, $optionCode, $newVal, $this->siteID);

        if ($arOption['TYPE'] != 'file') {
            $this->tabOptions[$optionCode] = htmlspecialcharsback(htmlspecialcharsbx($newVal));
        }

        if ($optionCode == 'CUSTOM_FONT') {
            $path = Application::getDocumentRoot().'/bitrix/components/aspro/theme.'.Solution::solutionName.'/css/user_font_'.$this->siteID.'.css';
            $content = '';
            if ($newVal) {
                if (preg_match('/family=([^:&]+)/', $newVal, $matches)) {
                    if (is_array($matches) && !empty($matches[1])) {
                        $content = "body,h1, h2, h3, h4, h5, h6, .h1, .h2, .h3, .h4, .h5, .h6, .popup-window,body div.bx-yandex-map,.fancybox-title{font-family: '".htmlspecialcharsbx(str_replace('+', ' ', $matches[1]))."', sans-serif;}";
                    }
                }
            }
            IO\File::putFileContents(htmlspecialcharsbx($path), htmlspecialcharsbx($content));
        }

        $this->checkList($arOption);
        $this->checkAll($arOption, $optionListKey);
    }

    public function setThemeColorsOptions($optionCode)
    {
        if ($optionCode == 'BASE_COLOR_CUSTOM' || $optionCode == 'CUSTOM_BGCOLOR_THEME') {
            Solution::CheckColor($this->request[$optionCode.'_'.$this->siteID]);
        }

        if ($optionCode == 'BASE_COLOR' && $this->request[$optionCode.'_'.$this->siteID] === 'CUSTOM') {
            Option::set(Solution::moduleID, 'NeedGenerateCustomTheme', 'Y', $this->siteID);
        } elseif ($optionCode == 'BGCOLOR_THEME' && $this->request[$optionCode.'_'.$this->siteID] === 'CUSTOM') {
            Option::set(Solution::moduleID, 'NeedGenerateCustomThemeBG', 'Y', $this->siteID);
        }
    }

    public function getCustomFontVal($optionCode, $newVal)
    {
        $newVal = htmlspecialcharsback(htmlspecialcharsbx(trim(str_replace(['>', '<', 'rel="stylesheet"'], '', $newVal))));

        return $newVal;
    }

    public function getCheckBoxVal($newVal)
    {
        if (!strlen($newVal) || $newVal != 'Y') {
            $newVal = 'N';
        }

        return $newVal;
    }

    private function getCurrentKey($arOption, $needKey)
    {
        $result = false;

        if (strpos($needKey, ':') !== false) {
            $needKey = explode(':', $needKey);
            if (
                array_key_exists($needKey[0], $arOption)
                && is_array($arOption[$needKey[0]])
                && array_key_exists($needKey[1], $arOption[$needKey[0]])
                && $arOption[$needKey[0]][$needKey[1]]
            ) {
                $result = $arOption[$needKey[0]][$needKey[1]];
            }
        } else {
            if (
                array_key_exists($needKey, $arOption)
                && $arOption[$needKey]
            ) {
                $result = $arOption[$needKey];
            }
        }

        return is_array($result) ? $result : false;
    }

    public static function getBackParams(&$arValues, &$arDefaultValues, $arOption, $siteId)
    {
        static::getBackParamsAdditional($arValues, $arDefaultValues, $arOption, '', $siteId);
        static::getBackParamsToggle($arValues, $arDefaultValues, $arOption, '', $siteId);
        static::getBackParamsDepend($arValues, $arDefaultValues, $arOption, '', $siteId);
        static::getBackParamsList($arValues, $arDefaultValues, $arOption, $siteId);
    }

    public static function getBackParamsList(&$arValues, &$arDefaultValues, $arOption, $siteId)
    {
        if (array_key_exists('LIST', $arOption) && is_array($arOption['LIST']) && $arOption['LIST']) {
            foreach ($arOption['LIST'] as $key => $arListOption) {
                if (is_array($arListOption)) {
                    static::getBackParamsAdditional($arValues, $arDefaultValues, $arListOption, $key, $siteId);
                    static::getBackParamsToggle($arValues, $arDefaultValues, $arListOption, $key, $siteId);
                    static::getBackParamsDepend($arValues, $arDefaultValues, $arListOption, $key, $siteId);
                }
            }
            unset($key, $arListOption);
        }
    }

    public static function getBackParamsDepend(&$arValues, &$arDefaultValues, $arOption, $parentKey, $siteId)
    {
        if (
            array_key_exists('DEPENDENT_PARAMS', $arOption)
            && is_array($arOption['DEPENDENT_PARAMS'])
            && $arOption['DEPENDENT_PARAMS']
        ) {
            foreach ($arOption['DEPENDENT_PARAMS'] as $childKey => $childOption) {
                $optionCurrentKey = $childKey.'_'.$parentKey;
                if (isset($childOption['DEFAULT'])) {
                    $arDefaultValues[$optionCurrentKey] = $childOption['DEFAULT'];
                    $arValues[$optionCurrentKey] = Option::get(Solution::moduleID, $optionCurrentKey, $childOption['DEFAULT'], $siteId);

                    static::getBackParamsAdditional($arValues, $arDefaultValues, $childOption, $parentKey, $siteId);
                    static::getBackParamsToggle($arValues, $arDefaultValues, $childOption, $parentKey, $siteId);
                    static::getBackParamsDepend($arValues, $arDefaultValues, $childOption, $parentKey, $siteId);
                    static::getBackParamsList($arValues, $arDefaultValues, $childOption, $siteId);
                }
            }
            unset($childKey, $childOption);
        }
    }

    public static function getBackParamsAdditional(&$arValues, &$arDefaultValues, $arOption, $parentKey, $siteId)
    {
        if (
            array_key_exists('ADDITIONAL_OPTIONS', $arOption)
            && is_array($arOption['ADDITIONAL_OPTIONS'])
            && $arOption['ADDITIONAL_OPTIONS']
        ) {
            foreach ($arOption['ADDITIONAL_OPTIONS'] as $childKey => $childOption) {
                $optionCurrentKey = $childKey.'_'.$parentKey;
                if (isset($childOption['DEFAULT'])) {
                    $arDefaultValues[$optionCurrentKey] = $childOption['DEFAULT'];
                    $arValues[$optionCurrentKey] = Option::get(Solution::moduleID, $optionCurrentKey, $childOption['DEFAULT'], $siteId);

                    static::getBackParamsAdditional($arValues, $arDefaultValues, $childOption, $parentKey, $siteId);
                    static::getBackParamsToggle($arValues, $arDefaultValues, $childOption, $parentKey, $siteId);
                    static::getBackParamsDepend($arValues, $arDefaultValues, $childOption, $parentKey, $siteId);
                    static::getBackParamsList($arValues, $arDefaultValues, $childOption, $siteId);
                }
            }
            unset($childKey, $childOption);
        }
    }

    public static function getBackParamsToggle(&$arValues, &$arDefaultValues, $arOption, $parentKey, $siteId)
    {
        if (
            array_key_exists('TOGGLE_OPTIONS', $arOption)
            && is_array($arOption['TOGGLE_OPTIONS'])
            && array_key_exists('OPTIONS', $arOption['TOGGLE_OPTIONS'])
            && $arOption['TOGGLE_OPTIONS']['OPTIONS']
        ) {
            foreach ($arOption['TOGGLE_OPTIONS']['OPTIONS'] as $childKey => $childOption) {
                $optionCurrentKey = $childKey.'_'.$parentKey;
                if (isset($childOption['DEFAULT'])) {
                    $arDefaultValues[$optionCurrentKey] = $childOption['DEFAULT'];
                    $arValues[$optionCurrentKey] = Option::get(Solution::moduleID, $optionCurrentKey, $childOption['DEFAULT'], $siteId);

                    static::getBackParamsAdditional($arValues, $arDefaultValues, $childOption, $parentKey, $siteId);
                    static::getBackParamsToggle($arValues, $arDefaultValues, $childOption, $parentKey, $siteId);
                    static::getBackParamsDepend($arValues, $arDefaultValues, $childOption, $parentKey, $siteId);
                    static::getBackParamsList($arValues, $arDefaultValues, $childOption, $siteId);
                }
            }
            unset($childKey, $childOption);
        }
    }

    public static function getTemplatesList($siteID)
    {
        $dbTemplates = \CSite::GetTemplateList($siteID);
        $arTemplates = [];
        while ($arTemplate = $dbTemplates->fetch()) {
            if (IO\Directory::isDirectoryExists($arTemplate['PATH'] = $_SERVER['DOCUMENT_ROOT'].'/local/templates/'.$arTemplate['TEMPLATE'])) {
                $arTemplate['DIR'] = '/local/templates/'.$arTemplate['TEMPLATE'];
                $arTemplate['TEMPLATE'] .= ' (local)';
            } elseif (IO\Directory::isDirectoryExists($arTemplate['PATH'] = $_SERVER['DOCUMENT_ROOT'].'/bitrix/templates/'.$arTemplate['TEMPLATE'])) {
                $arTemplate['DIR'] = '/bitrix/templates/'.$arTemplate['TEMPLATE'];
            } else {
                continue;
            }

            $hash = md5($arTemplate['PATH']);
            if (array_key_exists($hash, $arTemplate)) {
                continue;
            }

            $solutionPath = $arTemplate['PATH'].'/vendor/php/solution.php';
            if (IO\File::isFileExists($solutionPath)) {
                $content = IO\File::getFileContents($solutionPath);

                if (strpos($content, Solution::moduleID) !== false) {
                    $arTemplates[$hash] = $arTemplate;
                }
            }
        }

        return $arTemplates;
    }

    public static function prepareMobileIndexPageOptions(&$arParams)
    {
        $arParams['MOBILE']['OPTIONS']['SHOW_MOBILE_INDEX_TYPE'] = [
            'TITLE' => GetMessage('SHOW_MOBILE_INDEX_TYPE'),
            'TYPE' => 'checkbox',
            'DEFAULT' => 'N',
            'THEME' => 'Y',
            'ONE_ROW' => 'Y',
            'TAB_GROUP_BLOCK' => 'MOBILE_INDEX_PAGE',
            'GROUP_BLOCK' => 'INDEX_PAGE_MOBILE_GROUP',
            'HINT' => GetMessage('SHOW_MOBILE_INDEX_TYPE_HINT'),
            'DEPENDENT_PARAMS' => [
                'MOBILE_INDEX_TYPE' => array_merge(
                    $arParams['INDEX_PAGE']['OPTIONS']['INDEX_TYPE'],
                    ['CONDITIONAL_VALUE' => 'Y']
                ),
            ],
        ];

        foreach ($arParams['INDEX_PAGE']['OPTIONS']['INDEX_TYPE']['SUB_PARAMS'] as $indexType => $option) {
            foreach ($option as $optionCode => $arOption) {
                unset($arParams['MOBILE']['OPTIONS']['SHOW_MOBILE_INDEX_TYPE']['DEPENDENT_PARAMS']['MOBILE_INDEX_TYPE']['SUB_PARAMS'][$indexType][$optionCode]);

                // shrink default offset for aesthetic purpose
                if (isset($arOption['INDEX_BLOCK_OPTIONS']['BOTTOM'])) {
                    $arOption['INDEX_BLOCK_OPTIONS']['BOTTOM'] = array_map(function ($indexBlockOptionBottom) {
                        if ($indexBlockOptionBottom['DEFAULT'] && (int) $indexBlockOptionBottom['DEFAULT'] > 40) {
                            $indexBlockOptionBottom['DEFAULT'] = '40';
                        }

                        return $indexBlockOptionBottom;
                    }, $arOption['INDEX_BLOCK_OPTIONS']['BOTTOM']);
                }

                $arParams['MOBILE']['OPTIONS']['SHOW_MOBILE_INDEX_TYPE']['DEPENDENT_PARAMS']['MOBILE_INDEX_TYPE']['SUB_PARAMS'][$indexType]['MOBILE_'.$optionCode] = $arOption;
            }
            unset($optionCode, $arOption);
        }
        unset($indexType, $option);
    }
}
