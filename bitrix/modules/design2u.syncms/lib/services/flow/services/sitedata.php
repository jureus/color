<?php

namespace Design2u\Syncms\Services\Flow\Services;

use Design2u\Syncms\Services\Flow\Interfaces\DataSourceInterface;

class SiteData implements DataSourceInterface
{
    private array $siteData;

    public function __construct()
    {
        $this->siteData = [];
    }

    public function setSiteData(array $siteDataStore): self
    {
        $this->siteData = $siteDataStore;

        return $this;
    }

    public function getSiteData(): array
    {
        return $this->siteData;
    }
}