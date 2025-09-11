<?php

namespace Design2u\Syncms;

use Bitrix\Main\Entity\IntegerField;
use Bitrix\Main\Entity\StringField;
use Bitrix\Main\Entity\TextField;
use Bitrix\Main\Entity\Validator\Unique;
use Bitrix\Main\ORM\Data\DataManager;

class SettingTable extends DataManager
{
    public static function getTableName()
    {
        return 'aprixit_configuration';
    }

    public static function getConnectionName()
    {
        return 'default';
    }

    public static function getMap()
    {
        return [
            new IntegerField('ID', [
                'primary' => true,
                'autocomplete' => true
            ]),
            new StringField('CODE', [
                'required' => true,
                'validation' => function () {
                    return [
                        new Unique()
                    ];
                }
            ]),
            new TextField('VALUE')
        ];
    }
}