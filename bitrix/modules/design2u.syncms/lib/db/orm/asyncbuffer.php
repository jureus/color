<?php

namespace Design2u\Syncms\DB\ORM;

use Bitrix\Main\Entity\DateField;
use Bitrix\Main\Entity\IntegerField;
use Bitrix\Main\Entity\TextField;
use Bitrix\Main\ORM\Data\DataManager;
use Bitrix\Main\ORM\Fields\StringField;
use Bitrix\Main\Type\Date;

class AsyncBufferTable extends DataManager
{
    public static function getTableName(): string
    {
        return 'aprix_async_buffer';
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
            new StringField(
                'ASYNC_PROCESS',
            ),
            new StringField(
                'ENTITY',
            ),
            new StringField(
                'UUID',
            ),
            new StringField(
                'EXT_CODE_ENTITY',
            ),
            new TextField(
                'DATA_ENTITY', [
                    'serialized' => true
                ]
            ),
            new DateField(
                'CREATED_AT', [
                    'default_value' => function () {
                        return new Date(null, 'Y-m-d');
                    }
                ]
            ),
        ];
    }
}