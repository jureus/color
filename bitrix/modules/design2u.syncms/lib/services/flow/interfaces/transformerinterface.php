<?php

namespace Design2u\Syncms\Services\Flow\Interfaces;

interface TransformerInterface extends ETLStepServiceInterface
{
    public function transform(CompareResultInterface $compareResult): TransmissionDataInterface;
}
