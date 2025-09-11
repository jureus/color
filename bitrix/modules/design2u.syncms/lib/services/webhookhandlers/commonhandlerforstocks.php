<?php

namespace Design2u\Syncms\Services\WebhookHandlers;

use AprixitSyncProps;
use Design2u\Syncms\Exceptions\SkipProcessException;

class CommonHandlerForStocks extends AbstractHandler implements EntityHandler
{
    use ProcessStocks;

    public function createHandler(): bool
    {
        if (!$this->catalogSettings->getIsSyncGeneralCatalog()) {
            throw (new SkipProcessException())->setReason('Catalog synchronization is disabled.');
        }

        if (AprixitSyncProps::GetQuantFormat() != '00') {
            $this->processStocksForDocument();
        }

        return true;
    }

    public function updateHandler(): bool
    {
        if (!$this->catalogSettings->getIsSyncGeneralCatalog()) {
            throw (new SkipProcessException())->setReason('Catalog synchronization is disabled.');
        }

        if (AprixitSyncProps::GetQuantFormat() != '00') {
            $this->processStocksForDocument();
        }

        return true;
    }
}