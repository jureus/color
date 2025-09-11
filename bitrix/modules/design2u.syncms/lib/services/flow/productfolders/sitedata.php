<?php

namespace Design2u\Syncms\Services\Flow\ProductFolders;

use Design2u\Syncms\Services\Flow\Interfaces\DataSourceInterface;

class SiteData implements DataSourceInterface
{
    private array $listSections = [];

    public function setSections($listSections)
    {
        $this->listSections = $listSections;

        return $this;
    }

    public function getSections()
    {
        return $this->listSections;
    }
}