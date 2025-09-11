<?php

namespace Design2u\Syncms\DB\ORM;

use Bitrix\Main\ORM\Data\DataManager;
use Bitrix\Main\ORM\Fields\StringField;

class OrderSyncStatusesTable extends DataManager
{
    public static function getTableName(): string
    {
        return 'aprixit_settings_order_status_work_act';
    }

    public static function getConnectionName(): string
    {
        return 'default';
    }

    public static function getMap(): array
    {
        return [
            (new StringField('CODE'))
                ->configurePrimary()
                ->configureRequired()
        ];
    }
}