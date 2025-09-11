<?php

namespace Design2u\Syncms\Controller;

use _PHPStan_4c4f22f13\Nette\Neon\Exception;
use Bitrix\Main\Application;
use Bitrix\Main\Config\Option;
use Bitrix\Main\Engine\Controller;
use Bitrix\Main\Type\DateTime;
use Design2u\Syncms\Helper;
use Design2u\Syncms\Logger\SettingLogger;
use Design2u\Syncms\MS\Endpoints\Webhook;
use Design2u\Syncms\MS\MSConnect;
use Bitrix\Main\Localization\Loc;
use Design2u\Syncms\Services\MS\Webhooks as WebhooksService;
use Design2u\Syncms\Site\Agent;

class Webhooks extends Controller
{
    use HasSettingsLogger;

    public function getListDBWebhooks(): array
    {
        $listAllSettings = Option::getForModule(Helper::MODULE_ID);
        $listIDWebhooks = [];

        if (!empty($listAllSettings)) {
            foreach ($listAllSettings as $codeSetting => $idWebhook) {
                $arMatch = [];
                if (preg_match(Helper::WEBHOOK_SETTING_NAME_PATTERN, $codeSetting, $arMatch)) {
                    $listIDWebhooks[$codeSetting] = $idWebhook;
                }
            }
        }

        return $listIDWebhooks;
    }

