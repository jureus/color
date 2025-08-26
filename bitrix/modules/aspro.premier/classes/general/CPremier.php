<?php
/**
 * Aspro:Premier module.
 *
 * @copyright 2022 Aspro
 */
if (!defined('PREMIER_MODULE_ID')) {
    define('PREMIER_MODULE_ID', 'aspro.premier');
}

use Aspro\Functions\CAsproPremier as SolutionFunctions;
use Aspro\Premier\Functions\Extensions as SolutionExtensions;
use Aspro\Premier\Itemaction;
use Aspro\Premier\Phones\Factory as Phones;
use Aspro\Premier\Property\TextWithLink;
use Aspro\Premier\SvgSprite;
use Aspro\Premier\Traits;
use Bitrix\Main\Application;
use Bitrix\Main\Config\Option;
use Bitrix\Main\IO\File;
use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Type\Collection;
use CPremierRegionality as Regionality;

Loc::loadMessages(__FILE__);

class CPremier
{
    use Traits\Admin\Options;
    use Traits\Admin\Presets;
    use Traits\Admin\UI;
    use Traits\Consent;
    use Traits\Css;
    use Traits\Serialize;

    public const partnerName = 'aspro';
    public const solutionName = 'premier';
    public const templateName = 'aspro-premier';
    public const moduleID = 'aspro.premier';
    public const wizardID = 'aspro:premier';

    public static $arParametrsList = [];
    public static $arThematicsList = [];
    public static $arPresetsList = [];
    private static $arMetaParams = [];

    public static function isSaleMode()
    {
        static $result;

        return $result ?? ($result = (Loader::includeModule('sale') && Option::get(static::moduleID, 'IS_SALE_MODE', 'Y', SITE_ID) === 'Y'));
    }

    public static function isSmartSeoInstalled()
    {
        static $result;

        return $result ?? ($result = (Loader::includeModule('aspro.smartseo') && Option::get(static::moduleID, 'IS_SMARTSEO_INSTALLED', 'Y', SITE_ID) === 'Y'));
    }

    public static function isSelfSiteTemplate(string $siteTemplatePath): bool
    {
        if ($siteTemplatePath) {
            $file = $_SERVER['DOCUMENT_ROOT'].$siteTemplatePath.'/vendor/php/solution.php';
            if (file_exists($file)) {
                $content = file_get_contents($file);

                return preg_match('/\b'.static::moduleID.'\b/', $content);
            }
        }

        return false;
    }

    public static function isPageSpeedTest()
    {
        return strpos($_SERVER['HTTP_USER_AGENT'], 'Lighthouse') !== false;
    }

    public static function checkIndexBot()
    {
        static $result;

        if (!isset($result)) {
            $result = static::isPageSpeedTest() && Option::get(static::moduleID, 'USE_PAGE_SPEED_OPTIMIZATION', 'Y', SITE_ID) === 'Y';
        }

        return $result;
    }

    public static function getVendorsPath()
    {
        return realpath(__DIR__.'/../../vendors');
    }

    public static function checkModuleRight($reqRight = 'R', $bShowError = false, $arExcludeRights = [])
    {
        global $APPLICATION;

        $curRight = $APPLICATION->GetGroupRight(static::moduleID);

        if (
            $curRight < $reqRight
            || (
                $arExcludeRights
                && in_array($curRight, $arExcludeRights)
            )
        ) {
            if ($bShowError) {
                $APPLICATION->AuthForm(GetMessage('PREMIER_ACCESS_DENIED'));
            }

            return false;
        }

        return true;
    }

    public static function ClearSomeComponentsCache($SITE_ID = false)
    {
        if (!strlen($SITE_ID)) {
            $SITE_ID = SITE_ID;
        }

        CBitrixComponent::clearComponentCache('bitrix:news.list', $SITE_ID);
        CBitrixComponent::clearComponentCache('bitrix:news.detail', $SITE_ID);
    }

    public static function AjaxAuth()
    {
        if (!defined('ADMIN_SECTION') && isset($_REQUEST['auth_service_id']) && $_REQUEST['auth_service_id']) {
            if ($_REQUEST['auth_service_id']):
                global $APPLICATION, $CACHE_MANAGER; ?>
                <?$APPLICATION->IncludeComponent(
                    'bitrix:system.auth.form',
                    'popup',
                    [
                        'PROFILE_URL' => '',
                        'SHOW_ERRORS' => 'Y',
                        'POPUP_AUTH' => 'Y',
                    ]
                ); ?>
            <?endif; ?>
        <?}
        }

    public static function GetSections($arItems, $arParams)
    {
        $arSections = [
            'PARENT_SECTIONS' => [],
            'CHILD_SECTIONS' => [],
            'ALL_SECTIONS' => [],
        ];
        if (is_array($arItems) && $arItems) {
            $arSectionsIDs = [];
            foreach ($arItems as $arItem) {
                if ($SID = $arItem['IBLOCK_SECTION_ID']) {
                    $arSectionsIDs[] = $SID;
                }
            }
            if ($arSectionsIDs) {
                $arCacheParams = [
                    'TAG' => CPremierCache::GetIBlockCacheTag($arParams['IBLOCK_ID']),
                    'GROUP' => ['ID'],
                    'MULTI' => 'N',
                ];
                if ($arParams['SEF_URL_TEMPLATES'] && $arParams['SEF_URL_TEMPLATES']['section']) {
                    $arCacheParams['URL_TEMPLATE'] = $arParams['SEF_URL_TEMPLATES']['section'];
                }

                $arSections['ALL_SECTIONS'] = CPremierCache::CIBLockSection_GetList(
                    [
                        'SORT' => 'ASC',
                        'NAME' => 'ASC',
                        'CACHE' => $arCacheParams,
                    ],
                    ['ID' => $arSectionsIDs]
                );

                $bCheckRoot = false;
                foreach ($arSections['ALL_SECTIONS'] as $key => $arSection) {
                    if ($arSection['DEPTH_LEVEL'] > 1) {
                        $bCheckRoot = true;
                        $arSections['CHILD_SECTIONS'][$key] = $arSection;
                        unset($arSections['ALL_SECTIONS'][$key]);

                        $arFilter = ['IBLOCK_ID' => $arSection['IBLOCK_ID'], '<=LEFT_BORDER' => $arSection['LEFT_MARGIN'], '>=RIGHT_BORDER' => $arSection['RIGHT_MARGIN'], 'DEPTH_LEVEL' => 1];
                        $arSelect = ['ID', 'SORT', 'IBLOCK_ID', 'NAME', 'SECTION_PAGE_URL'];

                        $arCacheParams = [
                            'TAG' => CPremierCache::GetIBlockCacheTag($arParams['IBLOCK_ID']),
                            'MULTI' => 'N',
                        ];
                        if ($arParams['SEF_URL_TEMPLATES'] && $arParams['SEF_URL_TEMPLATES']['section']) {
                            $arCacheParams['URL_TEMPLATE'] = $arParams['SEF_URL_TEMPLATES']['section'];
                        }

                        $arParentSection = CPremierCache::CIBLockSection_GetList(
                            [
                                'SORT' => 'ASC',
                                'NAME' => 'ASC',
                                'CACHE' => $arCacheParams,
                            ],
                            $arFilter,
                            false,
                            $arSelect
                        );

                        $arSections['ALL_SECTIONS'][$arParentSection['ID']]['SECTION'] = $arParentSection;
                        $arSections['ALL_SECTIONS'][$arParentSection['ID']]['CHILD_IDS'][$arSection['ID']] = $arSection['ID'];

                        $arSections['PARENT_SECTIONS'][$arParentSection['ID']] = $arParentSection;
                    } else {
                        $arSections['ALL_SECTIONS'][$key]['SECTION'] = $arSection;
                        $arSections['PARENT_SECTIONS'][$key] = $arSection;
                    }
                }

                if ($bCheckRoot) {
                    // get root sections
                    $arFilter = ['IBLOCK_ID' => $arParams['IBLOCK_ID'], 'ACTIVE' => 'Y', 'DEPTH_LEVEL' => 1, 'ID' => array_keys($arSections['ALL_SECTIONS'])];
                    $arSelect = ['ID', 'SORT', 'IBLOCK_ID', 'NAME'];

                    $arCacheParams = [
                        'TAG' => CPremierCache::GetIBlockCacheTag($arParams['IBLOCK_ID']),
                    ];
                    if ($arParams['SEF_URL_TEMPLATES'] && $arParams['SEF_URL_TEMPLATES']['section']) {
                        $arCacheParams['URL_TEMPLATE'] = $arParams['SEF_URL_TEMPLATES']['section'];
                    }

                    $arRootSections = CPremierCache::CIBLockSection_GetList(
                        [
                            'SORT' => 'ASC',
                            'NAME' => 'ASC',
                            'CACHE' => $arCacheParams,
                        ],
                        $arFilter,
                        false,
                        $arSelect
                    );

                    foreach ($arRootSections as $arSection) {
                        $arSections['ALL_SECTIONS']['SORTED'][$arSection['ID']] = $arSections['ALL_SECTIONS'][$arSection['ID']];
                        unset($arSections['ALL_SECTIONS'][$arSection['ID']]);
                    }
                    foreach ($arSections['ALL_SECTIONS']['SORTED'] as $key => $arSection) {
                        $arSections['ALL_SECTIONS'][$key] = $arSection;
                    }
                    unset($arSections['ALL_SECTIONS']['SORTED']);
                }
            }
        }

        return $arSections;
    }

    public static function getMenuChildsExt($arParams, &$aMenuLinksExt, $bMenu = false)
    {
        if ($handler = SolutionFunctions::getCustomFunc(__FUNCTION__)) {
            call_user_func_array($handler, [$arParams, &$aMenuLinksExt, $bMenu]);

            return;
        }

        $catalog_id = Option::get('aspro.premier', 'CATALOG_IBLOCK_ID', CPremierCache::$arIBlocks[SITE_ID]['aspro_premier_catalog']['aspro_premier_catalog'][0]);
        $bIsCatalog = $arParams['IBLOCK_ID'] == $catalog_id;

        $arParams['CATALOG_IBLOCK_ID'] = $catalog_id;
        $arParams['IS_CATALOG_IBLOCK'] = $bIsCatalog;

        // event for manipulation store quantity block
        foreach (GetModuleEvents(PREMIER_MODULE_ID, 'BeforeAsproGetMenuChildsExt', true) as $arEvent) {
            ExecuteModuleEventEx($arEvent, [$arParams, &$aMenuLinksExt]);
        }

        $arSections = $arSectionsByParentSectionID = $arItemsBySectionID = [];
        if ($arParams['MENU_PARAMS']['MENU_SHOW_SECTIONS'] == 'Y') {
            $arSectionFilter = [
                'IBLOCK_ID' => $arParams['IBLOCK_ID'],
                'ACTIVE' => 'Y',
                'GLOBAL_ACTIVE' => 'Y',
                'ACTIVE_DATE' => 'Y',
                '<DEPTH_LEVEL' => static::GetFrontParametrValue('MAX_DEPTH_MENU'),
            ];
            if (array_key_exists('SECTION_FILTER', $arParams) && $arParams['SECTION_FILTER']) {
                $arSectionFilter = array_merge($arSectionFilter, $arParams['SECTION_FILTER']);
            }

            $arSectionSelect = [
                'ID',
                'SORT',
                'ACTIVE',
                'IBLOCK_ID',
                'NAME',
                'SECTION_PAGE_URL',
                'DEPTH_LEVEL',
                'IBLOCK_SECTION_ID',
                'PICTURE',
                'UF_REGION',
                'UF_TOP_SEO',
                'UF_SECTION_ICON',
                'UF_ICON',
                'UF_TRANSPARENT_PICTURE',
            ];
            if ($bIsCatalog) {
                $arSectionSelect = array_merge($arSectionSelect, ['UF_MENU_BANNER', 'UF_MENU_BRANDS', 'UF_CATALOG_ICON']);
            }
            if (array_key_exists('SECTION_SELECT', $arParams) && $arParams['SECTION_SELECT']) {
                $arSectionSelect = array_merge($arSectionSelect, $arParams['SECTION_SELECT']);
            }

            $arSections = CPremierCache::CIBlockSection_GetList(['SORT' => 'ASC', 'NAME' => 'ASC', 'CACHE' => ['TAG' => CPremierCache::GetIBlockCacheTag($arParams['IBLOCK_ID']), 'MULTI' => 'Y']], $arSectionFilter, false, $arSectionSelect);
            $arSectionsByParentSectionID = CPremierCache::GroupArrayBy($arSections, ['MULTI' => 'Y', 'GROUP' => ['IBLOCK_SECTION_ID']]);
        }

        if (!$bIsCatalog) {
            if ($arParams['MENU_PARAMS']['MENU_SHOW_ELEMENTS'] == 'Y') {
                $arElementFilter = [
                    'IBLOCK_ID' => $arParams['IBLOCK_ID'],
                    'ACTIVE' => 'Y',
                    'ACTIVE_DATE' => 'Y',
                    'INCLUDE_SUBSECTIONS' => 'Y',
                ];

                $arElementSelect = [
                    'ID',
                    'SORT',
                    'ACTIVE',
                    'IBLOCK_ID',
                    'NAME',
                    'DETAIL_PAGE_URL',
                    'DEPTH_LEVEL',
                    'IBLOCK_SECTION_ID',
                    'PROPERTY_LINK_REGION',
                ];

                $arItems = CPremierCache::CIBlockElement_GetList(['SORT' => 'ASC', 'NAME' => 'ASC', 'CACHE' => ['TAG' => CPremierCache::GetIBlockCacheTag($arParams['IBLOCK_ID']), 'MULTI' => 'Y']], $arElementFilter, false, false, $arElementSelect);

                // filter by region
                if ($arItems) {
                    foreach ($arItems as $key => $arItem) {
                        $arTmpProp = [];
                        $rsPropRegion = CIBlockElement::GetProperty($arItem['IBLOCK_ID'], $arItem['ID'], ['sort' => 'asc'], ['CODE' => 'LINK_REGION']);
                        while ($arPropRegion = $rsPropRegion->Fetch()) {
                            if ($arPropRegion['VALUE']) {
                                $arTmpProp[] = $arPropRegion['VALUE'];
                            }
                        }

                        $arItems[$key]['LINK_REGION'] = $arTmpProp;
                    }
                }

                if ($arParams['MENU_PARAMS']['MENU_SHOW_SECTIONS'] == 'Y') {
                    $arItemsBySectionID = CPremierCache::GroupArrayBy($arItems, ['MULTI' => 'Y', 'GROUP' => ['IBLOCK_SECTION_ID']]);
                }
            }
        }

        // event for manipulation store quantity block
        foreach (GetModuleEvents(PREMIER_MODULE_ID, 'OnAsproGetMenuChildsExt', true) as $arEvent) {
            ExecuteModuleEventEx($arEvent, [$arParams, &$aMenuLinksExt, $bMenu]);
        }

        if ($arSections) {
            static::getSectionChilds(false, $arSections, $arSectionsByParentSectionID, $arItemsBySectionID, $aMenuLinksExt, $bMenu);
        }

        if (!$bIsCatalog) {
            if ($arItems && ($arParams['MENU_PARAMS']['MENU_SHOW_SECTIONS'] != 'Y' || !$arSections)) {
                foreach ($arItems as $arItem) {
                    $arExtParam = ['FROM_IBLOCK' => 1, 'DEPTH_LEVEL' => 1, 'SORT' => $arItem['SORT']];
                    if (isset($arItem['LINK_REGION'])) {
                        $arExtParam['LINK_REGION'] = $arItem['LINK_REGION'];
                    }
                    $aMenuLinksExt[] = [$arItem['NAME'], $arItem['DETAIL_PAGE_URL'], [], $arExtParam];
                }
            }
        }

        // event for manipulation store quantity block
        foreach (GetModuleEvents(PREMIER_MODULE_ID, 'AfterAsproGetMenuChildsExt', true) as $arEvent) {
            ExecuteModuleEventEx($arEvent, [$arParams, &$aMenuLinksExt, $bMenu]);
        }
    }

    public static function replaceMenuChilds(&$arResult, $arParams)
    {
        global $arTheme;

        $replaceType = $arTheme['MEGA_MENU_TYPE']['DEPENDENT_PARAMS']['REPLACE_TYPE']['VALUE'];
        $arMegaLinks = $arMegaItems = [];

        $menuIblockId = CPremierCache::$arIBlocks[SITE_ID]['aspro_premier_catalog']['aspro_premier_megamenu'][0];
        if ($menuIblockId) {
            $arMenuSections = CPremierCache::CIblockSection_GetList(
                [
                    'SORT' => 'ASC',
                    'NAME' => 'ASC',
                    'CACHE' => [
                        'TAG' => CPremierCache::GetIBlockCacheTag($menuIblockId),
                        'GROUP' => ['DEPTH_LEVEL'],
                        'MULTI' => 'Y',
                    ],
                ],
                [
                    'ACTIVE' => 'Y',
                    'GLOBAL_ACTIVE' => 'Y',
                    'IBLOCK_ID' => $menuIblockId,
                    '<=DEPTH_LEVEL' => TSolution::getFrontParametrValue('MAX_DEPTH_MENU'),
                ],
                false,
                [
                    'ID',
                    'NAME',
                    'IBLOCK_SECTION_ID',
                    'DEPTH_LEVEL',
                    'PICTURE',
                    'UF_MENU_LINK',
                    'UF_MEGA_MENU_LINK',
                    'UF_CATALOG_ICON',
                    'UF_TRANSPARENT_PICTURE',
                ]
            );

            ksort($arMenuSections);

            if ($arMenuSections) {
                $cur_page = $GLOBALS['APPLICATION']->GetCurPage(true);
                $cur_page_no_index = $GLOBALS['APPLICATION']->GetCurPage(false);
                $some_selected = false;
                $bMultiSelect = $arParams['ALLOW_MULTI_SELECT'] === 'Y';

                foreach ($arMenuSections as $depth => $arLinks) {
                    foreach ($arLinks as $arLink) {
                        $url = trim($arLink['UF_MEGA_MENU_LINK']);
                        $url = $url ? $url : trim($arLink['UF_MENU_LINK']);
                        if (
                            (
                                $depth == 1
                                && strlen($url)
                            )
                            || $depth > 1
                        ) {
                            $arMegaItem = [
                                'TEXT' => htmlspecialcharsbx($arLink['NAME']),
                                'NAME' => htmlspecialcharsbx($arLink['NAME']),
                                'LINK' => strlen($url) ? $url : 'javascript:;',
                                'SECTION_PAGE_URL' => strlen($url) ? $url : 'javascript:;',
                                'URL' => $url,
                                'SELECTED' => false,
                                'PARAMS' => [
                                    'SORT' => $arLink['SORT'],
                                    'PICTURE' => $arLink['PICTURE'],
                                    'ICON' => $arLink['UF_CATALOG_ICON'],
                                    'TRANSPARENT_PICTURE' => $arLink['UF_TRANSPARENT_PICTURE'],
                                ],
                                'CHILD' => [],
                            ];

                            if ($arLink['PICTURE']) {
                                $arMegaItem['IMAGES']['src'] = CFile::GetPath($arLink['PICTURE']);
                            }

                            $arMegaItems[$arLink['ID']] = &$arMegaItem;

                            if ($depth > 1) {
                                if (
                                    strlen($url)
                                    && ($bMultiSelect || !$some_selected)
                                ) {
                                    $arMegaItem['SELECTED'] = CMenu::IsItemSelected($url, $cur_page, $cur_page_no_index);
                                }

                                if ($arMegaItems[$arLink['IBLOCK_SECTION_ID']]) {
                                    $arMegaItems[$arLink['IBLOCK_SECTION_ID']]['IS_PARENT'] = 1;
                                    $arMegaItems[$arLink['IBLOCK_SECTION_ID']]['CHILD'][] = &$arMegaItems[$arLink['ID']];
                                }
                            } else {
                                $arMegaLinks[] = &$arMegaItems[$arLink['ID']];
                            }

                            unset($arMegaItem);
                        }
                    }
                }
            }
        }

        if ($arMegaLinks) {
            foreach ($arResult as $key => $arItem) {
                foreach ($arMegaLinks as $arLink) {
                    if ($arItem['LINK'] == $arLink['LINK']) {
                        if (
                            $arResult[$key]['PARAMS']['FROM_IBLOCK']
                            && !empty($arLink['CHILD'])
                        ) {
                            foreach ($arLink['CHILD'] as &$arLinkChild) {
                                $arLinkChild['PARAMS']['FROM_IBLOCK'] = 1;
                            }
                            unset($arLinkChild);
                        }
                        if ($replaceType == 'REPLACE') {
                            if ($arResult[$key]['PARAMS']['MEGA_MENU_CHILDS']) {
                                array_splice($arResult, $key, 1, $arLink['CHILD']);
                            } else {
                                $arResult[$key]['CHILD'] = &$arLink['CHILD'];
                                $arResult[$key]['IS_PARENT'] = boolval($arLink['CHILD']);
                            }
                        } else {
                            if ($arResult[$key]['PARAMS']['MEGA_MENU_CHILDS']) {
                                $arLink['CHILD'] = static::CompareMenuItems($arResult[$key]['CHILD'] ?? [], $arLink['CHILD']);
                                array_splice($arResult, $key, 1, $arLink['CHILD']);
                            } else {
                                $arResult[$key]['CHILD'] = static::CompareMenuItems($arResult[$key]['CHILD'] ?? [], $arLink['CHILD']);
                                $arResult[$key]['IS_PARENT'] = boolval($arResult[$key]['CHILD']);
                            }
                        }
                    }
                }
            }
        }
    }

    public static function CompareMenuItems($parentMenu, $childMenu)
    {
        $arMenuEnd = $childMenu;
        foreach ((array)$parentMenu as &$parentLink) {
            foreach ($childMenu as $childKey => $childLink) {
                if ($childLink['LINK'] == $parentLink['LINK']) {
                    $parentLink['NAME'] = $parentLink['TEXT'] = $childLink['NAME'];

                    if ($childLink['PARAMS']['PICTURE'] && isset($parentLink['PARAMS']['PICTURE'])) {
                        $parentLink['PARAMS']['PICTURE'] = $childLink['PARAMS']['PICTURE'];
                    }

                    if ($childLink['PARAMS']['SORT'] && isset($parentLink['PARAMS']['SORT'])) {
                        $parentLink['PARAMS']['SORT'] = $childLink['PARAMS']['SORT'];
                    }

                    if ($childLink['CHILD']) {
                        if ($parentLink['CHILD']) {
                            $parentLink['CHILD'] = static::CompareMenuItems($parentLink['CHILD'], $childLink['CHILD']);
                        } else {
                            $parentLink['CHILD'] = $childLink['CHILD'];
                        }
                    }
                    unset($arMenuEnd[$childKey]);

                    if ($parentLink['CHILD'] && count($parentLink['CHILD']) > 1) {
                        Collection::sortByColumn(
                            $parentLink['CHILD'],
                            'PARAMS',
                            function ($params) {
                                $result = isset($params['SORT']) ? $params['SORT'] : 500;

                                return $result;
                            }
                        );
                    }
                }
            }
        }

        if ($arMenuEnd) {
            $parentMenu = array_merge((array)$parentMenu, $arMenuEnd);
        }

        $parentMenu = is_array($parentMenu) ? $parentMenu : [];

        Collection::sortByColumn(
            $parentMenu,
            'PARAMS',
            function ($params) {
                $result = isset($params['SORT']) ? $params['SORT'] : 500;

                return $result;
            }
        );
        unset($parentLink);

        return $parentMenu;
    }

    public static function getChainNeighbors($curSectionID, $chainPath)
    {
        static $arSections, $arSectionsIDs, $arSubSections;
        $arResult = [];

        if ($arSections === null) {
            $arSections = $arSectionsIDs = $arSubSections = [];
            $IBLOCK_ID = false;
            $nav = CIBlockSection::GetNavChain(false, $curSectionID, ['ID', 'IBLOCK_ID', 'IBLOCK_SECTION_ID', 'SECTION_PAGE_URL']);
            while($ar = $nav->GetNext()) {
                $arSections[] = $ar;
                $arSectionsIDs[] = ($ar['IBLOCK_SECTION_ID'] ? $ar['IBLOCK_SECTION_ID'] : 0);
                $IBLOCK_ID = $ar['IBLOCK_ID'];
            }

            if ($arSectionsIDs) {
                $arSubSectionsFilter = ['ACTIVE' => 'Y', 'GLOBAL_ACTIVE' => 'Y', 'IBLOCK_ID' => $IBLOCK_ID, 'SECTION_ID' => $arSectionsIDs];
                $resSubSection = CIBlockSection::GetList(['SORT' => 'ASC'], static::makeSectionFilterInRegion($arSubSectionsFilter), false, ['ID', 'NAME', 'IBLOCK_SECTION_ID', 'SECTION_PAGE_URL']);
                while($arSubSection = $resSubSection->GetNext()) {
                    $arSubSection['IBLOCK_SECTION_ID'] = ($arSubSection['IBLOCK_SECTION_ID'] ? $arSubSection['IBLOCK_SECTION_ID'] : 0);
                    $arSubSections[$arSubSection['IBLOCK_SECTION_ID']][] = $arSubSection;
                }

                if (in_array(0, $arSectionsIDs)) {
                    $arSubSectionsFilter = ['ACTIVE' => 'Y', 'GLOBAL_ACTIVE' => 'Y', 'IBLOCK_ID' => $IBLOCK_ID, 'SECTION_ID' => false];
                    $resSubSection = CIBlockSection::GetList(['SORT' => 'ASC'], static::makeSectionFilterInRegion($arSubSectionsFilter), false, ['ID', 'NAME', 'IBLOCK_SECTION_ID', 'SECTION_PAGE_URL']);
                    while($arSubSection = $resSubSection->GetNext()) {
                        $arSubSections[$arSubSection['IBLOCK_SECTION_ID']][] = $arSubSection;
                    }
                }
            }
        }

        if ($arSections && strlen($chainPath)) {
            foreach ($arSections as $arSection) {
                if ($arSection['SECTION_PAGE_URL'] == $chainPath) {
                    if ($arSubSections[$arSection['IBLOCK_SECTION_ID']]) {
                        foreach ($arSubSections[$arSection['IBLOCK_SECTION_ID']] as $arSubSection) {
                            if ($curSectionID !== $arSubSection['ID']) {
                                $arResult[] = ['NAME' => $arSubSection['NAME'], 'LINK' => $arSubSection['SECTION_PAGE_URL']];
                            }
                        }
                    }
                    break;
                }
            }
        }

        return $arResult;
    }

    public static function ShowPageType($type = 'indexblocks', $subtype = '', $template = '', $bRestart = '', $bLoadAjax = false)
    {
        global $APPLICATION, $arTheme;
        global $is404, $arSite, $isMenu, $isForm, $isBlog, $isCabinet, $isIndex, $bActiveTheme, $isCatalog;

        $path = $_SERVER['DOCUMENT_ROOT'].SITE_TEMPLATE_PATH.'/page_blocks/'.$type.'_';
        $file = null;
        $bShowBlock = $type === 'header_counter';

        if ((is_array($arTheme) && $arTheme) || $bShowBlock) {
            switch($type):
                case 'mainpage':
                    if ($bRestart && $subtype) {
                        static::checkRestartBuffer(true, $subtype);
                        $GLOBALS['NavNum'] = 0;
                    }

                    $path = str_replace('//', '/', $_SERVER['DOCUMENT_ROOT'].'/'.SITE_DIR.'include/'.$type.'/components/'.$subtype.'/');
                    $file = $path.$template.'.php';
                    break;
                case 'search_title_component':
                    if ($GLOBALS['USE_FIXED_SEARCH'] ?? false) {
                        $options['TEMPLATE'] = 'fixed';
                        $options['POSTFIX_ID'] = '_fixed-desktop';
                        include $_SERVER['DOCUMENT_ROOT'].SITE_DIR.'/include/header/search.title.php';
                    }
                    break;
                case 'auth_component':
                    $path = str_replace('//', '/', $_SERVER['DOCUMENT_ROOT'].'/'.SITE_DIR.'include/footer/');
                    $file = $path.'auth.php';
                    break;
                case 'header_counter':
                    $bPageSpeedTest = static::isPageSpeedTest();
                    if (!$bPageSpeedTest) {
                        $path = str_replace('//', '/', $_SERVER['DOCUMENT_ROOT'].'/'.SITE_DIR.'include/header/');
                        $file = $path.'body_above_counter.php';
                    }
                    break;
                case 'bottom_counter':
                    $bPageSpeedTest = static::isPageSpeedTest();
                    if (!$bPageSpeedTest) {
                        $path = str_replace('//', '/', $_SERVER['DOCUMENT_ROOT'].'/'.SITE_DIR.'include/');
                        $file = $path.'invis-counter.php';
                    }
                    break;
                case 'page_width':
                    $APPLICATION->SetAdditionalCSS(SITE_TEMPLATE_PATH.'/css/width-'.$arTheme['PAGE_WIDTH']['VALUE'].'.css');
                    break;
                case 'left_block':
                    $file = $path.$arTheme['LEFT_BLOCK']['VALUE'].'.php';
                    break;
                case 'footer':
                    if (static::IsBasketPage() || static::IsOrderPage()) {
                        // $APPLICATION->SetAdditionalCSS(SITE_TEMPLATE_PATH.'/css/footer-simple.css');
                        $file = $_SERVER['DOCUMENT_ROOT'].SITE_TEMPLATE_PATH.'/page_blocks/'.$type.'_simple_'.$arTheme['FOOTER_SIMPLE']['VALUE'].'.php';
                    } else {
                        $file = $path.(isset($arTheme['FOOTER_TYPE']['VALUE']) && $arTheme['FOOTER_TYPE']['VALUE'] ? $arTheme['FOOTER_TYPE']['VALUE'] : $arTheme['FOOTER_TYPE']).'.php';
                    }

                    if ($isIndex) {
                        Aspro\Premier\Scheme\Organization::getInstance()->show();
                    }

                    break;
                case 'header':
                    if (static::IsBasketPage() || static::IsOrderPage()) {
                        $APPLICATION->SetAdditionalCSS(SITE_TEMPLATE_PATH.'/css/header-simple.css');
                        $file = $_SERVER['DOCUMENT_ROOT'].SITE_TEMPLATE_PATH.'/page_blocks/'.$type.'_simple_'.$arTheme['HEADER_SIMPLE']['VALUE'].'.php';
                    } else {
                        $file = $path.$arTheme['HEADER_TYPE']['VALUE'].'.php';
                    }
                    break;
                case 'header_fixed':
                    if (!static::IsBasketPage() && !static::IsOrderPage()) {
                        $file = $path.$arTheme['TOP_MENU_FIXED']['DEPENDENT_PARAMS']['HEADER_FIXED']['VALUE'].'.php';
                    }
                    break;
                case 'header_mobile':
                    $file = $path.$arTheme['HEADER_MOBILE']['VALUE'].'.php';
                    break;
                case 'header_mobile_menu':
                    $file = $path.$arTheme['HEADER_MOBILE_MENU']['VALUE'].'.php';
                    break;
                case 'page_title':
                    $file = $path.$arTheme['PAGE_TITLE']['VALUE'].'.php';
                    break;
                case 'left_column':
                    $path = $_SERVER['DOCUMENT_ROOT'].SITE_TEMPLATE_PATH.'/page_blocks/header_left_column';
                    $file = file_exists($path.'_custom.php') ? $path.'_custom.php' : $path.'.php';
                    break;
                case 'indexblocks':
                    global $arMainPageOrder;

                    $mainpage = Aspro\Premier\Mainpage\Factory::create();
                    $arMainPageOrder = $mainpage->getOrder();

                    $file = $mainpage->getFilePath();
                    break;
                default:
                    $path = str_replace('//', '/', $_SERVER['DOCUMENT_ROOT'].'/'.SITE_DIR.$type);
                    $file = $path.'_'.$arTheme['INDEX_TYPE']['VALUE'].'.php';
                    break;
            endswitch;

            if ($type === 'footer') {
                @include_once str_replace('//', '/', $_SERVER['DOCUMENT_ROOT'].'/'.SITE_DIR.'include/footer/above_footer.php');
            }

            if ($file) {
                @include_once $file;
            }

            if ($type === 'footer') {
                @include_once str_replace('//', '/', $_SERVER['DOCUMENT_ROOT'].'/'.SITE_DIR.'include/footer/under_footer.php');
                $checkProperty = SolutionFunctions::checkProperty($APPLICATION->GetProperty('NAME_BUTTON_DOWNLOAD'), $APPLICATION->GetProperty('URL_BUTTON_DOWNLOAD'));
                if ($checkProperty) {
                    $GLOBALS['APPLICATION']->AddViewContent('cowl_buttons', $checkProperty);
                }
            }

            if ($type === 'header') {
                @include_once str_replace('//', '/', $_SERVER['DOCUMENT_ROOT'].'/'.SITE_DIR.'include/header/under_header.php');
            }

            if ($bRestart && $subtype) {
                static::checkRestartBuffer(true, $subtype);
            }
        }
    }

