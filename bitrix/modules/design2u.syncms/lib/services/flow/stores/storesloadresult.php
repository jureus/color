<?php

namespace Design2u\Syncms\Services\Flow\Stores;

use Design2u\Syncms\Services\Flow\Interfaces\ETLResultInterface;

class StoresLoadResult implements ETLResultInterface
{
    private array $result = [];

    public function getResult(): array
    {
        return $this->result;
    }

    public function setResult(array $result): self
    {
        $this->result = $result;

        return $this;
    }
}