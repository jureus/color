<?php

namespace Design2u\Syncms\Services\Flow\Stores;

use Design2u\Syncms\Services\Collection;
use Design2u\Syncms\Services\Flow\Interfaces\ETLResultInterface;
use Design2u\Syncms\Services\Flow\Interfaces\LoaderInterface;
use Design2u\Syncms\Services\Flow\Interfaces\ResultFormatterInterface;
use Design2u\Syncms\Services\Flow\Interfaces\TransmissionDataInterface;
use Design2u\Syncms\Services\Flow\Traits\HasLogger;
use Design2u\Syncms\Services\Flow\Traits\HasSettings;

class ToSiteLoader implements LoaderInterface
{
    use HasSettings, HasLogger;

    public function setResultFormatter(ResultFormatterInterface $formatter)
    {
        return false;
    }

    public function loadData(TransmissionDataInterface $transmissionData): ETLResultInterface
    {
        global $APPLICATION;
        /** @var StoresDataTransmission $transmissionData */
        $storesRelation = $transmissionData->getRelationTableData();

        $loadResult = new StoresLoadResult();
        $loadResult->setResult($storesRelation);

        if (!empty($transmissionData->getFieldsToAdd())) {
            foreach ($transmissionData->getFieldsToAdd() as $formatFields) {
                $idNewStore = \CCatalogStore::Add($formatFields);
                if (!$idNewStore) {
                    $errorLine = $APPLICATION->LAST_ERROR;
                } else {
                    $storesRelation = Collection::collect($storesRelation)->map(function ($item, $uuid) use ($idNewStore, $formatFields) {
                        if ($item['XML_ID'] == $formatFields['XML_ID']) {
                            $item['ID'] = $idNewStore;
                        }

                        return $item;
                    })->toArray();
                }
            }

            $loadResult->setResult($storesRelation);
        }

        return $loadResult;
    }
}