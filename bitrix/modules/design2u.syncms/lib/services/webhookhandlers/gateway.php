<?php

namespace Design2u\Syncms\Services\WebhookHandlers;

use Bitrix\Main\Loader;
use Bitrix\Main\Request;
use Bitrix\Main\Config\Option;
use Design2u\Syncms\Configurations\Handlers as HandlersConfig;
use Design2u\Syncms\Controller\WebhooksEntryPoints;
use Design2u\Syncms\Helper;
use Design2u\Syncms\Logger\ProductLogger;
use Bitrix\Main\EventManager;

class Gateway
{
    private Request $httpRequest;
    private string $modeWebhookSync;

    public function __construct(Request $request)
    {
        $this->httpRequest = $request;
        $this->modeWebhookSync = (new HandlersConfig())->getModeWebhookHandlers();
    }

    public function asyncProcess(): void
    {
        WebhooksEntryPoints::addWebhookToQueueByRequest($this->httpRequest);
    }

    /*public function includeModules(): void
    {
        if (!Loader::includeModule("catalog")) {
            throw new \Exception("Module catalog not found");
        }

        if (!Loader::includeModule("sale")) {
            throw new \Exception("Module sale not found");
        }
    }*/

    public function syncProcess(): void
    {
        $this->httpRequest->decodeJson();
        $requestWebhookEvents = $this->httpRequest->getJsonList()->get('events');

        if (\AprixitSyncProps::CheckStartWebhookProducts() && \CAprixitPropsDB::CheckMaxCountWebhooks() && \CAprixitPropsDB::CheckMultipleWebhooks($requestWebhookEvents)) {
            foreach ($requestWebhookEvents as $event) {
                $hrefEvent = $event['meta']['href'];
                $typeEntityEvent = $event['meta']['type'];
                $eventAction = $event['action'];

                if (str_contains($hrefEvent, 'online.moysklad.ru')) {
                    $hrefEvent = str_replace('online.moysklad.ru', 'api.moysklad.ru', $hrefEvent);
                }
                if (\CAprixitHelp::CheckNotWorkedHook($hrefEvent)) {
                    \CAprixitPropsDB::SetTempWebhooks($hrefEvent);

                    HandlersFactory::getHandler($typeEntityEvent, $hrefEvent, $eventAction)->handle();

                    try {
                        $eventHandlers = EventManager::getInstance()
                            ->findEventHandlers(
                                Helper::MODULE_ID,
                                "OnPostWebhookProcessing"
                            );
                        foreach ($eventHandlers as $handler) {
                            ExecuteModuleEventEx($handler, [$hrefEvent, $event['action'], $typeEntityEvent]);
                        }
                    } catch (\Throwable $exception) {
                        $isCollectDetailLogs = Option::get(Helper::MODULE_ID, 'isCollectDetailLogs', 0);
                        $productLogger = new ProductLogger($_SERVER['DOCUMENT_ROOT'], !!$isCollectDetailLogs);
                        $productLogger->info('Error php: ' . $exception->getMessage());
                        $productLogger->info('Trace error: ' . $exception->getTraceAsString());
                    }

                    \CAprixitPropsDB::ClearTempWebhook($hrefEvent);
                }
            }
        }
    }

    public function process(): void
    {
        if ($this->modeWebhookSync == 'deferred') {
           $this->asyncProcess();

           return;
        }

//        $this->includeModules();
        $this->syncProcess();
    }
}