    public function getAllSettings(): array
    {
        $listIDWebhooks = $this->getListDBWebhooks();

        $mainDomain = Helper::getFullDomainByPriority();

        $countWebhooks = Option::get(
            Helper::MODULE_ID,
            "aprixit_sync_count_worked_webhooks",
            5
        );

        $isMultipleWebhooks = !!Option::get(
            Helper::MODULE_ID,
            "aprixit_sync_check_multiple_webhooks",
            0
        );

        $modWebhookSync = Option::get(
            Helper::MODULE_ID,
            "modWebhookSync",
            "deferred"
        );

        $countProcessWebhooksInWorker = (int) Option::get(
            Helper::MODULE_ID,
            "countProcessWebhooksInWorker",
            300
        );

        if (!empty($listIDWebhooks)) {
            $loginMS = Option::get(Helper::MODULE_ID, 'aprixit_login', '');
            $passwordMS = Option::get(Helper::MODULE_ID, 'aprixit_pass', '');

            $msConnect = new MSConnect([
                'login' => $loginMS,
                'password' => $passwordMS
            ]);

            $webhook = new Webhook($msConnect);
            $response = $webhook
                ->setFilter([
                    'id' => array_filter(array_values($listIDWebhooks))
                ])
                ->jsonGet()
                ->getResponseField('rows');

            $formatMSItems = [];
            foreach ($response as $msItem) {
                $formatMSItems[$msItem['id']] = $msItem;
            }

            $orderWebhooks = [
                "customerorder_CREATE" => [],
                "customerorder_UPDATE" => [],
                "paymentin_CREATE" => [],
                "paymentin_UPDATE" => [],
                "cashin_CREATE" => [],
                "cashin_UPDATE" => [],
                "demandorder_CREATE" => [],
                "demandorder_UPDATE" => [],
                "counterparty_UPDATE" => []
            ];

            foreach ($orderWebhooks as $hash => &$arInfo) {
                if (isset($listIDWebhooks['hook_' . $hash])) {
                    $idHook = $listIDWebhooks['hook_' . $hash];
                    $arMsHook = !empty($formatMSItems[$idHook]) ? $formatMSItems[$idHook] : [];
                    $arMsHook['title'] = Loc::getMessage(strtoupper('hook_' . $hash));
                    $arInfo = $arMsHook;
                }
            }

            $productWebhooks = [
                "product_CREATE" => [],
                "product_UPDATE" => [],
                "bundle_CREATE" => [],
                "bundle_UPDATE" => [],
                "enter_CREATE" => [],
                "enter_UPDATE" => [],
                "supply_CREATE" => [],
                "supply_UPDATE" => [],
                "purchasereturn_CREATE" => [],
                "purchasereturn_UPDATE" => [],
                "salesreturn_CREATE" => [],
                "salesreturn_UPDATE" => [],
                "loss_CREATE" => [],
                "loss_UPDATE" => [],
                "move_CREATE" => [],
                "move_UPDATE" => [],
                "processing_CREATE" => [],
                "processing_UPDATE" => [],
                "processingorder_CREATE" => [],
                "processingorder_UPDATE" => [],
                "purchaseorder_CREATE" => [],
                "purchaseorder_UPDATE" => [],
                "demand_CREATE" => [],
                "demand_UPDATE" => [],
                "retaildemand_CREATE" => [],
                "retaildemand_UPDATE" => [],
                "retailsalesreturn_CREATE" => [],
                "retailsalesreturn_UPDATE" => [],
                "productfolder_CREATE" => [],
                "productfolder_UPDATE" => [],
                "service_CREATE" => [],
                "service_UPDATE" => []
            ];

            foreach ($productWebhooks as $hash => &$arInfo) {
                if (isset($listIDWebhooks['hook_' . $hash])) {
                    $idHook = $listIDWebhooks['hook_' . $hash];
                    $arMsHook = !empty($formatMSItems[$idHook]) ? $formatMSItems[$idHook] : [];
                    $arMsHook['title'] = Loc::getMessage(strtoupper('hook_' . $hash));
                    $arInfo = $arMsHook;
                }
            }

            return [
                'modWebhookSync' => $modWebhookSync,
                'countProcessWebhooksInWorker' => $countProcessWebhooksInWorker,
                'mainDomain' => $mainDomain,
                'isWebhooksUpload' => !empty($listIDWebhooks),
                'webhooksOrders' => array_filter($orderWebhooks, function ($hook) {
                    return $hook['id'];
                }),
                'webhooksProduct' => array_filter($productWebhooks, function ($hook) {
                    return $hook['id'];
                }),
                'countWebhooks' => $countWebhooks,
                'isMultipleWebhooks' => $isMultipleWebhooks,
            ];
        }

        return [
            'modWebhookSync' => $modWebhookSync,
            'countProcessWebhooksInWorker' => $countProcessWebhooksInWorker,
            'mainDomain' => $mainDomain,
            'isWebhooksUpload' => !empty($listIDWebhooks),
            'countWebhooks' => $countWebhooks,
            'isMultipleWebhooks' => $isMultipleWebhooks,
        ];
    }

    public function getSettingsWebhooksAction()
    {
        return array_merge(
            ["syncIndicator" => \AprixitSyncProps::CheckStartWebhookProducts() ? ["code" => 'enabledProductSync', 'color' => 'green'] : ["code" => 'disabledProductSync', 'color' => 'red']],
            $this->getAllSettings()
        );
    }

    public function checkAndCreateWebhooksAction(): array
    {
        WebhooksService::checkAndCreate($_SERVER);

        $this->infoSettingsLogWithUser("CHECK_AND_CREATE_WEBHOOKS_COMPLETE");

        return array_merge(
            ["syncIndicator" => \AprixitSyncProps::CheckStartWebhookProducts() ? ["code" => 'enabledProductSync', 'color' => 'green'] : ["code" => 'disabledProductSync', 'color' => 'red']],
            $this->getAllSettings()
        );
    }

