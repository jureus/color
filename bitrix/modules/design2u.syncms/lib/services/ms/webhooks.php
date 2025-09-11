<?php

namespace Design2u\Syncms\Services\MS;

use Bitrix\Main\Config\Option;
use Bitrix\Main\Context;
use Design2u\Syncms\Helper;
use Design2u\Syncms\MS\Endpoints\Webhook;
use Design2u\Syncms\MS\MSConnect;

class Webhooks
{
    public static function getWebhookEndpoints(array $arServer = []): array
    {
        $basePartWebhookUrl = '/bitrix/services/main/ajax.php?action=design2u:syncms.WebhooksEntryPoints.';
        $fullSiteDomain = Helper::getFullDomainByPriority();

        return [
            'basePartWebhookUrl' => $fullSiteDomain . $basePartWebhookUrl,
            'ordersEndpoint' => $fullSiteDomain . "/bitrix/services/design2u.syncms/webhook_order.php",
            "productsEndpoint" => $fullSiteDomain . "/bitrix/services/design2u.syncms/webhook_product.php"
        ];
    }

    public static function findTargetWebhook(array $listWebhooks, string $entityType, string $action, string $url): string
    {
        $result = array_filter($listWebhooks, function ($msWebhook) use ($entityType, $action, $url) {
            return ($msWebhook['entityType'] == $entityType) && ($msWebhook['action'] == $action) && ($msWebhook['url'] == $url);
        });

        if (empty($result)) {
            return '';
        } else {
            return key($result);
        }
    }

