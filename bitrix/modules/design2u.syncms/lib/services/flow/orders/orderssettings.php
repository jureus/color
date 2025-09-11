<?php

namespace Design2u\Syncms\Services\Flow\Orders;

use Bitrix\Main\Config\Option;
use Design2u\Syncms\Configurations\Orders as OrderConfigurations;
use Design2u\Syncms\Helper;
use Design2u\Syncms\Services\Flow\Interfaces\SettingsInterface;

class OrdersSettings implements SettingsInterface
{
    private $listModuleSettings;
    private array $bindPropsByPayers;
    private array $bindLocation;
    private array $listStatesBind;
    private array $listBindsPayers;
    private array $listBindsFieldsCounterparty;
    private array $orderStartStatuses;
    private string $externalCodeDefaultDelivery;
    private OrderConfigurations $orderConfigurations;

    public function __construct()
    {
        $this->orderConfigurations = new OrderConfigurations();
        $this->listModuleSettings = Option::getForModule(Helper::MODULE_ID);
        $this->bindPropsByPayers = \CAprixitPropsDB::GetOrderProps();
        $this->bindLocation = \CAprixitPropsDB::GetOrderLocation();
        $this->listStatesBind = $this->orderConfigurations->getOrderStatusMapping();
        $this->listBindsPayers = \CAprixitPropsDB::GetTypePayments();
        $this->listBindsFieldsCounterparty = \CAprixitPropsDB::GetKontrAgentProps();
        $this->orderStartStatuses = $this->orderConfigurations->getListAllowedStatuses();
        $this->externalCodeDefaultDelivery = Helper::CODE_DEFAULT_DELIVERY;
    }

    public function getConfig($code, $default = false)
    {
        return isset($this->listModuleSettings[$code]) ? $this->listModuleSettings[$code] : $default;
    }

    public function getListModuleSettings(): array
    {
        return $this->listModuleSettings;
    }
}