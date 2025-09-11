<?php

namespace Design2u\Syncms\DB\ORM;

use Bitrix\Main\ORM\Data\DataManager;
use Bitrix\Main\ORM\Fields\StringField;

class PayerMappingTable extends DataManager
{
    public static function getTableName(): string
    {
        return 'aprixit_settings_type_payments';
    }

    public static function getConnectionName(): string
    {
        return 'default';
    }

    public static function getMap(): array
    {
        return [
            (new StringField('TYPE_KONTRAGENT'))
                ->configurePrimary()
                ->configureRequired(),
            (new StringField('TYPE_PAYMENT'))
                ->configurePrimary()
                ->configureRequired(),
        ];
    }
}