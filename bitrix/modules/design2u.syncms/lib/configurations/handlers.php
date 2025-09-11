<?php

namespace Design2u\Syncms\Configurations;

use Bitrix\Main\Config\Option;
use Design2u\Syncms\Helper;

class Handlers extends AbstractConfiguration
{
    public function getModeWebhookHandlers(): string
    {
        return $this->getStringSetting("modWebhookSync", "deferred");
    }
}