<?php

namespace Design2u\Syncms\Services\Flow\ProductFolders;

use Design2u\Syncms\Services\Collection;
use Design2u\Syncms\Services\Flow\Interfaces\CompareETLInterface;
use Design2u\Syncms\Services\Flow\Interfaces\CompareResultInterface;
use Design2u\Syncms\Services\Flow\Interfaces\DataSourceInterface;
use Design2u\Syncms\Services\Flow\Traits\HasLogger;
use Design2u\Syncms\Services\Flow\Traits\HasSettings;

class Comparator implements CompareETLInterface
{
    use HasLogger, HasSettings;

    private $dataSource;
    private $dataSynced;

    public function setDataSource(DataSourceInterface $dataSource): CompareETLInterface
    {
        $this->dataSource = $dataSource;

        return $this;
    }

    public function setSyncedSource(DataSourceInterface $dataSynced): CompareETLInterface
    {
        $this->dataSynced = $dataSynced;

        return $this;
    }

    public function runCompare(): CompareResultInterface
    {
        $compareResult = new CompareResult();

        /** @var MSData $dataSource */
        $dataSource = $this->dataSource;
        $listMSSections = $dataSource->getListSections();

        $formatListMSSections = Collection::collect($listMSSections)->mapWithKeys(function ($msSection) {
            return [
                $msSection['externalCode'] => $msSection['id']
            ];
        })->toArray();

        /** @var SiteData $dataSynced */
        $dataSynced = $this->dataSynced;

        foreach ($dataSynced->getSections() as $arSiteSection) {
            if (isset($formatListMSSections[$arSiteSection['XML_ID']])) {
                if ($arSiteSection['ACTIVE'] != "Y") {
                    $compareResult
                        ->setUpdatedSectionActive($arSiteSection['ID'], "Y");
                }
            } else {
                if ($arSiteSection['ACTIVE'] != "N") {
                    $compareResult
                        ->setUpdatedSectionActive($arSiteSection['ID'], "N");
                }
            }
        }

        return $compareResult;
    }
}