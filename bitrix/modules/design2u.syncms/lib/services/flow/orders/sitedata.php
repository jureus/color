<?php

namespace Design2u\Syncms\Services\Flow\Orders;

use Design2u\Syncms\Services\Flow\Interfaces\DataSourceInterface;

class SiteData implements DataSourceInterface
{
    private $orderStatus;
    private $userDescription;
    private $accountNumber;
    private $typePayer;
    private $isCanceled;
    private $arProperties;
    private $idOrder;

    public function setStatus($orderStatus)
    {
        $this->orderStatus = $orderStatus;

        return $this;
    }

    public function setUserDescription($userDescription)
    {
        $this->userDescription = $userDescription;

        return $this;
    }

    public function setAccountNumber($accountNumber)
    {
        $this->accountNumber = $accountNumber;

        return $this;
    }


    public function setTypePayer($typePayer)
    {
        $this->typePayer = $typePayer;

        return $this;
    }

    public function setIsCanceled($isCanceled)
    {
        $this->isCanceled = $isCanceled;

        return $this;
    }

    public function setProperties($arProperties)
    {
        $this->arProperties = $arProperties;

        return $this;
    }

    public function getOrderStatus()
    {
        return $this->orderStatus;
    }

    public function getUserDescription()
    {
        return $this->userDescription;
    }

    public function getAccountNumber()
    {
        return $this->accountNumber;
    }

    public function getTypePayer()
    {
        return $this->typePayer;
    }

    public function getIsCanceled()
    {
        return $this->isCanceled;
    }

    public function getProperties()
    {
        return $this->arProperties;
    }

    public function setIDOrder(int $idOrder)
    {
        $this->idOrder = $idOrder;

        return $this;
    }

    public function getIdOrder()
    {
        return $this->idOrder;
    }
}