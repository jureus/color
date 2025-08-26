<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    exit;
}

use Bitrix\Main\Localization\Loc;

$bTab = isset($tabCode) && $tabCode === 'link_brands_sections';
?>
<?if (
    $arParams['SHOW_LINK_GOODS'] == 'Y'
    && $arParams['LINK_GOODS_IBLOCK_ID'] > 0
    && in_array('sections', $GLOBALS['SHOW_TYPE_ITEMS'])
):?>
    <?if (!isset($html_link_brands_sections)):?>
        <?ob_start();?>
            <?php
            $GLOBALS['arrFilterSectionsBrand'] = [];

            $arItemsFilter = [
                'PROPERTY_'.$arParams['LINK_GOODS_PROP_CODE'] => $arResult['ID'],
                'SECTION_GLOBAL_ACTIVE' => 'Y',
                'ACTIVE' => 'Y',
                'IBLOCK_ID' => $arParams['LINK_GOODS_IBLOCK_ID'],
            ];
            TSolution::makeElementFilterInRegion($arItemsFilter);
            if (is_array($GLOBALS['arRegionLink'])) {
                $arItemsFilter = array_merge($GLOBALS['arRegionLink'], $arItemsFilter);
            }

            $arItems = TSolution\Cache::CIBlockElement_GetList(
                [
                    'CACHE' => [
                        'TAG' => TSolution\Cache::GetIBlockCacheTag($arParams['LINK_GOODS_IBLOCK_ID']),
                        'MULTI' => 'Y',
                    ],
                ],
                $arItemsFilter,
                false,
                false,
                ['ID', 'IBLOCK_ID', 'IBLOCK_SECTION_ID']
            );

            if ($arItems) {
                $arSectionsID = [];
                foreach ($arItems as $arItem) {
                    if ($arItem['IBLOCK_SECTION_ID']) {
                        if (is_array($arItem['IBLOCK_SECTION_ID'])) {
                            $arSectionsID = array_merge($arSectionsID, $arItem['IBLOCK_SECTION_ID']);
                        } else {
                            $arSectionsID[] = $arItem['IBLOCK_SECTION_ID'];
                        }
                    }
                }

                if ($arSectionsID) {
                    $arSectionsID = array_unique($arSectionsID);
                }

                $GLOBALS['arrFilterSectionsBrand'] = ['ID' => $arSectionsID];
                $GLOBALS['arrFilterSectionsBrandsCount'] = $arItemsFilter;
            }
            ?>
            <?if ($GLOBALS['arrFilterSectionsBrand']):?>
                <?TSolution\Functions::showBlockHtml([
                    'FILE' => '/detail_linked_sections.php',
                    'PARAMS' => array_merge(
                        $arParams,
                        [
                            'ADDITIONAL_COUNT_ELEMENTS_FILTER' => 'arrFilterSectionsBrandsCount',
                            'USE_FILTER_SECTION' => 'Y',
                            'BRAND_NAME' => $arResult['NAME'],
                            'BRAND_CODE' => $templateData['ELEMENT_CODE'],
                        ]
                    ),
                ]);?>
            <?endif;?>
        <?$html_link_brands_sections = trim(ob_get_clean());?>
    <?endif;?>

    <?if ($html_link_brands_sections && strpos($html_link_brands_sections, 'error') === false):?>
        <?if ($bTab):?>
            <?if (!isset($bShow_link_sections)):?>
                <?$bShow_link_sections = true;?>
            <?else:?>
                <div class="tab-pane ordered-block link_brands_sections<?=!($iTab++) ? ' active' : '';?>" id="link_brands_sections">
                    <?=$html_link_brands_sections;?>
                </div>
            <?endif;?>
        <?else:?>
            <div class="detail-block ordered-block" id="link_brands_sections">
                <?php
                $blockTitle = $arParams['~T_LINK_SECTIONS']
                    ? str_replace('#NAME#', $arResult['NAME'], $arParams['~T_LINK_SECTIONS'])
                    : Loc::getMessage('EPILOG_BLOCK__SECTIONS', ['#NAME#' => $arResult['NAME']]);
                TSolution\Template\Epilog\Blocks::showBlockTitle($blockTitle);
                ?>
                <?=$html_link_brands_sections;?>
            </div>
        <?endif;?>
    <?endif;?>
<?endif;?>
