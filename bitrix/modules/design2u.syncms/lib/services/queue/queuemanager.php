<?php

namespace Design2u\Syncms\Services\Queue;

use Bitrix\Main\Application;
use Bitrix\Main\Entity\Base;
use Bitrix\Main\ORM\Data\AddResult;
use Bitrix\Main\ORM\Data\UpdateResult;
use Design2u\Syncms\DB\ORM\QueueMessageTable;

abstract class QueueManager
{
    public function dropQueueTable(): self
    {
        if (class_exists(QueueMessageTable::class)) {
            Application::getConnection(QueueMessageTable::getConnectionName())
                ->queryExecute(
                    'drop table if exists ' . Base::getInstance(QueueMessageTable::class)->getDBTableName()
                );
        }

        return $this;
    }

    public function checkAndRestoreQueueTable(): self
    {
        if (!Application::getConnection(QueueMessageTable::getConnectionName())->isTableExists(
            Base::getInstance(QueueMessageTable::class)->getDBTableName()
        )) {
            Base::getInstance(QueueMessageTable::class)->createDbTable();
        }

        return $this;
    }

    protected function getFormatFieldsToAdd(array $arFields): array
    {
        $arFieldsToAdd = [];

        if (isset($arFields['PROCESS'])) {
            $arFieldsToAdd["PROCESS"] = $arFields['PROCESS'];
        }

        if (isset($arFields['HREF'])) {
            $arFieldsToAdd["HREF"] = $arFields['HREF'];
        }

        if (isset($arFields['REQUEST_ID'])) {
            $arFieldsToAdd["REQUEST_ID"] = $arFields['REQUEST_ID'];
        }

        if (isset($arFields['ACTION'])) {
            $arFieldsToAdd["ACTION"] = $arFields['ACTION'];
        }

        if (isset($arFields['ENTITY'])) {
            $arFieldsToAdd["ENTITY"] = $arFields['ENTITY'];
        }

        if (isset($arFields['DATA'])) {
            $arFieldsToAdd["DATA"] = $arFields['DATA'];
        }

        if (isset($arFields['CREATED_AT'])) {
            $arFieldsToAdd["CREATED_AT"] = $arFields['CREATED_AT'];
        }

        return $arFieldsToAdd;
    }

    public function addNewRowByFields(array $arFields): AddResult
    {
        return QueueMessageTable::add($this->getFormatFieldsToAdd($arFields));
    }

    public function updateMessageByFields(int $idMessage, array $arFields): UpdateResult
    {
        return QueueMessageTable::update($idMessage, $this->getFormatFieldsToAdd($arFields));
    }

    public function dropRowsByIDs(array $idListToRemove): void
    {
        foreach ($idListToRemove as $idToDelete) {
            QueueMessageTable::delete($idToDelete);
        }
    }

    public function getOneMessageByFilter($arFilter)
    {
        return QueueMessageTable::getList([
            "filter" => $arFilter,
        ])->fetch();
    }

    public function getMessagesByFilter(int $count, array $arFilter): array
    {
        $dbMessages = QueueMessageTable::getList([
            "filter" => $arFilter,
            "limit" => $count
        ]);
        $arResult = [];
        while ($message = $dbMessages->fetch()) {
            $arResult[] = $message;
        }

        return $arResult;
    }

    public function dropOneRowByFilter(array $arFilter): void
    {
        $message = QueueMessageTable::getList([
            "filter" => $arFilter,
            "select" => ["ID"]
        ])->fetch();

        $this->dropRowsByIDs([$message["ID"]]);
    }

    public function dropRowsByFilter(array $arFilter): void
    {
        $dbMessages = QueueMessageTable::getList([
            "filter" => $arFilter,
            "select" => ["ID"]
        ]);

        $listIDsToDelete = [];
        while ($message = $dbMessages->fetch()) {
            $listIDsToDelete[] = $message["ID"];
        }

        $this->dropRowsByIDs($listIDsToDelete);
    }

    public function getCountMessages(): int
    {
        return QueueMessageTable::getCount();
    }

    public function getPageMessages($page, $size, $arFilter = []): array
    {
        $dbMessage = QueueMessageTable::getList([
            'select' => ['*'],
            'order' => ['ID' => 'ASC'],
            'limit' => $size,
            'offset' => $page,
        ]);

        $arResult = [];
        while ($arMessage = $dbMessage->fetch()) {
            $arResult[] = $arMessage;
        }

        return $arResult;
    }
}