<?php

namespace Design2u\Syncms\Services\Flow\Counterparty;

use Design2u\Syncms\Services\Flow\Interfaces\DataSourceInterface;

class MSData implements DataSourceInterface
{
    private array $arMSData = [];
    private array $arRawMSData = [];

    public function setMSData($arMSData): self
    {
        $this->arMSData = $arMSData;

        return $this;
    }

    public function getMSData()
    {
        return $this->arMSData;
    }

    public function setRawMSData($arRawMSData): self
    {
        $this->arRawMSData = $arRawMSData;

        return $this;
    }

    public function getRawMSData(): array
    {
        return $this->arRawMSData;
    }
}