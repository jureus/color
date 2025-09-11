<?php

namespace Design2u\Syncms\Services\Flow\ProductFolders;

use Design2u\Syncms\Services\Flow\Interfaces\CompareResultInterface;

class CompareResult implements CompareResultInterface
{
    private array $listUpdateActiveSections = [];

    public function setUpdatedSectionActive($idSection, $active)
    {
        $this->listUpdateActiveSections[$idSection] = $active;

        return $this;
    }

    public function getListUpdateActiveSections(): array
    {
        return $this->listUpdateActiveSections;
    }
}