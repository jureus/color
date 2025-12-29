<?

use Axi\App;
use Axi\Regionality;
use Axi\Models\Catalog;
use Bitrix\Main\Config\Option;
use Bitrix\Main\Event;
use Bitrix\Catalog\StoreTable;
use Bitrix\Sale\Internals\OrderPropsValueTable;
use Bitrix\Sale\PaySystem\Manager as PaySystemManager;
use Design2u\Syncms\Configurations\Main as MainConfiguration;
use Design2u\Syncms\Configurations\Orders as OrderConfigurations;
use Design2u\Syncms\Exceptions\SkipProcessException;
use Design2u\Syncms\Helper;
use Design2u\Syncms\Logger\OrderLogger;
use Bitrix\Main\Localization\Loc;
use Bitrix\Sale\Delivery\Services\Manager as DeliveryServiceManager;
use Bitrix\Main\EventManager;
use Design2u\Syncms\MS\Endpoints\CustomEntity;
use Design2u\Syncms\MS\Endpoints\CustomerOrder;
use Design2u\Syncms\MS\Endpoints\SalesChannel;
use Design2u\Syncms\MS\Endpoints\Service;
use Design2u\Syncms\MS\Endpoints\Store;
use Design2u\Syncms\MS\Endpoints\Organization;
use Design2u\Syncms\MS\Endpoints\Group;
use Bitrix\Main\Application;
use Design2u\Syncms\Services\Collection;
use Design2u\Syncms\Services\Flow\Facades\Synchronization;
use Bitrix\Sale\Order;
use Design2u\Syncms\Site\Catalog as CatalogHelper;
use Design2u\Syncms\Site\Options;
use Design2u\Syncms\Site\Vat as VatHelper;

class CSyncOrders
{
    const LIST_NATIVE_PROPS_MS = ['shipmentAddress'];

    private array $relationPropsByPersonType;
    private array $location;
    private $set_delivery;
    private string $idAttributeForDeliveryName;
    private $write_sale_name;
    private $tag_kontragent;
    private string $idAttributeForDeliveryDate;
    private $write_status;
    private $sync_description;
    private $statusesMS;
    private $attributesMS;
    private $order_id;
    private $reserv;
    private $prefix;
    private $sklad;
    private $organization;
    private $order_group;
    public $must_create;
    private string $idAttributeForOrderNumber;
    private $prop_set_order;
    private $type_payments;
    private $kontragent_props;
    private $type_payment_default;
    private $typeUploadNameOrder;
    private $orderLogger;
    private $mainContext;
    private bool $isSeparateNamingDeliveryPositions;
    private OrderConfigurations $orderConfigs;
    private array $listDeliveryRelations;
    private array $formatOrderBodyToMS = [];
    private Order|null $siteOrder;
    private array $extraMSOrderData = [];
    private array $listVat;
    private int $idCatalog;
    private int $idSKUIBlock;
    private string $defaultSalesChannel;

    function __construct($order_id)
    {
        $this->orderConfigs = new OrderConfigurations();
        $this->relationPropsByPersonType = CAprixitPropsDB::GetOrderProps();
        $this->location = CAprixitPropsDB::GetOrderLocation();
        $this->set_delivery = COption::GetOptionInt(Helper::MODULE_ID, "aprixit_sync_order_set_deliv");
        $this->idAttributeForDeliveryName = COption::GetOptionString(Helper::MODULE_ID, 'aprixit_sync_order_dost_prop');
        $this->write_sale_name = COption::GetOptionString(Helper::MODULE_ID, 'aprixit_sync_order_type_pay');
        $this->tag_kontragent = COption::GetOptionString(Helper::MODULE_ID, "aprixit_sync_order_kontragents_metka");
        $this->idAttributeForDeliveryDate = COption::GetOptionString(Helper::MODULE_ID, 'aprixit_sync_order_dost_date_prop');
        $this->write_status = $this->orderConfigs->getOrderStatusMapping();
        $this->sync_description = COption::GetOptionInt(Helper::MODULE_ID, "aprixit_sync_order_description");
        $this->type_payments = CAprixitPropsDB::GetTypePayments();
        $this->kontragent_props = CAprixitPropsDB::GetKontrAgentProps();
        $this->order_id = $order_id;
        $this->reserv = COption::GetOptionInt(Helper::MODULE_ID, "aprixit_sync_order_rezerv");
        $this->prefix = COption::GetOptionString(Helper::MODULE_ID, 'aprixit_sync_order_prefix');
        $this->sklad = COption::GetOptionString(Helper::MODULE_ID, 'aprixit_sync_order_sklad');
        $this->organization = COption::GetOptionString(Helper::MODULE_ID, 'aprixit_sync_order_organization');
        $this->order_group = COption::GetOptionString(Helper::MODULE_ID, 'aprixit_sync_order_group');
        $this->idAttributeForOrderNumber = COption::GetOptionString(Helper::MODULE_ID, 'aprixit_sync_order_number');
        $this->prop_set_order = COption::GetOptionString(Helper::MODULE_ID, 'aprixit_sync_order_prop_to_site');
        $this->type_payment_default = COption::GetOptionString(Helper::MODULE_ID, "aprixit_sync_type_payments_default");
        $this->typeUploadNameOrder = Option::get(Helper::MODULE_ID, "aprixit_sync_order_type_name_upload");
        $this->must_create = false;
        $isCollectDetailLogs = Option::get(Helper::MODULE_ID, 'isCollectDetailLogs', 0);
        $this->orderLogger = new OrderLogger($_SERVER['DOCUMENT_ROOT'], !!$isCollectDetailLogs);
        $this->mainContext = Application::getInstance()->getContext();
        $this->isSeparateNamingDeliveryPositions = Options::getBoolean("isCreateServicePerDelivery");
        $this->listDeliveryRelations = $this->orderConfigs->getDeliveryRelations();
        $this->listVat = (new VatHelper())->getListVatIdByRate();
        $this->idCatalog = (new MainConfiguration())->getCatalogID();
        $arSkuCatalogIDs = (new CatalogHelper())->getRelationSKUIBlockIDByIDCatalog($this->idCatalog);
        $this->idSKUIBlock = (int)$arSkuCatalogIDs["IBLOCK_ID"];

        $this->defaultSalesChannel = $this->orderConfigs->getDefaultSalesChannel();

        $addressAdditionalProps = $this->orderConfigs->getAddressAdditionalProps();
	    if (empty($addressAdditionalProps)) {
		    $this->orderConfigs->setAddressAdditionalProps([
			    'FLOOR',
			    'HOUSE',
			    'FLAT',
			    'INTERCOM',
			    'NAME_RECIPIENT',
			    'PHONE_RECIPIENT'
		    ]);

		    $this->orderConfigs->setAddressAdditionalPropsLabels([
			    'FLOOR'           => 'Этаж',
			    'HOUSE'           => 'Дом',
			    'FLAT'            => 'Квартира',
			    'INTERCOM'        => 'Домофон',
			    'NAME_RECIPIENT'  => 'Получатель',
			    'PHONE_RECIPIENT' => 'Телефон получателя'
		    ]);
	    }
    }

