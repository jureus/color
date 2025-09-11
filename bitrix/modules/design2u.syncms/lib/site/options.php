<?php

namespace Design2u\Syncms\Site;

use Bitrix\Main\Config\Option;
use Bitrix\Main\Web\Json;
use Design2u\Syncms\Helper;

class Options
{
    public static function setJson(string $name, array $value = [])
    {
        $jsonLine = Json::encode($value);
        Option::set(Helper::MODULE_ID, $name, $jsonLine);
    }

    public static function getJson(string $name, array $defaultValue = [])
    {
        $rawLineOption = Option::get(Helper::MODULE_ID, $name);

        if (Helper::isJsonValid($rawLineOption)) {
            return Json::decode($rawLineOption);
        }

        return $defaultValue;
    }

    public static function getListSettingsByOptionName(string $nameOption): array
    {
        $listResult = [];

        $rawOption = Option::get(Helper::MODULE_ID, $nameOption);

        if (!empty($rawOption) && Helper::isJsonValid($rawOption)) {
            $listResult = Json::decode($rawOption);
        } elseif (!empty($rawOption)) {
            $listResult = [$rawOption];
        }

        return $listResult;
    }

    public static function getInt(string $codeOption, int $default = 0): int
    {
        return (int)Option::get(Helper::MODULE_ID, $codeOption, $default);
    }

    public static function getString(string $codeOption, string $default = ""): string
    {
        return Option::get(Helper::MODULE_ID, $codeOption, $default);
    }

    public static function getBoolean(string $codeOption, bool $default = false): bool
    {
        return (bool)Option::get(Helper::MODULE_ID, $codeOption, $default);
    }
}