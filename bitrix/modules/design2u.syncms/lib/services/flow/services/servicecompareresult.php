<?php

namespace Design2u\Syncms\Services\Flow\Services;

use Design2u\Syncms\Services\Flow\Interfaces\CompareResultInterface;

class ServiceCompareResult implements CompareResultInterface
{
    private string $toDirection = "";
    private array $arCreateSyncedData;
    private array $arUpdateSyncedData;

    public function setDirection(string $toDirection)
    {
        $this->toDirection = $toDirection;
    }

    public function getDirection(): string
    {
        return $this->toDirection;
    }

    public function setCreateSyncedData(array $arCreateSyncedData): self
    {
        $this->arCreateSyncedData = $arCreateSyncedData;

        return $this;
    }

    public function getCreateSyncedData(): array
    {
        return $this->arCreateSyncedData;
    }

    public function setUpdateSyncedData(array $arUpdateSyncedData): self
    {
        $this->arUpdateSyncedData = $arUpdateSyncedData;

        return $this;
    }

    public function getUpdateSyncedData(): array
    {
        return $this->arUpdateSyncedData;
    }
}