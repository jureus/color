<?php

namespace Design2u\Syncms\Configurations;

use Bitrix\Main\Config\Option;
use Bitrix\Main\Web\Json;
use Design2u\Syncms\Helper;

abstract class AbstractConfiguration
{
    public function getStringSetting(string $codeSetting, string $defaultValue = ""): string
    {
        return Option::get(Helper::MODULE_ID, $codeSetting, $defaultValue);
    }

    public function setStringSetting(string $codeSetting, string $value): self
    {
        Option::set(Helper::MODULE_ID, $codeSetting, $value);

        return $this;
    }

    public function getIntSetting(string $codeSetting, int $defaultValue = 0): int
    {
        return (int) Option::get(Helper::MODULE_ID, $codeSetting, $defaultValue);
    }

    public function setIntSetting(string $codeSetting, int $value): self
    {
        Option::set(Helper::MODULE_ID, $codeSetting, $value);

        return $this;
    }

    public function setBoolSetting(string $codeSetting, bool $value): self
    {
        Option::set(Helper::MODULE_ID, $codeSetting, $value ? 1 : 0);

        return $this;
    }

    public function getBoolSetting(string $codeSetting, bool $defaultValue = false): bool
    {
        return (bool) Option::get(Helper::MODULE_ID, $codeSetting, $defaultValue ? 1 : 0);
    }

    public function getJsonSetting(string $codeSetting, array $defaultValue = []): array
    {
        $dbJsonLine = Option::get(Helper::MODULE_ID, $codeSetting);

        if (!empty($dbJsonLine)) {
            return Json::decode($dbJsonLine);
        }

        return [];
    }

    public function setJsonSetting(string $codeSetting, array $arValue): self
    {
        Option::set(Helper::MODULE_ID, $codeSetting, Json::encode($arValue));

        return $this;
    }
}