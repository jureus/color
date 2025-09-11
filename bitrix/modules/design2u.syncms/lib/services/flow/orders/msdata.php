<?php

namespace Design2u\Syncms\Services\Flow\Orders;

use Design2u\Syncms\Services\Flow\Interfaces\DataSourceInterface;

class MSData implements DataSourceInterface
{
    private array $arMSOrder = [];

    public function setAllData($arMSOrder)
    {
        $this->arMSOrder = $arMSOrder;
    }

    public function getField($fieldName)
    {
        return isset($this->arMSOrder[$fieldName]) ? $this->arMSOrder[$fieldName] :  false;
    }

    public function getMsOrder(): array
    {
        return $this->arMSOrder;
    }

    public function getState(): array
    {
        return $this->getField('state');
    }

    public function getAgent()
    {
        return $this->getField('agent');
    }

    public function getPositions()
    {
        return $this->getField('positions');
    }

    public function getDemands()
    {
        return $this->getField('demands');
    }

    public function getPayments()
    {
        return $this->getField('payments');
    }
}