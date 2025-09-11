<?php

namespace Design2u\Syncms\Site;

use Bitrix\Catalog\VatTable;

class Vat
{
    public function getListVatRateByID(): array
    {
        $arResult = [];
        $arDBVat = VatTable::getList([
            "order" => ['SORT' => 'ASC']
        ]);
        while ($arVat = $arDBVat->fetch()) {
            $arResult[round(floatval($arVat['RATE']))] = $arVat['ID'];
        }

        return $arResult;
    }

    public function getListVatIdByRate(): array
    {
        $arResult = [];
        $arDBVat = VatTable::getList([
            "order" => ['SORT' => 'ASC']
        ]);
        while ($arVat = $arDBVat->fetch()) {
            $arResult[$arVat['ID']] = round(floatval($arVat['RATE']));
        }

        return $arResult;
    }

    public function addNewVat($vatRate): int
    {
        $addResult = VatTable::add([
            'ACTIVE' => 'Y',
            'C_SORT' => 100,
            'NAME' => 'IAN ' . $vatRate . '%',
            'RATE' => $vatRate
        ]);

        return $addResult->getId();
    }
}