<?php

namespace Design2u\Syncms\Controller;

use Bitrix\Main\Application;
use Bitrix\Main\Config\Option;
use Bitrix\Main\Engine\Controller;
use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;
use Design2u\Syncms\Helper;
use Design2u\Syncms\Logger\SettingLogger;
use Design2u\Syncms\MS\Endpoints\Group;
use Design2u\Syncms\Services\Collection;
use Design2u\Syncms\Site\Catalog;
use Design2u\Syncms\Site\IBlock;

class Main extends Controller
{
    use HasSettingsLogger, HasCommonMethods;

    public function getFormatListIBlockPropsString()
    {
        $arResult = [];
        foreach ((new IBlock())->getListProps() as $siteProp) {
            $arResult[] = [
                'code' => $siteProp['CODE'],
                'value' => $siteProp['NAME']
            ];
        }

        return $arResult;
    }

    public function getFormatListCatalogIBlocks(): array
    {
        $listCatalogs = (new Catalog())->getAllCatalogs();

        if (!empty($listCatalogs)) {
            return (Collection::collect($listCatalogs)
                ->map(fn($arCatalog) => [
                    'code' => $arCatalog['IBLOCK_ID'],
                    'value' => '[' . $arCatalog['IBLOCK_ID'] . '] ' . $arCatalog['IBLOCK_NAME']
                ])->toArray());
        }

        return [];
    }

    public function getFormatGroupList(): array
    {
        $rawListGroups = Group::createByDefaultConnection()
            ->jsonGet()
            ->getResponseField("rows");

        if (empty($rawListGroups)) {
            return [];
        }

        return Collection::collect($rawListGroups)->map(fn($arMSGroup) => [
            "code" => $arMSGroup['id'],
            "value" => $arMSGroup["name"]
        ])
            ->toArray();
    }

    public function getAllDBFieldsAndLists(): array
    {
        $listIblocks = $this->getFormatListCatalogIBlocks();
        $listUserGroups = \AprixitSyncProps::GetUserGroups();
        $listTypeCounterparty = \AprixitSyncProps::GetTypeKontragents();
        $listTypePayments = \AprixitSyncProps::GetUserTypes();

        $saveTypePayments = \CAprixitPropsDB::GetTypePayments();
        $defaultPayment = Option::get(Helper::MODULE_ID, "aprixit_sync_type_payments_default", '');
        $saveUserGroups = \CAprixitPropsDB::GetUserAddGroup();

        $idIBlockCatalog = Option::get(Helper::MODULE_ID, 'aprixit_sync_id_iblock_prod', 0);
        $storeUID = Option::get(Helper::MODULE_ID, 'aprixit_sync_order_sklad', 0);;
        $organizationUID = Option::get(Helper::MODULE_ID, 'aprixit_sync_order_organization', 0);;
        $groupUID = Option::get(Helper::MODULE_ID, 'aprixit_sync_order_group', 0);

        $syncShowErrorAdmin = !!Option::get(Helper::MODULE_ID, "aprixit_sync_show_error_admin", 0);
        $streamTimeout = Option::get(Helper::MODULE_ID, "stream_timeout", 120);

        $siteSynchMainProp = Option::get(Helper::MODULE_ID, "siteSynchMainProp", '');
        $msSynchMainProp = Option::get(Helper::MODULE_ID, "msSynchMainProp", '');
        $typeSynchronization = Option::get(Helper::MODULE_ID, "typeSynchronizationItems", "onlyExtCodes");

        return [
            'listStores' => $this->getFormatMSStores(),
            'listIBlocks' => $listIblocks,
            'groupList' => $this->getFormatGroupList(),
            'listOrganization' => $this->getFormatMSOrganization(),
            'listUserGroups' => Helper::arraySimplifyForSelect($listUserGroups),
            "listTypeCounterparty" => Helper::arraySimplifyForSelect($listTypeCounterparty),
            "listTypePayments" => Helper::arraySimplifyForSelect($listTypePayments),
            "saveTypePayments" => $saveTypePayments,
            "defaultPayment" => $defaultPayment,
            'listUserAddGroup' => $saveUserGroups,
            'idIBlockCatalog' => $idIBlockCatalog,
            'storeUID' => $storeUID,
            'organizationUID' => $organizationUID,
            'groupUID' => $groupUID,
            "syncShowErrorAdmin" => $syncShowErrorAdmin,
            'streamTimeout' => $streamTimeout,
            "typeSynchronizationItems" => $typeSynchronization,
            'mainFieldBindsProductSynch' => [
                "siteList" => $this->getFormatListIBlockPropsString(),
                "msList" => [
                    [
                        'code' => 'article',
                        'value' => 'Артикул'
                    ],
                    [
                        'code' => 'code',
                        'value' => 'Код'
                    ],
                ],
                "value" => [$siteSynchMainProp => $msSynchMainProp],
            ]
        ];
    }

