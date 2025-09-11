<?php

namespace Design2u\Syncms\Services\Flow\Stores;

use Design2u\Syncms\Services\Flow\Interfaces\DataSourceInterface;

class SiteData implements DataSourceInterface
{
    private array $siteData;

    public function getSiteData(): array
    {
        return $this->siteData;
    }

    public function setSiteData(array $siteData): self
    {
        $this->siteData = $siteData;

        return $this;
    }
}