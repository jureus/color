<?

use Bitrix\Sale\Order;
use Bitrix\Sale\ShipmentCollection;
use Bitrix\Main\Config\Option;
use Design2u\Syncms\Helper;
use Design2u\Syncms\Logger\OrderLogger;
use Bitrix\Main\EventManager;
use Design2u\Syncms\MS\Endpoints\CustomEntity;
use Design2u\Syncms\Ms\Endpoints\Demand;
use Design2u\Syncms\MS\Endpoints\Demand as DemandMS;
use Design2u\Syncms\MS\Endpoints\Organization;
use Design2u\Syncms\MS\Endpoints\Service;
use Design2u\Syncms\MS\Endpoints\Store;
use Bitrix\Main\Localization\Loc;
use Design2u\Syncms\MS\Endpoints\CustomerOrder;
use Design2u\Syncms\MS\EntityFactory;
use Design2u\Syncms\MS\HttpClient;
use Design2u\Syncms\Services\Collection;

class CSyncDemandToMS
{
    private array $demand_ms;
    private array $order_ms;
    private array $order_site;
    private array $demand_site;
    private $type_demand;
    private $external_delivery;
    private $demand_treck;
    private $demand_raz_deliv;
    private $can_add;
    private $can_update;
    private $can_delete;
    private $error_get_demand_ms;
    public $created_date;
    private $ordersLogger;
    private string $uuidOrganization;
    private string $uuidStore;
    private array $set_data = [];
    private array $demand_statuses;

    function __construct($external_demand)
    {
        $this->demand_site = [];
        $this->demand_ms = [];
        $this->order_site = [];
        $this->order_ms = [];
        $this->error_get_demand_ms = false;

        $this->type_demand = Option::get(Helper::MODULE_ID, 'aprixit_sync_demand_sposob');
        $this->demand_treck = Option::get(Helper::MODULE_ID, "aprixit_sync_demand_treck");
        $this->can_add = COption::GetOptionInt(Helper::MODULE_ID, 'aprixit_sync_demand_add');
        $this->can_update = COption::GetOptionInt(Helper::MODULE_ID, 'aprixit_sync_demand_upd');
        $this->can_delete = COption::GetOptionInt(Helper::MODULE_ID, 'aprixit_sync_demand_del');
        $this->uuidOrganization = Option::get(Helper::MODULE_ID, 'aprixit_sync_order_organization');
        $this->uuidStore = Option::get(Helper::MODULE_ID, 'aprixit_sync_order_sklad');
        $this->demand_raz_deliv = COption::GetOptionString(Helper::MODULE_ID, "aprixit_sync_demand_raz_deliv");
        $this->demand_statuses = CAprixitPropsDB::GetDemandStatus();
        $this->external_delivery = Helper::CODE_DEFAULT_DELIVERY;

        $this->getData($external_demand);

        $isCollectDetailLogs = Option::get(Helper::MODULE_ID, 'isCollectDetailLogs', 0);
        $this->ordersLogger = new OrderLogger($_SERVER['DOCUMENT_ROOT'], !!$isCollectDetailLogs);
    }

    public function getData($external_demand)
    {
        $dbResPay = ShipmentCollection::getList([
            'select' => ['*'],
            'filter' => [
                '=XML_ID' => $external_demand,
            ]
        ]);

        if ($shipment_site = $dbResPay->fetch()) {
            $this->demand_site = $shipment_site;
            $this->getDemandMS();
            $this->getOrder();
            $this->getDemandPositions();
        }
    }

    private function getDemandPositions()
    {
        $order = Order::load($this->order_site['ID']);
        $shipmentCollection = $order->getShipmentCollection();
        $shipment = $shipmentCollection->getItemById($this->demand_site['ID']);
        $shipmentItemCollection = $shipment->getShipmentItemCollection();
        foreach ($shipmentItemCollection as $item) {
            $basketItem = $item->getBasketItem();
            if (!$basketItem->isBundleChild()) {
                if ($basketItem->isBundleParent()) {
                    $type = 'bundle';
                } elseif (str_contains($basketItem->getField("PRODUCT_XML_ID"), "#")) {
                    $type = 'variant';
                } else {
                    $type = "product";
                }

                $this->demand_site['POSITIONS'][$basketItem->getField('PRODUCT_XML_ID')]['QUANTITY'] = $item->getQuantity();
                $this->demand_site['POSITIONS'][$basketItem->getField('PRODUCT_XML_ID')]['PRICE'] = $basketItem->getPrice();
                $this->demand_site['POSITIONS'][$basketItem->getField('PRODUCT_XML_ID')]['TYPE'] = $type;
            }
        }
    }

    private function getDemandMS(): void
    {
        if (!empty($this->demand_site)) {
            $listFindDemand = Demand::createByDefaultConnection()
                ->setFilter([
                    "externalCode" => $this->demand_site['XML_ID']
                ])
                ->jsonGet()
                ->getResponseField('rows');

            if (!empty($listFindDemand)) {
                $this->demand_ms = Collection::collect($listFindDemand)->first();
            }
        }
    }

