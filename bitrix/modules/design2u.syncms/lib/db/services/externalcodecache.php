<?php

namespace Design2u\Syncms\DB\Services;

use Bitrix\Highloadblock\HighloadBlockTable;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\ORM\Data\DataManager;
use Bitrix\Main\ORM\Data\Result;
use CUserTypeEntity;
use Design2u\Syncms\Services\Collection;

class ExternalCodeCache
{
    private string|DataManager $tableClassCompile;

    public function __construct()
    {
        $arListConnections = HighloadBlockTable::getList(
            [
                'filter' => [
                    'TABLE_NAME' => 'aprix_connections'
                ]
            ]
        )->fetchAll();

        $hldata = array_pop($arListConnections);

        if ($hldata != NULL) {
            $this->tableClassCompile = HighloadBlockTable::compileEntity($hldata)->getDataClass();
        }

        $this->tableClassCompile = $this->getCacheTableIfExist();

        if (empty($this->tableClassCompile)) {
            $this->tableClassCompile = $this->createCacheTable();
        }
    }

    private function getCacheTableIfExist(): DataManager|string
    {
        $arListConnections = HighloadBlockTable::getList(
            [
                'filter' => [
                    'TABLE_NAME' => 'aprix_connections'
                ]
            ]
        )->fetchAll();

        $hldata = array_pop($arListConnections);

        if ($hldata != NULL) {
            return HighloadBlockTable::compileEntity($hldata)->getDataClass();
        }

        return "";
    }

    private function createCacheTable()
    {
        $result = HighloadBlockTable::add([
            'NAME' => 'AprixConnections',
            'TABLE_NAME' => 'aprix_connections',
        ]);

        $id = $result->getId();

        $UFObject = 'HLBLOCK_' . $id;

        $arAprixFields = [
            'UF_XML' => [
                'ENTITY_ID' => $UFObject,
                'FIELD_NAME' => 'UF_XML',
                'USER_TYPE_ID' => 'string',
                'MANDATORY' => 'Y',
                "EDIT_FORM_LABEL" => ['ru' => 'XML_ID', 'en' => 'XML_ID'],
                "LIST_COLUMN_LABEL" => ['ru' => 'XML_ID', 'en' => 'XML_ID'],
                "LIST_FILTER_LABEL" => ['ru' => 'XML_ID', 'en' => 'XML_ID'],
                "ERROR_MESSAGE" => ['ru' => '', 'en' => ''],
                "HELP_MESSAGE" => ['ru' => '', 'en' => ''],
            ],
            'UF_URL' => [
                'ENTITY_ID' => $UFObject,
                'FIELD_NAME' => 'UF_URL',
                'USER_TYPE_ID' => 'string',
                'MANDATORY' => 'Y',
                "EDIT_FORM_LABEL" => ['ru' => 'URL', 'en' => 'URL'],
                "LIST_COLUMN_LABEL" => ['ru' => 'URL', 'en' => 'URL'],
                "LIST_FILTER_LABEL" => ['ru' => 'URL', 'en' => 'URL'],
                "ERROR_MESSAGE" => ['ru' => '', 'en' => ''],
                "HELP_MESSAGE" => ['ru' => '', 'en' => ''],
            ],
            'UF_TYPE' => [
                'ENTITY_ID' => $UFObject,
                'FIELD_NAME' => 'UF_TYPE',
                'USER_TYPE_ID' => 'string',
                'MANDATORY' => 'N',
                "EDIT_FORM_LABEL" => ['ru' => 'TYPE', 'en' => 'TYPE'],
                "LIST_COLUMN_LABEL" => ['ru' => 'TYPE', 'en' => 'TYPE'],
                "LIST_FILTER_LABEL" => ['ru' => 'TYPE', 'en' => 'TYPE'],
                "ERROR_MESSAGE" => ['ru' => '', 'en' => ''],
                "HELP_MESSAGE" => ['ru' => '', 'en' => ''],
            ]
        ];

        foreach ($arAprixFields as $arAprixField) {
            $obUserField = new CUserTypeEntity();
            $obUserField->Add($arAprixField);
        }

        $arListConnections = HighloadBlockTable::getList([
            'filter' => [
                'TABLE_NAME' => 'aprix_connections'
            ]
        ])->fetchAll();

        if (!empty($arListConnections)) {
            $foundConnection = Collection::collect($arListConnections)->first();

            return HighloadBlockTable::compileEntity($foundConnection)->getDataClass();
        }

        $hldata = array_pop($arListConnections);

        if ($hldata != NULL) {
            return HighloadBlockTable::compileEntity($hldata)->getDataClass();
        }

        throw new \Exception(Loc::getMessage("ERROR_CREATE_CACHE_ITEMS_TABLE"));
    }

    public function getExtCodesByLinks(array $arLinks): array
    {
        return $this->tableClassCompile::getList([
            'select' => ['*'],
            'order' => ['ID' => 'ASC'],
            'filter' => [
                'UF_URL' => array_unique($arLinks)
            ]
        ])->fetchAll();
    }

    public function setLinkByXmlIDRow(string $xml, string $url, string $type): Result
    {
        if (!empty($url)) {
            $arFoundRows = $this->getExtCodesByLinks([
                $url
            ]);

            if (!empty($arFoundRows)) {
                $firstFoundRow = Collection::collect($arFoundRows)->first();

                return $this->tableClassCompile::update($firstFoundRow['ID'], [
                    'UF_XML' => $xml,
                    'UF_TYPE' => $type,
                    'UF_URL' => $url,
                ]);
            }
        }

        return $this->tableClassCompile::add([
            'UF_XML' => $xml,
            'UF_TYPE' => $type,
            'UF_URL' => $url,
        ]);
    }

    public function dropAll(): void
    {
        $arAllItems = $this->tableClassCompile::getList(array(
            'select' => ['ID']
        ))->fetchAll();

        foreach ($arAllItems as $row) {
            $this->tableClassCompile::delete($row['ID']);
        }
    }
}