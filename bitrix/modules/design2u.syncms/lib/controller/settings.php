<?php

namespace Design2u\Syncms\Controller;

use Bitrix\Main\Config\Option;
use Bitrix\Main\Engine\Controller;
use Bitrix\Main\Error;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\ModuleManager;
use Design2u\Syncms\Configuration;
use Design2u\Syncms\Helper;
use Design2u\Syncms\MS\Endpoints\Product;
use Design2u\Syncms\MS\MSConnect;

class Settings extends Controller
{
    use HasSettingsLogger;

    private function getMainSettings(): array
    {
        return [
            "divSynchProducts" => Loc::getMessage("MAIN_PAGE_DIVIDER_SYNCH_PRODUCTS"),
            "divSynchOrdersAndCounterparty" => Loc::getMessage("MAIN_PAGE_DIVIDER_SYNCH_ORDERS_COUNTERPARTY"),
            "iblockID" => Loc::getMessage("MAIN_PAGE_IBLOCK_ID"),
            "iblockIDTooltip" => Loc::getMessage("MAIN_PAGE_IBLOCK_ID_TOOLTIP"),
            "msGroup" => Loc::getMessage("MAIN_PAGE_MS_GROUP"),
            "msGroupTooltip" => Loc::getMessage("MAIN_PAGE_MS_GROUP_TOOLTIP"),
            "msOrganization" => Loc::getMessage("MAIN_PAGE_MS_ORGANIZATION"),
            "msOrganizationTooltip" => Loc::getMessage("MAIN_PAGE_MS_ORGANIZATION_TOOLTIP"),
            "msStore" => Loc::getMessage("MAIN_PAGE_MS_STORE"),
            "msStoreTooltip" => Loc::getMessage("MAIN_PAGE_MS_STORE_TOOLTIP"),
            "siteUserGroup" => Loc::getMessage("MAIN_PAGE_USER_GROUPS"),
            "siteUserGroupTooltip" => Loc::getMessage("MAIN_PAGE_USER_GROUPS_TOOLTIP"),
            "msPayments" => Loc::getMessage("MAIN_PAGE_PAYMENTS"),
            "msPaymentsTooltip" => Loc::getMessage("MAIN_PAGE_PAYMENTS_TOOLTIP"),
            "saveButtonTitle" => Loc::getMessage("MAIN_PAGE_SAVE_BUTTON")
        ];
    }

    public function getSidebarLangStrings()
    {
        return [
            'Authorization' => Loc::getMessage('SIDEBAR_ITEM_AUTHORIZATION_SETTINGS'),
            'Main' => Loc::getMessage('SIDEBAR_ITEM_MAIN_SETTINGS'),
            'Webhooks' => Loc::getMessage('SIDEBAR_ITEM_WEBHOOKS'),
            'Products' => Loc::getMessage('SIDEBAR_ITEM_SYNCH_PRODUCTS'),
            'Orders' => Loc::getMessage('SIDEBAR_ITEM_SYNCH_ORDERS'),
            'Discounts' => Loc::getMessage('SIDEBAR_ITEM_SYNCH_DISCOUNTS'),
            'Logs' => Loc::getMessage('SIDEBAR_ITEM_LOGS'),
            'FAQ' => Loc::getMessage('SIDEBAR_ITEM_FAQ'),
            'Extra' => Loc::getMessage('SIDEBAR_ITEM_EXTRA'),
            'Debugging' => Loc::getMessage('SIDEBAR_ITEM_DEBUGGING'),
        ];
    }

    public function getSidebarIndicators()
    {
        return [
            'Products' =>  \AprixitSyncProps::CheckStartWebhookProducts() ? ["code" => 'enabledProductSync', 'color' => 'green'] : ["code" => 'disabledProductSync', 'color' => 'red'],
            'Orders' =>  Option::get(Helper::MODULE_ID, "aprixit_sync_start_orders") == 1 ? ["code" => 'enabledOrderSync', 'color' => 'green'] : ["code" => 'disabledOrderSync', 'color' => 'red'],
            'Discounts' =>  Option::get(Helper::MODULE_ID, "aprixit_sync_start_disc") == 1 ? ["code" => 'enabledDiscountSync', 'color' => 'green'] : ["code" => 'disabledDiscountSync', 'color' => 'red'],
        ];
    }

