<?php

namespace Design2u\Syncms\Controller;

use Bitrix\Main\Config\Option;
use Bitrix\Main\Engine\Controller;
use Bitrix\Main\Localization\Loc;
use Design2u\Syncms\Helper;
use Design2u\Syncms\MS\Endpoints\Counterparty;
use Design2u\Syncms\MS\Endpoints\CustomerOrder;
use Design2u\Syncms\MS\Endpoints\Product;
use Design2u\Syncms\MS\MSConnect;
use Design2u\Syncms\MS\Endpoints\CustomEntity;

class Extra extends Controller
{
    use HasSettingsLogger;

    public function getAllSettings(): array
    {
        $loginMS = Option::get(Helper::MODULE_ID, 'aprixit_login');
        $passwordMS = Option::get(Helper::MODULE_ID, 'aprixit_pass');

        $msConnect = new MSConnect([
            'login' => $loginMS,
            'password' => $passwordMS
        ]);

        $msOrder = new CustomerOrder($msConnect);
        $metaDataOrders = array_filter($msOrder
            ->setFilter([
                'type' => 'string'
            ])
            ->jsonGetMetadata()
            ->getResponseField('rows'), function ($msAttribute) {
            return $msAttribute['type'] == 'string';
        });

        $msProducts = new Product($msConnect);
        $metaDataProducts = array_filter($msProducts
            ->setFilter([
                'type' => 'string'
            ])
            ->jsonGetMetadata()
            ->getResponseField('rows'), function ($msAttribute) {
            return $msAttribute['type'] == 'customentity';
        });

        $msCounterparty = new Counterparty($msConnect);
        $metaDataCounterparty = array_filter($msCounterparty
            ->setFilter([
                'type' => 'string'
            ])
            ->jsonGetMetadata()
            ->getResponseField('rows'), function ($msAttribute) {
            return $msAttribute['type'] == 'string';
        });

        $uuidUserPropFilterProduct = Option::get(Helper::MODULE_ID, 'multiSiteProductsFilterProp', "default");

        $uuidDictionaryByFilterProduct = Option::get(Helper::MODULE_ID, "multiSiteProductsFilterDictionary", '');
        $uuidEntityByFilterProduct = Option::get(Helper::MODULE_ID, "multiSiteProductsFilterDictionaryEntity", '');

        $listDictionaryEntities = [];
        if ($uuidUserPropFilterProduct && ($uuidUserPropFilterProduct != "default") && $uuidDictionaryByFilterProduct) {
            $listDictionaryEntities = $this->getListEntitiesByUUIDDictionary($uuidDictionaryByFilterProduct);
        }

        return [
            "isAdvancedConfig" => !!Option::get(Helper::MODULE_ID, "isAdvancedConfig", 0),
            "typeConfig" => [
                "list" => [
                    [
                        "code" => "oneMS_ManySites",
                        "value" => Loc::getMessage('ADVANCED_MODE_ONE_MS_MANY_SITE')
                    ]
                ],
                "value" => Option::get(Helper::MODULE_ID, 'typeConfig')
            ],
            "multiSiteOrderProp" => [
                "list" => array_map(function ($msStringAttribute) {
                    return [
                        'code' => $msStringAttribute['id'],
                        'value' => $msStringAttribute['name']
                    ];
                }, $metaDataOrders),
                "value" => Option::get(Helper::MODULE_ID, 'multiSiteOrderProp')
            ],
            "multiSiteCounterpartyProp" => [
                "list" => array_map(function ($msStringAttribute) {
                    return [
                        'code' => $msStringAttribute['id'],
                        'value' => $msStringAttribute['name']
                    ];
                }, $metaDataCounterparty),
                "value" => Option::get(Helper::MODULE_ID, 'multiSiteCounterpartyProp')
            ],
            "multiSiteProductsUploadMode" => [
                "list" => array_merge(
                    [
                        [
                            "code" => "default",
                            "value" => Loc::getMessage('PRODUCT_MODE_DEFAULT'),
                            "subDictionaryHref" => ""
                        ]
                    ],
                    array_map(function ($msStringAttribute) {
                        return [
                            'code' => $msStringAttribute['id'],
                            'value' => Loc::getMessage('PRODUCT_MODE_PATTERN_TITLE_ATTRIBUTE_FILTER', [
                                "#TITLE_PROP#" => $msStringAttribute['name']
                            ]),
                            "subDictionaryHref" => $msStringAttribute['customEntityMeta']['href']
                        ];
                    }, $metaDataProducts)
                ),
                "value" => $uuidUserPropFilterProduct
            ],
            'dictionaryEntities' => [
                "list" => !empty($listDictionaryEntities) ? $listDictionaryEntities['dictionaryEntities'] : [],
                "value" => $uuidEntityByFilterProduct
            ]
        ];
    }

