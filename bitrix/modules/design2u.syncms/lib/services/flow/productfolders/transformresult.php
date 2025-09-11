<?php

namespace Design2u\Syncms\Services\Flow\ProductFolders;

use Design2u\Syncms\Services\Flow\Interfaces\TransmissionDataInterface;

class TransformResult implements TransmissionDataInterface
{
    private array $dataForLoad;

    public function setDataForLoad($dataForLoad)
    {
        $this->dataForLoad = $dataForLoad;

        return $this;
    }

    public function getDataForLoad(): array
    {
        return $this->dataForLoad;
    }
}