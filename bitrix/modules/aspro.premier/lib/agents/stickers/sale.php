<?php

namespace Aspro\Premier\Agents\Stickers;

use Aspro\Functions\CAsproPremier as SolutionFunctions;
use Bitrix\Main\Config\Option;
use CPremier as Solution;

class Sale extends Base
{
    public static function updateElements(string $siteId, int $lastElementId = 0)
    {
        $stickerCode = Option::get(Solution::moduleID, 'STICKER_SALE', 'STOCK', $siteId);
        $step = Option::get(Solution::moduleID, 'COUNT_GOODS_STEP_SALE', 100, $siteId);
        $catalogIblockId = static::getCatalogIblockId($siteId);
        $salesIblockId = static::getIBlockID('sales', $siteId);
        $valueId = static::getStickerId($siteId, $stickerCode);

        if (!$catalogIblockId || !$salesIblockId || !$valueId) {
            return false;
        }

        $arActiveSales = static::getActiveSales($siteId);

        $arParams = [
            'IBLOCK_LINK_SALE_ID' => $salesIblockId,
            'IBLOCK_ID' => $catalogIblockId,
        ];

        $arValuesUpdate = [];
        $rsItems = \CIBlockElement::GetList(
            ['id' => 'ASC'],
            [
                'IBLOCK_ID' => $catalogIblockId,
                '>ID' => $lastElementId,
                'ACTIVE' => 'Y',
                'ACTIVE_DATE' => 'Y',
            ],
            false,
            ['nTopCount' => $step],
            [
                'ID',
                'PROPERTY_LINK_SALE',
            ]
        );
        while ($arItem = $rsItems->GetNext()) {
            $arItem['DISPLAY_PROPERTIES']['LINK_SALE']['VALUE'] = $arItem['PROPERTY_LINK_SALE_VALUE'];

            $arValues = static::getStickers($catalogIblockId, $arItem['ID']);
            $arLinkedItems = SolutionFunctions::getLinkedItems($arItem, 'LINK_SALE', $arParams);

            if ($arLinkedItems) {
                $arLinkedItems = array_intersect($arLinkedItems, $arActiveSales);
            }

            if ($arLinkedItems) {
                if (static::addSticker($valueId, $arValues)) {
                    $arValuesUpdate[$arItem['ID']] = $arValues;
                }
            } else {
                if (static::deleteSticker($valueId, $arValues)) {
                    $arValuesUpdate[$arItem['ID']] = $arValues;
                }
            }

            $lastElementId = $arItem['ID'];
        }

        static::updateStikers($arValuesUpdate);

        return $lastElementId;
    }

    protected static function getActiveSales(string $siteId): array
    {
        $arSales = [];

        $salesIblockId = static::getIBlockID('sales', $siteId);

        if ($salesIblockId) {
            $dbRes = \CIBlockElement::GetList(
                [],
                [
                    'IBLOCK_ID' => $salesIblockId,
                    'ACTIVE' => 'Y',
                    'ACTIVE_DATE' => 'Y',
                    [
                        'LOGIC' => 'OR',
                        'SECTION_GLOBAL_ACTIVE' => 'Y',
                        'IBLOCK_SECTION_ID' => false,
                    ],
                ],
                false,
                false,
                ['ID']
            );
            while ($arItem = $dbRes->Fetch()) {
                $arSales[] = $arItem['ID'];
            }
        }

        return $arSales;
    }
}
