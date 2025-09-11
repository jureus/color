<?php

namespace Design2u\Syncms\Configurations;

class Main extends AbstractConfiguration
{
    public function getCatalogID(): int
    {
        return $this->getIntSetting("aprixit_sync_id_iblock_prod");
    }
}