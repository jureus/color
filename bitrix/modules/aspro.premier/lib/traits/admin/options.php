<?php

namespace Aspro\Premier\Traits\Admin;

use Bitrix\Main\Config\Option;
use Bitrix\Main\Loader;
use CPremier as Solution;

trait Options
{
    public static function GetBackParametrsValues($SITE_ID, $SITE_DIR = '', $bFromStatic = true)
    {
        static $arCacheValues, $arWebForms;

        $SITE_ID = strlen($SITE_ID) ? $SITE_ID : (defined('SITE_ID') ? SITE_ID : '');
        $SITE_DIR = strlen($SITE_DIR) ? $SITE_DIR : (defined('SITE_DIR') ? SITE_DIR : '');

        if (!isset($arCacheValues)) {
            $arCacheValues = $arWebForms = [];
        }

        if (!isset($arCacheValues[$SITE_ID])) {
            $arCacheValues[$SITE_ID] = $arWebForms[$SITE_ID] = [];
        }

        if ($bFromStatic) {
            $arValues = &$arCacheValues[$SITE_ID];
        } else {
            $arValues = [];
        }

        if (!$arValues) {
            $arDefaultValues = $arNestedValues = [];
            $bNestedParams = false;

            // get site template
            $arTemplate = Solution::GetSiteTemplate($SITE_ID);

            // add custom values for INDEX_PAGE and MOBILE_INDEX_TYPE
            $hasDesktopIndexPageOptions = isset(Solution::$arParametrsList['INDEX_PAGE']['OPTIONS']['INDEX_TYPE']['LIST']);
            $hasMobileIndexPageOptions = isset(Solution::$arParametrsList['MOBILE']['OPTIONS']['SHOW_MOBILE_INDEX_TYPE']['DEPENDENT_PARAMS']['MOBILE_INDEX_TYPE']['LIST']);
            if ($hasDesktopIndexPageOptions || $hasMobileIndexPageOptions) {
                $arSite = \CSite::GetByID($SITE_ID)->Fetch();
                $siteDir = str_replace('//', '/', $arSite['DIR']).'/';

                if ($hasDesktopIndexPageOptions) {
                    if ($arPageBlocks = Solution::GetIndexPageBlocks($_SERVER['DOCUMENT_ROOT'].$siteDir, 'indexblocks_', '')) {
                        $arIndexType = &Solution::$arParametrsList['INDEX_PAGE']['OPTIONS']['INDEX_TYPE'];
                        foreach ($arPageBlocks as $page => $value) {
                            $value_ = str_replace('indexblocks_', '', $value);
                            if (!isset($arIndexType['LIST'][$value_])) {
                                $arIndexType['LIST'][$value_] = [
                                    'TITLE' => $value,
                                    'HIDE' => 'Y',
                                    'IS_CUSTOM' => 'Y',
                                ];
                            }
                        }

                        if (!$arIndexType['DEFAULT']) {
                            $arIndexType['DEFAULT'] = key($arIndexType['LIST']);
                        }
                        unset($arIndexType);
                    }
                }

                if ($hasMobileIndexPageOptions) {
                    if ($arPageBlocks = Solution::GetIndexPageBlocks($_SERVER['DOCUMENT_ROOT'].$siteDir, 'indexblocksmobile_', '')) {
                        $arIndexType = &Solution::$arParametrsList['MOBILE']['OPTIONS']['SHOW_MOBILE_INDEX_TYPE']['DEPENDENT_PARAMS']['MOBILE_INDEX_TYPE'];
                        foreach ($arPageBlocks as $page => $value) {
                            $value_ = str_replace('indexblocksmobile_', '', $value);
                            if (!isset($arIndexType['LIST'][$value_])) {
                                $arIndexType['LIST'][$value_] = [
                                    'TITLE' => $value,
                                    'HIDE' => 'Y',
                                    'IS_CUSTOM' => 'Y',
                                ];
                            }
                        }

                        if (!$arIndexType['DEFAULT']) {
                            $arIndexType['DEFAULT'] = key($arIndexType['LIST']);
                        }
                        unset($arIndexType);
                    }
                }
            }

            // add form values for web_forms section
            if (isset(Solution::$arParametrsList['WEB_FORMS']['OPTIONS']) && defined('ADMIN_SECTION')) {
                if (!$arWebForms[$SITE_ID]) {
                    if ($arWebForms[$SITE_ID] = \Aspro\Premier\Property\ListWebForms::getWebForms([$SITE_ID])) {
                        // add form`s options
                        $arFormsOptions = [];
                        foreach ($arWebForms[$SITE_ID] as $type => $arWebFormsOfType) {
                            foreach ($arWebFormsOfType as $code => $name) {
                                $file_name = $code.'_FORM';
                                $code = strtoupper($code).'_FORM';
                                $arFormsOptions[$code] = [
                                    'TITLE' => $name,
                                    'TYPE' => 'selectbox',
                                    'LIST' => [
                                        'COMPLEX' => GetMessage('USE_IBLOCK_BITRIX_FORM'),
                                        'CRM' => GetMessage('USE_CRM_FORM'),
                                    ],
                                    'GROUP_BLOCK' => 'FORMS_OPTIONS_GROUP',
                                    'DEFAULT' => 'COMPLEX',
                                    'DEPENDENT_PARAMS' => [
                                        'CRM_SCRIPT' => [
                                            'TITLE' => GetMessage('CRM_SCRIPT_TITLE'),
                                            'TO_TOP' => 'Y',
                                            'TYPE' => 'includefile',
                                            'NO_EDITOR' => 'Y',
                                            'INCLUDEFILE' => '#SITE_DIR#include/form/b24/'.$file_name.'.php',
                                            'CONDITIONAL_VALUE' => 'CRM',
                                            'THEME' => 'N',
                                        ],
                                        'AGREEMENT_'.$code => [
                                            'TITLE' => GetMessage('T_FORM_AGREEMENT'),
                                            'TO_TOP' => 'Y',
                                            'TYPE' => 'selectbox',
                                            'TYPE_SELECT' => 'AGREEMENT',
                                            'ADD_DEFAULT' => 'Y',
                                            'CONDITIONAL_VALUE' => 'COMPLEX',
                                            'DEFAULT' => 'DEFAULT',
                                            'THEME' => 'N',
                                        ],
                                    ],
                                ];
                            }
                        }

                        Solution::$arParametrsList['WEB_FORMS']['OPTIONS'] += $arFormsOptions;
                    }
                }
            }

            if (Solution::isSaleMode()) {
                // add basket file download templates
                if (isset(Solution::$arParametrsList['BASKET']['OPTIONS']['ORDER_VIEW']['DEPENDENT_PARAMS']['BASKET_FILE_DOWNLOAD_TEMPLATE'])) {
                    \CBitrixComponent::includeComponentClass('aspro:basket.file.premier');
                    if (class_exists('CAsproBasketFilePremier')) {
                        Solution::$arParametrsList['BASKET']['OPTIONS']['ORDER_VIEW']['DEPENDENT_PARAMS']['BASKET_FILE_DOWNLOAD_TEMPLATE']['LIST'] = \CAsproBasketFilePremier::getTemplatesList('/bitrix/templates/aspro-premier');
                    }
                }
            } else {
                unset(Solution::$arParametrsList['BASKET']['OPTIONS']['ORDER_VIEW']['DEPENDENT_PARAMS']['SHOW_SHARE_BASKET']);
                unset(Solution::$arParametrsList['BASKET']['OPTIONS']['ORDER_VIEW']['DEPENDENT_PARAMS']['BASKET_FILE_DOWNLOAD_TEMPLATE']);
                unset(Solution::$arParametrsList['BASKET']['OPTIONS']['ORDER_VIEW']['DEPENDENT_PARAMS']['SHOW_DOWNLOAD_BASKET']);
                unset(Solution::$arParametrsList['BASKET']['OPTIONS']['ORDER_VIEW']['DEPENDENT_PARAMS']['SHOW_DOWNLOAD_BASKET']);
                unset(Solution::$arParametrsList['BASKET']['OPTIONS']['ORDER_VIEW']['DEPENDENT_PARAMS']['BUYMISSINGGOODS']['LIST']['SUBSCRIBE']);
                unset(Solution::$arParametrsList['ONECLICKBUY']);
                unset(Solution::$arParametrsList['CATALOG_PAGE']['OPTIONS']['PRICES_TYPE']);
                unset(Solution::$arParametrsList['CATALOG_PAGE']['OPTIONS']['STORES']);
                unset(Solution::$arParametrsList['CATALOG_PAGE']['OPTIONS']['HIDE_NOT_AVAILABLE']);
                unset(Solution::$arParametrsList['CATALOG_PAGE']['OPTIONS']['HIDE_NOT_AVAILABLE_OFFERS']);
                unset(Solution::$arParametrsList['CATALOG_PAGE']['OPTIONS']['DISCOUNT_PRICE']);
                unset(Solution::$arParametrsList['CATALOG_PAGE']['OPTIONS']['CONVERT_CURRENCY']);
                unset(Solution::$arParametrsList['CATALOG_PAGE']['OPTIONS']['CURRENCY_ID']);
                unset(Solution::$arParametrsList['CATALOG_PAGE']['OPTIONS']['PRICE_VAT_INCLUDE']);
                unset(Solution::$arParametrsList['CATALOG_PAGE']['OPTIONS']['SHOP_WINDOW_MODE']);
            }

            if ($arTemplate && $arTemplate['PATH']) {
                // add custom values for PAGE_TILE
                if (isset(Solution::$arParametrsList['MAIN']['OPTIONS']['PAGE_TITLE'])) {
                    Solution::Add2OptionCustomPageBlocks(Solution::$arParametrsList['MAIN']['OPTIONS']['PAGE_TITLE'], $arTemplate['PATH'].'/page_blocks/', 'page_title_');
                }

                // add custom values for LEFT_BLOCK
                if (isset(Solution::$arParametrsList['MAIN']['OPTIONS']['LEFT_BLOCK'])) {
                    Solution::Add2OptionCustomPageBlocks(Solution::$arParametrsList['MAIN']['OPTIONS']['LEFT_BLOCK'], $arTemplate['PATH'].'/page_blocks/', 'left_block_');
                }

                // add custom values for TOP_MENU_FIXED
                if (isset(Solution::$arParametrsList['HEADER']['OPTIONS']['TOP_MENU_FIXED']['DEPENDENT_PARAMS']['HEADER_FIXED'])) {
                    Solution::Add2OptionCustomPageBlocks(Solution::$arParametrsList['HEADER']['OPTIONS']['TOP_MENU_FIXED']['DEPENDENT_PARAMS']['HEADER_FIXED'], $arTemplate['PATH'].'/page_blocks/', 'header_fixed_');
                }

                // add custom values for HEADER_TYPE
                if (isset(Solution::$arParametrsList['HEADER']['OPTIONS']['HEADER_TYPE'])) {
                    Solution::Add2OptionCustomPageBlocks(Solution::$arParametrsList['HEADER']['OPTIONS']['HEADER_TYPE'], $arTemplate['PATH'].'/page_blocks/', 'header_custom', 'custom');
                }

                // add custom values for HEADER_SIMPLE
                if (isset(Solution::$arParametrsList['HEADER']['OPTIONS']['HEADER_SIMPLE'])) {
                    Solution::Add2OptionCustomPageBlocks(Solution::$arParametrsList['HEADER']['OPTIONS']['HEADER_SIMPLE'], $arTemplate['PATH'].'/page_blocks/', 'header_simple_custom', 'custom');
                }

                // add custom values for FOOTER_TYPE
                if (isset(Solution::$arParametrsList['FOOTER']['OPTIONS']['FOOTER_TYPE'])) {
                    Solution::Add2OptionCustomPageBlocks(Solution::$arParametrsList['FOOTER']['OPTIONS']['FOOTER_TYPE'], $arTemplate['PATH'].'/page_blocks/', 'footer_custom', 'custom');
                }

                // add custom values for FOOTER_SIMPLE
                if (isset(Solution::$arParametrsList['FOOTER']['OPTIONS']['FOOTER_SIMPLE'])) {
                    Solution::Add2OptionCustomPageBlocks(Solution::$arParametrsList['FOOTER']['OPTIONS']['FOOTER_SIMPLE'], $arTemplate['PATH'].'/page_blocks/', 'footer_simple_custom', 'custom');
                }

                // add custom values for HEADER_MOBILE
                if (isset(Solution::$arParametrsList['MOBILE']['OPTIONS']['HEADER_MOBILE'])) {
                    Solution::Add2OptionCustomPageBlocks(Solution::$arParametrsList['MOBILE']['OPTIONS']['HEADER_MOBILE'], $arTemplate['PATH'].'/page_blocks/', 'header_mobile_custom', 'custom');
                }

                // add custom values for HEADER_MOBILE_MENU
                if (isset(Solution::$arParametrsList['MOBILE']['OPTIONS']['HEADER_MOBILE_MENU'])) {
                    Solution::Add2OptionCustomPageBlocks(Solution::$arParametrsList['MOBILE']['OPTIONS']['HEADER_MOBILE_MENU'], $arTemplate['PATH'].'/page_blocks/', 'header_mobile_menu_');
                }

                // add custom values for BLOG_PAGE
                if (isset(Solution::$arParametrsList['SECTION']['OPTIONS']['BLOG_PAGE'])) {
                    Solution::Add2OptionCustomComponentTemplatePageBlocks(Solution::$arParametrsList['SECTION']['OPTIONS']['BLOG_PAGE'], $arTemplate['PATH'].'/components/bitrix/news/blog');
                }

                // add custom values for PROJECTS_PAGE
                if (isset(Solution::$arParametrsList['PROJECT_PAGE']['OPTIONS']['PROJECTS_PAGE'])) {
                    Solution::Add2OptionCustomComponentTemplatePageBlocks(Solution::$arParametrsList['PROJECT_PAGE']['OPTIONS']['PROJECTS_PAGE'], $arTemplate['PATH'].'/components/bitrix/news/projects');
                }
                // add custom values for PROJECTS_PAGE_DETAIL
                if (isset(Solution::$arParametrsList['PROJECT_PAGE']['OPTIONS']['PROJECTS_PAGE_DETAIL'])) {
                    Solution::Add2OptionCustomComponentTemplatePageBlocksElement(Solution::$arParametrsList['PROJECT_PAGE']['OPTIONS']['PROJECTS_PAGE_DETAIL'], $arTemplate['PATH'].'/components/bitrix/news/projects');
                }

                // add custom values for NEWS_PAGE
                if (isset(Solution::$arParametrsList['SECTION']['OPTIONS']['NEWS_PAGE'])) {
                    Solution::Add2OptionCustomComponentTemplatePageBlocks(Solution::$arParametrsList['SECTION']['OPTIONS']['NEWS_PAGE'], $arTemplate['PATH'].'/components/bitrix/news/news');
                }

                // add custom values for SALE_PAGE
                if (isset(Solution::$arParametrsList['SECTION']['OPTIONS']['SALE_PAGE'])) {
                    Solution::Add2OptionCustomComponentTemplatePageBlocks(Solution::$arParametrsList['SECTION']['OPTIONS']['SALE_PAGE'], $arTemplate['PATH'].'/components/bitrix/news/sale');
                }

                // add custom values for STAFF_PAGE
                if (isset(Solution::$arParametrsList['SECTION']['OPTIONS']['STAFF_PAGE'])) {
                    Solution::Add2OptionCustomComponentTemplatePageBlocks(Solution::$arParametrsList['SECTION']['OPTIONS']['STAFF_PAGE'], $arTemplate['PATH'].'/components/bitrix/news/staff');
                }

                // add custom values for PARTNERS_PAGE
                if (isset(Solution::$arParametrsList['SECTION']['OPTIONS']['PARTNERS_PAGE'])) {
                    Solution::Add2OptionCustomComponentTemplatePageBlocks(Solution::$arParametrsList['SECTION']['OPTIONS']['PARTNERS_PAGE'], $arTemplate['PATH'].'/components/bitrix/news/partners');
                }

                // add custom values for VACANCY_PAGE
                if (isset(Solution::$arParametrsList['SECTION']['OPTIONS']['VACANCY_PAGE'])) {
                    Solution::Add2OptionCustomComponentTemplatePageBlocks(Solution::$arParametrsList['SECTION']['OPTIONS']['VACANCY_PAGE'], $arTemplate['PATH'].'/components/bitrix/news/vacancy');
                }

                // add custom values for LICENSES_PAGE
                if (isset(Solution::$arParametrsList['SECTION']['OPTIONS']['LICENSES_PAGE'])) {
                    Solution::Add2OptionCustomComponentTemplatePageBlocks(Solution::$arParametrsList['SECTION']['OPTIONS']['LICENSES_PAGE'], $arTemplate['PATH'].'/components/bitrix/news/licenses');
                }

                // add custom values for DOCUMENTS_PAGE
                if (isset(Solution::$arParametrsList['SECTION']['OPTIONS']['DOCUMENTS_PAGE'])) {
                    Solution::Add2OptionCustomComponentTemplatePageBlocks(Solution::$arParametrsList['SECTION']['OPTIONS']['DOCUMENTS_PAGE'], $arTemplate['PATH'].'/components/bitrix/news/docs');
                }

                // add custom values for GALLERY_PAGE
                if (isset(Solution::$arParametrsList['GALLERY_PAGE']['OPTIONS']['GALLERY_LIST_PAGE'])) {
                    Solution::Add2OptionCustomComponentTemplatePageBlocks(Solution::$arParametrsList['GALLERY_PAGE']['OPTIONS']['GALLERY_LIST_PAGE'], $arTemplate['PATH'].'/components/bitrix/news/gallery');
                }

                // add custom values for GALLERY_PAGE detail
                if (isset(Solution::$arParametrsList['GALLERY_PAGE']['OPTIONS']['GALLERY_DETAIL_PAGE'])) {
                    Solution::Add2OptionCustomComponentTemplatePageBlocksElement(Solution::$arParametrsList['GALLERY_PAGE']['OPTIONS']['GALLERY_DETAIL_PAGE'], $arTemplate['PATH'].'/components/bitrix/news/gallery');
                }

                // add custom values for LANDING_PAGE
                if (isset(Solution::$arParametrsList['SECTION']['OPTIONS']['LANDINGS_PAGE'])) {
                    Solution::Add2OptionCustomComponentTemplatePageBlocks(Solution::$arParametrsList['SECTION']['OPTIONS']['LANDINGS_PAGE'], $arTemplate['PATH'].'/components/bitrix/news/landings');
                }

                // add custom values for BRAND_PAGE
                if (isset(Solution::$arParametrsList['SECTION']['OPTIONS']['BRANDS_PAGE'])) {
                    Solution::Add2OptionCustomComponentTemplatePageBlocks(Solution::$arParametrsList['SECTION']['OPTIONS']['BRANDS_PAGE'], $arTemplate['PATH'].'/components/bitrix/news/brands');
                }

                // add custom values for CATALOG_PAGE_DETAIL
                if (isset(Solution::$arParametrsList['CATALOG_PAGE']['OPTIONS']['CATALOG_PAGE_DETAIL'])) {
                    Solution::Add2OptionCustomComponentTemplatePageBlocksElement(Solution::$arParametrsList['CATALOG_PAGE']['OPTIONS']['CATALOG_PAGE_DETAIL'], $arTemplate['PATH'].'/components/bitrix/catalog/main');
                }

                // add custom values for SECTIONS_TYPE_VIEW_CATALOG
                if (isset(Solution::$arParametrsList['CATALOG_PAGE']['OPTIONS']['SECTIONS_TYPE_VIEW_CATALOG'])) {
                    Solution::Add2OptionCustomComponentTemplatePageBlocksElement(Solution::$arParametrsList['CATALOG_PAGE']['OPTIONS']['SECTIONS_TYPE_VIEW_CATALOG'], $arTemplate['PATH'].'/components/bitrix/catalog/main', 'SECTIONS');
                }

                // add custom values for SECTION_TYPE_VIEW_CATALOG
                if (isset(Solution::$arParametrsList['CATALOG_PAGE']['OPTIONS']['SECTION_TYPE_VIEW_CATALOG'])) {
                    Solution::Add2OptionCustomComponentTemplatePageBlocksElement(Solution::$arParametrsList['CATALOG_PAGE']['OPTIONS']['SECTION_TYPE_VIEW_CATALOG'], $arTemplate['PATH'].'/components/bitrix/catalog/main', 'SUBSECTIONS');
                }

                // add custom values for ELEMENTS_CATALOG_PAGE
                if (isset(Solution::$arParametrsList['CATALOG_PAGE']['OPTIONS']['ELEMENTS_CATALOG_PAGE'])) {
                    Solution::Add2OptionCustomComponentTemplatePageBlocksElement(Solution::$arParametrsList['CATALOG_PAGE']['OPTIONS']['ELEMENTS_CATALOG_PAGE'], $arTemplate['PATH'].'/components/bitrix/catalog/main', 'ELEMENTS');
                }

                // add custom values for ELEMENTS_TABLE_TYPE_VIEW
                if (isset(Solution::$arParametrsList['CATALOG_PAGE']['OPTIONS']['ELEMENTS_TABLE_TYPE_VIEW'])) {
                    Solution::Add2OptionCustomComponentTemplatePageBlocksElement(Solution::$arParametrsList['CATALOG_PAGE']['OPTIONS']['ELEMENTS_TABLE_TYPE_VIEW'], $arTemplate['PATH'].'/components/bitrix/catalog/main', 'ELEMENTS_TABLE');
                }

                // add custom values for ELEMENTS_LIST_TYPE_VIEW
                if (isset(Solution::$arParametrsList['CATALOG_PAGE']['OPTIONS']['ELEMENTS_LIST_TYPE_VIEW'])) {
                    Solution::Add2OptionCustomComponentTemplatePageBlocksElement(Solution::$arParametrsList['CATALOG_PAGE']['OPTIONS']['ELEMENTS_LIST_TYPE_VIEW'], $arTemplate['PATH'].'/components/bitrix/catalog/main', 'ELEMENTS_LIST');
                }

                // add custom values for ELEMENTS_PRICE_TYPE_VIEW
                if (isset(Solution::$arParametrsList['CATALOG_PAGE']['OPTIONS']['ELEMENTS_PRICE_TYPE_VIEW'])) {
                    Solution::Add2OptionCustomComponentTemplatePageBlocksElement(Solution::$arParametrsList['CATALOG_PAGE']['OPTIONS']['ELEMENTS_PRICE_TYPE_VIEW'], $arTemplate['PATH'].'/components/bitrix/catalog/main', 'ELEMENTS_PRICE');
                }

                // add custom values for SECTIONS_TYPE_VIEW
                if (isset(Solution::$arParametrsList['SERVICES_PAGE']['OPTIONS']['SECTIONS_TYPE_VIEW_SERVICES'])) {
                    Solution::Add2OptionCustomComponentTemplatePageBlocksElement(Solution::$arParametrsList['SERVICES_PAGE']['OPTIONS']['SECTIONS_TYPE_VIEW_SERVICES'], $arTemplate['PATH'].'/components/bitrix/news/services', 'SECTIONS');
                }
                // add custom values for SECTION_TYPE_VIEW
                if (isset(Solution::$arParametrsList['SERVICES_PAGE']['OPTIONS']['SECTION_TYPE_VIEW_SERVICES'])) {
                    Solution::Add2OptionCustomComponentTemplatePageBlocksElement(Solution::$arParametrsList['SERVICES_PAGE']['OPTIONS']['SECTION_TYPE_VIEW_SERVICES'], $arTemplate['PATH'].'/components/bitrix/news/services', 'SUBSECTIONS');
                }
                // add custom values for ELEMENTS_PAGE
                if (isset(Solution::$arParametrsList['SERVICES_PAGE']['OPTIONS']['ELEMENTS_PAGE_SERVICES'])) {
                    Solution::Add2OptionCustomComponentTemplatePageBlocksElement(Solution::$arParametrsList['SERVICES_PAGE']['OPTIONS']['ELEMENTS_PAGE_SERVICES'], $arTemplate['PATH'].'/components/bitrix/news/services', 'ELEMENTS');
                }
                // add custom values for ELEMENT_PAGE_DETAIL
                if (isset(Solution::$arParametrsList['SERVICES_PAGE']['OPTIONS']['SERVICES_PAGE_DETAIL'])) {
                    Solution::Add2OptionCustomComponentTemplatePageBlocksElement(Solution::$arParametrsList['SERVICES_PAGE']['OPTIONS']['SERVICES_PAGE_DETAIL'], $arTemplate['PATH'].'/components/bitrix/news/services');
                }

                // add custom values for ELEMENTS_PROJECT_PAGE
                if (isset(Solution::$arParametrsList['PROJECTS']['OPTIONS']['ELEMENTS_PROJECT_PAGE'])) {
                    Solution::Add2OptionCustomComponentTemplatePageBlocksElement(Solution::$arParametrsList['PROJECTS']['OPTIONS']['ELEMENTS_PROJECT_PAGE'], $arTemplate['PATH'].'/components/bitrix/news/projects', 'ELEMENTS');
                }

                // add custom values for ELEMENT_PAGE_DETAIL project
                if (isset(Solution::$arParametrsList['PROJECTS']['OPTIONS']['ELEMENT_PROJECT_PAGE_DETAIL'])) {
                    Solution::Add2OptionCustomComponentTemplatePageBlocksElement(Solution::$arParametrsList['PROJECTS']['OPTIONS']['ELEMENT_PROJECT_PAGE_DETAIL'], $arTemplate['PATH'].'/components/bitrix/news/projects');
                }

                // add custom values for ELEMENT_PAGE_DETAIL brand
                if (isset(Solution::$arParametrsList['SECTION']['OPTIONS']['BRANDS_DETAIL_PAGE'])) {
                    Solution::Add2OptionCustomComponentTemplatePageBlocksElement(Solution::$arParametrsList['SECTION']['OPTIONS']['BRANDS_DETAIL_PAGE'], $arTemplate['PATH'].'/components/bitrix/news/brands');
                }
            }

            // remove search.title properties
            if (!Loader::includeModule('search')) {
                unset(Solution::$arParametrsList['MAIN']['OPTIONS']['TYPE_SEARCH']);
                unset(Solution::$arParametrsList['MAIN']['OPTIONS']['SEARCHTITLE_TOP_COUNT']);
                unset(Solution::$arParametrsList['MAIN']['OPTIONS']['SEARCHTITLE_ORDER']);
                unset(Solution::$arParametrsList['MAIN']['OPTIONS']['SEARCHTITLE_USE_LANGUAGE_GUESS']);
                unset(Solution::$arParametrsList['MAIN']['OPTIONS']['SEARCHTITLE_CHECK_DATES']);
                unset(Solution::$arParametrsList['MAIN']['OPTIONS']['SEARCHTITLE_SHOW_WHERE']);
                unset(Solution::$arParametrsList['MAIN']['OPTIONS']['SEARCHTITLE_CATALOG_CATS']);
                unset(Solution::$arParametrsList['MAIN']['OPTIONS']['SEARCHTITLE_SITE_CATS']);
            }

            if (Solution::$arParametrsList && is_array(Solution::$arParametrsList)) {
                foreach (Solution::$arParametrsList as $blockCode => $arBlock) {
                    if ($arBlock['OPTIONS'] && is_array($arBlock['OPTIONS'])) {
                        foreach ($arBlock['OPTIONS'] as $optionCode => $arOption) {
                            if (array_key_exists('TYPE', $arOption) && $arOption['TYPE']) {
                                if ($arOption['TYPE'] !== 'note' && $arOption['TYPE'] !== 'includefile') {
                                    if ($arOption['TYPE'] === 'array') {
                                        $itemsKeysCount = Option::get(Solution::moduleID, $optionCode, '0', $SITE_ID);
                                        if ($arOption['OPTIONS'] && is_array($arOption['OPTIONS'])) {
                                            for ($itemKey = 0, $cnt = $itemsKeysCount + 1; $itemKey < $cnt; ++$itemKey) {
                                                $_arParameters = [];
                                                $arOptionsKeys = array_keys($arOption['OPTIONS']);
                                                foreach ($arOptionsKeys as $_optionKey) {
                                                    $arrayOptionItemCode = $optionCode.'_array_'.$_optionKey.'_'.$itemKey;
                                                    $arValues[$arrayOptionItemCode] = Option::get(Solution::moduleID, $arrayOptionItemCode, '', $SITE_ID);
                                                    $arDefaultValues[$arrayOptionItemCode] = $arOption['OPTIONS'][$_optionKey]['DEFAULT'];
                                                }
                                            }
                                        }
                                        $arValues[$optionCode] = $itemsKeysCount;
                                        $arDefaultValues[$optionCode] = 0;
                                    } else {
                                        if (isset($arOption['DEFAULT'])) {
                                            $arDefaultValues[$optionCode] = $arOption['DEFAULT'];
                                            $arValues[$optionCode] = Option::get(Solution::moduleID, $optionCode, $arOption['DEFAULT'], $SITE_ID);
                                        }

                                        \Aspro\Functions\CAsproPremierAdmin::getBackParams($arValues, $arDefaultValues, $arOption, $SITE_ID);

                                        static::_getBackSubOptions($optionCode, $arOption, $SITE_ID, $arValues, $arDefaultValues, $arNestedValues, $bNestedParams);

                                        if (isset($arOption['DEPENDENT_PARAMS']) && $arOption['DEPENDENT_PARAMS']) { // get dependent params default value
                                            foreach ($arOption['DEPENDENT_PARAMS'] as $key => $arSubOption) {
                                                if (isset($arSubOption['DEFAULT'])) {
                                                    $arDefaultValues[$key] = $arSubOption['DEFAULT'];
                                                    $arValues[$key] = Option::get(Solution::moduleID, $key, $arSubOption['DEFAULT'], $SITE_ID);
                                                }

                                                if (
                                                    $key === 'USE_1CLICK_GOALS'
                                                    || $key === 'USE_FASTORDER_GOALS'
                                                ) {
                                                    if (!Loader::includeModule('catalog')) {
                                                        Solution::$arParametrsList[$blockCode]['OPTIONS'][$optionCode]['DEPENDENT_PARAMS'][$key]['DISABLED'] = 'Y';
                                                    }
                                                } elseif ($key === 'USE_PHONE_AUTH') {
                                                    list($bPhoneAuthSupported, $bPhoneAuthShow, $bPhoneAuthRequired, $bPhoneAuthUse) = \Aspro\Premier\PhoneAuth::getOptions();
                                                    if (!$bPhoneAuthSupported || !$bPhoneAuthShow) {
                                                        Solution::$arParametrsList[$blockCode]['OPTIONS'][$optionCode]['DEPENDENT_PARAMS'][$key]['DISABLED'] = 'Y';
                                                    }
                                                }

                                                static::_getBackSubOptions($key, $arSubOption, $SITE_ID, $arValues, $arDefaultValues, $arNestedValues, $bNestedParams);
                                            }
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
            }

            // get nested params bd value
            if ($arNestedValues && $bNestedParams) {
                foreach ($arNestedValues as $key => $arAllValues) {
                    $arTmpValues = [];
                    foreach ($arAllValues as $key2 => $arOptionValue) {
                        $arTmpValues = Solution::unserialize(Option::get(Solution::moduleID, 'NESTED_OPTIONS_'.$key.'_'.$key2, serialize([]), $SITE_ID));
                        if ($arTmpValues) {
                            foreach ($arTmpValues as $key3 => $value) {
                                $arValues[$key2.'_'.$key3] = $value;
                            }
                        }
                    }
                }
            }

            if ($arValues && is_array($arValues)) {
                foreach ($arValues as $optionCode => $arOption) {
                    if (!isset($arDefaultValues[$optionCode])) {
                        unset($arValues[$optionCode]);
                    }
                }
            }

            if ($arDefaultValues && is_array($arDefaultValues)) {
                foreach ($arDefaultValues as $optionCode => $arOption) {
                    if (!isset($arValues[$optionCode])) {
                        $arValues[$optionCode] = $arOption;
                    }
                }
            }

            foreach ($arValues as $key => $value) {
                if (
                    $key == 'LOGO_IMAGE'
                    || $key == 'LOGO_IMAGE_LIGHT'
                    || $key == 'LOGO_IMAGE_WHITE'
                    || $key == 'LOGO_IMAGE_EMAIL'
                    || $key == 'LOGO_IMAGE_OG'
                    || $key == 'FAVICON_IMAGE'
                    || $key == 'APPLE_TOUCH_ICON_IMAGE'
                ) {
                    $arValue = Solution::unserialize(Option::get(Solution::moduleID, $key, serialize([]), $SITE_ID));
                    $arValue = (array) $arValue;
                    $fileID = $arValue ? current($arValue) : false;

                    if ($key === 'FAVICON_IMAGE') {
                        if ($fileID) {
                            $faviconFile = \CFile::GetPath($fileID);
                            $file_ext = pathinfo($faviconFile, PATHINFO_EXTENSION);
                            $fav_ext = $file_ext ? $file_ext : 'ico';
                            $arValues[$key] = str_replace('//', '/', $SITE_DIR.'/favicon.'.$file_ext);
                        } else {
                            $arValues[$key] = str_replace('//', '/', $SITE_DIR.'/favicon.ico');
                        }
                    }

                    if ($fileID) {
                        if ($key !== 'FAVICON_IMAGE') {
                            $arValues[$key] = \CFile::GetPath($fileID);
                        }
                    } else {
                        // default solution`s images
                        if ($key === 'APPLE_TOUCH_ICON_IMAGE') {
                            $arValues[$key] = str_replace('//', '/', $SITE_DIR.'/include/apple-touch-icon.png');
                        } elseif ($key === 'LOGO_IMAGE') {
                            $arValues[$key] = str_replace('//', '/', $SITE_DIR.'/logo.png');
                        } elseif ($key === 'LOGO_IMAGE_EMAIL') {
                            $arValues[$key] = str_replace('//', '/', $SITE_DIR.'/include/logo.png');
                        }
                    }

                    if (!file_exists(str_replace('//', '/', $_SERVER['DOCUMENT_ROOT'].$arValues[$key]))) {
                        $arValues[$key] = '';
                    }
                }
            }

            if (!defined('ADMIN_SECTION')) {
                // replace #SITE_DIR#
                if ($arValues && is_array($arValues)) {
                    foreach ($arValues as $optionCode => $arOption) {
                        if (!is_array($arOption)) {
                            $arValues[$optionCode] = str_replace('#SITE_DIR#', $SITE_DIR, $arOption);
                        }
                    }
                }
            }
        }

        return $arValues;
    }

    protected static function _getBackSubOptions($optionCode, $arOption, $SITE_ID, &$arValues, &$arDefaultValues, &$arNestedValues, &$bNestedParams)
    {
        // get nested params default value
        if (empty($arOption['SUB_PARAMS'])) {
            return;
        }

        if ($arOption['TYPE'] != 'selectbox' || empty($arOption['LIST'])) {
            return;
        }

        $arNestedValues[$optionCode] = $arOption['LIST'];
        foreach ($arOption['LIST'] as $key => $value) {
            if ($arOption['SUB_PARAMS'][$key]) {
                foreach ($arOption['SUB_PARAMS'][$key] as $key2 => $arSubOptions) {
                    // set special options for index components
                    if (isset($arSubOptions['INDEX_BLOCK_OPTIONS'])) {
                        if (isset($arSubOptions['INDEX_BLOCK_OPTIONS']['TOP']) && $arSubOptions['INDEX_BLOCK_OPTIONS']['TOP']) {
                            foreach ($arSubOptions['INDEX_BLOCK_OPTIONS']['TOP'] as $topOptionKey => $topOption) {
                                $code_tmp = $topOptionKey.'_'.$key2.'_'.$key;
                                $arDefaultValues[$code_tmp] = $topOption;
                                $arValues[$code_tmp] = Option::get(Solution::moduleID, $code_tmp, $topOption, $SITE_ID);
                            }
                        }
                        if (isset($arSubOptions['INDEX_BLOCK_OPTIONS']['BOTTOM']) && $arSubOptions['INDEX_BLOCK_OPTIONS']['BOTTOM']) {
                            foreach ($arSubOptions['INDEX_BLOCK_OPTIONS']['BOTTOM'] as $bottomOptionKey => $bottomOption) {
                                $code_tmp = $bottomOptionKey.'_'.$key2.'_'.$key;
                                $arDefaultValues[$code_tmp] = $bottomOption['DEFAULT'];
                                $arValues[$code_tmp] = Option::get(Solution::moduleID, $code_tmp, $bottomOption['DEFAULT'], $SITE_ID);
                            }
                        }
                    }
                    $arDefaultValues[$key.'_'.$key2] = $arSubOptions['DEFAULT'];

                    // set default template index components
                    if (isset($arSubOptions['TEMPLATE']) && $arSubOptions['TEMPLATE']) {
                        $code_tmp = $key.'_'.$key2.'_TEMPLATE';
                        $arDefaultValues[$code_tmp] = $arSubOptions['TEMPLATE']['DEFAULT'];
                        $arValues[$code_tmp] = Option::get(Solution::moduleID, $code_tmp, $arSubOptions['TEMPLATE']['DEFAULT'], $SITE_ID);

                        if (isset($arSubOptions['TEMPLATE']['LIST'])) {
                            foreach ($arSubOptions['TEMPLATE']['LIST'] as $templateKey => $template) {
                                if (!empty($template['ADDITIONAL_OPTIONS']) && is_array($template['ADDITIONAL_OPTIONS'])) {
                                    foreach ($template['ADDITIONAL_OPTIONS'] as $additionalOptionKey => $additionalOption) {
                                        $code_tmp = $key.'_'.$key2.'_'.$additionalOptionKey.'_'.$templateKey;

                                        $arDefaultValues[$code_tmp] = $additionalOption['DEFAULT'];
                                        $arValues[$code_tmp] = Option::get(Solution::moduleID, $code_tmp, $additionalOption['DEFAULT'], $SITE_ID);
                                    }
                                }
                            }
                        }
                    }
                }

                // sort order prop for main page
                $param = 'SORT_ORDER_'.$optionCode.'_'.$key;
                $arDefaultValues[$param] = implode(',', array_keys($arOption['SUB_PARAMS'][$key]));
                $arValues[$param] = Option::get(Solution::moduleID, $param, $arDefaultValues[$param], $SITE_ID);
                if (!$arValues[$param]) {
                    $arValues[$param] = $arDefaultValues[$param];
                }
            }
        }

        $bNestedParams = true;
    }

    public static function GetFrontParametrsValues($SITE_ID, $SITE_DIR = '', $bFromStatic = true)
    {
        $SITE_ID = strlen($SITE_ID) ? $SITE_ID : (defined('SITE_ID') ? SITE_ID : '');
        $SITE_DIR = strlen($SITE_DIR) ? $SITE_DIR : (defined('SITE_DIR') ? SITE_DIR : '');

        $arBackParametrs = static::GetBackParametrsValues($SITE_ID, $SITE_DIR, $bFromStatic);
        $arValues = (array) $arBackParametrs;

        if (
            isset($_SESSION['THEME'])
            && is_array($_SESSION['THEME'])
            && is_array($_SESSION['THEME'][$SITE_ID])
        ) {
            if (isset($arBackParametrs['THEME_SWITCHER'])) {
                if ($arBackParametrs['THEME_SWITCHER'] === 'Y') {
                    $arValues = array_merge($arValues, (array) $_SESSION['THEME'][$SITE_ID]);
                } else {
                    if (isset($_SESSION['THEME'][$SITE_ID]['THEME_VIEW_COLOR'])) {
                        $arValues['THEME_VIEW_COLOR'] = $_SESSION['THEME'][$SITE_ID]['THEME_VIEW_COLOR'];
                    }
                }
            }
        }

        if ($arValues['REGIONALITY_SEARCH_ROW'] == 'Y' && $arValues['REGIONALITY_VIEW'] != 'POPUP_REGIONS') {
            $arValues['REGIONALITY_VIEW'] = 'POPUP_REGIONS';
        }

        return $arValues;
    }

    public static function GetFrontParametrValue($optionCode, $SITE_ID = SITE_ID, $bStatic = true)
    {
        static $arFrontParametrs;

        if (!isset($arFrontParametrs) || !$bStatic) {
            $arFrontParametrs = static::GetFrontParametrsValues($SITE_ID);
        }

        return $arFrontParametrs[$optionCode];
    }

    public static function UpdateFrontParametrsValues()
    {
        $arBackParametrs = static::GetBackParametrsValues(SITE_ID);

        if ($arBackParametrs['THEME_SWITCHER'] === 'Y') {
            $preset = isset($_REQUEST['preset']) ? (strlen($preset = trim($_REQUEST['preset'])) ? $preset : false) : false;

            if (
                isset($_REQUEST['BASE_COLOR'])
                || $preset
            ) {
                if (isset($_REQUEST['BASE_COLOR'])) {
                    if ($_REQUEST['THEME'] === 'default') {
                        if (Solution::$arParametrsList && is_array(Solution::$arParametrsList)) {
                            foreach (Solution::$arParametrsList as $blockCode => $arBlock) {
                                $_SESSION['THEME'][SITE_ID] = [];

                                if (isset($_SESSION['THEME_ACTION'])) {
                                    $_SESSION['THEME_ACTION'][SITE_ID] = [];
                                }
                            }
                        }
                    } else {
                        if (Solution::$arParametrsList && is_array(Solution::$arParametrsList)) {
                            foreach (Solution::$arParametrsList as $blockCode => $arBlock) {
                                if ($arBlock['OPTIONS'] && is_array($arBlock['OPTIONS'])) {
                                    foreach ($arBlock['OPTIONS'] as $optionCode => $arOption) {
                                        if ($arOption['THEME'] === 'Y') {
                                            if (isset($_REQUEST[$optionCode])) {
                                                if (
                                                    $optionCode == 'BASE_COLOR_CUSTOM'
                                                    || $optionCode == 'MORE_COLOR_CUSTOM'
                                                ) {
                                                    $_REQUEST[$optionCode] = static::CheckColor($_REQUEST[$optionCode]);
                                                }

                                                if (isset($arOption['LIST'])) {
                                                    if ($arOption['TYPE'] == 'multiselectbox') {
                                                        if (!$_REQUEST[$optionCode]) {
                                                            $_SESSION['THEME'][SITE_ID][$optionCode] = 'N';
                                                        } else {
                                                            $_SESSION['THEME'][SITE_ID][$optionCode] = $_REQUEST[$optionCode];
                                                        }
                                                    } else {
                                                        if (isset($arOption['LIST'][$_REQUEST[$optionCode]])) {
                                                            $_SESSION['THEME'][SITE_ID][$optionCode] = $_REQUEST[$optionCode];
                                                        } else {
                                                            $_SESSION['THEME'][SITE_ID][$optionCode] = $arOption['DEFAULT'];
                                                        }
                                                    }
                                                } else {
                                                    $_SESSION['THEME'][SITE_ID][$optionCode] = $_REQUEST[$optionCode];
                                                }
                                                if ($optionCode == 'ORDER_VIEW') {
                                                    static::ClearSomeComponentsCache(SITE_ID);
                                                }

                                                $bAdditionalOptions = isset($arOption['ADDITIONAL_OPTIONS']) && $arOption['ADDITIONAL_OPTIONS'];
                                                $bToggleOptions = isset($arOption['TOGGLE_OPTIONS']) && $arOption['TOGGLE_OPTIONS'];

                                                if ($bAdditionalOptions || $bToggleOptions) {
                                                    if ($arOption['LIST']) {
                                                        // get additional params default value
                                                        foreach ($arOption['LIST'] as $key => $arListOption) {
                                                            if ($arListOption['ADDITIONAL_OPTIONS']) {
                                                                foreach ($arListOption['ADDITIONAL_OPTIONS'] as $key2 => $arListOption2) {
                                                                    if ($_REQUEST[$key2.'_'.$key]) {
                                                                        $_SESSION['THEME'][SITE_ID][$key2.'_'.$key] = $_REQUEST[$key2.'_'.$key];
                                                                    } else {
                                                                        if ($arListOption2['TYPE'] == 'checkbox') {
                                                                            $_SESSION['THEME'][SITE_ID][$key2.'_'.$key] = 'N';
                                                                        } else {
                                                                            $_SESSION['THEME'][SITE_ID][$key2.'_'.$key] = $arListOption2['DEFAULT'];
                                                                        }
                                                                    }
                                                                }
                                                            }
                                                            // get toggle params default value
                                                            if ($arListOption['TOGGLE_OPTIONS']) {
                                                                foreach ($arListOption['TOGGLE_OPTIONS']['OPTIONS'] as $key2 => $arListOption2) {
                                                                    if ($_REQUEST[$key2.'_'.$key]) {
                                                                        $_SESSION['THEME'][SITE_ID][$key2.'_'.$key] = $_REQUEST[$key2.'_'.$key];
                                                                    } else {
                                                                        if ($arListOption2['TYPE'] == 'checkbox') {
                                                                            $_SESSION['THEME'][SITE_ID][$key2.'_'.$key] = 'N';
                                                                        } else {
                                                                            $_SESSION['THEME'][SITE_ID][$key2.'_'.$key] = $arListOption2['DEFAULT'];
                                                                        }
                                                                    }
                                                                    // addition options on toggles
                                                                    if ($arListOption2['ADDITIONAL_OPTIONS']) {
                                                                        foreach ($arListOption2['ADDITIONAL_OPTIONS'] as $key3 => $arListOption3) {
                                                                            if ($_REQUEST[$key3.'_'.$key]) {
                                                                                $_SESSION['THEME'][SITE_ID][$key3.'_'.$key] = $_REQUEST[$key3.'_'.$key];
                                                                            } else {
                                                                                if ($arListOption3['TYPE'] == 'checkbox') {
                                                                                    $_SESSION['THEME'][SITE_ID][$key3.'_'.$key] = 'N';
                                                                                } else {
                                                                                    $_SESSION['THEME'][SITE_ID][$key3.'_'.$key] = $arListOption3['DEFAULT'];
                                                                                }
                                                                            }
                                                                        }
                                                                    }
                                                                }
                                                            }
                                                        }
                                                    }
                                                }

                                                // nested params
                                                static::_updateFrontParamsSubOptions($arOption, $optionCode);

                                                // dependent params
                                                if (isset($arOption['DEPENDENT_PARAMS']) && $arOption['DEPENDENT_PARAMS']) {
                                                    foreach ($arOption['DEPENDENT_PARAMS'] as $key => $arSubOptions) {
                                                        if ($arSubOptions['THEME'] == 'Y') {
                                                            if ($_REQUEST[$key]) {
                                                                $_SESSION['THEME'][SITE_ID][$key] = $_REQUEST[$key];

                                                                static::_updateFrontParamsSubOptions($arSubOptions, $key);
                                                            } else {
                                                                if ($arSubOptions['TYPE'] == 'checkbox') {
                                                                    if (isset($_SESSION['THEME_ACTION']) && (isset($_SESSION['THEME_ACTION'][SITE_ID][$key]) && $_SESSION['THEME_ACTION'][SITE_ID][$key])) {
                                                                        $_SESSION['THEME'][SITE_ID][$key] = $_SESSION['THEME_ACTION'][SITE_ID][$key];
                                                                        unset($_SESSION['THEME_ACTION'][SITE_ID][$key]);
                                                                    } else {
                                                                        $_SESSION['THEME'][SITE_ID][$key] = 'N';
                                                                    }
                                                                } else {
                                                                    if (isset($_SESSION['THEME_ACTION']) && (isset($_SESSION['THEME_ACTION'][SITE_ID][$key]) && $_SESSION['THEME_ACTION'][SITE_ID][$key])) {
                                                                        $_SESSION['THEME'][SITE_ID][$key] = $_SESSION['THEME_ACTION'][SITE_ID][$key];
                                                                        unset($_SESSION['THEME_ACTION'][SITE_ID][$key]);
                                                                    } else {
                                                                        $_SESSION['THEME'][SITE_ID][$key] = $arSubOptions['DEFAULT'];
                                                                    }
                                                                }
                                                            }
                                                        }
                                                    }
                                                }

                                                $bChanged = true;
                                            } else {
                                                if ($arOption['TYPE'] == 'checkbox' && !$_REQUEST[$optionCode]) {
                                                    $_SESSION['THEME'][SITE_ID][$optionCode] = 'N';
                                                    // dependent params save
                                                    if (isset($arOption['DEPENDENT_PARAMS']) && $arOption['DEPENDENT_PARAMS']) {
                                                        foreach ($arOption['DEPENDENT_PARAMS'] as $key => $arSubOptions) {
                                                            if ($arSubOptions['THEME'] == 'Y') {
                                                                if (isset($_SESSION['THEME'][SITE_ID][$key])) {
                                                                    $_SESSION['THEME_ACTION'][SITE_ID][$key] = $_SESSION['THEME'][SITE_ID][$key];
                                                                } else {
                                                                    $_SESSION['THEME_ACTION'][SITE_ID][$key] = $arBackParametrs[$key];
                                                                }
                                                            }
                                                        }
                                                    }
                                                }
                                                // nested params
                                                if (isset($arOption['SUB_PARAMS']) && $arOption['SUB_PARAMS']) {
                                                    if ($arOption['TYPE'] == 'selectbox' && isset($arOption['LIST'])) {
                                                        $propValue = $_SESSION['THEME'][SITE_ID][$optionCode];
                                                        if ($arOption['SUB_PARAMS'][$propValue]) {
                                                            foreach ($arOption['SUB_PARAMS'][$propValue] as $subkey => $arSubvalue) {
                                                                if ($_REQUEST[$propValue.'_'.$subkey]) {
                                                                    $_SESSION['THEME'][SITE_ID][$propValue.'_'.$subkey] = $_REQUEST[$propValue.'_'.$subkey];
                                                                } else {
                                                                    $_SESSION['THEME'][SITE_ID][$propValue.'_'.$subkey] = 'N';
                                                                }
                                                            }
                                                        }
                                                    }
                                                }
                                            }
                                        }
                                    }
                                }
                            }
                        }
                        if (isset($_REQUEST['backurl']) && $_REQUEST['backurl']) {
                            LocalRedirect($_REQUEST['backurl']);
                        }
                    }

                    if (
                        isset($_SERVER['HTTP_REFERER'])
                        && $_SERVER['HTTP_REFERER']
                    ) {
                        LocalRedirect($_SERVER['HTTP_REFERER']);
                    }
                } elseif ($preset) {
                    static::setFrontParametrsOfPreset($preset, SITE_ID);

                    if (
                        !isset($_SERVER['HTTP_X_REQUESTED_WITH'])
                        || strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) !== 'xmlhttprequest'
                    ) {
                        LocalRedirect($GLOBALS['APPLICATION']->GetCurPageParam('', ['preset']));
                    }
                }
            }
        } else {
            // reset all SESSION values exclude THEME_VIEW_COLOR
            if (
                is_array($_SESSION['THEME'])
                && is_array($_SESSION['THEME'][SITE_ID])
            ) {
                $themeViewColor = $_SESSION['THEME'][SITE_ID]['THEME_VIEW_COLOR'] ?? 'DEFAULT';
                $_SESSION['THEME'][SITE_ID] = [
                    'THEME_VIEW_COLOR' => $themeViewColor,
                ];
            }

            if (
                is_array($_SESSION['THEME_ACTION'])
                && is_array($_SESSION['THEME_ACTION'][SITE_ID])
            ) {
                $_SESSION['THEME_ACTION'][SITE_ID] = [];
            }
        }
    }

    protected static function _updateFrontParamsSubOptions(array $arOption, string $optionCode)
    {
        if (empty($arOption['SUB_PARAMS'])) {
            return;
        }

        if ($arOption['TYPE'] != 'selectbox' || !isset($arOption['LIST'])) {
            return;
        }

        $propValue = $_SESSION['THEME'][SITE_ID][$optionCode];
        if (empty($arOption['SUB_PARAMS'][$propValue])) {
            return;
        }

        // nested params
        foreach ($arOption['SUB_PARAMS'][$propValue] as $subkey => $arSubvalue) {
            if ($_REQUEST[$propValue.'_'.$subkey]) {
                $_SESSION['THEME'][SITE_ID][$propValue.'_'.$subkey] = $_REQUEST[$propValue.'_'.$subkey];
            } else {
                if ($arSubvalue['TYPE'] == 'checkbox') {
                    $_SESSION['THEME'][SITE_ID][$propValue.'_'.$subkey] = 'N';
                } else {
                    $_SESSION['THEME'][SITE_ID][$propValue.'_'.$subkey] = $arSubvalue['DEFAULT'];
                }
            }

            // set default template index components
            if (isset($arSubvalue['TEMPLATE']) && $arSubvalue['TEMPLATE']) {
                $code_tmp = $propValue.'_'.$subkey.'_TEMPLATE';
                if ($_REQUEST[$code_tmp]) {
                    $_SESSION['THEME'][SITE_ID][$code_tmp] = $_REQUEST[$code_tmp];
                }
                if ($arSubvalue['TEMPLATE']['LIST']) {
                    foreach ($arSubvalue['TEMPLATE']['LIST'] as $keyS => $arListOption) {
                        if ($arListOption['ADDITIONAL_OPTIONS']) {
                            foreach ($arListOption['ADDITIONAL_OPTIONS'] as $keyS2 => $arListOption2) {
                                if ($_REQUEST[$propValue.'_'.$subkey.'_'.$keyS2.'_'.$keyS]) {
                                    $_SESSION['THEME'][SITE_ID][$propValue.'_'.$subkey.'_'.$keyS2.'_'.$keyS] = $_REQUEST[$propValue.'_'.$subkey.'_'.$keyS2.'_'.$keyS];
                                } else {
                                    if ($arListOption2['TYPE'] == 'checkbox') {
                                        $_SESSION['THEME'][SITE_ID][$propValue.'_'.$subkey.'_'.$keyS2.'_'.$keyS] = 'N';
                                    } else {
                                        $_SESSION['THEME'][SITE_ID][$propValue.'_'.$subkey.'_'.$keyS2.'_'.$keyS] = $arListOption2['DEFAULT'];
                                    }
                                }
                            }
                        }
                    }
                }
            }
        }

        // sort order prop for main page
        $param = 'SORT_ORDER_'.$optionCode.'_'.$propValue;
        if (isset($_REQUEST[$param])) {
            $_SESSION['THEME'][SITE_ID][$param] = $_REQUEST[$param] ?: '';
        }
    }
}
