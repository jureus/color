<?php

namespace Design2u\Syncms\Services\Flow\ProductFolders;

use Bitrix\Iblock\SectionTable;
use Design2u\Syncms\Logger\Logger;
use Design2u\Syncms\Services\Collection;
use Design2u\Syncms\Services\Flow\Interfaces\DataSourceInterface;
use Design2u\Syncms\Services\Flow\Interfaces\ExtractorInterface;
use Design2u\Syncms\Services\Flow\Interfaces\SettingsInterface;
use Design2u\Syncms\Services\Flow\Traits\HasLogger;
use Design2u\Syncms\Services\Flow\Traits\HasSettings;

class SiteExtractor implements ExtractorInterface
{
    use HasLogger, HasSettings;

    private $dataSource;

    public function getExtractData(): DataSourceInterface
    {
        /** @var Settings $settings */
        $settings = $this->getSettings();

        $siteData = new SiteData();

        /** @var MSData $dataSource */
        $dataSource = $this->dataSource;

        if (!empty($dataSource->getHrefMSProductFolder())) {

        }

        $dbSections = SectionTable::getList([
            "order" => ["SORT" => "ASC"],
            "select" => [
                "NAME",
                "ID",
                "XML_ID",
                "ACTIVE"
            ],
            "filter" => [
                "IBLOCK_ID" => $settings->getIblockID(),
            ]
        ]);

        $allSectionsSite = [];

        while ($siteSection = $dbSections->fetch()) {
            $allSectionsSite[] = $siteSection;
        }

        $siteData->setSections($allSectionsSite);

        return $siteData;
    }

    public function setSourceData(DataSourceInterface $dataSource): ExtractorInterface
    {
        $this->dataSource = $dataSource;

        return $this;
    }
}