    public function getMainPageSettingsAction(): array
    {
        return $this->getAllDBFieldsAndLists();
    }

    public function saveMainSettingsAction(array $params): array
    {
        if (!empty($params['mainFieldBindsProductSynch'])) {
            $mainRowOption = Collection::collect($params['mainFieldBindsProductSynch'])->first();
            $siteSynchMainProp = !empty($mainRowOption['leftValue']) ? $mainRowOption['leftValue'] : '';
            $msSynchMainProp = !empty($mainRowOption['rightValue']) ? $mainRowOption['rightValue'] : '';
            Option::set(Helper::MODULE_ID, "siteSynchMainProp", $siteSynchMainProp);
            Option::set(Helper::MODULE_ID, "msSynchMainProp", $msSynchMainProp);
        }

        Option::set(Helper::MODULE_ID, "typeSynchronizationItems", $params['typeSynchronizationItems'] ?? "onlyExtCodes");

        if (ctype_digit($params['idIBlock'])) {
            Option::set(Helper::MODULE_ID, "aprixit_sync_id_iblock_prod", intval($params['idIBlock']));
        } else {
            Option::set(Helper::MODULE_ID, "aprixit_sync_id_iblock_prod", 0);
        }

        Option::set(Helper::MODULE_ID, "aprixit_sync_order_organization", $params['msOrganization']);
        Option::set(Helper::MODULE_ID, "aprixit_sync_order_group", $params['msGroup']);
        Option::set(Helper::MODULE_ID, "aprixit_sync_order_sklad", $params['msStore']);
        Option::set(Helper::MODULE_ID, "stream_timeout", intval($params['streamTimeout']) ?: 0);

        if (!empty($params['siteUserGroups'])) {
            \CAprixitPropsDB::SetUserAddGroup($params['siteUserGroups']);
        } else {
            \CAprixitPropsDB::ClearUserAddGroup();
        }

        if (!empty($params['bindPayers']['defaultPayerMS'])) {
            Option::set(Helper::MODULE_ID, "aprixit_sync_type_payments_default", $params['bindPayers']['defaultPayerMS']);
        }

        if ((Option::get(Helper::MODULE_ID, "aprixit_auth") == 1) && !empty($params['bindPayers']['listBindsPayers'])) {
            $formatForUpdate = [];
            foreach ($params['bindPayers']['listBindsPayers'] as $msCode => $siteCode) {
                $formatForUpdate[] = [
                    "SITE" => $msCode,
                    "MC" => $siteCode
                ];
            }

            \CAprixitPropsDB::SetTypePayments($formatForUpdate);
        } else {
            \CAprixitPropsDB::ClearTypePayments();
        }

        Option::set(Helper::MODULE_ID, "aprixit_sync_show_error_admin", ($params['syncShowErrorAdmin'] == 'true' ? 1 : 0));

        $this->infoSettingsLogWithUser("SAVE_MAIN_SETTINGS_TO_LOG");

        return array_merge(
            ['sidebarIndicators' => $this->getSidebarIndicators()],
            $this->getAllDBFieldsAndLists()
        );
    }

    public function getSidebarIndicators()
    {
        return [
            'Products' => \AprixitSyncProps::CheckStartWebhookProducts() ? ["code" => 'enabledProductSync', 'color' => 'green'] : ["code" => 'disabledProductSync', 'color' => 'red'],
            'Orders' => Option::get(Helper::MODULE_ID, "aprixit_sync_start_orders") == 1 ? ["code" => 'enabledOrderSync', 'color' => 'green'] : ["code" => 'disabledOrderSync', 'color' => 'red'],
            'Discounts' => Option::get(Helper::MODULE_ID, "aprixit_sync_start_disc") == 1 ? ["code" => 'enabledDiscountSync', 'color' => 'green'] : ["code" => 'disabledDiscountSync', 'color' => 'red'],
        ];
    }

    public function configureActions()
    {
        return [
            'getMainPageSettings' => [],
            'saveMainSettings' => [],
        ];
    }
}