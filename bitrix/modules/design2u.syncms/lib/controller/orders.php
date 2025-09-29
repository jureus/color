<?php

namespace Design2u\Syncms\Controller;

use Bitrix\Main\Config\Option;
use Bitrix\Main\Engine\Controller;
use Bitrix\Main\Loader as BXLoader;
use Bitrix\Main\Localization\Loc;
use Design2u\Syncms\Configurations\Orders as OrdersConfiguration;
use Design2u\Syncms\Helper;
use Design2u\Syncms\MS\Endpoints\CashIn;
use Design2u\Syncms\MS\Endpoints\CustomerOrder;
use Design2u\Syncms\MS\Endpoints\Demand as DemandMSClient;
use Design2u\Syncms\MS\Endpoints\PaymentIn;
use Design2u\Syncms\MS\Endpoints\SalesChannel;
use Design2u\Syncms\MS\Endpoints\Service;
use Design2u\Syncms\MS\EntityFactory;
use Design2u\Syncms\Services\Collection;
use Design2u\Syncms\Site\Demand;
use Bitrix\Sale\Delivery\Services\Table as DeliveryServiceTable;

class Orders extends Controller
{
    use HasSettingsLogger, HasCommonMethods;

    public function getListSiteOrderProps($idPayer)
    {
        return Helper::getHitCache('id_' . $idPayer, 'payments', function () use ($idPayer) {
            return Helper::arraySimplifyForSelect(\AprixitSyncProps::GetOrderPropsSite(['PERSON_TYPE_ID' => $idPayer, "!TYPE" => "LOCATION"]));
        });
    }

    public function getListSiteCounterpartyProps($idPayer)
    {
        return Helper::getHitCache('id_' . $idPayer, 'counterparty', function () use ($idPayer) {
            return Helper::arraySimplifyForSelect(
                \AprixitSyncProps::GetOrderPropsSite([
                    'PERSON_TYPE_ID' => $idPayer,
                    'TYPE' => 'STRING'
                ])
            );
        });
    }

    public function getDeliveryRelations(): array
    {
        $listServices = Service::createByDefaultConnection()
            ->setOrder([
                "name" => "asc"
            ])
            ->getAllEntities();

        $formatListServices = [];

        if (!empty($listServices)){
            $formatListServices = Collection::collect($listServices)
                ->map(fn ($msService) => [
                    "code" => $msService['externalCode'],
                    "value" => $msService['name']
                ])->toArray();
        }

        $dbDeliveries =  DeliveryServiceTable::getList([
            'filter' => [],
            'select' => [
                'ID', 'NAME', 'XML_ID', 'PARENT_ID'
            ]
        ])->fetchAll();

        $listAllDeliveries = [];
        if (!empty($dbDeliveries)) {
            $hashMapAllDeliveries = Collection::collect($dbDeliveries)
                ->mapWithKeys(fn($arDelivery) => [
                    $arDelivery['ID'] => $arDelivery["NAME"]
                ])
                ->toArray();

            $listAllDeliveries = Collection::collect($dbDeliveries)
                ->map(function ($arDelivery) use ($hashMapAllDeliveries) {
                    $code = $arDelivery['ID'];

                    if (!empty($arDelivery["PARENT_ID"]) && !empty($hashMapAllDeliveries[$arDelivery["PARENT_ID"]])) {
                        $name = $hashMapAllDeliveries[$arDelivery["PARENT_ID"]] . " (" . $arDelivery["NAME"] . ")" . " [" . $arDelivery['ID'] . "]";
                    } else {
                        $name = $arDelivery["NAME"] . " [" . $arDelivery['ID'] . "]";
                    }

                    return [
                        "code" => $code,
                        "value" => $name
                    ];
                })
                ->toArray();
        }

        return [
            "siteList" => $listAllDeliveries,
            "msList" => $formatListServices,
            "value" => Collection::collect(
                (new OrdersConfiguration())->getDeliveryRelations()
            )->mapWithKeys(fn ($arDeliveryRelation) => [$arDeliveryRelation['siteValue'] => $arDeliveryRelation['msValue']])->toArray(),
        ];
    }

    public function getNativeCustomerOrderFields(): array
    {
        return [
            [
                "code" => "salesChannel",
                "value" => Loc::getMessage("PROP_SALES_CHANNEL_ORDER")
            ],
            [
                "code" => "shipmentAddress",
                "value" => Loc::getMessage("PROP_SHIPMENT_ADDRESS_ORDER")
            ]
        ];
    }

