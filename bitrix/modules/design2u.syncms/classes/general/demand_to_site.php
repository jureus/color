<?

use Bitrix\Sale\Order;
use Bitrix\Main\Config\Option;
use Design2u\Syncms\Helper;
use Design2u\Syncms\Logger\OrderLogger;
use Bitrix\Main\SystemException;
use Bitrix\Sale\Delivery\Services\Table as DeliveryServiceTable;
use Bitrix\Sale\Delivery\Services\Manager as DeliveryServicesManager;
use Bitrix\Main\EventManager;
use Bitrix\Main\Localization\Loc;
use Design2u\Syncms\MS\Endpoints\Demand;

Bitrix\Main\Loader::includeModule("sale");

class CSyncDemandToSite
{
    private $demand_ms;
    private $orderMS;
    private $orderSite;
    private $demand_sum;
    private $demand_statuses;
    private $demand_positions_ms;
    private $demand_treck;
    private $demand_raz_deliv;
    public $set_from_prop;
    public $created_date;
    private $must_deactivated;

    private $can_add;
    private $can_update;
    private $can_delete;
    private $iblock_id;
    private $offers_iblock_id;

    function __construct($href)
    {
        $this->demand_ms = Demand::createByDefaultConnection()
            ->setFullPath($href)
            ->setExpand("customerOrder,positions.assortment")
            ->jsonGet()
            ->getResponse();

        if (!$this->isProcessDemand()) {
            throw new Exception(Loc::getMessage("SKIP_DEMAND"));
        }

        $this->type_demand = COption::GetOptionString(Helper::MODULE_ID, 'aprixit_sync_demand_sposob');
        $this->can_add = COption::GetOptionInt(Helper::MODULE_ID, 'aprixit_sync_demand_add');
        $this->can_update = COption::GetOptionInt(Helper::MODULE_ID, 'aprixit_sync_demand_upd');
        $this->can_delete = COption::GetOptionInt(Helper::MODULE_ID, 'aprixit_sync_demand_del');
        $this->demand_treck = $this->GetAttributeValue(COption::GetOptionString(Helper::MODULE_ID, "aprixit_sync_demand_treck"));
        $this->orderMS = $this->demand_ms['customerOrder'];
        $this->set_from_prop = COption::GetOptionString(Helper::MODULE_ID, 'aprixit_sync_order_prop_to_site');
        $this->setFromProp();
        $this->demand_raz_deliv = $this->GetAttributeValue(COption::GetOptionString(Helper::MODULE_ID, "aprixit_sync_demand_raz_deliv")) ? 'Y' : 'N';

        [
            "formatPositionMS" => $this->demand_positions_ms,
            "serviceSum" => $this->demand_sum
        ] = $this->processDemandPositions($this->demand_ms['positions']['rows']);

        $this->demand_statuses = array_flip(CAprixitPropsDB::GetDemandStatus());
        $this->GetOrderSite();
        $this->must_deactivated = [];

        $this->iblock_id = COption::GetOptionInt(Helper::MODULE_ID, 'aprixit_sync_id_iblock_prod');
        $arCatalog = CCatalog::GetByID($this->iblock_id);
        $this->offers_iblock_id = $arCatalog['OFFERS_IBLOCK_ID'];

        $isCollectDetailLogs = Option::get(Helper::MODULE_ID, 'isCollectDetailLogs', 0);
        $this->orderLogger = new OrderLogger($_SERVER['DOCUMENT_ROOT'], !!$isCollectDetailLogs);
    }

    private function setFromProp()
    {
        $temp_set_from_prop = true;
        if (!empty($this->set_from_prop)) {
            foreach ($this->orderMS['attributes'] as $attr) {
                if ($attr['id'] == $this->set_from_prop) {
                    $temp_set_from_prop = (bool)$attr['value'];
                    break;
                }
            }
        }
        $this->set_from_prop = $temp_set_from_prop;
        $arOrderMoment = explode(' ', $this->orderMS['moment']);
        $this->created_date = date('d.m.Y', strtotime(reset($arOrderMoment)));
    }

    public function GetAttributeValue($id_val)
    {
        if (empty($id_val) || !isset($this->demand_ms['attributes']) || empty($this->demand_ms['attributes'])) {

            return false;
        } else {
            $props_demand = array_column($this->demand_ms['attributes'], 'value', 'id');

            return strval($props_demand[$id_val]);
        }
    }

