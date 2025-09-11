<?php

namespace Design2u\Syncms\Services\Flow\Services;

use Design2u\Syncms\Configurations\Main;
use Design2u\Syncms\Configurations\Orders;
use Design2u\Syncms\Services\Flow\Interfaces\SettingsInterface;

class Settings implements SettingsInterface
{
    private array $priceRelations;
    private int $siteFolderDefaultUpload;
    private int $iblockCatalogID;
    private array $listExceptionServices;

    public function __construct()
    {
        $ordersConfiguration = new Orders();
        $mainSettings = new Main();
        $this->priceRelations = $ordersConfiguration->getServicePrices([
            "key" => "PRICE_MS_ID",
            "value" => "PRICE_ID"
        ]);
        $this->siteFolderDefaultUpload = $ordersConfiguration->getSiteFolderForDefaultUploadService();
        $this->iblockCatalogID =  $mainSettings->getCatalogID();
        $this->listExceptionServices = $ordersConfiguration->getExtCodesAllDeliveryServices();
    }

    public function getPriceRelations(): array
    {
        return $this->priceRelations;
    }

    public function getSiteFolderDefaultUpload(): int
    {
        return $this->siteFolderDefaultUpload;
    }

    public function getIblockCatalogID(): int
    {
        return $this->iblockCatalogID;
    }

    public function getListExceptionServices(): array
    {
        return $this->listExceptionServices;
    }
}