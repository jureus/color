<?php

namespace Design2u\Syncms\Controller;

use Bitrix\Main\Config\Option;
use Bitrix\Main\Engine\Controller;
use Design2u\Syncms\DB\ORM\QueueMessageTable;
use Design2u\Syncms\DB\Services\TempWebhooks;
use Design2u\Syncms\Helper;
use Design2u\Syncms\Site\Options;

class Debugging extends Controller
{
    public function getDebugInfoAction(): array
    {
        $tempWebhooksService = new TempWebhooks();

        return [
            "limitListTempWebhooks" => Option::get(Helper::MODULE_ID, "aprixit_sync_count_worked_webhooks"),
            "countAllWebhooks" => $tempWebhooksService->countAllTempWebhooks(),
            "listTempWebhooks" => $tempWebhooksService->getAllTempWebhooks(),
            "stepCycleSynchronization" => (int) Option::get(Helper::MODULE_ID, "aprixit_sync_start_prod"),

            "productsSyncMeta" => Options::getJson('productsSyncMeta'),
            "productSectionNumber" => Option::get(Helper::MODULE_ID, "productSectionNumber", 0),
            "bundlesSynchMetaResponse" => Options::getJson("bundlesSynchMetaResponse"),
            "bundlesSynchSectionPosition" => Option::get(Helper::MODULE_ID, 'bundlesSynchSectionPosition', 0),
            "quantityProductFolderPosition" => Option::get(Helper::MODULE_ID, "quantityProductFolderPosition", 0),
            "quantityNextHref" => Option::get(Helper::MODULE_ID, "quantityNextHref"),
            "imageSynchMetaResponse" => Options::getJson("imageSynchMetaResponse"),
            "imageSynchSectionPosition" => Option::get(Helper::MODULE_ID, 'imageSynchSectionPosition', 0),
            "queueMainCount" => (int) QueueMessageTable::getCount()
        ];
    }

    public function configureActions()
    {
        return [
            'getDebugInfoAction' => [],
        ];
    }
}