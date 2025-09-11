<?php

namespace Design2u\Syncms\DB\ORM;

use Bitrix\Main\ORM\Data\DataManager;
use Bitrix\Main\ORM\Fields\StringField;

class OrderPropsMappingTable extends DataManager
{
    public static function getTableName(): string
    {
        return 'aprixit_settings_type_payments_props';
    }

    public static function getConnectionName(): string
    {
        return 'default';
    }

    public static function getMap(): array
    {
        return [
            (new StringField('TYPE_PAYMENT_ID'))
                ->configurePrimary()
                ->configureRequired(),
            (new StringField('PROP_SITE_ID'))
                ->configurePrimary()
                ->configureRequired(),
            (new StringField('PROP_MS_ID'))
                ->configurePrimary()
                ->configureRequired(),
        ];
    }
}