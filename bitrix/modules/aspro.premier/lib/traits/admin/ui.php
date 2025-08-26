<?php

namespace Aspro\Premier\Traits\Admin;

use Aspro\Functions\CAsproPremier as SolutionFunctions;
use Bitrix\Main\Config\Option;
use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Web\Json;
use CPremier as Solution;
use CPremierCache as SolutionCache;

trait UI
{
    public static function showAllAdminRows($optionCode, $arTab, $arOption, $module_id, $arPersonTypes, $optionsSiteID, $arDeliveryServices, $arPaySystems, $arCurrency, $arOrderPropertiesByPerson, $bSearchMode)
    {
        if (!array_key_exists($optionCode, $arTab['OPTIONS']) && !in_array($arOption['TYPE'], ['note', 'includefile'])) {
            return;
        }

        $optionCode = htmlspecialcharsbx($optionCode);

        $arPersonTypes[$arTab['SITE_ID']] = $arPersonTypes[$arTab['SITE_ID']] ?: [];

        $arControllerOption = \CControllerClient::GetInstalledOptions(Solution::moduleID);
        if ($optionCode === 'ONECLICKBUY_PERSON_TYPE') {
            $arOption['LIST'] = $arPersonTypes[$arTab['SITE_ID']];
        } elseif ($optionCode === 'ONECLICKBUY_DELIVERY') {
            $arOption['LIST'] = $arDeliveryServices[$arTab['SITE_ID']];
        } elseif ($optionCode === 'ONECLICKBUY_PAYMENT') {
            $arOption['LIST'] = $arPaySystems;
        } elseif ($optionCode === 'ONECLICKBUY_CURRENCY') {
            $arOption['LIST'] = $arCurrency;
        } elseif ($optionCode === 'ONECLICKBUY_PROPERTIES' || $optionCode === 'ONECLICKBUY_REQUIRED_PROPERTIES') {
            $arOption['LIST'] = $arOrderPropertiesByPerson[Option::get(Solution::moduleID, 'ONECLICKBUY_PERSON_TYPE', $arPersonTypes ? key($arPersonTypes[$arTab['SITE_ID']]) : '', $arTab['SITE_ID'])];
        }

        $searchClass = '';
        if ($bSearchMode) {
            if (isset($arOption['SEARCH_FIND']) && $arOption['SEARCH_FIND']) {
                $searchClass = 'visible_block';
            }
        }

        if ($arOption['TYPE'] === 'array') {
            $itemsCount = Option::get(Solution::moduleID, $optionCode, 0, $optionsSiteID);
            if ($arOption['OPTIONS'] && is_array($arOption['OPTIONS'])) {
                $arOptionsKeys = array_keys($arOption['OPTIONS']);
                $newItemHtml = '';
                ?>
                <div class="title"><?=htmlspecialcharsbx($arOption['TITLE']);?></div>
                <div class="item array <?=$itemsCount ? '' : 'empty_block';?> js_block" data-class="<?=$optionCode;?>" data-search="<?=$searchClass;?>">
                    <div >
                        <div class="aspro-admin-item">
                            <?if ($optionCode !== 'HEADER_PHONES'):?>
                                <div class="wrapper has_title no_drag">
                                    <div class="inner_wrapper">
                                        <?foreach ($arOptionsKeys as $_optionKey):?>
                                            <div class="inner">
                                                <div class="title_wrapper">
                                                    <div class="subtitle"><?=$arOption['OPTIONS'][$_optionKey]['TITLE'];?></div>
                                                </div>
                                                <?=static::ShowAdminRow(
                                                    $optionCode.'_array_'.$_optionKey.'_#INDEX#',
                                                    $arOption['OPTIONS'][$_optionKey],
                                                    $arTab,
                                                    $arControllerOption
                                                );?>
                                            </div>
                                        <?endforeach;?>
                                        <?unset($_optionKey);?>
                                    </div>
                                </div>
                            <?endif;?>

                            <?for ($itemIndex = 0; $itemIndex <= $itemsCount; ++$itemIndex):?>
                                <?$bNew = $itemIndex == $itemsCount;?>
                                <?if ($bNew):?><?ob_start();?><?endif;?>
                                    <div class="wrapper">
                                        <div class="inner_wrapper">
                                            <?foreach ($arOptionsKeys as $_optionKey):?>
                                                <?if ($_optionKey === 'PHONE_ICON'):?><br /><?endif;?>
                                                <div class="inner">
                                                    <?=static::ShowAdminRow(
                                                        $optionCode.'_array_'.$_optionKey.'_'.($bNew ? '#INDEX#' : $itemIndex),
                                                        $arOption['OPTIONS'][$_optionKey],
                                                        $arTab,
                                                        $arControllerOption
                                                    );?>
                                                </div>
                                            <?endforeach;?>
                                            <?unset($_optionKey);?>
                                            <div class="remove" title="<?=Loc::getMessage('REMOVE_ITEM');?>"></div>
                                            <div class="drag" title="<?=Loc::getMessage('TRANSFORM_ITEM');?>"></div>
                                        </div>
                                    </div>
                                <?if ($bNew):?><?$newItemHtml = ob_get_clean();?><?endif;?>
                            <?endfor;?>
                        </div>
                        <div class="new-item-html" style="display:none;"><?=str_replace('no_drag', '', $newItemHtml);?></div>
                        <div>
                            <a href="javascript:;" class="adm-btn adm-btn-save adm-btn-add"><?=GetMessage('OPTIONS_ADD_BUTTON_TITLE');?></a>
                        </div>
                    </div>
                </div>
                <?php
            }
        } else {
            if ($arOption['TYPE'] == 'note') {
                if ($optionCode === 'CONTACTS_EDIT_LINK_NOTE') {
                    $contactsHref = str_replace('//', '/', $arTab['SITE_DIR'].'/contacts/?bitrix_include_areas=Y');
                    $arOption['TITLE'] = GetMessage('CONTACTS_OPTIONS_EDIT_LINK_NOTE', ['#CONTACTS_HREF#' => $contactsHref]);
                }
                ?>
                <div class="notes-block visible_block1" data-option_code="<?=$optionCode;?>">
                    <div align="center">
                        <?=BeginNote('align="center" name="'.htmlspecialcharsbx($optionCode).'_'.$optionsSiteID.'"');?>
                        <?=$arOption['TITLE'] ? $arOption['TITLE'] : $arOption['NOTE'];?>
                        <?=EndNote();?>
                    </div>
                </div>
                <?php
            } else {
                $optionName = $arOption['TITLE'];
                $optionType = $arOption['TYPE'];
                $optionList = $arOption['LIST'];
                $optionDefault = $arOption['DEFAULT'];
                $optionVal = $arTab['OPTIONS'][$optionCode];
                $optionSize = $arOption['SIZE'];
                $optionCols = $arOption['COLS'];
                $optionRows = $arOption['ROWS'];
                $optionChecked = $optionVal == 'Y' ? 'checked' : '';
                $optionDisabled = isset($arControllerOption[$optionCode]) || array_key_exists('DISABLED', $arOption) && $arOption['DISABLED'] == 'Y' ? 'disabled' : '';
                $optionSup_text = array_key_exists('SUP', $arOption) ? $arOption['SUP'] : '';
                $optionController = isset($arControllerOption[$optionCode]) ? "title='".GetMessage('MAIN_ADMIN_SET_CONTROLLER_ALT')."'" : '';
                $style = '';
                $bHideOption = (
                    $arOption['CHECK_COUNT'] === 'Y' && count($arOption['LIST']) <= 1
                        ? true
                        : false
                );
                ?>
                <div class="item js_block <?=htmlspecialcharsbx($optionType);?> <?=(isset($arOption['WITH_HINT']) && $arOption['WITH_HINT'] == 'Y') ? 'with-hint' : '';?> <?=(isset($arOption['BIG_BLOCK']) && $arOption['BIG_BLOCK'] == 'Y') ? 'big-block' : '';?>" data-class="<?=$optionCode;?>" data-search="<?=$searchClass;?>">
                    <?if ($arOption['HIDDEN'] != 'Y' && !$bHideOption):?>
                        <div data-optioncode="<?=$optionCode;?>" <?=$style;?> class="js_block1">

                            <div class="inner_wrapper <?=$optionType == 'checkbox' ? 'checkbox' : '';?>">
                                <?=static::ShowAdminRow($optionCode, $arOption, $arTab, $arControllerOption);?>
                            </div>
                            <?if (isset($arOption['IMG']) && $arOption['IMG']):?>
                                <div class="img"><img src="<?=$arOption['IMG'];?>" alt="<?=$arOption['TITLE'];?>" title="<?=$arOption['TITLE'];?>"></div>
                            <?endif;?>
                        </div>
                    <?endif;?>

                    <?static::_showAdminSubParams($optionCode, $optionVal, $optionsSiteID, $arControllerOption, $arOption, $arTab);?>

                    <?if (isset($arOption['DEPENDENT_PARAMS']) && $arOption['DEPENDENT_PARAMS']): // dependent params?>
                        <?foreach ($arOption['DEPENDENT_PARAMS'] as $optionCodeDependentParam => $arOptionDependentParam):?>
                            <?php
                            if ($arOptionDependentParam['GROUP_BLOCK']) {
                                continue;
                            }

                            $optionCodeDependentParam = htmlspecialcharsbx($optionCodeDependentParam);

                            $searchClass = '';
                            if ($bSearchMode) {
                                if (isset($arOptionDependentParam['SEARCH_FIND']) && $arOptionDependentParam['SEARCH_FIND']) {
                                    $searchClass = 'visible_block';
                                }
                            }
                            if (!isset($arOptionDependentParam['CONDITIONAL_VALUE']) || ($arOptionDependentParam['CONDITIONAL_VALUE'] && $arTab['OPTIONS'][$optionCode] == $arOptionDependentParam['CONDITIONAL_VALUE'])) {
                                $style = "style='display:block'";
                            } else {
                                $style = "style='display:none'";
                                $searchClass = '';
                            }

                            $optionValDependentParam = $arTab['OPTIONS'][$optionCodeDependentParam] ?? '';
                            $isHideDependentOption = (
                                $arOptionDependentParam['CHECK_COUNT'] === 'Y'
                                && count($arOptionDependentParam['LIST']) <= 1
                            );
                            ?>
                            <?if (!$isHideDependentOption):?>
                                <div data-optioncode="<?=$optionCodeDependentParam;?>" class="depend-block js_block1 <?=$optionCodeDependentParam;?> <?=(isset($arOptionDependentParam['TO_TOP']) && $arOptionDependentParam['TO_TOP']) ? 'to_top' : '';?>  <?=$arOptionDependentParam['TYPE'];?> <?=(isset($arOptionDependentParam['ONE_BLOCK']) && $arOptionDependentParam['ONE_BLOCK'] == 'Y') ? 'ones' : '';?>" <?=(isset($arOptionDependentParam['CONDITIONAL_VALUE']) && $arOptionDependentParam['CONDITIONAL_VALUE']) ? "data-show='".$arOptionDependentParam['CONDITIONAL_VALUE']."'" : '';?> data-class="<?=$optionCodeDependentParam;?>" data-search="<?=$searchClass;?>" data-parent='<?=$optionCode.'_'.$arTab['SITE_ID'];?>' <?=$style;?>>
                                    <div class="inner_wrapper <?=$arOptionDependentParam['TYPE'] == 'checkbox' ? 'checkbox' : '';?>">
                                        <?=static::ShowAdminRow($optionCodeDependentParam, $arOptionDependentParam, $arTab, $arControllerOption);?>
                                    </div>
                                </div>
                            <?endif;?>
                            <?static::_showAdminSubParams($optionCodeDependentParam, $optionValDependentParam, $optionsSiteID, $arControllerOption, $arOptionDependentParam, $arTab, $optionCode.'_'.$arTab['SITE_ID'], $arOptionDependentParam['CONDITIONAL_VALUE'], $arTab['OPTIONS'][$optionCode]);?>
                        <?endforeach;?>
                        <?unset($optionCodeDependentParam, $arOptionDependentParam);?>
                    <?endif;?>
                </div>
                <?php
            }
        }
    }

