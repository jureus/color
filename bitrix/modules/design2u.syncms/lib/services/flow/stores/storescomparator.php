<?php

namespace Design2u\Syncms\Services\Flow\Stores;

use Design2u\Syncms\Logger\Logger;
use Design2u\Syncms\Services\Flow\Interfaces\CompareETLInterface;
use Design2u\Syncms\Services\Flow\Interfaces\CompareResultInterface;
use Design2u\Syncms\Services\Flow\Interfaces\DataSourceInterface;
use Design2u\Syncms\Services\Flow\Interfaces\SettingsInterface;
use Design2u\Syncms\Services\Flow\Traits\HasLogger;
use Design2u\Syncms\Services\Flow\Traits\HasSettings;

class StoresComparator implements CompareETLInterface
{
    use HasSettings, HasLogger;

    private DataSourceInterface $dataSource;
    /**
     * @var SiteData
     */
    private DataSourceInterface $syncedSource;

    public function setDataSource(DataSourceInterface $dataSource): CompareETLInterface
    {
        $this->dataSource = $dataSource;

        return $this;
    }

    public function setSyncedSource(DataSourceInterface $dataSynced): CompareETLInterface
    {
        $this->syncedSource = $dataSynced;

        return $this;
    }

    public function runCompare(): CompareResultInterface
    {
        /** @var MSData $msStores */
        $msStores = $this->dataSource;
        $siteStores = $this->syncedSource->getSiteData();
        $compareResult = new StoreCompareResult();

        $compareResult->setSourceData($msStores->getMSData());
        $compareResult->setSyncedData($siteStores);

        foreach ($msStores->getMSData() as $xmlIDData => $arMSStore) {
            if (!isset($siteStores[$xmlIDData])) {
                $compareResult->addStoreToCreateSite($arMSStore);
            }
        }

        return $compareResult;
    }
}