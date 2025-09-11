<?php

namespace Design2u\Syncms\Services\Flow\Traits;

use Design2u\Syncms\Logger\Logger;

trait HasLogger
{
    private Logger $logger;

    public function setLogger(Logger $logger): self
    {
        $this->logger = $logger;

        return $this;
    }

    public function getLogger(): Logger
    {
        return $this->logger;
    }
}