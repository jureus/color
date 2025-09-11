<?php

namespace Design2u\Syncms\Services\Flow\Services;

use Bitrix\Main\Localization\Loc;
use Design2u\Syncms\Exceptions\SkipProcessException;
use Design2u\Syncms\MS\Endpoints\Service;
use Design2u\Syncms\Services\Flow\Interfaces\DataSourceInterface;
use Design2u\Syncms\Services\Flow\Interfaces\ExtractorInterface;
use Design2u\Syncms\Services\Flow\Traits\HasBaseSourceDataTransfer;
use Design2u\Syncms\Services\Flow\Traits\HasLogger;
use Design2u\Syncms\Services\Flow\Traits\HasSettings;

class MSExtractor implements ExtractorInterface
{
    use HasLogger, HasSettings, HasBaseSourceDataTransfer;

    private array $listExtCodes;
    private string $serviceHref;

    public function getExtractData(): DataSourceInterface
    {
        $arResultMSData = new MSData();

        if (!empty($this->listExtCodes)) {

            $this->listExtCodes = array_diff(
                $this->listExtCodes,
                $this->getSettings()->getListExceptionServices()
            );

            if (empty($this->listExtCodes)) {
                throw (new SkipProcessException())->setReason(Loc::getMessage("SKIP_SERVICE_SYNC"));
            }

            $chunksExtCodes = array_chunk($this->listExtCodes, 50);
            foreach ($chunksExtCodes as $arChunk) {
                $arServices = Service::createByDefaultConnection()
                    ->setFilter([
                        "externalCode" => $arChunk
                    ])
                    ->jsonGet()
                    ->getResponseField('rows');

                if (!empty($arResultMSData->getMSData())) {
                    $arResultMSData->setMSData(array_merge($arResultMSData->getMSData(), $arServices));
                } else {
                    $arResultMSData->setMSData($arServices);
                }
            }
        } elseif (!empty($this->serviceHref)) {
            $arService = Service::createByDefaultConnection()
                ->setFullPath($this->serviceHref)
                ->jsonGet()
                ->getResponse();

            if (in_array(
                $arService['externalCode'],
                $this->getSettings()->getListExceptionServices()
            )) {
                throw (new SkipProcessException())->setReason(Loc::getMessage("SKIP_SERVICE_SYNC"));
            }

            $arResultMSData->setMSData([$arService]);
        } else {
            throw new \Exception("Don`t set type source to sync service");
        }

        return $arResultMSData;
    }

    public function setListExternalCodes(array $listExtCodes): self
    {
        $this->listExtCodes = $listExtCodes;

        return $this;
    }

    public function setHrefService(string $href): self
    {
        $this->serviceHref = $href;

        return $this;
    }
}