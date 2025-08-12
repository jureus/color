<?php

use Bitrix\Main\Localization\Loc;

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    exit;
}

if (!Bitrix\Main\Loader::includeModule('aspro.premier')) {
    return;
}

if (!isset($arParams['CACHE_TIME'])) {
    $arParams['CACHE_TIME'] = 86400;
}

$arParams['PAGE_ELEMENT_COUNT'] = $arParams['ELEMENTS_ROW'] ?: 4;

$arResult['TOKEN'] = (strlen($arParams['API_TOKEN_VK']) > 0 ? $arParams['API_TOKEN_VK'] : TSolution::GetFrontParametrValue('API_TOKEN_VK'));
$arResult['GROUP_ID'] = (strlen($arParams['GROUP_ID_VK']) > 0 ? $arParams['GROUP_ID_VK'] : TSolution::GetFrontParametrValue('GROUP_ID_VK'));
if (intval($arResult['GROUP_ID']) > 0) {
    $arResult['GROUP_ID'] = '-'.$arResult['GROUP_ID'];
}

$arResult['TEXT_LENGTH'] = ($arParams['VK_TEXT_LENGTH'] ?? TSolution::GetFrontParametrValue('VK_TEXT_LENGTH'));
$arResult['ALL_TITLE'] = ($arParams['VK_TITLE_ALL_BLOCK'] ?? TSolution::GetFrontParametrValue('VK_TITLE_ALL_BLOCK'));

$arResult['TITLE'] = '';
if ($arParams['SHOW_TITLE']) {
    $arResult['TITLE'] = $arParams['TITLE'] ?: TSolution::GetFrontParametrValue('VK_TITLE_BLOCK');
}

if ($arParams['INCLUDE_FILE']) {
    $arResult['DOP_TEXT'] = SITE_DIR.'include/mainpage/inc_files/'.$arParams['INCLUDE_FILE'];
}

if (!is_object($GLOBALS['USER'])) {
    $GLOBALS['USER'] = new CUser();
}

if (
    $this->startResultCache(
        $arParams['CACHE_TIME'],
        [
            $arParams['CACHE_GROUPS'] === 'N' ? false : $GLOBALS['USER']->GetGroups(),
            $arResult,
        ]
    )
) {
    $obVK = TSolution\Social\Factory::create('vk', $arResult['TOKEN'], $arParams['PAGE_ELEMENT_COUNT']);

    $result = $obVK->getPosts(['OWNER_ID' => $arResult['GROUP_ID']]);
    if (isset($result['error'])) {
        $this->AbortResultCache();

        if ($GLOBALS['USER']->IsAdmin()) {
            ?>
            <div class="content_wrapper_block">
                <div class="maxwidth-theme" style="padding-top: 20px;">
                    <div class="alert alert-danger">
                        <strong>Error: </strong><?= htmlspecialcharsbx($result['error']['error_msg']) ?>
                    </div>
                </div>
            </div>
            <?php
        }

        return;
    }

    $arResult['ITEMS'] = $result;
    $arResult['GROUP'] = $obVK->getGroupInfo();

    $this->IncludeComponentTemplate();
}