    public function getFormatListOrderProps(array $listAvailableMSAttributes, array $types = [], array $additionalFields = []): array
    {
        if (empty($listAvailableMSAttributes)) {
            return [];
        }

        if (!empty($types)) {
            $listAvailableMSAttributes = Collection::collect($listAvailableMSAttributes)
                ->filter(fn ($msAttribute) => in_array($msAttribute['type'], $types))
                ->values()
                ->toArray();
        }

        $listMappingPrefixes = [
            "string" => Loc::getMessage("PROP_TYPE_S_PREFIX"),
            "customentity" => Loc::getMessage("PROP_TYPE_L_PREFIX"),
            "boolean" => Loc::getMessage("PROP_TYPE_B_PREFIX"),
            "text" => Loc::getMessage("PROP_TYPE_T_PREFIX"),
        ];

        $arFormatListOrders = Collection::collect($listAvailableMSAttributes)
            ->map(fn ($arAttribute) => [
                "code" => $arAttribute["id"],
                "value" => $arAttribute["name"] . " " . $listMappingPrefixes[$arAttribute["type"]] . ($arAttribute["required"] ? " " . Loc::getMessage("POSTFIX_REQUIRE_FIELD") : "")
            ])
            ->toArray();

        return array_merge($arFormatListOrders, $additionalFields);
    }

    public function getFormatListStatuses(string $entity): array
    {
        $rawStatesMS = EntityFactory::getEntity($entity)::createByDefaultConnection()
            ->getMetadata()
            ->getResponseField("states");

        if (empty($rawStatesMS)) {
            return [];
        }

        return Collection::collect($rawStatesMS)
            ->map(fn ($arStatus) => [
                "code" => $arStatus["id"],
                "value" => $arStatus["name"]
            ])->toArray();
    }

    public function getFormatServicePriceRelations(array $arPriceRelationSettings): array
    {
        if (!empty($arPriceRelationSettings)) {
            return Collection::collect($arPriceRelationSettings)
                ->mapWithKeys(fn($arRelation) => [
                    $arRelation['PRICE_ID'] => $arRelation['PRICE_MS_ID']
                ])->toArray();
        }

        return [];
    }

    public function getFormatSalesChannel(): array
    {
        $rawListSalesChannel = SalesChannel::createByDefaultConnection()
            ->jsonGet()
            ->getResponseField("rows");

        if (empty($rawListSalesChannel)) {
            return [];
        }

        return Collection::collect($rawListSalesChannel)->map(fn ($salesChannel) => [
            "code" => $salesChannel["externalCode"],
            "value" => $salesChannel["name"]
        ])->toArray();
    }

