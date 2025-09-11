<?php

namespace Design2u\Syncms\Controller;

use Bitrix\Main\Application;
use Bitrix\Main\Config\Option;
use Bitrix\Main\Context;
use Bitrix\Main\Engine\Controller;
use Bitrix\Main\EventManager;
use Bitrix\Main\HttpRequest;
use Bitrix\Main\Localization\Loc;
use Design2u\Syncms\Helper;
use Design2u\Syncms\Logger\LoggerFactory;
use Design2u\Syncms\Logger\SettingLogger;
use Design2u\Syncms\Services\Queue\WebhooksQueue;
use Design2u\Syncms\Services\WebhookHandlers\Gateway;

class WebhooksEntryPoints extends Controller
{
    public function syncDemandFromMSToSite($entityHref)
    {
        $objSyncPay = new \CSyncDemandToSite($entityHref);
        if ($objSyncPay->set_from_prop && \CAprixitHelp::CheckOrderFromDate($objSyncPay->created_date)) {
            if ($objSyncPay->DeleteAction()) {
                $objSyncPay->deleteDemandInSite();
            } else {
                $objSyncPay->setDemandToSite();
            }
        }
    }

    public function processStocksForDocument($entityHref)
    {
        (new \CSyncProducts([], false))
            ->GetAssortmentByEnter($entityHref);
    }

    public function demandCreateAction()
    {
        $this->processListWebhooks(function ($arEvent, $logger) {
            try {
                $this->processStocksForDocument($arEvent['meta']['href']);
            } catch (\Throwable $exception) {
                $logger->info(Loc::getMessage("ERROR_PROCESS_WEBHOOK", [
                    "#ERROR_LINE#" => $exception->getMessage()
                ]));
            }

            try {
                $this->syncDemandFromMSToSite($arEvent['meta']['href']);
            } catch (\Throwable $exception) {
                $logger->info(Loc::getMessage("ERROR_PROCESS_WEBHOOK", [
                    "#ERROR_LINE#" => $exception->getMessage()
                ]));
            }
        }, 'products');
    }

    public function demandUpdateAction()
    {
        $this->processListWebhooks(function ($arEvent, $logger) {
            try {
                $this->processStocksForDocument($arEvent['meta']['href']);
            } catch (\Throwable $exception) {
                $logger->info(Loc::getMessage("ERROR_PROCESS_WEBHOOK", [
                    "#ERROR_LINE#" => $exception->getMessage()
                ]));
            }

            try {
                $this->syncDemandFromMSToSite($arEvent['meta']['href']);
            } catch (\Throwable $exception) {
                $logger->info(Loc::getMessage("ERROR_PROCESS_WEBHOOK", [
                    "#ERROR_LINE#" => $exception->getMessage()
                ]));
            }
        }, 'products');
    }

    public function serviceCreateAction()
    {
        (new Gateway(Context::getCurrent()->getRequest()))->process();
    }

    public function serviceUpdateAction()
    {
        (new Gateway(Context::getCurrent()->getRequest()))->process();
    }

    public function invoiceOutCreateAction()
    {
        $this->processListWebhooks(function ($arEvent, $logger) {}, 'orders');
    }

    public function invoiceOutUpdateAction()
    {
        $this->processListWebhooks(function ($arEvent, $logger) {}, 'orders');
    }

    public function invoiceOutDeleteAction()
    {
        $this->processListWebhooks(function ($arEvent, $logger) {}, 'orders');
    }