    private function checkOrderPropsByTypePerson(int $type_person): void
    {
        $result_types = [];
        foreach ($this->type_payments as $type_ms => $type_site) {
            if ($type_site == $type_person) {
                $result_types[] = $type_ms;
            }
        }

        if (count($result_types) > 1 && in_array($this->type_payment_default, $result_types)) {
            $type_person = $result_types[array_search($this->type_payment_default, $result_types)];
        } else {
            $type_person = end($result_types);
        }

        if (isset($this->relationPropsByPersonType[$type_person]) && !empty($this->relationPropsByPersonType[$type_person]) && is_array($this->relationPropsByPersonType[$type_person])) {
            $this->relationPropsByPersonType = array_flip($this->relationPropsByPersonType[$type_person]);
        } else {
            $this->relationPropsByPersonType = [];
        }
    }

    public function isUploadOrderByStatus(string $statusCode): bool
    {
        $listAllowedStatuses = $this->orderConfigs->getListAllowedStatuses();
        if (empty($listAllowedStatuses) || in_array($statusCode, $listAllowedStatuses)) {
            return true;
        }

        return false;
    }

    public function getSiteOrder(): self
    {
        $this->orderLogger->info(Loc::getMessage("LOG_COLLECT_ORDER_SITE"));
        $this->siteOrder = Order::load($this->order_id);
        if (!$this->siteOrder) {
            throw new Exception("Order not found");
        }

        if (!$this->isUploadOrderByStatus($this->siteOrder->getField("STATUS_ID"))) {
            throw new SkipProcessException(Loc::getMessage("SKIP_PROCESS_ERROR_ORDER_TO_MS", [
                "#ORDER_ID#" => $this->order_id,
                "#STATUS_ID#" => $this->siteOrder->getField("STATUS_ID")
            ]));
        }

        if ($this->sync_description) {
            $this->formatOrderBodyToMS["description"] = !empty($this->siteOrder->getField("USER_DESCRIPTION")) ? $this->siteOrder->getField("USER_DESCRIPTION") : "";
        }

        $this->formatOrderBodyToMS['applicable'] = !$this->siteOrder->isCanceled();
        $this->checkOrderPropsByTypePerson($this->siteOrder->getPersonTypeId());

        $dbProps = OrderPropsValueTable::getList([
            "filter" => [
                "ORDER_ID" => $this->siteOrder->getId()
            ],
            "select" => [
                "VALUE",
                "CODE",
                "TYPE" => "PROPERTY.TYPE"
            ]
        ]);

        $orderPropsCollection = $this->siteOrder->getPropertyCollection();

        $allOrderProps = [];
        while ($arProp = $dbProps->Fetch()) {
            $allOrderProps[$arProp['CODE']] = $arProp;
        }

        $addressAdditionalProps = $this->orderConfigs->getAddressAdditionalProps();

        foreach ($allOrderProps as $arProp) {
            $isAddressPart = false;
            if (array_key_exists($arProp['CODE'], $this->relationPropsByPersonType)) {
                $msFieldName = $this->relationPropsByPersonType[$arProp['CODE']];
                if ($msFieldName === 'shipmentAddress') {
                    $isAddressPart = true;
                }
            }

            if ($isAddressPart || in_array($arProp['CODE'], $addressAdditionalProps)) {
                continue;
            }

            if (array_key_exists($arProp['CODE'], $this->relationPropsByPersonType)) {
                if ($arProp['TYPE'] == "CHECKBOX") {
                    $arProp['VALUE'] = $arProp['VALUE'] == 'Y';
                }
                if (in_array($this->relationPropsByPersonType[$arProp['CODE']], self::LIST_NATIVE_PROPS_MS)) {
                    if ($this->relationPropsByPersonType[$arProp['CODE']] !== 'shipmentAddress') {
                        $this->formatOrderBodyToMS[$this->relationPropsByPersonType[$arProp['CODE']]] = $arProp['VALUE'];
                    }
                } else {
                    $this->formatOrderBodyToMS['attributes'][$this->relationPropsByPersonType[$arProp['CODE']]] = $arProp['VALUE'];
                }
            }

            if (!empty($this->location)) {
                if (array_key_exists($arProp['CODE'], $this->location)) {
                    if (!empty($this->location[$arProp['CODE']])) {
                        if (in_array($this->location[$arProp['CODE']], self::LIST_NATIVE_PROPS_MS)) {
                            if ($this->location[$arProp['CODE']] !== 'shipmentAddress') {
                                $this->formatOrderBodyToMS[$this->location[$arProp['CODE']]] = $arProp['VALUE'];
                            }
                        } else {
                            $this->formatOrderBodyToMS['attributes'][$this->location[$arProp['CODE']]] = $orderPropsCollection->getItemByOrderPropertyCode($arProp['CODE'])->getViewHtml();
                        }
                    }
                }
            }
        }

        $this->buildShipmentAddress($allOrderProps, $addressAdditionalProps);

        if (!empty($this->idAttributeForOrderNumber)) {
            $this->formatOrderBodyToMS['attributes'][$this->idAttributeForOrderNumber] = $this->siteOrder->getField('ACCOUNT_NUMBER');
        }

        return $this;
    }