    private function getOrder(): void
    {
        $this->order_site = CSaleOrder::GetByID($this->demand_site['ORDER_ID']);
        $orderDateInsert = $this->order_site['DATE_INSERT'];
        $arDateInsert = explode(' ', $orderDateInsert);
        $this->created_date = date('d.m.Y', strtotime(reset($arDateInsert)));
        if (!empty($this->order_site)) {
            $findOrders = CustomerOrder::createByDefaultConnection()
                ->setFilter([
                    "externalCode" => $this->order_site['ID']
                ])
                ->jsonGet()
                ->getResponseField('rows');

            if (!empty($findOrders)) {
                $this->order_ms = Collection::collect($findOrders)->first();
            }
        }
    }

    private function setStatus(): void
    {
        if (!empty($this->demand_statuses[$this->demand_site['STATUS_ID']])) {
            $this->set_data["state"] = [
                "meta" => Demand::createStateMetadataByID($this->demand_statuses[$this->demand_site['STATUS_ID']])
            ];
        }
    }

    private function setPositions(): self
    {
        $arGroupPositions = Collection::collect($this->demand_site["POSITIONS"])->mapToGroups(function ($position, $extCode) {
            if (str_contains($extCode, "#")) {
                $arExtCode = explode("#", $extCode);
                $extCode = $arExtCode[count($arExtCode) - 1];
            }

            return [
                $position["TYPE"] => [
                    "QUANTITY" => $position['QUANTITY'],
                    "PRICE" => floatval($position['PRICE']) * 100,
                    "XML_ID" => $extCode
                ]
            ];
        })->toArray();

        foreach ($arGroupPositions as $codeGroupEntities => $arEntities) {
            if (!empty($arEntities)) {
                /** @var HttpClient $entityMSClient */
                $entityMSClient = EntityFactory::getEntity($codeGroupEntities)::createByDefaultConnection();
                $existEntities = $entityMSClient
                    ->setFilter([
                        'externalCode' => Collection::collect($arEntities)->map(function ($arEntity) {
                            return $arEntity['XML_ID'];
                        })->toArray()
                    ])
                    ->jsonGet()
                    ->getResponseField('rows');

                if (!empty($existEntities)) {
                    $chunkPositions = Collection::collect($existEntities)->map(function ($msItem) use ($arEntities) {
                        $targetItem = Collection::collect($arEntities)->filter(function ($arEntity) use ($msItem) {
                            return $arEntity['XML_ID'] == $msItem["externalCode"];
                        })->first();

                        return [
                            'assortment' => [
                                'meta' => $msItem['meta']
                            ],
                            'quantity' => $targetItem['QUANTITY'],
                            'price' => $targetItem['PRICE']
                        ];
                    })->toArray();

                    $this->set_data['positions'] = array_merge(!empty($this->set_data['positions']) ? $this->set_data['positions'] : [], $chunkPositions);
                }
            }
        }

        return $this;
    }

    private function CheckDelivery()
    {
        $ms_delivery = Service::createByDefaultConnection()
            ->setFilter([
                "externalCode" => $this->external_delivery
            ])
            ->jsonGet()
            ->getResponseField("rows");

        if (!empty($ms_delivery[0]['meta'])) {
            return $ms_delivery[0]['meta'];
        }

        return Service::createByDefaultConnection()
            ->setAllBodyFields([
                'name' => Loc::getMessage('DOSTAVKA_NAME'),
                'externalCode' => $this->external_delivery
            ])
            ->jsonPost()
            ->getResponseField("meta");
    }

    private function SetDelivery(): void
    {
        $delivery_meta = $this->CheckDelivery();

        if (!empty($delivery_meta) && is_array($delivery_meta)) {
            if (empty($this->demand_site['PRICE_DELIVERY'])) {
                $this->demand_site['PRICE_DELIVERY'] = 0;
            }

            $this->set_data['positions'][] = [
                'quantity' => 1,
                'price' => $this->demand_site['PRICE_DELIVERY'] * 100,
                'assortment' => ['meta' => $delivery_meta]
            ];
        }
    }

    public function setData(): void
    {
        $this->set_data = [
            'externalCode' => strval($this->demand_site['XML_ID'])
        ];

        if ($this->demand_site['DEDUCTED'] == 'Y') {
            $this->set_data['applicable'] = true;
        } else {
            $this->set_data['applicable'] = false;
        }

        $this->setPropValue($this->type_demand, $this->demand_site['DELIVERY_NAME']);
        $this->setPropValue($this->demand_treck, $this->demand_site['TRACKING_NUMBER']);
        $this->setPropValue($this->demand_raz_deliv, $this->demand_site['ALLOW_DELIVERY']);

        $this->setStatus();
        $this->setPositions();
        $this->SetDelivery();

        if (empty($this->demand_ms)) {
            $this->set_data['organization']['meta'] = Organization::createMetaArrayByID($this->uuidOrganization, ['mediaType']);
            $this->set_data['store']['meta'] = Store::createMetaArrayByID($this->uuidStore, ['mediaType']);
            $this->set_data['agent'] = $this->order_ms['agent'];
        }

        $this->set_data['description'] = strval($this->demand_site['COMMENTS']);

        if (!empty($this->demand_ms['customerOrder'])) {
            $this->set_data['customerOrder'] = $this->demand_ms['customerOrder'];
        } else {
            $this->set_data['customerOrder'] = ['meta' => $this->order_ms['meta']];
        }
    }