    public function saveSettingsAction(array $params): array
    {
        Option::set(
            Helper::MODULE_ID,
            "aprixit_sync_count_worked_webhooks",
            ($params['syncCountWorkedWebhooks'] == 0 ? 5 : abs($params['syncCountWorkedWebhooks']))
        );

        Option::set(
            Helper::MODULE_ID,
            "aprixit_sync_check_multiple_webhooks",
            ($params['syncCheckMultipleWebhooks'] == 1 ? 1 : 0)
        );

        Option::set(
            Helper::MODULE_ID,
            "webhookSiteDomain",
            (!empty($params['siteDomain']) ? $params['siteDomain'] : Helper::getCalculateSiteDomain())
        );

        Option::set(Helper::MODULE_ID,
            "modWebhookSync",
            (!empty($params["modWebhookSync"]) ? $params['modWebhookSync'] : "directly")
        );

        Option::set(Helper::MODULE_ID,
            "countProcessWebhooksInWorker",
            (!empty($params["countProcessWebhooksInWorker"]) ? $params['countProcessWebhooksInWorker'] : 300)
        );

        if ($params['orderWebhooks'] || $params['productsWebhooks']) {
            $arBodyUpdate = array_merge(
                array_values(array_map(function ($hook) {
                    return [
                        'meta' => $hook['meta'],
                        'url' => $hook['url']
                    ];
                }, $params['orderWebhooks'])),
                array_values(array_map(function ($hook) {
                    return [
                        'meta' => $hook['meta'],
                        'url' => $hook['url']
                    ];
                }, $params['productsWebhooks']))
            );

            $loginMS = Option::get(Helper::MODULE_ID, 'aprixit_login', '');
            $passwordMS = Option::get(Helper::MODULE_ID, 'aprixit_pass', '');

            $msConnect = new MSConnect([
                'login' => $loginMS,
                'password' => $passwordMS
            ]);

            $webhook = new Webhook($msConnect);

            $responseRequest = $webhook
                ->setAllBodyFields($arBodyUpdate)
                ->jsonPost()
                ->getResponse();
        }

        $this->infoSettingsLogWithUser("SAVE_WEBHOOKS_SETTINGS_TO_LOG");

        return array_merge(
            ["syncIndicator" => \AprixitSyncProps::CheckStartWebhookProducts() ? ["code" => 'enabledProductSync', 'color' => 'green'] : ["code" => 'disabledProductSync', 'color' => 'red']],
            $this->getAllSettings(),
            ['responseUpdate' => $responseRequest]
        );
    }

    public function getAllWebhooksMS(): array
    {
        $loginMS = Option::get(Helper::MODULE_ID, 'aprixit_login', '');
        $passwordMS = Option::get(Helper::MODULE_ID, 'aprixit_pass', '');

        $msConnect = new MSConnect([
            'login' => $loginMS,
            'password' => $passwordMS
        ]);

        $msWebhook = new Webhook($msConnect);
        $listWebhooksMS = $msWebhook
            ->jsonGet()
            ->getResponseField('rows');

        $formatListWebhooks = array_map(function ($webhook) {
            return [
                'id' => $webhook['id'],
                'url' => $webhook['url'],
                'entity' => $webhook['entityType'],
                'action' => $webhook['action'],
                "meta" => $webhook['meta'],
                "isEnabled" => $webhook["enabled"],
                "isChecked" => false
            ];
        }, $listWebhooksMS);

        return [
            'listWebhooksMS' => $formatListWebhooks
        ];
    }

    public function uploadAllWebhooksAction(): array
    {
        return $this->getAllWebhooksMS();
    }

