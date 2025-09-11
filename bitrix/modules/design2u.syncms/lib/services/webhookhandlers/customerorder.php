<?php

namespace Design2u\Syncms\Services\WebhookHandlers;

use Bitrix\Main\Config\Option;
use CSyncOrderToSite;
use Design2u\Syncms\Helper;

class CustomerOrder extends AbstractHandler implements EntityHandler
{
    private bool $isSynchOrders;
    private int $typeSynch;

    public function __construct(string $entity, string $href, string $action)
    {
        parent::__construct($entity, $href, $action);
        $this->isSynchOrders = (bool) Option::get(Helper::MODULE_ID, "aprixit_sync_start_orders");
        $this->typeSynch = (int) Option::get(Helper::MODULE_ID, "aprixit_sync_order_from_ms_sync_type");
    }

    public function process()
    {
        $objSync = new CSyncOrderToSite();
        $order_in_ms = $objSync->getOrderMS($this->href);
        $objSync->getOrderSite();

        if (
            $order_in_ms &&
            $objSync->set_from_prop &&
            Helper::checkOrderFromDate($objSync->created_date)
        ) {
            if (in_array($this->typeSynch, [1, 2])) { // Create and update and only create
                $check_order_kontragent = $objSync->checkAndSyncSiteUser();
                if ($check_order_kontragent) {
                    $objSync->checkProducts();
                    $objSync->getOrderSite();
                    $objSync->setOrder();
                }
            }
            if (in_array($this->typeSynch, [1, 3])) { // Create and update and only update
                $objSync->setStatus();
            }
        }
    }

    public function createHandler(): bool
    {
        if ($this->isSynchOrders) {
            $this->process();
        }

        return true;
    }

    public function updateHandler(): bool
    {
        if ($this->isSynchOrders) {
            $this->process();
        }

        return true;
    }
}