    private function processDemandPositions(array $rawDemandPositions): array
    {
        $servicesSum = 0;
        $formatPositionMS = [];
        if (!empty($rawDemandPositions)) {
            foreach ($rawDemandPositions as $position) {
                if ($position['assortment']['meta']['type'] == 'service') {
                    $servicesSum = $position['price'] / 100;
                } else {
                    $formatPositionMS[$position['assortment']['externalCode']]['QUANTITY'] = $position['quantity'];
                }
            }
        }

        return [
            "serviceSum" => $servicesSum,
            "formatPositionMS" => $formatPositionMS
        ];
    }

    public function DeleteAction(): bool
    {
        return !empty($this->demand_ms['deleted']);
    }

    private function GetOrderSite()
    {
        $arrFilter = [
            "ID" => trim($this->orderMS['externalCode'])
        ];

        $rsSales = CSaleOrder::GetList(["ID" => "ASC"], $arrFilter, false, false, ['*']);
        if ($arSales = $rsSales->Fetch()) {
            $this->orderSite = $arSales;
        } else {
            $arrFilter = [
                "XML_ID" => trim($this->orderMS['externalCode'])
            ];
            $rsSales2 = CSaleOrder::GetList(["ID" => "ASC"], $arrFilter, false, false, ['*']);
            if ($arSales2 = $rsSales2->Fetch()) {
                $this->orderSite = $arSales2;
            }
        }

        if (strval($this->orderSite['XML_ID']) !== strval($this->orderMS['externalCode']) && strval($this->orderSite['ID']) !== strval($this->orderMS['externalCode'])) {
            $this->orderSite = [];
        }

        return !empty($this->orderSite);
    }

    public function deleteDemandInSite()
    {
        if (empty($this->orderSite['ID']) || !$this->can_delete) {

            return false;
        }

        $order = Order::load($this->orderSite['ID']);
        $shipmentCollection = $order->getShipmentCollection();
        $demand_id_must_del = "";
        foreach ($shipmentCollection as $orderShipment) {
            if ($orderShipment->getField('XML_ID') == $this->demand_ms['externalCode']) {
                if ($orderShipment->isShipped()) {
                    $orderShipment->setField("DEDUCTED", 'N');
                }
                $orderShipment->delete();
                $demand_id_must_del = $orderShipment->getField('ID');
            }
        }

        try {
            $order->doFinalAction(true);
            $result = $order->save();
        } catch (SystemException $exception) {
            $this->orderLogger->info(Loc::getMessage('MS_SITE') . Loc::getMessage('LOG_DEMAND_DELETE_ERROR', ["#ORDER_ID#" => $this->orderSite['ID']]) . $exception->getMessage());
        }

        if ($result->isSuccess()) {
            $this->orderLogger->info(Loc::getMessage('MS_SITE') . Loc::getMessage('LOG_ORDER_DEMAND_DELETE', ["#ORDER_ID#" => $this->orderSite['ID']]));
        } else {
            $errors_res = $result->getErrors();
            $this->orderLogger->info(Loc::getMessage('MS_SITE') . Loc::getMessage('LOG_DEMAND_DELETE_ERROR2', ["#ORDER_ID#" => $this->orderSite['ID'], "#ID_PAY#" => $demand_id_must_del]) . $errors_res[0]->getMessage());
        }
    }

    private function CheckActivateProducts()
    {
        if (!empty($this->demand_positions_ms)) {
            $db_res = CIBlockElement::GetList(
                ["ID" => "DESC"],
                [
                    "IBLOCK_ID" => [$this->iblock_id, $this->offers_iblock_id],
                    "XML_ID" => array_keys($this->demand_positions_ms)
                ],
                ["ID", "ACTIVE"],
                false
            );

            while (($ar_res = $db_res->Fetch())) {
                if ($ar_res["ACTIVE"] == 'N') {
                    $el = new CIBlockElement;
                    $el->Update($ar_res["ID"], ['ACTIVE' => 'Y']);
                    $this->must_deactivated[] = $ar_res["ID"];
                }
            }
        }
    }

    private function CheckDeactivateProducts()
    {
        foreach ($this->must_deactivated as $product_id) {
            $el = new CIBlockElement;
            $el->Update($product_id, ['ACTIVE' => 'N']);
        }
    }

