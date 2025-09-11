<?php

namespace Design2u\Syncms\Services\Flow\Counterparty;

use Bitrix\Main\Application;
use Bitrix\Main\Config\Option;
use Bitrix\Main\Context;
use Bitrix\Main\HttpContext;
use Design2u\Syncms\Helper;
use Design2u\Syncms\Services\Flow\Interfaces\SettingsInterface;

class Settings implements SettingsInterface
{
    private mixed $fieldSynchCounterparty;
    private mixed $msCounterpartyLabel;
    private $relationPropsCounterparty;
    private string $isDontUpdateCounterparty;
    public array $baseTypePayers;

    private bool $isAdvancedConfig;
    private string $typeAdvancedConfig;
    private string $multiSiteCounterpartyProp;
    private Context|HttpContext $mainContext;
    private string $counterpartyTag;
    private array $listGroupsUserAdd;

    public function __construct()
    {
        $listModuleAllOptions = Option::getForModule(Helper::MODULE_ID);
        $this->fieldSynchCounterparty = $listModuleAllOptions['fieldSynchCounterparty'] ?? 'externalCode';
        $this->msCounterpartyLabel = $listModuleAllOptions['aprixit_sync_order_kontragents_metka'] ?? '';
        $this->relationPropsCounterparty = \CAprixitPropsDB::GetKontrAgentProps();
        $this->baseTypePayers = \CAprixitPropsDB::GetTypePayments();
        $this->isDontUpdateCounterparty = Option::get(Helper::MODULE_ID, "isDontUpdateCounterparty", 0);

        $this->isAdvancedConfig = !!Option::get(Helper::MODULE_ID, "isAdvancedConfig", 0);
        $this->typeAdvancedConfig = Option::get(Helper::MODULE_ID, "typeConfig", 0);
        $this->multiSiteCounterpartyProp = Option::get(Helper::MODULE_ID, "multiSiteCounterpartyProp", 0);
        $this->mainContext = Application::getInstance()->getContext();
        $this->counterpartyTag = Option::get(Helper::MODULE_ID, "aprixit_sync_order_kontragents_metka");
        $this->listGroupsUserAdd = \CAprixitPropsDB::GetUserAddGroup();
    }

    public function getFieldSynchCounterparty(): mixed
    {
        return $this->fieldSynchCounterparty;
    }

    public function getMsCounterpartyLabel(): mixed
    {
        return $this->msCounterpartyLabel;
    }

    public function getRelationPropsCounterparty($payerType = false): array
    {
        if ($payerType) {
            return $this->relationPropsCounterparty[$payerType];
        }

        return $this->relationPropsCounterparty;
    }

    public function isDontUpdateCounterparty(): bool
    {
        return !!$this->isDontUpdateCounterparty;
    }

    public function getIsAdvancedConfig(): string
    {
        return $this->isAdvancedConfig;
    }

    public function getTypeAdvancedConfig(): string
    {
        return $this->typeAdvancedConfig;
    }

    public function getMultiSiteCounterpartyProp(): string
    {
        return $this->multiSiteCounterpartyProp;
    }

    public function getMainContext(): HttpContext|Context
    {
        return $this->mainContext;
    }

    public function getCounterpartyTag(): string
    {
        return $this->counterpartyTag;
    }

    public function getListGroupsUserAdd(): array
    {
        return $this->listGroupsUserAdd;
    }
}