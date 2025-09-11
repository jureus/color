<?php

namespace Design2u\Syncms\Services\Flow\Services;

use Design2u\Syncms\Services\Flow\Interfaces\ETLResultInterface;

class ServicesLoadResult implements ETLResultInterface
{
    public function getResult(): array
    {
        return [];
    }
}