<?php

namespace Design2u\Syncms\DB\ORM;

use Bitrix\Main\ORM\Data\DataManager;
use Bitrix\Main\ORM\Fields\StringField;

class SkuPropRelationsTable extends DataManager
{
    public static function getTableName(): string
    {
        return 'aprixit_settings_offer_props';
    }

    public static function getConnectionName(): string
    {
        return 'default';
    }

    public static function getMap(): array
    {
        return [
            (new StringField('PROP_ID'))
                ->configurePrimary()
                ->configureRequired(),
            (new StringField('PROP_MS_ID'))
                ->configurePrimary()
                ->configureRequired(),
        ];
    }
}