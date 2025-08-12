<?php

namespace Aspro\Premier\Components;

use Aspro\Functions\CAsproPremier as SolutionFunctions;
use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\SystemException;
use CPremier as Solution;

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    exit;
}

Loc::loadMessages(__FILE__);

class Theme extends \CBitrixComponent
{
    public function onPrepareComponentParams($arParams)
    {
        return $arParams;
    }

    protected function includeModules()
    {
        if (!Loader::includeModule(Solution::moduleID)) {
            throw new SystemException(Loc::getMessage('TA_C_ERROR_MODULE_NOT_INSTALLED'));
        }
    }

    public function executeComponent()
    {
        try {
            $this->includeModules();

            $bAjaxWidget = isset($_REQUEST['BLOCK']) && $_REQUEST['BLOCK'] === 'widget';
            $bShowTemplate = $bAjaxWidget || $this->arParams['SHOW_TEMPLATE'] === 'Y';

            $arFrontParametrs = Solution::GetFrontParametrsValues(SITE_ID, SITE_DIR, $bShowTemplate);
            if ($bShowTemplate) {
                global $arMergeOptions;
                if (isset($_SESSION['arMergeOptions']) && !empty($_SESSION['arMergeOptions'])) {
                    $arFrontParametrs = array_merge((array) $arFrontParametrs, (array) $_SESSION['arMergeOptions']);
                }
                $_SESSION['arMergeOptions'] = (array) $arMergeOptions;
            }

            $this->arResult = SolutionFunctions::getSolutionOptions($arFrontParametrs);

            if ($bShowTemplate) {
                $bPageSpeedTest = Solution::isPageSpeedTest(); // it`s page speed test now

                $active = ($this->arResult['THEME_SWITCHER']['VALUE'] == 'Y' && !$bPageSpeedTest);
                $this->arResult['SHOW_RESET'] = ((isset($_SESSION['THEME']) && $_SESSION['THEME']) && (isset($_SESSION['THEME'][SITE_ID]) && $_SESSION['THEME'][SITE_ID]));
                $this->arResult['CAN_SAVE'] = ($GLOBALS['USER']->IsAdmin() && $this->arResult['SHOW_RESET']);

                $themeDir = strtolower($this->arResult['BASE_COLOR']['VALUE'].($this->arResult['BASE_COLOR']['VALUE'] !== 'CUSTOM' ? '' : '_'.SITE_ID));

                if (
                    $active
                    && (
                        (
                            (
                                !isset($_REQUEST['ajax'])
                                || strtolower($_REQUEST['ajax']) !== 'y'
                            )
                            && (
                                !isset($_SERVER['HTTP_X_REQUESTED_WITH'])
                                || strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) !== 'xmlhttprequest'
                            )
                        )
                        || $bAjaxWidget
                    )
                    && !Solution::isMobileTemplate()
                ) {
                    \Bitrix\Main\Data\StaticHtmlCache::getInstance()->markNonCacheable();

                    if (!$bPageSpeedTest) {
                        $this->includeComponentTemplate();
                    }
                }

                $GLOBALS['APPLICATION']->SetAdditionalCSS(SITE_TEMPLATE_PATH.'/css/custom.css', true);

                $file = \Bitrix\Main\Application::getDocumentRoot().'/bitrix/components/aspro/theme.premier/css/user_font_'.SITE_ID.'.css';
                if ($this->arResult['CUSTOM_FONT']['VALUE'] && \Bitrix\Main\IO\File::isFileExists($file)) {
                    $GLOBALS['APPLICATION']->SetAdditionalCSS($this->__path.'/css/user_font_'.SITE_ID.'.css', true);
                }
            }
        } catch (SystemException $e) {
            echo '<div class="alert alert-danger">'.$e->getMessage().'</div>';
        }

        return $this->arResult;
    }
}
