<?php

namespace Design2u\Syncms\Services\Flow\Orders;

use Design2u\Syncms\Services\Flow\Interfaces\CompareResultInterface;
use Design2u\Syncms\Services\Flow\Interfaces\Loggerable;
use Design2u\Syncms\Services\Flow\Interfaces\TransformerInterface;
use Design2u\Syncms\Services\Flow\Interfaces\TransmissionDataInterface;
use Design2u\Syncms\Services\Flow\Traits\HasLogger;
use Design2u\Syncms\Services\Flow\Traits\HasSettings;

class OrdersTransformer implements TransformerInterface
{
    use HasLogger, HasSettings;

    public function transform(CompareResultInterface $result): TransmissionDataInterface
    {
        print_r('Transform');

        return new OrdersDataTransmission();
    }
}