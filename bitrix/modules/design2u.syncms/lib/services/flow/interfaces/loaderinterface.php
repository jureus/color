<?php

namespace Design2u\Syncms\Services\Flow\Interfaces;

interface LoaderInterface extends ETLStepServiceInterface
{
    public function setResultFormatter(ResultFormatterInterface $formatter);

    public function loadData(TransmissionDataInterface $transmissionData): ETLResultInterface;
}