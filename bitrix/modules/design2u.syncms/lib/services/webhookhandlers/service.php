<?php

namespace Design2u\Syncms\Services\WebhookHandlers;

use Design2u\Syncms\Configurations\Orders as OrdersConfiguration;
use Design2u\Syncms\Services\Flow\Facades\Synchronization;

class Service extends AbstractHandler implements EntityHandler
{
    private bool $isSyncServices;

    public function __construct(string $entity, string $href, string $action)
    {
        parent::__construct($entity, $href, $action);
        $ordersConfiguration = new OrdersConfiguration();
        $this->isSyncServices = $ordersConfiguration->isServicesUpload();
    }

    public function process()
    {
        Synchronization::setLogger($this->logger);
        Synchronization::serviceToSiteByHref($this->href);
    }

    public function createHandler(): bool
    {
        if ($this->isSyncServices) {
            $this->process();
        }

        return true;
    }

    public function updateHandler(): bool
    {
        if ($this->isSyncServices) {
            $this->process();
        }

        return true;
    }
}