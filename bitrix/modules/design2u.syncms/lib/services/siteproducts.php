<?php

namespace Design2u\Syncms\Services;

use Bitrix\Iblock\PropertyTable;

class SiteProducts
{
    private $idIBlock;

    public function __construct($idIBlock)
    {
        $this->idIBlock = $idIBlock;
    }

    public function getListProperties($propertyType = false)
    {
        $filter = [
            'IBLOCK_ID' => $this->idIBlock,
            'ACTIVE' => 'Y'
        ];

        $select = [
            'ID',
            'CODE',
            'NAME'
        ];

        if ($propertyType) {
            $filter['PROPERTY_TYPE'] = $propertyType;
        }

        $listPropsDB = PropertyTable::getList([
            'filter' => $filter,
            'select' => $select
        ]);

        $arListProperties = [];

        while ($rp = $listPropsDB->fetch()) {
            $arListProperties[$rp['ID']] = $rp;
        }

        return $arListProperties;
    }
}