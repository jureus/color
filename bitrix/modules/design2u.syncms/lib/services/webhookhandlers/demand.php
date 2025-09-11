<?php

namespace Design2u\Syncms\Services\WebhookHandlers;

use AprixitSyncProps;
use Bitrix\Main\Config\Option;
use CSyncDemandToSite;
use Design2u\Syncms\Helper;

class Demand extends AbstractHandler implements EntityHandler
{
    use ProcessStocks;

    private int $typeSynch;
    private bool $isSynchOrders;
    private int $typeSyncDemandDocs;

    public function __construct(string $entity, string $href, string $action)
    {
        parent::__construct($entity, $href, $action);

        $this->typeSyncDemandDocs = (int)Option::get(Helper::MODULE_ID, "aprixit_sync_demand_to_site");
        $this->typeSynch = (int)Option::get(Helper::MODULE_ID, "aprixit_sync_order_from_ms_sync_type");
        $this->isSynchOrders = (bool) Option::get(Helper::MODULE_ID, "aprixit_sync_start_orders");
    }

    public function processDoc()
    {
        $objSyncPay = new CSyncDemandToSite($this->href);
        if ($objSyncPay->set_from_prop && Helper::checkOrderFromDate($objSyncPay->created_date)) {
            if ($objSyncPay->DeleteAction()) {
                $objSyncPay->deleteDemandInSite();
            } else {
                $objSyncPay->setDemandToSite();
            }
        }
    }

    public function createHandler(): bool
    {
        if ($this->isSynchOrders && $this->typeSyncDemandDocs && in_array($this->typeSynch, [1, 2])) {
            $this->processDoc();
        }

        if (AprixitSyncProps::GetQuantFormat() != '00') {
            $this->processStocksForDocument();
        }

        return true;
    }

    public function updateHandler(): bool
    {
        if ($this->isSynchOrders && $this->typeSyncDemandDocs && in_array($this->typeSynch, [1, 2])) {
            $this->processDoc();
        }

        if (AprixitSyncProps::GetQuantFormat() != '00') {
            $this->processStocksForDocument();
        }

        return true;
    }
}