    public function deleteMSWebhookAction(array $params): array
    {
        $loginMS = Option::get(Helper::MODULE_ID, 'aprixit_login', '');
        $passwordMS = Option::get(Helper::MODULE_ID, 'aprixit_pass', '');

        $msConnect = new MSConnect([
            'login' => $loginMS,
            'password' => $passwordMS
        ]);

        $msWebhooks = new Webhook($msConnect);

        $bodyForDelete = [
            [
                'meta' => $params['metaDeleteWebhook']
            ]
        ];

        $msWebhooks
            ->setPersonalPartHref('delete')
            ->setAllBodyFields($bodyForDelete)
            ->jsonPost()
            ->getResponse();

        // Удаляем свойства для вебхуков
        $idWebhook = $params['idWebhook'];
        $allOptions = Option::getForModule(Helper::MODULE_ID);
        $listOptionsForDelete = array_filter($allOptions, function ($optionLine) use ($idWebhook) {
            return $optionLine === $idWebhook;
        });

        foreach ($listOptionsForDelete as $codeOption => $lineOption) {
            if (preg_match(Helper::WEBHOOK_SETTING_NAME_PATTERN, $codeOption)) {
                Option::delete(Helper::MODULE_ID, [
                    "name" => $codeOption
                ]);
            }
        }

        $this->infoSettingsLogWithUser("DELETE_WEBHOOK", [
            "#WEBHOOK_HREF#" => $params['metaDeleteWebhook']['href']
        ]);

        return array_merge(
            ["syncIndicator" => \AprixitSyncProps::CheckStartWebhookProducts() ? ["code" => 'enabledProductSync', 'color' => 'green'] : ["code" => 'disabledProductSync', 'color' => 'red']],
            $this->getAllWebhooksMS(),
            $this->getAllSettings()
        );
    }

    public function groupDeleteMSWebhookAction(array $params): array
    {
        $loginMS = Option::get(Helper::MODULE_ID, 'aprixit_login', '');
        $passwordMS = Option::get(Helper::MODULE_ID, 'aprixit_pass', '');

        $msConnect = new MSConnect([
            'login' => $loginMS,
            'password' => $passwordMS
        ]);

        $msWebhooks = new Webhook($msConnect);

        if (!empty($params['listDeletedWebhooks'])) {
            $bodyForDelete = array_map(function ($formatWebhook) {
                return [
                    'meta' => $formatWebhook['meta']
                ];
            }, $params['listDeletedWebhooks']);

            $msWebhooks
                ->setPersonalPartHref('delete')
                ->setAllBodyFields($bodyForDelete)
                ->jsonPost()
                ->getResponse();

            $listIDsWebhooks = array_map(function ($formatWebhook) {
                return $formatWebhook['id'];
            }, $params['listDeletedWebhooks']);


            $allOptions = Option::getForModule(Helper::MODULE_ID);
            $listOptionsForDelete = array_filter($allOptions, function ($optionLine) use ($listIDsWebhooks) {
                return in_array($optionLine, $listIDsWebhooks);
            });

            foreach ($listOptionsForDelete as $codeOption => $lineOption) {
                if (preg_match(Helper::WEBHOOK_SETTING_NAME_PATTERN, $codeOption)) {
                    Option::delete(Helper::MODULE_ID, [
                        "name" => $codeOption
                    ]);
                }
            }

            $this->infoSettingsLogWithUser("DELETE_GROUP_WEBHOOK", [
                "#WEBHOOKS_LIST_HREF#" => implode(", ", array_map(function ($formatWebhook) {
                    return $formatWebhook['meta']['href'];
                }, $params['listDeletedWebhooks']))
            ]);
        }

        return array_merge(
            ["syncIndicator" => \AprixitSyncProps::CheckStartWebhookProducts() ? ["code" => 'enabledProductSync', 'color' => 'green'] : ["code" => 'disabledProductSync', 'color' => 'red']],
            $this->getAllWebhooksMS(),
            $this->getAllSettings()
        );
    }

    public function editMSWebhookAction(array $params): array
    {
        $loginMS = Option::get(Helper::MODULE_ID, 'aprixit_login', '');
        $passwordMS = Option::get(Helper::MODULE_ID, 'aprixit_pass', '');

        $msConnect = new MSConnect([
            'login' => $loginMS,
            'password' => $passwordMS
        ]);

        $msWebhooks = new Webhook($msConnect);
        $bodyForEdit = [
            [
                'meta' => $params['meta'],
                'url' => $params["url"],
                'action' => $params["action"],
                'entityType' => $params["entity"],
            ]
        ];

        $msWebhooks
            ->setAllBodyFields($bodyForEdit)
            ->jsonPost()
            ->getResponse();

        $this->infoSettingsLogWithUser("EDIT_MS_WEBHOOK", [
            "#HREF#" => $params["meta"]["href"],
            "#URL#" => $params["url"],
            "#ACTION#" => $params["action"],
            "#ENTITY#" => $params["entity"],
        ]);

        return $this->getAllWebhooksMS();
    }

