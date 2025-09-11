<?php

namespace Design2u\Syncms;

use Bitrix\Main\Application,
    Bitrix\Main\Entity\Base,
    Bitrix\Main\Web\Json;

class Configuration
{
    private static function getRaw($code)
    {
        $result = SettingTable::getList([
            'filter' => [
                'CODE' => $code
            ],
            'select' => [
                'VALUE', 'CODE', 'ID'
            ]
        ])->fetch();

        return $result;
    }

    public static function get($code)
    {
        $result = self::getRaw($code);

        return $result['VALUE'] ?? false;
    }

    public static function set($code, $value)
    {
        $findConfig = self::getRaw($code);

        if (!$findConfig['ID']) {
            return SettingTable::add([
                'CODE' => $code,
                'VALUE' => $value
            ]);
        } else {
            return SettingTable::update($findConfig['ID'], [
                'VALUE' => $value
            ]);
        }
    }

    public static function getJson($code)
    {
        if ($option = self::get($code)) {
            return Json::decode($option);
        } else {
            return [];
        }
    }

    public static function setJson($code, array $arValue)
    {
        return self::set($code, json_encode($arValue));
    }

    public static function delete($code)
    {
        $findConfig = self::getRaw($code);

        if ($findConfig['ID']) {
            SettingTable::delete($findConfig['ID']);
        }
    }

    public static function createConfigDB()
    {
        if (!Application::getConnection(SettingTable::getConnectionName())->isTableExists(
            Base::getInstance(SettingTable::class)->getDBTableName()
        )) {
            Base::getInstance(SettingTable::class)->createDbTable();
        }
    }
}