<?php

namespace Design2u\Syncms\Services\Flow\Interfaces;

interface CompareETLInterface extends ETLStepServiceInterface
{
    public function setDataSource(DataSourceInterface $dataSource): CompareETLInterface;
    public function setSyncedSource(DataSourceInterface $dataSynced): CompareETLInterface;
    public function runCompare(): CompareResultInterface;
}