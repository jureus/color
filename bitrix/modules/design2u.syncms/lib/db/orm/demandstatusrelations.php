<?php

namespace Design2u\Syncms\DB\ORM;

use Bitrix\Main\ORM\Data\DataManager;
use Bitrix\Main\ORM\Fields\StringField;

class DemandStatusRelationsTable extends DataManager
{
    public static function getTableName(): string
    {
        return 'aprixit_settings_demand_statuses';
    }

    public static function getConnectionName(): string
    {
        return 'default';
    }

    public static function getMap(): array
    {
        return [
            (new StringField('STATUS_SITE'))
                ->configurePrimary()
                ->configureRequired(),
            (new StringField('STATUS_MS_ID'))
                ->configurePrimary()
                ->configureRequired(),
        ];
    }
}