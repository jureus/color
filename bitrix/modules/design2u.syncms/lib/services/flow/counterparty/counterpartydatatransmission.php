<?php

namespace Design2u\Syncms\Services\Flow\Counterparty;

use Design2u\Syncms\Services\Flow\Interfaces\DataSourceInterface;
use Design2u\Syncms\Services\Flow\Interfaces\TransmissionDataInterface;

class CounterpartyDataTransmission implements TransmissionDataInterface
{
    private array $changeEntityStore = [];
    private array $storeRelatedActionToMS = [];
    private bool $isBreakUpdateByCondition = false;
    private DataSourceInterface $dataSource;
    private array $msLoadResult = [];
    private array $siteLoadResult = [];

    public function setRelatedActionToMS($targetAction, $arBinds, $primaryKey = []): self
    {
        $this->storeRelatedActionToMS = [
            'updateEndpoint' => $targetAction,
            'arBinds' => $arBinds,
            'primaryKey' => $primaryKey
        ];

        return $this;
    }

    public function setChangeMSCreatePayload($arFields): self
    {
        $this->changeEntityStore['MS'][] = [
            "primaryKey" => [],
            "action" => 'CREATE',
            "fields" => $arFields
        ];

        return $this;
    }

    public function setChangeMSUpdatePayload($arPrimaryKey, $arFields): self
    {
        $this->changeEntityStore['MS'][] = [
            "primaryKey" => [
                "code" => $arPrimaryKey['code'],
                "value" => $arPrimaryKey['value']
            ],
            "action" => 'UPDATE',
            "fields" => $arFields
        ];

        return $this;
    }

    public function setChangeSiteCreatePayload($arFields): self
    {
        $this->changeEntityStore['SITE'][] = [
            "primaryKey" => [],
            "action" => 'CREATE',
            "fields" => $arFields
        ];

        return $this;
    }

    public function setChangeSiteUpdatePayload($arPrimaryKey, $arFields): self
    {
        $this->changeEntityStore['SITE'][] = [
            "primaryKey" => [
              "code" => $arPrimaryKey['code'],
              "value" => $arPrimaryKey['value']
            ],
            "action" => 'UPDATE',
            "fields" => $arFields
        ];

        return $this;
    }

    public function getChangeEntityStore(): array
    {
        return $this->changeEntityStore;
    }

    public function getStoreRelatedActionToMS(): array
    {
        return $this->storeRelatedActionToMS;
    }

    public function setIsBreakUpdateByCondition(bool $condition): self
    {
        $this->isBreakUpdateByCondition = $condition;

        return $this;
    }

    public function isBreakUpdateByCondition(): bool
    {
        return $this->isBreakUpdateByCondition;
    }

    public function getDataSource(): DataSourceInterface
    {
        return $this->dataSource;
    }

    public function setDataSource(DataSourceInterface $dataSource): self
    {
        $this->dataSource = $dataSource;

        return $this;
    }

    public function getSiteLoadResult(): array
    {
        return $this->siteLoadResult;
    }

    public function setSiteLoadResult(array $siteLoadResult): self
    {
        $this->siteLoadResult = $siteLoadResult;

        return $this;
    }

    public function setMSLoadResult(array $msData): self
    {
        $this->msLoadResult = $msData;

        return $this;
    }

    public function getMsLoadResult(): array
    {
        return $this->msLoadResult;
    }
}