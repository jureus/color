<?php

namespace Design2u\Syncms\DB\ORM;

use Bitrix\Main\ORM\Data\DataManager;
use Bitrix\Main\ORM\Fields\StringField;

class OrderPropertyCounterpartyMappingTable extends DataManager
{
    public static function getTableName(): string
    {
        return 'aprixit_settings_order_kontragents_props';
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
            (new StringField('PROP_SITE_ORDER_ID'))
                ->configurePrimary()
                ->configureRequired(),
            (new StringField('FIELD_KONTRAGENT_MS_ID'))
                ->configurePrimary()
                ->configureRequired(),
        ];
    }
}