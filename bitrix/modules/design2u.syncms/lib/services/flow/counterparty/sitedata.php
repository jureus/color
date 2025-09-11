<?php

namespace Design2u\Syncms\Services\Flow\Counterparty;

use Design2u\Syncms\Services\Flow\Interfaces\DataSourceInterface;

class SiteData implements DataSourceInterface
{
    private array $arUserFullData = [];
    private array $arRelationFields = [];
    private string $phoneOrder = "";

    public function setRelationFields($arRelationFields):self
    {
        $this->arRelationFields = $arRelationFields;

        return $this;
    }

    public function setSiteUserFullData($arUserFullData): self
    {
        $this->arUserFullData = $arUserFullData;

        return $this;
    }

    public function getArUserFullData(): array
    {
        return $this->arUserFullData;
    }

    public function getArRelationFields(): array
    {
        return $this->arRelationFields;
    }

    public function setPhoneOrder($phoneOrder): self
    {
        $this->phoneOrder = $phoneOrder;

        return $this;
    }

    public function getPhoneOrder(): string
    {
        return $this->phoneOrder;
    }
}