<?php

namespace Design2u\Syncms\Services\Flow\Interfaces;

use Design2u\Syncms\Logger\Logger;

interface Loggerable
{
    public function setLogger(Logger $logger);
}