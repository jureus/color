<?php

namespace Design2u\Syncms\Services\Flow\Orders;

use Design2u\Syncms\MS\Endpoints\CustomerOrder;
use Design2u\Syncms\Services\Flow\Interfaces\DataSourceInterface;
use Design2u\Syncms\Services\Flow\Interfaces\ExtractorInterface;
use Design2u\Syncms\Services\Flow\Interfaces\Loggerable;
use Design2u\Syncms\Services\Flow\Traits\HasLogger;
use Design2u\Syncms\Services\Flow\Traits\HasSettings;

class MSExtractor implements ExtractorInterface
{
    use HasLogger, HasSettings;

    private DataSourceInterface $dataOrderSite;

    public function getExtractData(): DataSourceInterface
    {
        $msData = new MSData();

        /** @var SiteData $dataOrderSite */
        $dataOrderSite = $this->dataOrderSite;
        if ($dataOrderSite) {
            $idOrder = $dataOrderSite->getIdOrder();

            $msOrder = CustomerOrder::createByDefaultConnection()
                ->setFilter([
                    'externalCode' => $idOrder,
                ])
                ->setLimit(1)
                ->setExpand([
                    'agent',
                    'positions.assortment',
                    'demands',
                    'payments',
                    'state'
                ], 'true')
                ->jsonGet()
                ->getResponseField('rows');

            if (!empty($msOrder)) {
                $msData->setAllData($msOrder[0]);
            }
        }

        return $msData;
    }

    public function setSourceData(DataSourceInterface $dataSource): ExtractorInterface
    {
        $this->dataOrderSite = $dataSource;

        return $this;
    }
}