    private function buildShipmentAddress(array $allOrderProps, array $additionalPropsCodes): void
    {
	    $shipmentCollection = $this->siteOrder->getShipmentCollection();
	    foreach ($shipmentCollection as $shipment) {
		    $shipmentStoreId = $shipment->getStoreId();
		    if (!empty($shipmentStoreId)) {
			    $this->formatOrderBodyToMS['shipmentAddress'] = 'Самовывоз';
			    return;
		    }
	    }

	    $addressComponents = [
		    'city'      => '',
		    'street'    => '',
		    'house'     => '',
		    'apartment' => '',
		    'addInfo'   => []
	    ];

        $mainAddress = '';
        foreach ($allOrderProps as $arProp) {
            if (array_key_exists($arProp['CODE'], $this->relationPropsByPersonType)) {
                $msFieldName = $this->relationPropsByPersonType[$arProp['CODE']];
                if ($msFieldName === 'shipmentAddress' && !empty($arProp['VALUE'])) {
                    $mainAddress = trim($arProp['VALUE']);
                    break;
                }
            }
        }

        if (empty($mainAddress) && !empty($this->location)) {
            foreach ($allOrderProps as $arProp) {
                if (array_key_exists($arProp['CODE'], $this->location)) {
                    $msFieldName = $this->location[$arProp['CODE']];
                    if ($msFieldName === 'shipmentAddress' && !empty($arProp['VALUE'])) {
                        $orderPropsCollection = $this->siteOrder->getPropertyCollection();
                        $mainAddress = trim($orderPropsCollection->getItemByOrderPropertyCode($arProp['CODE'])->getViewHtml());
                        break;
                    }
                }
            }
        }

        if (!empty($mainAddress)) {
            $parsedAddress = $this->parseMainAddress($mainAddress);
            if (!empty($parsedAddress['city'])) {
                $addressComponents['city'] = $parsedAddress['city'];
            }
            if (!empty($parsedAddress['street'])) {
                $addressComponents['street'] = $parsedAddress['street'];
            }
            if (empty($parsedAddress['city']) && empty($parsedAddress['street'])) {
                $addressComponents['addInfo'][] = $mainAddress;
            }
        }

        $additionalPropsLabels = $this->orderConfigs->getAddressAdditionalPropsLabels();
        foreach ($additionalPropsCodes as $propCode) {
            if (isset($allOrderProps[$propCode]) && !empty($allOrderProps[$propCode]['VALUE'])) {
                $propValue = trim($allOrderProps[$propCode]['VALUE']);

                if (empty($propValue) || $propValue === 'N') {
                    continue;
                }

                $label = $additionalPropsLabels[$propCode] ?? '';

                switch ($allOrderProps[$propCode]['TYPE']) {
                    case 'NUMBER':
                        if ($propCode === 'FLOOR') {
                            $addressComponents['addInfo'][] = 'этаж ' . $propValue;
                        } elseif ($propCode === 'FLAT') {
                            $addressComponents['apartment'] = $propValue;
                        } elseif ($propCode === 'HOUSE') {
                            $addressComponents['house'] = $propValue;
                        } else {
                            $addressComponents['addInfo'][] = (!empty($label) ? $label . ' ' : '') . $propValue;
                        }
                        break;
                    case 'Y/N':
                        if ($propValue === 'Y') {
                            if ($propCode === 'INTERCOM') {
                                $addressComponents['addInfo'][] = 'домофон есть';
                            } elseif (!empty($label)) {
                                $addressComponents['addInfo'][] = $label;
                            }
                        }
                        break;
                    case 'STRING':
                    default:
                        if ($propCode === 'HOUSE') {
                            $addressComponents['house'] = $propValue;
                        } elseif ($propCode === 'FLAT') {
                            $addressComponents['apartment'] = $propValue;
                        } elseif ($propCode === 'NAME_RECIPIENT') {
                            $addressComponents['addInfo'][] = 'Получатель: ' . $propValue;
                        } elseif ($propCode === 'PHONE_RECIPIENT') {
                            $addressComponents['addInfo'][] = 'Тел. получателя: ' . $propValue;
                        } elseif (!empty($label)) {
                            $addressComponents['addInfo'][] = $label . ': ' . $propValue;
                        } else {
                            $addressComponents['addInfo'][] = $propValue;
                        }
                        break;
                }
            }
        }

        $hasAddressData = !empty($addressComponents['city']) || !empty($addressComponents['street']) ||
            !empty($addressComponents['house']) || !empty($addressComponents['apartment']) ||
            !empty($addressComponents['addInfo']);

        if ($hasAddressData) {
            $shipmentAddressFullObj = [];

            if (!empty($addressComponents['city'])) {
                $shipmentAddressFullObj['city'] = trim($addressComponents['city']);
            }
            if (!empty($addressComponents['street'])) {
                $shipmentAddressFullObj['street'] = trim($addressComponents['street']);
            }
            if (!empty($addressComponents['house'])) {
                $shipmentAddressFullObj['house'] = trim($addressComponents['house']);
            }
            if (!empty($addressComponents['apartment'])) {
                $shipmentAddressFullObj['apartment'] = trim($addressComponents['apartment']);
            }
            if (!empty($addressComponents['addInfo'])) {
                $addInfoStr = implode(', ', $addressComponents['addInfo']);
                if (!empty(trim($addInfoStr))) {
                    $shipmentAddressFullObj['addInfo'] = trim($addInfoStr);
                }
            }

            if (!empty($shipmentAddressFullObj)) {
                $shipmentAddressFullObj = array_filter($shipmentAddressFullObj, function($value) {
                    return $value !== '' && $value !== null;
                });

                if (!empty($shipmentAddressFullObj)) {
                    $this->formatOrderBodyToMS['shipmentAddressFull'] = $shipmentAddressFullObj;
                }
            }
        }
    }

    private function parseMainAddress(string $address): array
    {
        $result = ['city' => '', 'street' => ''];

        $address = trim($address);

        $parts = array_map('trim', explode(',', $address));

        foreach ($parts as $part) {
            if (preg_match('/^(г\.?\s+|город\s+)(.+)$/iu', $part, $cityMatches)) {
                $cityName = trim($cityMatches[2]);
                if (!preg_match('/(ул\.?|улица|проспект|пр\.?|переулок|пер\.?|бульвар|б-р|шоссе|ш\.?|проезд|площадь|пл\.?)/iu', $cityName)) {
                    $result['city'] = $cityName;
                    break;
                }
            }
        }

        if (empty($result['city']) && count($parts) > 0) {
            $firstPart = $parts[0];
            if (preg_match('/^(г\.?\s*|город\s*)(.+)$/iu', $firstPart, $matches)) {
                $potentialCity = trim($matches[2]);
                if (!preg_match('/(ул\.?|улица|проспект|пр\.?|переулок|пер\.?|бульвар|б-р|шоссе|ш\.?|проезд|площадь|пл\.?)/iu', $potentialCity)) {
                    $result['city'] = $potentialCity;
                }
            }
        }

        foreach ($parts as $part) {
            if (preg_match('/^р-н\s+/iu', $part)) {
                continue;
            }

            if (preg_match('/^(ул\.?\s+|улица\s+|проспект\s+|пр-?\.?кт\s+|пр-?д\s+|переулок\s+|пер\.?\s+|бульвар\s+|б-р\s+|шоссе\s+|ш\.?\s+|проезд\s+|площадь\s+|пл\.?\s+)(.+)$/iu', $part, $streetMatches)) {
                $streetName = trim($streetMatches[2]);
                if (!empty($streetName)) {
                    $result['street'] = $part;
                    break;
                }
            }
            elseif (preg_match('/^(.+)\s+(ул\.?|улица|проспект|пр-?\.?кт|пр-?д|переулок|пер\.?|бульвар|б-р|шоссе|ш\.?|проезд|площадь|пл\.?)$/iu', $part, $streetMatches)) {
                $streetName = trim($streetMatches[1]);
                if (!empty($streetName) && !preg_match('/^(г\.?\s*|город\s*|р-н\s*)/iu', $streetName)) {
                    $result['street'] = $part;
                    break;
                }
            }
            elseif (preg_match('/\b(пр-?\.?кт|проспект|пр-?д)\b/iu', $part) && !preg_match('/^(г\.?\s*|город\s*|р-н\s*)/iu', $part)) {
                $result['street'] = $part;
                break;
            }
        }

        if (empty($result['street']) && count($parts) > 0) {
            foreach ($parts as $part) {
                if (!empty($result['city']) && strpos($part, $result['city']) !== false) {
                    continue;
                }
                if (preg_match('/^(г\.?\s*|город\s*)/iu', $part)) {
                    continue;
                }
                if (preg_match('/^р-н\s+/iu', $part)) {
                    continue;
                }
                if (preg_match('/\b(область|край|республика|округ)\b/iu', $part)) {
                    continue;
                }
                $result['street'] = $part;
                break;
            }
        }

        return $result;
    }

