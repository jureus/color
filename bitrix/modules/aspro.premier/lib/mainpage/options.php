<?php

namespace Aspro\Premier\Mainpage;

use Bitrix\Main\Config\Option;
use Bitrix\Main\Loader;
use Bitrix\Main\Session\SessionInterface;
use Bitrix\Main\SystemException;
use CPremier as Solution;

class Options
{
    protected const INDEX_BLOCK_OPTIONS = ['SORT', 'TOP', 'BOTTOM', 'DELIMITER', 'FON', 'SHOW', 'TITLE', 'TABS'];

    protected array $arBackParametrs = [];
    protected array $arDependentParams = [];
    protected array $sessionTheme = [];
    protected SessionInterface $session;

    public function __construct(protected string $siteId = SITE_ID)
    {
        $application = \Bitrix\Main\Application::getInstance();
        $request = $application->getContext()->getRequest();
        $this->session = $application->getSession();

        if (!$GLOBALS['USER']->IsAdmin()) {
            throw new SystemException('NOT_ENOUGHT_RIGHT');
        }

        if ($request->getPost('SAVE_OPTIONS') !== 'Y') {
            throw new SystemException('NO_OPTIONS_FOR_SAVE');
        }

        if (!$this->session->has('THEME') || empty($this->session->get('THEME'))) {
            throw new SystemException('NO_SESSION_THEME_VARIABLE');
        }

        $this->sessionTheme = $this->session->get('THEME');
        if (!$this->sessionTheme[$this->siteId]) {
            throw new SystemException('NO_SESSION_THEME_FOR_CURRENT_SITE');
        }

        if (!Loader::includeModule(Solution::moduleID)) {
            throw new SystemException('ERROR_INCLUDE_SOLUTION_MODULE');
        }

        // need for solution class and variables
        if (!include_once ($_SERVER['DOCUMENT_ROOT'].SITE_TEMPLATE_PATH.'/vendor/php/solution.php')) {
            throw new SystemException('ERROR_INCLUDE_SOLUTION_CONSTANTS');
        }
    }

    public function setParamsFromSession()
    {
        $this->prepareBackParams();
        $this->prepareDependentParams();

        if ($this->arDependentParams) {
            foreach ($this->arBackParametrs as $optionCode => $arOption) {
                $this->setDependentOptions($arOption);
                $this->setSubParams($optionCode, $arOption);
                $this->setListOptions($arOption);
            }
        }
        unset($this->sessionTheme[$this->siteId]);

        $this->session->set('THEME', $this->sessionTheme);
    }

    protected function prepareBackParams()
    {
        foreach (Solution::$arParametrsList as $blockCode => $arBlock) {
            if ($arBlock['OPTIONS'] && is_array($arBlock['OPTIONS'])) {
                foreach ($arBlock['OPTIONS'] as $optionCode => $arOption) {
                    if ($arOption['TYPE'] !== 'note' && $arOption['TYPE'] !== 'includefile' && $arOption['TYPE'] !== 'file') {
                        $this->arBackParametrs[$optionCode] = $arOption;
                    }
                }
                unset($optionCode, $arOption);
            }
        }
        unset($blockCode, $arBlock);
    }

    protected function prepareDependentParams()
    {
        foreach ($this->sessionTheme[$this->siteId] as $optionCode => $optionValue) {
            if ($this->arBackParametrs[$optionCode]) {
                Option::set(Solution::moduleID, $optionCode, $optionValue, $this->siteId);
            } else {
                if (strpos($optionCode, 'index') !== false) {
                    $arTmpOption = explode('_', $optionCode, 2);
                    $index_code = reset($arTmpOption);
                    $index_subvalue = end($arTmpOption);

                    $this->arDependentParams[$index_code][$index_subvalue] = $optionValue;
                } else {
                    $this->arDependentParams[$optionCode] = $optionValue;
                }
            }
        }
        unset($optionCode, $optionValue);
    }

    protected function setDependentOptions(array $arOption)
    {
        if (empty($arOption['DEPENDENT_PARAMS'])) {
            return;
        }

        foreach ($arOption['DEPENDENT_PARAMS'] as $dependentOptionCode => $arDependentOption) {
            if ($this->arDependentParams[$dependentOptionCode]) {
                if ($arDependentOption['LIST'][$this->arDependentParams[$dependentOptionCode]]) {
                    Option::set(Solution::moduleID, $dependentOptionCode, htmlspecialcharsbx($this->arDependentParams[$dependentOptionCode]), $this->siteId);
                }
            }

            $this->setSubParams($dependentOptionCode, $arDependentOption);
        }
        unset($dependentOptionCode, $arDependentOption);
    }