    public function setDemandToSite()
    {
        if (empty($this->orderSite['ID']) || (!$this->can_update && !$this->can_add)) {
            return false;
        }

        $order = Order::load($this->orderSite['ID']);
        $basket = $order->getBasket();
        $basketItems = $basket->getBasketItems();

        $id_delivery_system = $this->GetDeliverySystemIdByName($this->getPropValById($this->type_demand));

        $shipmentCollection = $order->getShipmentCollection();
        $update = false;

        foreach ($shipmentCollection as $orderShipment) {
            if ($orderShipment->getField('XML_ID') == $this->demand_ms['externalCode']) {
                $update = true;
                if ($this->can_update) {
                    if ($orderShipment->isShipped()) {
                        $orderShipment->setField("DEDUCTED", 'N');
                    }

                    if ($this->demand_ms['applicable']) {
                        $this->CheckActivateProducts();
                    }

                    $collection = $orderShipment->getShipmentItemCollection();

                    foreach ($collection as $itemCollection) {
                        $itemFromBasket = $itemCollection->getBasketItem();
                        $basket_external = $itemFromBasket->getField('PRODUCT_XML_ID');
                        if (stristr($basket_external, '#') !== FALSE) {
                            $basket_external = explode('#', $basket_external);
                            $basket_external = $basket_external[1];
                        }
                        if (!array_key_exists($basket_external, $this->demand_positions_ms)) {
                            $itemCollection->delete();
                        }
                    }

                    foreach ($basketItems as $basketItem) {
                        $basket_external = $basketItem->getField('PRODUCT_XML_ID');
                        if (stristr($basket_external, '#') !== FALSE) {
                            $basket_external = explode('#', $basket_external);
                            $basket_external = $basket_external[1];
                        }

                        if (array_key_exists($basket_external, $this->demand_positions_ms)) {
                            $item = $collection->getItemByBasketId($basketItem->getField('ID'));
                            if (!empty($item)) {
                                $item->setQuantity($this->demand_positions_ms[$basket_external]['QUANTITY']);
                            } else {
                                $item = $collection->createItem($basketItem);
                                $item->setQuantity($this->demand_positions_ms[$basket_external]['QUANTITY']);
                            }
                        }
                    }

                    if (!empty($this->demand_statuses) && !empty($this->demand_ms['state'])) {
                        $arDemandStatusHref = explode('/', $this->demand_ms['state']['meta']['href']);
                        $status_id = $this->demand_statuses[end($arDemandStatusHref)];
                        if (!empty($status_id)) {
                            $orderShipment->setField('STATUS_ID', $status_id);
                        }

                    }

                    if (!empty($id_delivery_system)) {
                        $orderShipment->setDeliveryService(DeliveryServicesManager::getObjectById($id_delivery_system));
                    }

                    $orderShipment->setField("XML_ID", $this->demand_ms['externalCode']);
                    $orderShipment->setField("COMMENTS", $this->demand_ms['description']);

                    $orderShipment->setField("ALLOW_DELIVERY", $this->demand_raz_deliv);
                    if ($this->demand_sum !== false) {
                        $orderShipment->setBasePriceDelivery($this->demand_sum);
                    }

                    if ($this->demand_treck !== false && !empty($this->demand_treck)) {
                        $orderShipment->setField("TRACKING_NUMBER", $this->demand_treck);
                    }
                    if ($orderShipment->isShipped() != $this->demand_ms['applicable']) {
                        $orderShipment->setField("DEDUCTED", $this->demand_ms['applicable'] ? 'Y' : 'N');
                    }

                    if ($this->demand_ms['applicable']) {
                        $this->CheckDeactivateProducts();
                    }
                }
            }
        }
        if (!$update && $this->can_add) {
            if (!empty($id_delivery_system)) {

                $shipment = $shipmentCollection->createItem(
                    DeliveryServicesManager::getObjectById($id_delivery_system)
                );

                $collection = $shipment->getShipmentItemCollection();

                foreach ($collection as $itemCollection) {
                    $itemFromBasket = $itemCollection->getBasketItem();
                    $basket_external = $itemFromBasket->getField('PRODUCT_XML_ID');
                    if (stristr($basket_external, '#') !== FALSE) {
                        $basket_external = explode('#', $basket_external);
                        $basket_external = $basket_external[1];
                    }
                    if (!array_key_exists($basket_external, $this->demand_positions_ms)) {
                        $itemCollection->delete();
                    }
                }

                foreach ($basketItems as $basketItem) {
                    $basket_external = $basketItem->getField('PRODUCT_XML_ID');
                    if (stristr($basket_external, '#') !== FALSE) {
                        $basket_external = explode('#', $basket_external);
                        $basket_external = $basket_external[1];
                    }

                    if (array_key_exists($basket_external, $this->demand_positions_ms)) {
                        $item = $collection->getItemByBasketId($basketItem->getField('ID'));
                        if (!empty($item)) {
                            $item->setQuantity($this->demand_positions_ms[$basket_external]['QUANTITY']);
                        } else {
                            $item = $collection->createItem($basketItem);
                            $item->setQuantity($this->demand_positions_ms[$basket_external]['QUANTITY']);
                        }
                    }
                }

                if (!empty($this->demand_statuses) && !empty($this->demand_ms['state'])) {
                    $arDemandStateHref = explode('/', $this->demand_ms['state']['meta']['href']);
                    $status_id = $this->demand_statuses[end($arDemandStateHref)];
                    if (!empty($status_id)) {
                        $shipment->setField('STATUS_ID', $status_id);
                    }
                }

                $shipment->setField("XML_ID", $this->demand_ms['externalCode']);
                $shipment->setField("COMMENTS", $this->demand_ms['description']);
                $shipment->setField("ALLOW_DELIVERY", $this->demand_raz_deliv);

                if ($this->demand_sum !== false) {
                    $shipment->setBasePriceDelivery($this->demand_sum);
                }
                if ($this->demand_treck !== false && !empty($this->demand_treck)) {
                    $shipment->setField("TRACKING_NUMBER", $this->demand_treck);
                }
                $shipment->setField("DEDUCTED", $this->demand_ms['applicable'] ? 'Y' : 'N');
            } else {
                $this->orderLogger->info(Loc::getMessage('MS_SITE') . Loc::getMessage("ERROR_DEMAND_ID_EMPRY", ["#DEMAND_DOC#" => $this->demand_ms['name']]));

                return false;
            }
        }

        try {
            $handlers = EventManager::getInstance()->findEventHandlers(
                Helper::MODULE_ID,
                "OnBeforeAprixUpdateOrderWithModifiedShipment"
            );

            foreach ($handlers as $event) {
                ExecuteModuleEventEx($event, [&$order, $this->demand_ms]);
            }

            $order->doFinalAction(true);
            $result = $order->save();
        } catch (SystemException $exception) {
            $this->orderLogger->info(Loc::getMessage('MS_SITE') . Loc::getMessage('LOG_DEMAND_ADD_ERROR', ["#ORDER_ID#" => $this->orderSite['ID']]) . $exception->getMessage());
        }

        if ($result->isSuccess()) {
            $this->orderLogger->info(Loc::getMessage('MS_SITE') . Loc::getMessage('LOG_ORDER_DEMAND_SAVE', ["#ORDER_ID#" => $this->orderSite['ID'], "#ID_DEMAND#" => $this->demand_ms['name']]));
        } else {
            $errors_res = $result->getErrors();
            $this->orderLogger->info(Loc::getMessage('MS_SITE') . Loc::getMessage('LOG_DEMAND_SET_ERROR', ["#ORDER_ID#" => $this->orderSite['ID'], "#ID_DEMAND#" => $this->demand_ms['name']]) . $errors_res[0]->getMessage());
        }
    }

