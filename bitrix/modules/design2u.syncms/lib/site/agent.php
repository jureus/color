<?php

namespace Design2u\Syncms\Site;

use Design2u\Syncms\Helper;

class Agent
{
    public static function getAgentsSchema(): array
    {
        $arResult = [
            [
                'optionCode' => "aprixit_agent_products",
                'callbackString' => "StartSync::StartProducts();",
                'interval' => 120,
            ],
            [
                'optionCode' => "aprixit_agent_bundles",
                'callbackString' => "StartSync::StartBundles();",
                'interval' => 120
            ],
            [
                'optionCode' => "aprixit_agent_disc",
                'callbackString' => "StartSync::StartDisc();",
                'interval' => 120
            ],
            [
                'optionCode' => "aprixit_agent_clear_logs",
                'callbackString' => "CAprixitHelp::ClearLogs();",
                'interval' => 86400
            ],
            [
                'optionCode' => "aprixit_agent_folders",
                'callbackString' => "StartSync::StartFolders();",
                'interval' => 180
            ],
            [
                'optionCode' => "aprixit_agent_create_orders_to_ms",
                'callbackString' => "StartSync::StartOrdersAgent();",
                'interval' => 180
            ],
            [
                'optionCode' => "aprixit_agent_variant",
                'callbackString' => "StartSync::StartModifications();",
                'interval' => 120
            ],
            [
                'optionCode' => "aprixit_agent_quantity",
                'callbackString' => "StartSync::StartQuantity();",
                'interval' => 120
            ],
            [
                'optionCode' => "aprixit_agent_img",
                'callbackString' => "StartSync::StartImages();",
                'interval' => 120
            ],
            [
                'optionCode' => "aprixit_clear_all_webhooks",
                'callbackString' => "CAprixitPropsDB::ClearAllWebhook();",
                'interval' => 86400
            ],
            [
                'optionCode' => "aprixit_check_agents",
                'callbackString' => "StartSync::CheckAprixAgents();",
                'interval' => 300
            ],
            [
                'optionCode' => "aprixit_webhooks_worker",
                'callbackString' => "\Design2u\Syncms\Agents\WebhooksWorker::handleWebhooks();",
                'interval' => 60
            ]
        ];

        return $arResult;
    }

    public function getFormatListAgents()
    {
        $dbAgents = \CAgent::GetList([], [
            "MODULE_ID" => Helper::MODULE_ID
        ]);

        $formatListAgents = [];

        while ($ra = $dbAgents->Fetch()) {
            $formatListAgents[] = [
                "id" => $ra['ID'],
                "name" => $ra["NAME"],
                "sort" => $ra["SORT"],
                "active" => $ra["ACTIVE"],
                "lastExec" => $ra["LAST_EXEC"],
                "nextExec" => $ra["NEXT_EXEC"],
                "interval" => $ra["AGENT_INTERVAL"]
            ];
        }

        return $formatListAgents;
    }
}