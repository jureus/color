<?php

namespace Design2u\Syncms\DB\ORM;

use Bitrix\Main\ORM\Data\DataManager;
use Bitrix\Main\ORM\Fields\StringField;

class TempWebhooksTable extends DataManager
{
    public static function getTableName(): string
    {
        return 'aprixit_temp_webhooks';
    }

    public static function getConnectionName(): string
    {
        return 'default';
    }

    public static function getMap(): array
    {
        return [
            new StringField(
                'HOOK_ID',
                ['primary' => true]
            ),
        ];
    }
}