    public function getMSOrder(): self
    {
        if (empty($this->siteOrder)) {
            throw new Exception(Loc::getMessage("ERROR_FIND_ORDER_SITE", [
                "#ORDER_ID#" => $this->order_id
            ]));
        }

        $ordersFilter = $this->getFilterAdvancedMode($this->siteOrder->getId());

        $rowsFoundOrders = CustomerOrder::createByDefaultConnection()
            ->setFilter($ordersFilter)
            ->setLimit(100)
            ->setExpand("positions.assortment")
            ->jsonGet()
            ->getResponseField('rows');

        $order = Collection::collect($rowsFoundOrders)->first();
        if (!empty($order)) {
            $this->extraMSOrderData["idOrder"] = $order['id'];
            $this->extraMSOrderData["orderName"] = $order["name"];
            $this->extraMSOrderData['meta'] = $order['meta'];
            $this->extraMSOrderData['reservedSum'] = $order['reservedSum'];
            $this->extraMSOrderData['services'] = $this->getOnlyServices($order["positions"]["rows"]);
            $this->extraMSOrderData['delivery_position'] = $this->getOnlyDeliveryPositions($order["positions"]["rows"]);

        }

        $this->must_create = empty($order);
        $this->formatOrderBodyToMS["externalCode"] = (string)$this->siteOrder->getId();

        return $this;
    }

    private function getNameChildDelivery(string $deliveryName, string $parentName): string
    {
        return $parentName . ' (' . $deliveryName . ')';
    }

    private function setDeliveryData(): self
    {
        if ($this->set_delivery) {
            $deliveryIds = $this->siteOrder->getDeliveryIdList();
            if (empty($deliveryIds)) {
                return $this;
            }

            $firstDeliveryID = Collection::collect($deliveryIds)->first();
            $arSiteDeliveryData = DeliveryServiceManager::getById($firstDeliveryID);
            $codeDelivery = Helper::CODE_DEFAULT_DELIVERY;
            $deliveryServiceName = Loc::getMessage('DOSTAVKA_NAME');

            if ($this->isSeparateNamingDeliveryPositions) {
                $foundRelation = Collection::collect($this->listDeliveryRelations)
                    ->filter(fn(array $arDeliveryRelation) => $arDeliveryRelation['siteValue'] == $firstDeliveryID)
                    ->toArray();

                if (!empty($foundRelation)) {
                    $firstRelation = Collection::collect($foundRelation)->first();
                    $codeDelivery = $firstRelation['msValue'];
                    $deliveryServiceName = $arSiteDeliveryData["NAME"];
                }
            }

            $listMSDelivery = Service::createByDefaultConnection()
                ->setFilter([
                    "externalCode" => $codeDelivery
                ])
                ->jsonGet()
                ->getResponseField("rows");

            if (!empty($listMSDelivery)) {
                $firstFoundDelivery = Collection::collect($listMSDelivery)->first();
                $msDeliveryMeta = $firstFoundDelivery["meta"];
            } else {
                $msDeliveryMeta = Service::createByDefaultConnection()
                    ->setAllBodyFields([
                        'name' => $deliveryServiceName,
                        'externalCode' => $codeDelivery,
                        'code' => $codeDelivery,
                    ])
                    ->jsonPost()
                    ->getResponseField('meta');
            }

            if (!empty($msDeliveryMeta) && is_array($msDeliveryMeta) && !empty($this->siteOrder->getField("PRICE_DELIVERY"))) {
                $deliveryPosition = [
                    'quantity' => 1,
                    'price' => $this->siteOrder->getField("PRICE_DELIVERY") * 100,
                    'assortment' => [
                        'meta' => $msDeliveryMeta
                    ]
                ];

                if (!empty($arSiteDeliveryData['VAT_ID']) && isset($this->listVat[$arSiteDeliveryData['VAT_ID']])) {
                    $deliveryPosition['vat'] = (int)$this->listVat[$arSiteDeliveryData['VAT_ID']];
                }
                $this->formatOrderBodyToMS['positions'][] = $deliveryPosition;
            } else if ($this->extraMSOrderData['delivery_position']['price'] > 0) {
                $this->formatOrderBodyToMS['positions'][] = $this->extraMSOrderData['delivery_position'];
            }
        }

        if (!empty($this->idAttributeForDeliveryName)) {
            $arDeliveryServices = DeliveryServiceManager::getActiveList();
            $listAllDeliveries = Collection::collect($arDeliveryServices)
                ->mapWithKeys(fn($arDelivery) => [$arDelivery["ID"] => $arDelivery])
                ->toArray();

            if ($this->siteOrder) {
                $targetDelivery = $listAllDeliveries[$firstDeliveryID];
                $deliveryName = $targetDelivery['PARENT_ID'] ? $this->getNameChildDelivery($targetDelivery['NAME'], $listAllDeliveries[$targetDelivery['PARENT_ID']]['NAME']) : $targetDelivery['NAME'];
                if (Helper::isUUID($this->idAttributeForDeliveryName)) {
                    $this->formatOrderBodyToMS['attributes'][$this->idAttributeForDeliveryName] = $deliveryName;
                } else {
                    $this->formatOrderBodyToMS[$this->idAttributeForDeliveryName] = $deliveryName;
                }

                if ($this->idAttributeForDeliveryDate) {
                    $shipmentCollection = $this->siteOrder->getShipmentCollection();
                    foreach ($shipmentCollection as $shipment) {
                        $date_insert = $shipment->getField('DATE_INSERT');

                        if (Helper::isUUID($this->idAttributeForDeliveryDate)) {
                            $this->formatOrderBodyToMS['attributes'][$this->idAttributeForDeliveryDate] = $date_insert->format("Y-m-d H:i:s");
                        } else {
                            $this->formatOrderBodyToMS[$this->idAttributeForDeliveryDate] = $date_insert->format("Y-m-d H:i:s");
                        }

                        break;
                    }
                }
            }
        }

        return $this;
    }

    private function setSalesChannel(): self
    {
        if (!empty($this->defaultSalesChannel)) {
            $foundChannels = SalesChannel::createByDefaultConnection()
                ->setFilter([
                    "externalCode" => $this->defaultSalesChannel
                ])
                ->jsonGet()
                ->getResponseField("rows");

            if (!empty($foundChannels)) {
                $arFirstChannel = Collection::collect($foundChannels)->first();
                $this->formatOrderBodyToMS['salesChannel']['meta'] = $arFirstChannel['meta'];
            }
        }

        return $this;
    }

