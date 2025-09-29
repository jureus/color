<?php

namespace Design2u\Syncms\Configurations;

use Design2u\Syncms\DB\ORM\SkuPropRelationsTable;

class Products extends AbstractConfiguration
{
    public function switchSyncGeneralCatalog(bool $isEnabledGeneralProductSync)
    {
        $this->setBoolSetting('isEnabledGeneralProductSync', $isEnabledGeneralProductSync);
    }

    public function getIsSyncGeneralCatalog(): bool
    {
        return $this->getBoolSetting('isEnabledGeneralProductSync');
    }

    public function isChangeActiveSections(): bool
    {
        return $this->getBoolSetting('isChangeSectionActive');
    }

    public function getSkuPropsRelations(): array
    {
        $arReturn = [];

        $dbSkuProps = SkuPropRelationsTable::getList();
        while ($arProps = $dbSkuProps->fetch()) {
            $arReturn[$arProps["PROP_ID"]] = $arProps["PROP_MS_ID"];
        }

        return $arReturn;
    }

    public function isDisabledUpdatePriceInExtMode(): bool
    {
        return $this->getBoolSetting('isDisabledUpdatePriceInExtMode');
    }

    public function setIsDisabledUpdatePriceInExtMode(bool $value): static
    {
        $this->setBoolSetting('isDisabledUpdatePriceInExtMode', $value);

        return $this;
    }
}