    public function getSettingsLangLinesAction(): ?array
    {
        $isMsAuthorize = (Option::get("design2u.syncms", "aprixit_auth") == 1);
        $currentVersionModule = ModuleManager::getVersion(Helper::MODULE_ID);

        if ($isMsAuthorize) {
            $loginMS = Option::get(Helper::MODULE_ID, "aprixit_login", "");
            $passwordMS = Option::get(Helper::MODULE_ID, "aprixit_pass", "");

            // Если ошибка запроса, то получим Exception
            try {
                $msConnect = new MSConnect([
                    "login" => $loginMS,
                    "password" => $passwordMS
                ]);

                (new Product($msConnect))
                    ->setLimit(1)
                    ->jsonGet();
            } catch (\Throwable $exception) {
                $error = new Error($exception->getMessage(), $exception->getCode());
                $this->addError($error);

                return [
                    'isAuthorize' => 'N',
                    'settings' => [],
                    'moduleCurrentVersion' => $currentVersionModule,
                    'localization' => [
                        'sidebar' => $this->getSidebarLangStrings(),
                        'pages' => [
                            'main' => $this->getMainSettings(),
                            'webhooks' => [],
                            'products' => [],
                            'orders' => [],
                            'discounts' => [],
                            'logs' => [],
                            'extra' => [],
                            'faq' => [],
                        ]
                    ]
                ];
            }

            return [
                'isAuthorize' => 'Y',
                'sidebarIndicators' => $this->getSidebarIndicators(),
                'login' => Option::get(Helper::MODULE_ID, 'aprixit_login', ''),
                'moduleCurrentVersion' => $currentVersionModule,
                'localization' => [
                    'sidebar' => $this->getSidebarLangStrings(),
                    'pages' => [
                        'main' => $this->getMainSettings(),
                        'webhooks' => [],
                        'products' => [],
                        'orders' => [],
                        'discounts' => [],
                        'logs' => [],
                        'extra' => [],
                        'faq' => [],
                    ]
                ]
            ];
        } else {
            return [
                'isAuthorize' => 'N',
                'settings' => [],
                'moduleCurrentVersion' => $currentVersionModule,
                'localization' => [
                    'sidebar' => $this->getSidebarLangStrings(),
                    'pages' => [
                        'main' => $this->getMainSettings(),
                        'webhooks' => [],
                        'products' => [],
                        'orders' => [],
                        'discounts' => [],
                        'logs' => [],
                        'extra' => [],
                        'faq' => [],
                    ]
                ]
            ];
        }
    }

    public function msLogoutAction()
    {
        Option::set(Helper::MODULE_ID, "aprixit_login", "");
        Option::set(Helper::MODULE_ID, "aprixit_pass", "");
        Option::set(Helper::MODULE_ID, "aprixit_auth", 0);
        Option::set(Helper::MODULE_ID, "aprixit_sync_start_prod", 0);
        Option::set(Helper::MODULE_ID, "aprixit_sync_start_orders", 0);
        Option::set(Helper::MODULE_ID, "aprixit_sync_start_disc", 0);

        $isMsAuthorize = (Option::get(Helper::MODULE_ID, "aprixit_auth") == 1);

        $this->infoSettingsLogWithUser("MS_LOGOUT");

        return [
            'isAuthorize' => $isMsAuthorize
        ];
    }

    public function msLoginAction(array $fields): array
    {
        $loginMS = trim($fields['login']);
        $passwordMS = trim($fields['password']);

        $msConnect = new MSConnect([
            'login' => $loginMS,
            'password' => $passwordMS
        ]);

        $response = (new Product($msConnect))
            ->setLimit(1)
            ->jsonGet()
            ->getResponse();

        if (isset($response['rows'])) {
            Option::set(Helper::MODULE_ID, "aprixit_login", $loginMS);
            Option::set(Helper::MODULE_ID, "aprixit_pass", $passwordMS);
            Option::set(Helper::MODULE_ID, "aprixit_auth", 1);
            Configuration::createConfigDB();
        }

        $isMsAuthorize = (Option::get(Helper::MODULE_ID, "aprixit_auth") == 1);

        $this->infoSettingsLogWithUser("MS_LOGIN");

        return [
            'isAuthorize' => $isMsAuthorize ? 'Y' : 'N',
            'login' => $loginMS,
            'sidebarIndicators' => $this->getSidebarIndicators()
        ];
    }

    public function configureActions()
    {
        return [
            'getSettingsLangLines' => [],
            'msLogout' => [],
            'msLogin' => []
        ];
    }
}