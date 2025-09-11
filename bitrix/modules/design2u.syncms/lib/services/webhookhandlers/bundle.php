<?php

namespace Design2u\Syncms\Services\WebhookHandlers;

use Design2u\Syncms\Exceptions\SkipProcessException;

class Bundle extends AbstractHandler implements EntityHandler
{
    public function process(): bool
    {
        if (!$this->catalogSettings->getIsSyncGeneralCatalog()) {
            throw (new SkipProcessException())->setReason('Catalog synchronization is disabled.');
        }

        $product_external = \CAprixitHelp::httpGet($this->href);
        if (!empty($product_external['externalCode'])) {
            $product_external = [$product_external['externalCode']];
            $complect = new \CSyncComplect($product_external, false, '_BY_WEBHOOK');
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