<?php

namespace Design2u\Syncms\Services\Flow\Services;

use Design2u\Syncms\Helper;
use Design2u\Syncms\Services\Collection;
use Design2u\Syncms\Services\Flow\Interfaces\CompareResultInterface;
use Design2u\Syncms\Services\Flow\Interfaces\TransformerInterface;
use Design2u\Syncms\Services\Flow\Interfaces\TransmissionDataInterface;
use Design2u\Syncms\Services\Flow\Traits\HasLogger;
use Design2u\Syncms\Services\Flow\Traits\HasSettings;

class ServiceTransformer implements TransformerInterface
{
    use HasLogger, HasSettings;

    /**
     * @param ServiceCompareResult $compareResult
     * @return TransmissionDataInterface
     */
    public function transform(CompareResultInterface $compareResult): TransmissionDataInterface
    {
        $transformResult = new ServiceDataTransmission();
        /** @var Settings $arSettings */
        $arSettings = $this->getSettings();

        $idSiteFolderToUpload = $arSettings->getSiteFolderDefaultUpload();
        $arPriceRelations = $arSettings->getPriceRelations();

        if (!empty($compareResult->getCreateSyncedData())) {
            foreach ($compareResult->getCreateSyncedData() as $arMSService) {
                $idOperation = $transformResult
                    ->setChangeSiteCreatePayload([
                        "NAME" => $arMSService["name"],
                        "CODE" => Helper::transliterate($arMSService["name"]),
                        "IBLOCK_ID" => $arSettings->getIblockCatalogID(),
                        "ACTIVE" => "Y",
                        "XML_ID" => $arMSService["externalCode"],
                        "IBLOCK_SECTION_ID" => $idSiteFolderToUpload,
                        "DETAIL_TEXT" => $arMSService["description"]
                    ]);

                if (!empty($arMSService['salePrices'])) {
                    foreach ($arMSService['salePrices'] as $arMSPrice) {
                        if (isset($arPriceRelations[$arMSPrice["priceType"]["id"]])) {
                            $transformResult
                                ->setChangeSiteCreatePayload([
                                    "PRICE_GROUP_ID" => $arPriceRelations[$arMSPrice["priceType"]["id"]],
                                    "VALUE" => $arMSPrice["value"] / 100
                                ], $idOperation, "price");
                        }
                    }
                }
            }
        }

        if (!empty($compareResult->getUpdateSyncedData())) {
            foreach ($compareResult->getUpdateSyncedData() as $arCompareUpdateData) {
                $arIBlockChanges = Collection::collect($arCompareUpdateData)
                    ->filter(fn($arField, $code) => !in_array($code, ["ID", "PRICES"]))
                    ->toArray();

                if (!empty($arIBlockChanges)) {
                    $transformResult->setChangeSiteUpdatePayload($arIBlockChanges, $arCompareUpdateData["ID"]);
                }

                if (!empty($arCompareUpdateData["PRICES"])) {
                    foreach ($arCompareUpdateData["PRICES"] as $idSitePrice => $priceValue) {
                        $transformResult
                            ->setChangeSiteUpdatePayload([
                                "PRICE_GROUP_ID" => $idSitePrice,
                                "VALUE" => $priceValue / 100
                            ], $arCompareUpdateData["ID"], "price");
                    }
                }
            }
        }

        return $transformResult;
    }
}