    public function setDataToRequest(): self
    {
        if (empty($this->siteOrder)) {
            throw new Exception(Loc::getMessage("ERROR_FIND_ORDER_SITE", [
                "#ORDER_ID#" => $this->order_id
            ]));
        }

        $this
            ->setMSPositions()
            ->setDeliveryData();

        if ($this->must_create) {
            $this->setRequiredFieldsForCreate();
        } else {
            $this->checkAndSetUpdatedFields();
        }

        $this
            ->setPaymentName()
            ->setCounterparty()
            ->getFormatMetadataCustomerOrder()
            ->setStatus()
            ->setSalesChannel()
            ->setEnumValueForCustomentity()
            ->enrichListAttributesMS()
            ->setAdvancedAttributesOrder();

        return $this;
    }

    private function setAdvancedAttributesOrder(): self
    {
        if (!!Option::get(Helper::MODULE_ID, "isAdvancedConfig", 0)) {
            $typeAdvancedConfig = Option::get(Helper::MODULE_ID, "typeConfig", 0);
            if ($typeAdvancedConfig == 'oneMS_ManySites') {
                $propForSetSiteInfo = Option::get(Helper::MODULE_ID, "multiSiteOrderProp", 0);
                if ($propForSetSiteInfo) {
                    $urlSite = $this->mainContext->getServer()->getServerName();
                    $this->formatOrderBodyToMS['attributes'][] = [
                        'meta' => CustomerOrder::createAttributeMetadataByID($propForSetSiteInfo),
                        'value' => $urlSite
                    ];
                }
            }
        }

        return $this;
    }

    private function checkAndCorrectName(string $expectedName): string
    {
        $listFindedNames = CustomerOrder::createByDefaultConnection()
            ->setFilter(["name" => $expectedName])
            ->jsonGet()
            ->getResponseField('rows');

        if (!empty($listFindedNames)) {
            return $expectedName . ' (2)';
        }

        return $expectedName;
    }

    private function setRequiredFieldsForCreate(): void
    {
        if (in_array($this->typeUploadNameOrder, ["id_not_update", "id_and_update"])) {
            $this->formatOrderBodyToMS['name'] = $this->checkAndCorrectName(trim($this->prefix) . $this->siteOrder->getId());
        } elseif (in_array($this->typeUploadNameOrder, ["number_not_update", "number_and_update"])) {
            $this->formatOrderBodyToMS['name'] = $this->checkAndCorrectName(trim($this->prefix) . $this->siteOrder->getField("ACCOUNT_NUMBER"));
        }

        if (!empty($this->prop_set_order)) {
            $this->formatOrderBodyToMS['attributes'][$this->prop_set_order] = true;
        }

	    if (!empty($this->sklad)) {
		    $storeId = false;

		    $shipmentCollection = $this->siteOrder->getShipmentCollection();
		    foreach ($shipmentCollection as $shipment) {
			    $shipmentStoreId = $shipment->getStoreId();
			    if (!empty($shipmentStoreId)) {
				    $arStore = StoreTable::getList([
					    'filter' => [
						    'ACTIVE' => 'Y',
						    'ID'     => $shipmentStoreId
					    ],
					    'select' => [
						    'TITLE'
					    ],
				    ])->fetch();

				    if (!empty($arStore['TITLE'])) {
					    $shopToStoreMap = [
						    'Тольятти склад'   => Catalog::MC_STORE_ID_TOLYATTI,
						    'Косыгина склад'   => Catalog::MC_STORE_ID_KOSIGINA,
						    'Обнорского склад' => Catalog::MC_STORE_ID_OBNORSKOGO,
					    ];

					    if (!empty($shopToStoreMap[$arStore['TITLE']])) {
						    $storeId = $shopToStoreMap[$arStore['TITLE']];
						    break;
					    }
				    }
			    }
		    }

		    if (empty($storeId)) {
			    $shopIdCookie = App::getCookie(Regionality::COOKIE_SELECTED_SHOP_ID);

			    if (empty($shopIdCookie)) {
				    $obProps = OrderPropsValueTable::getList([
					    "filter" => [
						    "ORDER_ID" => $this->siteOrder->getId()
					    ],
					    "select" => [
						    "VALUE",
						    "CODE",
						    "TYPE" => "PROPERTY.TYPE"
					    ]
				    ]);

				    $allOrderProps = [];
				    while ($arProp = $obProps->Fetch()) {
					    $allOrderProps[$arProp['CODE']] = $arProp;
				    }

				    if (isset($allOrderProps['SELECTED_SHOP_ID'])) {
					    $shopIdCookie = $allOrderProps['SELECTED_SHOP_ID']['VALUE'];
				    }
			    }

			    $shopToStoreMap = [
				    2 => Catalog::MC_STORE_ID_TOLYATTI,
				    3 => Catalog::MC_STORE_ID_KOSIGINA,
				    4 => Catalog::MC_STORE_ID_OBNORSKOGO,
			    ];

			    $storeId = $shopToStoreMap[$shopIdCookie] ?? $this->sklad;
		    }

		    $this->formatOrderBodyToMS['store']['meta'] = Store::createMetaArrayByID($storeId, ['mediaType']);
	    }

        if (!empty($this->organization)) {
            $this->formatOrderBodyToMS['organization']['meta'] = Organization::createMetaArrayByID($this->organization, ['mediaType']);
        }

        if (!empty($this->order_group)) {
            $this->formatOrderBodyToMS['group']['meta'] = Group::createMetaArrayByID($this->order_group, ['mediaType']);
        }
    }

    private function getFormatVatProductByExtCodes(array $arExtCodesItems): array
    {
        $arReturn = [];

        if (empty($arExtCodesItems)) {
            return $arReturn;
        }

        $listIBlocks = [
            $this->idCatalog
        ];

        if ($this->idSKUIBlock > 0) {
            $listIBlocks[] = $this->idSKUIBlock;
        }

        $listFoundProducts = (new CatalogHelper())->getListProductsByFilter([
            "ELEMENT_XML_ID" => $arExtCodesItems,
            "ELEMENT_IBLOCK_ID" => $listIBlocks
        ]);

        foreach ($listFoundProducts as $arSiteProducts) {
            $arReturn[$arSiteProducts['ELEMENT_XML_ID']] = $arSiteProducts['VAT_ID'];
        }

        return $arReturn;
    }

