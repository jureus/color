<?php

namespace Design2u\Syncms\Services\Flow;

use Design2u\Syncms\Logger\Logger;
use Design2u\Syncms\Services\Flow\Interfaces\CompareETLInterface;
use Design2u\Syncms\Services\Flow\Interfaces\CompareResultInterface;
use Design2u\Syncms\Services\Flow\Interfaces\DataSourceInterface;
use Design2u\Syncms\Services\Flow\Interfaces\ETLResultInterface;
use Design2u\Syncms\Services\Flow\Interfaces\ExtractorInterface;
use Design2u\Syncms\Services\Flow\Interfaces\LoaderInterface;
use Design2u\Syncms\Services\Flow\Interfaces\Loggerable;
use Design2u\Syncms\Services\Flow\Interfaces\SettingsInterface;
use Design2u\Syncms\Services\Flow\Interfaces\TransformerInterface;
use Design2u\Syncms\Services\Flow\Interfaces\TransmissionDataInterface;

class ETL
{
    private DataSourceInterface $dataSource;
    private DataSourceInterface $syncedData;
    private Logger $logger;
    private CompareResultInterface $compareResult;
    private TransmissionDataInterface $transmissionData;
    private SettingsInterface $settings;

    public function __construct(Logger $logger)
    {
        $this->logger = $logger;
    }

    public function setSettings(SettingsInterface $settings): self
    {
        $this->settings = $settings;

        return $this;
    }

    public function extractFrom(ExtractorInterface $sourceExtractor): self
    {
        $this->dataSource = $sourceExtractor
            ->setLogger($this->logger)
            ->setSettings($this->settings)
            ->getExtractData();

        return $this;
    }

    public function extractTo(ExtractorInterface $syncedExtractor): self
    {
        $this->syncedData = $syncedExtractor
            ->setLogger($this->logger)
            ->setSettings($this->settings)
            ->setSourceData($this->dataSource)
            ->getExtractData();

        return $this;
    }

    public function compare(CompareETLInterface $compareETL): self
    {
        $this->compareResult = $compareETL
            ->setLogger($this->logger)
            ->setSettings($this->settings)
            ->setDataSource($this->dataSource)
            ->setSyncedSource($this->syncedData)
            ->runCompare();

        return $this;
    }

    public function transform(TransformerInterface $transformer): self
    {
        $this->transmissionData = $transformer
            ->setLogger($this->logger)
            ->setSettings($this->settings)
            ->transform($this->compareResult);

        return $this;
    }

    public function load(LoaderInterface $loader): ETLResultInterface
    {
        return $loader
            ->setLogger($this->logger)
            ->setSettings($this->settings)
            ->loadData($this->transmissionData);
    }
}