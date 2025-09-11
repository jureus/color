<?php

namespace Design2u\Syncms\Configurations;

class Sections extends AbstractConfiguration
{
    public function getSectionIDForProducts(): int
    {
        return $this->getIntSetting("aprixit_sync_prod_save_razd");
    }
}