    public static function ShowLogo($arParams = [])
    {
        global $arSite;
        $arTheme = static::GetFrontParametrsValues(SITE_ID);

        $arParams = is_array($arParams) ? $arParams : [];
        $isWhite = array_key_exists('IS_WHITE', $arParams) && $arParams['IS_WHITE'];

        $text = '<a class="menu-light-icon-fill banner-light-icon-fill flexbox flexbox--justify-center flexbox--align-center height-100 width-100" href="'.SITE_DIR.'">';
        $logoOptionCode = 'LOGO_IMAGE'.($isWhite ? '_WHITE' : '');

        $arImg = static::unserialize(Option::get(PREMIER_MODULE_ID, $logoOptionCode, serialize([]))) ?: ($isWhite ? static::unserialize(Option::get(PREMIER_MODULE_ID, 'LOGO_IMAGE', serialize([]))) : []);

        if ($arImg) {
            $text .= '<img src="'.CFile::GetPath($arImg[0]).'" alt="'.$arSite['SITE_NAME'].'" title="'.$arSite['SITE_NAME'].'" data-src="" class="img-responsive" />';
        } elseif (static::checkContentFile(SITE_DIR.'/include/logo_svg.php')) {
            $text .= File::getFileContents($_SERVER['DOCUMENT_ROOT'].SITE_DIR.'/include/logo_svg.php');
        } else {
            $text .= '<img src="'.$arTheme[$logoOptionCode].'" alt="'.$arSite['SITE_NAME'].'" title="'.$arSite['SITE_NAME'].'" data-src="" class="img-responsive" />';
        }
        $text .= '</a>';

        return $text;
    }

    public static function getLogoStub()
    {
        static $result;

        if (!isset($result)) {
            $result = static::ShowLogo();
        }

        return $result;
    }

    public static function ShowBufferedLogo()
    {
        static $iCalledID;
        ++$iCalledID;

        $bComposite = static::IsCompositeEnabled();

        // if composite is enabled than show default dark logo in stub
        if ($bComposite) {
            $id = 'header-buffered-logo'.$iCalledID;
            Bitrix\Main\Page\Frame::getInstance()->startDynamicWithID($id);
        }

        $GLOBALS['APPLICATION']->AddBufferContent(['CPremier', 'GetBufferedLogo']);

        if ($bComposite) {
            Bitrix\Main\Page\Frame::getInstance()->finishDynamicWithID($id, static::getLogoStub());
        }
    }

    public static function GetBufferedLogo()
    {
        $logoColor = $GLOBALS['APPLICATION']->GetPageProperty('HEADER_LOGO') ?: 'dark';

        return static::ShowLogo(['IS_WHITE' => $logoColor === 'light']);
    }

    public static function ShowBufferedFixedLogo()
    {
        static $iCalledID;
        ++$iCalledID;

        $bComposite = static::IsCompositeEnabled();

        // if composite is enabled than show default dark logo in stub
        if ($bComposite) {
            $id = 'header-buffered-fixed-logo'.$iCalledID;
            Bitrix\Main\Page\Frame::getInstance()->startDynamicWithID($id);
        }

        $GLOBALS['APPLICATION']->AddBufferContent(['CPremier', 'GetBufferedFixedLogo']);

        if ($bComposite) {
            Bitrix\Main\Page\Frame::getInstance()->finishDynamicWithID($id, static::getLogoStub());
        }
    }

    public static function GetBufferedFixedLogo()
    {
        $logoColor = $GLOBALS['APPLICATION']->GetPageProperty('HEADER_FIXED_LOGO') ?: 'dark';

        return static::ShowLogo(['IS_WHITE' => $logoColor === 'light']);
    }

    public static function ShowBufferedMobileLogo()
    {
        static $iCalledID;
        ++$iCalledID;

        $bComposite = static::IsCompositeEnabled();

        // if composite is enabled than show default dark logo in stub
        if ($bComposite) {
            $id = 'header-buffered-mobile-logo'.$iCalledID;
            Bitrix\Main\Page\Frame::getInstance()->startDynamicWithID($id);
        }

        $GLOBALS['APPLICATION']->AddBufferContent(['CPremier', 'GetBufferedMobileLogo']);

        if ($bComposite) {
            Bitrix\Main\Page\Frame::getInstance()->finishDynamicWithID($id, static::getLogoStub());
        }
    }

    public static function GetBufferedMobileLogo()
    {
        $logoColor = $GLOBALS['APPLICATION']->GetPageProperty('HEADER_MOBILE_LOGO') ?: 'dark';

        return static::ShowLogo(['IS_WHITE' => $logoColor === 'light']);
    }

    public static function showIconSvg($class = 'phone', $path, $title = '', $class_icon = '', $show_wrapper = true)
    {
        $text = '';
        if (static::checkContentFile($path)) {
            static $svg_call;
            $iSvgID = ++$svg_call;

            $content = File::getFileContents(SvgSprite::getFullPath($path));

            if ($show_wrapper) {
                $text = '<i class="svg inline '.$class_icon.' svg-inline-'.$class.'" aria-hidden="true" '.($title ? 'title="'.$title.'"' : '').'>';
            }

            $text .= str_replace('markID', $iSvgID, $content);

            if ($show_wrapper) {
                $text .= '</i>';
            }
        }

        return $text;
    }

    public static function showSpriteIconSvg($fullPath, $class = '', $arOptions = [])
    {
        $width = ($arOptions['WIDTH'] ? 'width="'.$arOptions['WIDTH'].'"' : '');
        $height = ($arOptions['HEIGHT'] ? 'height="'.$arOptions['HEIGHT'].'"' : '');
        $viewbox = (isset($arOptions['VIEWBOX']) && $arOptions['VIEWBOX'] ? 'viewbox="'.$arOptions['VIEWBOX'].'"' : '');
        if (!isset($arOptions['INLINE']) || $arOptions['INLINE'] !== 'N') {
            $class .= ' inline ';
        }

        $path = $fullPath;
        if(strpos($fullPath, '#') && $hash = substr($fullPath, strpos($fullPath, '#'))) {
            $path = str_replace($hash, '', $fullPath);
        }

        $fileChangeTime = filemtime($_SERVER['DOCUMENT_ROOT'].$path);

        return '<i class="svg inline '.$class.'" aria-hidden="true"><svg '.$width.' '.$height.' '.$viewbox.'><use xlink:href="'.$path.'?'.$fileChangeTime.$hash.'"></use></svg></i>';
    }

    public static function getSvgSizeFromName($name, $default = ['WIDTH' => 10, 'HEIGHT' => 10])
    {
        $sizeSvg = [];
        $arName = explode('-', $name);
        $bSizeFromName = count($arName) > 1;

        if ($bSizeFromName) {
            $sizeSvg['HEIGHT'] = (int) array_pop($arName);
            $sizeSvg['WIDTH'] = (int) array_pop($arName);
        } else {
            $sizeSvg = $default;
        }

        return $sizeSvg;
    }

    public static function checkVersionModule($version = '1.0.0', $module = 'catalog')
    {
        if ($info = CModule::CreateModuleObject($module)) {
            if (!CheckVersion($version, $info->MODULE_VERSION)) {
                return true;
            }
        }

        return false;
    }

    public static function setPropsValue(array $arProp): string
    {
        return "[{$arProp['ID']}] {$arProp['NAME']} ({$arProp['CODE']})";
    }

    public static function getActualParamsValue($arTab, $arOption, $path, $field = 'ELEMENTS')
    {
        if (isset($arOption['LIST'])) {
            $optionList = $arOption['LIST'];

            // get site template
            $arTemplate = static::GetSiteTemplate($arTab['SITE_ID']);
            if ($arTemplate && $arTemplate['PATH']) {
                if ($arPageBlocks = static::GetComponentTemplatePageBlocks($arTemplate['PATH'].$path)) {
                    foreach ($arOption['LIST'] as $key_list => $arValue) {
                        if (isset($arPageBlocks[$field][$key_list]))
                        ;
                        else {
                            unset($arOption['LIST'][$key_list]);
                        }
                    }
                }
                $optionList = $arOption['LIST'];
            }

            return $optionList;
        } else {
            return [];
        }
    }

    public static function CheckColor($strColor)
    {
        $strColor = substr(str_replace('#', '', $strColor), 0, 6);
        $strColor = base_convert(base_convert($strColor, 16, 2), 2, 16);
        for($i = 0, $l = 6 - (function_exists('mb_strlen') ? mb_strlen($strColor) : strlen($strColor)); $i < $l; ++$i) {
            $strColor = '0'.$strColor;
        }

        return $strColor;
    }

    public static function checkAjaxRequest()
    {
        return
            (
                isset($_SERVER['HTTP_X_REQUESTED_WITH'])
                && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest'
            )
            || (
                (isset($_REQUEST['ajax']) && strtolower($_REQUEST['ajax']) == 'y')
                || (isset($_REQUEST['ajax_get']) && strtolower($_REQUEST['ajax_get']) == 'y')
            )
        ;
    }

    public static function checkRequestBlock($block = '')
    {
        $cacheID = false;
        if ($block) {
            $context = Bitrix\Main\Context::getCurrent();
            $request = $context->getRequest();

            if ($request->getQuery('BLOCK') == $block) {
                $url = $request->getRequestUri();
                preg_match('/PAGEN_(.+)=/', $url, $match);
                if ($numberPage = $match[1]) {
                    $pagen = $request->getQuery('PAGEN_'.$numberPage) ?? $request->getQuery('PAGEN_1');
                    $cacheID = $block.$pagen;
                }
            }
        }

        return $cacheID;
    }

    protected function getBitrixEdition()
    {
        $edition = 'UNKNOWN';

        if (CModule::IncludeModule('main')) {
            include_once $_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/classes/general/update_client.php';
            $arUpdateList = CUpdateClient::GetUpdatesList($errorMessage = '', 'ru', 'Y');
            if (array_key_exists('CLIENT', $arUpdateList) && $arUpdateList['CLIENT'][0]['@']['LICENSE']) {
                $edition = $arUpdateList['CLIENT'][0]['@']['LICENSE'];
            }
        }

        return $edition;
    }

    protected function removeDirectory($dir)
    {
        if ($objs = glob($dir.'/*')) {
            foreach ($objs as $obj) {
                if (is_dir($obj)) {
                    static::removeDirectory($obj);
                } else {
                    if (!@unlink($obj)) {
                        if (chmod($obj, 0777)) {
                            @unlink($obj);
                        }
                    }
                }
            }
        }
        if (!@rmdir($dir)) {
            if (chmod($dir, 0777)) {
                @rmdir($dir);
            }
        }
    }

    public static function get_file_info($fileID)
    {
        $file = CFile::GetFileArray($fileID);
        $pos = strrpos($file['FILE_NAME'], '.');
        $file['FILE_NAME'] = substr($file['FILE_NAME'], $pos);
        if (!$file['FILE_SIZE']) {
            // bx bug in some version
            $file['FILE_SIZE'] = filesize($_SERVER['DOCUMENT_ROOT'].$file['SRC']);
        }
        $frm = explode('.', $file['FILE_NAME']);
        $frm = $frm[1];
        if ($frm == 'doc' || $frm == 'docx') {
            $type = 'doc';
        } elseif ($frm == 'xls' || $frm == 'xlsx') {
            $type = 'xls';
        } elseif ($frm == 'jpg' || $frm == 'jpeg') {
            $type = 'jpg';
        } elseif ($frm == 'png') {
            $type = 'png';
        } elseif ($frm == 'ppt') {
            $type = 'ppt';
        } elseif ($frm == 'tif') {
            $type = 'tif';
        } elseif ($frm == 'txt') {
            $type = 'txt';
        } elseif ($frm == 'rtf') {
            $type = 'rtf';
        } elseif ($frm == 'pdf') {
            $type = 'pdf';
        } else {
            $type = 'none';
        }

        return $arr = ['TYPE' => $type, 'FILE_SIZE' => $file['FILE_SIZE'], 'SRC' => $file['SRC'], 'DESCRIPTION' => $file['DESCRIPTION'], 'ORIGINAL_NAME' => $file['ORIGINAL_NAME']];
    }

    public static function filesize_format($filesize)
    {
        $formats = [GetMessage('CT_NAME_b'), GetMessage('CT_NAME_KB'), GetMessage('CT_NAME_MB'), GetMessage('CT_NAME_GB'), GetMessage('CT_NAME_TB')];
        $format = 0;
        while($filesize > 1024 && count($formats) != ++$format) {
            $filesize = round($filesize / 1024, 1);
        }
        $formats[] = GetMessage('CT_NAME_TB');

        return $filesize.' '.$formats[$format];
    }

    public static function getChilds($input, &$start = 0, $level = 0)
    {
        $arIblockItemsMD5 = [];

        if (!$level) {
            $lastDepthLevel = 1;
            if ($input && is_array($input)) {
                foreach ($input as $i => $arItem) {
                    if ($arItem['DEPTH_LEVEL'] > $lastDepthLevel) {
                        if ($i > 0) {
                            if (!$input[$i - 1]['IS_PARENT']) {
                                $input[$i - 1]['NO_PARENT'] = false;
                            }
                            $input[$i - 1]['IS_PARENT'] = 1;
                        }
                    }
                    $lastDepthLevel = $arItem['DEPTH_LEVEL'];
                }
            }
        }

        $childs = [];
        $count = count((array) $input);
        for($i = $start; $i < $count; ++$i) {
            $item = $input[$i];
            if (!isset($item)) {
                continue;
            }
            if ($level > $item['DEPTH_LEVEL'] - 1) {
                break;
            } else {
                if (!empty($item['IS_PARENT'])) {
                    ++$i;
                    $item['CHILD'] = static::getChilds($input, $i, $level + 1);
                    --$i;
                }

                $childs[] = $item;
            }
        }
        $start = $i;

        if (is_array($childs)) {
            foreach ($childs as $j => $item) {
                if ($item['PARAMS']) {
                    $md5 = md5($item['TEXT'].$item['LINK'].$item['SELECTED'].$item['PERMISSION'].$item['ITEM_TYPE'].$item['IS_PARENT'].serialize($item['ADDITIONAL_LINKS']).serialize($item['PARAMS']));

                    // check if repeat in one section chids list
                    if (isset($arIblockItemsMD5[$md5][$item['PARAMS']['DEPTH_LEVEL']])) {
                        if (isset($arIblockItemsMD5[$md5][$item['PARAMS']['DEPTH_LEVEL']][$level]) || ($item['DEPTH_LEVEL'] === 1 && !$level)) {
                            unset($childs[$j]);
                            continue;
                        }
                    }
                    if (!isset($arIblockItemsMD5[$md5])) {
                        $arIblockItemsMD5[$md5] = [$item['PARAMS']['DEPTH_LEVEL'] => [$level => true]];
                    } else {
                        $arIblockItemsMD5[$md5][$item['PARAMS']['DEPTH_LEVEL']][$level] = true;
                    }
                }
            }
        }

        if (!$level) {
            $arIblockItemsMD5 = [];
        }

        return $childs;
    }

    public static function getChilds2($input, &$start = 0, $level = 0)
    {
        static $arIblockItemsMD5 = [];

        if (!$level) {
            $lastDepthLevel = 1;
            if ($input && is_array($input)) {
                foreach ($input as $i => $arItem) {
                    if ($arItem['DEPTH_LEVEL'] > $lastDepthLevel) {
                        if ($i > 0) {
                            $input[$i - 1]['IS_PARENT'] = 1;
                        }
                    }
                    $lastDepthLevel = $arItem['DEPTH_LEVEL'];
                }
            }
        }

        $childs = [];
        $count = count($input);
        for($i = $start; $i < $count; ++$i) {
            $item = $input[$i];
            if (!isset($item)) {
                continue;
            }
            if ($level > $item['DEPTH_LEVEL'] - 1) {
                break;
            } else {
                if (!empty($item['IS_PARENT'])) {
                    ++$i;
                    $item['CHILD'] = static::getChilds2($input, $i, $level + 1);
                    --$i;
                }

                $childs[] = $item;
            }
        }
        $start = $i;

        if (is_array($childs)) {
            foreach ($childs as $j => $item) {
                if ($item['PARAMS']) {
                    $md5 = md5($item['TEXT'].$item['LINK'].$item['SELECTED'].$item['PERMISSION'].$item['ITEM_TYPE'].$item['IS_PARENT'].serialize($item['ADDITIONAL_LINKS']).serialize($item['PARAMS']));
                    if (isset($arIblockItemsMD5[$md5][$item['PARAMS']['DEPTH_LEVEL']])) {
                        if (isset($arIblockItemsMD5[$md5][$item['PARAMS']['DEPTH_LEVEL']][$level]) || ($item['DEPTH_LEVEL'] === 1 && !$level)) {
                            unset($childs[$j]);
                            continue;
                        }
                    }
                    if (!isset($arIblockItemsMD5[$md5])) {
                        $arIblockItemsMD5[$md5] = [$item['PARAMS']['DEPTH_LEVEL'] => [$level => true]];
                    } else {
                        $arIblockItemsMD5[$md5][$item['PARAMS']['DEPTH_LEVEL']][$level] = true;
                    }
                }
            }
        }

        if ($GLOBALS['arTheme']['USE_REGIONALITY']['DEPENDENT_PARAMS']['REGIONALITY_FILTER_ITEM']['VALUE'] === 'Y') {
            if ($arRegion = Regionality::getCurrentRegion()) {
                if (is_array($childs)) {
                    foreach ($childs as $i => $item) {
                        if ($item['PARAMS'] && isset($item['PARAMS']['LINK_REGION'])) {
                            if ($item['PARAMS']['LINK_REGION']) {
                                if (!in_array($arRegion['ID'], $item['PARAMS']['LINK_REGION'])) {
                                    unset($childs[$i]);
                                }
                            } else {
                                unset($childs[$i]);
                            }
                        }
                    }
                }
            }
        }

        if (!$level) {
            $arIblockItemsMD5 = [];
        }

        return $childs;
    }

    public static function sort_sections_by_field($arr, $name)
    {
        $count = count($arr);
        for($i = 0; $i < $count; ++$i) {
            for($j = 0; $j < $count; ++$j) {
                if (strtoupper($arr[$i]['NAME']) < strtoupper($arr[$j]['NAME'])) {
                    $tmp = $arr[$i];
                    $arr[$i] = $arr[$j];
                    $arr[$j] = $tmp;
                }
            }
        }

        return $arr;
    }

    public static function showBgImage($siteID, $arTheme)
    {
        global $APPLICATION;

        if ($arTheme['SHOW_BG_BLOCK'] == 'Y') {
            $arBanner = static::checkBgImage($siteID);

            if ($arBanner) {
                $image = CFile::GetFileArray($arBanner['PREVIEW_PICTURE']);
                $class = 'bg_image_site opacity1';
                if ($arBanner['PROPERTY_FIXED_BANNER_VALUE'] == 'Y') {
                    $class .= ' fixed';
                }
                if (static::IsMainPage()) {
                    $class .= ' opacity';
                }
                echo '<span class=\''.$class.'\' style=\'background-image:url('.$image['SRC'].');\'></span>';

                global $showBgBanner;
                $showBgBanner = true;
            }
        }

        return true;
    }

    public static function checkBgImage($siteID)
    {
        global $APPLICATION;
        static $arBanner;

        if ($arBanner === null) {
            $bgIbockID = (CPremierCache::$arIBlocks[$siteID]['aspro_premier_content']['aspro_premier_bg_images'][0] ? CPremierCache::$arIBlocks[$siteID]['aspro_premier_content']['aspro_premier_bg_images'][0] : CPremierCache::$arIBlocks[$siteID]['aspro_premier_adv']['aspro_premier_bg_images'][0]);

            $arFilterBanner = ['IBLOCK_ID' => $bgIbockID, 'ACTIVE' => 'Y'];

            if (isset($arTheme['REGIONALITY_FILTER_ITEM']) && $arTheme['REGIONALITY_FILTER_ITEM']['VALUE'] == 'Y') {
                if ($arRegion = Regionality::getCurrentRegion()) {
                    $arFilterBanner['PROPERTY_LINK_REGION'] = $arRegion['ID'];
                }
            }

            $arItems = CPremierCache::CIBLockElement_GetList(['SORT' => 'ASC', 'CACHE' => ['TAG' => $bgIbockID]], $arFilterBanner, false, false, ['ID', 'NAME', 'PREVIEW_PICTURE', 'PROPERTY_URL', 'PROPERTY_FIXED_BANNER', 'PROPERTY_URL_NOT_SHOW']);
            $arBanner = [];

            if ($arItems) {
                $curPage = $APPLICATION->GetCurPage();
                foreach ($arItems as $arItem) {
                    if (isset($arItem['PROPERTY_URL_VALUE']) && $arItem['PREVIEW_PICTURE']) {
                        if (!is_array($arItem['PROPERTY_URL_VALUE'])) {
                            $arItem['PROPERTY_URL_VALUE'] = [$arItem['PROPERTY_URL_VALUE']];
                        }
                        if ($arItem['PROPERTY_URL_VALUE']) {
                            foreach ($arItem['PROPERTY_URL_VALUE'] as $url) {
                                $url = str_replace('SITE_DIR', SITE_DIR, $url);
                                if ($arItem['PROPERTY_URL_NOT_SHOW_VALUE']) {
                                    if (!is_array($arItem['PROPERTY_URL_NOT_SHOW_VALUE'])) {
                                        $arItem['PROPERTY_URL_NOT_SHOW_VALUE'] = [$arItem['PROPERTY_URL_NOT_SHOW_VALUE']];
                                    }
                                    foreach ($arItem['PROPERTY_URL_NOT_SHOW_VALUE'] as $url_not_show) {
                                        $url_not_show = str_replace('SITE_DIR', SITE_DIR, $url_not_show);
                                        if (CSite::InDir($url_not_show)) {
                                            break 2;
                                        }
                                    }
                                    foreach ($arItem['PROPERTY_URL_NOT_SHOW_VALUE'] as $url_not_show) {
                                        $url_not_show = str_replace('SITE_DIR', SITE_DIR, $url_not_show);
                                        if (CSite::InDir($url_not_show)) {
                                            // continue;
                                            break 2;
                                        } else {
                                            if (CSite::InDir($url)) {
                                                $arBanner = $arItem;
                                                break;
                                            }
                                        }
                                    }
                                } else {
                                    if (CSite::InDir($url)) {
                                        $arBanner = $arItem;
                                        break;
                                    }
                                }
                            }
                        }
                    }
                }
            }
        }

        return $arBanner;
    }

    public static function getSectionChilds($PSID, &$arSections, &$arSectionsByParentSectionID, &$arItemsBySectionID, &$aMenuLinksExt, $bMenu = false)
    {
        if ($arSections && is_array($arSections)) {
            foreach ($arSections as $arSection) {
                if ($arSection['IBLOCK_SECTION_ID'] == $PSID) {
                    $bCheck = false;
                    if (!$bMenu) {
                        $arItem = [
                            $arSection['NAME'],
                            $arSection['SECTION_PAGE_URL'],
                            [],
                            [
                                'FROM_IBLOCK' => 1,
                                'DEPTH_LEVEL' => $arSection['DEPTH_LEVEL'],
                                'SORT' => $arSection['SORT'],
                                'UF_TOP_SEO' => $arSection['UF_TOP_SEO'],
                                'ICON' => $arSection['UF_SECTION_ICON'] ?? $arSection['UF_CATALOG_ICON'] ?? $arSection['UF_ICON'] ?? false,
                                'TRANSPARENT_PICTURE' => $arSection['UF_TRANSPARENT_PICTURE'] ?? false,
                            ],
                        ];
                        $arItem[3]['UF_TOP_SEO'] = $arSection['UF_TOP_SEO'];
                        $arItem[3]['IS_PARENT'] = (isset($arItemsBySectionID[$arSection['ID']]) || isset($arSectionsByParentSectionID[$arSection['ID']]) ? 1 : 0);
                        if ($arSection['PICTURE']) {
                            $arItem[3]['PICTURE'] = $arSection['PICTURE'];
                        }
                        if ($arSection['UF_REGION']) {
                            $arItem[3]['LINK_REGION'] = $arSection['UF_REGION'];
                        }
                        $bCheck = $arItem[3]['IS_PARENT'];
                    } else {
                        $arItem = [
                            'TEXT' => $arSection['NAME'],
                            'LINK' => $arSection['SECTION_PAGE_URL'],
                            [],
                            'PARAMS' => [
                                'FROM_IBLOCK' => 1,
                                'DEPTH_LEVEL' => $arSection['DEPTH_LEVEL'],
                                'SORT' => $arSection['SORT'],
                                'ID' => $arSection['ID'],
                                'IBLOCK_ID' => $arSection['IBLOCK_ID'],
                                'UF_TOP_SEO' => $arSection['UF_TOP_SEO'],
                                'ICON' => $arSection['UF_SECTION_ICON'] ?? $arSection['UF_CATALOG_ICON'] ?? $arSection['UF_ICON'] ?? false,
                                'TRANSPARENT_PICTURE' => $arSection['UF_TRANSPARENT_PICTURE'] ?? false,
                            ],
                            'DEPTH_LEVEL' => $arSection['DEPTH_LEVEL'],
                        ];
                        $arItem['PARAMS']['UF_TOP_SEO'] = $arSection['UF_TOP_SEO'];
                        $arItem['PARAMS']['IS_PARENT'] = $arItem['IS_PARENT'] = (isset($arItemsBySectionID[$arSection['ID']]) || isset($arSectionsByParentSectionID[$arSection['ID']]) ? 1 : 0);
                        if ($arSection['PICTURE']) {
                            $arItem['PARAMS']['PICTURE'] = $arSection['PICTURE'];
                        }
                        if ($arSection['UF_REGION']) {
                            $arItem['PARAMS']['LINK_REGION'] = $arSection['UF_REGION'];
                        }
                        $bCheck = $arItem['PARAMS']['IS_PARENT'];
                    }
                    $aMenuLinksExt[] = $arItem;
                    if ($bCheck) {
                        // subsections
                        static::getSectionChilds($arSection['ID'], $arSections, $arSectionsByParentSectionID, $arItemsBySectionID, $aMenuLinksExt, $bMenu);
                        // section elements
                        if ($arItemsBySectionID[$arSection['ID']] && is_array($arItemsBySectionID[$arSection['ID']])) {
                            foreach ($arItemsBySectionID[$arSection['ID']] as $arItem) {
                                if (is_array($arItem['DETAIL_PAGE_URL'])) {
                                    if (isset($arItem['CANONICAL_PAGE_URL'])) {
                                        $arItem['DETAIL_PAGE_URL'] = $arItem['CANONICAL_PAGE_URL'];
                                    } else {
                                        $arItem['DETAIL_PAGE_URL'] = $arItem['DETAIL_PAGE_URL'][key($arItem['DETAIL_PAGE_URL'])];
                                    }
                                }
                                $arTmpLink = [];
                                if ($arItem['LINK_REGION']) {
                                    $arTmpLink['LINK_REGION'] = (array) $arItem['LINK_REGION'];
                                } elseif (array_key_exists('PROPERTY_LINK_REGION_VALUE', $arItem)) {
                                    $arTmpLink['LINK_REGION'] = (array) $arItem['PROPERTY_LINK_REGION_VALUE'];
                                }

                                $aMenuLinksExt[] = [
                                    $arItem['NAME'],
                                    $arItem['DETAIL_PAGE_URL'],
                                    [],
                                    array_merge(
                                        [
                                            'FROM_IBLOCK' => 1,
                                            'DEPTH_LEVEL' => ($arSection['DEPTH_LEVEL'] + 1),
                                            'IS_ITEM' => 1,
                                            'SORT' => $arItem['SORT'],
                                        ],
                                        $arTmpLink
                                    ),
                                ];
                            }
                        }
                    }
                }
            }
        }
    }

    public static function isChildsSelected($arChilds)
    {
        if ($arChilds && is_array($arChilds)) {
            foreach ($arChilds as $arChild) {
                if ($arChild['SELECTED']) {
                    return true;
                }
            }
        }

        return false;
    }