    protected function setSubParams(string $optionCode, array $arOption)
    {
        if (empty($arOption['SUB_PARAMS'])) {
            return;
        }

        $arOptionKeys = array_keys($this->arDependentParams);

        foreach ($this->arDependentParams as $key => $arSubParams) {
            if ($arOption['LIST'][$key] && $arOption['SUB_PARAMS'][$key]) {
                $arTemplateIndex = [];
                foreach ($arSubParams as $key2 => $value) {
                    if (strpos($key2, 'TEMPLATE') !== false) {
                        $arTemplateIndex[$key2] = $value;
                        unset($arSubParams[$key2]);
                    }
                }
                unset($key2, $value);

                if ($arSubParams) {
                    $arNestedParams = Solution::unserialize(Option::get(Solution::moduleID, 'NESTED_OPTIONS_'.$optionCode.'_'.$key, serialize([]), $this->siteId));

                    Option::set(Solution::moduleID, 'NESTED_OPTIONS_'.$optionCode.'_'.$key, serialize(array_merge($arNestedParams, $arSubParams)), $this->siteId);
                }

                // save teplate index
                if ($arTemplateIndex) {
                    foreach ($arTemplateIndex as $key2 => $value) {
                        Option::set(Solution::moduleID, $key.'_'.$key2, htmlspecialcharsbx($value), $this->siteId);
                    }
                    unset($key2, $value);
                }

                // sort order prop for main page
                $param = 'SORT_ORDER_'.$optionCode.'_'.$key;
                $optionValue = Option::get(Solution::moduleID, $param, '', $this->siteId);
                $sessionValue = $this->sessionTheme[$this->siteId][$param];

                Option::set(Solution::moduleID, $param, htmlspecialcharsbx($sessionValue ?: $optionValue), $this->siteId);
            } elseif (in_array($key, static::INDEX_BLOCK_OPTIONS)) {
                foreach ($arSubParams as $key2 => $value) {
                    $param = $key.'_'.$key2;

                    Option::set(Solution::moduleID, $param, htmlspecialcharsbx($this->sessionTheme[$this->siteId][$param]), $this->siteId);
                }
                unset($key2, $value);
            }
        }
        unset($key, $arSubParams);
    }

    protected function setListOptions(array $arOption)
    {
        if (empty($arOption['ADDITIONAL_OPTIONS']) && empty($arOption['TOGGLE_OPTIONS'])) {
            return;
        }

        foreach ($arOption['LIST'] as $listOptionKey => $arOptionsList) {
            $this->setAdditionalOptions($listOptionKey, $arOptionsList);
            $this->setToggleOptions($listOptionKey, $arOptionsList);
        }
        unset($listOptionKey, $arOptionsList);
    }

    protected function setToggleOptions(string $optionCode, array $arOption)
    {
        if (empty($arOption['TOGGLE_OPTIONS'])) {
            return;
        }

        foreach ($arOption['TOGGLE_OPTIONS']['OPTIONS'] as $toggleOptionKey => $arToggleOption) {
            if ($this->arDependentParams[$toggleOptionKey.'_'.$optionCode]) {
                Option::set(Solution::moduleID, $toggleOptionKey.'_'.$optionCode, htmlspecialcharsbx($this->arDependentParams[$toggleOptionKey.'_'.$optionCode]), $this->siteId);
            }

            $this->setAdditionalOptions($optionCode, $arToggleOption);
        }
        unset($toggleOptionKey, $arToggleOption);
    }

    protected function setAdditionalOptions(string $optionCode, array $arOption)
    {
        if (empty($arOption['ADDITIONAL_OPTIONS'])) {
            return;
        }

        foreach (array_keys($arOption['ADDITIONAL_OPTIONS']) as $additionalOptionKey) {
            if ($this->arDependentParams[$additionalOptionKey.'_'.$optionCode]) {
                Option::set(Solution::moduleID, $additionalOptionKey.'_'.$optionCode, htmlspecialcharsbx($this->arDependentParams[$additionalOptionKey.'_'.$optionCode]), $this->siteId);
            }
        }
        unset($additionalOptionKey);
    }
}
