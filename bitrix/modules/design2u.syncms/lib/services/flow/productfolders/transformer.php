<?php

namespace Design2u\Syncms\Services\Flow\ProductFolders;

use Design2u\Syncms\Logger\Logger;
use Design2u\Syncms\Services\Flow\Interfaces\CompareResultInterface;
use Design2u\Syncms\Services\Flow\Interfaces\SettingsInterface;
use Design2u\Syncms\Services\Flow\Interfaces\TransformerInterface;
use Design2u\Syncms\Services\Flow\Interfaces\TransmissionDataInterface;
use Design2u\Syncms\Services\Flow\Traits\HasLogger;
use Design2u\Syncms\Services\Flow\Traits\HasSettings;

class Transformer implements TransformerInterface
{
    use HasSettings, HasLogger;

    /**
     * @param CompareResult $compareResult
     * @return TransmissionDataInterface
     */
    public function transform(CompareResultInterface $compareResult): TransmissionDataInterface
    {
        $transformResult = new TransformResult();

        $transformResult
            ->setDataForLoad($compareResult->getListUpdateActiveSections());

        return $transformResult;
    }
}