<?php

namespace Design2u\Syncms\Services\Flow\Stores;

use Design2u\Syncms\Services\Flow\Interfaces\DataSourceInterface;

class MSData implements DataSourceInterface
{
    private array $msData;

    public function setMSData($msDataStore): self
    {
        $this->msData = $msDataStore;

        return $this;
    }

    public function getMSData(): array
    {
        return $this->msData;
    }
}