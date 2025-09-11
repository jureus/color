<?php

namespace Design2u\Syncms\MS;

use Design2u\Syncms\MS\Endpoints\Bundle;
use Design2u\Syncms\MS\Endpoints\CashIn;
use Design2u\Syncms\MS\Endpoints\CustomerOrder;
use Design2u\Syncms\MS\Endpoints\Demand;
use Design2u\Syncms\MS\Endpoints\Enter;
use Design2u\Syncms\MS\Endpoints\Loss;
use Design2u\Syncms\MS\Endpoints\Move;
use Design2u\Syncms\MS\Endpoints\PaymentIn;
use Design2u\Syncms\MS\Endpoints\Processing;
use Design2u\Syncms\MS\Endpoints\ProcessingOrder;
use Design2u\Syncms\MS\Endpoints\Product;
use Design2u\Syncms\MS\Endpoints\ProductFolder;
use Design2u\Syncms\MS\Endpoints\PurchaseOrder;
use Design2u\Syncms\MS\Endpoints\PurchaseReturn;
use Design2u\Syncms\MS\Endpoints\RetailDemand;
use Design2u\Syncms\MS\Endpoints\RetailSalesReturn;
use Design2u\Syncms\MS\Endpoints\SalesReturn;
use Design2u\Syncms\MS\Endpoints\Supply;
use Design2u\Syncms\MS\Endpoints\Variant;

class EntityFactory
{
    public static function getEntity($codeEntity): string
    {
        switch ($codeEntity) {
            case CustomerOrder::CODE_ENTITY:
                return CustomerOrder::class;
            case Enter::CODE_ENTITY:
                return Enter::class;
            case Supply::CODE_ENTITY:
                return Supply::class;
            case PurchaseReturn::CODE_ENTITY:
                return PurchaseReturn::class;
            case SalesReturn::CODE_ENTITY:
                return SalesReturn::class;
            case Loss::CODE_ENTITY:
                return Loss::class;
            case PurchaseOrder::CODE_ENTITY:
                return PurchaseOrder::class;
            case Demand::CODE_ENTITY:
                return Demand::class;
            case RetailDemand::CODE_ENTITY:
                return RetailDemand::class;
            case RetailSalesReturn::CODE_ENTITY:
                return RetailSalesReturn::class;
            case Move::CODE_ENTITY:
                return Move::class;
            case ProcessingOrder::CODE_ENTITY:
                return ProcessingOrder::class;
            case Processing::CODE_ENTITY:
                return Processing::class;
            case Bundle::CODE_ENTITY:
                return Bundle::class;
            case Product::CODE_ENTITY:
                return Product::class;
            case ProductFolder::CODE_ENTITY:
                return ProductFolder::class;
            case CashIn::CODE_ENTITY:
                return CashIn::class;
            case PaymentIn::CODE_ENTITY:
                return PaymentIn::class;
            case Variant::CODE_ENTITY;
                return Variant::class;
        }

        throw new \Exception('Class entity by code: ' . $codeEntity . ' not found');
    }
}