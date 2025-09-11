<?php

namespace Design2u\Syncms\Services\Flow\Orders;

use Design2u\Syncms\Services\Flow\Interfaces\LoaderInterface;
use Design2u\Syncms\Services\Flow\Interfaces\ResultFormatterInterface;
use Design2u\Syncms\Services\Flow\Interfaces\TransmissionDataInterface;
use Design2u\Syncms\Services\Flow\Traits\HasLogger;
use Design2u\Syncms\Services\Flow\Traits\HasSettings;

class ToSiteLoader implements LoaderInterface
{
    use HasLogger, HasSettings;

    public function loadData(TransmissionDataInterface $transmissionData): OrdersETLResult
    {
        // TODO: Implement loadData() method.
    }

    public function setResultFormatter(ResultFormatterInterface $formatter)
    {
        // TODO: Implement setResultFormatter() method.
    }
}