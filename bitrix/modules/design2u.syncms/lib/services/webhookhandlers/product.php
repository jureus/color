<?php

namespace Design2u\Syncms\Services\WebhookHandlers;

use Design2u\Syncms\Exceptions\SkipProcessException;
use Design2u\Syncms\MS\Endpoints\Product as ProductMSClient;

class Product extends AbstractHandler implements EntityHandler
{
    public function process(): bool
    {
        if (!$this->catalogSettings->getIsSyncGeneralCatalog()) {
            throw (new SkipProcessException())->setReason('Catalog synchronization is disabled.');
        }

        $productExtCode = ProductMSClient::createByDefaultConnection()
            ->setFullPath($this->href)
            ->jsonGet()
            ->getResponseField('externalCode');

        if ($productExtCode) {
            $workMS = new \CSyncProducts(
                [$productExtCode],
                false
            );
            $workMS->getProductsMS();
            $workMS->getProductsSite();
            $workMS->getModificationsMS();
            $workMS->startSynk();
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