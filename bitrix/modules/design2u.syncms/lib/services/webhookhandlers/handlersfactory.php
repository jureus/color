<?php

namespace Design2u\Syncms\Services\WebhookHandlers;

class HandlersFactory
{
    public static function getHandler(string $entity, string $href, string $action): EntityHandler
    {
        switch ($entity) {
            case "product":
                return new Product($entity, $href, $action);
            case "bundle":
                return new Bundle($entity, $href, $action);
            case "customerorder":
                return new CustomerOrder($entity, $href, $action);
            case "demand":
                return new Demand($entity, $href, $action);
            case "paymentin":
                return new PaymentIn($entity, $href, $action);
            case "cashin":
                return new CashIn($entity, $href, $action);
            case "productfolder":
                return new ProductFolder($entity, $href, $action);
            case "service":
                return new Service($entity, $href, $action);
            default:
                return new CommonHandlerForStocks($entity, $href, $action);
        }
    }
}