<?php

namespace Design2u\Syncms\Services\Flow\Orders;

use Design2u\Syncms\Logger\Logger;
use Design2u\Syncms\Services\Flow\Interfaces\CompareETLInterface;
use Design2u\Syncms\Services\Flow\Interfaces\CompareResultInterface;
use Design2u\Syncms\Services\Flow\Interfaces\DataSourceInterface;
use Design2u\Syncms\Services\Flow\Interfaces\ETLStepServiceInterface;
use Design2u\Syncms\Services\Flow\Interfaces\Loggerable;
use Design2u\Syncms\Services\Flow\Interfaces\SettingsInterface;
use Design2u\Syncms\Services\Flow\Traits\HasLogger;
use Design2u\Syncms\Services\Flow\Traits\HasSettings;

class OrderComparator implements CompareETLInterface
{
    use HasLogger, HasSettings;

    private $toDirection;
    private DataSourceInterface $dataSource;
    private DataSourceInterface $dataSynced;

    public function __construct($toDirection)
    {
        $this->toDirection = $toDirection;
    }

    public function setDataSource(DataSourceInterface $dataSource): CompareETLInterface
    {
        $this->dataSource = $dataSource;

        return $this;
    }

    public function setSyncedSource(DataSourceInterface $dataSynced): CompareETLInterface
    {
        $this->dataSynced = $dataSynced;
        
        return $this;
    }

    public function compareToSite(): OrdersCompareResult
    {
        $compareResult = new OrdersCompareResult();

        return $compareResult;
    }

    public function compareToMS(): OrdersCompareResult
    {
        $compareResult = new OrdersCompareResult();
        /** @var MSData $dataSynced */
        $dataSynced = $this->dataSynced;
        /** @var OrdersSettings $arSettings */
        $arSettings = $this->settings;
        /** @var SiteData $dataSource */
        $dataSource = $this->dataSource;

//        print_r($this->settings);

        return $compareResult;
    }

    public function runCompare(): OrdersCompareResult
    {
        switch ($this->toDirection) {
            case 'MS':
                return $this->compareToMS();
            case 'SITE':
                return $this->compareToSite();
            default:
                throw new \Exception('Не указано направление синхронизации для заказов');
        }
    }
}