    public static function getDictionaryAllHooks(array $arServer): array
    {
        [
            'ordersEndpoint' => $ordersEndpoint,
            "productsEndpoint" => $productsEndpoint,
            "basePartWebhookUrl" => $basePartWebhookUrl
        ] = self::getWebhookEndpoints($arServer);

        return [
            "hook_customerorder_CREATE" => [
                'action' => 'CREATE',
                'entityType' => 'customerorder',
                'endpoint' => $ordersEndpoint
            ],
            "hook_customerorder_UPDATE" => [
                'action' => 'UPDATE',
                'entityType' => 'customerorder',
                'endpoint' => $ordersEndpoint
            ],
            "hook_paymentin_CREATE" => [
                'action' => 'CREATE',
                'entityType' => 'paymentin',
                'endpoint' => $ordersEndpoint
            ],
            "hook_paymentin_UPDATE" => [
                'action' => 'UPDATE',
                'entityType' => 'paymentin',
                'endpoint' => $ordersEndpoint
            ],
            "hook_cashin_CREATE" => [
                'action' => 'CREATE',
                'entityType' => 'cashin',
                'endpoint' => $ordersEndpoint
            ],
            "hook_cashin_UPDATE" => [
                'action' => 'UPDATE',
                'entityType' => 'cashin',
                'endpoint' => $ordersEndpoint
            ],
            "hook_product_CREATE" => [
                'action' => 'CREATE',
                'entityType' => 'product',
                'endpoint' => $productsEndpoint
            ],
            "hook_product_UPDATE" => [
                'action' => 'UPDATE',
                'entityType' => 'product',
                'endpoint' => $productsEndpoint
            ],
            "hook_bundle_CREATE" => [
                'action' => 'CREATE',
                'entityType' => 'bundle',
                'endpoint' => $productsEndpoint
            ],
            "hook_bundle_UPDATE" => [
                'action' => 'UPDATE',
                'entityType' => 'bundle',
                'endpoint' => $productsEndpoint
            ],
            "hook_enter_CREATE" => [
                'action' => 'CREATE',
                'entityType' => 'enter',
                'endpoint' => $productsEndpoint
            ],
            "hook_enter_UPDATE" => [
                'action' => 'UPDATE',
                'entityType' => 'enter',
                'endpoint' => $productsEndpoint
            ],
            "hook_processing_CREATE" => [
                'action' => 'CREATE',
                'entityType' => 'processing',
                'endpoint' => $productsEndpoint
            ],
            "hook_processing_UPDATE" => [
                'action' => 'UPDATE',
                'entityType' => 'processing',
                'endpoint' => $productsEndpoint
            ],
            "hook_processingorder_CREATE" => [
                'action' => 'CREATE',
                'entityType' => 'processingorder',
                'endpoint' => $productsEndpoint
            ],
            "hook_processingorder_UPDATE" => [
                'action' => 'UPDATE',
                'entityType' => 'processingorder',
                'endpoint' => $productsEndpoint
            ],
            "hook_move_CREATE" => [
                'action' => 'CREATE',
                'entityType' => 'move',
                'endpoint' => $productsEndpoint
            ],
            "hook_move_UPDATE" => [
                'action' => 'UPDATE',
                'entityType' => 'move',
                'endpoint' => $productsEndpoint
            ],
            "hook_retailsalesreturn_CREATE" => [
                'action' => 'CREATE',
                'entityType' => 'retailsalesreturn',
                'endpoint' => $productsEndpoint
            ],
            "hook_retailsalesreturn_UPDATE" => [
                'action' => 'UPDATE',
                'entityType' => 'retailsalesreturn',
                'endpoint' => $productsEndpoint
            ],
            "hook_retaildemand_CREATE" => [
                'action' => 'CREATE',
                'entityType' => 'retaildemand',
                'endpoint' => $productsEndpoint
            ],
            "hook_retaildemand_UPDATE" => [
                'action' => 'UPDATE',
                'entityType' => 'retaildemand',
                'endpoint' => $productsEndpoint
            ],
            "hook_demand_CREATE" => [
                'action' => 'CREATE',
                'entityType' => 'demand',
                'endpoint' => $basePartWebhookUrl . "demandCreate"
            ],
            "hook_demand_UPDATE" => [
                'action' => 'UPDATE',
                'entityType' => 'demand',
                'endpoint' => $basePartWebhookUrl . "demandUpdate"
            ],
            "hook_purchaseorder_CREATE" => [
                'action' => 'CREATE',
                'entityType' => 'purchaseorder',
                'endpoint' => $productsEndpoint
            ],
            "hook_purchaseorder_UPDATE" => [
                'action' => 'UPDATE',
                'entityType' => 'purchaseorder',
                'endpoint' => $productsEndpoint
            ],
            "hook_loss_CREATE" => [
                'action' => 'CREATE',
                'entityType' => 'loss',
                'endpoint' => $productsEndpoint
            ],
            "hook_loss_UPDATE" => [
                'action' => 'UPDATE',
                'entityType' => 'loss',
                'endpoint' => $productsEndpoint
            ],
            "hook_supply_CREATE" => [
                'action' => 'CREATE',
                'entityType' => 'supply',
                'endpoint' => $productsEndpoint
            ],
            "hook_supply_UPDATE" => [
                'action' => 'UPDATE',
                'entityType' => 'supply',
                'endpoint' => $productsEndpoint
            ],
            "hook_salesreturn_CREATE" => [
                'action' => 'CREATE',
                'entityType' => 'salesreturn',
                'endpoint' => $productsEndpoint
            ],
            "hook_salesreturn_UPDATE" => [
                'action' => 'UPDATE',
                'entityType' => 'salesreturn',
                'endpoint' => $productsEndpoint
            ],
            "hook_purchasereturn_CREATE" => [
                'action' => 'CREATE',
                'entityType' => 'purchasereturn',
                'endpoint' => $productsEndpoint
            ],
            "hook_purchasereturn_UPDATE" => [
                'action' => 'UPDATE',
                'entityType' => 'purchasereturn',
                'endpoint' => $productsEndpoint
            ],
            "hook_productfolder_CREATE" => [
                'action' => 'CREATE',
                'entityType' => 'productfolder',
                'endpoint' => $productsEndpoint
            ],
            "hook_productfolder_UPDATE" => [
                'action' => 'UPDATE',
                'entityType' => 'productfolder',
                'endpoint' => $productsEndpoint
            ],
            "hook_service_CREATE" => [
                'action' => 'CREATE',
                'entityType' => 'service',
                'endpoint' => $basePartWebhookUrl . "serviceCreate"
            ],
            "hook_service_UPDATE" => [
                'action' => 'UPDATE',
                'entityType' => 'service',
                'endpoint' => $basePartWebhookUrl . "serviceUpdate"
            ],
        ];
    }

    public static function createHashWebhookByParams(string $url = '', string $action = '', string $entity = ''): string
    {
        return implode("_", [$url, $action, $entity]);
    }

    public static function getFormatListWebhooksMS($msConnect, $fullDomain): array
    {
        $arFullDomain = parse_url($fullDomain);

        $rawListWebhooksMS = (new Webhook($msConnect))
            ->jsonGet()
            ->getResponseField('rows');

        $formatListWebhooksMS = [];

        foreach ($rawListWebhooksMS as $msWebhook) {
            if (preg_match('/' . $arFullDomain['host'] . '\//', $msWebhook['url'])) {
                $formatListWebhooksMS[$msWebhook['id']] = [
                    'url' => $msWebhook['url'],
                    'entityType' => $msWebhook['entityType'],
                    'action' => $msWebhook['action'],
                ];
            }
        }

        return $formatListWebhooksMS;
    }