    public function getAllDBFieldsAndLists(): array
    {
        $orderConfigurations = new OrdersConfiguration();
//        if (!BXLoader::includeModule('sale')) {
//            throw new \Exception('Failed to load the Sales module. Please contact support.');
//        }

        $baseListTypesAttributes = [
            "string",
            "customentity",
            "boolean",
            "text",
        ];

        $rawListCustomerOrderAttributes = CustomerOrder::createByDefaultConnection()
            ->getFormatAttributesByType($baseListTypesAttributes);

        $rawListPaymentInAttributes = PaymentIn::createByDefaultConnection()
            ->getFormatAttributesByType($baseListTypesAttributes);

        $rawListCashInAttributes = CashIn::createByDefaultConnection()
            ->getFormatAttributesByType($baseListTypesAttributes);

        $rawListDemandAttributes = DemandMSClient::createByDefaultConnection()
            ->getFormatAttributesByType($baseListTypesAttributes);

        $linksPaymentsList = \CAprixitPropsDB::GetTypePayments();
//        $formatCustomerOrderAttributes = Helper::arraySimplifyForSelect(\AprixitSyncProps::GetPropMS('customerorder', '', true));
        $settingsBindsProps = \CAprixitPropsDB::GetOrderProps();
        $settingsBindsCounterparty = \CAprixitPropsDB::GetKontrAgentProps();

        $formatCustomerOrderAttributes = $this->getFormatListOrderProps(
            $rawListCustomerOrderAttributes,
            [],
            $this->getNativeCustomerOrderFields()
        );

        $formatOrdersListStringAttributes = $this->getFormatListOrderProps($rawListCustomerOrderAttributes, ["string"]);
        $formatOrdersListBooleanAttributes = $this->getFormatListOrderProps($rawListCustomerOrderAttributes, ["boolean"]);
        $formatPaymentInAttributes = $this->getFormatListOrderProps($rawListPaymentInAttributes);
        $formatCashInAttributes = $this->getFormatListOrderProps($rawListCashInAttributes);
        $formatDemandAttributes = $this->getFormatListOrderProps($rawListDemandAttributes);
        $formatDemandStringAttributes = $this->getFormatListOrderProps($rawListDemandAttributes, ["string"]);
        $formatDemandBooleanAttributes = $this->getFormatListOrderProps($rawListDemandAttributes, ["boolean"]);

        return [
            'salesChannel' => [
                "list" => $this->getFormatSalesChannel(),
                "value" => $orderConfigurations->getDefaultSalesChannel()
            ],
            'isSyncServices' => !!Option::get(Helper::MODULE_ID, "isSyncServicesToOrder", 0),
            'serviceDefaultUploadSiteFolder' => [
                'list' => Helper::arraySimplifyForSelect(\AprixitSyncProps::GetRazd()),
                'value' => $orderConfigurations->getSiteFolderForDefaultUploadService()
            ],
            'prices' => [
                'siteList' => $this->getFormatSitePrices(),
                'msList' => $this->getFormatMSPrices(),
                'value' => $this->getFormatServicePriceRelations($orderConfigurations->getServicePrices())
            ],
            "deliveryRelations" => $this->getDeliveryRelations(),
            "states" => [
                'siteList' => Helper::arraySimplifyForSelect(\AprixitSyncProps::GetOrderStatus()),
                'msList' => $this->getFormatListStatuses("customerorder"),
                'value' => $orderConfigurations->getOrderStatusMapping()
            ],
            "legalOrderPropsBinds" => [
                "siteList" => $this->getListSiteOrderProps($linksPaymentsList['legal']),
                "msList" => $formatCustomerOrderAttributes,
                "value" => $settingsBindsProps['legal']
            ],
            "individualOrderPropsBinds" => [
                "siteList" => $this->getListSiteOrderProps($linksPaymentsList['individual']),
                "msList" => $formatCustomerOrderAttributes,
                "value" => $settingsBindsProps['individual']
            ],
            "entrepreneurOrderPropsBinds" => [
                "siteList" => $this->getListSiteOrderProps($linksPaymentsList['entrepreneur']),
                "msList" => $formatCustomerOrderAttributes,
                "value" => $settingsBindsProps['entrepreneur']
            ],
            "legalCounterpartyPropsBinds" => [
                "siteList" => $this->getListSiteCounterpartyProps($linksPaymentsList['legal']),
                "msList" => Helper::arraySimplifyForSelect(\AprixitSyncProps::GetFieldsKontragents('legal')),
                "value" => $settingsBindsCounterparty['legal']
            ],
            "individualCounterpartyPropsBinds" => [
                "siteList" => $this->getListSiteCounterpartyProps($linksPaymentsList['individual']),
                "msList" => Helper::arraySimplifyForSelect(\AprixitSyncProps::GetFieldsKontragents('individual')),
                "value" => $settingsBindsCounterparty['individual']
            ],
            "entrepreneurCounterpartyPropsBinds" => [
                "siteList" => $this->getListSiteCounterpartyProps($linksPaymentsList['entrepreneur']),
                "msList" => Helper::arraySimplifyForSelect(\AprixitSyncProps::GetFieldsKontragents('entrepreneur')),
                "value" => $settingsBindsCounterparty['entrepreneur']
            ],
            "sync_order_dost_date_prop" => [
                "list" => $formatOrdersListStringAttributes,
                "value" => Option::get(Helper::MODULE_ID, 'aprixit_sync_order_dost_date_prop')
            ],
            "sync_order_number" => [
                "list" => $formatOrdersListStringAttributes,
                "value" => Option::get(Helper::MODULE_ID, 'aprixit_sync_order_number')
            ],
            "sync_order_prefix" => Option::get(Helper::MODULE_ID, 'aprixit_sync_order_prefix'),
            "sync_order_from_ms_sync_type" => [
                "list" => Helper::arraySimplifyForSelect([
                    "REFERENCE" => [
                        Loc::getMessage("SYNC_TYPE_TO_MS_1"),
                        Loc::getMessage("SYNC_TYPE_TO_MS_2"),
                        Loc::getMessage("SYNC_TYPE_TO_MS_3"),
                        Loc::getMessage("SYNC_TYPE_TO_MS_4")
                    ],
                    "REFERENCE_ID" => [1, 2, 3, 4]
                ]),
                "value" => Option::get(Helper::MODULE_ID, "aprixit_sync_order_from_ms_sync_type")
            ],
            "sync_order_regim_to_ms" => [
                "list" => Helper::arraySimplifyForSelect([
                    "REFERENCE" => [
                        Loc::getMessage("SYNC_REGIM_ORDERS_TO_MS_ALL"),
                        Loc::getMessage("SYNC_REGIM_ORDERS_TO_MS_CREATE"),
                        Loc::getMessage("SYNC_REGIM_ORDERS_TO_MS_UPDATE")
                    ],
                    "REFERENCE_ID" => [
                        1,
                        2,
                        3
                    ]
                ]),
                "value" => Option::get(Helper::MODULE_ID, "aprixit_sync_order_regim_to_ms")
            ],
            "sync_types_from_site_by_order" => [
                "list" => Helper::arraySimplifyForSelect([
                    "REFERENCE" => [
                        Loc::getMessage("SYNC_ORDER_BY_EVENT"),
                        Loc::getMessage("SYNC_ORDER_BY_AGENT")
                    ],
                    "REFERENCE_ID" => [
                        1,
                        2
                    ]
                ]),
                "value" => Option::get(Helper::MODULE_ID, "aprixit_sync_types_from_site_by_order")
            ],
            "sync_order_start_statuses" => [
                "list" => Helper::arraySimplifyForSelect(\AprixitSyncProps::GetOrderStatus()),
                "value" => $orderConfigurations->getListAllowedStatuses(),
            ],
            "sync_order_prop_to_site" => [
//                "list" => Helper::arraySimplifyForSelect(\AprixitSyncProps::GetOrderPropBoolean()),
                "list" => $formatOrdersListBooleanAttributes,
                "value" => Option::get(Helper::MODULE_ID, 'aprixit_sync_order_prop_to_site'),
            ],
            "sync_order_from_date" => Option::get(Helper::MODULE_ID, 'aprixit_sync_order_from_date'),
            "sync_order_prop_type_name_order_upload" => [
                "list" => Helper::arraySimplifyForSelect([
                    "REFERENCE" => [
                        Loc::getMessage("SYNC_ORDER_TYPE_NAME_UPL_SELF_TYPE"),
                        Loc::getMessage("SYNC_ORDER_TYPE_NAME_UPL_ID_TYPE"),
                        Loc::getMessage("SYNC_ORDER_TYPE_NAME_UPL_ID_UPDATE_TYPE"),
                        Loc::getMessage("SYNC_ORDER_TYPE_NAME_UPL_NUMBER_TYPE"),
                        Loc::getMessage("SYNC_ORDER_TYPE_NAME_UPL_NUMBER_UPDATE_TYPE")
                    ],
                    "REFERENCE_ID" => [
                        "self",
                        "id_not_update",
                        "id_and_update",
                        "number_not_update",
                        "number_and_update",
                    ]
                ]),
                "value" => Option::get(Helper::MODULE_ID, "aprixit_sync_order_type_name_upload", "self")
            ],
            "sync_order_rezerv" => !!Option::get(Helper::MODULE_ID, "aprixit_sync_order_rezerv", 1),
            "sync_order_set_deliv" => !!Option::get(Helper::MODULE_ID, "aprixit_sync_order_set_deliv", 1),
            "isCreateServicePerDelivery" => !!Option::get(Helper::MODULE_ID, "isCreateServicePerDelivery", 0),
            "sync_order_description" => !!Option::get(Helper::MODULE_ID, "aprixit_sync_order_description", 1),
            "sync_set_products_full" => !!Option::get(Helper::MODULE_ID, "aprixit_sync_set_products_full", 1),
            "sync_start_orders" => !!Option::get(Helper::MODULE_ID, "aprixit_sync_start_orders", 0),
            "tab_counterparty_settings" => [
                "legal" => [
                    "title" => Loc::getMessage('SYNC_ORDER_LEGAL_BINDS_FIELDS_COUNTERPARTY'),
                ],
                "personal" => [
                    "title" => Loc::getMessage('SYNC_ORDER_PERSONAL_BINDS_FIELDS_COUNTERPARTY'),
                ],
                "individual" => [
                    "title" => Loc::getMessage('SYNC_ORDER_INDIVIDUAL_BINDS_FIELDS_COUNTERPARTY'),
                ]
            ],
            "tab_payers_configs" => [
                "legal" => [
                    "title" => Loc::getMessage('SYNC_ORDER_LEGAL_BINDS_FIELDS'),
                ],
                "personal" => [
                    "title" => Loc::getMessage('SYNC_ORDER_PERSONAL_BINDS_FIELDS'),
                ],
                "individual" => [
                    "title" => Loc::getMessage('SYNC_ORDER_INDIVIDUAL_BINDS_FIELDS'),
                ]
            ],
            "sync_order_kontragents_metka" => Option::get(Helper::MODULE_ID, 'aprixit_sync_order_kontragents_metka', ''),
            "fieldSynchCounterparty" => Option::get(Helper::MODULE_ID, "fieldSynchCounterparty", "externalCode"),
            "isDontUpdateCounterparty" => !!Option::get(Helper::MODULE_ID, "isDontUpdateCounterparty", 0),
            "isDontSendEmailNewUser" => !!Option::get(Helper::MODULE_ID, "isDontSendEmailNewUser", 0),
            "sync_pay_format" => [
                "list" => Helper::arraySimplifyForSelect([
                    "REFERENCE" => [
                        Loc::getMessage("SYNC_PAY_NAP_V1"),
                        Loc::getMessage("SYNC_PAY_NAP_V2"),
                        Loc::getMessage("SYNC_PAY_NAP_V3"),
                        Loc::getMessage("SYNC_PAY_NAP_V4"),
                    ],
                    "REFERENCE_ID" => [
                        "00",
                        "01",
                        "10",
                        "11",
                    ]
                ]),
                "value" => \AprixitSyncProps::GetPayFormat(),
            ],
            "sync_paymentin" => [
                "list" => $formatPaymentInAttributes,
                "value" => Option::get(Helper::MODULE_ID, 'aprixit_sync_payment_sposob')
            ],
            "sync_cashin" => [
                "list" => $formatCashInAttributes,
                "value" => Option::get(Helper::MODULE_ID, 'aprixit_sync_payment_sposob_po')
            ],
            "sync_pay_add_upd_del" => [
                "list" => Helper::arraySimplifyForSelect([
                    "REFERENCE" => [
                        Loc::getMessage("SYNC_PAY_ADD_ADP_DEL_V1"),
                        Loc::getMessage("SYNC_PAY_ADD_ADP_DEL_V2"),
                        Loc::getMessage("SYNC_PAY_ADD_ADP_DEL_V3"),
                        Loc::getMessage("SYNC_PAY_ADD_ADP_DEL_V4"),
                        Loc::getMessage("SYNC_PAY_ADD_ADP_DEL_V5"),
                        Loc::getMessage("SYNC_PAY_ADD_ADP_DEL_V6"),
                        Loc::getMessage("SYNC_PAY_ADD_ADP_DEL_V7")
                    ],
                    "REFERENCE_ID" => [
                        "110",
                        "011",
                        "010",
                        "100",
                        "101",
                        "111",
                        "001"
                    ]
                ]),
                "value" => \AprixitSyncProps::GetPayAddUpdDel()
            ],
            "sync_order_create_plat_by_pay" => !!Option::get(Helper::MODULE_ID, "aprixit_sync_order_create_plat_by_pay", 1),
            "sync_prod_order_location" => [
                "siteList" => Helper::arraySimplifyForSelect(\AprixitSyncProps::GetOrderPropsSite(["TYPE" => "LOCATION"])),
                "msList" => $formatOrdersListStringAttributes,
                "value" => \CAprixitPropsDB::GetOrderLocation()
            ],
            "sync_order_type_pay" => [
                "list" => $formatCustomerOrderAttributes,
                "value" => Option::get(Helper::MODULE_ID, 'aprixit_sync_order_type_pay')
            ],
            "sync_order_dost_prop" => [
                "list" => $formatCustomerOrderAttributes,
                "value" => Option::get(Helper::MODULE_ID, 'aprixit_sync_order_dost_prop')
            ],
            "sync_demand_format" => [
                "list" => Helper::arraySimplifyForSelect([
                    "REFERENCE" => [
                        Loc::getMessage("SYNC_PAY_NAP_V1"),
                        Loc::getMessage("SYNC_PAY_NAP_V2"),
                        Loc::getMessage("SYNC_PAY_NAP_V3"),
                        Loc::getMessage("SYNC_PAY_NAP_V4")
                    ],
                    "REFERENCE_ID" => [
                        "00",
                        "01",
                        "10",
                        "11"
                    ]
                ]),
                "value" => \AprixitSyncProps::GetDemandFormat()
            ],
            "sync_demand" => [
                "list" => $formatDemandAttributes,
                "value" => Option::get(Helper::MODULE_ID, 'aprixit_sync_demand_sposob')
            ],
            "sync_demand_treck" => [
                "list" => $formatDemandStringAttributes,
                "value" => Option::get(Helper::MODULE_ID, 'aprixit_sync_demand_treck')
            ],
            "sync_demand_raz_deliv" => [
                "list" => $formatDemandBooleanAttributes,
                "value" => Option::get(Helper::MODULE_ID, 'aprixit_sync_demand_raz_deliv')
            ],
            "sync_demand_add_upd_del" => [
                "list" => Helper::arraySimplifyForSelect(
                    [
                        "REFERENCE" => [
                            Loc::getMessage("SYNC_PAY_ADD_ADP_DEL_V1"),
                            Loc::getMessage("SYNC_PAY_ADD_ADP_DEL_V2"),
                            Loc::getMessage("SYNC_PAY_ADD_ADP_DEL_V3"),
                            Loc::getMessage("SYNC_PAY_ADD_ADP_DEL_V4"),
                            Loc::getMessage("SYNC_PAY_ADD_ADP_DEL_V5"),
                            Loc::getMessage("SYNC_PAY_ADD_ADP_DEL_V6"),
                            Loc::getMessage("SYNC_PAY_ADD_ADP_DEL_V7")
                        ],
                        "REFERENCE_ID" => [
                            "110",
                            "011",
                            "010",
                            "100",
                            "101",
                            "111",
                            "001"
                        ]
                    ]
                ),
                "value" => \AprixitSyncProps::GetDemandAddUpdDel()
            ],
            "sync_demand_statuses" => [
                'siteList' => (new Demand(LANGUAGE_ID))->getListStatuses(),
                'msList' => $this->getFormatListStatuses("demand"),
                'value' => \CAprixitPropsDB::GetDemandStatus()
            ]
        ];
    }

