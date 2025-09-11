<?php

namespace Design2u\Syncms\Services\WebhookHandlers;

trait ProcessStocks
{
    public function processStocksForDocument(): void
    {
        (new \CSyncProducts([], false))->GetAssortmentByEnter($this->href);
    }
}