    public static function ShowAdminRow($optionCode, $arOption, $arTab, $arControllerOption, $btable = false)
    {
        static $arUserGroups;
        static $arIblockProps;
        static $arCurrencies;
        static $arSites;
        static $arPricesType;
        static $arStores;
        static $arSearchBlogs;
        static $arSearchForum;
        static $arAgreement;

        $optionName = $arOption['TITLE'];
        $optionType = htmlspecialcharsbx($arOption['TYPE']);
        $optionList = $arOption['LIST'];
        $optionDefault = $arOption['DEFAULT'];
        $optionVal = $arTab['OPTIONS'][$optionCode];
        $optionSize = $arOption['SIZE'];
        $optionCols = $arOption['COLS'];
        $optionRows = $arOption['ROWS'];
        $optionChecked = $optionVal == 'Y' ? 'checked' : '';
        $optionDisabled = isset($arControllerOption[$optionCode]) || array_key_exists('DISABLED', (array) $arOption) && $arOption['DISABLED'] == 'Y' ? 'disabled' : '';
        $optionSup_text = array_key_exists('SUP', (array) $arOption) ? $arOption['SUP'] : '';
        $optionController = isset($arControllerOption[$optionCode]) ? "title='".GetMessage('MAIN_ADMIN_SET_CONTROLLER_ALT')."'" : '';
        $optionsSiteID = htmlspecialcharsbx($arTab['SITE_ID']);
        $isArrayItem = strpos($optionCode, '_array_') !== false;
        ?>

        <?if ($optionType == 'dynamic_iblock'):?>
            <?if (Loader::IncludeModule('iblock')):?>
                <div colspan="2">
                    <div class="title"  align="center"><b><?=$optionName;?></b></div>
                    <?php
                    $arIblocks = [];
                    $arSort = [
                        'SORT' => 'ASC',
                        'ID' => 'ASC',
                    ];
                    $arFilter = [
                        'ACTIVE' => 'Y',
                        'SITE_ID' => $optionsSiteID,
                        'TYPE' => 'aspro_premier_form',
                    ];
                    $rsItems = CIBlock::GetList($arSort, $arFilter);
                    while ($arItem = $rsItems->Fetch()) {
                        if ($arItem['CODE'] != 'aspro_premier_example' && $arItem['CODE'] != 'aspro_premier_order_page') {
                            $arItem['THEME_VALUE'] = Option::get(Solution::moduleID, htmlspecialcharsbx($optionCode).'_'.htmlspecialcharsbx(strtoupper($arItem['CODE'])), '', $optionsSiteID);
                            $arIblocks[] = $arItem;
                        }
                    }
                    unset($arItem);
                    if ($arIblocks) {
                        ?>
                        <table width="100%">
                            <?foreach ($arIblocks as $arIblock):?>
                                <tr>
                                    <td class="adm-detail-content-cell-l" width="50%">
                                        <?=GetMessage('SUCCESS_SEND_FORM', ['#IBLOCK_CODE#' => $arIblock['NAME']]);?>
                                    </td>
                                    <td class="adm-detail-content-cell-r" width="50%">
                                        <input type="text" <?=(isset($arOption['PARAMS']) && isset($arOption['PARAMS']['WIDTH'])) ? 'style="width:'.$arOption['PARAMS']['WIDTH'].'"' : '';?> <?=$optionController;?> size="<?=$optionSize;?>" maxlength="255" value="<?=htmlspecialcharsbx($arIblock['THEME_VALUE']);?>" name="<?=htmlspecialcharsbx($optionCode).'_'.htmlspecialcharsbx($arIblock['CODE']).'_'.$optionsSiteID;?>" <?=$optionDisabled;?>>
                                    </td>
                                </tr>
                            <?endforeach;?>
                            <?unset($arIblock);?>
                        </table>
                        <?php
                    }
                    ?>
                </div>
            <?endif;?>
        <?elseif ($optionType == 'note'):?>
            <?php
            if ($optionCode == 'GOALS_NOTE') {
                $FORMS_GOALS_LIST = '';
                if (Loader::includeModule('form')) {
                    if ($optionsSiteID) {
                        if ($arForms = SolutionCache::CForm_GetList($by = ['by' => 's_id', 'CACHE' => ['TAG' => 'forms']], $order = 'asc', ['SITE' => $optionsSiteID, 'SITE_EXACT_MATCH' => 'Y'], $is_filtered)) {
                            foreach ($arForms as $arForm) {
                                $FORMS_GOALS_LIST .= $arForm['NAME'].' - <i>goal_webform_success_'.$arForm['ID'].'</i><br />';
                            }
                            unset($arForm);
                        }
                    }
                }
                $arOption['NOTE'] = str_replace('#FORMS_GOALS_LIST#', $FORMS_GOALS_LIST, $arOption['NOTE']);
            }
            ?>
            <?if (!$btable):?>
                <div colspan="2" align="center">
            <?else:?>
                <td colspan="2" align="center">
            <?endif;?>
                <?=BeginNote('align="center"');?>
                    <?=$arOption['TITLE'] ? $arOption['TITLE'] : $arOption['NOTE'];?>
                <?=EndNote();?>
            <?if (!$btable):?>
                </div>
            <?else:?>
                </td>
            <?endif;?>
        <?else:?>
            <?if ($optionCode === 'VK_API_CLIENT_ID'):?>
                <?php
                $bShowAdminMessage = false;
                $adminMessage = '';

                $tokenData = Option::get(static::moduleID, '_VK_API_TOKEN_DATA', '{}', $arTab['SITE_ID']);
                if ($tokenData) {
                    $tokenData = Json::decode($tokenData);
                    $bShowAdminMessage = !empty($tokenData) && $tokenData['access_token'];
                    $adminMessage = str_replace('#ID#', $tokenData['client_id'], $arOption['IFRAME']['SUCCESS_MESSAGE']);
                }

                $admMessageClass = 'adm-info-message adm-info-message--conditional';
                if (!$bShowAdminMessage) {
                    $admMessageClass .= ' aspro-admin-hidden';
                }
                ?>
                <div class="<?=$admMessageClass;?>" data-message="<?=$arOption['IFRAME']['SUCCESS_MESSAGE'];?>">
                    <?=$adminMessage;?>
                </div>
            <?endif;?>

            <?if (!$isArrayItem):?>
                <?if (!isset($arOption['HIDE_TITLE_ADMIN']) || $arOption['HIDE_TITLE_ADMIN'] != 'Y'):?>
                    <?if (!$btable):?>
                        <div class="title_wrapper<?=in_array($optionType, ['multiselectbox', 'textarea', 'statictext', 'statichtml']) ? 'adm-detail-valign-top' : '';?>">
                    <?else:?>
                        <td class="adm-detail-content-cell-l <?=in_array($optionType, ['multiselectbox', 'textarea', 'statictext', 'statichtml']) ? 'adm-detail-valign-top' : '';?>" width="50%">
                    <?endif;?>
                        <div class="subtitle <?=$optionType == 'link' ? 'link' : '';?>" <?=$arOption['TAB'] ? 'data-tab="'.$arOption['TAB'].'"' : '';?>>
                            <?if ($optionType == 'checkbox'):?>
                                <label for="<?=htmlspecialcharsbx($optionCode).'_'.$optionsSiteID;?>"><?=$optionName;?></label>
                            <?else:?>
                                <?if ($optionCode == 'PAGE_CONTACTS'):?>
                                    <?$optionName = Loc::getMessage('BLOCK_VIEW_TITLE');?>
                                <?endif;?>
                                <?=$optionName.($optionCode == 'BASE_COLOR_CUSTOM' || $optionCode == 'MORE_COLOR_CUSTOM' ? ' #' : '');?>
                            <?endif;?>
                            <?if (strlen($optionSup_text)):?>
                                <span class="required"><sup><?=$optionSup_text;?></sup></span>
                            <?endif;?>

                            <?if ($arOption['ADDITIONAL_OPTIONS'] && is_array($arOption['ADDITIONAL_OPTIONS'])):?>
                                <div class="additional-options">
                                    <?foreach ($arOption['ADDITIONAL_OPTIONS'] as $subOptionKey => $subOption):?>
                                        <div class="sub-item inner_wrapper <?=$subOption['TYPE'] === 'checkbox' ? 'checkbox' : '';?>">
                                            <?=static::ShowAdminRow($subOptionKey.'_'.$arControllerOption, $subOption, $arTab, []);?>
                                        </div>
                                    <?endforeach;?>
                                    <?unset($subOptionKey, $subOption);?>
                                </div>
                            <?endif;?>
                        </div>
                    <?if (!$btable):?>
                        </div>
                    <?else:?>
                        </td>
                    <?endif;?>
                <?endif;?>
            <?endif;?>

            <?if (!$btable):?>
                <div class="value_wrapper">
            <?else:?>
                <td<?=!$isArrayItem ? ' width="50%" ' : '';?>>
            <?endif;?>

                <?php
                if ($optionCode == 'BLOG_PAGE') {
                    $optionList = Solution::getActualParamsValue($arTab, $arOption, '/components/bitrix/news/blog');
                } elseif ($optionCode == 'NEWS_PAGE') {
                    $optionList = Solution::getActualParamsValue($arTab, $arOption, '/components/bitrix/news/news');
                } elseif ($optionCode == 'PROJECTS_PAGE') {
                    $optionList = Solution::getActualParamsValue($arTab, $arOption, '/components/bitrix/news/projects');
                } elseif ($optionCode == 'STAFF_PAGE') {
                    $optionList = Solution::getActualParamsValue($arTab, $arOption, '/components/bitrix/news/staff');
                } elseif ($optionCode == 'PARTNERS_PAGE') {
                    $optionList = Solution::getActualParamsValue($arTab, $arOption, '/components/bitrix/news/partners');
                } elseif ($optionCode == 'PARTNERS_PAGE_DETAIL') {
                    $optionList = Solution::getActualParamsValue($arTab, $arOption, '/components/bitrix/news/partners', 'ELEMENT');
                } elseif ($optionCode == 'CATALOG_PAGE_DETAIL') {
                    $optionList = Solution::getActualParamsValue($arTab, $arOption, '/components/bitrix/catalog/main', 'ELEMENT');
                } elseif ($optionCode == 'USE_FAST_VIEW_PAGE_DETAIL') {
                    $optionList = Solution::getActualParamsValue($arTab, $arOption, '/components/bitrix/catalog/main', 'FAST_VIEW_ELEMENT');
                } elseif ($optionCode == 'VACANCY_PAGE') {
                    $optionList = Solution::getActualParamsValue($arTab, $arOption, '/components/bitrix/news/vacancy');
                } elseif ($optionCode == 'LICENSES_PAGE') {
                    $optionList = Solution::getActualParamsValue($arTab, $arOption, '/components/bitrix/news/licenses');
                } elseif ($optionCode == 'DOCUMENTS_PAGE') {
                    $optionList = Solution::getActualParamsValue($arTab, $arOption, '/components/bitrix/news/docs');
                } elseif ($optionCode == 'PAY_SYSTEM') {
                    // aspro.invoicebox
                    $optionList['ASPRO_INVOICEBOX']['TITLE'] = Loc::getMessage('PAY_SYSTEM_ASPRO_INVOICEBOX');

                    // webfly.sbrf
                    $optionList['WEBFLY_SBRF']['TITLE'] = Loc::getMessage('PAY_SYSTEM_WEBFLY_SBRF');
                    if (!Loader::includeModule('webfly.sbrf')) {
                        $optionList['WEBFLY_SBRF']['DISABLED'] = 'Y';
                        $optionList['WEBFLY_SBRF']['TITLE'] .= Loc::getMessage('NOT_INSTALLED', ['#MODULE_NAME#' => 'webfly.sbrf']);
                    }

                    // rover.tinkoff
                    $optionList['ROVER_TINKOFF']['TITLE'] = Loc::getMessage('PAY_SYSTEM_ROVER_TINKOFF');
                    if (!Loader::includeModule('rover.tinkoff')) {
                        $optionList['ROVER_TINKOFF']['DISABLED'] = 'Y';
                        $optionList['ROVER_TINKOFF']['TITLE'] .= Loc::getMessage('NOT_INSTALLED', ['#MODULE_NAME#' => 'rover.tinkoff']);
                    }
                }
                ?>

                <?if ($optionType == 'checkbox'):?>
                    <input type="checkbox" <?=(isset($arOption['DEPENDENT_PARAMS']) && $arOption['DEPENDENT_PARAMS']) ? "class='depend-check'" : '';?> <?=$optionController;?> id="<?=htmlspecialcharsbx($optionCode).'_'.$optionsSiteID;?>" name="<?=htmlspecialcharsbx($optionCode).'_'.$optionsSiteID;?>" value="Y" <?=$optionChecked;?> <?=$optionDisabled;?> <?=strlen($optionDefault) ? $optionDefault : '';?>>
                <?elseif ($optionType == 'text' || $optionType == 'password'):?>
                    <?if (isset($arOption['PICKER']) && $arOption['PICKER'] == 'Y'):?>
                        <?php
                        $defaultCode = 0;
                        $customColor = str_replace('#', '', strlen($optionVal) ? $optionVal : Solution::$arParametrsList[$defaultCode]['OPTIONS'][$arOption['PARENT_PROP'].'_GROUP']['ITEMS'][$arOption['PARENT_PROP']]['LIST'][Solution::$arParametrsList[$defaultCode]['OPTIONS'][$arOption['PARENT_PROP'].'_GROUP']['ITEMS'][$arOption['PARENT_PROP']]['DEFAULT']]['COLOR']);
                        $customColor = htmlspecialcharsbx($customColor);
                        ?>
                        <div class="custom_block picker">
                            <div class="options">
                                <div class="base_color base_color_custom <?=$arTab['OPTIONS'][$arOption['PARENT_PROP']] == 'CUSTOM' ? 'current' : '';?>" data-name="<?=htmlspecialcharsbx($optionCode).'_'.$optionsSiteID;?>" data-value="CUSTOM" data-color="#<?=$customColor;?>">
                                    <span class="animation-all click_block" data-option-id="<?=$arOption['PARENT_PROP'].'_'.$optionsSiteID;?>" data-option-value="CUSTOM" <?=$arTab['OPTIONS'][$arOption['PARENT_PROP']] == 'CUSTOM' ? "style='border-color:#".$customColor."'" : '';?>><span class="vals">#<?=$arTab['OPTIONS'][$arOption['PARENT_PROP']] == 'CUSTOM' ? $customColor : '';?></span><span class="bg" data-color="<?=$customColor;?>" style="background-color: #<?=$customColor;?>;"></span></span>
                                    <input type="hidden" id="<?=htmlspecialcharsbx($optionCode).'_'.$optionsSiteID;?>" name="<?=htmlspecialcharsbx($optionCode).'_'.$optionsSiteID;?>" value="<?=$customColor;?>" />
                                </div>
                            </div>
                        </div>
                    <?elseif (strpos($optionCode, 'HEADER_PHONES_array_PHONE_ICON') !== false):?>
                        <div class="iconset_value" data-code="header_phones" title="<?=htmlspecialcharsbx($arOption['TITLE']);?>"><div class="iconset_value_wrap"><?=\Aspro\Premier\Iconset::showIcon($optionVal);?></div><input type="hidden" value="<?=htmlspecialcharsbx($optionVal);?>" name="<?=htmlspecialcharsbx($optionCode).'_'.$optionsSiteID;?>"></div>
                    <?elseif ($optionCode === 'PRIORITY_SECTION_DESCRIPTION_SOURCE'):?>
                        <?php
                        $arPriority = explode(',', $optionVal);

                        if (!in_array('SMARTSEO', $arPriority)) {
                            $arPriority[] = 'SMARTSEO';
                        }
                        if (!in_array('SOTBIT_SEOMETA', $arPriority)) {
                            $arPriority[] = 'SOTBIT_SEOMETA';
                        }
                        if (!in_array('IBLOCK', $arPriority)) {
                            $arPriority[] = 'IBLOCK';
                        }
                        ?>
                        <div class="item array js_block" data-class="<?=$optionCode;?>" data-search="">
                            <div>
                                <div class="aspro-admin-item">
                                    <?foreach ($arPriority as $i => $priorityCode):?>
                                        <?php
                                        $bDisabled = false;
                                        $subtitle = Loc::getMessage('PRIORITY_SECTION_DESCRIPTION_SOURCE_'.$priorityCode);
                                        if ($priorityCode === 'SOTBIT_SEOMETA') {
                                            if (!IsModuleInstalled('sotbit.seometa')) {
                                                $bDisabled = true;
                                                $subtitle .= ' '.Loc::getMessage('NOT_INSTALLED', ['#MODULE_NAME#' => 'sotbit.seometa']);
                                            }
                                        }
                                        if ($priorityCode === 'SMARTSEO') {
                                            if (!Solution::isSmartSeoInstalled()) {
                                                $bDisabled = true;
                                                $subtitle .= ' '.Loc::getMessage('NOT_INSTALLED', ['#MODULE_NAME#' => 'aspro.smartseo']);
                                            }
                                        }
                                        ?>
                                        <div class="wrapper <?=$bDisabled ? 'disabled' : '';?>">
                                            <div class="inner_wrapper">
                                                <div class="inner">
                                                    <div class="title_wrapper"><div class="subtitle"><?=$subtitle;?></div></div>
                                                </div>
                                                <div class="drag" title="<?=Loc::getMessage('TRANSFORM_ITEM');?>"></div>
                                                <input type="hidden" value="<?=htmlspecialcharsbx($priorityCode);?>" name="<?=htmlspecialcharsbx($optionCode).'_'.$optionsSiteID.'[]';?>" />
                                            </div>
                                        </div>
                                    <?endforeach;?>
                                    <?unset($i, $priorityCode);?>
                                </div>
                            </div>
                        </div>
                    <?elseif ($optionCode === 'PHONE_CITIES'):?>
                        <input type="hidden" value="<?=htmlspecialcharsbx($optionVal);?>" name="<?=htmlspecialcharsbx($optionCode).'_'.$optionsSiteID;?>">
                        <div class="countryphoneset" data-url="<?=$arOption['TYPE_SELECT']['SRC'];?>"></div>
                    <?elseif ($optionCode === 'PHONE_CITIES_FAVORITE'):?>
                        <input type="hidden" value="<?=htmlspecialcharsbx($optionVal);?>" name="<?=htmlspecialcharsbx($optionCode).'_'.$optionsSiteID;?>">
                    <?else:?>
                        <input type="<?=$optionType;?>" <?=(isset($arOption['PARAMS']) && isset($arOption['PARAMS']['WIDTH'])) ? 'style="width:'.$arOption['PARAMS']['WIDTH'].'"' : '';?> <?=$optionController;?> <?=$arOption['PLACEHOLDER'] ? "placeholder='".$arOption['PLACEHOLDER']."'" : '';?> size="<?=$optionSize;?>" maxlength="255" value="<?=htmlspecialcharsbx($optionVal);?>" name="<?=htmlspecialcharsbx($optionCode).'_'.$optionsSiteID;?>" <?=$optionDisabled;?> <?=$optionCode == 'password' ? "autocomplete='off'" : '';?>>
                    <?endif;?>

                    <?if ($optionCode === 'VK_API_CLIENT_ID'):?>
                        <button type="button" class="adm-btn adm-btn--popup adm-btn--vk-auth" data-site-id="<?=$arTab['SITE_ID'];?>" title="<?=$arOption['IFRAME']['BUTTON_TITLE'];?>">
                            <span class="adm-btn__title"><?=$arOption['IFRAME']['BUTTON_TITLE'];?></span>
                        </button>
                    <?endif;?>
                <?elseif ($optionType == 'selectbox'):?>
                    <?php
                    if (isset($arOption['TYPE_SELECT'])) {
                        if ($arOption['TYPE_SELECT'] == 'IBLOCK') {
                            $bIBlocks = isset(SolutionCache::$arIBlocks[$optionsSiteID]) && SolutionCache::$arIBlocks[$optionsSiteID];
                        } elseif ($arOption['TYPE_SELECT'] == 'GROUP') {
                            if ($arUserGroups === null) {
                                $DefaultGroupID = 0;
                                $rsGroups = \CGroup::GetList($by = 'id', $order = 'asc', ['ACTIVE' => 'Y']);
                                while ($arItem = $rsGroups->Fetch()) {
                                    $arUserGroups[$arItem['ID']] = $arItem['NAME'];
                                    if ($arItem['ANONYMOUS'] == 'Y') {
                                        $DefaultGroupID = $arItem['ID'];
                                    }
                                }
                                unset($arItem);
                            }
                            $optionList = $arUserGroups;
                        } elseif ($arOption['TYPE_SELECT'] == 'IBLOCK_PROPS') {
                            if (Loader::includeModule('iblock')) {
                                if ($arIblockProps === null && $arOption['PROPS_SETTING']) {
                                    $arFilter = [];
                                    if ($iblockID = Option::get(Solution::moduleID, $arOption['PROPS_SETTING']['IBLOCK_ID_OPTION'], '', $optionsSiteID)) {
                                        $arFilter['IBLOCK_ID'] = $iblockID;
                                    } elseif ($arOption['PROPS_SETTING']['IBLOCK_CODE']) {
                                        $arFilter['IBLOCK_CODE'] = $arOption['PROPS_SETTING']['IBLOCK_CODE'];
                                    }

                                    $rsProps = \CIBlockProperty::GetList(
                                        ['SORT' => 'ASC', 'NAME' => 'ASC'],
                                        $arFilter,
                                    );
                                    while ($arProp = $rsProps->GetNext()) {
                                        $arIblockProps[$arProp['ID']] = "[{$arProp['ID']}] {$arProp['NAME']} ({$arProp['CODE']})";
                                    }
                                    unset($arProp);
                                }
                            }
                            $optionList = $arIblockProps;
                        } elseif ($arOption['TYPE_SELECT'] == 'CURRENCIES') {
                            if (Loader::includeModule('currency')) {
                                if ($arCurrencies === null) {
                                    $currencyIterator = \CCurrency::GetList(
                                        $by = 'sort',
                                        $order = 'asc',
                                        'ru'
                                    );
                                    while ($currency = $currencyIterator->Fetch()) {
                                        $arCurrencies[$currency['CURRENCY']] = '['.$currency['CURRENCY'].'] '.$currency['FULL_NAME'];
                                    }
                                    unset($currency);
                                }
                            }
                            $optionList = $arCurrencies;
                        } elseif($arOption['TYPE_SELECT'] == 'AGREEMENT') {
                            if ($arAgreement === null) {
                                $agreementList = \Bitrix\Main\UserConsent\Agreement::getActiveList();
                                foreach ($agreementList as $id => $agreeName) {
                                    $arAgreement[$id] = "[$id] $agreeName";
                                }
                                unset($id, $agreeName);
                            }

                            $optionList = $arAgreement;

                            if (isset($arOption['ADD_DEFAULT']) && $arOption['ADD_DEFAULT'] === 'Y') {
                                $optionList['DEFAULT'] = Loc::getMessage("AGREEMENT_DEFAULT");
                            } else {
                                $optionList['0'] = Loc::getMessage("AGREEMENT_NO_CHOOSE");
                            }

                            ksort($optionList, SORT_NUMERIC);
                        }
                    }
                    if (!is_array($optionList)) {
                        $optionList = (array) $optionList;
                    }
                    $arr_keys = array_keys($optionList);
                    ?>
                    <?if (isset($arOption['TYPE_EXT']) && $arOption['TYPE_EXT'] == 'colorpicker'):?>
                        <div class="bases_block">
                            <input type="hidden" id="<?=htmlspecialcharsbx($optionCode);?>" name="<?=htmlspecialcharsbx($optionCode).'_'.$optionsSiteID;?>" value="<?=htmlspecialcharsbx($optionVal);?>" />
                            <?foreach ($arOption['LIST'] as $colorCode => $arColor):?>
                                <?if ($colorCode !== 'CUSTOM'):?>
                                    <div class="base_color <?=$colorCode == $optionVal ? 'current' : '';?>" data-value="<?=htmlspecialcharsbx($colorCode);?>" data-color="<?=htmlspecialcharsbx($arColor['COLOR']);?>">
                                        <span class="animation-all click_block status-block"  data-option-id="<?=htmlspecialcharsbx($optionCode);?>" data-option-value="<?=htmlspecialcharsbx($colorCode);?>" title="<?=htmlspecialcharsbx($arColor['TITLE']);?>"><span style="background-color: <?=htmlspecialcharsbx($arColor['COLOR']);?>;"></span></span>
                                    </div>
                                <?endif;?>
                            <?endforeach;?>
                            <?unset($colorCode, $arColor);?>
                        </div>
                    <?elseif ((isset($arOption['IS_ROW']) && $arOption['IS_ROW'] == 'Y') || (isset($arOption['SHOW_IMG']) && $arOption['SHOW_IMG'] == 'Y')):?>
                        <?if ($arOption['HIDDEN'] != 'Y'):?>
                            <div class="block_with_img <?=isset($arOption['ROWS']) && $arOption['ROWS'] == 'Y' ? 'in_row' : '';?>">
                                <input type="hidden" id="<?=htmlspecialcharsbx($optionCode);?>" name="<?=htmlspecialcharsbx($optionCode).'_'.$optionsSiteID;?>" value="<?=htmlspecialcharsbx($optionVal);?>" />
                                <div class="rows flexbox">
                                    <?foreach ($arOption['LIST'] as $code => $arValue):?>
                                        <?php
                                        if ($arValue['TITLE'] == 'list_elements_custom' || $arValue['TITLE'] == 'element_custom') {
                                            $arValue['TITLE'] = 'custom';
                                        }
                                        ?>
                                        <div>
                                            <div class="link-item animation-boxs block status-block <?=$code == $optionVal ? 'current' : '';?>" <?=$code == $optionVal ? 'data-current="Y"' : '';?> data-value="<?=htmlspecialcharsbx($code);?>" data-site="<?=$optionsSiteID;?>">
                                                <span class="title"><?=htmlspecialcharsbx($arValue['TITLE']);?></span>
                                                <?if ($arValue['IMG']):?>
                                                    <span><img src="<?=htmlspecialcharsbx($arValue['IMG']);?>" alt="<?=htmlspecialcharsbx($arValue['TITLE']);?>" title="<?=htmlspecialcharsbx($arValue['TITLE']);?>" class="<?=$arValue['COLORED_IMG'] ? 'colored_theme_bg' : '';?>" /></span>
                                                    <?if (isset($arValue['ADDITIONAL_OPTIONS']) && $arValue['ADDITIONAL_OPTIONS']):?>
                                                        <div class="subs flex-column">
                                                            <?foreach ($arValue['ADDITIONAL_OPTIONS'] as $key => $arSubOption):?>
                                                                <?php
                                                                $codeTmp = (strpos($optionCode, '_TEMPLATE') !== false ? str_replace('_TEMPLATE', '_', $optionCode).$key.'_'.$code : $key.'_'.$code);

                                                                if (isset($arSubOption['DEPENDS_ON'])
                                                                    && isset($arTab['OPTIONS'][$arSubOption['DEPENDS_ON'].'_'.$code])
                                                                    && $arTab['OPTIONS'][$arSubOption['DEPENDS_ON'].'_'.$code] !== 'Y'
                                                                ) {
                                                                    continue;
                                                                }
                                                                ?>
                                                                <div class="sub-item inner_wrapper <?=$arSubOption['TYPE'] === 'checkbox' ? 'checkbox' : '';?>">
                                                                    <?=static::ShowAdminRow($codeTmp, $arSubOption, $arTab, []);?>
                                                                </div>
                                                            <?endforeach;?>
                                                            <?unset($key, $arSubOption);?>
                                                        </div>
                                                    <?endif;?>

                                                    <?if (isset($arValue['TOGGLE_OPTIONS']) && $arValue['TOGGLE_OPTIONS']):?>
                                                        <div class="subs flex-column">
                                                            <?foreach ($arValue['TOGGLE_OPTIONS']['OPTIONS'] as $key => $arSubOption):?>
                                                                <div class="sub-item inner_wrapper <?=$arSubOption['TYPE'] === 'checkbox' ? 'checkbox' : '';?>">
                                                                    <?$codeTmp = (strpos($optionCode, '_TEMPLATE') !== false ? str_replace('_TEMPLATE', '_', $optionCode).$key.'_'.$code : $key.'_'.$code);?>
                                                                    <?=static::ShowAdminRow($codeTmp, $arSubOption, $arTab, $code);?>
                                                                </div>
                                                            <?endforeach;?>
                                                            <?unset($key, $arSubOption);?>
                                                        </div>
                                                    <?endif;?>
                                                <?endif;?>
                                            </div>
                                        </div>
                                    <?endforeach;?>
                                    <?unset($code, $arValue);?>
                                </div>
                            </div>
                        <?endif;?>
                    <?else:?>
                        <select <?=(isset($arOption['DEPENDENT_PARAMS']) && $arOption['DEPENDENT_PARAMS']) ? "class='depend-check'" : '';?> data-site="<?=$optionsSiteID;?>" name="<?=htmlspecialcharsbx($optionCode).'_'.$optionsSiteID;?>" <?=$optionController;?> <?=$optionDisabled;?>>
                            <?php
                            if ($bIBlocks) {
                                if (SolutionCache::$arIBlocks[$optionsSiteID]) {
                                    foreach (SolutionCache::$arIBlocks[$optionsSiteID] as $iblockTypeId => $arIblockCodes) {
                                        ?>
                                        <optgroup label="<?=$iblockTypeId;?>"><?php
                                            foreach ($arIblockCodes as $iblockCode => $iblocksIDs) {
                                                if ($iblocksIDs) {
                                                    foreach ($iblocksIDs as $iblockId) {
                                                        $selected = ($optionVal ? $optionVal == $iblockId : isset($arOption['DEFAULT_CODE']) && $iblockCode === $arOption['DEFAULT_CODE']) ? 'selected' : '';
                                                        ?>
                                                        <option value="<?=$iblockId;?>" <?=$selected;?>>
                                                            <?='['.SolutionCache::$arIBlocksInfo[$iblockId]['ID'].'] '.htmlspecialcharsbx(SolutionCache::$arIBlocksInfo[$iblockId]['NAME']);?>
                                                        </option>
                                                        <?php
                                                    }
                                                    unset($iblockId);
                                                }
                                            }
                                            unset($iblockCode, $iblocksIDs);
                                        ?>
                                        </optgroup>
                                        <?php
                                    }
                                    unset($iblockTypeId, $arIblockCodes);
                                }
                            } elseif ($optionCode == 'GRUPPER_PROPS') {
                                foreach ($optionList as $key => $arValue) {
                                    $selected = '';
                                    if ($optionVal && $optionVal == $key) {
                                        $selected = 'selected';
                                    }
                                    ?>
                                    <option value="<?=htmlspecialcharsbx($key);?>" <?=$selected;?> <?=isset($arValue['DISABLED']) ? 'disabled' : '';?>><?=htmlspecialcharsbx($arValue['TITLE']);?></option>
                                    <?php
                                }
                                unset($key, $arValue);
                            } else {
                                if (is_array($arOption['GROUPPED_LIST'])) {
                                    foreach ($arOption['GROUPPED_LIST'] as $arGrouppedList) {
                                        if (is_array($arGrouppedList)) {
                                            $optionList = $arGrouppedList['LIST'];
                                            if (is_array($optionList)) {
                                                $arr_keys = array_keys($optionList);

                                                if (strlen($arGrouppedList['TITLE'])) {
                                                    ?>
                                                    <optgroup label="<?=htmlspecialcharsbx($arGrouppedList['TITLE']);?>">
                                                    <?php
                                                }

                                                for ($j = 0, $c = count($arr_keys); $j < $c; ++$j) {
                                                    ?>
                                                    <option value="<?=htmlspecialcharsbx($arr_keys[$j]);?>" <?=$optionVal == $arr_keys[$j] ? 'selected' : '';?> <?=isset($optionList[$arr_keys[$j]]['DISABLED']) ? 'disabled' : '';?>>
                                                        <?=htmlspecialcharsbx(is_array($optionList[$arr_keys[$j]]) ? $optionList[$arr_keys[$j]]['TITLE'] : $optionList[$arr_keys[$j]]);?>
                                                    </option>
                                                    <?php
                                                }

                                                if (strlen($arGrouppedList['TITLE'])) {
                                                    ?>
                                                    </optgroup>
                                                    <?php
                                                }
                                            }
                                        }
                                    }
                                    unset($arGrouppedList);
                                } else {
                                    for ($j = 0, $c = count($arr_keys); $j < $c; ++$j) {
                                        ?><option value="<?=htmlspecialcharsbx($arr_keys[$j]);?>" <?=$optionVal == $arr_keys[$j] ? 'selected' : '';?> <?=isset($optionList[$arr_keys[$j]]['DISABLED']) ? 'disabled' : '';?>>
                                            <?=htmlspecialcharsbx(is_array($optionList[$arr_keys[$j]]) ? $optionList[$arr_keys[$j]]['TITLE'] : $optionList[$arr_keys[$j]]);?>
                                        </option><?php
                                    }
                                }
                            }
                        ?>
                        </select>
                    <?endif;?>
                <?elseif ($optionType == 'multiselectbox'):?>
                    <?php
                    $textNote = '';

                    if (isset($arOption['TYPE_SELECT'])) {
                        if ($arOption['TYPE_SELECT'] == 'IBLOCK') {
                            $bIBlocks = isset(SolutionCache::$arIBlocks[$optionsSiteID]) && SolutionCache::$arIBlocks[$optionsSiteID];
                        } elseif ($arOption['TYPE_SELECT'] == 'GROUP') {
                            if ($arUserGroups === null) {
                                $DefaultGroupID = 0;
                                $rsGroups = \CGroup::GetList($by = 'id', $order = 'asc', ['ACTIVE' => 'Y']);
                                while ($arItem = $rsGroups->Fetch()) {
                                    $arUserGroups[$arItem['ID']] = $arItem['NAME'];
                                    if ($arItem['ANONYMOUS'] == 'Y') {
                                        $DefaultGroupID = $arItem['ID'];
                                    }
                                }
                                unset($arItem);
                            }
                            $optionList = $arUserGroups;
                        } elseif ($arOption['TYPE_SELECT'] == 'SITE') {
                            if ($arSites === null) {
                                $rsSites = \CSite::GetList($by = 'sort', $order = 'desc', ['ACTIVE' => 'Y']);

                                while ($arItem = $rsSites->Fetch()) {
                                    $arSites[$arItem['ID']] = $arItem['NAME'];
                                }
                                unset($arItem);
                            }
                            $optionList = $arSites;
                        } elseif ($arOption['TYPE_SELECT'] == 'PRICES_TYPE') {
                            if (Loader::includeModule('catalog')) {
                                if ($arPricesType === null) {
                                    $arPricesType = \CCatalogIBlockParameters::getPriceTypesList();
                                }
                            }
                            $optionList = $arPricesType;
                            if (!$arPricesType) {
                                $textNote = GetMessage('NEED_ADD_PRICES_TYPE');
                            }
                        } elseif ($arOption['TYPE_SELECT'] == 'STORES') {
                            if (Loader::includeModule('catalog')) {
                                if ($arStores === null) {
                                    $storeIterator = \CCatalogStore::GetList(
                                        ['SORT' => 'ASC'],
                                        ['ISSUING_CENTER' => 'Y'],
                                        false,
                                        false,
                                        ['ID', 'TITLE']
                                    );
                                    while ($store = $storeIterator->GetNext()) {
                                        $arStores[$store['ID']] = '['.$store['ID'].'] '.$store['TITLE'];
                                    }
                                    unset($store);
                                }
                            }
                            $optionList = $arStores;
                            if (!$arStores) {
                                $textNote = GetMessage('NEED_ADD_STORES');
                            }
                        } elseif ($arOption['TYPE_SELECT'] == 'IBLOCK_PROPS') {
                            if (Loader::includeModule('iblock')) {
                                if ($arOption['PROPS_SETTING']) {
                                    $arFilter = [];
                                    if ($iblockID = Option::get(Solution::moduleID, $arOption['PROPS_SETTING']['IBLOCK_ID_OPTION'], '', $optionsSiteID)) {
                                        $arFilter['IBLOCK_ID'] = $iblockID;
                                    } elseif ($arOption['PROPS_SETTING']['IBLOCK_CODE']) {
                                        $arFilter['IBLOCK_CODE'] = $arOption['PROPS_SETTING']['IBLOCK_CODE'];
                                    }
                                    if ($arOption['PROPS_SETTING']['FILTER']) {
                                        $arFilter = array_merge($arFilter, $arOption['PROPS_SETTING']['FILTER']);
                                    }
                                    $arIblockProps = ['' => '-'];
                                    $rsProps = \CIBlockProperty::GetList(
                                        ['SORT' => 'ASC', 'NAME' => 'ASC'],
                                        $arFilter,
                                    );
                                    while ($arProp = $rsProps->GetNext()) {
                                        if ($arOption['PROPS_SETTING']['IS_TREE']) {
                                            if (
                                                $arProp['PROPERTY_TYPE'] == 'L'
                                                || $arProp['PROPERTY_TYPE'] == 'E'
                                                || ($arProp['PROPERTY_TYPE'] == 'S' && $arProp['USER_TYPE'] == 'directory')
                                            ) {
                                                $arIblockProps[$arProp['CODE']] = Solution::setPropsValue($arProp);
                                            }
                                        } elseif ($arOption['PROPS_SETTING']['IS_SELECTION_PICTURE']) {
                                            if ($arProp['PROPERTY_TYPE'] == 'S' && $arProp['USER_TYPE'] == 'directory' && \CIBlockPriceTools::checkPropDirectory($arProp) && strlen($arProp['USER_TYPE_SETTINGS']['TABLE_NAME'])) {
                                                $arIblockProps[$arProp['CODE']] = Solution::setPropsValue($arProp);
                                            }
                                        } else {
                                            $arIblockProps[$arProp['CODE']] = Solution::setPropsValue($arProp);
                                        }
                                    }
                                    unset($arProp);
                                }
                            }
                            $optionList = $arIblockProps;
                        } elseif (
                            is_array($arOption['TYPE_SELECT'])
                            && $arOption['TYPE_SELECT']['TYPE'] == 'JS'
                            && $arOption['TYPE_SELECT']['NAME'] === 'PHONE'
                        ) {
                            ?>
                            <script>
                                loadCountriesPhones('<?=$arOption['TYPE_SELECT']['SRC'];?>').then(function(countries) {
                                    var selectOptions = selectOptions || '';

                                    if (countries && !selectOptions) {
                                        for (let i = 0; i < countries.length; ++i) {
                                            selectOptions += '<option value="' + countries[i].iso2 + '">' + countries[i].name + '</option>\n';
                                        }
                                    }

                                    $('select[name^=<?=$optionCode.'_'.$optionsSiteID;?>]').html(selectOptions);

                                    <?if ($optionVal):?>
                                        let values = '<?=$optionVal;?>';
                                        $('select[name^=<?=$optionCode.'_'.$optionsSiteID;?>] option').each(function(node) {
                                            if (values.includes(this.value)) {
                                                this.setAttribute('selected', 'selected');
                                            }
                                        });
                                    <?endif;?>
                                });
                            </script>
                            <?php
                        }
                    }

                    if (!is_array($optionList)) {
                        $optionList = (array) $optionList;
                    }
                    $arr_keys = array_keys($optionList);
                    $optionValTmp = $optionVal;
                    $optionVal = explode(',', $optionVal);
                    if (!is_array($optionVal)) {
                        $optionVal = (array) $optionVal;
                    }
                    ?>
                    <?if (isset($arOption['SHOW_CHECKBOX']) && $arOption['SHOW_CHECKBOX'] == 'Y'):?>
                        <div class="props">
                            <?for ($j = 0, $c = count($arr_keys); $j < $c; ++$j):?>
                                <div class="outer_wrapper <?=in_array($arr_keys[$j], $optionVal) ? 'checked' : '';?>">
                                    <div class="inner_wrapper checkbox">
                                        <div class="title_wrapper">
                                            <div class="subtitle"><label for="<?=htmlspecialcharsbx($optionCode).'_'.$optionsSiteID.'_'.$j;?>"><?=htmlspecialcharsbx(is_array($optionList[$arr_keys[$j]]) ? $optionList[$arr_keys[$j]]['TITLE'] : $optionList[$arr_keys[$j]]);?></label></div>
                                        </div>
                                        <div class="value_wrapper">
                                            <input type="checkbox" id="<?=htmlspecialcharsbx($optionCode).'_'.$optionsSiteID.'_'.$j;?>" name="temp_<?=htmlspecialcharsbx($optionCode).'_'.$optionsSiteID;?>" value="<?=htmlspecialcharsbx($arr_keys[$j]);?>" <?=in_array($arr_keys[$j], $optionVal) ? 'checked' : '';?>><label for="<?=htmlspecialcharsbx($optionCode).'_'.$optionsSiteID.'_'.$j;?>"></label>
                                        </div>
                                    </div>
                                </div>
                            <?endfor;?>
                        </div>
                    <?endif;?>
                    <?if ($textNote):?>
                        <?=BeginNote();?>
                        <?=$textNote;?>
                        <?=EndNote();?>
                    <?else:?>
                        <select data-site="<?=$optionsSiteID;?>" size="<?=$optionSize;?>" <?=$optionController;?> <?=$optionDisabled;?> multiple name="<?=htmlspecialcharsbx($optionCode).'_'.$optionsSiteID;?>[]" >
                            <?php
                            if (
                                $optionCode === 'SEARCHTITLE_CATALOG_CATS'
                                || $optionCode === 'SEARCHTITLE_SITE_CATS'
                            ) {
                                $selected = is_array($optionVal) && $optionVal && in_array('main', $optionVal) ? 'selected' : '';
                                ?>
                                <option value="main" <?=$selected;?>><?=Loc::getMessage('SEARCHTITLE_CATS_MAIN');?></option>
                                <?php
                                if (SolutionCache::$arIBlocks[$optionsSiteID]) {
                                    foreach (SolutionCache::$arIBlocks[$optionsSiteID] as $iblockTypeId => $arIblockCodes) {
                                        $key = 'iblock_'.$iblockTypeId;
                                        $selected = is_array($optionVal) && $optionVal && in_array($key, $optionVal) ? 'selected' : '';
                                        ?>
                                        <optgroup label="[iblock] <?=$iblockTypeId;?>">
                                            <option value="<?=htmlspecialcharsbx($key);?>" <?=$selected;?>><?=Loc::getMessage('SEARCHTITLE_CATS_ALL');?></option>
                                            <?php
                                            foreach ($arIblockCodes as $iblockCode => $iblocksIDs) {
                                                if ($iblocksIDs) {
                                                    foreach ($iblocksIDs as $iblockId) {
                                                        $key = 'iblock_'.$iblockId;
                                                        $selected = is_array($optionVal) && $optionVal && in_array($key, $optionVal) ? 'selected' : '';
                                                        ?>
                                                        <option value="<?=htmlspecialcharsbx($key);?>" <?=$selected;?>>
                                                            <?='['.SolutionCache::$arIBlocksInfo[$iblockId]['ID'].'] '.htmlspecialcharsbx(SolutionCache::$arIBlocksInfo[$iblockId]['NAME']);?>
                                                        </option>
                                                        <?php
                                                    }
                                                    unset($iblockId);
                                                }
                                            }
                                            unset($iblockCode, $iblocksIDs);
                                            ?>
                                        </optgroup>
                                        <?php
                                    }
                                    unset($iblockTypeId, $arIblockCodes);
                                }

                                if (Loader::includeModule('blog')) {
                                    if (!isset($arSearchBlogs)) {
                                        $rsBlog = \CBlog::GetList();
                                        while ($arBlog = $rsBlog->Fetch()) {
                                            $arSearchBlogs[$arBlog['ID']] = '['.$arBlog['ID'].'] '.$arBlog['NAME'];
                                        }
                                        unset($arBlog);
                                    }

                                    if ($arSearchBlogs) {
                                        $selected = is_array($optionVal) && $optionVal && in_array('blog_all', $optionVal) ? 'selected' : '';
                                        ?>
                                        <optgroup label="<?=Loc::getMessage('SEARCHTITLE_CATS_FORUM');?>">
                                            <option value="blog_all" <?=$selected;?>><?=Loc::getMessage('SEARCHTITLE_CATS_ALL');?></option>
                                            <?php
                                            foreach ($arSearchBlogs as $key => $name) {
                                                $key = 'blog_'.$key;
                                                $selected = is_array($optionVal) && $optionVal && in_array($key, $optionVal) ? 'selected' : '';
                                                ?><option value="<?=htmlspecialcharsbx($key);?>" <?=$selected;?>><?=htmlspecialcharsbx($name);?></option><?php
                                            }
                                            unset($key, $name);
                                            ?>
                                        </optgroup>
                                        <?php
                                    }
                                }

                                if (Loader::includeModule('forum')) {
                                    if (!isset($arSearchForum)) {
                                        $rsForum = \CForumNew::GetList();
                                        while ($arForum = $rsForum->Fetch()) {
                                            $arSearchForum[$arForum['ID']] = '['.$arForum['ID'].'] '.$arForum['NAME'];
                                        }
                                        unset($arForum);
                                    }

                                    if ($arSearchForum) {
                                        $selected = is_array($optionVal) && $optionVal && in_array('forum_all', $optionVal) ? 'selected' : '';
                                        ?>
                                        <optgroup label="<?=Loc::getMessage('SEARCHTITLE_CATS_FORUM');?>">
                                            <option value="forum_all" <?=$selected;?>><?=Loc::getMessage('SEARCHTITLE_CATS_ALL');?></option>
                                            <?php
                                            foreach ($arSearchForum as $key => $name) {
                                                $key = 'forum_'.$key;
                                                $selected = is_array($optionVal) && $optionVal && in_array($key, $optionVal) ? 'selected' : '';
                                                ?><option value="<?=$key;?>" <?=$selected;?>><?=htmlspecialcharsbx($name);?></option><?php
                                            }
                                            unset($key, $name);
                                            ?>
                                        </optgroup>
                                        <?php
                                    }
                                }
                            } elseif ($bIBlocks) {
                                if (SolutionCache::$arIBlocks[$optionsSiteID]) {
                                    foreach (SolutionCache::$arIBlocks[$optionsSiteID] as $iblockTypeId => $arIblockCodes) {
                                        ?>
                                        <optgroup label="<?=htmlspecialcharsbx($iblockTypeId);?>">
                                            <?php
                                            foreach ($arIblockCodes as $iblockCode => $iblocksIDs) {
                                                if ($iblocksIDs) {
                                                    foreach ($iblocksIDs as $iblockId) {
                                                        $selected = is_array($optionVal) && $optionVal && in_array($iblockId, $optionVal) ? 'selected' : '';
                                                        ?>
                                                        <option value="<?=htmlspecialcharsbx($iblockId);?>" <?=$selected;?>>
                                                            <?='['.SolutionCache::$arIBlocksInfo[$iblockId]['ID'].'] '.htmlspecialcharsbx(SolutionCache::$arIBlocksInfo[$iblockId]['NAME']);?>
                                                        </option>
                                                        <?php
                                                    }
                                                }
                                            }
                                            ?>
                                        </optgroup>
                                        <?php
                                    }
                                    unset($iblockTypeId, $arIblockCodes);
                                }
                            } else {
                                for ($j = 0, $c = count($arr_keys); $j < $c; ++$j) {
                                    ?>
                                    <option value="<?=htmlspecialcharsbx($arr_keys[$j]);?>" <?=in_array($arr_keys[$j], $optionVal) ? 'selected' : ''?>>
                                        <?=htmlspecialcharsbx(is_array($optionList[$arr_keys[$j]]) ? $optionList[$arr_keys[$j]]['TITLE'] : $optionList[$arr_keys[$j]]);?>
                                    </option>
                                    <?php
                                }
                            }
                            ?>
                        </select>
                    <?endif;?>
                <?elseif ($optionType == 'textarea'):?>
                    <textarea <?=$optionController;?> <?=$optionDisabled;?> rows="<?=$optionRows;?>" cols="<?=$optionCols;?>" name="<?=htmlspecialcharsbx($optionCode).'_'.$optionsSiteID;?>"><?=htmlspecialcharsbx($optionVal);?></textarea>
                <?elseif ($optionType == 'statictext'):?>
                    <?=htmlspecialcharsbx($optionVal);?>
                <?elseif ($optionType == 'statichtml'):?>
                    <?=$optionVal;?>
                <?elseif ($optionType == 'file'):?>
                    <?php
                    $val = Solution::unserialize(Option::get(Solution::moduleID, $optionCode, serialize([]), $optionsSiteID));

                    $arOption['MULTIPLE'] = 'N';
                    if ($optionCode == 'LOGO_IMAGE' || $optionCode == 'LOGO_IMAGE_WHITE') {
                        $arOption['WIDTH'] = 394;
                        $arOption['HEIGHT'] = 140;
                    } elseif ($optionCode == 'FAVICON_IMAGE') {
                        $arOption['WIDTH'] = 16;
                        $arOption['HEIGHT'] = 16;
                    } elseif ($optionCode == 'APPLE_TOUCH_ICON_IMAGE') {
                        $arOption['WIDTH'] = 180;
                        $arOption['HEIGHT'] = 180;
                    }
                    Solution::__ShowFilePropertyField($optionCode.'_'.$optionsSiteID, $arOption, $val);
                    ?>
                <?elseif ($optionType === 'includefile'):?>
                    <?php
                    if (!is_array($arOption['INCLUDEFILE'])) {
                        $arOption['INCLUDEFILE'] = [$arOption['INCLUDEFILE']];
                    }

                    foreach ($arOption['INCLUDEFILE'] as $includefile) {
                        $includefile = str_replace('//', '/', str_replace('#SITE_DIR#', $arTab['SITE_DIR'].'/', $includefile));
                        $includefile = str_replace('//', '/', str_replace('#TEMPLATE_DIR#', $arTab['TEMPLATE']['DIR'].'/', $includefile));
                        if (strpos($includefile, '#') === false) {
                            $template = (isset($arOption['TEMPLATE']) && strlen($arOption['TEMPLATE']) ? $arOption['TEMPLATE'] : 'include_area.php');
                            if (strpos($includefile, 'invis-counter') === false || $arOption['NO_EDITOR'] === 'Y') {
                                $href = (!strlen($includefile) ? 'javascript:;' : "javascript: new BX.CAdminDialog({'content_url':'/bitrix/admin/public_file_edit.php?site=".$arTab['SITE_ID'].'&bxpublic=Y&from=includefile'.($arOption['NO_EDITOR'] == 'Y' ? '&noeditor=Y' : '').'&templateID='.$arTab['TEMPLATE']['ID'].'&path='.$includefile.'&lang='.LANGUAGE_ID.'&template='.$template.'&subdialog=Y&siteTemplateId='.$arTab['TEMPLATE']['ID']."','width':'1009','height':'503'}).Show();");
                            } else {
                                $href = (!strlen($includefile) ? 'javascript:;' : "javascript: new BX.CAdminDialog({'content_url':'/bitrix/admin/public_file_edit.php?site=".$arTab['SITE_ID'].'&bxpublic=Y&from=includefile&noeditor=Y&templateID='.$arTab['TEMPLATE']['ID'].'&path='.$includefile.'&lang='.LANGUAGE_ID.'&template='.$template.'&subdialog=Y&siteTemplateId='.$arTab['TEMPLATE']['ID']."','width':'1009','height':'503'}).Show();");
                            }
                            ?>
                            <a class="adm-btn" href="<?=$href;?>" name="<?=htmlspecialcharsbx($optionCode).'_'.$optionsSiteID;?>" title="<?=GetMessage('OPTIONS_EDIT_BUTTON_TITLE');?>">
                                <?=GetMessage('OPTIONS_EDIT_BUTTON_TITLE');?>
                            </a>&nbsp;<?php
                        }
                    }
                    unset($includefile);
                    ?>
                <?endif;?>
            <?if (!$btable):?>
                </div>
            <?else:?>
                </td>
            <?endif;?>
        <?endif;?>
        <?php
    }

