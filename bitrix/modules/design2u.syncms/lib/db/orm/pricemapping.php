<?php

namespace Design2u\Syncms\DB\ORM;

use Bitrix\Main\ORM\Data\DataManager;
use Bitrix\Main\ORM\Fields\StringField;

class PriceMappingTable extends DataManager
{
    public static function getTableName(): string
    {
        return 'aprixit_settings_prices';
    }

    public static function getConnectionName(): string
    {
        return 'default';
    }

    public static function getMap(): array
    {
        return [
            (new StringField('PRICE_ID'))
                ->configurePrimary()
                ->configureRequired(),
            (new StringField('PRICE_MS_ID'))
                ->configurePrimary()
                ->configureRequired(),
        ];
    }
}