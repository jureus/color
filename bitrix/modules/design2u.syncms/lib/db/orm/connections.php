<?php

namespace Design2u\Syncms\DB\ORM;

use Bitrix\Main\Entity\IntegerField;
use Bitrix\Main\ORM\Data\DataManager;
use Bitrix\Main\ORM\Fields\StringField;

class ConnectionsTable extends DataManager
{
    public static function getTableName(): string
    {
        return 'aprix_connections';
    }

    public static function getConnectionName(): string
    {
        return 'default';
    }

    public static function getMap(): array
    {
        return [
            new IntegerField('ID', [
                'primary' => true,
                'autocomplete' => true
            ]),
            new StringField('UF_XML'),
            new StringField('UF_URL'),
            new StringField('UF_TYPE'),

        ];
    }
}