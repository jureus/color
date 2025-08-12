<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    exit;
}

if ($arParams['CODE_BLOCK']) {
    $mainpage = TSolution\Mainpage\Factory::create();
    $indexType = $mainpage->getIndexType();
    $block = $mainpage->getBlockName(strtoupper(htmlspecialcharsbx($arParams['CODE_BLOCK'])));
    $blockType = TSolution::getFrontParametrValue($indexType.'_'.$block.'_TEMPLATE');

    if ($arParams['WIDE'] === 'FROM_THEME') {
        $arParams['WIDE'] = TSolution::GetFrontParametrValue($indexType.'_'.$block.'_WIDE_'.$blockType);
    }

    if ($arParams['OFFSET'] === 'FROM_THEME') {
        $arParams['OFFSET'] = TSolution::GetFrontParametrValue($indexType.'_'.$block.'_OFFSET_'.$blockType);
    }
}
