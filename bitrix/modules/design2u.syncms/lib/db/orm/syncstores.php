<?php

namespace Design2u\Syncms\DB\ORM;

use Bitrix\Main\ORM\Data\DataManager;
use Bitrix\Main\ORM\Fields\StringField;

class SyncStoresTable extends DataManager
{
    public static function getTableName(): string
    {
        return 'aprixit_settings_sklands_ms';
    }

    public static function getConnectionName(): string
    {
        return 'default';
    }

    public static function getMap(): array
    {
        return [
            (new StringField('SKLAD_ID'))
                ->configurePrimary()
                ->configureRequired(),
        ];
    }
}