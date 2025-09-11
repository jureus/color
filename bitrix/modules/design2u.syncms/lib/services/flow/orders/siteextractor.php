<?php

namespace Design2u\Syncms\Services\Flow\Orders;

use Bitrix\Sale\Order;
use Bitrix\Sale\PropertyValue;
use Design2u\Syncms\Services\Flow\Interfaces\DataSourceInterface;
use Design2u\Syncms\Services\Flow\Interfaces\ExtractorInterface;
use Design2u\Syncms\Services\Flow\Traits\HasLogger;
use Design2u\Syncms\Services\Flow\Traits\HasSettings;

class SiteExtractor implements ExtractorInterface
{
    use HasLogger, HasSettings;

    private int $idOrder;

    public function setOrderID($idOrder)
    {
        $this->idOrder = $idOrder;

        return $this;
    }

    public function getExtractData(): DataSourceInterface
    {
        if (!$this->idOrder) {
            throw new \Exception('Order ID empty');
        }

        $siteData = new SiteData();

        $siteOrder = Order::load($this->idOrder);
        $siteData
            ->setIDOrder($siteOrder->getId())
            ->setStatus($siteOrder->getField('STATUS_ID'))
            ->setUserDescription($siteOrder->getField('USER_DESCRIPTION'))
            ->setIsCanceled($siteOrder->getField('CANCELED'))
            ->setAccountNumber($siteOrder->getField('ACCOUNT_NUMBER'))
            ->setTypePayer($siteOrder->getField('PERSON_TYPE_ID'));

        $propsCollection = $siteOrder
            ->getPropertyCollection();

        $formatProperty = [];
        /** @var PropertyValue $propValue */
        foreach ($propsCollection as $propValue) {
            $formatProperty[$propValue->getId()] = [
                'NAME' => $propValue->getName(),
                'CODE' => $propValue->getField('CODE'),
                'TYPE' => $propValue->getType(),
                'PERSON' => $propValue->getPersonTypeId(),
                'VALUE' => $propValue->getValue()
            ];
        }

        $siteData
            ->setProperties($formatProperty);

        return $siteData;
    }

    public function setSourceData(DataSourceInterface $dataSource): ExtractorInterface
    {
        return $this;
    }
}