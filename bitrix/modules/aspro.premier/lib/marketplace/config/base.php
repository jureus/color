<?php

namespace Aspro\Premier\Marketplace\Config;

class Base
{
    const MODULE = 'aspro.premier';

    public static function isIblockModule(): bool
    {
        return \Bitrix\Main\Loader::includeModule('iblock');
    }

    public static function isCatalogModule(): bool
    {
        return \Bitrix\Main\Loader::includeModule('catalog');
    }

    public static function isSaleModule(): bool
    {
        return \Bitrix\Main\Loader::includeModule('sale');
    }
}