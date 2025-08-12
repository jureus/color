<?php

namespace Aspro\Premier\LinkableProperty\Types;

use Bitrix\Main\Localization\Loc;

Loc::loadMessages(__FILE__);

class Property_g extends Textbox
{
    protected function getValue()
    {
        return array_map(fn($item) => $item['NAME'], $this->info['LINK_SECTION_VALUE']);
    }

    protected function getRawValue()
    {
        return array_map(fn($item) => $item['CODE'] ?: $item['ID'], $this->info['LINK_SECTION_VALUE']);
    }
}
