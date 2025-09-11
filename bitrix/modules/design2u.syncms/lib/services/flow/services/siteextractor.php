<?php

namespace Design2u\Syncms\Services\Flow\Services;

use Bitrix\Catalog\Model\Product;
use Bitrix\Catalog\PriceTable;
use Bitrix\Iblock\SectionTable;
use Design2u\Syncms\Services\Collection;
use Design2u\Syncms\Services\Flow\Interfaces\DataSourceInterface;
use Design2u\Syncms\Services\Flow\Interfaces\ExtractorInterface;
use Design2u\Syncms\Services\Flow\Traits\HasBaseSourceDataTransfer;
use Design2u\Syncms\Services\Flow\Traits\HasLogger;
use Design2u\Syncms\Services\Flow\Traits\HasSettings;

class SiteExtractor implements ExtractorInterface
{
    use HasLogger, HasSettings, HasBaseSourceDataTransfer;

    public function getExtractData(): DataSourceInterface
    {
        $arReturnSiteData = new SiteData();
        $listMSServices = $this->dataSource->getMSData();

        $arServiceDataSite = [];
        if (!empty($listMSServices)) {
            $arExtCodeServices = Collection::collect($listMSServices)
                ->map(fn ($arMsService) => $arMsService['externalCode'])
                ->toArray();
            $arPriceFields = [
                "PRICE_ID",
                "CURRENCY",
                "PRICE_VALUE",
                "GROUP_PRICE_ID",
                "PRICE_QUANTITY_FROM",
                "PRICE_QUANTITY_TO",
            ];

            $dbFoundServices = Product::getList(
                [
                    'filter' => [
                        'EXTERNAL_CODE' => $arExtCodeServices
                    ],
                    'select' => [
                        "ID",
                        "PRICE_ID" => "PRICE.ID",
                        "CURRENCY" => "PRICE.CURRENCY",
                        "PRICE_VALUE" => "PRICE.PRICE",
                        "GROUP_PRICE_ID" => "PRICE.CATALOG_GROUP_ID",
                        "PRICE_QUANTITY_FROM" => "PRICE.QUANTITY_FROM",
                        "PRICE_QUANTITY_TO" => "PRICE.QUANTITY_TO",
                        'EXTERNAL_CODE' => 'IBLOCK_ELEMENT.XML_ID',
                        "ID_ELEMENT" => 'IBLOCK_ELEMENT.ID',
                        "SECTION_ID" => 'IBLOCK_ELEMENT.IBLOCK_SECTION_ID',

                        "ACTIVE_ELEMENT" => 'IBLOCK_ELEMENT.ACTIVE',
                        "NAME_ELEMENT" => 'IBLOCK_ELEMENT.NAME',
                        "DETAIL_TEXT" => 'IBLOCK_ELEMENT.DETAIL_TEXT',
                        "ELEMENT_CODE" => 'IBLOCK_ELEMENT.CODE',

                        "SECTION_NAME" => "SECTION.NAME",
                        "SECTION_ACTIVE" => "SECTION.ACTIVE",
                    ],
                    'runtime' => [
                        'PRICE' => [
                            'data_type' => PriceTable::class,
                            'reference' => [
                                '=this.ID' => 'ref.PRODUCT_ID',
                            ]
                        ],
                        "SECTION" => [
                            'data_type' => SectionTable::class,
                            'reference' => [
                                '=this.SECTION_ID' => 'ref.ID',
                            ]
                        ]
                    ]
                ]
            );

            while ($arService = $dbFoundServices->fetch()) {
                $arCommonFields = Collection::collect($arService)->filter(fn ($value, $key) => !in_array($key, $arPriceFields))->toArray();
                $arServiceDataSite[$arService["EXTERNAL_CODE"]]['ELEMENT'] = $arCommonFields;

                if (!empty($arService["GROUP_PRICE_ID"])) {
                    $arPricesFields = Collection::collect($arService)->filter(fn ($value, $key) => in_array($key, $arPriceFields))->toArray();
                    $arServiceDataSite[$arService["EXTERNAL_CODE"]]["PRICES"][$arService["GROUP_PRICE_ID"]] = $arPricesFields;
                }
            }
        }

        $arReturnSiteData->setSiteData($arServiceDataSite);

        return $arReturnSiteData;
    }
}