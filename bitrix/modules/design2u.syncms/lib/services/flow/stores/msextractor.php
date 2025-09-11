<?php

namespace Design2u\Syncms\Services\Flow\Stores;

use Design2u\Syncms\Helper;
use Design2u\Syncms\Logger\Logger;
use Design2u\Syncms\MS\Endpoints\Store;
use Design2u\Syncms\Services\Collection;
use Design2u\Syncms\Services\Flow\Interfaces\DataSourceInterface;
use Design2u\Syncms\Services\Flow\Interfaces\ExtractorInterface;
use Design2u\Syncms\Services\Flow\Interfaces\SettingsInterface;
use Design2u\Syncms\Services\Flow\Traits\HasLogger;
use Design2u\Syncms\Services\Flow\Traits\HasSettings;

class MSExtractor implements ExtractorInterface
{
    use HasLogger, HasSettings;

    public function getExtractData(): DataSourceInterface
    {
        $rawListStoresMS = Store::createByDefaultConnection()
            ->jsonGet()
            ->getResponseField('rows');

        $msData = new MSData();

        $formatListStoresMS = Collection::collect($rawListStoresMS)->mapWithKeys(function ($msStore, $key) {
            return [
                $msStore['externalCode'] => [
                    'uuid' => $msStore['id'],
                    'name' => Helper::checkAndCorrectEncoding($msStore['name']),
                    'externalCode' => $msStore['externalCode'],
                    'address' => Helper::checkAndCorrectEncoding($msStore['address'])
                ]
            ];
        })->toArray();

        $msData->setMSData($formatListStoresMS);

        return $msData;
    }

    public function setSourceData(DataSourceInterface $dataSource): ExtractorInterface
    {
        return $this;
    }
}