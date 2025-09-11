<?php

namespace Design2u\Syncms\DB\Services;

use Design2u\Syncms\DB\ORM\TempWebhooksTable;
use Design2u\Syncms\Services\Collection;

class TempWebhooks
{
    public function countAllTempWebhooks(): int
    {
        $listTempWebhooks = TempWebhooksTable::getList([])->fetchAll();

        return $listTempWebhooks ? count($listTempWebhooks) : 0;
    }

    public function addNewWebhooks(string $hrefWebhook)
    {
        $uuidWebhook = Collection::collect(explode('/', $hrefWebhook))->first();

        return TempWebhooksTable::add([
            "HOOK_ID" => $uuidWebhook
        ]);
    }

    public function getAllTempWebhooks(): array
    {
        $arReturn = [];

        $rawWebhooks = TempWebhooksTable::getList()->fetchAll();

        if (!empty($rawWebhooks)) {
            $arReturn = Collection::collect($rawWebhooks)->map(function ($arTempWebhook) {
                return $arTempWebhook['HOOK_ID'];
            })->toArray();
        }

        return $arReturn;
    }

    public function dropTempWebhook($hrefWebhook)
    {
        $uuidWebhook = Collection::collect(explode('/', $hrefWebhook))->first();

        $webhook = TempWebhooksTable::getList([
            "filter" => [
                "HOOK_ID" => $uuidWebhook
            ]
        ])->fetch();

        return TempWebhooksTable::delete($webhook['HOOK_ID']);
    }
}