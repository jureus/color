<?php

namespace Design2u\Syncms\Logger;

use Bitrix\Main\DB\Exception;

class LoggerFactory
{
    public static function createFromEntity(string $entity, string $rootDir): Logger
    {
        if (!$entity) {
            throw new Exception('Error log entity');
        }

        switch ($entity) {
            case "service":
            case "services":
            case "product":
            case "products":
                return new ProductLogger($rootDir);
            case "demand":
            case "paymentin":
            case "customerorder":
            case "counterparty":
            case "orders":
                return new OrderLogger($rootDir);
            case "productfolder":
            case "sections":
                return new SectionLogger($rootDir);
            case "bundles":
            case "bundle":
                return new BundleLogger($rootDir);
            case "variants":
                return new VariantLogger($rootDir);
            case "discounts":
                return new DiscountLogger($rootDir);
            case "images":
                return new ImageLogger($rootDir);
            case "cashin":
            case "enter":
            case "supply":
            case "purchasereturn":
            case "salesreturn":
            case "loss":
            case "purchaseorder":
            case "retaildemand":
            case "retailsalesreturn":
            case "move":
            case "processingorder":
            case "processing":
            case "quantity":
                return new QuantityLogger($rootDir);
            default:
                return new SettingLogger($rootDir);
        }
    }
}