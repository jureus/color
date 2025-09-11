<?php

namespace Design2u\Syncms\Services\Flow\Traits;

use Design2u\Syncms\Services\Flow\Interfaces\DataSourceInterface;
use Design2u\Syncms\Services\Flow\Interfaces\ExtractorInterface;
use Design2u\Syncms\Services\Flow\Services\SiteData;

trait HasBaseSourceDataTransfer
{
    private DataSourceInterface $dataSource;

    public function setSourceData(DataSourceInterface $dataSource): ExtractorInterface
    {
       $this->dataSource = $dataSource;

        return $this;
    }
}