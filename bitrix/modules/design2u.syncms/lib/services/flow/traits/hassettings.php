<?php

namespace Design2u\Syncms\Services\Flow\Traits;

use Design2u\Syncms\Services\Flow\Interfaces\SettingsInterface;

trait HasSettings
{
    private SettingsInterface $settings;

    public function setSettings(SettingsInterface $settings)
    {
        $this->settings = $settings;

        return $this;
    }

    public function getSettings(): SettingsInterface
    {
        return $this->settings;
    }
}