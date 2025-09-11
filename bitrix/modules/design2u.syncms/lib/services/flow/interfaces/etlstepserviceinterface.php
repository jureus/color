<?php

namespace Design2u\Syncms\Services\Flow\Interfaces;

use Design2u\Syncms\Logger\Logger;

interface ETLStepServiceInterface
{
    public function setSettings(SettingsInterface $settings);
    public function setLogger(Logger $logger);
}