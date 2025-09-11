<?php

namespace Design2u\Syncms\Services\Flow\Stores;

use Bitrix\Catalog\StoreTable;
use Design2u\Syncms\Logger\Logger;
use Design2u\Syncms\Services\Flow\Interfaces\DataSourceInterface;
use Design2u\Syncms\Services\Flow\Interfaces\ExtractorInterface;
use Design2u\Syncms\Services\Flow\Interfaces\SettingsInterface;
use Design2u\Syncms\Services\Flow\Traits\HasLogger;
use Design2u\Syncms\Services\Flow\Traits\HasSettings;

class SiteExtractor implements ExtractorInterface
{
    use HasSettings, HasLogger;

    private DataSourceInterface $dataSource;

    public function getExtractData(): DataSourceInterface
    {
        $siteData = new SiteData();

        /** @var MSData $msData */
        $msData = $this->dataSource;

        $dbStore = StoreTable::getList([
            'filter' => [
                'XML_ID' => array_keys($msData->getMSData())
            ]
        ]);
        $listSiteStores = [];
        while ($rs = $dbStore->fetch()) {
            $listSiteStores[$rs['XML_ID']] = $rs;
        }

        $siteData->setSiteData($listSiteStores);

        return $siteData;
    }

    public function setSourceData(DataSourceInterface $dataSource): ExtractorInterface
    {
        $this->dataSource = $dataSource;

        return $this;
    }
}