    protected static function _showAdminSubParams($optionCode, $optionVal, $optionsSiteID, $arControllerOption, $arOption, $arTab, $parent = '', $parentConditionValue = '', $parentValue = '')
    {
        if (empty($arOption['SUB_PARAMS']) || empty($arOption['LIST'])) {
            return;
        }

        $optionCode = htmlspecialcharsbx($optionCode);
        $optionVal = htmlspecialcharsbx($optionVal);
        $optionsSiteID = htmlspecialcharsbx($optionsSiteID);
        $parent = htmlspecialcharsbx($parent);
        $parentConditionValue = htmlspecialcharsbx($parentConditionValue);
        $parentValue = htmlspecialcharsbx($parentValue);
        $arTab['SITE_ID'] = htmlspecialcharsbx($arTab['SITE_ID']);

        foreach (array_keys($arOption['LIST']) as $key) {
            $key = htmlspecialcharsbx($key);

            foreach ((array) $arOption['SUB_PARAMS'][$key] as $key2 => $arValue) {
                if (isset($arValue['VISIBLE']) && $arValue['VISIBLE'] == 'N') {
                    unset($arOption['SUB_PARAMS'][$key][$key2]);
                }
            }
            unset($key2, $arValue);

            if (!isset($arOption['SUB_PARAMS'][$key])) {
                continue;
            }

            $blockCommonClassList = ['js-sub'];
            if ($key && $optionsSiteID) {
                $blockCommonClassList[] = 'block_'.$key.'_'.$optionsSiteID;
            }

            if ($parent) {
                $blockCommonClassList[] = 'depend-block';
            }
            $blockCommonClass = \Aspro\Premier\Utils::implodeClasses($blockCommonClassList);
            $style = '';

            $parentBlockCondition = !$parentConditionValue || ($parentConditionValue && $parentValue == $parentConditionValue);
            if ($optionVal == $key && $parentBlockCondition) {
                $style .= 'display: block;';
            } else {
                $style .= 'display: none;';
            }
            ?>
            <div class="parent-wrapper <?=$blockCommonClass;?>"
                <?=$parent ? 'data-parent="'.$parent.'"' : '';?>
                <?=$parentConditionValue ? 'data-show="'.$parentConditionValue.'"' : '';?>
                <?=$style ? "style='".$style."'" : '';?>
                >
                <?php
                $param = 'SORT_ORDER_'.$optionCode.'_'.$key;
                // get custom blocks
                $arIndexTemplate = [];
                $arNewOptions = SolutionFunctions::getCustomBlocks($optionsSiteID, (bool)$parent);

                if ($arNewOptions) {
                    $arOption['SUB_PARAMS'][$key] += $arNewOptions;
                    foreach ($arNewOptions as $keyOption => $arNewOption) {
                        $fieldTemplate = $key.'_'.$keyOption.'_TEMPLATE';
                        if (!$arTab['OPTIONS'][$fieldTemplate]) {
                            $arTab['OPTIONS'][$fieldTemplate] = $arNewOption['TEMPLATE']['DEFAULT'];
                            $arTab['OPTIONS'][$fieldTemplate] = Option::get(Solution::moduleID, $fieldTemplate, $arNewOption['TEMPLATE']['DEFAULT'], $optionsSiteID);
                        }

                        $fieldKey = $key.'_'.$keyOption;
                        if (!$arTab['OPTIONS'][$fieldKey]) {
                            $arTmpValues = Solution::unserialize(Option::get(Solution::moduleID, 'NESTED_OPTIONS_'.$optionCode.'_'.$key, serialize([]), $optionsSiteID));

                            if ($arTmpValues && $arTmpValues[$keyOption]) {
                                $arTab['OPTIONS'][$fieldKey] = $arTmpValues[$keyOption];
                            } else {
                                $arTab['OPTIONS'][$fieldKey] = $arNewOption['DEFAULT'];
                            }
                        }
                    }
                    unset($keyOption, $arNewOption);
                }
                ?>
                <div data-parent='<?=$optionCode.'_'.$arTab['SITE_ID'];?>' class="block <?=$key;?> title" <?=$key == $arTab['OPTIONS'][$optionCode] ? "style='display:block'" : "style='display:none'";?>>
                    <?if ($arOption['SUB_PARAMS'][$key]):?>
                        <div><?=GetMessage('SUB_PARAMS');?></div>
                    <?endif;?>
                </div>

                <div class="aspro-admin-item" data-key="<?=$key;?>" data-site="<?=$optionsSiteID;?>">
                    <?php
                    if ($arTab['OPTIONS'][$param]) {
                        $arOrder = explode(',', $arTab['OPTIONS'][$param]);
                        $arTmp = [];

                        if (
                            $arDiff = array_diff(
                                array_keys($arOption['SUB_PARAMS'][$key]),
                                $arOrder
                            )
                        ) {
                            $arOrder += $arDiff;
                        }

                        foreach ($arOrder as $name) {
                            $arTmp[$name] = $arOption['SUB_PARAMS'][$key][$name];
                        }
                        unset($name);
                        $arOption['SUB_PARAMS'][$key] = $arTmp;
                        unset($arTmp);
                    }
                    ?>
                    <?foreach ((array) $arOption['SUB_PARAMS'][$key] as $key2 => $arValue):?>
                        <?if ($arValue['VISIBLE'] != 'N'):?>
                            <?php
                            if (!$arValue) {
                                continue;
                            }
                            ?>
                            <div data-parent='<?=$optionCode.'_'.$arTab['SITE_ID'];?>' class="block sub <?=$key;?> <?=$arValue['DRAG'] == 'N' ? 'no_drag' : '';?>" <?=$key == $arTab['OPTIONS'][$optionCode] ? "style='display:block'" : "style='display:none'";?>>
                                <div class="inner_wrapper <?=$arValue['TYPE'] == 'checkbox' ? 'checkbox' : '';?>">
                                    <?=static::ShowAdminRow($key.'_'.$key2, $arValue, $arTab, $arControllerOption);?>
                                    <?if ($arValue['INDEX_BLOCK_OPTIONS'] && $arValue['INDEX_BLOCK_OPTIONS']['TOP']):?>
                                        <div class="index-block-top-options">
                                            <?foreach ($arValue['INDEX_BLOCK_OPTIONS']['TOP'] as $topOptionKey => $topOption):?>
                                                <?php
                                                $index_block_option = $topOptionKey.'_'.$key2.'_'.$key;
                                                $index_block_value = Option::get(Solution::moduleID, $index_block_option, $arValue['INDEX_BLOCK_OPTIONS']['TOP'][$topOptionKey], $arTab['SITE_ID']);

                                                // append site id for input name
                                                $index_block_option .= '_'.$arTab['SITE_ID'];
                                                $index_block_option = htmlspecialcharsbx($index_block_option);
                                                ?>
                                                <div class="index-block-top-options__inner">
                                                    <div class="index-block-top-options__value">
                                                        <input type="checkbox" id="<?=$index_block_option;?>" name="<?=$index_block_option;?>" value="Y" <?=$index_block_value == 'Y' ? 'checked' : '';?> class="adm-designed-checkbox">
                                                        <label class="adm-designed-checkbox-label" for="<?=$index_block_option;?>" title=""></label>
                                                    </div>
                                                    <div class="title_wrapper index-block-top-options__title">
                                                        <div class="subtitle">
                                                            <label for="<?=$index_block_option;?>"><?=Loc::getMessage($topOptionKey.'_BLOCK');?></label>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?endforeach;?>
                                            <?unset($topOptionKey, $topOption);?>
                                        </div>
                                    <?endif;?>

                                    <?if ($arValue['DRAG'] != 'N'):?>
                                        <div class="drag" title="<?=Loc::getMessage('TRANSFORM_ITEM');?>"></div>
                                    <?endif;?>

                                    <?if ($arValue['INDEX_BLOCK_OPTIONS'] && $arValue['INDEX_BLOCK_OPTIONS']['BOTTOM']):?>
                                        <div class="index-block-bottom-options">
                                            <?foreach ($arValue['INDEX_BLOCK_OPTIONS']['BOTTOM'] as $bottomOptionKey => $bottomOption):?>
                                                <div class="index-block-bottom-options__item">
                                                    <?php
                                                    $index_block_option = $bottomOptionKey.'_'.$key2.'_'.$key;
                                                    $index_block_value = Option::get(Solution::moduleID, $index_block_option, $arValue['INDEX_BLOCK_OPTIONS']['BOTTOM'][$bottomOptionKey]['DEFAULT'], $arTab['SITE_ID']);

                                                    if (!$arTab['OPTIONS'][$index_block_option]) {
                                                        $arTab['OPTIONS'][$index_block_option] = $index_block_value;
                                                    }
                                                    ?>
                                                    <?=static::ShowAdminRow($index_block_option, $bottomOption, $arTab, $arControllerOption);?>
                                                </div>
                                            <?endforeach;?>
                                            <?unset($bottomOptionKey, $bottomOption);?>
                                        </div>
                                    <?endif;?>
                                </div>
                            </div>
                        <?endif;?>
                        <?php
                        if (isset($arValue['TEMPLATE']) && $arValue['TEMPLATE']) {
                            $code_tmp = $key2.'_TEMPLATE';
                            $arIndexTemplate[$code_tmp] = $arValue['TEMPLATE'];
                        }
                        ?>
                    <?endforeach;?>
                    <?unset($key2, $arValue);?>
                </div>
                <input class="aspro-admin-sort-order" type="hidden" name="<?=$param.'_'.$arTab['SITE_ID'];?>" value="<?=$arTab['OPTIONS'][$param];?>" />
            </div>

            <?// show template index components?>
            <?if ($arIndexTemplate):?>
                <?php
                $style = '';
                if ($key == $arTab['OPTIONS'][$optionCode] && $parentBlockCondition) {
                    $style .= 'display: block;';
                } else {
                    $style .= 'display: none;';
                }
                ?>
                <div class="template-wrapper <?=$blockCommonClass;?>"
                    data-key="<?=$key;?>"
                    data-site="<?=$optionsSiteID;?>"
                    <?=$parent ? 'data-parent="'.$parent.'"' : '';?>
                    <?=$parentConditionValue ? 'data-show="'.$parentConditionValue.'"' : '';?>
                    <?=$style ? "style='".$style."'" : "";?>
                    >
                    <div class="title"><?=Loc::getMessage('FRONT_TEMPLATE_GROUP');?></div>
                    <div class="sub-block item">
                        <?foreach ($arIndexTemplate as $key2 => $arValue):?>
                            <div data-parent='<?=$optionCode.'_'.$arTab['SITE_ID'];?>' class="block <?=$key;?>" <?=$key == $arTab['OPTIONS'][$optionCode] ? "style='display:block'" : "style='display:none'";?>>
                                <?=static::ShowAdminRow($key.'_'.$key2, $arValue, $arTab, $arControllerOption);?>
                            </div>
                        <?endforeach;?>
                        <?unset($key2, $arValue);?>
                    </div>
                </div>
            <?endif;
        }
        unset($key);
    }
}
