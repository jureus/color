<?php

namespace Design2u\Syncms\Services\Flow\Interfaces;

interface ExtractorInterface extends ETLStepServiceInterface
{
    public function getExtractData(): DataSourceInterface;
    public function setSourceData(DataSourceInterface $dataSource): ExtractorInterface;
}