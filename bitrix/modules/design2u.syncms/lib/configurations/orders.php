<?php

namespace Design2u\Syncms\Configurations;

use Design2u\Syncms\DB\ORM\OrderStatusMappingTable;
use Design2u\Syncms\DB\ORM\OrderSyncStatusesTable;
use Design2u\Syncms\Helper;
use Design2u\Syncms\Services\Collection;

class Orders extends AbstractConfiguration
{
    public function getDeliveryRelations(): array
    {
        return $this->getJsonSetting('deliveryRelations');
    }

    public function getExtCodesAllDeliveryServices(): array
    {
        $arRelationDeliveries = $this->getDeliveryRelations();

        if (!empty($arRelationDeliveries)) {
            $listExtCodes = Collection::collect($arRelationDeliveries)
                ->map(fn ($relationDelivery) => $relationDelivery['msValue'])
                ->toArray();

            return array_merge([Helper::CODE_DEFAULT_DELIVERY], $listExtCodes);
        }

        return [
            Helper::CODE_DEFAULT_DELIVERY
        ];
    }

    public function setDeliveryRelations(array $arRelations): self
    {
        $this->setJsonSetting('deliveryRelations', $arRelations);

        return $this;
    }

    public function getListAllowedStatuses(): array
    {
        $arResult = [];
        $dbStatuses = OrderSyncStatusesTable::getList([
            "order" => [
                "CODE"
            ]
        ]);
        while ($arStatus = $dbStatuses->fetch()) {
            $arResult[] = $arStatus["CODE"];
        }

        return $arResult;
    }

    public function setListAllowedStatuses(array $listNewStatuses): self
    {
        $listCurrentStatuses = $this->getListAllowedStatuses();
        $deletableStatuses = array_diff($listCurrentStatuses, $listNewStatuses);
        $newStatuses = array_diff($listNewStatuses, $listCurrentStatuses);

        if (!empty($deletableStatuses)) {
            foreach ($deletableStatuses as $codeStatus) {
                OrderSyncStatusesTable::delete($codeStatus);
            }
        }

        if (!empty($newStatuses)) {
            foreach ($newStatuses as $codeStatus) {
                OrderSyncStatusesTable::add([
                    "CODE" => $codeStatus
                ]);
            }
        }

        return $this;
    }

    public function getOrderStatusMapping(): array
    {
        $arResult = [];
        $dbOrderStatus = OrderStatusMappingTable::getList();

        while ($arMapping = $dbOrderStatus->fetch()) {
            if (!empty($arMapping['STATUS_SITE']) && !empty($arMapping['STATUS_MS_ID'])) {
                $arResult[$arMapping['STATUS_SITE']] = $arMapping['STATUS_MS_ID'];
            }
        }

        return $arResult;
    }

    public function setOrderStatusMapping(): self
    {
        return $this;
    }

    public function getSiteFolderForDefaultUploadService(): int
    {
        return $this->getIntSetting('serviceDefaultUploadSiteFolder');
    }

    public function isServicesUpload(): bool
    {
        return $this->getBoolSetting("isSyncServicesToOrder");
    }

    public function setServicePrices(array $arPrices): self
    {
        $formatForDB = Collection::collect($arPrices)
            ->map(fn ($arRelation) => [
                "PRICE_MS_ID" => $arRelation['MC'],
                "PRICE_ID" => $arRelation["SITE"]
            ])
            ->toArray();

        $this->setJsonSetting("relationPriceForServices", $formatForDB);

        return $this;
    }

    public function getServicePrices(array $arHashMapConfig = []): array
    {
        if (empty($arHashMapConfig)) {
            return $this->getJsonSetting("relationPriceForServices");
        }

        $rawPriceRelation = $this->getJsonSetting("relationPriceForServices");

        return Collection::collect($rawPriceRelation)
            ->mapWithKeys(fn($arRelations) => [
                $arRelations[$arHashMapConfig["key"]] => $arRelations[$arHashMapConfig["value"]]
            ])
            ->toArray();
    }

    public function getDefaultSalesChannel(): string
    {
        return $this->getStringSetting("defaultSalesChannel");
    }

    public function setDefaultSalesChannel(string $defaultSalesChannel): self
    {
        $this->setStringSetting("defaultSalesChannel", $defaultSalesChannel);

        return $this;
    }

    public function getOrdersExportStartDate(): string
    {
        return $this->getStringSetting("aprixit_sync_order_from_date");
    }

    public function getAddressAdditionalProps(): array
    {
        return $this->getJsonSetting("addressAdditionalProps") ?: [];
    }

    public function setAddressAdditionalProps(array $propsCodes): self
    {
        $this->setJsonSetting("addressAdditionalProps", $propsCodes);
        
        return $this;
    }

    public function getAddressAdditionalPropsLabels(): array
    {
        return $this->getJsonSetting("addressAdditionalPropsLabels") ?: [];
    }

    public function setAddressAdditionalPropsLabels(array $labels): self
    {
        $this->setJsonSetting("addressAdditionalPropsLabels", $labels);
        
        return $this;
    }
}