    public function createMSWebhookAction(array $params): array
    {
        $loginMS = Option::get(Helper::MODULE_ID, 'aprixit_login', '');
        $passwordMS = Option::get(Helper::MODULE_ID, 'aprixit_pass', '');

        $msConnect = new MSConnect([
            'login' => $loginMS,
            'password' => $passwordMS
        ]);

        $msWebhooks = new Webhook($msConnect);
        $bodyForEdit = [
            [
                'url' => $params["url"],
                'action' => $params["action"],
                'entityType' => $params["entity"],
            ]
        ];

        $createResponse = $msWebhooks
            ->setAllBodyFields($bodyForEdit)
            ->jsonPost()
            ->getResponse();

        $this->infoSettingsLogWithUser("CREATE_MS_WEBHOOK", [
            "#HREF#" => $createResponse[0]["meta"]["href"],
            "#URL#" => $params["url"],
            "#ACTION#" => $params["action"],
            "#ENTITY#" => $params["entity"],
        ]);

        return $this->getAllWebhooksMS();
    }

    public function preloadAgentsAction(): array
    {
        return [
            "listAgents" => (new Agent())->getFormatListAgents(),
            "schemaAgents" => Agent::getAgentsSchema()
        ];
    }

    public function reCreateAgentAction(array $params): array
    {
        $idAgent = $params['agent']['id'];
        $arAgent = \CAgent::GetList([], ['ID' => $idAgent])->Fetch();
        global $APPLICATION;

        if (isset($arAgent['ID'])) {
            $name = $arAgent['NAME'];
            $moduleName = Helper::MODULE_ID;
            $isPeriod = $arAgent['IS_PERIOD'];
            $interval = $arAgent['AGENT_INTERVAL'];
            $active = $arAgent['ACTIVE'];
            $sort = $arAgent['SORT'];
            $nextExec = (new DateTime())->add('+3 minutes')->format("d.m.Y H:i:s");

            if (\CAgent::Delete($arAgent['ID'])) {
                $idNewAgent = \CAgent::AddAgent($name, $moduleName, $isPeriod, $interval, "", $active, $nextExec, $sort);
                if ($idNewAgent) {
                    $agentsSchema = Agent::getAgentsSchema();
                    $findSchema = array_values(array_filter($agentsSchema, function ($agentSchema) use ($name)  {
                        return $agentSchema['callbackString'] == $name;
                    }));
                    if (!empty($findSchema)) {
                        Option::set(Helper::MODULE_ID, $findSchema[0]['optionCode'], $idNewAgent);
                    }
                    $this->infoSettingsLogWithUser("RECREATE_AGENT", [
                        "#ID#" => $idNewAgent,
                        "#NAME#" => $name
                    ]);
                }
            }
        }

        return [
            '$nextExec' => $nextExec,
            'dbAgent' => $arAgent,
            'params' => $params['agent'],
            'listAgents' => (new Agent())->getFormatListAgents(),
            'lastErrors' => $APPLICATION->LAST_ERROR
        ];
    }

    public function configureActions()
    {
        return [
            "deleteMSWebhook" => [],
            "groupDeleteMSWebhook" => [],
            "getSettingsWebhooks" => [],
            "checkAndCreateWebhooks" => [],
            "saveSettings" => [],
            "uploadAllWebhooks" => [],
            "editMSWebhook" => [],
            "createMSWebhook" => [],
            "preloadAgents" => [],
            "reCreateAgent" => [],
        ];
    }
}