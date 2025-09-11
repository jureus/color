<?php

namespace Design2u\Syncms\Site;

use Bitrix\Iblock\PropertyTable;
use Bitrix\Main\Config\Option;
use Design2u\Syncms\Helper;

class IBlock
{
    private $idIBlock;

    public function __construct($idIBlock = false)
    {
        $this->idIBlock = !empty($idIBlock) ? $idIBlock : Option::get(Helper::MODULE_ID, 'aprixit_sync_id_iblock_prod');
    }

    public function getListProps($listTypes = [], array $extraFilter = []): array
    {
        if (!$this->idIBlock) {
            return [];
        }

        $propertyFilter = [
            "IBLOCK_ID" => $this->idIBlock,
            "PROPERTY_TYPE" => !empty($listTypes) ? $listTypes : ['S']
        ];

        if (!empty($extraFilter)) {
            $propertyFilter = array_merge($propertyFilter, $extraFilter);
        }

        return PropertyTable::getList([
                'filter' => $propertyFilter
            ])->fetchAll();
    }

    public static function activateProduct($idProduct)
    {
        return (new \CIBlockElement())->Update($idProduct, ['ACTIVE' => 'Y']);
    }

    public static function deactivateProduct($idProduct)
    {
        return (new \CIBlockElement())->Update($idProduct, ['ACTIVE' => 'N']);
    }
}