    public static function SetJSOptions()
    {
        $MESS['MIN_ORDER_PRICE_TEXT'] = Option::get(static::moduleID, 'MIN_ORDER_PRICE_TEXT', GetMessage('MIN_ORDER_PRICE_TEXT_EXAMPLE'), SITE_ID);
        $arFrontParametrs = static::GetFrontParametrsValues(SITE_ID);
        ?>
        <?if ($arFrontParametrs['SHOW_LICENCE'] == 'Y') {
            ob_start();
            include_once str_replace('//', '/', $_SERVER['DOCUMENT_ROOT'].SITE_DIR.'include/licenses_text.php');
            $license_text = ob_get_contents();
            ob_end_clean();
            $MESS['LICENSES_TEXT'] = $license_text;
        }?>
        <?if ($arFrontParametrs['SHOW_OFFER'] == 'Y') {
            ob_start();
            include_once str_replace('//', '/', $_SERVER['DOCUMENT_ROOT'].SITE_DIR.'include/offer_text.php');
            $license_text = ob_get_contents();
            ob_end_clean();
            $MESS['OFFER_TEXT'] = $license_text;
        }?>
        <script data-skip-moving="true">
            var solutionName = 'arPremierOptions';
            var arAsproOptions = window[solutionName] = ({});
            var arAsproCounters = {};
            var arBasketItems = {};
        </script>
        <script src="<?=SITE_TEMPLATE_PATH.'/js/setTheme.php?site_id='.SITE_ID.'&site_dir='.SITE_DIR; ?>" data-skip-moving="true"></script>
        <script type="text/javascript">

        if (arAsproOptions.SITE_ADDRESS) {
            arAsproOptions.SITE_ADDRESS = arAsproOptions.SITE_ADDRESS.replace(/'/g, "");
        }

        window.basketJSParams = window.basketJSParams || [];
        <?if ($arFrontParametrs['YANDEX_ECOMERCE'] == 'Y' || $arFrontParametrs['GOOGLE_ECOMERCE'] == 'Y'):?>window.dataLayer = window.dataLayer || [];<?endif; ?>
        BX.message(<?=CUtil::PhpToJSObject($MESS, false); ?>);
        arAsproOptions.PAGES.FRONT_PAGE = window[solutionName].PAGES.FRONT_PAGE = "<?=static::IsMainPage(); ?>";
        arAsproOptions.PAGES.BASKET_PAGE = window[solutionName].PAGES.BASKET_PAGE = "<?=static::IsBasketPage(); ?>";
        arAsproOptions.PAGES.ORDER_PAGE = window[solutionName].PAGES.ORDER_PAGE = "<?=static::IsOrderPage(); ?>";
        arAsproOptions.PAGES.PERSONAL_PAGE = window[solutionName].PAGES.PERSONAL_PAGE = "<?=static::IsPersonalPage(); ?>";
        arAsproOptions.PAGES.CATALOG_PAGE = window[solutionName].PAGES.CATALOG_PAGE = "<?=static::IsCatalogPage(); ?>";
        </script>
        <?php
        if (!defined('ADMIN_SECTION') && !CSite::inDir(SITE_DIR.'/ajax/')) {
            Bitrix\Main\Page\Frame::getInstance()->startDynamicWithID('options-block');
            $arBasketItems = Itemaction\Basket::getItems();
            ?>
            <script type="text/javascript">
            var arAsproCounters = <?=CUtil::PhpToJSObject([
                'BASKET' => [
                    'ITEMS' => $arBasketItems['BASKET'],
                    'COUNT' => Itemaction\Service::getCount() + Itemaction\Basket::getCount(),
                    'TITLE' => Itemaction\Basket::getTitle(),
                ],
                'DELAY' => [
                    'ITEMS' => $arBasketItems['DELAY'],
                    'COUNT' => count($arBasketItems['DELAY']),
                ],
                'NOT_AVAILABLE' => [
                    'ITEMS' => $arBasketItems['NOT_AVAILABLE'],
                    'COUNT' => count($arBasketItems['NOT_AVAILABLE']),
                ],
                'COMPARE' => [
                    'ITEMS' => Itemaction\Compare::getItems(),
                    'COUNT' => Itemaction\Compare::getCount(),
                    'TITLE' => Itemaction\Compare::getTitle(),
                ],
                'FAVORITE' => [
                    'ITEMS' => Itemaction\Favorite::getItems(),
                    'COUNT' => Itemaction\Favorite::getCount(),
                    'TITLE' => Itemaction\Favorite::getTitle(),
                ],
                'SUBSCRIBE' => [
                    'ITEMS' => Itemaction\Subscribe::getItems(),
                    'COUNT' => Itemaction\Subscribe::getCount(),
                    'TITLE' => Itemaction\Subscribe::getTitle(),
                ],
                'SERVICE' => [
                    'ITEMS' => Itemaction\Service::getItems(),
                    'COUNT' => Itemaction\Service::getCount(),
                    'TITLE' => Itemaction\Service::getTitle(),
                ],
            ], false, true); ?>;
            </script>
            <?php
            Bitrix\Main\Page\Frame::getInstance()->finishDynamicWithID('options-block', '');
        }
    }

    public static function __ShowFilePropertyField($name, $arOption, $values)
    {
        global $bCopy, $historyId;
        if (!is_array($values)) {
            $values = [$values];
        }

        if ($bCopy || empty($values)) {
            $values = ['n0' => 0];
        }

        $optionWidth = $arOption['WIDTH'] ? $arOption['WIDTH'] : 200;
        $optionHeight = $arOption['HEIGHT'] ? $arOption['HEIGHT'] : 100;

        if ($arOption['MULTIPLE'] == 'N') {
            foreach ($values as $key => $val) {
                if (is_array($val)) {
                    $file_id = $val['VALUE'];
                } else {
                    $file_id = $val;
                }
                if ($historyId > 0) {
                    echo CFileInput::Show($name.'['.$key.']', $file_id,
                        [
                            'IMAGE' => $arOption['IMAGE'],
                            'PATH' => 'Y',
                            'FILE_SIZE' => 'Y',
                            'DIMENSIONS' => 'Y',
                            'IMAGE_POPUP' => 'Y',
                            'MAX_SIZE' => [
                                'W' => $optionWidth,
                                'H' => $optionHeight,
                            ],
                        ]
                    );
                } else {
                    echo CFileInput::Show($name.'['.$key.']', $file_id,
                        [
                            'IMAGE' => $arOption['IMAGE'],
                            'PATH' => 'Y',
                            'FILE_SIZE' => 'Y',
                            'DIMENSIONS' => 'Y',
                            'IMAGE_POPUP' => 'Y',
                            'MAX_SIZE' => [
                                'W' => $optionWidth,
                                'H' => $optionHeight,
                            ],
                        ],
                        [
                            'upload' => true,
                            'medialib' => true,
                            'file_dialog' => true,
                            'cloud' => true,
                            'del' => true,
                            'description' => $arOption['WITH_DESCRIPTION'] == 'Y',
                        ]
                    );
                }
                break;
            }
        } else {
            $inputName = [];
            foreach ($values as $key => $val) {
                if (is_array($val)) {
                    $inputName[$name.'['.$key.']'] = $val['VALUE'];
                } else {
                    $inputName[$name.'['.$key.']'] = $val;
                }
            }
            if ($historyId > 0) {
                echo CFileInput::ShowMultiple($inputName, $name.'[n#IND#]',
                    [
                        'IMAGE' => $arOption['IMAGE'],
                        'PATH' => 'Y',
                        'FILE_SIZE' => 'Y',
                        'DIMENSIONS' => 'Y',
                        'IMAGE_POPUP' => 'Y',
                        'MAX_SIZE' => [
                            'W' => $optionWidth,
                            'H' => $optionHeight,
                        ],
                    ],
                    false);
            } else {
                echo CFileInput::ShowMultiple($inputName, $name.'[n#IND#]',
                    [
                        'IMAGE' => $arOption['IMAGE'],
                        'PATH' => 'Y',
                        'FILE_SIZE' => 'Y',
                        'DIMENSIONS' => 'Y',
                        'IMAGE_POPUP' => 'Y',
                        'MAX_SIZE' => [
                            'W' => $optionWidth,
                            'H' => $optionHeight,
                        ],
                    ],
                    false,
                    [
                        'upload' => true,
                        'medialib' => true,
                        'file_dialog' => true,
                        'cloud' => true,
                        'del' => true,
                        'description' => $arOption['WITH_DESCRIPTION'] == 'Y',
                    ]
                );
            }
        }
    }

    public static function GetCompositeOptions()
    {
        if (class_exists('\Bitrix\Main\Composite\Helper')) {
            if (method_exists('\Bitrix\Main\Composite\Helper', 'GetOptions')) {
                return Bitrix\Main\Composite\Helper::GetOptions();
            }
        }

        return [];
    }

    public static function IsCompositeEnabled()
    {
        if ($arHTMLCacheOptions = static::GetCompositeOptions()) {
            if (method_exists('\Bitrix\Main\Composite\Helper', 'isOn')) {
                if (Bitrix\Main\Composite\Helper::isOn()) {
                    if (isset($arHTMLCacheOptions['AUTO_COMPOSITE']) && $arHTMLCacheOptions['AUTO_COMPOSITE'] === 'Y') {
                        return 'AUTO_COMPOSITE';
                    } else {
                        return 'COMPOSITE';
                    }
                }
            } else {
                if ($arHTMLCacheOptions['COMPOSITE'] === 'Y') {
                    return 'COMPOSITE';
                }
            }
        }

        return false;
    }

    public static function EnableComposite($auto = false, $arHTMLCacheOptions = [])
    {
        if (class_exists('\Bitrix\Main\Composite\Helper')) {
            if (method_exists('\Bitrix\Main\Composite\Helper', 'GetOptions')) {
                $arHTMLCacheOptions = is_array($arHTMLCacheOptions) ? $arHTMLCacheOptions : [];
                $arHTMLCacheOptions = array_merge(Bitrix\Main\Composite\Helper::GetOptions(), $arHTMLCacheOptions);

                $arHTMLCacheOptions['COMPOSITE'] = $arHTMLCacheOptions['COMPOSITE'] ?? 'Y';
                $arHTMLCacheOptions['AUTO_UPDATE'] = $arHTMLCacheOptions['AUTO_UPDATE'] ?? 'Y'; // standart mode
                $arHTMLCacheOptions['AUTO_UPDATE_TTL'] = $arHTMLCacheOptions['AUTO_UPDATE_TTL'] ?? '0'; // no ttl delay
                $arHTMLCacheOptions['AUTO_COMPOSITE'] = ($auto ? 'Y' : 'N'); // auto composite mode

                Bitrix\Main\Composite\Helper::SetEnabled(true);
                Bitrix\Main\Composite\Helper::SetOptions($arHTMLCacheOptions);
                bx_accelerator_reset();
            }
        }
    }

    public static function GetCurrentElementFilter(&$arVariables, &$arParams)
    {
        $arFilter = ['IBLOCK_ID' => $arParams['IBLOCK_ID'], 'INCLUDE_SUBSECTIONS' => 'Y'];
        if ($arParams['CHECK_DATES'] == 'Y') {
            $arFilter = array_merge($arFilter, ['ACTIVE' => 'Y', 'SECTION_GLOBAL_ACTIVE' => 'Y', 'ACTIVE_DATE' => 'Y']);
        }
        if ($arVariables['ELEMENT_ID']) {
            $arFilter['ID'] = $arVariables['ELEMENT_ID'];
        } elseif (strlen($arVariables['ELEMENT_CODE'])) {
            $arFilter['CODE'] = $arVariables['ELEMENT_CODE'];
        }
        if ($arVariables['SECTION_ID']) {
            $arFilter['SECTION_ID'] = ($arVariables['SECTION_ID'] ? $arVariables['SECTION_ID'] : false);
        }
        if ($arVariables['SECTION_CODE']) {
            $arFilter['SECTION_CODE'] = ($arVariables['SECTION_CODE'] ? $arVariables['SECTION_CODE'] : false);
        }
        if (!$arFilter['SECTION_ID'] && !$arFilter['SECTION_CODE']) {
            unset($arFilter['SECTION_GLOBAL_ACTIVE']);
        }
        if (strlen($arParams['FILTER_NAME'])) {
            if ($GLOBALS[$arParams['FILTER_NAME']]) {
                $arFilter = array_merge($arFilter, $GLOBALS[$arParams['FILTER_NAME']]);
            }
        }

        return $arFilter;
    }

    public static function GetCurrentSectionFilter(&$arVariables, &$arParams)
    {
        $arFilter = ['IBLOCK_ID' => $arParams['IBLOCK_ID']];
        if ($arParams['CHECK_DATES'] == 'Y') {
            $arFilter = array_merge($arFilter, ['ACTIVE' => 'Y', 'GLOBAL_ACTIVE' => 'Y', 'ACTIVE_DATE' => 'Y']);
        }
        if ($arVariables['SECTION_ID']) {
            $arFilter['ID'] = $arVariables['SECTION_ID'];
        }
        if (strlen($arVariables['SECTION_CODE'])) {
            $arFilter['CODE'] = $arVariables['SECTION_CODE'];
        }
        if (!$arVariables['SECTION_ID'] && !strlen($arFilter['CODE'])) {
            $arFilter['ID'] = 0; // if section not found
        }
        if (
            $arParams['CACHE_GROUPS'] == 'Y'
            && $GLOBALS['USER']
        ) {
            $arFilter['CHECK_PERMISSIONS'] = 'Y';
            $arFilter['GROUPS'] = $GLOBALS['USER']->GetGroups();
        }

        return $arFilter;
    }

    public static function GetCurrentSectionElementFilter(&$arVariables, &$arParams, $CurrentSectionID = false, $ShowAllSection = false)
    {
        $arFilter = ['IBLOCK_ID' => $arParams['IBLOCK_ID'], 'INCLUDE_SUBSECTIONS' => 'N'];

        if (isset($arParams['INCLUDE_SUBSECTIONS'])) {
            $arFilter['INCLUDE_SUBSECTIONS'] = $arParams['INCLUDE_SUBSECTIONS'];
            if ($arParams['INCLUDE_SUBSECTIONS'] == 'A') {
                $arFilter['SECTION_GLOBAL_ACTIVE'] = $arFilter['INCLUDE_SUBSECTIONS'] = 'Y';
            }
        }

        if ($arParams['CHECK_DATES'] == 'Y') {
            $arFilter = array_merge($arFilter, ['ACTIVE' => 'Y', 'ACTIVE_DATE' => 'Y']);
        }

        $arFilter['SECTION_ID'] = ($CurrentSectionID !== false ? $CurrentSectionID : ($arVariables['SECTION_ID'] ? $arVariables['SECTION_ID'] : false));

        if (!$arFilter['SECTION_ID'] && $arVariables['SECTION_CODE']) {
            $arFilter['SECTION_CODE'] = $arVariables['SECTION_CODE'];
        }

        // if (!$arFilter['SECTION_ID'] && !$arVariables['SECTION_CODE']) {
        // 	unset($arFilter['SECTION_GLOBAL_ACTIVE']);
        // 	$arFilter['INCLUDE_SUBSECTIONS'] = 'N';
        // }

        if (isset($arParams['INCLUDE_SUBSECTIONS']) && $arParams['INCLUDE_SUBSECTIONS'] == 'Y' && isset($arFilter['SECTION_GLOBAL_ACTIVE']) && $ShowAllSection) {
            unset($arFilter['SECTION_GLOBAL_ACTIVE']);
        }

        if (strlen($arParams['FILTER_NAME'])) {
            $GLOBALS[$arParams['FILTER_NAME']] = (array) $GLOBALS[$arParams['FILTER_NAME']];
            foreach ($arUnsetFilterFields = ['SECTION_ID', 'SECTION_CODE', 'SECTION_ACTIVE', 'SECTION_GLOBAL_ACTIVE'] as $filterUnsetField) {
                foreach ($GLOBALS[$arParams['FILTER_NAME']] as $filterField => $filterValue) {
                    if (($p = strpos($filterUnsetField, $filterField)) !== false && $p < 2) {
                        unset($GLOBALS[$arParams['FILTER_NAME']][$filterField]);
                    }
                }
            }

            if ($GLOBALS[$arParams['FILTER_NAME']]) {
                $arFilter = array_merge($arFilter, $GLOBALS[$arParams['FILTER_NAME']]);
            }
        }

        return $arFilter;
    }

    public static function GetCurrentSectionSubSectionFilter(&$arVariables, &$arParams, $CurrentSectionID = false)
    {
        $arFilter = ['IBLOCK_ID' => $arParams['IBLOCK_ID']];
        if ($arParams['CHECK_DATES'] == 'Y') {
            $arFilter = array_merge($arFilter, ['ACTIVE' => 'Y', 'GLOBAL_ACTIVE' => 'Y', 'ACTIVE_DATE' => 'Y']);
        }

        $arFilter['SECTION_ID'] = ($CurrentSectionID !== false ? $CurrentSectionID : ($arVariables['SECTION_ID'] ? $arVariables['SECTION_ID'] : false));
        if (!$arFilter['SECTION_ID']) {
            $arFilter['INCLUDE_SUBSECTIONS'] = 'N';
            $arFilter['DEPTH_LEVEL'] = '1';
            unset($arFilter['GLOBAL_ACTIVE']);
        }

        return $arFilter;
    }

    public static function GetIBlockAllElementsFilter(&$arParams)
    {
        $arFilter = ['IBLOCK_ID' => $arParams['IBLOCK_ID'], 'INCLUDE_SUBSECTIONS' => 'Y'];
        if ($arParams['CHECK_DATES'] == 'Y') {
            $arFilter = array_merge($arFilter, ['ACTIVE' => 'Y', 'ACTIVE_DATE' => 'Y']);
        }
        if (strlen($arParams['FILTER_NAME']) && (array) $GLOBALS[$arParams['FILTER_NAME']]) {
            $arFilter = array_merge($arFilter, (array) $GLOBALS[$arParams['FILTER_NAME']]);
        }

        return $arFilter;
    }

    public static function CheckSmartFilterSEF($arParams, $component)
    {
        if ($arParams['SEF_MODE'] === 'Y' && strlen($arParams['FILTER_URL_TEMPLATE']) && is_object($component)) {
            $arVariables = $arDefaultUrlTemplates404 = $arDefaultVariableAliases404 = $arDefaultVariableAliases = [];
            $smartBase = ($arParams['SEF_URL_TEMPLATES']['section'] ? $arParams['SEF_URL_TEMPLATES']['section'] : '#SECTION_ID#/');
            $arParams['SEF_URL_TEMPLATES']['smart_filter'] = $smartBase.'filter/#SMART_FILTER_PATH#/apply/';
            $arComponentVariables = ['SECTION_ID', 'SECTION_CODE', 'ELEMENT_ID', 'ELEMENT_CODE', 'action'];
            $engine = new CComponentEngine($component);
            $engine->addGreedyPart('#SECTION_CODE_PATH#');
            $engine->addGreedyPart('#SMART_FILTER_PATH#');
            $engine->setResolveCallback(['CIBlockFindTools', 'resolveComponentEngine']);
            $arUrlTemplates = CComponentEngine::MakeComponentUrlTemplates($arDefaultUrlTemplates404, $arParams['SEF_URL_TEMPLATES']);
            $componentPage = $engine->guessComponentPath($arParams['SEF_FOLDER'], $arUrlTemplates, $arVariables);
            if ($componentPage === 'smart_filter') {
                $arVariableAliases = CComponentEngine::MakeComponentVariableAliases($arDefaultVariableAliases404, $arParams['VARIABLE_ALIASES']);
                CComponentEngine::InitComponentVariables($componentPage, $arComponentVariables, $arVariableAliases, $arVariables);

                return $arResult = ['FOLDER' => $arParams['SEF_FOLDER'], 'URL_TEMPLATES' => $arUrlTemplates, 'VARIABLES' => $arVariables, 'ALIASES' => $arVariableAliases];
            }
        }

        return false;
    }

    public static function AddMeta($arParams = [])
    {
        static::$arMetaParams = array_merge((array) static::$arMetaParams, (array) $arParams);
    }

    public static function SetMeta()
    {
        global $APPLICATION, $arSite, $arTheme;

        $PageH1 = $APPLICATION->GetTitle();
        $PageMetaTitleBrowser = $APPLICATION->GetPageProperty('title');
        $DirMetaTitleBrowser = $APPLICATION->GetDirProperty('title');
        $PageMetaDescription = $APPLICATION->GetPageProperty('description');
        $DirMetaDescription = $APPLICATION->GetDirProperty('description');

        $bShowSiteName = (Option::get(static::moduleID, 'HIDE_SITE_NAME_TITLE', 'N') == 'N');
        $site_name = $arSite['SITE_NAME'];
        if (!$bShowSiteName) {
            $site_name = '';
        }

        if (static::isSmartSeoInstalled() && class_exists('\Aspro\Smartseo\General\Smartseo')) {
            if ($smartseoSeoProperties = Aspro\Smartseo\General\Smartseo::getCurrentSeoProperty()) {
                static::$arMetaParams['og:title'] = $smartseoSeoProperties['META_TITLE'];
                static::$arMetaParams['og:description'] = $smartseoSeoProperties['META_DESCRIPTION'];
                static::$arMetaParams['og:url'] = Aspro\Smartseo\General\Smartseo::getCurrentData('URL_NEW');
            }

            if ($smartseoCurrentData = Aspro\Smartseo\General\Smartseo::getCurrentData()) {
                static::$arMetaParams['og:url'] = $smartseoCurrentData['URL_NEW'];
            }
        }

        // set title
        if (!CSite::inDir(SITE_DIR.'index.php')) {
            if (!strlen($PageMetaTitleBrowser)) {
                if (!strlen($DirMetaTitleBrowser)) {
                    $PageMetaTitleBrowser = $PageH1.((strlen($PageH1) && strlen($site_name)) ? ' - ' : '').$site_name;
                    $APPLICATION->SetPageProperty('title', $PageMetaTitleBrowser);
                }
            } else {
                $PageMetaTitleBrowser .= (strlen($site_name) ? ' - ' : '').$site_name;
                $APPLICATION->SetPageProperty('title', $PageMetaTitleBrowser);
            }
        } else {
            if (!strlen($PageMetaTitleBrowser)) {
                if (!strlen($DirMetaTitleBrowser)) {
                    $PageMetaTitleBrowser = $site_name.((strlen($site_name) && strlen($PageH1)) ? ' - ' : '').$PageH1;
                    $APPLICATION->SetPageProperty('title', $PageMetaTitleBrowser);
                }
            }
        }

        // check Open Graph required meta properties
        $addr = (CMain::IsHTTPS() ? 'https' : 'http').'://'.$_SERVER['HTTP_HOST'];
        if (!strlen(static::$arMetaParams['og:title'])) {
            static::$arMetaParams['og:title'] = $PageMetaTitleBrowser;
        }
        if (!strlen(static::$arMetaParams['og:type'])) {
            static::$arMetaParams['og:type'] = 'website';
        }
        if (!strlen(static::$arMetaParams['og:image'])) {
            static::$arMetaParams['og:image'] = $arTheme['LOGO_IMAGE_OG']['VALUE'] ?: $arTheme['LOGO_IMAGE']['VALUE'];
        }
        if (!strlen(static::$arMetaParams['og:url'])) {
            static::$arMetaParams['og:url'] = $_SERVER['REQUEST_URI'];
        }
        if (!strlen(static::$arMetaParams['og:description'])) {
            static::$arMetaParams['og:description'] = (strlen($PageMetaDescription) ? $PageMetaDescription : $DirMetaDescription);
        }

        foreach (static::$arMetaParams as $metaName => $metaValue) {
            if (strlen($metaValue = strip_tags($metaValue))) {
                $metaValue = str_replace('//', '/', $metaValue);
                if ($metaName === 'og:image' || $metaName === 'og:url') {
                    $metaValue = $addr.$metaValue;
                }
                $APPLICATION->AddHeadString('<meta property="'.$metaName.'" content="'.$metaValue.'" />', true);
                if ($metaName === 'og:image') {
                    $APPLICATION->AddHeadString('<link rel="image_src" href="'.$metaValue.'"  />', true);
                }
            }
        }

        static::setRegionSeoMarks();
    }

    public static function setRegionSeoMarks()
    {
        $arRegion = Regionality::getCurrentRegion();
        if ($arRegion) {
            $arTagSeoMarks = [];
            foreach ($arRegion as $key => $value) {
                if (strpos($key, 'PROPERTY_REGION_TAG') !== false && strpos($key, '_VALUE_ID') === false) {
                    $tag_name = str_replace(['PROPERTY_', '_VALUE'], '', $key);
                    $arTagSeoMarks['#'.$tag_name.'#'] = $key;
                }
            }

            if ($arTagSeoMarks) {
                Regionality::addSeoMarks($arTagSeoMarks);
            }
        }
    }

    public static function getSectionInheritedUF($arParams = [])
    {
        $arResult = [];

        if ($arParams) {
            $iblockId = $arParams['iblockId'] ?? false;
            $sectionId = $arParams['sectionId'] ?? false;

            $arParams['select'] = $arParams['select'] ?? [];
            $arSelect = is_array($arParams['select']) ? $arParams['select'] : [];
            $arSelect[] = 'ID';
            $arSelect[] = 'IBLOCK_ID';
            $arSelect[] = 'IBLOCK_SECTION_ID';

            $arParams['filter'] = $arParams['filter'] ?? [];
            $arFilter = is_array($arParams['filter']) ? $arParams['filter'] : [];

            $arParams['enums'] = $arParams['enums'] ?? [];
            $arEnums = is_array($arParams['enums']) ? $arParams['enums'] : [];

            if ($sectionId && $arSelect) {
                $arFilter['ID'] = $sectionId;

                if ($iblockId) {
                    $arFilter['IBLOCK_ID'] = $iblockId;
                } elseif ($arFilter['IBLOCK_ID']) {
                    $iblockId = $arFilter['IBLOCK_ID'];
                }

                $arSection = CPremierCache::CIBlockSection_GetList(
                    [
                        'CACHE' => [
                            'MULTI' => 'N',
                            'TAG' => CPremierCache::GetIBlockCacheTag($iblockId),
                        ],
                    ],
                    $arFilter,
                    false,
                    $arSelect
                );

                if ($arSection) {
                    foreach ($arSelect as $i => $field) {
                        if (strpos($field, 'UF_') !== false) {
                            if (array_key_exists($field, $arSection) && $arSection[$field]) {
                                unset($arSelect[$i]);

                                if (in_array($field, $arEnums)) {
                                    $dbRes = CUserFieldEnum::GetList([], ['ID' => $arSection[$field]]);
                                    if ($arValue = $dbRes->GetNext()) {
                                        $arResult[$field] = $arValue['XML_ID'];
                                    }
                                } else {
                                    $arResult[$field] = $arSection[$field];
                                }
                            }
                        }
                    }

                    if (
                        $arSelect
                        && $arSection['IBLOCK_SECTION_ID']
                    ) {
                        $arResult = array_merge($arResult, static::getSectionInheritedUF(
                            [
                                'iblockId' => $arSection['IBLOCK_ID'],
                                'sectionId' => $arSection['IBLOCK_SECTION_ID'],
                                'select' => $arSelect,
                                'filter' => $arParams['filter'],
                                'enums' => $arParams['enums'],
                            ]
                        ));
                    }
                }
            }
        }

        return $arResult;
    }

    public static function PrepareItemProps($arProps, array $arNeedProps = [])
    {
        if (is_array($arProps) && $arProps) {
            $arHiddenProps = ['ASSOCIATED_FILTER', 'EXPANDABLES_FILTER', 'PERIOD', 'TITLE_BUTTON', 'LINK_BUTTON', 'REDIRECT', 'LINK_PROJECTS', 'LINK_REVIEWS', 'DOCUMENTS', 'FORM_ORDER', 'FORM_QUESTION', 'PHOTOPOS', 'TASK_PROJECT', 'PHOTOS', 'LINK_COMPANY', 'GALLEY_BIG', 'LINK_SERVICES', 'LINK_GOODS', 'LINK_GOODS_FILTER', 'LINK_STAFF', 'LINK_SALE', 'LINK_FAQ', 'PRICE', 'PRICEOLD', 'LINK_NEWS', 'LINK_TIZERS', 'LINK_ARTICLES', 'LINK_STUDY', 'SEND_MESS', 'FORM_QUESTION_SIDE', 'INCLUDE_TEXT', 'POPUP_VIDEO', 'SHOW_ON_INDEX_PAGE', 'STATUS', 'ARTICLE', 'CML2_ARTICLE', 'ECONOMY', 'PRICE', 'PRICE_OLD', 'PRICE_CURRENCY', 'FILTER_PRICE', 'CODE_TEXT', 'BEST_ITEM', 'BNR_TOP', 'BNR_TOP_UNDER_HEADER', 'BNR_TOP_COLOR', 'MAIN_COLOR', 'BNR_TOP_IMG', 'BNR_TOP_BG', 'HIT', 'BLOG_POST_ID', 'BLOG_COMMENTS_CNT', 'VIDEO_IFRAME', 'SALE_NUMBER', 'H3_GOODS', 'FILTER_URL', 'ONLY_ONE_PRICE', 'ICON', 'BUTTON1TEXT', 'BUTTON1LINK', 'BUTTON1TARGET', 'BUTTON1CLASS', 'BUTTON1COLOR', 'BUTTON2TEXT', 'BUTTON2LINK', 'BUTTON2TARGET', 'BUTTON2CLASS', 'BUTTON2COLOR', 'VIDEO_YOUTUBE', 'MINIMUM_PRICE', 'MAXIMUM_PRICE', 'IN_STOCK', 'vote_count', 'vote_sum', 'rating', 'EXTENDED_REVIEWS_COUNT', 'EXTENDED_REVIEWS_RAITING', 'FORUM_TOPIC_ID', 'FORUM_MESSAGE_CNT', 'SALE_TEXT', 'ALLOW_BUY', 'BUY_PRODUCT_PROP', 'WB_STATUS', 'WB_ERROR_TEXT', 'WB_IMT_ID', 'WB_NM_ID', 'WB_ID', 'WB_BARCODE', 'WB_CHRT_ID', 'BANNER_CHAR', 'BANNER_CHAR_BTN_TEXT', 'BANNER_CHAR_BTN_ANCHOR', 'BANNER_CHAR_BTN_CLASS', 'BANNER_CHAR_TEXT', 'HELP_TEXT', 'FAVORIT_ITEM', 'STORES_FILTER', 'SUB_TITLE', 'STICKER', 'LINK_REGION', 'INSTRUCTIONS', 'MORE_PHOTO', 'PHOTO_GALLERY', 'EXPANDABLES', 'ASSOCIATED', 'SERVICES', 'CML2_LINK', 'BRAND'];

            foreach ($arProps as $PCODE => $arProperty) {
                if (in_array($PCODE, $arNeedProps)) {
                    continue;
                }

                if ($arProperty['USER_TYPE'] === 'SAsproPremierTextWithLink') {
                    extract(TextWithLink::getValuesForPublic($arProperty));
                    $arProps[$PCODE]['VALUE'] = $displayValue;
                    $arProps[$PCODE]['DISPLAY_VALUE'] = $displayValue;
                }

                if (
                    in_array($PCODE, $arHiddenProps)
                    || !is_array($arProperty)
                    || in_array($arProperty['USER_TYPE'], ['video'])
                    || (
                        !array_key_exists('DISPLAY_VALUE', $arProperty)
                        && !strlen((string) $arProperty['VALUE'])
                    )
                    || (
                        array_key_exists('DISPLAY_VALUE', $arProperty)
                        && !strlen((string) $arProperty['DISPLAY_VALUE'])
                    )
                    || strpos($PCODE, 'TARIF_PRICE') !== false
                    || strpos($PCODE, 'TARIF_PRICE_DISC') !== false
                    || strpos($PCODE, 'TARIF_PRICE_ONE') !== false
                    || strpos($PCODE, 'TARIF_PRICE_ECONOMY') !== false
                    || strpos($PCODE, 'WB_') !== false
                    || strpos($PCODE, 'FILTER_PRICE') !== false
                    || (
                        isset($arProperty['PROPERTY_TYPE'])
                        && $arProperty['PROPERTY_TYPE'] === 'F'
                    )
                ) {
                    unset($arProps[$PCODE]);
                }
            }
        } else {
            $arProps = [];
        }

        return $arProps;
    }

    public static function isCabinetAvailable()
    {
        return static::GetFrontParametrValue('CABINET') === 'Y';
    }

    public static function isPersonalSectionAvailable()
    {
        return static::isCabinetAvailable() && $GLOBALS['USER']->IsAuthorized();
    }

    public static function isPersonalSaleSectionAvailable()
    {
        return static::isPersonalSectionAvailable() && Loader::includeModule('sale');
    }

    public static function ShowCabinetLink($arOptions)
    {
        static $iCalledID;
        ++$iCalledID;

        global $APPLICATION, $arTheme, $USER;

        $arDefaulOptions = [
            'SHOW_SVG' => true,
            'CLASS_SVG' => '',
            'TEXT_LOGIN' => GetMessage('CABINET_LINK'),
            'TEXT_NO_LOGIN' => GetMessage('LOGIN'),
            'DROPDOWN_TOP' => false,
            'SHOW_MENU' => true,
            'SHOW_ICON_NAME' => true,
        ];
        $arOptions = array_merge($arDefaulOptions, $arOptions);

        $userID = static::GetUserID();

        $bTextRight = isset($arOptions['TEXT_RIGHT']) && $arOptions['TEXT_RIGHT'] === 'Y';

        Bitrix\Main\Page\Frame::getInstance()->startDynamicWithID('cabinet-link'.$iCalledID);
        ?>
        <!-- noindex -->
        <?if ($userID):?>
            <?php
            $loginText = $arOptions['TEXT_LOGIN'] === 'login' ? ($USER->GetFirstName() ?: $USER->GetLastName() ?: $USER->GetLogin()) : $arOptions['TEXT_LOGIN'];
            $loginText = htmlspecialchars($loginText);
            ?>
            <a class="header-cabinet__link fill-dark-light-block dark_link avt color-dark-target <?=htmlspecialcharsbx($arOptions['CLASS_LINK']); ?>" title="<?=htmlspecialcharsbx($loginText); ?>" href="<?=htmlspecialcharsbx($arTheme['PERSONAL_PAGE_URL']['VALUE']); ?>">
                <?if ($arOptions['SHOW_SVG']):?>
                    <?=static::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/header_icons.svg#log-in', 'wrapper header__icon banner-light-icon-fill menu-light-icon-fill fill-dark-light-block fill-dark-target fill-dark-target', ['WIDTH' => 20, 'HEIGHT' => 20]); ?>
                <?endif; ?>
                <?if ($arOptions['SHOW_ICON_NAME'] && $loginText):?>
                    <span class="header-cabinet__name header__icon-name menu-light-text banner-light-text <?=$bTextRight ? 'header__icon-name--right' : ''; ?>"><?=$loginText; ?></span>
                <?endif; ?>
            </a>
            <?if ($arOptions['SHOW_MENU']):?>
                <?@include str_replace('//', '/', $_SERVER['DOCUMENT_ROOT'].'/'.SITE_DIR.'include/header/menu.cabinet_dropdown.php'); ?>
            <?endif; ?>
        <?else:?>
            <?$url = ((isset($_GET['backurl']) && $_GET['backurl']) ? $_GET['backurl'] : $APPLICATION->GetCurUri()); ?>
            <a class="header-cabinet__link fill-dark-light-block dark_link animate-load <?=htmlspecialcharsbx($arOptions['CLASS_LINK']); ?>" data-event="jqm" title="<?=htmlspecialcharsbx($arOptions['TEXT_NO_LOGIN'] ?: GetMessage('LOGIN')); ?>" data-param-backurl="<?=urlencode($url); ?>" data-param-type="auth" data-name="auth" href="<?=htmlspecialcharsbx($arTheme['PERSONAL_PAGE_URL']['VALUE']); ?>">
                <?if ($arOptions['SHOW_SVG']):?>
                    <?=static::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/header_icons.svg#log-out', 'wrapper header__icon banner-light-icon-fill menu-light-icon-fill fill-dark-target', ['WIDTH' => 18, 'HEIGHT' => 18]); ?>
                <?endif; ?>
                <?if ($arOptions['TEXT_NO_LOGIN'] && $arOptions['SHOW_ICON_NAME']):?>
                    <span class="header-cabinet__name header__icon-name menu-light-text banner-light-text <?=$bTextRight ? 'header__icon-name--right' : ''; ?>"><?=$arOptions['TEXT_NO_LOGIN']; ?></span>
                <?endif; ?>
            </a>
        <?endif; ?>
        <!-- /noindex -->
        <?php
        Bitrix\Main\Page\Frame::getInstance()->finishDynamicWithID('cabinet-link'.$iCalledID);
    }

    public static function ShowPrintLink($txt = '')
    {
        $html = '';

        $arTheme = static::GetFrontParametrsValues(SITE_ID);
        if ($arTheme['PRINT_BUTTON'] == 'Y') {
            if (!$txt) {
                $txt = GetMessage('PRINT_LINK');
            }
            $html = '<div class="print-link"><i class="icon"><svg id="Print.svg" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16"><path class="cls-1" d="M1553,287h-2v3h-8v-3h-2a2,2,0,0,1-2-2v-5a2,2,0,0,1,2-2h2v-4h8v4h2a2,2,0,0,1,2,2v5A2,2,0,0,1,1553,287Zm-8,1h4v-4h-4v4Zm4-12h-4v2h4v-2Zm4,4h-12v5h2v-3h8v3h2v-5Z" transform="translate(-1539 -274)"/></svg></i>';
            if ($txt) {
                $html .= '<span class="text">'.$txt.'</span>';
            }
            $html .= '</div>';
        }

        return $html;
    }

    public static function ShowBasketLink($class_link = 'top-btn hover', $class_icon = '', $txt = '', $show_price = false)
    {
        static $iCalledID;
        ++$iCalledID;

        Bitrix\Main\Page\Frame::getInstance()->startDynamicWithID('basket-link'.$iCalledID);

        $arTheme = static::GetFrontParametrsValues(SITE_ID);

        if (
            $arTheme['ORDER_VIEW'] == 'Y'
            && (
                !static::IsBasketPage($arTheme['BASKET_PAGE_URL'])
                && !static::IsOrderPage($arTheme['ORDER_PAGE_URL'])
            )
        ) {
            $count = Itemaction\Basket::getCount() + Itemaction\Service::getCount();
            $bEmptyBasket = !$count;
            $title_text = Itemaction\Basket::getTitle();
            ?>
            <div class="basket top">
                <!-- noindex -->
                <a rel="nofollow" title="<?=$title_text; ?>" href="<?=$arTheme['BASKET_PAGE_URL']; ?>" class="light-opacity-hover dark_link color-dark-target <?=$class_link.' '.$class_icon; ?>">
                    <span class="js-basket-block header-cart__inner <?= $bEmptyBasket ? 'header-cart__inner--empty' : 'icon-block-with-counter--count'; ?>">
                        <?=static::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/catalog/item_icons.svg#cart-20-18', 'wrapper basket header__icon banner-light-icon-fill menu-light-icon-fill fill-dark-target', ['WIDTH' => 20, 'HEIGHT' => 18]); ?>
                        <span class="header-cart__count bg-more-theme count<?= $bEmptyBasket ? ' empted' : ''; ?>"><?=$count; ?></span>
                    </span>

                    <?if (strlen($txt)):?>
                        <span class="header__icon-name header-cart__name menu-light-text banner-light-text"><?=$txt; ?></span>
                    <?endif; ?>
                </a>
                <div class="basket-dropdown theme-root basket_hover_block loading_block loading_block_content"></div>
                <!-- /noindex -->
            </div>
        <?php
        }
        Bitrix\Main\Page\Frame::getInstance()->finishDynamicWithID('basket-link'.$iCalledID);
    }

    public static function ShowCompareLink($class_link = 'top-btn hover', $class_icon = '', $txt = '')
    {
        static $iCalledID;
        ++$iCalledID;

        Bitrix\Main\Page\Frame::getInstance()->startDynamicWithID('compare-link'.$iCalledID);
        ?>
        <?$GLOBALS['APPLICATION']->IncludeComponent('bitrix:main.include', '.default',
            [
                'COMPONENT_TEMPLATE' => '.default',
                'PATH' => SITE_DIR.'ajax/show_compare_preview_top.php',
                'AREA_FILE_SHOW' => 'file',
                'AREA_FILE_SUFFIX' => '',
                'AREA_FILE_RECURSIVE' => 'Y',
                'CLASS_LINK' => $class_link,
                'CLASS_ICON' => $class_icon,
                'MESSAGE' => $txt,
                'FROM_MODULE' => 'Y',
                'EDIT_TEMPLATE' => 'standard.php',
            ],
            false, ['HIDE_ICONS' => 'Y']
        ); ?>
        <div class="compare-dropdown product-dropdown-hover-block"></div>
        <?php
        Bitrix\Main\Page\Frame::getInstance()->finishDynamicWithID('compare-link'.$iCalledID);
    }

    public static function showFavoriteLink($class_link = '', $class_icon = '', $txt = '')
    {
        static $favorite_call;
        $iFavoriteID = ++$favorite_call;

        Bitrix\Main\Page\Frame::getInstance()->startDynamicWithID('favorite-link'.$iFavoriteID);

        $arItems = Itemaction\Favorite::getItems();
        $count = count($arItems);
        $bEmptyFavorite = !$count;
        $title_text = Itemaction\Favorite::getTitle();
        ?>
        <a rel="nofollow" title="<?=$title_text; ?>" href="<?=SITE_DIR; ?>personal/favorite/" class="header-icon color-dark-target dark_link <?=$class_link; ?>">
            <span class="favorite-block icon-block-with-counter <?=$class_icon; ?> fill-use-888">
                <span class="js-favorite-block <?= !$bEmptyFavorite ? 'icon-block-with-counter--count' : ''; ?>">
                    <span class="icon-count icon-count--favorite bg-more-theme count<?= $bEmptyFavorite ? ' empted' : ''; ?>"><?=$count; ?></span>
                </span>
                <?=static::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/catalog/item_icons.svg#favorite', 'wrapper header__icon banner-light-icon-fill fill-dark-target', ['WIDTH' => 20, 'HEIGHT' => 20]); ?>
            </span>
            <?if ($txt):?>
                <span class="header__icon-name"><?=$txt; ?></span>
            <?endif; ?>
        </a>
        <div class="favorite-dropdown product-dropdown-hover-block"></div>
        <?php
        Bitrix\Main\Page\Frame::getInstance()->finishDynamicWithID('favorite-link'.$iFavoriteID);
    }

    public static function ShowMobileMenuCabinet()
    {
        static $iCalledID;
        ++$iCalledID;

        global $APPLICATION, $arTheme;

        Bitrix\Main\Page\Frame::getInstance()->startDynamicWithID('mobilemenu__cabinet'.$iCalledID);
        ?>
        <?if ($arTheme['CABINET']['VALUE'] === 'Y'):?>
            <?$APPLICATION->IncludeComponent(
                'bitrix:menu',
                'cabinet_mobile',
                [
                    'COMPONENT_TEMPLATE' => 'cabinet_mobile',
                    'MENU_CACHE_TIME' => '3600000',
                    'MENU_CACHE_TYPE' => 'A',
                    'MENU_CACHE_USE_GROUPS' => 'Y',
                    'MENU_CACHE_GET_VARS' => [
                    ],
                    'DELAY' => 'N',
                    'MAX_LEVEL' => '4',
                    'ALLOW_MULTI_SELECT' => 'Y',
                    'ROOT_MENU_TYPE' => 'cabinet',
                    'CHILD_MENU_TYPE' => 'left',
                    'USE_EXT' => 'Y',
                ]
            ); ?>
        <?endif; ?>
        <?php
        Bitrix\Main\Page\Frame::getInstance()->finishDynamicWithID('mobilemenu__cabinet'.$iCalledID);
    }

    public static function ShowMobileMenuBasket()
    {
        static $iCalledID;
        ++$iCalledID;

        Bitrix\Main\Page\Frame::getInstance()->startDynamicWithID('mobilemenu__cart'.$iCalledID);

        $arTheme = static::GetFrontParametrsValues(SITE_ID);

        if (
            $arTheme['ORDER_VIEW'] == 'Y'
        ) {
            $count = Itemaction\Basket::getCount() + Itemaction\Service::getCount();
            $bEmptyBasket = !$count;
            $title_text = Itemaction\Basket::getTitle();
            ?>
            <div class="mobilemenu__menu mobilemenu__menu--cart">
                <ul class="mobilemenu__menu-list">
                    <li class="mobilemenu__menu-item mobilemenu__menu-item--no-hover mobilemenu__menu-item--with-icon<?= static::IsBasketPage() ? ' mobilemenu__menu-item--selected' : ''; ?>">
                        <div class="link-wrapper fill-dark-light-block basket">
                            <a class="dark_link icon-block" href="<?=$arTheme['BASKET_PAGE_URL']; ?>" rel="nofollow" title="<?=$title_text; ?>">
                                <span class="js-basket-block header-cart__inner mobilemenu__menu-item-svg <?= $bEmptyBasket ? 'header-cart__inner--empty' : 'icon-block-with-counter--count'; ?>">
                                    <?= static::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/catalog/item_icons.svg#cart-20-18', 'wrapper basket fill-dark-target mobilemenu__menu-item-svg', ['WIDTH' => 20, 'HEIGHT' => 18]); ?>
                                    <span class="header-cart__count bg-more-theme count<?= $bEmptyBasket ? ' empted' : ''; ?>"><?=$count; ?></span>
                                </span>
                                <span class="font_15"><?=GetMessage('BASKET'); ?></span>
                            </a>
                        </div>
                    </li>
                </ul>
            </div>
            <?php
        }

        Bitrix\Main\Page\Frame::getInstance()->finishDynamicWithID('mobilemenu__cart'.$iCalledID);
    }

    public static function ShowMobileMenuCompare()
    {
        static $iCalledID;
        ++$iCalledID;

        Bitrix\Main\Page\Frame::getInstance()->startDynamicWithID('mobilemenu__compare'.$iCalledID);

        $arTheme = static::GetFrontParametrsValues(SITE_ID);

        if (
            $arTheme['CATALOG_COMPARE'] == 'Y'
        ) {
            $arItems = Itemaction\Compare::getItems();
            $count = count($arItems);
            $bEmptyCompare = !$count;
            $title_text = Itemaction\Compare::getTitle();
            ?>
            <div class="mobilemenu__menu mobilemenu__menu--compare">
                <ul class="mobilemenu__menu-list">
                    <li class="mobilemenu__menu-item mobilemenu__menu-item--no-hover mobilemenu__menu-item--with-icon<?= static::IsComparePage() ? ' mobilemenu__menu-item--selected' : ''; ?>">
                        <div class="link-wrapper fill-dark-light-block">
                            <a class="icon-block icon-block-with-counter dark_link" href="<?=$arTheme['COMPARE_PAGE_URL']; ?>" rel="nofollow" title="<?=$title_text; ?>">
                                <span class="icon-block-with-counter__inner mobilemenu__menu-item-svg js-compare-block <?= !$bEmptyCompare ? 'icon-block-with-counter--count' : ''; ?>">
                                    <?=static::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/catalog/item_icons.svg#compare', 'wrapper compare', ['WIDTH' => 20, 'HEIGHT' => 20]); ?>
                                    <span class="icon-count icon-count--compare bg-more-theme count<?= $bEmptyCompare ? ' empted' : ''; ?>"><?=$count; ?></span>
                                </span>
                                <span class="font_15"><?=GetMessage('COMPARE_TEXT'); ?></span>
                            </a>
                        </div>
                    </li>
                </ul>
            </div>
            <?php
        }

        Bitrix\Main\Page\Frame::getInstance()->finishDynamicWithID('mobilemenu__compare'.$iCalledID);
    }

    public static function ShowMobileMenuFavorite()
    {
        static $iCalledID;
        ++$iCalledID;

        Bitrix\Main\Page\Frame::getInstance()->startDynamicWithID('mobilemenu__favorite'.$iCalledID);

        $arTheme = static::GetFrontParametrsValues(SITE_ID);

        if (
            $arTheme['SHOW_FAVORITE'] == 'Y'
        ) {
            $arItems = Itemaction\Favorite::getItems();
            $count = count($arItems);
            $bEmptyFavorite = !$count;
            $title_text = Itemaction\Favorite::getTitle();
            ?>
            <div class="mobilemenu__menu mobilemenu__menu--favorite">
                <ul class="mobilemenu__menu-list">
                    <li class="mobilemenu__menu-item mobilemenu__menu-item--no-hover mobilemenu__menu-item--with-icon<?= static::IsFavoritePage() ? ' mobilemenu__menu-item--selected' : ''; ?>">
                        <div class="link-wrapper fill-dark-light-block">
                            <a class="icon-block icon-block-with-counter dark_link" href="<?=$arTheme['FAVORITE_PAGE_URL']; ?>" rel="nofollow" title="<?=$title_text; ?>">
                                <span class="icon-block-with-counter__inner mobilemenu__menu-item-svg js-favorite-block <?= !$bEmptyFavorite ? 'icon-block-with-counter--count' : ''; ?>">
                                    <?=static::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/catalog/item_icons.svg#favorite', 'wrapper favorite', ['WIDTH' => 20, 'HEIGHT' => 20]); ?>
                                    <span class="icon-count icon-count--favorite bg-more-theme count<?= $bEmptyFavorite ? ' empted' : ''; ?>"><?=$count; ?></span>
                                </span>
                                <span class="font_15"><?=GetMessage('FAVORITE_TEXT'); ?></span>
                            </a>
                        </div>
                    </li>
                </ul>
            </div>
            <?php
        }

        Bitrix\Main\Page\Frame::getInstance()->finishDynamicWithID('mobilemenu__favorite'.$iCalledID);
    }

    /**
     * @deprecated use \Aspro\Premier\Phones\Factory::create('mobile_menu')
     */
    public static function ShowMobileMenuPhones($arOptions = [])
    {
        $obPhones = Phones::create('mobile_menu', $arOptions);
        $obPhones->show();
    }

    /**
     * @deprecated use \Aspro\Premier\Phones\Factory::create('mobile')
     */
    public static function ShowHeaderMobilePhones(array $arOptions = [])
    {
        $obPhones = Phones::create('mobile', $arOptions);
        $obPhones->show();
    }

    /**
     * @deprecated use \Aspro\Premier\Phones\Factory::create('common')
     */
    public static function ShowHeaderPhones($class = '', $icon = '', $only_icon = false, $dropdownTop = false)
    {
        $obPhones = Phones::create(
            'common',
            [
                'CLASS' => $class,
                'DROPDOWN_TOP' => $dropdownTop,
            ]
        );
        $obPhones->show();
    }

    public static function ShowMobileMenuRegions()
    {
        static $iCalledID;
        ++$iCalledID;

        CBitrixComponent::includeComponentClass(static::partnerName.':regionality.list.'.static::solutionName);
        $arResult = Aspro\Premier\Components\RegionalityList::getResult();

        if (
            $arResult
            && (
                $arResult['USE_REGIONALITY']
                || (
                    $arResult['SHOW_CITY']
                    && $arResult['REAL_CITY']
                )
            )
        ) {
            Bitrix\Main\Composite\Engine::getInstance()->startDynamicWithID('mobilemenu__region'.$iCalledID);
            SolutionFunctions::showBlockHTML([
                'FILE' => 'menu/mobile/regions.php',
                'PARAMS' => [
                    'USE_REGIONALITY' => $arResult['USE_REGIONALITY'],
                    'CURRENT_REGION_TITLE_IN_HEADER' => $arResult['CURRENT_REGION_TITLE_IN_HEADER'],
                    'ONLY_SEARCH_ROW' => $arResult['ONLY_SEARCH_ROW'],
                ],
            ]);
            Bitrix\Main\Composite\Engine::getInstance()->finishDynamicWithID('mobilemenu__region'.$iCalledID);
        }
    }

    public static function ShowTopDetailBanner($arResult, $arParams)
    {
        $bg = ((isset($arResult['PROPERTIES']['BNR_TOP_BG']) && $arResult['PROPERTIES']['BNR_TOP_BG']['VALUE']) ? CFile::GetPath($arResult['PROPERTIES']['BNR_TOP_BG']['VALUE']) : SITE_TEMPLATE_PATH.'/images/top-bnr.jpg');
        $bShowBG = (isset($arResult['PROPERTIES']['BNR_TOP_IMG']) && $arResult['PROPERTIES']['BNR_TOP_IMG']['VALUE']);
        $title = ($arResult['IPROPERTY_VALUES'] && strlen($arResult['IPROPERTY_VALUES']['ELEMENT_PAGE_TITLE']) ? $arResult['IPROPERTY_VALUES']['ELEMENT_PAGE_TITLE'] : $arResult['NAME']);
        $text_color_style = ((isset($arResult['PROPERTIES']['CODE_TEXT']) && $arResult['PROPERTIES']['CODE_TEXT']['VALUE']) ? 'style="color:'.$arResult['PROPERTIES']['CODE_TEXT']['VALUE'].'"' : '');
        $bLanding = (isset($arResult['IS_LANDING']) && $arResult['IS_LANDING'] == 'Y');
    }

    public static function checkContentBlock($file, $prop = 'PROPERTY_ADDRESS_VALUE')
    {
        $arRegion = Regionality::getCurrentRegion();

        if ((static::checkContentFile($file) && !$arRegion) || ($arRegion && $arRegion[$prop])) {
            return true;
        }

        return false;
    }

    public static function formatJsName($name = '')
    {
        $name = str_replace('\\', '%99', $name); // replace symbol \

        return htmlspecialcharsbx($name);
    }

    public static function formatJsNameEx($name = '')
    {
        return static::formatJsName($name, ENT_QUOTES | ENT_HTML5);
    }

    public static function GetUserID()
    {
        static $userID;
        if ($userID === null) {
            global $USER;
            $userID = $USER->GetID();
            $userID = ($userID > 0 ? $userID : 0);
        }

        return $userID;
    }

    public static function options_replace($arA, $arB)
    {
        if (!is_array($arA) || !is_array($arB)) {
            return $arB;
        }

        foreach ($arB as $key => $value) {
            if (array_key_exists($key, $arA)) {
                if (is_array($value) && is_array($arA[$key])) {
                    $arA[$key] = static::options_replace($arA[$key], $value);
                } else {
                    $arA[$key] = $value;
                }
            } else {
                $arA[$key] = $value;
            }
        }

        return $arA;
    }

    public static function getDefaultThematic()
    {
        return 'UNIVERSAL';
    }

    public static function getCurrentThematic($SITE_ID = '')
    {
        $SITE_ID = strlen($SITE_ID) ? $SITE_ID : (defined('SITE_ID') ? SITE_ID : '');

        return Option::get(static::moduleID, 'THEMATIC', static::getDefaultThematic(), $SITE_ID);
    }

    public static function getCurrentPreset($SITE_ID = '')
    {
        static $arCurPresets;

        if (!isset($arCurPresets)) {
            $arCurPresets = [];
        }

        $SITE_ID = strlen($SITE_ID) ? $SITE_ID : (defined('SITE_ID') ? SITE_ID : '');

        if (!isset($arCurPresets[$SITE_ID])) {
            $arCurPresets[$SITE_ID] = false;

            $arPresets = [];
            if (strlen($curThematic = static::getCurrentThematic($SITE_ID))) {
                if (static::$arThematicsList && static::$arThematicsList[$curThematic]) {
                    $arPresets = static::$arPresetsList;
                    foreach ($arPresets as $id => &$arPreset) {
                        if (in_array($id, static::$arThematicsList[$curThematic]['PRESETS']['LIST'])) {
                            if (static::$arThematicsList[$curThematic]['OPTIONS'] && is_array(static::$arThematicsList[$curThematic]['OPTIONS'])) {
                                $arPreset['OPTIONS'] = static::options_replace($arPreset['OPTIONS'], static::$arThematicsList[$curThematic]['OPTIONS']);
                            }
                        } else {
                            unset($arPresets[$id]);
                        }
                    }
                    unset($arPreset);
                }
            }

            if ($arPresets) {
                $arFrontParametrs = static::GetFrontParametrsValues($SITE_ID);

                foreach (static::$arParametrsList as $blockCode => $arBlock) {
                    foreach ($arBlock['OPTIONS'] as $optionCode => $arOption) {
                        if (isset($arOption['THEME']) && $arOption['THEME'] === 'Y') {
                            foreach ($arPresets as $id => &$arPreset) {
                                if (!empty($arPreset['OPTIONS'])) {
                                    if (array_key_exists($optionCode, $arPreset['OPTIONS'])) {
                                        $presetValue = $arPreset['OPTIONS'][$optionCode];

                                        if (array_key_exists($optionCode, $arFrontParametrs)) {
                                            if (is_array($presetValue)) {
                                                if (array_key_exists('VALUE', $presetValue)) {
                                                    if ($arFrontParametrs[$optionCode] != $presetValue['VALUE']) {
                                                        unset($arPresets[$id]);
                                                        continue;
                                                    }
                                                }

                                                if (is_array($presetValue['ADDITIONAL_OPTIONS'])) {
                                                    if (is_array($presetValue['ADDITIONAL_OPTIONS'])) {
                                                        foreach ($presetValue['ADDITIONAL_OPTIONS'] as $subAddOptionCode => $subAddOptionValue) {
                                                            if (isset($arFrontParametrs[$subAddOptionCode.'_'.$presetValue['VALUE']])) {
                                                                if ($arFrontParametrs[$subAddOptionCode.'_'.$presetValue['VALUE']] != $subAddOptionValue) {
                                                                    unset($arPresets[$id]);
                                                                    continue 2;
                                                                }
                                                            }
                                                        }
                                                    }
                                                }

                                                if (is_array($presetValue['TOGGLE_OPTIONS'])) {
                                                    if (is_array($presetValue['TOGGLE_OPTIONS'])) {
                                                        foreach ($presetValue['TOGGLE_OPTIONS'] as $toggleOptionCode => $toggleOptionValue) {
                                                            if (isset($arFrontParametrs[$toggleOptionCode.'_'.$presetValue['VALUE']])) {
                                                                if (is_array($toggleOptionValue)) {
                                                                    if (array_key_exists('VALUE', $toggleOptionValue)) {
                                                                        if ($arFrontParametrs[$toggleOptionCode.'_'.$presetValue['VALUE']] != $toggleOptionValue['VALUE']) {
                                                                            unset($arPresets[$id]);
                                                                            continue 2;
                                                                        }
                                                                    }

                                                                    if (array_key_exists('ADDITIONAL_OPTIONS', $toggleOptionValue)) {
                                                                        foreach ($toggleOptionValue['ADDITIONAL_OPTIONS'] as $subAddOptionCode => $subAddOptionValue) {
                                                                            if (isset($arFrontParametrs[$subAddOptionCode.'_'.$presetValue['VALUE']])) {
                                                                                if ($arFrontParametrs[$subAddOptionCode.'_'.$presetValue['VALUE']] != $subAddOptionValue) {
                                                                                    unset($arPresets[$id]);
                                                                                    continue 3;
                                                                                }
                                                                            }
                                                                        }
                                                                    }
                                                                } else {
                                                                    if ($arFrontParametrs[$toggleOptionCode.'_'.$presetValue['VALUE']] != $toggleOptionValue) {
                                                                        unset($arPresets[$id]);
                                                                        continue 2;
                                                                    }
                                                                }
                                                            }
                                                        }
                                                    }
                                                }

                                                if (is_array($presetValue['SUB_PARAMS'])) {
                                                    foreach ($presetValue['SUB_PARAMS'] as $subOptionCode => $subValue) {
                                                        if (isset($arFrontParametrs[$presetValue['VALUE'].'_'.$subOptionCode])) {
                                                            if (is_array($subValue)) {
                                                                if (array_key_exists('VALUE', $subValue)) {
                                                                    if ($arFrontParametrs[$presetValue['VALUE'].'_'.$subOptionCode] != $subValue['VALUE']) {
                                                                        unset($arPresets[$id]);
                                                                        continue 2;
                                                                    }

                                                                    if (array_key_exists('TEMPLATE', $subValue) && array_key_exists($presetValue['VALUE'].'_'.$subOptionCode.'_TEMPLATE', $arFrontParametrs)) {
                                                                        if ($arFrontParametrs[$presetValue['VALUE'].'_'.$subOptionCode.'_TEMPLATE'] != $subValue['TEMPLATE']) {
                                                                            unset($arPresets[$id]);
                                                                            continue 2;
                                                                        }

                                                                        if (array_key_exists('ADDITIONAL_OPTIONS', $subValue)) {
                                                                            foreach ($subValue['ADDITIONAL_OPTIONS'] as $addSubOptionTemplateCode => $addSubOptionTemplateValue) {
                                                                                if (array_key_exists($presetValue['VALUE'].'_'.$subOptionCode.'_'.$addSubOptionTemplateCode.'_'.$subValue['TEMPLATE'], $arFrontParametrs)) {
                                                                                    if ($arFrontParametrs[$presetValue['VALUE'].'_'.$subOptionCode.'_'.$addSubOptionTemplateCode.'_'.$subValue['TEMPLATE']] != $addSubOptionTemplateValue) {
                                                                                        unset($arPresets[$id]);
                                                                                        continue 3;
                                                                                    }
                                                                                }
                                                                            }
                                                                        }
                                                                    }

                                                                    if (is_array($subValue['INDEX_BLOCK_OPTIONS'])) {
                                                                        if (is_array($subValue['INDEX_BLOCK_OPTIONS']['TOP'])) {
                                                                            foreach ($subValue['INDEX_BLOCK_OPTIONS']['TOP'] as $topCode => $topValue) {
                                                                                if (array_key_exists($topCode.'_'.$subOptionCode.'_'.$presetValue['VALUE'], $arFrontParametrs)) {
                                                                                    if ($arFrontParametrs[$topCode.'_'.$subOptionCode.'_'.$presetValue['VALUE']] != $topValue) {
                                                                                        unset($arPresets[$id]);
                                                                                        continue 2;
                                                                                    }
                                                                                }
                                                                            }
                                                                        }

                                                                        if (is_array($subValue['INDEX_BLOCK_OPTIONS']['BOTTOM'])) {
                                                                            foreach ($subValue['INDEX_BLOCK_OPTIONS']['BOTTOM'] as $bottomCode => $bottomValue) {
                                                                                if (array_key_exists($bottomCode.'_'.$subOptionCode.'_'.$presetValue['VALUE'], $arFrontParametrs)) {
                                                                                    if ($arFrontParametrs[$bottomCode.'_'.$subOptionCode.'_'.$presetValue['VALUE']] != $bottomValue) {
                                                                                        unset($arPresets[$id]);
                                                                                        continue 2;
                                                                                    }
                                                                                }
                                                                            }
                                                                        }
                                                                    }
                                                                }
                                                            } else {
                                                                if ($arFrontParametrs[$presetValue['VALUE'].'_'.$subOptionCode] != $subValue) {
                                                                    unset($arPresets[$id]);
                                                                    continue 2;
                                                                }
                                                            }
                                                        }
                                                    }
                                                }

                                                if (is_array($presetValue['DEPENDENT_PARAMS'])) {
                                                    foreach ($presetValue['DEPENDENT_PARAMS'] as $depOptionCode => $depValue) {
                                                        if (isset($arFrontParametrs[$depOptionCode])) {
                                                            if (is_array($depValue)) {
                                                                if (array_key_exists('VALUE', $depValue)) {
                                                                    if ($arFrontParametrs[$depOptionCode] != $depValue['VALUE']) {
                                                                        unset($arPresets[$id]);
                                                                        continue 2;
                                                                    }

                                                                    if (is_array($depValue['TOGGLE_OPTIONS'])) {
                                                                        if (is_array($depValue['TOGGLE_OPTIONS'])) {
                                                                            foreach ($depValue['TOGGLE_OPTIONS'] as $toggleOptionCode => $toggleOptionValue) {
                                                                                if (isset($arFrontParametrs[$toggleOptionCode.'_'.$depValue['VALUE']])) {
                                                                                    if (is_array($toggleOptionValue)) {
                                                                                        if (array_key_exists('VALUE', $toggleOptionValue)) {
                                                                                            if ($arFrontParametrs[$toggleOptionCode.'_'.$depValue['VALUE']] != $toggleOptionValue['VALUE']) {
                                                                                                unset($arPresets[$id]);
                                                                                                continue 3;
                                                                                            }
                                                                                        }

                                                                                        if (array_key_exists('ADDITIONAL_OPTIONS', $toggleOptionValue)) {
                                                                                            foreach ($toggleOptionValue['ADDITIONAL_OPTIONS'] as $subAddOptionCode => $subAddOptionValue) {
                                                                                                if (isset($arFrontParametrs[$subAddOptionCode.'_'.$depValue['VALUE']])) {
                                                                                                    if ($arFrontParametrs[$subAddOptionCode.'_'.$depValue['VALUE']] != $subAddOptionValue) {
                                                                                                        unset($arPresets[$id]);
                                                                                                        continue 4;
                                                                                                    }
                                                                                                }
                                                                                            }
                                                                                        }
                                                                                    } else {
                                                                                        if ($arFrontParametrs[$toggleOptionCode.'_'.$depValue['VALUE']] != $toggleOptionValue) {
                                                                                            unset($arPresets[$id]);
                                                                                            continue 3;
                                                                                        }
                                                                                    }
                                                                                }
                                                                            }
                                                                        }
                                                                    }
                                                                }
                                                            } else {
                                                                if ($arFrontParametrs[$depOptionCode] != $depValue) {
                                                                    unset($arPresets[$id]);
                                                                    continue 2;
                                                                }
                                                            }
                                                        }
                                                    }
                                                }

                                                if (array_key_exists('ORDER', $presetValue)) {
                                                    if (isset($arFrontParametrs['SORT_ORDER_'.$optionCode.'_'.$presetValue['VALUE']])) {
                                                        if ($arFrontParametrs['SORT_ORDER_'.$optionCode.'_'.$presetValue['VALUE']] != $presetValue['ORDER']) {
                                                            unset($arPresets[$id]);
                                                            continue;
                                                        }
                                                    }
                                                }
                                            } else {
                                                if ($arFrontParametrs[$optionCode] != $presetValue) {
                                                    unset($arPresets[$id]);
                                                    continue;
                                                }
                                            }
                                        }
                                    }
                                } else {
                                    unset($arPresets[$id]);
                                    continue;
                                }
                            }
                            unset($arPreset);
                        }
                    }
                }
            }

            if ($arPresets) {
                return $arCurPresets[$SITE_ID] = key($arPresets);
            }
        }

        return $arCurPresets[$SITE_ID];
    }

    public static function getCurrentPresetBannerIndex($SITE_ID = '')
    {
        $SITE_ID = strlen($SITE_ID) ? $SITE_ID : (defined('SITE_ID') ? SITE_ID : '');

        if ($curPreset = static::getCurrentPreset($SITE_ID)) {
            $precetID = $curPreset;
        } elseif ($curThematic = static::getCurrentThematic($SITE_ID)) {
            $precetID = static::$arThematicsList[$curThematic]['PRESETS']['DEFAULT'];
        } else {
            $precetID = static::$arThematicsList['UNVERSAL']['PRESETS']['DEFAULT'];
        }

        if ($precetID) {
            static::$arPresetsList[$precetID]['BANNER_INDEX'] = intval(static::$arPresetsList[$precetID]['BANNER_INDEX']);

            return static::$arPresetsList[$precetID]['BANNER_INDEX'] > 1 ? static::$arPresetsList[$precetID]['BANNER_INDEX'] : 1;
        } else {
            return 1;
        }
    }

    public static function CheckAdditionalChainInMultiLevel(&$arResult, &$arParams, &$arElement)
    {
        global $APPLICATION;
        $APPLICATION->arAdditionalChain = false;
        if ($arParams['INCLUDE_IBLOCK_INTO_CHAIN'] == 'Y' && isset(CPremierCache::$arIBlocksInfo[$arParams['IBLOCK_ID']]['NAME'])) {
            $APPLICATION->AddChainItem(CPremierCache::$arIBlocksInfo[$arParams['IBLOCK_ID']]['NAME'], $arElement['~LIST_PAGE_URL']);
        }

        if ($arParams['ADD_SECTIONS_CHAIN'] == 'Y') {
            if ($arSection = CPremierCache::CIBlockSection_GetList(['CACHE' => ['TAG' => CPremierCache::GetIBlockCacheTag($arElement['IBLOCK_ID']), 'MULTI' => 'N']], static::GetCurrentSectionFilter($arResult['VARIABLES'], $arParams), false, ['ID', 'NAME'])) {
                $rsPath = CIBlockSection::GetNavChain($arParams['IBLOCK_ID'], $arSection['ID']);
                $rsPath->SetUrlTemplates('', $arParams['SECTION_URL']);
                while($arPath = $rsPath->GetNext()) {
                    $ipropValues = new Bitrix\Iblock\InheritedProperty\SectionValues($arParams['IBLOCK_ID'], $arPath['ID']);
                    $arPath['IPROPERTY_VALUES'] = $ipropValues->getValues();
                    $arSection['PATH'][] = $arPath;
                    $arSection['SECTION_URL'] = $arPath['~SECTION_PAGE_URL'];
                }

                foreach ($arSection['PATH'] as $arPath) {
                    if ($arPath['IPROPERTY_VALUES']['SECTION_PAGE_TITLE'] != '') {
                        $APPLICATION->AddChainItem($arPath['IPROPERTY_VALUES']['SECTION_PAGE_TITLE'], $arPath['~SECTION_PAGE_URL']);
                    } else {
                        $APPLICATION->AddChainItem($arPath['NAME'], $arPath['~SECTION_PAGE_URL']);
                    }
                }
            }
        }
        if ($arParams['ADD_ELEMENT_CHAIN'] == 'Y') {
            $ipropValues = new Bitrix\Iblock\InheritedProperty\ElementValues($arParams['IBLOCK_ID'], $arElement['ID']);
            $arElement['IPROPERTY_VALUES'] = $ipropValues->getValues();
            if ($arElement['IPROPERTY_VALUES']['ELEMENT_PAGE_TITLE'] != '') {
                $APPLICATION->AddChainItem($arElement['IPROPERTY_VALUES']['ELEMENT_PAGE_TITLE']);
            } else {
                $APPLICATION->AddChainItem($arElement['NAME']);
            }
        }
    }

    public static function CheckDetailPageUrlInMultilevel(&$arResult)
    {
        if ($arResult['ITEMS']) {
            $arItemsIDs = $arItems = [];
            $CurrentSectionID = false;
            foreach ($arResult['ITEMS'] as $arItem) {
                $arItemsIDs[] = $arItem['ID'];
            }

            $arItems = CPremierCache::CIBLockElement_GetList(['CACHE' => ['TAG' => CPremierCache::GetIBlockCacheTag($arParams['IBLOCK_ID']), 'GROUP' => ['ID'], 'MULTI' => 'N']], ['ID' => $arItemsIDs], false, false, ['ID', 'IBLOCK_SECTION_ID', 'DETAIL_PAGE_URL']);
            if ($arResult['SECTION']['PATH']) {
                for($i = count($arResult['SECTION']['PATH']) - 1; $i >= 0; --$i) {
                    if (CSite::InDir($arResult['SECTION']['PATH'][$i]['SECTION_PAGE_URL'])) {
                        $CurrentSectionID = $arResult['SECTION']['PATH'][$i]['ID'];
                        break;
                    }
                }
            }
            foreach ($arResult['ITEMS'] as $i => $arItem) {
                if (is_array($arItems[$arItem['ID']]['DETAIL_PAGE_URL'])) {
                    if ($arItems[$arItem['ID']]['DETAIL_PAGE_URL'][$CurrentSectionID]) {
                        $arResult['ITEMS'][$i]['DETAIL_PAGE_URL'] = $arItems[$arItem['ID']]['DETAIL_PAGE_URL'][$CurrentSectionID];
                    }
                }
                if (is_array($arItems[$arItem['ID']]['IBLOCK_SECTION_ID'])) {
                    $arResult['ITEMS'][$i]['IBLOCK_SECTION_ID'] = $CurrentSectionID;
                }
            }
        }
    }

    public static function unique_multidim_array($array, $key)
    {
        $temp_array = [];
        $i = 0;
        $key_array = [];

        foreach ($array as $val) {
            if (!in_array($val[$key], $key_array)) {
                $key_array[$i] = $val[$key];
                $temp_array[$i] = $val;
            }
            ++$i;
        }

        return $temp_array;
    }

    public static function Start()
    {
        global $APPLICATION;

        if (!defined('ASPRO_USE_ONENDBUFFERCONTENT_HANDLER')) {
            define('ASPRO_USE_ONENDBUFFERCONTENT_HANDLER', 'Y');
        }

        // is Lighthouse
        $bPageSpeedTest = static::isPageSpeedTest();
        if ($bPageSpeedTest) {
            Bitrix\Main\Data\StaticHtmlCache::getInstance()->markNonCacheable();
        }

        // update theme values
        static::UpdateFrontParametrsValues();

        // get site options
        $arTheme = static::GetFrontParametrsValues(SITE_ID);

        // global flag for OnEndBufferContentHandler
        $GLOBALS['_USE_LAZY_LOAD_PREMIER_'] = $arTheme['USE_LAZY_LOAD'] === 'Y';

        $APPLICATION->SetPageProperty('viewport', 'initial-scale=1.0, width=device-width, maximum-scale=1');
        $APPLICATION->SetPageProperty('HandheldFriendly', 'true');
        $APPLICATION->SetPageProperty('apple-mobile-web-app-capable', 'yes');
        $APPLICATION->SetPageProperty('apple-mobile-web-app-status-bar-style', 'black');
        $APPLICATION->SetPageProperty('SKYPE_TOOLBAR', 'SKYPE_TOOLBAR_PARSER_COMPATIBLE');

        // PWA manifest
        Aspro\Premier\PWA::showMeta(SITE_ID);

        static::setCssVariables($arTheme);

        // register js and css libs
        SolutionExtensions::register();

        // mutation observer
        $APPLICATION->AddHeadScript(SITE_TEMPLATE_PATH.'/js/observer.js');

        // inline jquery for fast inline CheckTopMenuDotted function
        $APPLICATION->AddHeadString('
            <script src="'.$APPLICATION->oAsset->getFullAssetPath(SITE_TEMPLATE_PATH.'/js/app.js').'"></script>
            <script data-skip-moving="true" src="'.static::getJQuerySrc().'"></script>
            <script data-skip-moving="true" src="'.$APPLICATION->oAsset->getFullAssetPath(SITE_TEMPLATE_PATH.'/js/dotmenu.js').'"></script>
        ');

        // bootstrap
        if ($arTheme['USE_BOOTSTRAP'] === 'Y') {
            SolutionExtensions::init('bootstrap');
        } else {
            $APPLICATION->SetAdditionalCSS(SITE_TEMPLATE_PATH.'/css/lite.bootstrap.css');
            $APPLICATION->AddHeadScript(SITE_TEMPLATE_PATH.'/js/lite.bootstrap.js');
        }

        $APPLICATION->SetAdditionalCSS(SITE_TEMPLATE_PATH.'/css/jqModal.css');
        $APPLICATION->SetAdditionalCSS(SITE_TEMPLATE_PATH.'/vendor/css/ripple.css');

        $APPLICATION->SetAdditionalCSS(SITE_TEMPLATE_PATH.'/css/buttons.css');
        $APPLICATION->SetAdditionalCSS(SITE_TEMPLATE_PATH.'/css/svg.css');
        $APPLICATION->SetAdditionalCSS(SITE_TEMPLATE_PATH.'/css/header.css');
        $APPLICATION->SetAdditionalCSS(SITE_TEMPLATE_PATH.'/css/footer.css');
        $APPLICATION->SetAdditionalCSS(SITE_TEMPLATE_PATH.'/css/mobile-header.css');
        $APPLICATION->SetAdditionalCSS(SITE_TEMPLATE_PATH.'/css/mobile-menu.css');

        if ($arTheme['TOP_MENU_FIXED'] === 'Y') {
            $APPLICATION->SetAdditionalCSS(SITE_TEMPLATE_PATH.'/css/header-fixed.css');
        }

        $APPLICATION->SetAdditionalCSS(SITE_TEMPLATE_PATH.'/css/page-title-breadcrumb-pagination.css');
        $APPLICATION->SetAdditionalCSS(SITE_TEMPLATE_PATH.'/css/social-icons.css');
        $APPLICATION->SetAdditionalCSS(SITE_TEMPLATE_PATH.'/css/left-menu.css');

        $APPLICATION->SetAdditionalCSS(SITE_TEMPLATE_PATH.'/css/tabs.css');
        $APPLICATION->SetAdditionalCSS(SITE_TEMPLATE_PATH.'/css/bg-banner.css');
        $APPLICATION->SetAdditionalCSS(SITE_TEMPLATE_PATH.'/css/item-views.css');

        static::setBlocksCss();

        if (static::IsMainPage()) {
            $APPLICATION->SetAdditionalCSS(SITE_TEMPLATE_PATH.'/css/conditional/index-page.css');
        }

        $APPLICATION->SetAdditionalCSS(SITE_TEMPLATE_PATH.'/css/form.css', true);
        $APPLICATION->SetAdditionalCSS(SITE_TEMPLATE_PATH.'/css/colored.css', true);
        $APPLICATION->SetAdditionalCSS(SITE_TEMPLATE_PATH.'/css/responsive.css', true);
        $APPLICATION->AddHeadString('<link href="'.$APPLICATION->oAsset->getFullAssetPath(SITE_TEMPLATE_PATH.'/css/print.css').'" data-template-style="true" rel="stylesheet" media="print">');

        $APPLICATION->AddHeadScript(SITE_TEMPLATE_PATH.'/vendor/jquery.cookie.js');
        $APPLICATION->AddHeadScript(SITE_TEMPLATE_PATH.'/vendor/jquery.validate.min.js');
        $APPLICATION->AddHeadScript(SITE_TEMPLATE_PATH.'/vendor/js/ripple.js');
        $APPLICATION->AddHeadScript(SITE_TEMPLATE_PATH.'/js/detectmobilebrowser.js');
        $APPLICATION->AddHeadScript(SITE_TEMPLATE_PATH.'/js/matchMedia.js');
        $APPLICATION->AddHeadScript(SITE_TEMPLATE_PATH.'/js/jquery.actual.min.js');
        // $APPLICATION->AddHeadScript(SITE_TEMPLATE_PATH.'/js/jquery-ui.min.js');
        $APPLICATION->AddHeadScript(SITE_TEMPLATE_PATH.'/js/jquery.plugin.min.js');
        $APPLICATION->AddHeadScript(SITE_TEMPLATE_PATH.'/js/jquery.inputmask.bundle.min.js', true);
        // $APPLICATION->AddHeadScript(SITE_TEMPLATE_PATH.'/js/jquery.alphanumeric.js');
        $APPLICATION->AddHeadScript(SITE_TEMPLATE_PATH.'/js/jqModal.js');

        $APPLICATION->AddHeadScript(SITE_TEMPLATE_PATH.'/js/scrollTabs.js');
        SolutionExtensions::init('file_input');

        static::setBlocksJs();

        if ($arTheme['USE_LAZY_LOAD'] === 'Y' && !static::checkMask(Option::get(static::moduleID, 'LAZY_LOAD_EXCEPTIONS', ''))) {
            $APPLICATION->AddHeadString('<script>window.lazySizesConfig = window.lazySizesConfig || {};lazySizesConfig.loadMode = 1;lazySizesConfig.expand = 200;lazySizesConfig.expFactor = 1;lazySizesConfig.hFac = 0.1;window.lazySizesConfig.loadHidden = false;</script>');
            $APPLICATION->AddHeadString('<script src="'.SITE_TEMPLATE_PATH.'/vendor/ls.unveilhooks.min.js" data-skip-moving="true" defer=""></script>');
            $APPLICATION->AddHeadString('<script src="'.SITE_TEMPLATE_PATH.'/vendor/lazysizes.min.js" data-skip-moving="true" defer=""></script>');
        }

        $APPLICATION->AddHeadScript(SITE_TEMPLATE_PATH.'/js/general.js');
        $APPLICATION->AddHeadScript(SITE_TEMPLATE_PATH.'/js/mobile.js');
        $APPLICATION->AddHeadScript(SITE_TEMPLATE_PATH.'/js/custom.js');

        if (strlen($arTheme['FAVICON_IMAGE'])) {
            $file_ext = pathinfo($arTheme['FAVICON_IMAGE'], PATHINFO_EXTENSION);
            $fav_ext = $file_ext ? $file_ext : 'ico';
            $fav_type = '';

            switch ($fav_ext) {
                case 'ico':
                    $fav_type = 'image/x-icon';
                    break;
                case 'svg':
                    $fav_type = 'image/svg+xml';
                    break;
                case 'png':
                    $fav_type = 'image/png';
                    break;
                case 'jpg':
                    $fav_type = 'image/jpeg';
                    break;
                case 'gif':
                    $fav_type = 'image/gif';
                    break;
                case 'bmp':
                    $fav_type = 'image/bmp';
                    break;
            }

            $APPLICATION->AddHeadString('<link rel="shortcut icon" href="'.$arTheme['FAVICON_IMAGE'].'" type="'.$fav_type.'" />', true);
        }

        if (strlen($arTheme['APPLE_TOUCH_ICON_IMAGE'])) {
            $APPLICATION->AddHeadString('<link rel="apple-touch-icon" sizes="180x180" href="'.$arTheme['APPLE_TOUCH_ICON_IMAGE'].'" />', true);
        }

        // change default logo color
        if (
            $arTheme['THEME_VIEW_COLOR'] === 'DARK'
            || (
                $arTheme['THEME_VIEW_COLOR'] === 'DEFAULT'
                && isset($_COOKIE['prefers-color-scheme'])
                && $_COOKIE['prefers-color-scheme'] === 'dark'
            )
        ) {
            $APPLICATION->SetPageProperty('HEADER_LOGO', 'light');
            $APPLICATION->SetPageProperty('HEADER_FIXED_LOGO', 'light');
            $APPLICATION->SetPageProperty('HEADER_MOBILE_LOGO', 'light');
        }

        static::showBgImage(SITE_ID, $arTheme);

        CAjax::Init();
        SolutionExtensions::init(['metrika.goals', 'logo']);
        static::addExtensionsByCondition();
        static::addCodeByCondition();

        // need for solution class and variables
        include_once $_SERVER['DOCUMENT_ROOT'].SITE_TEMPLATE_PATH.'/vendor/php/solution.php';

        static::SetJSOptions();

        if (static::IsOrderPage()) {
            static::showUserConsentOrder();
        }
    }

    public static function addExtensionsByCondition()
    {
        $arExtensions = [];

        // get site options
        $arTheme = static::GetFrontParametrsValues(SITE_ID);

        if (
            $arTheme['ORDER_VIEW'] === 'Y'
            || $arTheme['CATALOG_COMPARE'] === 'Y'
            || $arTheme['SHOW_FAVORITE'] === 'Y'
        ) {
            /* item action & notice */
            $arExtensions['item_action'] = 'item_action';
            $arExtensions['notice'] = 'notice';
        } elseif ($arTheme['CABINET'] === 'Y') {
            /* only notice */
            $arExtensions['notice'] = 'notice';
        }

        /* basket */
        if (static::IsBasketPage()) {
            $arExtensions['basket'] = 'basket';
            if ($arTheme['SHOW_SHARE_BASKET'] === 'Y') {
                $arExtensions['share'] = 'share';
            }
        }

        /* order */
        if (static::IsOrderPage()) {
            $arExtensions['eye.password'] = 'eye.password';
            $arExtensions['order'] = 'order';
        }

        /* scroll_to_top */
        if ($arTheme['SCROLLTOTOP_TYPE'] !== 'NONE') {
            $arExtensions['scroll_to_top'] = 'scroll_to_top';
        }

        /* define real region */
        if ($arTheme['USE_REGIONALITY'] === 'Y') {
            $arExtensions['regions.define'] = 'regions.define';
        }

        if ($arExtensions) {
            SolutionExtensions::init(array_keys($arExtensions));
        }
    }

    public static function addCodeByCondition()
    {
        /* basket */
        if (static::IsBasketPage()) {
            Aspro\Premier\Functions\Basket::showPriceFormat();
        }
    }

    public static function ShowPageProps($prop)
    {
        /* @global CMain $APPLICATION */
        global $APPLICATION;
        $APPLICATION->AddBufferContent(['CPremier', 'GetPageProps'], $prop);
    }

    public static function GetPageProps($prop)
    {
        /* @global CMain $APPLICATION */
        global $APPLICATION;

        if ($prop == 'ERROR_404') {
            return defined($prop) ? 'with_error' : '';
        } else {
            $val = $APPLICATION->GetProperty($prop);
            if (!empty($val)) {
                return $val;
            }
        }

        return '';
    }

    public static function CopyFaviconToSiteDir($arValue, $siteID = '')
    {
        if ($siteID) {
            if (is_string($arValue) && $arValue) {
                $arValue = static::unserialize($arValue);
            }

            if (isset($arValue[0]) && $arValue[0]) {
                $imageSrc = $_SERVER['DOCUMENT_ROOT'].CFile::GetPath($arValue[0]);
            } else {
                if ($arTemplate = static::GetSiteTemplate($siteID)) {
                    $imageSrc = preg_replace('@/+@', '/', $arTemplate['PATH'].'/images/favicon.ico');
                }
            }

            $arSite = CSite::GetByID($siteID)->Fetch();

            if (!file_exists($imageSrc)) {
                $imageSrc = preg_replace('@/+@', '/', $arSite['ABS_DOC_ROOT'].'/'.$arSite['DIR'].'/include/favicon.ico');
            }

            if (file_exists($imageSrc)) {
                $file_ext = pathinfo($imageSrc, PATHINFO_EXTENSION);
                $fav_ext = $file_ext ? $file_ext : 'ico';

                $imageDest = preg_replace('@/+@', '/', $arSite['ABS_DOC_ROOT'].'/'.$arSite['DIR'].'/favicon.'.$fav_ext);

                if (file_exists($imageDest)) {
                    if (sha1_file($imageSrc) == sha1_file($imageDest)) {
                        return;
                    }
                }

                $arFavExtFiles = ['ico', 'png', 'gif', 'bmp', 'jpg', 'svg'];
                foreach ($arFavExtFiles as $unlinkExt) {
                    $imageUnlink = preg_replace('@/+@', '/', $arSite['ABS_DOC_ROOT'].'/'.$arSite['DIR'].'/favicon.'.$unlinkExt);
                    if (file_exists($imageUnlink)) {
                        @unlink($imageUnlink);
                    }
                }

                // @unlink($imageDest);
                @copy($imageSrc, $imageDest);
            }
        }
    }

    public static function GetSiteTemplate($siteID = '')
    {
        static $arCache;
        $arTemplate = [];

        if (strlen($siteID)) {
            if (!isset($arCache)) {
                $arCache = [];
            }

            if (!isset($arCache[$siteID])) {
                $dbRes = CSite::GetTemplateList($siteID);
                while($arTemplate = $dbRes->Fetch()) {
                    if (!strlen($arTemplate['CONDITION'])) {
                        if (file_exists($arTemplate['PATH'] = $_SERVER['DOCUMENT_ROOT'].'/bitrix/templates/'.$arTemplate['TEMPLATE'])) {
                            $arTemplate['DIR'] = '/bitrix/templates/'.$arTemplate['TEMPLATE'];
                            break;
                        } elseif (file_exists($arTemplate['PATH'] = $_SERVER['DOCUMENT_ROOT'].'/local/templates/'.$arTemplate['TEMPLATE'])) {
                            $arTemplate['DIR'] = '/local/templates/'.$arTemplate['TEMPLATE'];
                            break;
                        }
                    }
                }

                if ($arTemplate) {
                    $arCache[$siteID] = $arTemplate;
                }
            } else {
                $arTemplate = $arCache[$siteID];
            }
        }

        return $arTemplate;
    }

    public static function ShowListRegions($arParams = [])
    {
        static $iCalledID;
        ++$iCalledID;

        global $arTheme, $APPLICATION;

        $template = strtolower($arTheme['USE_REGIONALITY']['DEPENDENT_PARAMS']['REGIONALITY_VIEW']['VALUE']);
        if (
            $arTheme['USE_REGIONALITY']['DEPENDENT_PARAMS']['REGIONALITY_SEARCH_ROW']['VALUE'] == 'Y'
            && $template == 'select'
        ) {
            $template = 'popup_regions';
        }

        ob_start();
        ?>
        <?$APPLICATION->IncludeComponent(
            'aspro:regionality.list.'.static::solutionName,
            $template,
            $arParams,
            false,
            ['HIDE_ICONS' => 'Y']
        ); ?>
        <?php
        $html = trim(ob_get_clean());
        if (strlen($html)) {
            $frame = new Bitrix\Main\Page\FrameHelper('header-regionality-block'.$iCalledID);
            $frame->begin();

            echo $html;

            $frame->end();
        }
    }

    public static function FormatPriceShema($strPrice = '', $bShowSchema = true, $arElementProps = [])
    {
        if (strlen($strPrice = trim($strPrice))) {
            $bFilterPrice = false;
            if (isset($arElementProps['FILTER_PRICE']) && $arElementProps['FILTER_PRICE']['VALUE'] !== '' && $arElementProps['FILTER_PRICE']['VALUE'] >= 0 && $bShowSchema) {
                $strPrice .= '<meta itemprop="price" content="'.$arElementProps['FILTER_PRICE']['VALUE'].'">';
                $bFilterPrice = true;
            }

            if (isset($arElementProps['PRICE_CURRENCY']) && $arElementProps['PRICE_CURRENCY']['VALUE_XML_ID'] != null) {
                $strPrice = str_replace('#CURRENCY#', $arElementProps['PRICE_CURRENCY']['VALUE'], $strPrice);
            }

            if (isset($arElementProps['PRICE_CURRENCY']) && $arElementProps['PRICE_CURRENCY']['VALUE_XML_ID'] != null && $bShowSchema) {
                $strPrice .= '<meta itemprop="priceCurrency" content="'.$arElementProps['PRICE_CURRENCY']['VALUE_XML_ID'].'">';
            } else {
                $arCur = [
                    '$' => 'USD',
                    GetMessage('PREMIER_CUR_EUR1') => 'EUR',
                    GetMessage('PREMIER_CUR_RUB1') => 'RUB',
                    GetMessage('PREMIER_CUR_RUB2') => 'RUB',
                    GetMessage('PREMIER_CUR_UAH1') => 'UAH',
                    GetMessage('PREMIER_CUR_UAH2') => 'UAH',
                    GetMessage('PREMIER_CUR_RUB3') => 'RUB',
                    GetMessage('PREMIER_CUR_RUB4') => 'RUB',
                    GetMessage('PREMIER_CUR_RUB5') => 'RUB',
                    GetMessage('PREMIER_CUR_RUB6') => 'RUB',
                    GetMessage('PREMIER_CUR_RUB3') => 'RUB',
                    GetMessage('PREMIER_CUR_UAH3') => 'UAH',
                    GetMessage('PREMIER_CUR_RUB5') => 'RUB',
                    GetMessage('PREMIER_CUR_UAH6') => 'UAH',
                ];
                foreach ($arCur as $curStr => $curCode) {
                    if (strpos($strPrice, $curStr) !== false) {
                        $priceVal = str_replace($curStr, '', $strPrice);
                        if ($bShowSchema) {
                            return str_replace([$curStr, $priceVal], ['<span class="currency" itemprop="priceCurrency" content="'.$curCode.'">'.$curStr.'</span>', '<span itemprop="price" content="'.$priceVal.'">'.$priceVal.'</span>'], $strPrice);
                        } else {
                            return str_replace([$curStr, $priceVal], ['<span class="currency">'.$curStr.'</span>', '<span>'.$priceVal.'</span>'], $strPrice);
                        }
                    }
                }
            }
        }

        return $strPrice;
    }

    public static function GetBannerStyle($bannerwidth, $topmenu)
    {
        /* $style = "";

         if ($bannerwidth == "WIDE") {
             $style = ".maxwidth-banner{max-width: 1550px;}";
         }
         elseif ($bannerwidth == "MIDDLE") {
             $style = ".maxwidth-banner{max-width: 1450px;}";
         }
         elseif ($bannerwidth == "NARROW") {
             $style = ".maxwidth-banner{max-width: 1343px; padding: 0 16px;}";
             if ($topmenu !== 'LIGHT') {
                 $style .= ".banners-big{margin-top:20px;}";
             }
         }
         else{
             $style = ".maxwidth-banner{max-width: auto;}";
         }

         return "<style>".$style."</style>";*/
    }

    public static function GetIndexPageBlocks($pageAbsPath, $pageBlocksPrefix, $pageBlocksDirName = 'page_blocks')
    {
        $arResult = [];

        if ($pageAbsPath && $pageBlocksPrefix) {
            $pageAbsPath = str_replace('//', '//', $pageAbsPath).'/';
            if (is_dir($pageBlocksAbsPath = str_replace('', '', $pageAbsPath.(strlen($pageBlocksDirName) ? $pageBlocksDirName : '')))) {
                if ($arPageBlocks = glob($pageBlocksAbsPath.'/*.php')) {
                    foreach ($arPageBlocks as $file) {
                        $file = str_replace('.php', '', basename($file));
                        if (strpos($file, $pageBlocksPrefix) !== false) {
                            $arResult[$file] = $file;
                        }
                    }
                }
            }
        }

        return $arResult;
    }

    public static function GetComponentTemplatePageBlocks($templateAbsPath, $pageBlocksDirName = 'page_blocks')
    {
        $arResult = ['SECTIONS' => [], 'SUBSECTIONS' => [], 'ELEMENTS' => [], 'ELEMENTS_TABLE' => [], 'ELEMENTS_LIST' => [], 'ELEMENTS_PRICE' => [], 'ELEMENT' => []];

        if ($templateAbsPath) {
            $templateAbsPath = str_replace('//', '//', $templateAbsPath).'/';
            if (is_dir($pageBlocksAbsPath = str_replace('//', '/', $templateAbsPath.(strlen($pageBlocksDirName) ? $pageBlocksDirName : '')))) {
                if ($arPageBlocks = glob($pageBlocksAbsPath.'/*.php')) {
                    foreach ($arPageBlocks as $file) {
                        $file = str_replace('.php', '', basename($file));
                        if (strpos($file, 'sections_') !== false) {
                            $arResult['SECTIONS'][$file] = $file;
                        } elseif (strpos($file, 'section_') !== false) {
                            $arResult['SUBSECTIONS'][$file] = $file;
                        } elseif (strpos($file, 'list_elements_') !== false) {
                            $arResult['ELEMENTS'][$file] = $file;
                        } elseif (strpos($file, 'catalog_table') !== false) {
                            $arResult['ELEMENTS_TABLE'][$file] = $file;
                        } elseif (strpos($file, 'catalog_list') !== false) {
                            $arResult['ELEMENTS_LIST'][$file] = $file;
                        } elseif (strpos($file, 'catalog_price') !== false) {
                            $arResult['ELEMENTS_PRICE'][$file] = $file;
                        } elseif (strpos($file, 'element_') !== false) {
                            $arResult['ELEMENT'][$file] = $file;
                        } elseif (strpos($file, 'fast_view_') !== false) {
                            $arResult['FAST_VIEW_ELEMENT'][$file] = $file;
                        } elseif (strpos($file, 'bigdata_') !== false) {
                            $arResult['BIGDATA'][$file] = $file;
                        } elseif (strpos($file, 'landing_') !== false) {
                            $arResult['LANDING'][$file] = $file;
                        }
                    }
                }
            }
        }

        return $arResult;
    }

    public static function GetComponentTemplatePageBlocksParams($arPageBlocks)
    {
        $arResult = [];

        if ($arPageBlocks && is_array($arPageBlocks)) {
            if (isset($arPageBlocks['SECTIONS']) && $arPageBlocks['SECTIONS'] && is_array($arPageBlocks['SECTIONS'])) {
                $arResult['SECTIONS_TYPE_VIEW'] = [
                    'PARENT' => 'BASE',
                    'SORT' => 1,
                    'NAME' => GetMessage('M_SECTIONS_TYPE_VIEW'),
                    'TYPE' => 'LIST',
                    'VALUES' => $arPageBlocks['SECTIONS'],
                    'DEFAULT' => key($arPageBlocks['SECTIONS']),
                    'REFRESH' => 'Y',
                ];
            }
            if (isset($arPageBlocks['SUBSECTIONS']) && $arPageBlocks['SUBSECTIONS'] && is_array($arPageBlocks['SUBSECTIONS'])) {
                $arResult['SECTION_TYPE_VIEW'] = [
                    'PARENT' => 'BASE',
                    'SORT' => 1,
                    'NAME' => GetMessage('M_SECTION_TYPE_VIEW'),
                    'TYPE' => 'LIST',
                    'VALUES' => $arPageBlocks['SUBSECTIONS'],
                    'DEFAULT' => key($arPageBlocks['SUBSECTIONS']),
                    'REFRESH' => 'Y',
                ];
            }
            if (isset($arPageBlocks['ELEMENTS']) && $arPageBlocks['ELEMENTS'] && is_array($arPageBlocks['ELEMENTS'])) {
                $arResult['SECTION_ELEMENTS_TYPE_VIEW'] = [
                    'PARENT' => 'BASE',
                    'SORT' => 1,
                    'NAME' => GetMessage('M_SECTION_ELEMENTS_TYPE_VIEW'),
                    'TYPE' => 'LIST',
                    'VALUES' => $arPageBlocks['ELEMENTS'],
                    'DEFAULT' => key($arPageBlocks['ELEMENTS']),
                    'REFRESH' => 'Y',
                ];
            }
            if (isset($arPageBlocks['ELEMENTS_PRICE']) && $arPageBlocks['ELEMENTS_PRICE'] && is_array($arPageBlocks['ELEMENTS_PRICE'])) {
                $arResult['ELEMENTS_PRICE_TYPE_VIEW'] = [
                    'PARENT' => 'BASE',
                    'SORT' => 1,
                    'NAME' => GetMessage('M_ELEMENTS_PRICE_TYPE_VIEW'),
                    'TYPE' => 'LIST',
                    'VALUES' => $arPageBlocks['ELEMENTS_PRICE'],
                    'DEFAULT' => key($arPageBlocks['ELEMENTS_PRICE']),
                ];
            }
            if (isset($arPageBlocks['ELEMENTS_LIST']) && $arPageBlocks['ELEMENTS_LIST'] && is_array($arPageBlocks['ELEMENTS_LIST'])) {
                $arResult['ELEMENTS_LIST_TYPE_VIEW'] = [
                    'PARENT' => 'BASE',
                    'SORT' => 1,
                    'NAME' => GetMessage('M_ELEMENTS_LIST_TYPE_VIEW'),
                    'TYPE' => 'LIST',
                    'VALUES' => $arPageBlocks['ELEMENTS_LIST'],
                    'DEFAULT' => key($arPageBlocks['ELEMENTS_LIST']),
                ];
            }
            if (isset($arPageBlocks['ELEMENTS_TABLE']) && $arPageBlocks['ELEMENTS_TABLE'] && is_array($arPageBlocks['ELEMENTS_TABLE'])) {
                $arResult['ELEMENTS_TABLE_TYPE_VIEW'] = [
                    'PARENT' => 'BASE',
                    'SORT' => 1,
                    'NAME' => GetMessage('M_ELEMENTS_TABLE_TYPE_VIEW'),
                    'TYPE' => 'LIST',
                    'VALUES' => $arPageBlocks['ELEMENTS_TABLE'],
                    'DEFAULT' => key($arPageBlocks['ELEMENTS_TABLE']),
                    'REFRESH' => 'Y',
                ];
            }
            if (isset($arPageBlocks['ELEMENT']) && $arPageBlocks['ELEMENT'] && is_array($arPageBlocks['ELEMENT'])) {
                $arResult['ELEMENT_TYPE_VIEW'] = [
                    'PARENT' => 'BASE',
                    'SORT' => 1,
                    'NAME' => GetMessage('M_ELEMENT_TYPE_VIEW'),
                    'TYPE' => 'LIST',
                    'VALUES' => $arPageBlocks['ELEMENT'],
                    'DEFAULT' => key($arPageBlocks['ELEMENT']),
                ];
            }
        }

        return $arResult;
    }

    protected static function IsComponentTemplateHasModuleElementsPageBlocksParam($templateName, $arExtParams = [])
    {
        $section_param = ((isset($arExtParams['SECTION']) && $arExtParams['SECTION']) ? $arExtParams['SECTION'] : 'SECTION');
        $template_param = ((isset($arExtParams['OPTION']) && $arExtParams['OPTION']) ? $arExtParams['OPTION'] : strtoupper($templateName));

        return $templateName && isset(static::$arParametrsList[$section_param]['OPTIONS'][$template_param.'_PAGE']);
    }

    protected static function IsComponentTemplateHasModuleElementPageBlocksParam($templateName, $arExtParams = [])
    {
        $section_param = ((isset($arExtParams['SECTION']) && $arExtParams['SECTION']) ? $arExtParams['SECTION'] : 'SECTION');
        $template_param = ((isset($arExtParams['OPTION']) && $arExtParams['OPTION']) ? $arExtParams['OPTION'] : strtoupper($templateName));

        return $templateName && isset(static::$arParametrsList[$section_param]['OPTIONS'][$template_param.'_PAGE_DETAIL']);
    }

    protected static function IsComponentTemplateHasModuleElementsTemplatePageBlocksParam($templateName, $arExtParams = [])
    {
        $section_param = ((isset($arExtParams['SECTION']) && $arExtParams['SECTION']) ? $arExtParams['SECTION'] : 'SECTION');
        $template_param = ((isset($arExtParams['OPTION']) && $arExtParams['OPTION']) ? $arExtParams['OPTION'] : strtoupper($templateName));

        return $templateName && isset(static::$arParametrsList[$section_param]['OPTIONS'][$template_param]);
    }

    public static function AddComponentTemplateModulePageBlocksParams($templateAbsPath, &$arParams, $arExtParams = [], $listParam = '')
    {
        if ($templateAbsPath && $arParams && is_array($arParams)) {
            $templateAbsPath = str_replace('//', '//', $templateAbsPath).'/';
            $templateName = basename($templateAbsPath);
            if (static::IsComponentTemplateHasModuleElementsPageBlocksParam($templateName, $arExtParams)) {
                $arParams['SECTION_ELEMENTS_TYPE_VIEW']['VALUES'] = array_merge(['FROM_MODULE' => GetMessage('M_FROM_MODULE_PARAMS')], $arParams['SECTION_ELEMENTS_TYPE_VIEW']['VALUES']);
                $arParams['SECTION_ELEMENTS_TYPE_VIEW']['DEFAULT'] = 'FROM_MODULE';
            }
            if (static::IsComponentTemplateHasModuleElementPageBlocksParam($templateName, $arExtParams)) {
                $arParams['ELEMENT_TYPE_VIEW']['VALUES'] = array_merge(['FROM_MODULE' => GetMessage('M_FROM_MODULE_PARAMS')], $arParams['ELEMENT_TYPE_VIEW']['VALUES']);
                $arParams['ELEMENT_TYPE_VIEW']['DEFAULT'] = 'FROM_MODULE';
            }
            if (static::IsComponentTemplateHasModuleElementsTemplatePageBlocksParam($templateName, $arExtParams)) {
                $param = $arExtParams['OPTION'];
                if ($listParam) {
                    $param = $listParam;
                }

                $arParams[$param]['VALUES'] = array_merge(['FROM_MODULE' => GetMessage('M_FROM_MODULE_PARAMS')], $arParams[$param]['VALUES']);
                $arParams[$param]['DEFAULT'] = 'FROM_MODULE';
            }
        }
    }

    public static function CheckComponentTemplatePageBlocksParams(&$arParams, $templateAbsPath, $pageBlocksDirName = 'page_blocks')
    {
        $arPageBlocks = static::GetComponentTemplatePageBlocks($templateAbsPath, $pageBlocksDirName);

        if (!isset($arParams['SECTIONS_TYPE_VIEW']) || !$arParams['SECTIONS_TYPE_VIEW'] || (!isset($arPageBlocks['SECTIONS'][$arParams['SECTIONS_TYPE_VIEW']]) && $arParams['SECTIONS_TYPE_VIEW'] !== 'FROM_MODULE')) {
            $arParams['SECTIONS_TYPE_VIEW'] = key($arPageBlocks['SECTIONS']);
        }
        if (!isset($arParams['SECTION_TYPE_VIEW']) || !$arParams['SECTION_TYPE_VIEW'] || (!isset($arPageBlocks['SUBSECTIONS'][$arParams['SECTION_TYPE_VIEW']]) && $arParams['SECTION_TYPE_VIEW'] !== 'FROM_MODULE')) {
            $arParams['SECTION_TYPE_VIEW'] = key($arPageBlocks['SUBSECTIONS']);
        }
        if (!isset($arParams['SECTION_ELEMENTS_TYPE_VIEW']) || !$arParams['SECTION_ELEMENTS_TYPE_VIEW'] || (!isset($arPageBlocks['ELEMENTS'][$arParams['SECTION_ELEMENTS_TYPE_VIEW']]) && $arParams['SECTION_ELEMENTS_TYPE_VIEW'] !== 'FROM_MODULE')) {
            $arParams['SECTION_ELEMENTS_TYPE_VIEW'] = key($arPageBlocks['ELEMENTS']);
        }
        if (!isset($arParams['ELEMENTS_TABLE_TYPE_VIEW']) || !$arParams['ELEMENTS_TABLE_TYPE_VIEW'] || (!isset($arPageBlocks['ELEMENTS_TABLE'][$arParams['ELEMENTS_TABLE_TYPE_VIEW']]) && $arParams['ELEMENTS_TABLE_TYPE_VIEW'] !== 'FROM_MODULE')) {
            $arParams['ELEMENTS_TABLE_TYPE_VIEW'] = key($arPageBlocks['ELEMENTS_TABLE']);
        }
        if (!isset($arParams['ELEMENTS_LIST_TYPE_VIEW']) || !$arParams['ELEMENTS_LIST_TYPE_VIEW'] || (!isset($arPageBlocks['ELEMENTS_LIST'][$arParams['ELEMENTS_LIST_TYPE_VIEW']]) && $arParams['ELEMENTS_LIST_TYPE_VIEW'] !== 'FROM_MODULE')) {
            $arParams['ELEMENTS_LIST_TYPE_VIEW'] = key($arPageBlocks['ELEMENTS_LIST']);
        }
        if (!isset($arParams['ELEMENTS_PRICE_TYPE_VIEW']) || !$arParams['ELEMENTS_PRICE_TYPE_VIEW'] || (!isset($arPageBlocks['ELEMENTS_PRICE'][$arParams['ELEMENTS_PRICE_TYPE_VIEW']]) && $arParams['ELEMENTS_PRICE_TYPE_VIEW'] !== 'FROM_MODULE')) {
            $arParams['ELEMENTS_PRICE_TYPE_VIEW'] = key($arPageBlocks['ELEMENTS_PRICE']);
        }
        if (!isset($arParams['ELEMENT_TYPE_VIEW']) || !$arParams['ELEMENT_TYPE_VIEW'] || (!isset($arPageBlocks['ELEMENT'][$arParams['ELEMENT_TYPE_VIEW']]) && $arParams['ELEMENT_TYPE_VIEW'] !== 'FROM_MODULE')) {
            $arParams['ELEMENT_TYPE_VIEW'] = key($arPageBlocks['ELEMENT']);
        }
    }

    public static function Add2OptionCustomPageBlocks(&$arOption, $templateAbsPath, $filename, $prefix = '')
    {
        if ($arOption && isset($arOption['LIST'])) {
            if ($templateAbsPath) {
                $templateAbsPath = str_replace('//', '//', $templateAbsPath).'/';
                if (is_dir($pageBlocksAbsPath = str_replace('//', '/', $templateAbsPath))) {
                    if ($arPageBlocks = glob($pageBlocksAbsPath.'/'.$filename.'*.php')) {
                        foreach ($arPageBlocks as $file) {
                            $replace = [
                                $filename,
                                '.php',
                            ];
                            $title = basename($file);
                            $file = str_replace($replace, '', basename($file));
                            if ($prefix) {
                                $file = $prefix.$file;
                            }
                            if (!isset($arOption['LIST'][$file])) {
                                $arOption['LIST'][$file] = [
                                    'TITLE' => $title,
                                    'HIDE' => 'Y',
                                    'IS_CUSTOM' => 'Y',
                                ];
                            }
                        }
                    }
                }
                if (!$arOption['DEFAULT'] && $arOption['LIST']) {
                    $arOption['DEFAULT'] = key($arOption['LIST']);
                }
            }
        }
    }

    public static function Add2OptionCustomComponentTemplatePageBlocks(&$arOption, $templateAbsPath)
    {
        if ($arOption && isset($arOption['LIST'])) {
            if ($arPageBlocks = static::GetComponentTemplatePageBlocks($templateAbsPath)) {
                foreach ($arPageBlocks['ELEMENTS'] as $page => $value) {
                    if (!isset($arOption['LIST'][$page])) {
                        $arOption['LIST'][$page] = [
                            'TITLE' => $value,
                            'HIDE' => 'Y',
                            'IS_CUSTOM' => 'Y',
                        ];
                    }
                }
                if (!$arOption['DEFAULT'] && $arOption['LIST']) {
                    $arOption['DEFAULT'] = key($arOption['LIST']);
                }
            }
        }
    }

    public static function Add2OptionCustomComponentTemplatePageBlocksElement(&$arOption, $templateAbsPath, $field = 'ELEMENT')
    {
        if ($arOption && isset($arOption['LIST'])) {
            if ($arPageBlocks = static::GetComponentTemplatePageBlocks($templateAbsPath)) {
                foreach ($arPageBlocks[$field] as $page => $value) {
                    if (!isset($arOption['LIST'][$page])) {
                        $arOption['LIST'][$page] = [
                            'TITLE' => $value,
                            'HIDE' => 'Y',
                            'IS_CUSTOM' => 'Y',
                        ];
                    }
                }
                if (!$arOption['DEFAULT'] && $arOption['LIST']) {
                    $arOption['DEFAULT'] = key($arOption['LIST']);
                }
            }
        }
    }

    public static function formatProps($arItem)
    {
        $arProps = [];
        foreach ($arItem['DISPLAY_PROPERTIES'] as $code => $arProp) {
            if ($arProp['VALUE']) {
                if (!in_array($arProp['CODE'], ['PERIOD', 'PHOTOS', 'PRICE', 'PRICEOLD', 'ARTICLE', 'STATUS', 'DOCUMENTS', 'LINK_GOODS', 'LINK_STAFF', 'LINK_REVIEWS', 'LINK_PROJECTS', 'LINK_SERVICES', 'FORM_ORDER', 'FORM_QUESTION', 'PHOTOPOS', 'FILTER_PRICE', 'SHOW_ON_INDEX_PAGE', 'BNR_TOP', 'BNR_TOP_IMG', 'BNR_TOP_BG', 'CODE_TEXT', 'HIT', 'VIDEO', 'VIDEO_IFRAME', 'GALLEY_BIG']) && ($arProp['PROPERTY_TYPE'] != 'E' && $arProp['PROPERTY_TYPE'] != 'G')) {
                    if (is_array($arProp['DISPLAY_VALUE'])) {
                        $arProp['VALUE'] = implode(', ', $arProp['DISPLAY_VALUE']);
                    }
                    $arProps[$code] = $arProp;
                }
            }
        }

        return $arProps;
    }

    public static function FormatNewsUrl($arItem)
    {
        $url = $arItem['DETAIL_PAGE_URL'];
        if (strlen($arItem['DISPLAY_PROPERTIES']['REDIRECT']['VALUE'])) {
            $url = $arItem['DISPLAY_PROPERTIES']['REDIRECT']['VALUE'];

            return $url;
        }
        if ($arItem['ACTIVE_FROM']) {
            if ($arDateTime = ParseDateTime($arItem['ACTIVE_FROM'], FORMAT_DATETIME)) {
                $url = str_replace('#YEAR#', $arDateTime['YYYY'], $arItem['DETAIL_PAGE_URL']);

                return $url;
            }
        }

        return $url;
    }

    public static function GetItemsYear($arParams)
    {
        $arResult = [];
        $arItems = CPremierCache::CIBLockElement_GetList(['SORT' => 'ASC', 'NAME' => 'ASC', 'CACHE' => ['TAG' => CPremierCache::GetIBlockCacheTag($arParams['IBLOCK_ID'])]], ['IBLOCK_ID' => $arParams['IBLOCK_ID'], 'ACTIVE' => 'Y'], false, false, ['ID', 'NAME', 'ACTIVE_FROM']);
        if ($arItems) {
            foreach ($arItems as $arItem) {
                if ($arItem['ACTIVE_FROM']) {
                    if ($arDateTime = ParseDateTime($arItem['ACTIVE_FROM'], FORMAT_DATETIME)) {
                        $arResult[$arDateTime['YYYY']] = $arDateTime['YYYY'];
                    }
                }
            }
        }

        return $arResult;
    }

    public static function GetDirMenuParametrs($dir)
    {
        if (strlen($dir)) {
            $file = str_replace('//', '/', $dir.'/.section.php');
            if (file_exists($file)) {
                @include $file;

                return $arDirProperties;
            }
        }

        return false;
    }

    public static function IsMainPage()
    {
        static $result;

        if (!isset($result)) {
            $result = CSite::InDir(SITE_DIR.'index.php') || self::IsMainUiPage();
        }

        return $result;
    }

    public static function IsMainUiPage()
    {
        static $result;

        if (!isset($result)) {
            $result = CSite::InDir(SITE_DIR.'ui/main/');
        }

        return $result;
    }

    public static function GetBasketPage()
    {
        $arOptions = static::GetBackParametrsValues(SITE_ID);

        return strlen($arOptions['BASKET_PAGE_URL']) ? $arOptions['BASKET_PAGE_URL'] : SITE_DIR.'basket/';
    }

    public static function IsBasketPage($page = '')
    {
        static $result;

        if (strlen($page)) {
            return CSite::InDir($page);
        } else {
            if (!isset($result)) {
                $page = static::GetBasketPage();
                $result = CSite::InDir($page);
            }

            return $result;
        }
    }

    public static function IsComparePage($url_link = '')
    {
        static $result;

        if (!isset($result)) {
            if (!$url_link) {
                $arOptions = static::GetBackParametrsValues(SITE_ID);
                if (!strlen($arOptions['COMPARE_PAGE_URL'])) {
                    $arOptions['COMPARE_PAGE_URL'] = SITE_DIR.'catalog/compare.php';
                }
                $url_link = $arOptions['COMPARE_PAGE_URL'];
            }
            $result = CSite::InDir($url_link);
        }

        return $result;
    }

    public static function IsFavoritePage($url_link = '')
    {
        static $result;

        if (!isset($result)) {
            if (!$url_link) {
                $arOptions = static::GetBackParametrsValues(SITE_ID);
                if (!strlen($arOptions['FAVORITE_PAGE_URL'])) {
                    $arOptions['FAVORITE_PAGE_URL'] = SITE_DIR.'personal/favorite/';
                }
                $url_link = $arOptions['FAVORITE_PAGE_URL'];
            }
            $result = CSite::InDir($url_link);
        }

        return $result;
    }

    public static function IsOrderPage($url_link = '')
    {
        static $result;

        if (!isset($result)) {
            if (!$url_link) {
                $arOptions = static::GetBackParametrsValues(SITE_ID);
                if (!strlen($arOptions['ORDER_PAGE_URL'])) {
                    $arOptions['ORDER_PAGE_URL'] = SITE_DIR.'order/';
                }
                $url_link = $arOptions['ORDER_PAGE_URL'];
            }
            $result = CSite::InDir($url_link);
        }

        return $result;
    }

    public static function GetPersonalPage()
    {
        $arOptions = static::GetBackParametrsValues(SITE_ID);

        return strlen($arOptions['PERSONAL_PAGE_URL']) ? $arOptions['PERSONAL_PAGE_URL'] : SITE_DIR.'personal/';
    }

    public static function IsPersonalPage($page = '')
    {
        static $result;

        if (strlen($page)) {
            return CSite::InDir($page);
        } else {
            if (!isset($result)) {
                $page = static::GetPersonalPage();
                $result = CSite::InDir($page);
            }

            return $result;
        }
    }

    public static function GetCatalogPage()
    {
        $arOptions = static::GetBackParametrsValues(SITE_ID);

        return strlen($arOptions['CATALOG_PAGE_URL']) ? $arOptions['CATALOG_PAGE_URL'] : SITE_DIR.'catalog/';
    }

    public static function IsCatalogPage($page = '')
    {
        static $result;

        if (strlen($page)) {
            return CSite::InDir($page);
        } else {
            if (!isset($result)) {
                $page = static::GetCatalogPage();
                $result = CSite::InDir($page);
            }

            return $result;
        }
    }

    public static function IsSearchPage($page = '')
    {
        static $result;

        if (!isset($result)) {
            if (!$page) {
                $arOptions = static::GetBackParametrsValues(SITE_ID);
                if (!strlen($arOptions['SEARCH_PAGE_URL'])) {
                    $arOptions['SEARCH_PAGE_URL'] = SITE_DIR.'search/';
                }
                $page = $arOptions['SEARCH_PAGE_URL'];
            }
            $result = CSite::InDir($page);
        }

        return $result;
    }

    public static function IsFormPage($page = '')
    {
        static $result;

        if (!isset($result)) {
            if (!$page) {
                $page = SITE_DIR.'form/';
            }

            $result = CSite::InDir($page);
        }

        return $result;
    }

    public static function IsBlogPage($page = '')
    {
        static $result;

        if (!isset($result)) {
            if (!$page) {
                $page = SITE_DIR.'articles/';
            }

            $result = CSite::InDir($page) || ($GLOBALS['APPLICATION']->GetProperty('BLOG_PAGE') === 'Y');
        }

        return $result;
    }

    public static function getConditionClass()
    {
        global $APPLICATION, $sideMenuHeader;

        $class = $APPLICATION->AddBufferContent(['CPremier', 'showPageClass']);

        if ($APPLICATION->GetProperty('MENU') === 'N') {
            $class = ' hide_menu_page';
        }
        if ($APPLICATION->GetProperty('HIDETITLE') === 'Y') {
            $class .= ' hide_title_page';
        }
        if ($APPLICATION->GetProperty('FULLWIDTH') === 'Y') {
            $class .= ' wide_page';
        }
        if (static::IsMainPage()) {
            $class .= ' front_page';
        } elseif (static::IsBasketPage() || static::IsOrderPage()) {
            $class .= ' simple_basket_mode';
        }

        $arSiteThemeOptions = static::GetFrontParametrsValues(SITE_ID);
        $class .= ' region_confirm_'.strtolower($arSiteThemeOptions['REGIONALITY_CONFIRM']);
        $class .= ' header_fill_'.strtolower($arSiteThemeOptions['MENU_COLOR']);
        $class .= ' fixed_'.strtolower($arSiteThemeOptions['TOP_MENU_FIXED']);
        $class .= ' mfixed_'.strtolower($arSiteThemeOptions['HEADER_MOBILE_FIXED']);
        $class .= ' mfixed_view_'.strtolower($arSiteThemeOptions['HEADER_MOBILE_SHOW']);
        $class .= ' title_position_left';
        $class .= ' mmenu_leftside';
        $class .= ' mheader-v'.$arSiteThemeOptions['HEADER_MOBILE'];
        $class .= ' footer-v'.strtolower($arSiteThemeOptions['FOOTER_TYPE']);
        $class .= ' fill_bg_'.strtolower($arSiteThemeOptions['SHOW_BG_BLOCK']);
        $class .= ' header-v'.$arSiteThemeOptions['HEADER_TYPE'];
        $class .= ' title-v'.$arSiteThemeOptions['PAGE_TITLE'];
        $class .= ' bottom-icons-panel_'.strtolower($arSiteThemeOptions['BOTTOM_ICONS_PANEL']);
        $class .= ' catalog-img-aspect-'.strtolower($arSiteThemeOptions['LIST_ELEMENTS_IMG_TYPE']);
        $class .= ' grey-bg-goods-'.strtolower($arSiteThemeOptions['GREY_BG_GOODS']);
        $class .= $arSiteThemeOptions['ORDER_VIEW'] === 'Y' ? ' with_order' : '';
        $class .= $arSiteThemeOptions['CABINET'] === 'Y' ? ' with_cabinet' : '';
        $class .= intval($arSiteThemeOptions['HEADER_PHONES']) > 0 ? ' with_phones' : '';

        // event for manipulation body classes
        foreach (GetModuleEvents(self::moduleID, 'OnAsproGetConditionClass', true) as $arEvent) {
            ExecuteModuleEventEx($arEvent, [&$class, $arSiteThemeOptions]);
        }

        global $showBgBanner;
        if ($showBgBanner) {
            $class .= ' visible_banner';
        }

        /* default|light|dark theme */
        $class .= ' theme-'.strtolower($arSiteThemeOptions['THEME_VIEW_COLOR']);

        return $class;
    }

    public static function showPageClass()
    {
        global $bodyDopClass, $bannerTemplate, $bWideImg, $tizersPadding0, $sideMenuHeader, $APPLICATION, $arMergeOptions;

        $bSideBlockLeft = $APPLICATION->GetProperty('MENU_ONLY_LEFT') === 'Y';
        $bSideBlockRight = $APPLICATION->GetProperty('MENU_ONLY_RIGHT') === 'Y';

        $class = $bannerTemplate;
        $class .= ((strpos($bannerTemplate, 'big-short_mix') !== false || strpos($bannerTemplate, 'big-short_small') !== false) ? ' banner_offset' : '');

        $class .= ($tizersPadding0 ? ' tizersPadding0' : '');

        $class .= ' '.$bodyDopClass;

        if ($bWideImg) {
            $class .= ' with_custom_img';
        }

        if ($bSideBlockLeft) {
            $class .= ' side_left';
        }
        if ($bSideBlockRight) {
            $class .= ' side_right';
        }

        $sideMenu = isset($arMergeOptions['SIDE_MENU']) ? $arMergeOptions['SIDE_MENU'] : static::GetFrontParametrValue('SIDE_MENU', SITE_ID);
        $bSwitcher = static::GetFrontParametrValue('THEME_SWITCHER', SITE_ID) === 'Y';
        if (!$bSideBlockLeft && !$bSideBlockRight) {
            $class .= ' side_'.strtolower($sideMenu);
        }

        return htmlspecialcharsbx($class);
    }

    public static function goto404Page()
    {
        global $APPLICATION;

        if ($_SESSION['SESS_INCLUDE_AREAS']) {
            echo '</div>';
        }
        echo '</div>';
        $APPLICATION->IncludeFile(SITE_DIR.'404.php', [], ['MODE' => 'html']);
        exit;
    }

    public static function checkRestartBuffer($bFront = false, $param = '', $reset = false)
    {
        global $APPLICATION, $isIndex;
        static $bRestarted, $bFrontRestarted;

        if (!$bFront) {
            if ($bRestarted) {
                exit;
            }
        } else {
            if ($bFrontRestarted && !$reset) {
                exit;
            }
        }

        if (static::checkAjaxRequest()) {
            $APPLICATION->RestartBuffer();
            if (!$bFront) {
                if (!$isIndex) {
                    $bRestarted = true;
                    $bFrontRestarted = false;
                }
            } else {
                if ($param) {
                    $context = Bitrix\Main\Context::getCurrent();
                    $request = $context->getRequest();

                    if ($request->getQuery('BLOCK') == $param) {
                        $bRestarted = false;
                        $bFrontRestarted = true;
                    }
                } else {
                    $bRestarted = false;
                    $bFrontRestarted = true;
                }
            }
        }
    }

    public static function showContactImg($bGallery = false)
    {
        static $iCalledID;
        ++$iCalledID;

        global $APPLICATION;
        $arRegion = Regionality::getCurrentRegion();
        $bRegionContact = (Option::get(static::moduleID, 'SHOW_REGION_CONTACT', 'N') == 'Y');
        $bFromRegion = $arRegion && $bRegionContact;
        $bImg = ($bFromRegion ? $arRegion['PROPERTY_REGION_TAG_CONTACT_IMG_VALUE'] : static::checkContentFile(SITE_DIR.'include/contacts-site-image.php'));
        ?>
        <?if ($arRegion):?>
            <?$frame = new Bitrix\Main\Page\FrameHelper('header-allcimg-block'.$iCalledID); ?>
            <?$frame->begin(''); ?>
        <?endif; ?>
        <?if ($bImg):?>
            <?if ($bFromRegion):?>
                <?php
                $arImgRegion = [];
                if ($imageID = ($arRegion['PROPERTY_REGION_TAG_CONTACT_IMG_VALUE'] ? $arRegion['PROPERTY_REGION_TAG_CONTACT_IMG_VALUE'] : false)) {
                    $arImgRegion = CFile::GetFileArray($imageID);
                }

                if ($bGallery) {
                    $arPhotos = [];
                    if ($imageID) {
                        $arPhotos[] = [
                            'ID' => $imageID,
                            'ORIGINAL' => $arImgRegion['SRC'],
                            'PREVIEW' => CFile::ResizeImageGet($imageID, ['width' => 600, 'height' => 600], BX_RESIZE_IMAGE_PROPORTIONAL),
                            'DESCRIPTION' => (strlen($arImgRegion['DESCRIPTION']) ? $arImgRegion['DESCRIPTION'] : ''),
                        ];
                    }
                    if (is_array($arRegion['PROPERTY_REGION_TAG_MORE_PHOTOS_VALUE'])) {
                        foreach ($arRegion['PROPERTY_REGION_TAG_MORE_PHOTOS_VALUE'] as $i => $photoID) {
                            $arPhotos[] = [
                                'ID' => $photoID,
                                'ORIGINAL' => CFile::GetPath($photoID),
                                'PREVIEW' => CFile::ResizeImageGet($photoID, ['width' => 600, 'height' => 600], BX_RESIZE_IMAGE_PROPORTIONAL),
                                'DESCRIPTION' => $arRegion['PROPERTY_REGION_TAG_MORE_PHOTOS_DESCRIPTION'][$i],
                            ];
                        }
                    }
                }
                ?>
                <?if ($bGallery && $arPhotos):?>
                    <?SolutionExtensions::init(['fancybox', 'swiper']); ?>
                    <?php
                    $countSlides = count($arPhotos);
                    $arOptions = [
                        'preloadImages' => false,
                        'lazy' => false,
                        'keyboard' => true,
                        'init' => false,
                        'loop' => false,
                        'countSlides' => $countSlides,
                        'slidesPerView' => 1,
                        'spaceBetween' => 10,
                        'pagination' => false,
                        'type' => 'contacts_gallery',
                    ];
                    ?>
                    <!-- noindex-->
                        <div class="contacts-detail__image contacts-detail__image--gallery outer-rounded-x swipeignore">
                            <div class="text-center gallery-big swiper-nav-offset">
                                <div class="swiper slider-solution outer-rounded-x" data-plugin-options='<?=json_encode($arOptions); ?>'>
                                    <div class="swiper-wrapper">
                                        <?foreach ($arPhotos as $i => $arPhoto):?>
                                            <div class="swiper-slide">
                                                <a href="<?=$arPhoto['ORIGINAL']; ?>" class="fancy" data-fancybox="item_slider" target="_blank" title="<?=$arPhoto['DESCRIPTION']; ?>">
                                                    <div><img class="absolute fit-image" src="<?=$arPhoto['PREVIEW']['src'];?>" alt="<?=$arPhoto['DESCRIPTION'];?>" title="<?=$arPhoto['DESCRIPTION'];?>"<?=$i ? '' : ' itemprop="image"';?>></div>
                                                </a>
                                            </div>
                                        <?endforeach; ?>
                                    </div>
                                </div>
                                <?if ($arOptions['countSlides'] > 1):?>
                                    <div class="slider-nav slider-nav--no-auto-hide swiper-button-next">
                                        <?= static::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/arrows.svg#right-7-12', 'stroke-dark-light', [
                                            'WIDTH' => 7,
                                            'HEIGHT' => 12,
                                        ]); ?>
                                    </div>
                                    <div class="slider-nav slider-nav--no-auto-hide swiper-button-prev">
                                        <?= static::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/arrows.svg#left-7-12', 'stroke-dark-light', [
                                            'WIDTH' => 7,
                                            'HEIGHT' => 12,
                                        ]); ?>
                                    </div>
                                <?endif; ?>
                            </div>
                        </div>
                    <!-- /noindex-->
                <?elseif ($arImgRegion):?>
                    <div class="contact-property contact-property--image">
                        <img src="<?=$arImgRegion['SRC']; ?>" alt="" itemprop="image" />
                    </div>
                <?endif; ?>
            <?else:?>
                <div class="contact-property contact-property--image outer-rounded-x">
                    <?$APPLICATION->IncludeFile(SITE_DIR.'include/contacts-site-image.php', [], ['MODE' => 'html', 'NAME' => 'Image']); ?>
                </div>
            <?endif; ?>
        <?endif; ?>
        <?if ($arRegion):?>
            <?$frame->end(); ?>
        <?endif; ?>
        <?php
    }

    public static function showContactPhones(array $arOptions = [])
    {
        $arDefaultOptions = [
            'LABEL' => '',
            'CLASS' => '',
        ];
        $arConfig = array_merge($arDefaultOptions, $arOptions);

        $obPhones = Phones::create('contacts', [
            'LABEL' => $arConfig['LABEL'],
            'CLASS' => $arConfig['CLASS'],
        ]);
        $obPhones->show();
    }

    public static function showContactEmail($arOptions = [])
    {
        static $iCalledID;
        ++$iCalledID;

        global $APPLICATION;

        $defaultParams = [
            'TEXT' => '',
            'LABEL' => '',
            'CLASS' => '',
            'VIEW_TYPE' => 'list',
        ];

        $arOptions = array_merge($defaultParams, $arOptions);

        $arRegion = Regionality::getCurrentRegion();
        $bRegionContact = (Option::get(static::moduleID, 'SHOW_REGION_CONTACT', 'N') == 'Y');
        $bFromRegion = $arRegion && $bRegionContact;
        $bEmail = ($bFromRegion ? $arRegion['PROPERTY_EMAIL_VALUE'] : static::checkContentFile(SITE_DIR.'include/contacts-site-email.php'));
        ?>
        <?if ($arRegion):?>
            <?$frame = new Bitrix\Main\Page\FrameHelper('header-allcemail-block'.$iCalledID); ?>
            <?$frame->begin(); ?>
        <?endif; ?>
        <?if ($bEmail):?>
        <?php
            $value = '';
            if ($bFromRegion) {
                foreach ($arRegion['PROPERTY_EMAIL_VALUE'] as $email) {
                    $value .= "<a class='no-decoration underline-hover font_15' href=\"{$email}\">{$email}</a>";
                }
            } else {
                ob_start();
                $APPLICATION->IncludeFile(SITE_DIR.'include/contacts-site-email.php', [], ['MODE' => 'html', 'NAME' => 'schedule']);
                $value = trim(ob_get_clean());
            }

        SolutionFunctions::showBlockHtml([
            'FILE' => "contacts/{$arOptions['VIEW_TYPE']}.php",
            'PARAMS' => [
                'TITLE' => $arOptions['TEXT'],
                'LABEL' => $arOptions['LABEL'],
                'VALUE' => $value,
            ],
        ]);
        ?>
        <?endif; ?>
        <?if ($arRegion):?>
            <?$frame->end(); ?>
        <?endif; ?>
        <?php
    }

    public static function showContactAddr($arOptions = [])
    {
        static $iCalledID;
        ++$iCalledID;

        global $APPLICATION;

        $defaultParams = [
            'LABEL' => '',
            'CLASS' => '',
            'VIEW_TYPE' => 'list',
        ];

        $arOptions = array_merge($defaultParams, $arOptions);

        $arRegion = Regionality::getCurrentRegion();
        $bRegionContact = (Option::get(static::moduleID, 'SHOW_REGION_CONTACT', 'N') == 'Y');
        $bFromRegion = $arRegion && $bRegionContact;
        $bAddr = false;
        if ($bFromRegion) {
            if (is_array($arRegion['PROPERTY_ADDRESS_VALUE']) && $arRegion['PROPERTY_ADDRESS_VALUE']['TEXT']) {
                $bAddr = true;
            }
        } else {
            $bAddr = static::checkContentFile(SITE_DIR.'include/contacts-site-address.php');
        }

        if ($arRegion) {
            $frame = new Bitrix\Main\Page\FrameHelper('header-allcaddr-block'.$iCalledID);
            $frame->begin();
        }

        if ($bAddr) {
            $value = '';
            if ($bFromRegion) {
                $value = $arRegion['PROPERTY_ADDRESS_VALUE']['TEXT'];
            } else {
                ob_start();
                $APPLICATION->IncludeFile(SITE_DIR.'include/contacts-site-address.php', [], [
                    'MODE' => 'html',
                    'NAME' => 'address',
                ]);
                $value = trim(ob_get_clean());
            }

            SolutionFunctions::showBlockHtml([
                'FILE' => "contacts/{$arOptions['VIEW_TYPE']}.php",
                'PARAMS' => [
                    'TITLE' => $arOptions['LABEL'],
                    'CLASS' => $arOptions['CLASS'],
                    'VALUE' => '<div itemprop="address" itemscope itemtype="http://schema.org/PostalAddress"><span itemprop="streetAddress">'.$value.'</span></div>',
                ],
            ]);
        }
        if ($arRegion) {
            $frame->end();
        }
    }

    public static function showContactSchedule($arOptions = [])
    {
        static $iCalledID;
        ++$iCalledID;

        global $APPLICATION;

        $defaultParams = [
            'TEXT' => '',
            'CLASS' => '',
            'VIEW_TYPE' => 'list',
        ];

        $arOptions = array_merge($defaultParams, $arOptions);

        $arRegion = Regionality::getCurrentRegion();
        $bRegionContact = (Option::get(static::moduleID, 'SHOW_REGION_CONTACT', 'N') == 'Y');
        $bFromRegion = $arRegion && $bRegionContact;
        $bContent = false;
        if ($bFromRegion) {
            if (is_array($arRegion['PROPERTY_SHCEDULE_VALUE']) && $arRegion['PROPERTY_SHCEDULE_VALUE']['TEXT']) {
                $bContent = true;
            }
        } else {
            $bContent = static::checkContentFile(SITE_DIR.'include/contacts-site-schedule.php');
        }
        ?>
        <?if ($arRegion):?>
            <?$frame = new Bitrix\Main\Page\FrameHelper('header-allcshc-block'.$iCalledID); ?>
            <?$frame->begin(); ?>
        <?endif; ?>
        <?if ($bContent):?>
            <?php
                $value = '';
            if ($bFromRegion) {
                $value = ($arRegion['PROPERTY_SHCEDULE_VALUE']['TYPE'] === 'TEXT' ? nl2br($arRegion['PROPERTY_SHCEDULE_VALUE']['TEXT']) : $arRegion['PROPERTY_SHCEDULE_VALUE']['TEXT']);
            } else {
                ob_start();
                $APPLICATION->IncludeFile(SITE_DIR.'include/contacts-site-schedule.php', [], ['MODE' => 'html', 'NAME' => 'schedule']);
                $value = trim(ob_get_clean());
            }
        ?>

            <?php
            SolutionFunctions::showBlockHtml([
                'FILE' => "contacts/{$arOptions['VIEW_TYPE']}.php",
                'PARAMS' => [
                    'TITLE' => $arOptions['TEXT'],
                    'CLASS' => $arOptions['CLASS'],
                    'VALUE' => $value,
                ],
            ]);
        ?>
        <?endif; ?>
        <?if ($arRegion):?>
            <?$frame->end(); ?>
        <?endif; ?>
        <?php
    }

    public static function showContactDesc()
    {
        static $iCalledID;
        ++$iCalledID;

        global $APPLICATION;

        $arRegion = Regionality::getCurrentRegion();
        $bRegionContact = (Option::get(static::moduleID, 'SHOW_REGION_CONTACT', 'N') == 'Y');
        $bFromRegion = $arRegion && $bRegionContact;
        $bDesc = false;
        if ($bFromRegion) {
            if (is_array($arRegion['PROPERTY_REGION_TAG_CONTACT_TEXT_VALUE']) && $arRegion['PROPERTY_REGION_TAG_CONTACT_TEXT_VALUE']['TEXT']) {
                $bDesc = true;
            }
        } else {
            $bDesc = static::checkContentFile(SITE_DIR.'include/contacts-site-about.php');
        }
        ?>
        <?if ($arRegion):?>
            <?$frame = new Bitrix\Main\Page\FrameHelper('header-allcdesc-block'.$iCalledID); ?>
            <?$frame->begin(); ?>
        <?endif; ?>
        <?if ($bDesc):?>
            <div itemprop="description" class="font_15">
                <?if ($bFromRegion):?>
                    <?=$arRegion['PROPERTY_REGION_TAG_CONTACT_TEXT_VALUE']['TEXT']; ?>
                <?else:?>
                    <?$APPLICATION->IncludeFile(SITE_DIR.'include/contacts-site-about.php', [], ['MODE' => 'html', 'NAME' => 'Contacts about']); ?>
                <?endif; ?>
            </div>
        <?endif; ?>
        <?if ($arRegion):?>
            <?$frame->end(); ?>
        <?endif; ?>
        <?php
    }

    public static function showCompanyFront()
    {
        static $iCalledID;
        ++$iCalledID;

        global $APPLICATION;
        $arRegion = Regionality::getCurrentRegion();
        ?>
        <?if ($arRegion):?>
            <?$frame = new Bitrix\Main\Page\FrameHelper('company-front-block'.$iCalledID); ?>
            <?$frame->begin(); ?>
        <?endif; ?>
        <?if ($arRegion):?>
            <?=$arRegion['DETAIL_TEXT']; ?>
        <?else:?>
            <div class="col-md-8 col-sm-12 col-xs-12">
                <?$APPLICATION->IncludeFile(SITE_DIR.'include/mainpage/company_text.php', [], [
                    'MODE' => 'html',
                    'NAME' => GetMessage('COMPANY_TEXT'),
                ]);
            ?>
            </div>
            <div class="col-md-4 hidden-xs hidden-sm">
                <?$APPLICATION->IncludeFile(SITE_DIR.'include/mainpage/company_img.php', [], [
                'MODE' => 'html',
                'NAME' => GetMessage('COMPANY_IMG'),
            ]);
            ?>
            </div>
        <?endif; ?>
        <?if ($arRegion):?>
            <?$frame->end(); ?>
        <?endif; ?>
        <?php
    }

    public static function showSchedule($arOptions = [])
    {
        static $iCalledID;
        ++$iCalledID;

        $arDefaulOptions = [
            'CLASS' => 'schedule',
            'CLASS_SVG' => 'schedule',
            'SVG_NAME' => 'Schedule_big.svg',
            'SHOW_SVG' => true,
            'TITLE' => '',
            'TITLE_CLASS' => '',
            'WRAPPER' => '',
            'FONT_SIZE' => '',
        ];
        $arOptions = array_merge($arDefaulOptions, $arOptions);

        global $APPLICATION;
        $arRegion = Regionality::getCurrentRegion();
        $bBlock = ($arRegion ? ($arRegion['PROPERTY_SHCEDULE_VALUE']['TEXT'] ?? false) : static::checkContentFile(SITE_DIR.'include/contacts-site-schedule.php'));

        $sheduleText = '';
        ?>
        <?if ($arRegion):?>
            <?$frame = new Bitrix\Main\Page\FrameHelper('header-allhsch-block'.$iCalledID); ?>
            <?$frame->begin(); ?>
        <?endif; ?>
        <?if ($bBlock):?>
            <?php
            if ($arRegion) {
                $sheduleText = $arRegion['PROPERTY_SHCEDULE_VALUE']['TYPE'] === 'TEXT' ? nl2br($arRegion['PROPERTY_SHCEDULE_VALUE']['TEXT']) : $arRegion['PROPERTY_SHCEDULE_VALUE']['TEXT'];
            } else {
                ob_start();
                $APPLICATION->IncludeFile(SITE_DIR.'include/contacts-site-schedule.php', [], [
                    'MODE' => 'html',
                    'NAME' => 'schedule',
                ]);
                $sheduleText = ob_get_clean();
            }

        if ($sheduleText) {
            $sheduleTextClassList = ['schedule__text'];
            if ($arOptions['FONT_SIZE']) {
                $sheduleTextClassList[] = 'font_'.$arOptions['FONT_SIZE'];
            } else {
                $sheduleTextClassList[] = 'font_15';
            }

            SolutionFunctions::showBlockHtml([
                'FILE' => 'menu/mobile/footer_item.php',
                'PARAMS' => [
                    'CLASS' => $arOptions['CLASS'],
                    'CLASS_SVG' => $arOptions['CLASS_SVG'],
                    'CONTENT_WRAPPER_CLASS' => Aspro\Premier\Utils::implodeClasses($sheduleTextClassList),
                    'CONTENT' => $sheduleText,
                    'ICON' => static::showIconSvg($arOptions['CLASS_SVG'], SITE_TEMPLATE_PATH.'/images/svg/'.$arOptions['SVG_NAME']),
                    'SVG_NAME' => $arOptions['SVG_NAME'],
                    'SHOW_SVG' => $arOptions['SHOW_SVG'],
                    'TITLE_CLASS' => 'schedule__title'.($arOptions['TITLE_CLASS'] ? ' '.$arOptions['TITLE_CLASS'] : ''),
                    'TITLE' => $arOptions['TITLE'],
                    'WRAPPER' => $arOptions['WRAPPER'],
                ],
            ]);
        }
        ?>
        <?endif; ?>
        <?if ($arRegion):?>
            <?$frame->end(); ?>
        <?endif; ?>
        <?php
    }

    public static function showAddress($arOptions = [])
    {
        static $iCalledID;
        ++$iCalledID;

        global $APPLICATION;

        $arRegion = Regionality::getCurrentRegion();

        $arDefaulOptions = [
            'CLASS' => '',
            'CLASS_SVG' => 'address',
            'SVG_NAME' => 'Addres_black.svg',
            'SHOW_SVG' => true,
            'TITLE' => '',
            'TITLE_CLASS' => '',
            'WRAPPER' => '',
            'FONT_SIZE' => '',
        ];
        $arOptions = array_merge($arDefaulOptions, $arOptions);

        if ($arRegion) {
            $frame = new Bitrix\Main\Page\FrameHelper('address-block'.$iCalledID);
            $frame->begin();
        }

        $addressText = '';

        if ($arRegion) {
            if ($arRegion['PROPERTY_ADDRESS_VALUE']) {
                $addressText = $arRegion['PROPERTY_ADDRESS_VALUE']['TEXT'];
            }
        } else {
            if (static::checkContentFile(SITE_DIR.'include/contacts-site-address.php')) {
                ob_start();
                $APPLICATION->IncludeFile(SITE_DIR.'include/contacts-site-address.php', [], [
                    'MODE' => 'html',
                    'NAME' => 'Address in title',
                    'TEMPLATE' => 'include_area.php',
                ]);
                $addressText = ob_get_clean();
            }
        }

        if ($addressText) {
            $addressTextClassList = ['address__text'];
            if ($arOptions['FONT_SIZE']) {
                $addressTextClassList[] = 'font_'.$arOptions['FONT_SIZE'];
            } else {
                $addressTextClassList[] = 'font_15';
            }

            SolutionFunctions::showBlockHtml([
                'FILE' => 'menu/mobile/footer_item.php',
                'PARAMS' => [
                    'CLASS' => $arOptions['CLASS'],
                    'CLASS_SVG' => $arOptions['CLASS_SVG'],
                    'CONTENT_WRAPPER_CLASS' => Aspro\Premier\Utils::implodeClasses($addressTextClassList),
                    'CONTENT' => $addressText,
                    'ICON' => static::showIconSvg($arOptions['CLASS_SVG'], SITE_TEMPLATE_PATH.'/images/svg/'.$arOptions['SVG_NAME']),
                    'SVG_NAME' => $arOptions['SVG_NAME'],
                    'SHOW_SVG' => $arOptions['SHOW_SVG'],
                    'TITLE_CLASS' => 'address__title'.($arOptions['TITLE_CLASS'] ? ' '.$arOptions['TITLE_CLASS'] : ''),
                    'TITLE' => $arOptions['TITLE'],
                    'WRAPPER' => $arOptions['WRAPPER'],
                ],
            ]);
        }

        if ($arRegion) {
            $frame->end();
        }
    }

    public static function showEmail($arOptions = [])
    {
        static $iCalledID;
        ++$iCalledID;

        global $APPLICATION;

        $arRegion = Regionality::getCurrentRegion();

        $arDefaulOptions = [
            'CLASS' => 'email',
            'CLASS_SVG' => 'email',
            'SVG_NAME' => 'Email.svg',
            'SHOW_SVG' => true,
            'TITLE' => '',
            'TITLE_CLASS' => '',
            'LINK_CLASS' => '',
            'WRAPPER' => '',
        ];
        $arOptions = array_merge($arDefaulOptions, $arOptions);

        if ($arRegion) {
            $frame = new Bitrix\Main\Page\FrameHelper('email-block'.$iCalledID);
            $frame->begin();
        }

        $emailText = '';

        if ($arRegion) {
            if ($arRegion['PROPERTY_EMAIL_VALUE']) {
                ob_start();
                ?>
                <?foreach ($arRegion['PROPERTY_EMAIL_VALUE'] as $value):?>
                    <div>
                        <a <?=$arOptions['LINK_CLASS'] ? 'class="'.$arOptions['LINK_CLASS'].'"' : ''; ?> href="mailto:<?=$value; ?>"><?=$value; ?></a>
                    </div>
                <?endforeach; ?>
                <?php
                $emailText = ob_get_clean();
            }
        } else {
            if (static::checkContentFile(SITE_DIR.'include/contacts-site-email.php')) {
                ob_start();
                $APPLICATION->IncludeFile(SITE_DIR.'include/contacts-site-email.php', [], [
                    'MODE' => 'html',
                    'NAME' => 'E-mail',
                    'TEMPLATE' => 'include_area',
                ]);
                $emailText = ob_get_clean();
            }
        }

        if ($emailText) {
            $emailTextClassList = ['email__text'];
            if ($arOptions['FONT_SIZE']) {
                $emailTextClassList[] = 'font_'.$arOptions['FONT_SIZE'];
            } else {
                $emailTextClassList[] = 'font_15';
            }

            SolutionFunctions::showBlockHtml([
                'FILE' => 'menu/mobile/footer_item.php',
                'PARAMS' => [
                    'CLASS' => $arOptions['CLASS'],
                    'CLASS_SVG' => $arOptions['CLASS_SVG'],
                    'CONTENT_WRAPPER_CLASS' => Aspro\Premier\Utils::implodeClasses($emailTextClassList),
                    'CONTENT' => $emailText,
                    'ICON' => static::showIconSvg($arOptions['CLASS_SVG'], SITE_TEMPLATE_PATH.'/images/svg/'.$arOptions['SVG_NAME']),
                    'SHOW_SVG' => $arOptions['SHOW_SVG'],
                    'SVG_NAME' => $arOptions['SVG_NAME'],
                    'TITLE_CLASS' => 'email__title'.($arOptions['TITLE_CLASS'] ? ' '.$arOptions['TITLE_CLASS'] : ''),
                    'TITLE' => $arOptions['TITLE'],
                    'WRAPPER' => $arOptions['WRAPPER'],
                ],
            ]);
        }

        if ($arRegion) {
            $frame->end();
        }
    }

    public static function showRightDok()
    {
        if ($handler = SolutionFunctions::getCustomFunc(__FUNCTION__)) {
            return call_user_func_array($handler, []);
        }

        $callbackBlock = static::GetFrontParametrValue('CALLBACK_SIDE_BUTTON') == 'Y';
        $questionBlock = static::GetFrontParametrValue('QUESTION_SIDE_BUTTON') == 'Y';
        $reviewBlock = static::GetFrontParametrValue('REVIEWS_SIDE_BUTTON') == 'Y';
        ?>
        <?if ($callbackBlock || $questionBlock || $reviewBlock):?>
            <div class="right_dok">
                <?if ($callbackBlock):?>
                    <span class="link fill-theme-hover" title="<?=GetMessage('S_CALLBACK'); ?>">
                        <span class="animate-load" data-event="jqm" data-param-id="<?=static::getFormID('aspro_premier_callback'); ?>" data-name="callback"><?=static::showIconSvg('call', SITE_TEMPLATE_PATH.'/images/svg/back_call.svg'); ?></span>
                    </span>
                <?endif; ?>
                <?if ($reviewBlock):?>
                    <span class="link fill-theme-hover" title="<?=GetMessage('S_FEEDBACK'); ?>">
                        <span class="animate-load" data-event="jqm" data-param-id="<?=static::getFormID('aspro_premier_feedback'); ?>" data-name="review"><?=static::showIconSvg('review', SITE_TEMPLATE_PATH.'/images/svg/send_review.svg'); ?></span>
                    </span>
                <?endif; ?>
                <?if ($questionBlock):?>
                    <span class="link fill-theme-hover" title="<?=GetMessage('S_QUESTION'); ?>">
                        <span class="animate-load" data-event="jqm" data-param-id="<?=static::getFormID('aspro_premier_question'); ?>" data-name="question"><?=static::showIconSvg('ask', SITE_TEMPLATE_PATH.'/images/svg/ask_question.svg'); ?></span>
                    </span>
                <?endif; ?>
            </div>
        <?endif; ?>
        <?php
    }

    public static function getDataItem($el, $toJSON = true)
    {
        $name = $el['NAME'];
        $priceFilter = $el['PROPERTIES']['FILTER_PRICE']['VALUE'] ?? $el['DISPLAY_PROPERTIES']['FILTER_PRICE']['VALUE'];
        $price = $el['PROPERTIES']['PRICE']['VALUE'] ?? $el['DISPLAY_PROPERTIES']['PRICE']['VALUE'];
        $priceOld = $el['PROPERTIES']['PRICEOLD']['VALUE'] ?? $el['DISPLAY_PROPERTIES']['PRICEOLD']['VALUE'];
        $currency = $el['PROPERTIES']['PRICE_CURRENCY']['VALUE'] ?? $el['DISPLAY_PROPERTIES']['PRICE_CURRENCY']['VALUE'];

        // tariff default price
        if (
            $el
            && is_array($el['DEFAULT_PRICE'])
        ) {
            if ($el['DEFAULT_PRICE']['FILTER_PRICE'] !== false) {
                $priceFilter = $el['DEFAULT_PRICE']['FILTER_PRICE'];
            }

            if ($el['DEFAULT_PRICE']['PRICE'] !== false) {
                $price = $el['DEFAULT_PRICE']['PRICE'];
            }

            if ($el['DEFAULT_PRICE']['OLDPRICE'] !== false) {
                $priceOld = $el['DEFAULT_PRICE']['OLDPRICE'];
            }

            $name = $name.' ('.$el['DEFAULT_PRICE']['TITLE'].')';
        }

        $dataItem = [
            'IBLOCK_ID' => $el['IBLOCK_ID'],
            'ID' => $el['ID'],
            'NAME' => $name,
            'DETAIL_PAGE_URL' => $el['DETAIL_PAGE_URL'],
            'PREVIEW_PICTURE' => (is_array($el['PREVIEW_PICTURE']) ? $el['PREVIEW_PICTURE']['ID'] : $el['PREVIEW_PICTURE']),
            'DETAIL_PICTURE' => (is_array($el['DETAIL_PICTURE']) ? $el['DETAIL_PICTURE']['ID'] : $el['DETAIL_PICTURE']),
            'PROPERTY_FILTER_PRICE_VALUE' => $priceFilter,
            'PROPERTY_PRICE_VALUE' => $price,
            'PROPERTY_PRICEOLD_VALUE' => $priceOld,
            'PROPERTY_PRICE_CURRENCY_VALUE' => $currency,
            'PROPERTY_ARTICLE_VALUE' => $el['DISPLAY_PROPERTIES']['ARTICLE']['VALUE'],
            'PROPERTY_STATUS_VALUE' => $el['DISPLAY_PROPERTIES']['STATUS']['VALUE_ENUM_ID'],
        ];

        global $APPLICATION;
        if ($toJSON) {
            $dataItem = $APPLICATION->ConvertCharsetArray($dataItem, SITE_CHARSET, 'UTF-8');
            $dataItem = json_encode($dataItem);
            $dataItem = htmlspecialchars($dataItem);
        }

        return $dataItem;
    }

    public static function utf8_substr_replace($original, $replacement, $position, $length)
    {
        $startString = mb_substr($original, 0, $position, 'UTF-8');
        $endString = mb_substr($original, $position + $length, mb_strlen($original), 'UTF-8');

        $out = $startString.$replacement.$endString;

        return $out;
    }

    public static function ShowRSSIcon($href)
    {
        SolutionFunctions::showRSSIcon(
            [
                'URL' => $href,
            ]
        );
    }

    public static function getFieldImageData(array &$arItem, array $arKeys, $entity = 'ELEMENT', $ipropertyKey = 'IPROPERTY_VALUES')
    {
        if (empty($arItem) || empty($arKeys)) {
            return;
        }

        $entity = (string) $entity;
        $ipropertyKey = (string) $ipropertyKey;

        foreach ($arKeys as $fieldName) {
            if (!isset($arItem[$fieldName]) || (!isset($arItem['~'.$fieldName]) || !$arItem['~'.$fieldName])) {
                continue;
            }
            $imageData = false;
            $imageId = (int) $arItem['~'.$fieldName];
            if ($imageId > 0) {
                $imageData = CFile::getFileArray($imageId);
            }
            unset($imageId);
            if (is_array($imageData)) {
                if (isset($imageData['SAFE_SRC'])) {
                    $imageData['UNSAFE_SRC'] = $imageData['SRC'];
                    $imageData['SRC'] = $imageData['SAFE_SRC'];
                } else {
                    $imageData['UNSAFE_SRC'] = $imageData['SRC'];
                    $imageData['SRC'] = CHTTP::urnEncode($imageData['SRC'], 'UTF-8');
                }
                $imageData['ALT'] = '';
                $imageData['TITLE'] = '';

                if ($ipropertyKey != '' && isset($arItem[$ipropertyKey]) && is_array($arItem[$ipropertyKey])) {
                    $entityPrefix = $entity.'_'.$fieldName;
                    if (isset($arItem[$ipropertyKey][$entityPrefix.'_FILE_ALT'])) {
                        $imageData['ALT'] = $arItem[$ipropertyKey][$entityPrefix.'_FILE_ALT'];
                    }
                    if (isset($arItem[$ipropertyKey][$entityPrefix.'_FILE_TITLE'])) {
                        $imageData['TITLE'] = $arItem[$ipropertyKey][$entityPrefix.'_FILE_TITLE'];
                    }
                    unset($entityPrefix);
                }
                if ($imageData['ALT'] == '' && isset($arItem['NAME'])) {
                    $imageData['ALT'] = $arItem['NAME'];
                }
                if ($imageData['TITLE'] == '' && isset($arItem['NAME'])) {
                    $imageData['TITLE'] = $arItem['NAME'];
                }
            }
            $arItem[$fieldName] = $imageData;
            unset($imageData);
        }

        unset($fieldName);
    }

    public static function getSectionsIds_NotInRegion($iblockId = false, $regionId = false)
    {
        static $arCache, $arIblockHasUFRegion;

        $arSectionsIds = [];

        if (!$iblockId) {
            $iblockId = CPremierCache::$arIBlocks[SITE_ID]['aspro_premier_catalog']['aspro_premier_catalog'][0];
        }

        if ($iblockId) {
            if (!isset($arIblockHasUFRegion)) {
                $arIblockHasUFRegion = [];
            }

            if (!isset($arIblockHasUFRegion[$iblockId])) {
                $arIblockHasUFRegion[$iblockId] = false;

                $rsData = CUserTypeEntity::GetList(['ID' => 'ASC'], ['ENTITY_ID' => 'IBLOCK_'.$iblockId.'_SECTION', 'FIELD_NAME' => 'UF_REGION']);
                if ($arRes = $rsData->Fetch()) {
                    $arIblockHasUFRegion[$iblockId] = true;
                }
            }

            if ($arIblockHasUFRegion[$iblockId]) {
                if (!$regionId) {
                    $arRegion = Regionality::getCurrentRegion();
                    if ($arRegion) {
                        $regionId = $arRegion['ID'];
                    }
                }

                if ($regionId) {
                    if (!isset($arCache)) {
                        $arCache = [];
                    }

                    if (!isset($arCache[$iblockId])) {
                        $arCache[$iblockId] = [];
                    }

                    if (!isset($arCache[$iblockId][$regionId])) {
                        if ($arSections = CPremierCache::CIBLockSection_GetList(
                            [
                                'CACHE' => [
                                    'TAG' => CPremierCache::GetIBlockCacheTag($iblockId),
                                    'MULTI' => 'Y',
                                ],
                            ],
                            [
                                'IBLOCK_ID' => $iblockId,
                                '!UF_REGION' => $regionId,
                            ],
                            false,
                            [
                                'ID',
                                'RIGHT_MARGIN',
                                'LEFT_MARGIN',
                            ],
                            false
                        )) {
                            $arSectionsIds = array_column($arSections, 'ID');

                            if ($arSectionsIds) {
                                if ($arSectionsIds_ = CPremierCache::CIBLockSection_GetList(
                                    [
                                        'CACHE' => [
                                            'TAG' => CPremierCache::GetIBlockCacheTag($iblockId),
                                            'MULTI' => 'Y',
                                            'RESULT' => ['ID'],
                                        ],
                                    ],
                                    [
                                        'IBLOCK_ID' => $iblockId,
                                        'ID' => $arSectionsIds,
                                        'UF_REGION' => $regionId,
                                    ],
                                    false,
                                    ['ID'],
                                    false
                                )) {
                                    $arSectionsIds = array_diff($arSectionsIds, $arSectionsIds_);
                                }
                            }

                            $arSubSectionsIds = [];
                            foreach ($arSections as $arSection) {
                                if (in_array($arSection['ID'], $arSectionsIds)) {
                                    if (($arSection['LEFT_MARGIN'] + 1) < $arSection['RIGHT_MARGIN']) {
                                        $arSubSectionsIds[] = $arSection['ID'];
                                    }
                                }
                            }

                            while($arSubSectionsIds) {
                                if ($arSections = CPremierCache::CIBLockSection_GetList(
                                    [
                                        'CACHE' => [
                                            'TAG' => CPremierCache::GetIBlockCacheTag($iblockId),
                                            'MULTI' => 'Y',
                                        ],
                                    ],
                                    [
                                        'IBLOCK_ID' => $iblockId,
                                        'SECTION_ID' => $arSubSectionsIds,
                                    ],
                                    false,
                                    [
                                        'ID',
                                        'RIGHT_MARGIN',
                                        'LEFT_MARGIN',
                                    ],
                                    false
                                )) {
                                    $arSubSectionsIds = array_column($arSections, 'ID');
                                    if ($arSubSectionsIds) {
                                        if ($arSectionsIds_ = CPremierCache::CIBLockSection_GetList(
                                            [
                                                'CACHE' => [
                                                    'TAG' => CPremierCache::GetIBlockCacheTag($iblockId),
                                                    'MULTI' => 'Y',
                                                    'RESULT' => ['ID'],
                                                ],
                                            ],
                                            [
                                                'IBLOCK_ID' => $iblockId,
                                                'ID' => $arSubSectionsIds,
                                                'UF_REGION' => $regionId,
                                            ],
                                            false,
                                            ['ID'],
                                            false
                                        )) {
                                            $arSubSectionsIds = array_diff($arSubSectionsIds, $arSectionsIds_);
                                        }
                                    }

                                    if ($arSubSectionsIds) {
                                        $arSectionsIds = array_merge($arSectionsIds, $arSubSectionsIds);
                                    }

                                    $arSubSubSectionsIds = [];
                                    foreach ($arSections as $arSection) {
                                        if (in_array($arSection['ID'], $arSubSectionsIds)) {
                                            if (($arSection['LEFT_MARGIN'] + 1) < $arSection['RIGHT_MARGIN']) {
                                                $arSubSubSectionsIds[] = $arSection['ID'];
                                            }
                                        }
                                    }
                                    $arSubSectionsIds = $arSubSubSectionsIds;
                                } else {
                                    $arSubSectionsIds = [];
                                }
                            }
                        }

                        $arCache[$iblockId][$regionId] = $arSectionsIds;
                    } else {
                        $arSectionsIds = $arCache[$iblockId][$regionId];
                    }
                }
            }
        }

        return $arSectionsIds;
    }

    public static function makeSectionFilterInRegion(&$arFilter, $regionId = false)
    {
        $bFilterItem = false;
        if (isset($GLOBALS['arTheme']['USE_REGIONALITY']['VALUE'])) {
            $bFilterItem = $GLOBALS['arTheme']['USE_REGIONALITY']['VALUE'] === 'Y' && $GLOBALS['arTheme']['USE_REGIONALITY']['DEPENDENT_PARAMS']['REGIONALITY_FILTER_ITEM']['VALUE'] === 'Y';
        } else {
            $bFilterItem = $GLOBALS['arTheme']['USE_REGIONALITY'] === 'Y' && $GLOBALS['arTheme']['REGIONALITY_FILTER_ITEM'] === 'Y';
        }

        if ($bFilterItem) {
            $iblockId = $arFilter['IBLOCK_ID'];
            if (!$iblockId) {
                $iblockId = CPremierCache::$arIBlocks[SITE_ID]['aspro_premier_catalog']['aspro_premier_catalog'][0];
            }

            if ($iblockId) {
                if (!$regionId) {
                    $arRegion = Regionality::getCurrentRegion();
                    if ($arRegion) {
                        $regionId = $arRegion['ID'];
                    }
                }

                if ($regionId) {
                    if ($arSectionsIds = static::getSectionsIds_NotInRegion($arFilter['IBLOCK_ID'], $regionId)) {
                        $arFilter['!ID'] = $arSectionsIds;
                    }
                }
            }
        }

        return $arFilter;
    }

    public static function makeElementFilterInRegion(&$arFilter, $regionId = false)
    {
        $bFilterItem = false;
        if (isset($GLOBALS['arTheme']['USE_REGIONALITY']['VALUE'])) {
            $bFilterItem = $GLOBALS['arTheme']['USE_REGIONALITY']['VALUE'] === 'Y' && $GLOBALS['arTheme']['USE_REGIONALITY']['DEPENDENT_PARAMS']['REGIONALITY_FILTER_ITEM']['VALUE'] === 'Y';
        } else {
            $bFilterItem = $GLOBALS['arTheme']['USE_REGIONALITY'] === 'Y' && $GLOBALS['arTheme']['REGIONALITY_FILTER_ITEM'] === 'Y';
        }

        if ($bFilterItem) {
            $iblockId = $arFilter['IBLOCK_ID'];
            if (!$iblockId) {
                $iblockId = CPremierCache::$arIBlocks[SITE_ID]['aspro_premier_catalog']['aspro_premier_catalog'][0];
            }

            if ($iblockId) {
                if (!$regionId) {
                    $arRegion = Regionality::getCurrentRegion();
                    if ($arRegion) {
                        $regionId = $arRegion['ID'];
                    }
                }

                if ($regionId) {
                    if ($arSectionsIds = static::getSectionsIds_NotInRegion($arFilter['IBLOCK_ID'], $regionId)) {
                        $arFilter['!IBLOCK_SECTION_ID'] = $arSectionsIds;
                    }
                }
            }
        }

        return $arFilter;
    }

    public static function checkElementsIdsInRegion(&$arIds, $iblockId = false, $regionId = false)
    {
        $bFilterItem = false;
        if (isset($GLOBALS['arTheme']['USE_REGIONALITY']['VALUE'])) {
            $bFilterItem = $GLOBALS['arTheme']['USE_REGIONALITY']['VALUE'] === 'Y' && $GLOBALS['arTheme']['USE_REGIONALITY']['DEPENDENT_PARAMS']['REGIONALITY_FILTER_ITEM']['VALUE'] === 'Y';
        } else {
            $bFilterItem = $GLOBALS['arTheme']['USE_REGIONALITY'] === 'Y' && $GLOBALS['arTheme']['REGIONALITY_FILTER_ITEM'] === 'Y';
        }

        if ($bFilterItem && $arIds) {
            if (!$iblockId) {
                $iblockId = CPremierCache::$arIBlocks[SITE_ID]['aspro_premier_catalog']['aspro_premier_catalog'][0];
            }

            if ($iblockId) {
                if (!$regionId) {
                    $arRegion = Regionality::getCurrentRegion();
                    if ($arRegion) {
                        $regionId = $arRegion['ID'];
                    }
                }

                if ($regionId) {
                    if ($arSectionsIds = static::getSectionsIds_NotInRegion($arFilter['IBLOCK_ID'], $regionId)) {
                        $arIds = CPremierCache::CIBLockElement_GetList(
                            [
                                'CACHE' => [
                                    'TAG' => CPremierCache::GetIBlockCacheTag($iblockId),
                                    'RESULT' => ['ID'],
                                    'MULTI' => 'Y',
                                ],
                            ],
                            [
                                'ID' => $arIds,
                                'IBLOCK_ID' => $iblockId,
                                '!IBLOCK_SECTION_ID' => $arSectionsIds,
                            ],
                            false,
                            false,
                            ['ID']
                        );
                    }
                }
            }
        }

        return $arIds;
    }

    public static function drawFormField($FIELD_SID, $arQuestion, $type = 'POPUP', $arParams = [])
    {
        $arQuestion['HTML_CODE'] = str_replace('name=', 'data-sid="'.$FIELD_SID.'" name=', $arQuestion['HTML_CODE']);
        $arQuestion['HTML_CODE'] = str_replace('left', '', $arQuestion['HTML_CODE']);
        $arQuestion['HTML_CODE'] = str_replace('size="0"', '', $arQuestion['HTML_CODE']);

        if ($arQuestion['STRUCTURE'][0]['FIELD_TYPE'] == 'hidden') {
            if ($FIELD_SID == 'TOTAL_SUMM') {
                if ($arParams['TOTAL_SUMM']) {
                    $arQuestion['HTML_CODE'] = str_replace('value="', 'value="'.$arParams['TOTAL_SUMM'], $arQuestion['HTML_CODE']);
                }
            }

            echo $arQuestion['HTML_CODE'];
        } else {
            ?>
            <div class="row" data-SID="<?=$FIELD_SID; ?>">
                <div class="col-md-12 <?= in_array($arQuestion['STRUCTURE'][0]['FIELD_TYPE'], ['checkbox', 'radio']) ? 'style_check bx_filter' : ''; ?>">
                    <?$filed = ($arQuestion['VALUE'] || $_REQUEST['form_'.$arQuestion['STRUCTURE'][0]['FIELD_TYPE'].'_'.$arQuestion['STRUCTURE'][0]['ID']] || $arQuestion['STRUCTURE'][0]['VALUE'] ? 'input-filed' : ''); ?>
                    <div class="form-group <?= !in_array($arQuestion['STRUCTURE'][0]['FIELD_TYPE'], ['file', 'image', 'checkbox', 'radio', 'multiselect', 'date1']) ? 'fill-animate' : ''; ?>">
                        <label class="font_13" for="<?=$type.'_'.$FIELD_SID; ?>"><span><?=$arQuestion['CAPTION']; ?><?= $arQuestion['REQUIRED'] == 'Y' ? '&nbsp;<span class="required-star">*</span>' : ''; ?></span></label>
                        <div class="input <?= ($arQuestion['STRUCTURE'][0]['FIELD_TYPE'] == 'date') ? 'dates' : ''; ?>">
                            <?php
                            /*if ($arQuestion['STRUCTURE'][0]['FIELD_TYPE'] != 'date')
                            {*/
                                if (strpos($arQuestion['HTML_CODE'], 'class=') === false) {
                                    $arQuestion['HTML_CODE'] = str_replace('input', 'input class=""', $arQuestion['HTML_CODE']);
                                }
            $arQuestion['HTML_CODE'] = str_replace('class="', 'class="form-control ', $arQuestion['HTML_CODE']);
            $arQuestion['HTML_CODE'] = str_replace('class="', 'id="'.$type.'_'.$FIELD_SID.'" class="', $arQuestion['HTML_CODE']);
            // }

            if (is_array($arResult['FORM_ERRORS']) && array_key_exists($FIELD_SID, $arResult['FORM_ERRORS'])) {
                $arQuestion['HTML_CODE'] = str_replace('class="', 'class="error ', $arQuestion['HTML_CODE']);
            }

            if ($arQuestion['REQUIRED'] == 'Y') {
                $arQuestion['HTML_CODE'] = str_replace('name=', 'required name=', $arQuestion['HTML_CODE']);
            }

            if ($arQuestion['STRUCTURE'][0]['FIELD_TYPE'] == 'email') {
                $arQuestion['HTML_CODE'] = str_replace('type="text"', 'type="email" placeholder=""', $arQuestion['HTML_CODE']);
            }

            if (strpos($arQuestion['HTML_CODE'], 'phone') !== false) {
                $arQuestion['HTML_CODE'] = str_replace('type="text"', 'type="tel"', $arQuestion['HTML_CODE']);
            }

            if ($filed) {
                $arQuestion['HTML_CODE'] = str_replace('class="', 'class="'.$filed.' ', $arQuestion['HTML_CODE']);
            }

            ?>
                            <?if ($FIELD_SID == 'RATING'):?>
                                <div class="votes_block with-text flexbox flexbox--row flexbox--wrap">
                                    <div class="rating">
                                        <?for($i = 1; $i <= 5; ++$i):?>
                                            <div class="item-rating pointer" data-message="<?=GetMessage('RATING_MESSAGE_'.$i); ?>"><?=static::showIconSvg('star', SITE_TEMPLATE_PATH.'/images/svg/star.svg'); ?></div>
                                        <?endfor; ?>
                                    </div>
                                    <div class="rating_message secondary-color" data-message="<?=GetMessage('RATING_MESSAGE_0'); ?>"><?=GetMessage('RATING_MESSAGE_0'); ?></div>
                                    <?=str_replace('type="text"', 'type="hidden"', $arQuestion['HTML_CODE']); ?>
                                </div>
                            <?elseif ($arQuestion['STRUCTURE'][0]['FIELD_TYPE'] == 'checkbox' || $arQuestion['STRUCTURE'][0]['FIELD_TYPE'] == 'radio'):?>
                                <?php
                $counterQuestion = 0;
                                $countQuestion = is_array($arQuestion['STRUCTURE']) ? count($arQuestion['STRUCTURE']) : 0;
                                foreach ($arQuestion['STRUCTURE'] as $arTmpQuestion):?>
                                    <?++$counterQuestion; ?>
                                    <?$name = $arTmpQuestion['FIELD_TYPE'].'_'.$FIELD_SID; ?>
                                    <?$name .= ($arQuestion['STRUCTURE'][0]['FIELD_TYPE'] == 'checkbox' ? '[]' : ''); ?>
                                    <?$typeField = $arQuestion['STRUCTURE'][0]['FIELD_TYPE'] == 'checkbox' ? 'checkbox' : 'radiobox'; ?>
                                    <div class="form-<?=$typeField; ?> form-<?=$typeField; ?>--margined-sm <?=$counterQuestion !== $countQuestion ? 'mb mb--8' : ''; ?>">
                                        <input id="s<?=$arTmpQuestion['ID']; ?>" class="form-<?=$typeField; ?>__input form-<?=$typeField; ?>__input--visible" name="form_<?=$name; ?>" type="<?=$arTmpQuestion['FIELD_TYPE']; ?>" value="<?=$arTmpQuestion['ID']; ?>"/>
                                        <label class="form-<?=$typeField; ?>__label" for="s<?=$arTmpQuestion['ID']; ?>"><?=$arTmpQuestion['MESSAGE']; ?><span class="form-<?=$typeField; ?>__box"></span></label>

                                    </div>
                                <?endforeach; ?>
                            <?else:?>
                                <?=$arQuestion['HTML_CODE']; ?>
                            <?endif; ?>
                        </div>
                        <?if (!empty($arQuestion['HINT'])):?>
                            <div class="hint"><?=$arQuestion['HINT']; ?></div>
                        <?endif; ?>
                    </div>
                </div>
            </div>
            <?php
        }
    }

    public static function getFormID($code = '', $site = SITE_ID)
    {
        $formId = 0;

        if ($code) {
            if (Loader::includeModule('form')) {
                $arFilter = [
                    'ACTIVE' => 'Y',
                    'SITE' => [$site],
                ];
                if (intval($code)) {
                    $arFilter['ID'] = $code;
                    $arFilter['ID_EXACT_MATCH'] = 'Y';
                } else {
                    $arFilter['SID'] = $code;
                    $arFilter['SID_EXACT_MATCH'] = 'N';
                }

                $rsForm = CForm::GetList(
                    $by = 'id',
                    $order = 'asc',
                    $arFilter,
                    $is_filtered = false
                );
                if ($item = $rsForm->Fetch()) {
                    $formId = $item['ID'];
                }
            }
        }

        return $formId;
    }

    public static function checkContentFile($path)
    {
        $fullPath = SvgSprite::getFullPath($path);

        if(File::isFileExists($fullPath)) {
            $content = File::getFileContents($fullPath);
        }

        return !empty($content);
    }

    public static function get_banners_position($position)
    {
        $arTheme = static::GetFrontParametrsValues(SITE_ID);
        if ($arTheme['ADV_'.$position] === 'Y') {
            $page = $GLOBALS['APPLICATION']->GetCurPage();

            SolutionFunctions::showBlockHtml([
                'FILE' => '/banners.php',
                'PARAMS' => [
                    'POSITION' => $position,
                    'PAGE' => $page,
                ],
            ]);
        }
    }

    public static function getIndexBlockClasses($options)
    {
        $topOffset = $options['BOTTOM']['TOP_OFFSET']['VALUE'];
        $bottomOffset = $options['BOTTOM']['BOTTOM_OFFSET']['VALUE'];

        $bFon = !empty($options['TOP']) && $options['TOP']['FON'] == 'Y';
        $bDelimiter = !empty($options['TOP']) && $options['TOP']['DELIMITER'] == 'Y';

        $result = 'index-block';
        if ($topOffset) {
            $result .= ' index-block--padding-top-'.$topOffset;
        }
        if ($bottomOffset) {
            $result .= ' index-block--padding-bottom-'.$bottomOffset;
        }
        if ($bFon) {
            $result .= ' index-block--fon';
        }
        if ($bDelimiter) {
            $result .= ' index-block--delimiter';
        }
        if (!empty($options['AJAX']) && $options['AJAX']['ENABLE'] === 'Y' && $options['AJAX']['FILE_PATH']) {
            $result .= ' js-load-block';
        }

        return $result;
    }

    public static function setBlocksCss()
    {
        $arBlocks = glob($_SERVER['DOCUMENT_ROOT'].SITE_TEMPLATE_PATH.'/css/autoload/*.css');

        foreach ($arBlocks as $blockPath) {
            if (strpos($blockPath, '.min.css') === false) {
                $currentPath = str_replace($_SERVER['DOCUMENT_ROOT'], '', $blockPath);
                $GLOBALS['APPLICATION']->SetAdditionalCSS($currentPath);
            }
        }
    }

    public static function setBlocksJs()
    {
        $arBlocks = glob($_SERVER['DOCUMENT_ROOT'].SITE_TEMPLATE_PATH.'/js/autoload/*.js');

        foreach ($arBlocks as $blockPath) {
            if (strpos($blockPath, '.min.js') === false) {
                $currentPath = str_replace($_SERVER['DOCUMENT_ROOT'], '', $blockPath);
                $GLOBALS['APPLICATION']->AddHeadScript($currentPath);
            }
        }
    }

    public static function nlo($code, $attrs = '')
    {
        static $arAvailable, $isStarted, $arNlo;

        if (!isset($arAvailable)) {
            $arAvailable = [
                'menu-fixed' => true,
                'menu-mobile' => !(isset($_SESSION['SESS_INCLUDE_AREAS']) && $_SESSION['SESS_INCLUDE_AREAS']) && !static::isMobileTemplate(),
                'menu-megafixed' => true,
                'menu-catalog' => true,
                'menu-header' => $GLOBALS['arTheme']['NLO_MENU']['VALUE'] === 'Y',
            ];

            $arNlo = [];
        }

        if (
            $arAvailable[$code]
            && !isset($_REQUEST['BLOCK'])
            && !isset($_REQUEST['IS_AJAX'])
        ) {
            if (
                isset($_REQUEST['nlo'])
                && $_REQUEST['nlo'] === $code
            ) {
                if (isset($isStarted)) {
                    exit;
                }

                $isStarted = true;
                $GLOBALS['APPLICATION']->RestartBuffer();

                $GLOBALS['APPLICATION']->editArea = new CEditArea();
                $GLOBALS['APPLICATION']->editArea->includeAreaIndex = [0 => 1001];

                return true;
            } else {
                if ($arNlo[$code]) {
                    echo '</div>';
                } else {
                    $arNlo[$code] = true;
                    echo '<div '.(strlen($attrs) ? $attrs : '').' data-nlo="'.$code.'">';
                }

                return false;
            }
        }

        return true;
    }

    public static function checkMask($mask_exc = '')
    {
        if ($mask_exc) {
            $request = Application::getInstance()->getContext()->getServer();
            $arMaskTmp = explode(';', $mask_exc);

            // trim space in array items
            $arMask = array_map(function ($n) {
                return trim($n);
            }, $arMaskTmp);

            $reg = '%^'.implode('|', $arMask).'%i'; // set reg

            // real page
            if ($request['REAL_FILE_PATH']) {
                $url = $request['REAL_FILE_PATH'];
            } else {
                $url = $request->getScriptName();
            }

            if (!preg_match($reg, $url)) {
                return false;
            } // no page in mask
            else {
                return true;
            } // page in mask
        }

        return false;
    }

    public static function getSectionDescriptionPriority($siteId = '')
    {
        static $arCacheValues;

        $siteId = strlen($siteId) ? $siteId : (defined('SITE_ID') ? SITE_ID : '');

        if (!isset($arCacheValues)) {
            $arCacheValues = [];
        }

        if (!isset($arCacheValues[$siteId])) {
            $arCacheValues[$siteId] = [];
        }

        $arPriority = &$arCacheValues[$siteId];

        if (!$arPriority) {
            $arPriority = [];

            if ($siteId) {
                if (static::GetFrontParametrValue('USE_PRIORITY_SECTION_DESCRIPTION_SOURCE', $siteId) === 'Y') {
                    $priority = static::GetFrontParametrValue('PRIORITY_SECTION_DESCRIPTION_SOURCE', $siteId);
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
                }
            }
        }

        return $arPriority;
    }

    public static function unsetViewPart($viewCode, $searchPartContent)
    {
        if (
            $GLOBALS['APPLICATION']->__view
            && is_array($GLOBALS['APPLICATION']->__view)
            && array_key_exists($viewCode, $GLOBALS['APPLICATION']->__view)
            && $GLOBALS['APPLICATION']->__view[$viewCode]
            && is_array($GLOBALS['APPLICATION']->__view[$viewCode])
        ) {
            $searchPartContent = trim($searchPartContent);

            foreach ($GLOBALS['APPLICATION']->__view[$viewCode] as $i => $arPartContent) {
                $partContent = trim($arPartContent[0]);

                if ($partContent === $searchPartContent) {
                    unset($GLOBALS['APPLICATION']->__view[$viewCode][$i]);
                    break;
                }
            }
        }
    }

    public static function replaceViewPart($viewCode, $searchPartContent, $newPartContent)
    {
        if (
            $GLOBALS['APPLICATION']->__view
            && is_array($GLOBALS['APPLICATION']->__view)
            && array_key_exists($viewCode, $GLOBALS['APPLICATION']->__view)
            && $GLOBALS['APPLICATION']->__view[$viewCode]
            && is_array($GLOBALS['APPLICATION']->__view[$viewCode])
        ) {
            $searchPartContent = trim($searchPartContent);
            $newPartContent = trim($newPartContent);

            foreach ($GLOBALS['APPLICATION']->__view[$viewCode] as $i => $arPartContent) {
                $partContent = trim($arPartContent[0]);

                if ($partContent === $searchPartContent) {
                    $GLOBALS['APPLICATION']->__view[$viewCode][$i][0] = $newPartContent;
                    break;
                }
            }
        }
    }

    public static function setCatalogSectionDescription(array $arParams)
    {
        $siteId = strlen($siteId) ? $siteId : (defined('SITE_ID') ? SITE_ID : '');

        // $posSectionDescr = static::GetFrontParametrValue('SHOW_SECTION_DESCRIPTION', $siteId);
        $posSectionDescr = 'BOTH';

        if (static::isSmartSeoInstalled()) {
            $GLOBALS['APPLICATION']->IncludeComponent(
                'aspro:smartseo.content',
                '.default',
                [
                    'FIELDS' => [
                        'TOP_DESCRIPTION',
                        'BOTTOM_DESCRIPTION',
                        'ADDITIONAL_DESCRIPTION',
                    ],
                    'SHOW_VIEW_CONTENT' => 'Y',
                    'CODE_VIEW_CONTENT' => 'smartseo',
                ],
                false,
                ['HIDE_ICONS' => 'Y']
            );
        }

        if (Loader::includeModule('sotbit.seometa')) {
            // unset, because the sotbit:seo.meta component may have already been included
            unset($GLOBALS['APPLICATION']->__view['sotbit_seometa_h1']);
            unset($GLOBALS['APPLICATION']->__view['sotbit_seometa_top_desc']);
            unset($GLOBALS['APPLICATION']->__view['sotbit_seometa_bottom_desc']);
            unset($GLOBALS['APPLICATION']->__view['sotbit_seometa_add_desc']);
            unset($GLOBALS['APPLICATION']->__view['sotbit_seometa_file']);

            $GLOBALS['APPLICATION']->IncludeComponent(
                'sotbit:seo.meta',
                '.default',
                [
                    'FILTER_NAME' => $arParams['FILTER_NAME'],
                    'SECTION_ID' => $arSection['ID'],
                    'CACHE_TYPE' => $arParams['CACHE_TYPE'],
                    'CACHE_TIME' => $arParams['CACHE_TIME'],
                ],
                false,
                ['HIDE_ICONS' => 'Y']
            );
        }

        $top_desc = trim($GLOBALS['APPLICATION']->GetViewContent('top_desc'));
        $bottom_desc = trim($GLOBALS['APPLICATION']->GetViewContent('bottom_desc'));
        $smartseo_top_desc = trim($GLOBALS['APPLICATION']->GetViewContent('smartseo_top_description'));
        $smartseo_bottom_desc = trim($GLOBALS['APPLICATION']->GetViewContent('smartseo_bottom_description'));
        $smartseo_add_desc = trim($GLOBALS['APPLICATION']->GetViewContent('smartseo_additional_description'));
        $sotbit_top_desc = trim($GLOBALS['APPLICATION']->GetViewContent('sotbit_seometa_top_desc'));
        $sotbit_bottom_desc = trim($GLOBALS['APPLICATION']->GetViewContent('sotbit_seometa_bottom_desc'));
        $sotbit_add_desc = trim($GLOBALS['APPLICATION']->GetViewContent('sotbit_seometa_add_desc'));

        $bShowTopDescInTop = $bShowAdditionalDescInTop2 = $bShowAdditionalDescInBottom = $bShowBottomDescInBottom = $bShowSeoDesc = false;

        if ($arParams['SEO_ITEM']) {
            $bShowTopDescInTop = true;
            $bShowBottomDescInBottom = true;
            $bShowAdditionalDescInTop2 = true;
            $bShowSeoDesc = true;
        } elseif (
            $arParams['SHOW_SECTION_DESC'] !== 'N'
            && strpos($_SERVER['REQUEST_URI'], 'PAGEN') === false
        ) {
            $bShowTopDescInTop = $posSectionDescr === 'BOTH' || $posSectionDescr === 'TOP';
            $bShowBottomDescInBottom = $posSectionDescr === 'BOTH' || $posSectionDescr === 'BOTTOM';
            $bShowAdditionalDescInBottom = true;
            $bShowSeoDesc = true;
        }

        if ($bShowSeoDesc) {
            if (strlen($smartseo_top_desc)) {
                $GLOBALS['APPLICATION']->AddViewContent('top_content', '<div class="group_description_block top  smartseo-block">'.$smartseo_top_desc.'</div>');
            }

            if (strlen($sotbit_top_desc)) {
                $GLOBALS['APPLICATION']->AddViewContent('top_content', '<div class="group_description_block top  sotbit-block">'.$sotbit_top_desc.'</div>');
            }

            if (strlen($smartseo_bottom_desc)) {
                static::replaceViewPart('smartseo_bottom_description', $smartseo_bottom_desc, '<div class="group_description_block bottom  smartseo-block">'.$smartseo_bottom_desc.'</div>');
            }

            if (strlen($sotbit_bottom_desc)) {
                static::replaceViewPart('sotbit_seometa_bottom_desc', $sotbit_bottom_desc, '<div class="group_description_block bottom  sotbit-block">'.$sotbit_bottom_desc.'</div>');
            }
        } else {
            unset($GLOBALS['APPLICATION']->__view['smartseo_bottom_description']);
            unset($GLOBALS['APPLICATION']->__view['sotbit_seometa_bottom_desc']);
        }

        if (!$bShowTopDescInTop) {
            unset($GLOBALS['APPLICATION']->__view['top_desc']);
            static::unsetViewPart('top_content', $top_desc);
        }

        if (!$bShowBottomDescInBottom) {
            unset($GLOBALS['APPLICATION']->__view['bottom_desc']);
        }

        if ($bShowAdditionalDescInTop2) {
            if (strlen($smartseo_add_desc)) {
                $GLOBALS['APPLICATION']->AddViewContent('top_content2', '<div class="group_description_block top  smartseo-block">'.$smartseo_add_desc.'</div>');
            }

            if (strlen($sotbit_add_desc)) {
                $GLOBALS['APPLICATION']->AddViewContent('top_content2', '<div class="group_description_block top  sotbit-block">'.$sotbit_add_desc.'</div>');
            }
        }

        if ($bShowAdditionalDescInBottom) {
            if (strlen($smartseo_add_desc)) {
                static::replaceViewPart('smartseo_additional_description', $smartseo_add_desc, '<div class="group_description_block bottom  smartseo-block">'.$smartseo_add_desc.'</div>');
            }

            if (strlen($sotbit_add_desc)) {
                static::replaceViewPart('sotbit_seometa_add_desc', $sotbit_add_desc, '<div class="group_description_block bottom  sotbit-block">'.$sotbit_add_desc.'</div>');
            }
        } else {
            unset($GLOBALS['APPLICATION']->__view['smartseo_additional_description']);
            unset($GLOBALS['APPLICATION']->__view['sotbit_seometa_add_desc']);
        }

        $arPriority = static::getSectionDescriptionPriority(SITE_ID);
        if ($arPriority) {
            $bTopDescFilled = $bTopDesc2Filled = $bBottomDescFilled = false;

            foreach ($arPriority as $priorityCode) {
                if ($priorityCode === 'IBLOCK') {
                    if (strlen($top_desc)) {
                        if ($bTopDescFilled) {
                            unset($GLOBALS['APPLICATION']->__view['top_desc']);
                            static::unsetViewPart('top_content', $top_desc);
                        } else {
                            $bTopDescFilled = true;
                        }
                    }

                    if (strlen($bottom_desc)) {
                        if ($bBottomDescFilled) {
                            unset($GLOBALS['APPLICATION']->__view['bottom_desc']);
                        } else {
                            $bBottomDescFilled = true;
                        }
                    }
                } elseif ($priorityCode === 'SMARTSEO') {
                    if (strlen($smartseo_top_desc) && $bShowSeoDesc) {
                        if ($bTopDescFilled) {
                            unset($GLOBALS['APPLICATION']->__view['smartseo_top_description']);
                            static::unsetViewPart('top_content', '<div class="group_description_block top  smartseo-block">'.$smartseo_top_desc.'</div>');
                        } else {
                            $bTopDescFilled = true;

                            if (strlen($top_desc)) {
                                static::unsetViewPart('top_content', '<div class="group_description_block top  smartseo-block">'.$smartseo_top_desc.'</div>');
                                static::replaceViewPart('top_content', $top_desc, '<div class="group_description_block top  smartseo-block">'.$smartseo_top_desc.'</div>');
                            }
                        }
                    }

                    if (strlen($smartseo_add_desc) && $bShowAdditionalDescInTop2) {
                        if ($bTopDesc2Filled) {
                            unset($GLOBALS['APPLICATION']->__view['smartseo_additional_description']);
                            static::unsetViewPart('top_content2', '<div class="group_description_block top  smartseo-block">'.$smartseo_add_desc.'</div>');
                        } else {
                            $bTopDesc2Filled = true;
                        }
                    }

                    if (strlen(($bShowSeoDesc ? $smartseo_bottom_desc : '').($bShowAdditionalDescInBottom ? $smartseo_add_desc : ''))) {
                        if ($bBottomDescFilled) {
                            unset($GLOBALS['APPLICATION']->__view['smartseo_bottom_description']);
                            unset($GLOBALS['APPLICATION']->__view['smartseo_additional_description']);
                        } else {
                            $bBottomDescFilled = true;
                        }
                    }
                } else {
                    if (strlen($sotbit_top_desc) && $bShowSeoDesc) {
                        if ($bTopDescFilled) {
                            unset($GLOBALS['APPLICATION']->__view['sotbit_top_desc']);
                            static::unsetViewPart('top_content', '<div class="group_description_block top  sotbit-block">'.$sotbit_top_desc.'</div>');
                        } else {
                            $bTopDescFilled = true;

                            if (strlen($top_desc)) {
                                static::unsetViewPart('top_content', '<div class="group_description_block top  sotbit-block">'.$sotbit_top_desc.'</div>');
                                static::replaceViewPart('top_content', $top_desc, '<div class="group_description_block top  sotbit-block">'.$sotbit_top_desc.'</div>');
                            }
                        }
                    }

                    if (strlen($sotbit_add_desc) && $bShowAdditionalDescInTop2) {
                        if ($bTopDesc2Filled) {
                            unset($GLOBALS['APPLICATION']->__view['sotbit_add_desc']);
                            static::unsetViewPart('top_content2', '<div class="group_description_block top  sotbit-block">'.$sotbit_add_desc.'</div>');
                        } else {
                            $bTopDesc2Filled = true;
                        }
                    }

                    if (strlen(($bShowSeoDesc ? $sotbit_bottom_desc : '').($bShowAdditionalDescInBottom ? $sotbit_add_desc : ''))) {
                        if ($bBottomDescFilled) {
                            unset($GLOBALS['APPLICATION']->__view['sotbit_bottom_desc']);
                            unset($GLOBALS['APPLICATION']->__view['sotbit_add_desc']);
                        } else {
                            $bBottomDescFilled = true;
                        }
                    }
                }
            }
        }
    }

    public static function GetFileInfo($arItem)
    {
        $arTmpItem = CFile::GetFileArray($arItem);
        switch($arTmpItem['CONTENT_TYPE']) {
            case 'application/pdf': $type = 'pdf';
                break;
            case 'application/vnd.ms-excel': $type = 'excel';
                break;
            case 'application/vnd.ms-office': $type = 'excel';
                break;
            case 'application/xls': $type = 'excel';
                break;
            case 'application/octet-stream': $type = 'word';
                break;
            case 'application/msword': $type = 'word';
                break;
            case 'image/jpeg': $type = 'jpg';
                break;
            case 'image/tiff': $type = 'tiff';
                break;
            case 'image/png': $type = 'png';
                break;
            default: $type = 'default';
                break;
        }
        if ($type == 'default') {
            $frm = explode('.', $arTmpItem['FILE_NAME']);
            $frm = $frm[1];
            if ($frm == 'doc' || $frm == 'docx') {
                $type = 'doc';
            } elseif ($frm == 'xls' || $frm == 'xlsx') {
                $type = 'xls';
            } elseif ($frm == 'jpg' || $frm == 'jpeg') {
                $type = 'jpg';
            } elseif ($frm == 'png') {
                $type = 'png';
            } elseif ($frm == 'ppt' || $frm == 'pptx') {
                $type = 'ppt';
            } elseif ($frm == 'tif') {
                $type = 'tif';
            } elseif ($frm == 'pdf') {
                $type = 'pdf';
            } elseif ($frm == 'txt') {
                $type = 'txt';
            } elseif ($frm == 'gif') {
                $type = 'gif';
            } elseif ($frm == 'bmp') {
                $type = 'bmp';
            } else {
                $type = 'file';
            }
        }

        $filesize = $arTmpItem['FILE_SIZE'];
        if ($filesize > 1024) {
            $filesize = ($filesize / 1024);
            if ($filesize > 1024) {
                $filesize = ($filesize / 1024);
                if ($filesize > 1024) {
                    $filesize = ($filesize / 1024);
                    $filesize = round($filesize, 1);
                    $filesize_format = str_replace('.', ',', $filesize).GetMessage('CT_NAME_GB');
                } else {
                    $filesize = round($filesize, 1);
                    $filesize_format = str_replace('.', ',', $filesize).GetMessage('CT_NAME_MB');
                }
            } else {
                $filesize = round($filesize, 1);
                $filesize_format = str_replace('.', ',', $filesize).GetMessage('CT_NAME_KB');
            }
        } else {
            $filesize = round($filesize, 1);
            $filesize_format = str_replace('.', ',', $filesize).GetMessage('CT_NAME_b');
        }
        $fileName = substr($arTmpItem['ORIGINAL_NAME'], 0, strrpos($arTmpItem['ORIGINAL_NAME'], '.'));

        return ['TYPE' => $type, 'FILE_SIZE' => $filesize, 'FILE_SIZE_FORMAT' => $filesize_format, 'DESCRIPTION' => ($arTmpItem['DESCRIPTION'] ? $arTmpItem['DESCRIPTION'] : $fileName), 'SRC' => $arTmpItem['SRC']];
    }

    public static function getJQuerySrc()
    {
        static $files;

        if (!isset($files)) {
            $files = [];
            $tmp = @glob($_SERVER['DOCUMENT_ROOT'].'/bitrix/js/main/jquery/jquery-*');
            if ($tmp) {
                foreach ($tmp as $file) {
                    if (strpos($file, '.map.') === false) {
                        if (preg_match('/\/jquery-((\d+)\.\d+\.\d+)\.?(min)?\.js$/', $file, $arMatch)) {
                            $src = '/bitrix/js/main/jquery'.$arMatch[0];
                            if ($arMatch[3]) {
                                $files[$arMatch[2]] = $src;
                            } else {
                                $files[$arMatch[2].'_src'] = $src;
                            }
                        }
                    }
                }
            }
        }

        $version = Option::get(static::moduleID, 'JQUERY_VERSION', '3');

        switch ($version) {
            case '2':
                return $files['2'] ?: $files['2_src'] ?: $files['3'] ?: $files['3_src'];
            default:
                return $files['3'] ?: $files['3_src'];
        }
    }

    public static function isMobileTemplate(): bool
    {
        static $result;

        if (!isset($result)) {
            $result = false;

            if (defined('SITE_TEMPLATE_PATH')) {
                $file = $_SERVER['DOCUMENT_ROOT'].SITE_TEMPLATE_PATH.'/vendor/php/solution.php';
                if (file_exists($file)) {
                    $content = file_get_contents($file);
                    $result = $content && (strpos($content, 'TSolution\ExtensionsMobile') !== false);
                }
            }
        }

        // if mobile device, then defined('TEMPLATE_TYPE') && TEMPLATE_TYPE === 'mobile'
        // if mobile template vendor\php\solution.php included, then class_exists('TSolution') && class_exists('TSolution\ExtensionsMobile'), because this ailas exists in mobile template only

        return $result;
    }

    public static function checkBreadcrumbsChain(&$arParams, $arSection = [], $arElement = [])
    {
        global $APPLICATION;

        if(static::GetFrontParametrValue('SHOW_BREADCRUMBS_CATALOG_CHAIN') == 'NAME') {
            $APPLICATION->arAdditionalChain = [];
            if($arParams['INCLUDE_IBLOCK_INTO_CHAIN'] == 'Y' && isset(CPremierCache::$arIBlocksInfo[$arParams['IBLOCK_ID']]['NAME'])) {
                $APPLICATION->AddChainItem(CPremierCache::$arIBlocksInfo[$arParams['IBLOCK_ID']]['NAME'], $arElement['~LIST_PAGE_URL']);
            }
            if($arParams['ADD_SECTIONS_CHAIN'] == 'Y' && $arSection) {
                $rsPath = CIBlockSection::GetNavChain($arParams['IBLOCK_ID'], $arSection['ID']);
                $rsPath->SetUrlTemplates('', $arParams['SECTION_URL']);
                while($arPath = $rsPath->GetNext()) {
                    $APPLICATION->AddChainItem($arPath['NAME'], $arPath['~SECTION_PAGE_URL']);
                }
            }
            if($arParams['ADD_ELEMENT_CHAIN'] == 'Y' && $arElement) {
                $APPLICATION->AddChainItem($arElement['NAME']);
            }
        }
    }
}

// initialize module parametrs list and default values
include_once __DIR__.'/../../parametrs.php';
include_once __DIR__.'/../../presets.php';
include_once __DIR__.'/../../thematics.php';
