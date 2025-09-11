<?php

namespace Design2u\Syncms\Services\Flow\ProductFolders;

use Bitrix\Iblock\SectionTable;
use Design2u\Syncms\Logger\Logger;
use Design2u\Syncms\Services\Flow\Interfaces\ETLResultInterface;
use Design2u\Syncms\Services\Flow\Interfaces\LoaderInterface;
use Design2u\Syncms\Services\Flow\Interfaces\ResultFormatterInterface;
use Design2u\Syncms\Services\Flow\Interfaces\SettingsInterface;
use Design2u\Syncms\Services\Flow\Interfaces\TransmissionDataInterface;
use Design2u\Syncms\Services\Flow\Traits\HasLogger;
use Design2u\Syncms\Services\Flow\Traits\HasSettings;

class ToSiteLoader implements LoaderInterface
{
    use HasLogger, HasSettings;

    public function setResultFormatter(ResultFormatterInterface $formatter)
    {
        // TODO: Implement setResultFormatter() method.
    }

    /**
     * @param TransformResult $transmissionData
     * @return ETLResultInterface
     */
    public function loadData(TransmissionDataInterface $transmissionData): ETLResultInterface
    {
        $listToUpdate = $transmissionData->getDataForLoad();

        foreach ($listToUpdate as $idSection => $active) {
            (new \CIBlockSection())->Update($idSection, [
                    "ACTIVE" => $active
                ]);
        }

        return new LoaderResult();
    }
}