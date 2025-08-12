<?php

use Bitrix\Main\Loader;

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    exit;
}

if (empty($arResult)) {
    return '';
}

Loader::includeModule('iblock');

global $NextSectionID, $APPLICATION;

$cnt = count($arResult);
$lastindex = $cnt - 1;

$bMobileBreadcrumbs = false;
if (Loader::includeModule(VENDOR_MODULE_ID)) {
    $bMobileBreadcrumbs = (bool) $NextSectionID;
}

$strReturn = '';
for ($index = 0; $index < $cnt; ++$index) {
    $arSubSections = [];
    $arItem = $arResult[$index];
    $title = htmlspecialcharsex($arItem['TITLE']);
    $bLast = $index == $lastindex;

    if ($index) {
        $strReturn .= '<span class="category-separator category-separator--no-margin-left"></span>';
    }

    if (
        $arItem['LINK'] != ''
        && $arItem['LINK'] != GetPagePath()
        && GetPagePath() != $arItem['LINK'].'index.php'
        || $arSubSections
    ) {
        $strReturn .= '<div class="breadcrumbs__item category-separator-sibling category-separator-sibling--inline category-separator-sibling--padding-right font_12'.($bMobileBreadcrumbs ? ' breadcrumbs__item--mobile' : '').($arSubSections ? ' breadcrumbs__item--with-dropdown colored_theme_hover_bg-block' : '').($bLast ? ' cat_last' : '').'" id="bx_breadcrumb_'.$index.'" itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem">';

        $strReturn .= '<a class="breadcrumbs__link no-decoration secondary-to-title-hover stroke-black-parent-all" href="'.$arItem['LINK'].'" title="'.$title.'" itemprop="item">';

        if ($bMobileBreadcrumbs) {
            $strReturn .= TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/arrows.svg#left-hollow', 'breadcrumbs__item-arrow stroke-black-target stroke_secondary wrapper wrapper--16 d-inline-flex mr mr--6', ['WIDTH' => 5, 'HEIGHT' => 11]);
        }

        $strReturn .= '<span itemprop="name" class="breadcrumbs__item-name">'.$title.'</span><meta itemprop="position" content="'.($index + 1).'">';

        $strReturn .= '</a>';

        $strReturn .= '</div>';
    } else {
        $strReturn .= '<span class="breadcrumbs__item breadcrumbs__item--current link-opacity-color link-opacity-color--secondary-color category-separator-sibling category-separator-sibling--inline font_12'.($bMobileBreadcrumbs ? ' breadcrumbs__item--mobile' : '').'" itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem"><link href="'.GetPagePath().'" itemprop="item" /><span><span itemprop="name" class="breadcrumbs__item-name">'.$title.'</span><meta itemprop="position" content="'.($index + 1).'"></span></span>';
    }
}

return '<div class="breadcrumbs swipeignore line-height-0" itemscope="" itemtype="http://schema.org/BreadcrumbList">'.$strReturn.'</div>';
