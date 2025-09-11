<?php

namespace Design2u\Syncms\Services\Flow\Stores;

use Design2u\Syncms\Logger\Logger;
use Design2u\Syncms\Services\Flow\Interfaces\CompareResultInterface;
use Design2u\Syncms\Services\Flow\Interfaces\SettingsInterface;
use Design2u\Syncms\Services\Flow\Interfaces\TransformerInterface;
use Design2u\Syncms\Services\Flow\Interfaces\TransmissionDataInterface;
use Design2u\Syncms\Services\Flow\Traits\HasDirection;
use Design2u\Syncms\Services\Flow\Traits\HasLogger;
use Design2u\Syncms\Services\Flow\Traits\HasSettings;

class StoresTransformer implements TransformerInterface
{
    use HasLogger, HasSettings, HasDirection;

    public function transform(CompareResultInterface $compareResult): TransmissionDataInterface
    {
        /** @var StoreCompareResult $compareResult */
        $listStoresNeedCreate = $compareResult->getListNeedCreateStores();
        $storesDataTransmission = new StoresDataTransmission();
        $arRelationStores = [];
        if ($this->direction == 'toSite') {
            $msStores = $compareResult->getSourceData();
            $siteStores = $compareResult->getSyncedData();
            foreach ($msStores as $externalCode => $arMSStore) {
                if (isset($siteStores[$externalCode])) {
                    $arRelationStores[$arMSStore['uuid']]['ID'] = $siteStores[$externalCode]['ID'];
                    $arRelationStores[$arMSStore['uuid']]['XML_ID'] = $siteStores[$externalCode]['XML_ID'];
                } else {
                    $arRelationStores[$arMSStore['uuid']]['ID'] = 0;
                    $arRelationStores[$arMSStore['uuid']]['XML_ID'] = $externalCode;
                }
            }
        }

        $storesDataTransmission->setRelationTableData($arRelationStores);

        if (!empty($listStoresNeedCreate)) {
            $arFormatStores = [];
            foreach ($listStoresNeedCreate as $arDataCreate) {
                if ($this->direction == 'toSite') {
                    $arAddFields = [
                        'TITLE' => $arDataCreate['name'],
                        'XML_ID' => $arDataCreate['externalCode']
                    ];

                    if ($arDataCreate['address']) {
                        $arAddFields['ADDRESS'] = $arDataCreate['address'];
                    }

                    $arFormatStores[] = $arAddFields;
                }
            }

            $storesDataTransmission->setFormatFieldsToAdd($arFormatStores);
        }

        return $storesDataTransmission;
    }
}