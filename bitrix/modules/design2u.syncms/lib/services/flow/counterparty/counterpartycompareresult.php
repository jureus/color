<?php

namespace Design2u\Syncms\Services\Flow\Counterparty;

use Design2u\Syncms\Services\Flow\Interfaces\CompareResultInterface;
use Design2u\Syncms\Services\Flow\Interfaces\DataSourceInterface;

class CounterpartyCompareResult implements CompareResultInterface
{
    private string $action;
    private $direction;
    private array $listSourcesFieldsWillBeUpdated = [];
    private array $listSyncedFieldsWillBeUpdated = [];
    private DataSourceInterface $dataSynced;
    private DataSourceInterface $dataSource;

    public function __construct($direction, $action = 'NONE')
    {
        $this->action = $action;
        $this->direction = $direction;
    }

    public function setAction($action): self
    {
        $this->action = $action;

        return $this;
    }

    public function getAction(): string
    {
        return $this->action;
    }

    public function getDirection()
    {
        return $this->direction;
    }

    public function setDirection($direction): self
    {
        $this->direction = $direction;

        return $this;
    }

    public function setSourceUpdatedField($nameField, $valueField): self
    {
        $this->listSourcesFieldsWillBeUpdated[$nameField] = $valueField;

        return $this;
    }

    public function setAnotherSyncedUpdatedField($nameField, $valueField): self
    {
        $this->listSyncedFieldsWillBeUpdated[$nameField][] = $valueField;

        return $this;
    }

    public function setSyncedUpdatedField($nameField, $valueField): self
    {
        $this->listSyncedFieldsWillBeUpdated[$nameField] = $valueField;

        return $this;
    }

    public function getListSourcesFieldsWillBeUpdated(): array
    {
        return $this->listSourcesFieldsWillBeUpdated;
    }

    public function getListSyncedFieldsWillBeUpdated(): array
    {
        return $this->listSyncedFieldsWillBeUpdated;
    }

    public function setSyncedData(DataSourceInterface $dataSynced): void
    {
        $this->dataSynced = $dataSynced;
    }

    public function setSourceData(DataSourceInterface $dataSource): void
    {
        $this->dataSource = $dataSource;
    }

    public function getDataSynced(): DataSourceInterface
    {
        return $this->dataSynced;
    }

    public function getDataSource(): DataSourceInterface
    {
        return $this->dataSource;
    }
}