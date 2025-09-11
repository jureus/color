<?php

namespace Design2u\Syncms\Services\Flow\Services;

use Bitrix\Catalog\Model\Product;
use Bitrix\Catalog\PriceTable;
use Bitrix\Catalog\ProductTable;
use Bitrix\Iblock\ElementTable;
use Bitrix\Main\Localization\Loc;
use CIBlockElement;
use Design2u\Syncms\Logger\Logger;
use Design2u\Syncms\Services\Flow\Interfaces\ETLResultInterface;
use Design2u\Syncms\Services\Flow\Interfaces\LoaderInterface;
use Design2u\Syncms\Services\Flow\Interfaces\ResultFormatterInterface;
use Design2u\Syncms\Services\Flow\Interfaces\SettingsInterface;
use Design2u\Syncms\Services\Flow\Interfaces\TransmissionDataInterface;
use Design2u\Syncms\Services\Flow\Traits\HasLogger;
use Design2u\Syncms\Services\Flow\Traits\HasSettings;
use Design2u\Syncms\Site\Catalog;

class ToSiteServiceLoader implements LoaderInterface
{
    use HasSettings, HasLogger;

    public function setResultFormatter(ResultFormatterInterface $formatter): array
    {
        return [];
    }

    /**
     * @param ServiceDataTransmission $transmissionData
     * @return ETLResultInterface
     */
    public function loadData(TransmissionDataInterface $transmissionData): ETLResultInterface
    {
        $result = new ServicesLoadResult();
        $arChangeEntityService = $transmissionData->getChangeEntityService();

        $arListResultByOperations = [];

        if (!empty($arChangeEntityService["SITE"])) {
            foreach ($arChangeEntityService["SITE"] as $idOperation => $arFields) {
                if (
                    empty($arFields['primaryKey']) &&
                    ($arFields["entity"] == "iblockelement") &&
                    $arFields["action"] = "CREATE"
                ) {
                    $newIBlockElement = new CIBlockElement();
                    $idNewService = $newIBlockElement->Add($arFields["fields"]);

                    if (!$idNewService) {
                        throw new \Exception(Loc::getMessage("ERROR_ADD_NEW_SERVICE_ELEMENT") . $newIBlockElement->LAST_ERROR);
                    }

                    Product::clearCache();

                    $resultProductAdd = Product::add([
                        "ID" => $idNewService,
                        "TYPE" => ProductTable::TYPE_SERVICE,
                        "AVAILABLE" => "Y"
                    ]);

                    $arErrorsAddProduct = $resultProductAdd->getErrorMessages();
                    if (!empty($arErrorsAddProduct)) {
                        new \Exception(implode("; ", $arErrorsAddProduct));
                    }

                    $arListResultByOperations[$idOperation] = $resultProductAdd->getId();
                } elseif (
                    !empty($arFields['primaryKey']) &&
                    ($arFields["entity"] == "iblockelement") &&
                    $arFields["action"] = "UPDATE"
                ) {
                    $newIBlockElement = new CIBlockElement();
                    $idChangeService = $newIBlockElement->Update($arFields['primaryKey'], $arFields["fields"]);

                    if (!$idChangeService) {
                        throw new \Exception(Loc::getMessage("ERROR_ADD_NEW_SERVICE_ELEMENT") . $newIBlockElement->LAST_ERROR);
                    }
                }
            }

            foreach ($arChangeEntityService["SITE"] as $arFields) {
                if (
                    !empty($arFields['primaryKey']) &&
                    ($arFields["entity"] == "price") &&
                    $arFields["action"] = "CREATE" &&
                    $arListResultByOperations[$arFields['primaryKey']]
                ) {
                    $idService = $arListResultByOperations[$arFields['primaryKey']];

                    (new Catalog())
                        ->setPriceProductByParams(
                            $idService,
                            $arFields['fields']["PRICE_GROUP_ID"],
                            $arFields['fields']["VALUE"]
                        );
                } elseif (
                    !empty($arFields['primaryKey']) &&
                    ($arFields["entity"] == "price") &&
                    $arFields["action"] = "UPDATE"
                ) {
                    (new Catalog())
                        ->setPriceProductByParams(
                            $arFields['primaryKey'],
                            $arFields['fields']["PRICE_GROUP_ID"],
                            $arFields['fields']["VALUE"]
                        );
                }
            }
        }

        return $result;
    }
}