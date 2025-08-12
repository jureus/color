<?
namespace Aspro\Premier;

use \Bitrix\Main\Loader,
    \Bitrix\Main\Config\Option;

use CPremier as Solution,
    CPremierCache as SolutionCache,
    Aspro\Functions\CAsproPremier as SolutionFunctions;

class Menu {
    public static function getTopMenuSections(){
        $arTopSections = [];
        $menuIblockId = SolutionCache::$arIBlocks[SITE_ID][Solution::partnerName.'_'.Solution::solutionName.'_catalog'][Solution::partnerName.'_'.Solution::solutionName.'_megamenu'][0];
        if($menuIblockId){
            $arTopSections = SolutionCache::CIblockSection_GetList(
                array(
                    'SORT' => 'ASC',
                    'NAME' => 'ASC',
                    'CACHE' => array(
                        'TAG' => SolutionCache::GetIBlockCacheTag($menuIblockId),
                        'MULTI' => 'Y',
                    )
                ),
                array(
                    'ACTIVE' => 'Y',
                    'GLOBAL_ACTIVE' => 'Y',
                    'IBLOCK_ID' => $menuIblockId,
                    'UF_TOP_SECTIONS' => '1',
                ),
                false,
                array(
                    'ID',
                    'NAME',
                    'IBLOCK_SECTION_ID',
                    'UF_MEGA_MENU_LINK',
                    'UF_TOP_SECTIONS',
                    'UF_BG_IMAGE',
                    'UF_BG_TEXT_LIGHT',
                    'UF_CATALOG_ICON',
                    'UF_DARKLIGHT_CATALOG_ICON',
                )
            );

            ksort($arTopSections);

            $arTopSections = array_map(function($options) {
                if ($options['UF_CATALOG_ICON']) {
                    $options['UF_CATALOG_ICON'] = \CFile::getPath($options['UF_CATALOG_ICON']);
                }

                if ($options['UF_BG_IMAGE']) {
                    $options['UF_BG_IMAGE'] = \CFile::getPath($options['UF_BG_IMAGE']);
                } else {
                    unset($options['UF_BG_TEXT_LIGHT']);
                }

                return $options;
            }, $arTopSections);
        }
        return $arTopSections;
    }
    
}?>
