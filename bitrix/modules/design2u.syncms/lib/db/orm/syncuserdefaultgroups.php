<?php

namespace Design2u\Syncms\DB\ORM;

use Bitrix\Main\ORM\Data\DataManager;
use Bitrix\Main\ORM\Fields\StringField;

class SyncUserDefaultGroupsTable extends DataManager
{
    public static function getTableName(): string
    {
        return 'aprixit_settings_order_user_add_group';
    }

    public static function getConnectionName(): string
    {
        return 'default';
    }

    public static function getMap(): array
    {
        return [
            (new StringField('GROUP_ID'))
                ->configurePrimary()
                ->configureRequired(),
        ];
    }
}