    public function getSettingsOrdersAction(): array
    {
        return $this->getAllDBFieldsAndLists();
    }

    public function saveOrdersSettingsAction(array $params): array
    {
        $orderConfiguration = new OrdersConfiguration();
        if ((Option::get(Helper::MODULE_ID, "aprixit_auth") == 1) && !empty($params['states'])) {
            \CAprixitPropsDB::SetOrderStatusSecond(Helper::formatRelatedValuesForDB($params['states']));
        } else {
            \CAprixitPropsDB::ClearOrderStatusSecond();
        }

        if (!empty($params['locations'])) {
            \CAprixitPropsDB::SetOrderLocation(Helper::formatRelatedValuesForDB($params['locations']));
        } else {
            \CAprixitPropsDB::ClearOrderLocation();
        }

        Option::set(
            Helper::MODULE_ID,
            "aprixit_sync_order_number",
            (isset($params['syncOrderNumber']) ? $params['syncOrderNumber'] : 0)
        );
        Option::set(
            Helper::MODULE_ID,
            "aprixit_sync_order_prefix",
            (isset($params['syncOrderPrefix']) ? $params['syncOrderPrefix'] : "")
        );
        Option::set(
            Helper::MODULE_ID,
            "aprixit_sync_order_from_ms_sync_type",
            (ctype_digit($params['syncOrderFromMsSyncType']) ? intval($params['syncOrderFromMsSyncType']) : 0)
        );
        Option::set(
            Helper::MODULE_ID,
            "aprixit_sync_order_regim_to_ms",
            (ctype_digit($params['syncOrderRegimToMs']) ? intval($params['syncOrderRegimToMs']) : 0)
        );
        Option::set(
            Helper::MODULE_ID,
            "aprixit_sync_types_from_site_by_order",
            (ctype_digit($params['syncTypesFromSiteByOrder']) ? intval($params['syncTypesFromSiteByOrder']) : 0)
        );

        $orderConfiguration
            ->setListAllowedStatuses(
                !empty($params['syncOrderStartStatuses']) ? $params['syncOrderStartStatuses'] : []
            );

        Option::set(
            Helper::MODULE_ID,
            "aprixit_sync_order_prop_to_site",
            (!empty($params['syncOrderPropToSite']) ? $params['syncOrderPropToSite'] : "")
        );

        Option::set(
            Helper::MODULE_ID,
            "aprixit_sync_order_from_date",
            (!empty($params['syncOrderFromDate']) ? $params['syncOrderFromDate'] : "")
        );

        Option::set(
            Helper::MODULE_ID,
            "aprixit_sync_order_type_name_upload",
            (!empty($params['syncOrderPropTypeNameOrderUpload']) ? $params['syncOrderPropTypeNameOrderUpload'] : "")
        );


        Option::set(Helper::MODULE_ID, "aprixit_sync_start_orders", ($params['syncStartOrders'] == 1 ? 1 : 0));
//        Option::set(Helper::MODULE_ID, "aprixit_sync_order_rezerv", ($params['syncOrderRezerv'] == 1 ? 1 : 0));
        Option::set(Helper::MODULE_ID, "aprixit_sync_order_description", ($params['syncOrderDescription'] == 1 ? 1 : 0));
        Option::set(Helper::MODULE_ID, "aprixit_sync_set_products_full", ($params['syncSetProductsFull'] == 1 ? 1 : 0));

        $orderConfiguration->setDefaultSalesChannel($params["salesChannelDefault"] ?? "");

        $listPropsOrders = array_merge(
            array_map(function ($binding) {
                return array_merge(
                    ["TYPE_PERSON" => "legal"],
                    $binding
                );
            }, Helper::formatRelatedValuesForDBInvert($params["legalUsersBindProps"])),
            array_map(function ($binding) {
                return array_merge(
                    ["TYPE_PERSON" => "individual"],
                    $binding
                );
            }, Helper::formatRelatedValuesForDBInvert($params["individualUsersBindProps"])),
            array_map(function ($binding) {
                return array_merge(
                    ["TYPE_PERSON" => "entrepreneur"],
                    $binding
                );
            }, Helper::formatRelatedValuesForDBInvert($params["entrepreneurUsersBindProps"]))
        );

        if ((Option::get(Helper::MODULE_ID, "aprixit_auth") == 1) && !empty($listPropsOrders)) {
            \CAprixitPropsDB::SetOrderProps($listPropsOrders);
        } else {
            \CAprixitPropsDB::ClearOrderProps();
        }

        $this->infoSettingsLogWithUser("SAVE_ORDERS_MAIN_SETTINGS");

        return array_merge(
            ['params' => $params],
            ['syncIndicator' => Option::get(Helper::MODULE_ID, "aprixit_sync_start_orders") == 1 ? ["code" => 'enabledOrderSync', 'color' => 'green'] : ["code" => 'disabledOrderSync', 'color' => 'red']],
            ['listPropsOrders' => $listPropsOrders],
            $this->getAllDBFieldsAndLists()
        );
    }