    /**
     * @param array{PRODUCT_XML_ID: string, PRICE: string, QUANTITY: string, TYPE: string} $basketPositions
     * @param array{services: array, products: array, variants: array, bundles: array} $arMSItemsMeta
     * @return array
     */
    private function createMSPositionBody(array $basketPositions, array $arMSItemsMeta): array
    {
        $arReturnBodyPositions = [];
        $extCodesByProductTypes = [
            "variant" => [],
            "product" => [],
            "service" => []
        ];
        foreach ($basketPositions as $prod) {
            if ($prod["TYPE"] == 2) {
                $extCodesByProductTypes["service"][] = $prod['PRODUCT_XML_ID'];
            } elseif (str_contains($prod['PRODUCT_XML_ID'], "#")) {
                $pos_ext = explode('#', $prod['PRODUCT_XML_ID']);
                $extCodesByProductTypes["variant"][] = $pos_ext[1];
            } else {
                $extCodesByProductTypes["product"][] = $prod['PRODUCT_XML_ID'];
            }
        }

        $listVatSiteItems = $this->getFormatVatProductByExtCodes(array_unique(
            array_merge(
                $extCodesByProductTypes["product"],
                $extCodesByProductTypes["variant"],
                $extCodesByProductTypes["service"]
            )
        ));

        foreach ($basketPositions as $prod) {
            if (empty($prod['QUANTITY'])) {
                continue;
            }

            if (str_contains($prod['PRODUCT_XML_ID'], "#")) {
                $pos_ext = explode('#', $prod['PRODUCT_XML_ID']);
                $extCode = $pos_ext[1];
                if (isset($arMSItemsMeta["variants"][$extCode])) {
                    $arReturnBodyPositions[] = [
                        "quantity" => $prod['QUANTITY'],
                        "price" => $prod['PRICE'] * 100,
                        "vat" => $this->getVatRateItem($listVatSiteItems, $extCode),
                        "assortment" => [
                            'meta' => $arMSItemsMeta["variants"][$extCode]
                        ]
                    ];
                }
            } elseif ($prod["TYPE"] == 2) {
                if (isset($arMSItemsMeta["services"][$prod['PRODUCT_XML_ID']])) {
                    $arReturnBodyPositions[] = [
                        "quantity" => $prod['QUANTITY'],
                        "price" => $prod['PRICE'] * 100,
                        "vat" => $this->getVatRateItem($listVatSiteItems, $prod['PRODUCT_XML_ID']),
                        "assortment" => [
                            'meta' => $arMSItemsMeta["services"][$prod['PRODUCT_XML_ID']]
                        ]
                    ];
                }
            } else {
                if (!empty($arMSItemsMeta["products"][$prod['PRODUCT_XML_ID']])) {
                    $arReturnBodyPositions[] = [
                        "quantity" => $prod['QUANTITY'],
                        "price" => $prod['PRICE'] * 100,
                        "vat" => $this->getVatRateItem($listVatSiteItems, $prod['PRODUCT_XML_ID']),
                        "assortment" => [
                            'meta' => $arMSItemsMeta["products"][$prod['PRODUCT_XML_ID']]
                        ]
                    ];
                } elseif (!empty($arMSItemsMeta["bundles"][$prod['PRODUCT_XML_ID']])) {
                    $arReturnBodyPositions[] = [
                        "quantity" => $prod['QUANTITY'],
                        "price" => $prod['PRICE'] * 100,
                        "vat" =>  $this->getVatRateItem($listVatSiteItems, $prod['PRODUCT_XML_ID']),
                        "assortment" => [
                            'meta' => $arMSItemsMeta["bundles"][$prod['PRODUCT_XML_ID']]
                        ]
                    ];
                }
            }
        }

        return $arReturnBodyPositions;
    }

    private function getVatRateItem(array $arItemIDByVatID, string $externalCode): int
    {
        if (empty($arItemIDByVatID[$externalCode])) {
            return 0;
        }

        if (!isset($this->listVat[$arItemIDByVatID[$externalCode]])) {
            return 0;
        }

        return $this->listVat[$arItemIDByVatID[$externalCode]];
    }

    /**
     * @return array{
     *     formatBasketPositions: array,
     *     arExtCodesProducts: array,
     *     arExtCodesSKUs:array,
     *     arExtCodesParentToSKU: array,
     *     arExtCodeBundles: array,
     *     arExtCodeServices: array
     * }
     */
    private function collectBasketItems(): array
    {
        $orderBasket = $this->siteOrder->getBasket();
        $formatBasketPositions = [];
        $arExtCodesProducts = [];
        $arExtCodesSKUs = [];
        $arExtCodesParentToSKU = [];
        $arExtCodeBundles = [];
        $arExtCodeServices = [];
        foreach ($orderBasket as $basketItem) {
            $xmlProductID = $basketItem->getField('PRODUCT_XML_ID');
            $formatBasketPositions[] = [
                'PRODUCT_XML_ID' => $xmlProductID,
                'PRICE' => $basketItem->getPrice(),
                'QUANTITY' => $basketItem->getQuantity(),
                "TYPE" => $basketItem->getField('TYPE')
            ];

            if ($basketItem->getField('TYPE') == 1) {
                $bundleCollection = $basketItem->getBundleCollection();
                $arExtCodeBundles[] = $basketItem->getField('PRODUCT_XML_ID');
                foreach ($bundleCollection as $bundleComponent) {
                    $extCodeBundleItem = $bundleComponent->getField('PRODUCT_XML_ID');
                    $arExtCodesBundleComponent = Helper::checkAndSplitBasketProductExtCodes($extCodeBundleItem);

                    if (isset($arExtCodesBundleComponent["productXML"])) {
                        $arExtCodesProducts[] = $arExtCodesBundleComponent["productXML"];
                    }

                    if (isset($arExtCodesBundleComponent["skuXML"])) {
                        $arExtCodesSKUs[] = $arExtCodesBundleComponent["skuXML"];
                        $arExtCodesParentToSKU[] = $arExtCodesBundleComponent["productXML"];
                    }
                }
            } elseif ($basketItem->getField('TYPE') == 2) {
                $arExtCodeServices[] = $xmlProductID;
            } else {
                $arExtCodes = Helper::checkAndSplitBasketProductExtCodes($xmlProductID);

                if (isset($arExtCodes["productXML"])) {
                    $arExtCodesProducts[] = $arExtCodes["productXML"];
                }

                if (isset($arExtCodes["skuXML"])) {
                    $arExtCodesSKUs[] = $arExtCodes["skuXML"];
                    $arExtCodesParentToSKU[] = $arExtCodes["productXML"];
                }
            }
        }

        return [
            "formatBasketPositions" => $formatBasketPositions,
            "arExtCodesProducts" => array_unique($arExtCodesProducts),
            "arExtCodesSKUs" => array_unique($arExtCodesSKUs),
            "arExtCodesParentToSKU" => array_unique($arExtCodesParentToSKU),
            "arExtCodeBundles" => array_unique($arExtCodeBundles),
            "arExtCodeServices" => array_unique($arExtCodeServices)
        ];
    }

