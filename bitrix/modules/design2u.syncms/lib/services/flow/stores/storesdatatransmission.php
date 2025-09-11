<?php

namespace Design2u\Syncms\Services\Flow\Stores;

use Design2u\Syncms\Services\Flow\Interfaces\TransmissionDataInterface;

class StoresDataTransmission implements TransmissionDataInterface
{
    private array $arFieldsToAdd = [];
    private array $relationTableData;

    public function setFormatFieldsToAdd(array $arFields)
    {
        $this->arFieldsToAdd = $arFields;
    }

    public function getFieldsToAdd(): array
    {
        return $this->arFieldsToAdd;
    }

    public function setRelationTableData(array $arRelationData): self
    {
        $this->relationTableData = $arRelationData;

        return $this;
    }

    public function getRelationTableData(): array
    {
        return $this->relationTableData;
    }
}