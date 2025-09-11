<?php

namespace Design2u\Syncms\DB\ORM;

use Bitrix\Main\Entity\DateField;
use Bitrix\Main\Entity\IntegerField;
use Bitrix\Main\Entity\TextField;
use Bitrix\Main\ORM\Data\DataManager;
use Bitrix\Main\ORM\Fields\StringField;
use Bitrix\Main\Type\Date;

class QueueMessageTable extends DataManager
{
    public static function getTableName(): string
    {
        return 'aprix_queue_messages';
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
                'PROCESS',
            ),
            new StringField(
                'REQUEST_ID',
            ),
            new StringField(
                'HREF',
            ),
            new StringField(
                'ACTION',
            ),
            new StringField(
                'ENTITY',
            ),
            new TextField(
                'DATA', [
                    'serialized' => true
                ]
            ),
            new IntegerField(
                "TRY_COUNT"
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