    public function saveCounterpartySettingsAction(array $params): array
    {
        $listPropsCounterparty = array_merge(
            array_map(function ($binding) {
                return array_merge(
                    ["TYPE_PERSON" => "legal"],
                    $binding
                );
            }, Helper::formatRelatedValuesForDBInvert($params["legalCounterpartyBindProps"])),
            array_map(function ($binding) {
                return array_merge(
                    ["TYPE_PERSON" => "individual"],
                    $binding
                );
            }, Helper::formatRelatedValuesForDBInvert($params["individualCounterpartyBindProps"])),
            array_map(function ($binding) {
                return array_merge(
                    ["TYPE_PERSON" => "entrepreneur"],
                    $binding
                );
            }, Helper::formatRelatedValuesForDBInvert($params["entrepreneurCounterpartyBindProps"]))
        );

        if ((Option::get(Helper::MODULE_ID, "aprixit_auth") == 1) && !empty($listPropsCounterparty)) {
            \CAprixitPropsDB::SetKontrAgentProps($listPropsCounterparty);
        } else {
            \CAprixitPropsDB::ClearKontrAgentProps();
        }

        Option::set(
            Helper::MODULE_ID,
            "aprixit_sync_order_kontragents_metka",
            (isset($params['syncOrderKontragentsMetka']) ? $params['syncOrderKontragentsMetka'] : "")
        );

        Option::set(
            Helper::MODULE_ID,
            'fieldSynchCounterparty',
            strval(isset($params['fieldSynchCounterparty']) ? $params['fieldSynchCounterparty'] : 'externalCode')
        );

        Option::set(
            Helper::MODULE_ID,
            "isDontUpdateCounterparty",
            ($params['isDontUpdateCounterparty'] == 1 ? 1 : 0)
        );

        Option::set(
            Helper::MODULE_ID,
            "isDontSendEmailNewUser",
            ($params['isDontSendEmailNewUser'] == 1 ? 1 : 0)
        );

        $this->infoSettingsLogWithUser("SAVE_ORDERS_COUNTERPARTY_SETTINGS");

        return array_merge(
            $this->getAllDBFieldsAndLists()
        );
    }

