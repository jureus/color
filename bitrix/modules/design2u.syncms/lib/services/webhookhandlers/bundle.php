<?php

namespace Design2u\Syncms\Services\WebhookHandlers;

use Design2u\Syncms\Exceptions\SkipProcessException;
use Design2u\Syncms\MS\Endpoints\Bundle as MSBundle;

class Bundle extends AbstractHandler implements EntityHandler
{
    public function process(): bool
    {
        if (!$this->catalogSettings->getIsSyncGeneralCatalog()) {
            throw (new SkipProcessException())->setReason('Catalog synchronization is disabled.');
        }

        $arMSBundle = MSBundle::createByDefaultConnection()
            ->setFullPath($this->href)
            ->jsonGet()
            ->getResponse();

        if (!empty($arMSBundle['externalCode'])) {
            $complect = new \CSyncComplect([$arMSBundle['externalCode']], false, '_BY_WEBHOOK');
            $complect->GetComplectsMS();
            $complect->SetProductsToSite('product');
            $complect->SetProductsToSite('bundle');
            $complect->StartSynktoSite();
        }

        return true;
    }

    public function createHandler(): bool
    {
        return $this->process();
    }

    public function updateHandler(): bool
    {
        return $this->process();
    }
}