    private function GetDeliverySystemIdByName($pay_name)
    {
        $result = DeliveryServiceTable::getList(['filter' => ['ACTIVE' => 'Y', 'NAME' => $pay_name]]);
        $id_delivery_system = 0;
        if ($deliverySystem = $result->fetch()) {
            $id_delivery_system = $deliverySystem['ID'];
        }

        return $id_delivery_system;
    }

    private function getPropValById($prop_id)
    {
        foreach ($this->demand_ms['attributes'] as $attribute) {
            if ($attribute['id'] == $prop_id) {
                if ($attribute['type'] == 'customentity') {
                    return $attribute['value']['name'];
                } else {
                    return $attribute['value'];
                }
            }
        }

        return "";
    }

    public function isProcessDemand()
    {
        if (!!Option::get(Helper::MODULE_ID, "isAdvancedConfig", 0)) {
            $typeAdvancedConfig = Option::get(Helper::MODULE_ID, "typeConfig", 0);
            if ($typeAdvancedConfig == 'oneMS_ManySites') {
                $arOrganization = explode('/', $this->demand_ms['organization']['meta']['href']);
                $idOrganization = $arOrganization[count($arOrganization) - 1];
                $idSiteOrganizationMS = Option::get(Helper::MODULE_ID, 'aprixit_sync_order_organization');

                return $idOrganization == $idSiteOrganizationMS;
            }
        }

        return true;
    }
}