<?php

namespace Design2u\Syncms\Services\Flow\Services;

use Bitrix\Main\Localization\Loc;
use Design2u\Syncms\Services\Collection;
use Design2u\Syncms\Services\Flow\Interfaces\CompareETLInterface;
use Design2u\Syncms\Services\Flow\Interfaces\CompareResultInterface;
use Design2u\Syncms\Services\Flow\Interfaces\DataSourceInterface;
use Design2u\Syncms\Services\Flow\Stores\MSData;
use Design2u\Syncms\Services\Flow\Traits\HasLogger;
use Design2u\Syncms\Services\Flow\Traits\HasSettings;

class ServicesComparator implements CompareETLInterface
{
    use HasSettings, HasLogger;

    private string $toDirection;

    public function __construct(string $toDirection)
    {
        $this->toDirection = $toDirection;
    }

    /**
     * @var MSData
     */
    private DataSourceInterface $dataSource;
    /**
     * @var SiteData
     */
    private DataSourceInterface $syncedSource;

    public function setDataSource(DataSourceInterface $dataSource): CompareETLInterface
    {
        $this->dataSource = $dataSource;

        return $this;
    }

    public function setSyncedSource(DataSourceInterface $dataSynced): CompareETLInterface
    {
        $this->syncedSource = $dataSynced;

        return $this;
    }

    public function compareToSite(): CompareResultInterface
    {
        $compareResult = new ServiceCompareResult();

        /** @var MSData $msStores */
        $msServices = $this->dataSource->getMSData();
        $siteServices = $this->syncedSource->getSiteData();

        $arCreateSyncedData = [];
        $arUpdateSyncedData = [];
        foreach ($msServices as $arMSService) {
            if (!$siteServices[$arMSService['externalCode']]) {
                $arCreateSyncedData[] = $arMSService;
            } else {
                $arDataToUpdate = [];
                $siteService = $siteServices[$arMSService['externalCode']];
                if ($arMSService['name'] != $siteService["ELEMENT"]["NAME_ELEMENT"]) {
                    $arDataToUpdate["NAME"] = $arMSService['name'];
                }

                if ($arMSService['description'] != $siteService["ELEMENT"]["DETAIL_TEXT"]) {
                    $arDataToUpdate["DETAIL_TEXT"] = $arMSService['description'];
                }
                $arPricesRelation = $this->getSettings()->getPriceRelations();

                if (!empty($arPricesRelation)) {
                    if (!empty($arMSService["salePrices"])) {
                        $arFormatMSPrices = Collection::collect($arMSService["salePrices"])
                            ->filter(fn($arMSPrice) => in_array($arMSPrice['priceType']['id'], array_keys($arPricesRelation)))
                            ->mapWithKeys(fn($arMSPrice) => [
                                $arMSPrice['priceType']['id'] => $arMSPrice["value"]
                            ])
                            ->toArray();

                        if (!empty($arFormatMSPrices)) {
                            foreach ($arFormatMSPrices as $idMSPrice => $priceValue) {
                                if (
                                    !empty($siteService["PRICES"][$arPricesRelation[$idMSPrice]]) &&
                                    ($siteService["PRICES"][$arPricesRelation[$idMSPrice]]["PRICE_VALUE"] * 100) != $priceValue
                                ) {
                                    $arDataToUpdate["PRICES"][$arPricesRelation[$idMSPrice]] = $priceValue;
                                } elseif (empty($siteService["PRICES"][$arPricesRelation[$idMSPrice]])) {
                                    $arDataToUpdate["PRICES"][$arPricesRelation[$idMSPrice]] = $priceValue;
                                }
                            }
                        }
                    }
                }

                if (!empty($arDataToUpdate)) {
                    $arDataToUpdate["ID"] = $siteService["ELEMENT"]["ID"];
                    $arUpdateSyncedData[] = $arDataToUpdate;
                }
            }
        }

        $compareResult->setUpdateSyncedData($arUpdateSyncedData);
        $compareResult->setCreateSyncedData($arCreateSyncedData);
        $compareResult->setDirection($this->toDirection);

        return $compareResult;
    }

    public function compareToMS(): CompareResultInterface
    {
        return new ServiceCompareResult();
    }

    public function runCompare(): CompareResultInterface
    {
        switch ($this->toDirection) {
            case 'MS':
                return $this->compareToMS();
            case 'SITE':
                return $this->compareToSite();
            default:
                throw new \Exception("Don`t set direction");
        }

        return $compareResult;
    }
}