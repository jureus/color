<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    exit;
}

CJSCore::Init(['window']);

// add mandatory gadgets

$col = 0;
$arDiff = array_diff($arParams['GADGETS_FIXED'], $arResult['GADGETS_LIST']);

if (!empty($arDiff)) {
    if (
        array_key_exists('DEFAULT_ID', $arParams)
        && '' != trim($arParams['DEFAULT_ID'])
    ) {
        $arUserOptionsDefault = CUserOptions::GetOption('intranet', '~gadgets_'.$arParams['DEFAULT_ID'], false, 0);
    } else {
        $arUserOptionsDefault = false;
    }

    $arUserOptions = CUserOptions::GetOption('intranet', '~gadgets_'.$arParams['ID'], $arUserOptionsDefault);

    if (
        false !== $arParams['DESKTOP_PAGE']
        && is_array($arUserOptions[$arParams['DESKTOP_PAGE']])
    ) {
        $arUserOptions = $arUserOptions[$arParams['DESKTOP_PAGE']];
    }

    // $arUserOptions["GADGETS"] = [];

    /* if (
        is_array($arUserOptions)
        && array_key_exists("GADGETS", $arUserOptions)
        && is_array($arUserOptions["GADGETS"])
    ) */
    if (!$arUserOptions) {
        /*foreach($arUserOptions["GADGETS"] as $key => $arGadgetDefault)
        {*/
        /*
        list($gadget_id, $id) = explode("@", $key, 2);
        if (
            !in_array($gadget_id, $arParams["GADGETS_FIXED"])
            || !array_key_exists($gadget_id, $arResult["ALL_GADGETS"])
        )
        {
            continue;
        }
        */
        foreach ($arResult['ALL_GADGETS'] as $gadget_id => $arGadgetDefaultAll) {
            if (in_array($gadget_id, $arDiff)) {
                // $arGadgetDefaultAll = $arResult["ALL_GADGETS"][$gadget_id];

                /*
                if (
                    !array_key_exists("CAN_BE_FIXED", $arGadgetDefaultAll)
                    || !$arGadgetDefaultAll["CAN_BE_FIXED"]
                )
                {
                    continue;
                }
                */

                $arGadgetDefault = array_merge([], $arGadgetDefaultAll);
                $arGadgetDefault['TITLE'] = htmlspecialcharsbx($arGadgetDefault['NAME']);

                if (!array_key_exists('SETTINGS', $arGadgetDefault)) {
                    $arGadgetDefault['SETTINGS'] = [];
                }

                $arGadgetParams = [];

                foreach ($arParams as $id => $p) {
                    $pref = 'G_'.$gadget_id.'_';
                    if (0 === mb_strpos($id, $pref)) {
                        $arGadgetParams[mb_substr($id, mb_strlen($pref))] = $p;
                    }

                    $pref = 'GU_'.$gadget_id.'_';
                    if (
                        0 === mb_strpos($id, $pref)
                        && !isset($arGadgetParams[mb_substr($id, mb_strlen($pref))])
                    ) {
                        $arGadgetParams[mb_substr($id, mb_strlen($pref))] = $p;
                    }
                }

                $arGadgetDefault['SETTINGS'] = array_merge($arGadgetParams, $arGadgetDefault['SETTINGS']);
                $arGadgetDefault['GADGET_ID'] = $arGadgetDefault['ID'];
                $arGadgetDefault['CONTENT'] = BXGadget::GetGadgetContent($arGadgetDefault, $arParams);

                if ($col >= $arParams['COLUMNS']) {
                    $col = 0;
                }
                array_unshift($arResult['GADGETS'][$col], $arGadgetDefault);
                ++$col;
            }
        }
    }
}

$arGadgets = [];
foreach (current($arResult['GADGETS']) as $key => $arGadget) {
    $arGadgets[$key] = $arGadget;
    /* $arGadgets[$key]['layout'] = [
        'x' => 0,
        'y' => 0,
        'w' => 4,
        'h' => 3,
    ]; */
    if ($arGadget['USERDATA'] && is_array($arGadget['USERDATA'])) {
        $arGadgets[$key]['LAYOUT'] = array_merge((array)$arGadgets[$key]['LAYOUT'], $arGadget['USERDATA']);
    }
}
$arResult['TRANSFORMED_GADGETS'] = $arGadgets;