    public function saveDemandsSettingsAction(array $params): array
    {
        Option::set(Helper::MODULE_ID, "aprixit_sync_demand_to_ms", intval(substr($params['syncDemandFormat'], 0, 1)));
        Option::set(Helper::MODULE_ID, "aprixit_sync_demand_to_site", intval(substr($params['syncDemandFormat'], 1, 1)));
        Option::set(Helper::MODULE_ID, "aprixit_sync_demand_sposob", $params['syncDemand'] ?? '');
        Option::set(Helper::MODULE_ID, "aprixit_sync_demand_treck", $params['syncDemandTreck'] ?? '');
        Option::set(Helper::MODULE_ID, "aprixit_sync_demand_raz_deliv", $params['syncDemandRazDeliv'] ?? '');
        Option::set(Helper::MODULE_ID, "aprixit_sync_demand_add", intval(substr($params["syncDemandAddUpdDel"], 0, 1)));
        Option::set(Helper::MODULE_ID, "aprixit_sync_demand_upd", intval(substr($params["syncDemandAddUpdDel"], 1, 1)));
        Option::set(Helper::MODULE_ID, "aprixit_sync_demand_del", intval(substr($params["syncDemandAddUpdDel"], 2, 1)));

        // Статусы для отгрузок
        if (Option::get(Helper::MODULE_ID, "aprixit_auth") == 1 && !empty($params['syncDemandStatuses'])) {
            \CAprixitPropsDB::SetDemandStatus(Helper::formatRelatedValuesForDB($params['syncDemandStatuses']));
        } else {
            \CAprixitPropsDB::ClearDemandStatus();
        }

        $this->infoSettingsLogWithUser("SAVE_ORDERS_DEMANDS_SETTINGS");

        return array_merge(
            $this->getAllDBFieldsAndLists()
        );
    }

