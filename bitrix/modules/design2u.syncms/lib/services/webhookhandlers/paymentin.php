<?php

namespace Design2u\Syncms\Services\WebhookHandlers;

use Bitrix\Main\Config\Option;
use CSyncPaymentToSite;
use Design2u\Syncms\Helper;

class PaymentIn extends AbstractHandler implements EntityHandler
{
    private int $typeSyncPaymentDocs;
    private int $typeSynch;
    private bool $isSynchOrders;

    public function __construct(string $entity, string $href, string $action)
    {
        parent::__construct($entity, $href, $action);
        $this->typeSyncPaymentDocs = (int)Option::get(Helper::MODULE_ID, "aprixit_sync_pay_to_site");
        $this->typeSynch = (int)Option::get(Helper::MODULE_ID, "aprixit_sync_order_from_ms_sync_type");
        $this->isSynchOrders = (bool) Option::get(Helper::MODULE_ID, "aprixit_sync_start_orders");
    }

    public function process()
    {
        if ($this->typeSyncPaymentDocs && in_array($this->typeSynch, [1, 2])) {
            $objSyncPay = new CSyncPaymentToSite($this->href);
            if ($objSyncPay->set_from_prop && Helper::checkOrderFromDate($objSyncPay->created_date)) {
                if ($objSyncPay->DeleteAction()) {
                    $objSyncPay->deletePaymentInSite();
                } else {
                    $objSyncPay->setPaymentToSite();
                }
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