    public static function addWebhookToQueueByRequest(HttpRequest $httpRequest): array
    {
        $isCollectDetailLogs = Option::get(Helper::MODULE_ID, 'isCollectDetailLogs', 0);
        $logger = new SettingLogger(Application::getDocumentRoot(), $isCollectDetailLogs);

        try {
            $requestID = $httpRequest->get("requestId");
            $httpRequest->decodeJson();
            $jsonRequestWebhook = $httpRequest->getJsonList()->get('events');
            $logger->info(Loc::getMessage("INCOMING_WITH_REQUEST_ID", [
                "#REQUEST_ID#" => $requestID
            ]));

            if (!empty($jsonRequestWebhook)) {
                $webhooksQueue = new WebhooksQueue();
                $webhooksQueue->checkAndRestoreQueueTable();
                foreach ($jsonRequestWebhook as $arEvent) {
                    $webhooksQueue
                        ->addNewUniqWebhookToQueue(
                            $arEvent['meta']['href'],
                            $arEvent['meta']['type'],
                            $arEvent['action'],
                            $requestID
                        );
                }
            }
        } catch (\Throwable $exception) {
            $logger->info(Loc::getMessage("ERROR_ADD_WEBHOOK_TO_QUEUE_MESSAGE", [
                "#MESSAGE#" => $exception->getMessage()
            ]));
            $logger->info(Loc::getMessage("ERROR_ADD_WEBHOOK_TO_QUEUE_SOURCE", [
                "#SOURCE#" => $exception->getFile() . ":" . $exception->getLine()
            ]));
        }

        return [];
    }

    public function processListWebhooks(callable $callback, string $logEntity)
    {
        $modWebhookSync = Option::get(
            Helper::MODULE_ID,
            "modWebhookSync",
            "deferred"
        );

        if ($modWebhookSync == 'deferred') {
            $httpRequest = Context::getCurrent()->getRequest();

            return self::addWebhookToQueueByRequest($httpRequest);
        }

        $GLOBALS['MS_WEBHOOK'] = true;
        $isCollectDetailLogs = Option::get(Helper::MODULE_ID, 'isCollectDetailLogs', 0);
        $logger = LoggerFactory::createFromEntity($logEntity, $_SERVER['DOCUMENT_ROOT'])->setIsWriteToDetailLog($isCollectDetailLogs);

        $rawJsonBody = Context::getCurrent()->getRequest();
        $rawJsonBody->decodeJson();
        $jsonRequestWebhook = $rawJsonBody->getJsonList()->get('events');

        if (!empty($jsonRequestWebhook)) {
            $logger->info(Loc::getMessage('INCOMING_MESSAGE_PROCESS_WEBHOOKS', [
                "#COUNT#" => count($jsonRequestWebhook)
            ]));
            foreach ($jsonRequestWebhook as $arEvent) {
                if (str_contains($arEvent['meta']['href'], 'online.moysklad.ru')) {
                    $arEvent['meta']['href'] = str_replace('online.moysklad.ru', 'api.moysklad.ru', $arEvent['meta']['href']);
                }

                $logger->info(Loc::getMessage("BEGIN_PROCESS_ONE_WEBHOOK", [
                    "#ACTION#" => $arEvent['action'],
                    "#ENTITY#" => $arEvent['meta']['type'],
                    "#HREF#" => $arEvent['meta']['href']
                ]));

                try {
                    $callback($arEvent, $logger);
                    $logger->info(Loc::getMessage("END_PROCESS_ONE_WEBHOOK", [
                        "#HREF#" => $arEvent['meta']['href']
                    ]));
                } catch (\Throwable $exception) {
                    $logger->info("ERROR_PROCESS_WEBHOOK", [
                        "#ERROR_LINE#" => $exception->getMessage()
                    ]);
                }

                $eventHandlers = EventManager::getInstance()
                    ->findEventHandlers(
                        Helper::MODULE_ID,
                        "OnPostWebhookProcessing"
                    );
                foreach ($eventHandlers as $event) {
                    ExecuteModuleEventEx($event, [$arEvent['meta']['href'], $arEvent['action'], $arEvent['meta']['type']]);
                }
            }
        }
    }

    public function configureActions()
    {
        return [
            "demandCreate" => [
                "prefilters" => []
            ],
            "demandUpdate" => [
                "prefilters" => []
            ],
            "invoiceOutCreate" => [
                "prefilters" => []
            ],
            "invoiceOutUpdate" => [
                "prefilters" => []
            ],
            "invoiceOutDelete" => [
                "prefilters" => []
            ],
            "serviceCreate" => [
                "prefilters" => []
            ],
            "serviceUpdate" => [
                "prefilters" => []
            ],
        ];
    }
}