    public function getSettingsAction(): array
    {
        return $this->getAllSettings();
    }

    public function saveSettingsAction(array $params): array
    {
        Option::set(
            Helper::MODULE_ID,
            "isAdvancedConfig",
            (isset($params['isAdvancedConfig']) ? $params['isAdvancedConfig'] : 0));

        Option::set(
            Helper::MODULE_ID,
            "typeConfig",
            !empty($params["typeConfig"]) ? $params["typeConfig"] : ""
        );

        Option::set(
            Helper::MODULE_ID,
            "multiSiteOrderProp",
            !empty($params["multiSiteOrderProp"]) ? $params["multiSiteOrderProp"] : ""
        );

        Option::set(
            Helper::MODULE_ID,
            "multiSiteCounterpartyProp",
            !empty($params["multiSiteCounterpartyProp"]) ? $params["multiSiteCounterpartyProp"] : ""
        );

        if ($params["multiSiteProductsUploadMode"] != "default") {
            Option::set(
                Helper::MODULE_ID,
                "multiSiteProductsFilterProp",
                !empty($params["multiSiteProductsUploadMode"]) ? $params["multiSiteProductsUploadMode"] : ""
            );

            Option::set(
                Helper::MODULE_ID,
                "multiSiteProductsFilterDictionary",
                !empty($params["idDictionaryOfFilter"]) ? $params["idDictionaryOfFilter"] : ""
            );

            Option::set(
                Helper::MODULE_ID,
                "multiSiteProductsFilterDictionaryEntity",
                !empty($params["multiSiteProductsFilterDictionaryEntity"]) ? $params["multiSiteProductsFilterDictionaryEntity"] : ""
            );
        } else {
            Option::delete(Helper::MODULE_ID, ["name" => "multiSiteProductsFilterProp"]);
            Option::delete(Helper::MODULE_ID, ["name" => "multiSiteProductsFilterDictionary"]);
            Option::delete(Helper::MODULE_ID, ["name" => "multiSiteProductsFilterDictionaryEntity"]);
        }

        $this->infoSettingsLogWithUser("SAVE_EXTRA_SETTINGS");

        return $this->getAllSettings();
    }

    public function getListEntitiesByUUIDDictionary($idDictionary)
    {
        $rowsCustomEntities = CustomEntity::createByDefaultConnection()
            ->setPersonalPartHref($idDictionary)
            ->jsonGet()
            ->getResponseField('rows');

        return [
            'dictionaryEntities' => array_map(function ($msEntity) {
                return [
                    'code' => $msEntity['id'],
                    'value' => $msEntity['name']
                ];
            }, $rowsCustomEntities)
        ];
    }

    public function uploadDictionaryEntityAction(array $params): array
    {
        $idDictionary = CustomEntity::extractUUIDFromHref($params['hrefSubDictionary']);

        return $this->getListEntitiesByUUIDDictionary($idDictionary);
    }

    public function configureActions()
    {
        return [
            'getSettings' => [],
            'saveSettings' => [],
            'uploadDictionaryEntity' => [],
        ];
    }
}