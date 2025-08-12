<?php

namespace Aspro\Premier\Mobile\Traits;

use Aspro\Premier\Mobile\General as SolutionMobile;
use CPremier as Solution;

trait Css
{
    public static function addCommonStyles()
    {
        global $APPLICATION;
        // $APPLICATION->SetAdditionalCSS(SITE_TEMPLATE_PATH.'/css/block/mobile-header.min.css');
        $APPLICATION->SetAdditionalCSS(SITE_TEMPLATE_PATH.'/css/block/mobile-menu.min.css');
        $APPLICATION->SetAdditionalCSS(SITE_TEMPLATE_PATH.'/css/block/footer.min.css');

        self::addStylesFromSolutionTemplate();
        self::addCssByCondition();
    }

    public static function addStylesFromSolutionTemplate()
    {
        global $APPLICATION, $arTheme;
        $APPLICATION->SetAdditionalCSS(SolutionMobile::$solutionPath.'/css/colored.min.css', true);
        $APPLICATION->SetAdditionalCSS(SolutionMobile::$solutionPath.'/css/buttons.min.css');
        $APPLICATION->SetAdditionalCSS(SolutionMobile::$solutionPath.'/css/dropdown-select.min.css');
        $APPLICATION->SetAdditionalCSS(SolutionMobile::$solutionPath.'/css/form.min.css');
        $APPLICATION->SetAdditionalCSS(SolutionMobile::$solutionPath.'/css/social-icons.min.css');
        $APPLICATION->SetAdditionalCSS(SolutionMobile::$solutionPath.'/css/svg.min.css');

        $APPLICATION->SetAdditionalCSS(SolutionMobile::$solutionPath.'/css/autoload/border.min.css');
        $APPLICATION->SetAdditionalCSS(SolutionMobile::$solutionPath.'/css/autoload/category-separator.min.css');
        $APPLICATION->SetAdditionalCSS(SolutionMobile::$solutionPath.'/css/autoload/dark-light-theme.min.css');
        $APPLICATION->SetAdditionalCSS(SolutionMobile::$solutionPath.'/css/autoload/flexbox.min.css', true);
        $APPLICATION->SetAdditionalCSS(SolutionMobile::$solutionPath.'/css/autoload/fonts.min.css');
        $APPLICATION->SetAdditionalCSS(SolutionMobile::$solutionPath.'/css/autoload/grid-list.min.css');
        $APPLICATION->SetAdditionalCSS(SolutionMobile::$solutionPath.'/css/autoload/gutters.min.css');
        $APPLICATION->SetAdditionalCSS(SolutionMobile::$solutionPath.'/css/autoload/line-block.min.css');
        $APPLICATION->SetAdditionalCSS(SolutionMobile::$solutionPath.'/css/autoload/popup.min.css');
        $APPLICATION->SetAdditionalCSS(SolutionMobile::$solutionPath.'/css/autoload/position.min.css');
        $APPLICATION->SetAdditionalCSS(SolutionMobile::$solutionPath.'/css/autoload/sticky.min.css');
        $APPLICATION->SetAdditionalCSS(SolutionMobile::$solutionPath.'/css/autoload/shadow.min.css');

        $APPLICATION->SetAdditionalCSS(SolutionMobile::$solutionPath.'/css/mobile-header.min.css');

        $APPLICATION->AddHeadString('<link href="'.$APPLICATION->oAsset->getFullAssetPath(SolutionMobile::$solutionPath.'/css/print.css').'" data-template-style="true" rel="stylesheet" media="print">');

        if ($arTheme['BOTTOM_ICONS_PANEL'] === 'Y') {
            $APPLICATION->SetAdditionalCSS(SolutionMobile::$solutionPath.'/css/bottom-icons-panel.min.css');
        }
    }

    public static function addCssByCondition()
    {
        global $APPLICATION;
        if (Solution::IsMainPage()) {
            $APPLICATION->SetAdditionalCSS(SITE_TEMPLATE_PATH.'/css/conditional/index-page.css');
        }
    }

    public static function autoloadCss()
    {
        $arBlocks = glob($_SERVER['DOCUMENT_ROOT'].SITE_TEMPLATE_PATH.'/css/autoload/*.css');

        foreach ($arBlocks as $blockPath) {
            if (strpos($blockPath, '.min.css') === false) {
                $currentPath = str_replace($_SERVER['DOCUMENT_ROOT'], '', $blockPath);
                $minFile = str_replace('.css', '.min.css', $currentPath);
                if (file_exists($_SERVER['DOCUMENT_ROOT'].$minFile)) {
                    $currentPath = $minFile;
                }
                $GLOBALS['APPLICATION']->SetAdditionalCSS($currentPath);
            }
        }
    }
}