    private function setMSPositions(): self
    {
        $arBasketItems = $this->collectBasketItems();
        $syncItemsToMSService = new CSyncProductsToMs();

        $arMSItemsMeta = [];
        $arMSItemsMeta["services"] = $syncItemsToMSService->syncServices($arBasketItems["arExtCodeServices"]);
        $arMSItemsMeta["products"] = $syncItemsToMSService->syncProductsAndBundles($arBasketItems["arExtCodesProducts"]);
        $arMSItemsMeta["variants"] = $syncItemsToMSService->syncSKUToVariants($arBasketItems["arExtCodesSKUs"], $arBasketItems["arExtCodesParentToSKU"]);
        $arMSItemsMeta["bundles"] = $syncItemsToMSService->checkAndProcessBundles($arBasketItems["arExtCodeBundles"]);

        $this->formatOrderBodyToMS['positions'] = $this->createMSPositionBody($arBasketItems["formatBasketPositions"], $arMSItemsMeta);

        if (empty($this->formatOrderBodyToMS['positions'])) {
            unset($this->formatOrderBodyToMS['positions']);
        } else {
            if ($this->must_create) {
                if ($this->reserv) {
                    foreach ($this->formatOrderBodyToMS['positions'] as &$position) {
                        $position['reserve'] = $position['quantity'];
                    }
                }
            } else if (intval($this->extraMSOrderData['reservedSum'])) {
                foreach ($this->formatOrderBodyToMS['positions'] as &$position) {
                    $position['reserve'] = $position['quantity'];
                }
            }
            $this->formatOrderBodyToMS['positions'] = array_values($this->formatOrderBodyToMS['positions']);
        }

        if (!empty($this->extraMSOrderData['services'])) {
            if (!empty($this->formatOrderBodyToMS['positions'])) {
                $this->formatOrderBodyToMS['positions'] = array_merge($this->formatOrderBodyToMS['positions'], $this->extraMSOrderData['services']);
            } else {
                $this->formatOrderBodyToMS['positions'] = $this->extraMSOrderData['services'];
            }
        }

        return $this;
    }

    private function setPaymentName(): self
    {
        if (empty($this->write_sale_name)) {
            return $this;
        }

        $listPaymentsIDs = $this->siteOrder->getPaySystemIdList();

        $paymentID = !empty($listPaymentsIDs) ? Collection::collect($listPaymentsIDs)->first() : 0;

        if ($pay = PaySystemManager::getById($paymentID)) {
            $this->formatOrderBodyToMS['attributes'][$this->write_sale_name] = $pay['NAME'];
        }

        return $this;
    }

    private function syncAndSetPayment(): self
    {
        $paymentCollection = $this->siteOrder->getPaymentCollection();
        foreach ($paymentCollection as $payment) {
            $event = new Event("sale", "OnSalePaymentEntitySaved", ["ENTITY" => $payment]);
            StartSync::SetPayment($event);
        }

        return $this;
    }

    private function syncAndSetDemand(): self
    {
        $shipmentCollection = $this->siteOrder->getShipmentCollection();
        foreach ($shipmentCollection as $shipment) {

            if (empty(trim($shipment->getField("XML_ID"))) && $shipment->GetField("SYSTEM") != 'Y') {
                $shipment->setField("XML_ID", md5(rand(1, 999999)));
                $shipment->save();
            }

            $event = new Event("sale", "OnSaleShipmentEntitySaved", ["ENTITY" => $shipment]);
            StartSync::SetShipment($event);
        }

        return $this;
    }

    private function getFormatMetadataCustomerOrder(): self
    {
        $listStates = CustomerOrder::createByDefaultConnection()
            ->getMetadata()
            ->getResponseField('states');

        $this->statusesMS = Collection::collect(!empty($listStates) ? $listStates : [])->mapWithKeys(function ($arState) {
            return [
                $arState['id'] => [
                    "meta" => $arState['meta']
                ]
            ];
        })->toArray();

        $listAttributes = CustomerOrder::createByDefaultConnection()
            ->getAttributes()
            ->getResponseField('rows');

        $this->attributesMS = Collection::collect(!empty($listAttributes) ? $listAttributes : [])->mapWithKeys(function ($arAttribute) {
            $formatResult = [
                'type' => $arAttribute['type'],
                'id' => $arAttribute['id']
            ];

            if ($arAttribute['type'] == 'customentity') {
                $formatResult['id_spisok'] = Helper::extractIDFromPersonalHref($arAttribute['customEntityMeta']['href']);
            }

            return [
                $arAttribute['id'] => $formatResult
            ];
        })->toArray();

        return $this;
    }

    private function setEnumValueForCustomentity(): self
    {
        foreach ($this->formatOrderBodyToMS['attributes'] as $key_attr => $attr) {
            if (!empty($attr) && array_key_exists($key_attr, $this->attributesMS) && $this->attributesMS[$key_attr]['type'] == 'customentity') {
                $this->formatOrderBodyToMS['attributes'][$key_attr] = $this->checkAndGetDictionaryMetaItem($this->attributesMS[$key_attr]['id_spisok'], $attr);
            }
        }

        return $this;
    }

    private function checkAndGetDictionaryMetaItem(string $idDictionary, string $nameEntity): array
    {
        $listFoundedEntity = CustomEntity::createByDefaultConnection()
            ->setPersonalPartHref($idDictionary)
            ->setFilter([
                "name" => $nameEntity
            ])
            ->jsonGet()
            ->getResponseField("rows");

        if (!empty($listFoundedEntity)) {
            $arMSDictItem = Collection::collect($listFoundedEntity)->first();

            return [
                "meta" => $arMSDictItem['meta']
            ];
        }

        $responseAddNewCustomEntity = CustomEntity::createByDefaultConnection()
            ->setDisabledWebhookByPrefix(Helper::getFullDomainByPriority())
            ->setPersonalPartHref($idDictionary)
            ->setAllBodyFields(['name' => $nameEntity])
            ->jsonPost()
            ->getResponse();

        return [
            "meta" => $responseAddNewCustomEntity["meta"]
        ];
    }

    private function setStatus(): self
    {
        if (!$this->write_status) {
            return $this;
        }

        if (array_key_exists($this->write_status[$this->siteOrder->getField("STATUS_ID")], $this->statusesMS)) {
            $this->formatOrderBodyToMS['state'] = $this->statusesMS[$this->write_status[$this->siteOrder->getField("STATUS_ID")]];
        }

        return $this;
    }

    private function setCounterparty(): self
    {
        Synchronization::setLogger($this->orderLogger);

        $msResultSynchronize = Synchronization::counterpartyToMSByOrder(
            $this->siteOrder->getUserId(),
            $this->siteOrder->getId()
        )->getMSResult();

        $this->formatOrderBodyToMS['agent']['meta'] = $msResultSynchronize['meta'];

        return $this;
    }

    private function enrichListAttributesMS(): self
    {
        $attributes = [];
        foreach ($this->formatOrderBodyToMS['attributes'] as $idAttribute => $attr) {
            if ((empty($attr) && $this->attributesMS[$idAttribute]['type'] == 'customentity') == false && !empty($idAttribute)) {
                $attributes[] = [
                    'meta' => CustomerOrder::createAttributeMetadataByID($idAttribute),
                    'value' => $attr
                ];
            }
        }
        $this->formatOrderBodyToMS['attributes'] = $attributes;

        return $this;
    }