    public function savePaymentsSettingsAction(array $params): array
    {
        Option::set(
            Helper::MODULE_ID,
            "aprixit_sync_pay_to_ms",
            intval(substr($params['syncPayFormat'], 0, 1))
        );

        Option::set(
            Helper::MODULE_ID,
            "aprixit_sync_pay_to_site",
            intval(substr($params['syncPayFormat'], 1, 1))
        );

        Option::set(
            Helper::MODULE_ID,
            "aprixit_sync_payment_sposob",
            $params['syncPaymentin']
        );
        Option::set(
            Helper::MODULE_ID,
            "aprixit_sync_payment_sposob_po",
            $params['syncCashin']
        );
        Option::set(
            Helper::MODULE_ID,
            "aprixit_sync_pay_add",
            intval(substr($params['syncPayAddUpdDel'], 0, 1))
        );
        Option::set(
            Helper::MODULE_ID,
            "aprixit_sync_pay_upd",
            intval(substr($params['syncPayAddUpdDel'], 1, 1))
        );
        Option::set(
            Helper::MODULE_ID,
            "aprixit_sync_pay_del",
            intval(substr($params['syncPayAddUpdDel'], 2, 1))
        );

        Option::set(Helper::MODULE_ID, "aprixit_sync_order_create_plat_by_pay", ($params['syncOrderCreatePlatByPay'] == 1 ? 1 : 0));

        Option::set(
            Helper::MODULE_ID,
            "aprixit_sync_order_type_pay",
            $params['syncOrderTypePay']
        );

        $this->infoSettingsLogWithUser("SAVE_ORDERS_PAYMENTS_SETTINGS");

        return array_merge(
            $this->getAllDBFieldsAndLists()
        );
    }

