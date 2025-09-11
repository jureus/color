<?php

namespace Design2u\Syncms\Services\Flow\Stores;

use Design2u\Syncms\Services\Flow\Interfaces\CompareResultInterface;

class StoreCompareResult implements CompareResultInterface
{
    private array $listNeedCreateStores = [];
    private array $sourceData = [];
    private array $syncedData = [];

    public function addStoreToCreateSite($arStoreMS): self
    {
        $this->listNeedCreateStores[] = $arStoreMS;

        return $this;
    }

    public function getListNeedCreateStores(): array
    {
        return $this->listNeedCreateStores;
    }

    public function setSourceData($sourceData): self
    {
        $this->sourceData = $sourceData;

        return $this;
    }

    public function setSyncedData($syncedData): self
    {
        $this->syncedData = $syncedData;

        return $this;
    }

    public function getSourceData(): array
    {
        return $this->sourceData;
    }

    public function getSyncedData(): array
    {
        return $this->syncedData;
    }
}