    private function setPropValue($prop_id, $value): void
    {
        if (!empty($prop_id)) {
            $msDemandAttributes = DemandMS::createByDefaultConnection()
                ->getAttributes()
                ->getResponseField("rows");

            if (!empty($msDemandAttributes)) {
                foreach ($msDemandAttributes as $attr) {
                    if ($attr['id'] == $prop_id) {
                        if ($attr['type'] == 'customentity') {
                            $url = explode('/', $attr['customEntityMeta']['href']);
                            $id = $url[10];
                            $res_val = $this->checkAndGetCustomEntity($id, $value);
                            if (!empty($res_val)) {
                                $this->set_data['attributes'][] = [
                                    'meta' => Demand::createAttributeMetadataByID($attr['id']),
                                    'value' => $res_val
                                ];
                            } else {
                                $this->set_data['attributes'][] = [
                                    'meta' => Demand::createAttributeMetadataByID($attr['id']),
                                    'value' => $this->createItemCustomEntity($id, $value)
                                ];
                            }
                        } else {
                            if ($attr['type'] == 'boolean') {
                                $value = $value == 'Y' ? true : false;
                            }

                            $this->set_data['attributes'][] = [
                                'meta' => Demand::createAttributeMetadataByID($attr['id']),
                                'value' => $value
                            ];
                        }
                    }
                }
            }
        }
    }

    private function checkAndGetCustomEntity($id, $name): array
    {
        $arFoundEntities = CustomEntity::createByDefaultConnection()
            ->setPersonalPartHref($id)
            ->setFilter([
                "name" => $name
            ])
            ->jsonGet()
            ->getResponseField("rows");

        $foundEntity = Collection::collect($arFoundEntities)
            ->first();

        if (!empty($foundEntity)) {
            return [
                'meta' => $foundEntity['meta']
            ];
        }

        return [];
    }

    private function createItemCustomEntity(string $id_prop, string $nameCustomEntity): array
    {
        $result_post = CustomEntity::createByDefaultConnection()
            ->setPersonalPartHref($id_prop)
            ->setAllBodyFields(['name' => $nameCustomEntity])
            ->jsonPost()
            ->getResponse();

        return [
            'meta' => $result_post['meta']
        ];
    }

    private function CheckFields(): void
    {
        if (empty($this->set_data['agent'])) {
            unset($this->set_data['agent']);
        }

        if (empty($this->set_data['customerOrder']['meta'])) {
            unset($this->set_data['customerOrder']);
        }
    }

    public function setShipmentToMS(): void
    {
        $this->CheckFields();

        $handlers = EventManager::getInstance()->findEventHandlers(Helper::MODULE_ID, "OnBeforeAprixSendDemandToMS");

        if (empty($this->demand_ms)) {
            if ($this->can_add && !$this->error_get_demand_ms && !empty($this->set_data['agent'])) {
                foreach ($handlers as $event) {
                    ExecuteModuleEventEx($event, ["CREATE", &$this->set_data]);
                }

                $result = Demand::createByDefaultConnection()
                    ->setAllBodyFields($this->set_data)
                    ->jsonPost()
                    ->getResponse();

                $this->ordersLogger->info(Loc::getMessage('SITE_MS') . Loc::getMessage('DEMAND_CREATED', ["#PLAT_ID#" => $result['name']]));
            }
        } else if ($this->can_update) {
            foreach ($handlers as $event) {
                ExecuteModuleEventEx($event, ["UPDATE", &$this->set_data]);
            }

            $result = Demand::createByDefaultConnection()
                ->setPersonalPartHref($this->demand_ms['id'])
                ->setAllBodyFields($this->set_data)
                ->jsonPut()
                ->getResponse();

            $this->ordersLogger->info(Loc::getMessage('SITE_MS') . Loc::getMessage('DEMAND_UPDATED', ["#PLAT_ID#" => $result['name']]));
        }
    }

    public function deleteShipmentInMS(): void
    {
        if (!empty($this->demand_ms) && $this->can_delete) {
            $result = Demand::createByDefaultConnection()
                ->setPersonalPartHref($this->demand_ms['id'])
                ->jsonDelete()
                ->getResponse();

            $this->ordersLogger->info(Loc::getMessage('SITE_MS') . Loc::getMessage('DEMAND_DELETED', ["#PLAT_ID#" => $result['name']]));

        }
    }
}