    public static function checkAndCreate(array $arServer)
    {
        $fullSiteDomain = Helper::getFullDomainByPriority();

        $msLogin = Option::get(Helper::MODULE_ID, "aprixit_login");
        $msPass = Option::get(Helper::MODULE_ID, "aprixit_pass");

        $dictionaryHashWebhooks = self::getDictionaryAllHooks($arServer);

        $listAllSettingsModule = Option::getForModule(Helper::MODULE_ID);

        $msConnect = new MSConnect([
            'login' => $msLogin,
            'password' => $msPass,
        ]);

        $formatListWebhooksMS = self::getFormatListWebhooksMS($msConnect, $fullSiteDomain);

        $needAddWebhooks = [];

        foreach ($dictionaryHashWebhooks as $hashNeedWebhook => $arAction) {
            $targetIDMSWebhook = self::findTargetWebhook($formatListWebhooksMS, $arAction['entityType'], $arAction['action'], $arAction['endpoint']);

            if (
                isset($listAllSettingsModule[$hashNeedWebhook]) &&
                $listAllSettingsModule[$hashNeedWebhook] &&
                !empty($formatListWebhooksMS[$listAllSettingsModule[$hashNeedWebhook]]) &&
                !empty($targetIDMSWebhook)
            ) {
                continue;

            } elseif (
                (!isset($listAllSettingsModule[$hashNeedWebhook]) ||
                    !$listAllSettingsModule[$hashNeedWebhook]) && $targetIDMSWebhook
            ) {
                Option::set(Helper::MODULE_ID, $hashNeedWebhook, $targetIDMSWebhook);


            } elseif (isset($listAllSettingsModule[$hashNeedWebhook]) &&
                $listAllSettingsModule[$hashNeedWebhook] &&
                !$targetIDMSWebhook
            ) {
                Option::delete(Helper::MODULE_ID, [
                    'name' => $hashNeedWebhook
                ]);

                $needAddWebhooks[$hashNeedWebhook] = [
                    'url' => $dictionaryHashWebhooks[$hashNeedWebhook]['endpoint'],
                    'entityType' => $dictionaryHashWebhooks[$hashNeedWebhook]['entityType'],
                    'action' => $dictionaryHashWebhooks[$hashNeedWebhook]['action'],
                ];
            } else {
                $needAddWebhooks[$hashNeedWebhook] = [
                    'url' => $dictionaryHashWebhooks[$hashNeedWebhook]['endpoint'],
                    'entityType' => $dictionaryHashWebhooks[$hashNeedWebhook]['entityType'],
                    'action' => $dictionaryHashWebhooks[$hashNeedWebhook]['action'],
                ];
            }
        }

        foreach ($formatListWebhooksMS as $idMSWebhook => $arMSWebhook) {
            if (!self::checkWebhookInTheSiteDictionary(
                $arMSWebhook['url'],
                $arMSWebhook['action'],
                $arMSWebhook['entityType'],
                $dictionaryHashWebhooks
            )) {
                self::deleteWebhookByID($idMSWebhook);
            }
        }

        if (!empty($needAddWebhooks)) {
            $response = (new Webhook($msConnect))
                ->setAllBodyFields(array_values($needAddWebhooks))
                ->jsonPost()
                ->getResponse();

            $formatNewWebhooksHash = [];
            foreach ($response as $msNewWebhook) {
                $hashMSWebhook = self::createHashWebhookByParams($msNewWebhook['url'], $msNewWebhook['action'], $msNewWebhook['entityType']);
                $formatNewWebhooksHash[$hashMSWebhook] = $msNewWebhook['id'];
            }

            foreach ($needAddWebhooks as $codeOption => $arWebhook) {
                $hashSiteWebhook = self::createHashWebhookByParams($arWebhook["url"], $arWebhook["action"], $arWebhook["entityType"]);
                if (isset($formatNewWebhooksHash[$hashSiteWebhook])) {
                    Option::set(Helper::MODULE_ID, $codeOption, $formatNewWebhooksHash[$hashSiteWebhook]);
                }
            }
        }
    }

    private static function checkWebhookInTheSiteDictionary(
        $msUrl,
        $msAction,
        $msEntityCode,
        $dictionaryHashWebhooks
    ) {
        $arPathSource = parse_url($msUrl);
        $isFindWebhook = false;

        foreach ($dictionaryHashWebhooks as $arTemplateWebhook) {
            $arPathTemplate = parse_url($arTemplateWebhook['endpoint']);
            if ($arTemplateWebhook["action"] == $msAction &&
            $arTemplateWebhook["entityType"] == $msEntityCode &&
            $arPathTemplate['path'] == $arPathSource['path']) {
                $isFindWebhook = true;
                break;
            }
        }

        return $isFindWebhook;
    }

    private static function deleteWebhookByID($webhookID)
    {
        return Webhook::createByDefaultConnection()
            ->setPersonalPartHref($webhookID)
            ->jsonDelete()
            ->getResponse();
    }
}