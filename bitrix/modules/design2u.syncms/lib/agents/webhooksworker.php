<?php

namespace Design2u\Syncms\Agents;

use Bitrix\Main\Application;
use Bitrix\Main\Config\Option;
use Bitrix\Main\EventManager;
use Bitrix\Main\Localization\Loc;
use Design2u\Syncms\Helper;
use Design2u\Syncms\Logger\SettingLogger;
use Design2u\Syncms\Services\Collection;
use Design2u\Syncms\Services\MS\Webhooks;
use Design2u\Syncms\Services\Queue\WebhooksQueue;
use Design2u\Syncms\Services\WebhookHandlers\HandlersFactory;

class WebhooksWorker
{
    public static function handleWebhooks(): string
    {
        $mutexFlag = Option::get(Helper::MODULE_ID, "webhooksWorkerMutexFlag", "N");
        if ($mutexFlag == 'Y') {
            $mutexTimer = Option::get(Helper::MODULE_ID, "webhooksWorkerMutexTimer", 0);
            if ($mutexTimer > 20) {
                Option::set(Helper::MODULE_ID, "webhooksWorkerMutexTimer", 0);
                Option::set(Helper::MODULE_ID, "webhooksWorkerMutexFlag", "N");
            } else {
                Option::set(Helper::MODULE_ID, "webhooksWorkerMutexTimer", ++$mutexTimer);
            }

            return '\Design2u\Syncms\Agents\WebhooksWorker::handleWebhooks();';
        }

        Option::set(Helper::MODULE_ID, "webhooksWorkerMutexFlag", "Y");

        global $USER;
        if(!is_object($USER)) {
            $USER = new \CUser();
        }

        $isCollectDetailLog = (bool)Option::get(Helper::MODULE_ID, 'isCollectDetailLogs', 0);
        $settingsLogger = new SettingLogger(Application::getDocumentRoot(), $isCollectDetailLog);
        $settingsLogger->infoDetail(Loc::getMessage("BEGIN_WEBHOOKS_WORKER"));

        try {
            $countProcessWebhooks = (int)Option::get(Helper::MODULE_ID, "countProcessWebhooksInWorker", 300);
            $webhooksQueueService = new WebhooksQueue();
            $webhooksQueueService->checkAndRestoreQueueTable();
            $listWebhooks = $webhooksQueueService->getListByCount($countProcessWebhooks);

            $rawDictionaryWebhooks = Webhooks::getDictionaryAllHooks([]);

            $listValidEntities = array_unique(Collection::collect($rawDictionaryWebhooks)->map(function ($arWebhook) {
                return $arWebhook['entityType'];
            })->values()->toArray());

            if (!empty($listWebhooks)) {
                foreach ($listWebhooks as $webhook) {
                    if (in_array($webhook["ENTITY"], $listValidEntities)) {
                        $resultUpdate = HandlersFactory::getHandler($webhook["ENTITY"], $webhook["HREF"], $webhook["ACTION"])->handle();

                        if ($resultUpdate) {
                            $webhooksQueueService->dropWebhookRowByID($webhook["ID"]);
                        }
                    } else {
                        $webhooksQueueService->dropWebhookRowByID($webhook["ID"]);
                    }

                    $eventHandlers = EventManager::getInstance()
                        ->findEventHandlers(
                            Helper::MODULE_ID,
                            "OnPostWebhookProcessing"
                        );
                    foreach ($eventHandlers as $event) {
                        ExecuteModuleEventEx($event, [$webhook["HREF"], $webhook["ACTION"], $webhook["ENTITY"]]);
                    }
                }
            }

            $settingsLogger->infoDetail(Loc::getMessage("END_WEBHOOKS_WORKER"));
        } catch (\Throwable $exception) {
            $settingsLogger->infoDetail(Loc::getMessage("ERROR_WEBHOOKS_WORKER_MESSAGE", [
                "#MESSAGE#" => $exception->getMessage()
            ]));
        }

        Option::set(Helper::MODULE_ID, "webhooksWorkerMutexTimer", 0);
        Option::set(Helper::MODULE_ID, "webhooksWorkerMutexFlag", "N");

        return '\Design2u\Syncms\Agents\WebhooksWorker::handleWebhooks();';
    }
}