    public function savePositionSettingsAction(array $params): array
    {
        Option::set(Helper::MODULE_ID, "aprixit_sync_order_rezerv", ($params['syncOrderRezerv'] == 1 ? 1 : 0));
        Option::set(Helper::MODULE_ID, "isSyncServicesToOrder", ($params['isSyncServices'] == 1 ? 1 : 0));

        if ($params['isSyncServices'] == 1) {
            $formatPriceServices = Helper::sanitizeRelatedValues($params['servicePrices'] ?? []);
            $formatPriceServices = Helper::formatRelatedValuesForDB($formatPriceServices);
            (new OrdersConfiguration())->setServicePrices($formatPriceServices);
            Option::set(Helper::MODULE_ID, "serviceDefaultUploadSiteFolder", intval($params['serviceDefaultUploadSiteFolder']));
        }

        return array_merge(
            $this->getAllDBFieldsAndLists()
        );
    }

    public function saveDeliveriesSettingsAction(array $params): array
    {
        Option::set(
            Helper::MODULE_ID,
            "aprixit_sync_order_dost_date_prop",
            (isset($params['syncOrderDostDateProp']) ? $params['syncOrderDostDateProp'] : 0)
        );

        Option::set(
            Helper::MODULE_ID,
            "aprixit_sync_order_set_deliv",
            ($params['syncOrderSetDeliv'] == 1 ? 1 : 0)
        );

        Option::set(
            Helper::MODULE_ID,
            "isCreateServicePerDelivery",
            ($params['isCreateServicePerDelivery'] == 1 ? 1 : 0)
        );

        Option::set(
            Helper::MODULE_ID,
            "aprixit_sync_order_dost_prop",
            $params['syncOrderDostProp']
        );

        (new OrdersConfiguration())
            ->setDeliveryRelations(
                $this->formatDeliveryRelations($params['deliveryRelations'] ?? [])
            );

        $this->infoSettingsLogWithUser("SAVE_ORDERS_DELIVERIES_SETTINGS");

        return array_merge(
            $this->getAllDBFieldsAndLists()
        );
    }

    public function formatDeliveryRelations(array $rawParamsDeliveryRelations): array
    {
        if (empty($rawParamsDeliveryRelations)) {
            return [];
        }

        return Collection::collect($rawParamsDeliveryRelations)
            ->map(fn ($arRelation) => [
                "siteValue" => $arRelation['leftValue'],
                "msValue" => $arRelation['rightValue']
            ])
            ->toArray();
    }

    public function configureActions(): array
    {
        return [
            'saveDemandsSettings' => [],
            'savePaymentsSettings' => [],
            'saveDeliveriesSettings' => [],
            'savePositionSettings' => [],
            'saveOrdersSettings' => [],
            'getSettingsOrders' => [],
            'saveCounterpartySettings' => []
        ];
    }
}