    public function getFilterAdvancedMode(int $idOrder): array
    {
        $arParams = [];
        $arParams["externalCode"] = $idOrder;
        if (!!Option::get(Helper::MODULE_ID, "isAdvancedConfig", 0)) {
            $typeAdvancedConfig = Option::get(Helper::MODULE_ID, "typeConfig", 0);
            if ($typeAdvancedConfig == 'oneMS_ManySites') {
                $idSiteOrganizationMS = Option::get(Helper::MODULE_ID, 'aprixit_sync_order_organization');
                if ($idSiteOrganizationMS) {
                    $arParams["organization"] = Organization::createPersonalLinkByID($idSiteOrganizationMS);
                }
            }
        }

        return $arParams;
    }

    public function checkIfDelivery(string $extCodeDeliveryService): bool
    {
        if ($this->isSeparateNamingDeliveryPositions && !empty($this->listDeliveryRelations)) {
            $foundRelation = Collection::collect($this->listDeliveryRelations)
                ->filter(
                    fn($arDeliveryRelation) => $arDeliveryRelation['msValue'] == $extCodeDeliveryService
                )->first();

            return !empty($foundRelation);
        }

        return $extCodeDeliveryService == Helper::CODE_DEFAULT_DELIVERY;
    }

    private function getOnlyServices(array $orderPositions): array
    {
        return Collection::collect($orderPositions)
            ->filter(
                fn($arPosition) => ($arPosition['assortment']['meta']['type'] == 'service' && !$this->checkIfDelivery($arPosition['assortment']['externalCode']))
            )
            ->toArray();
    }

    private function getOnlyDeliveryPositions(array $msPositions): array
    {
        return Collection::collect($msPositions)
            ->filter(fn($arPosition) => $this->checkIfDelivery($arPosition['assortment']['externalCode']))
            ->toArray();
    }

    private function checkAgentBeforeSend(): void
    {
        if (empty($this->formatOrderBodyToMS['agent']) || empty($this->formatOrderBodyToMS['agent']['meta'])) {
            unset($this->formatOrderBodyToMS['agent']);
        }
    }

    public function clearBodyBeforeSendToMS(array $arBody): array
    {
        foreach (self::LIST_NATIVE_PROPS_MS as $codeStandartField) {
            if ($codeStandartField === 'shipmentAddress') {
                if (isset($arBody[$codeStandartField])) {
                    if (is_string($arBody[$codeStandartField])) {
                        if (empty(trim($arBody[$codeStandartField]))) {
                            unset($arBody[$codeStandartField]);
                        }
                    } elseif (is_array($arBody[$codeStandartField])) {
                        $hasValue = false;
                        foreach ($arBody[$codeStandartField] as $key => $value) {
                            if (!empty($value) && $value !== '') {
                                $hasValue = true;
                                break;
                            }
                        }
                        if (!$hasValue) {
                            unset($arBody[$codeStandartField]);
                        }
                    }
                }
            } else {
                if (empty($arBody[$codeStandartField])) {
                    unset($arBody[$codeStandartField]);
                }
            }
        }

        return $arBody;
    }

    public function executeSync(): self
    {
        if (empty($this->siteOrder)) {
            throw new Exception(Loc::getMessage("ERROR_FIND_ORDER_SITE", [
                "#ORDER_ID#" => $this->order_id
            ]));
        }

        $this->checkAgentBeforeSend();
        $this->formatOrderBodyToMS['attributes'] = array_values($this->formatOrderBodyToMS['attributes']);
        $put_json                                = $this->clearBodyBeforeSendToMS($this->formatOrderBodyToMS);
        $handlers                                = EventManager::getInstance()->findEventHandlers(
            "design2u.syncms",
            "OnBeforeAprixSendOrderToMS"
        );

        if ($this->must_create) {
            foreach ($handlers as $event) {
                ExecuteModuleEventEx($event, ["CREATE", &$put_json]);
            }

            $this->orderLogger->infoSmart($put_json, Loc::getMessage("TITLE_LINK_ORDER_CREATE_REQUEST"));

            $result = CustomerOrder::createByDefaultConnection()
                ->setDisabledWebhookByPrefix(Helper::getFullDomainByPriority())
                ->setAllBodyFields($put_json)
                ->jsonPost()
                ->getResponse();

            if (!empty($result['errors'])) {
                if ($result['errors'][0]['code'] == '3006') {
                    $put_json['name'] .= ' (2)';

                    CustomerOrder::createByDefaultConnection()
                        ->setDisabledWebhookByPrefix(Helper::getFullDomainByPriority())
                        ->setAllBodyFields($put_json)
                        ->jsonPost()
                        ->getResponse();

                    $this->orderLogger->info(
                        Loc::getMessage('SITE_MS') . Loc::getMessage('LOG_ORDER_ADD') . $this->siteOrder->getId()
                    );
                    $this
                        ->syncAndSetPayment()
                        ->syncAndSetDemand();
                } else {
                    $this->orderLogger->info(
                        Loc::getMessage('SITE_MS') . Loc::getMessage('LOG_ORDER_NOT_ADD') . $this->siteOrder->getId()
                    );
                }
            } else {
                $this->orderLogger->info(
                    Loc::getMessage('SITE_MS') . Loc::getMessage('LOG_ORDER_ADD') . $this->siteOrder->getId()
                );
                $this
                    ->syncAndSetPayment()
                    ->syncAndSetDemand();
            }
        } else {
            foreach ($handlers as $event) {
                ExecuteModuleEventEx($event, ["UPDATE", &$put_json]);
            }

            CustomerOrder::createByDefaultConnection()
                ->setPersonalPartHref($this->extraMSOrderData['idOrder'])
                ->setDisabledWebhookByPrefix(Helper::getFullDomainByPriority())
                ->setAllBodyFields($put_json)
                ->jsonPut()
                ->getResponse();

            $this->orderLogger->info(
                Loc::getMessage('SITE_MS') . Loc::getMessage('LOG_ORDER') . $this->siteOrder->getId()
            );
            $this->syncAndSetDemand();
        }

        return $this;
    }

    private function checkAndSetUpdatedFields(): self
    {
        if (in_array($this->typeUploadNameOrder, ["id_and_update"])) {
            $newName = trim($this->prefix) . $this->siteOrder->getId();
        } elseif (in_array($this->typeUploadNameOrder, ["number_and_update"])) {
            $newName = trim($this->prefix) . $this->siteOrder->getField("ACCOUNT_NUMBER");
        } else {
            return $this;
        }

        if ($this->extraMSOrderData['orderName'] != $newName) {
            $this->formatOrderBodyToMS['name'] = $newName;
        }


        return $this;
    }
}

?>