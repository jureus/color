<?php

namespace Design2u\Syncms\DB\ORM;

use Bitrix\Main\ORM\Data\DataManager;
use Bitrix\Main\ORM\Fields\StringField;

class LocationPropsMappingTable extends DataManager
{
    public static function getTableName(): string
    {
        return 'aprixit_settings_order_location';
    }

    public static function getConnectionName(): string
    {
        return 'default';
    }

    public static function getMap(): array
    {
        return [
            (new StringField('PROP_CODE'))
                ->configurePrimary()
                ->configureRequired(),
            (new StringField('PROP_MS_ID'))
                ->configurePrimary()
                ->configureRequired(),
        ];
    }
}