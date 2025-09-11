<?

use Bitrix\Main\Loader;
use Bitrix\Sale\Order;
use Bitrix\Sale\PaySystem\Manager as PaySystemManager;
use Bitrix\Main\Type\DateTime;
use Bitrix\Main\Config\Option;
use Design2u\Syncms\Helper;
use Design2u\Syncms\Logger\OrderLogger;
use Bitrix\Main\SystemException;
use Bitrix\Main\Localization\Loc;
use Design2u\Syncms\MS\EntityFactory;

Loader::includeModule("sale");

class CSyncPaymentToSite
{
    private $pay_ms;
    private $orderMS;
    private $orderSite;
    private $type_pay;
    private $can_add;
    private $can_update;
    private $can_delete;
    public $set_from_prop;
    public $created_date;
    private $ordersLogger;

    function __construct($href)
    {
        $clearHrefDocument = Helper::getClearHrefWithoutQueryByFullHref($href);
        $codeEntityDocument = Helper::getCodeEntityFromHref($clearHrefDocument);

        $clientEntity = EntityFactory
            ::getEntity($codeEntityDocument)
            ::createByDefaultConnection();

        $this->pay_ms = $clientEntity
            ->setFullPath($clearHrefDocument)
            ->setExpand("operations")
            ->jsonGet()
            ->getResponse();

//        $this->pay_ms = ApiMS::httpGet($href, 'ORDER', 'MS_SITE');

        if (!$this->isProcessPayment()) {
            throw new Exception(Bitrix\Main\Localization\Loc::getMessage("SKIP_PAYMENT"));
        }

        if ($this->pay_ms['meta']['type'] == 'paymentin') {
            $this->type_pay = COption::GetOptionString('design2u.syncms', 'aprixit_sync_payment_sposob');
        } else if ($this->pay_ms['meta']['type'] == 'cashin') {
            $this->type_pay = COption::GetOptionString('design2u.syncms', 'aprixit_sync_payment_sposob_po');
        }
        $this->can_add = COption::GetOptionInt('design2u.syncms', 'aprixit_sync_pay_add');
        $this->can_update = COption::GetOptionInt('design2u.syncms', 'aprixit_sync_pay_upd');
        $this->can_delete = COption::GetOptionInt('design2u.syncms', 'aprixit_sync_pay_del');
        $this->set_from_prop = COption::GetOptionString('design2u.syncms', 'aprixit_sync_order_prop_to_site');
        $this->getOrderMS();
        $this->setFromProp();
        $this->GetOrderSite();

        $isCollectDetailLogs = Option::get(Helper::MODULE_ID, 'isCollectDetailLogs', 0);
        $this->ordersLogger = new OrderLogger($_SERVER['DOCUMENT_ROOT'], !!$isCollectDetailLogs);
    }

    public function DeleteAction(): bool
    {
        return !empty($this->pay_ms['deleted']);
    }

    private function GetOrderSite():bool
    {
        $arrFilter = ["ID" => trim($this->orderMS['externalCode'])];
        $rsSales = CSaleOrder::GetList(["ID" => "ASC"], $arrFilter, false, false, ['*']);
        if ($arSales = $rsSales->Fetch()) {
            $this->orderSite = $arSales;
        } else {
            $arrFilter = ["XML_ID" => trim($this->orderMS['externalCode'])];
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
        $this->created_date = date('d.m.Y', strtotime(reset(explode(' ', $this->orderMS['moment']))));
    }

    private function getOrderMS()
    {
        foreach ($this->pay_ms['operations'] as $operation) {
            if ($operation['meta']['type'] == 'customerorder') {
                $this->orderMS = $operation;
                break;
            }
        }
    }

    public function deletePaymentInSite()
    {
        if (empty($this->orderSite['ID']) || !$this->can_delete) {
            return false;
        }

        $order = Order::load($this->orderSite['ID']);
        $paymentCollection = $order->getPaymentCollection();
        $pay_id_must_del = "";
        foreach ($paymentCollection as $orderPayment) {
            if ($orderPayment->getField('XML_ID') == $this->pay_ms['externalCode']) {
                if ($orderPayment->isPaid()) {
                    $orderPayment->setField("PAID", 'N');
                }
                $orderPayment->delete();
                $pay_id_must_del = $orderPayment->getField('ID');
            }
        }

        try {
            $order->doFinalAction(true);
            $result = $order->save();
        } catch (SystemException $exception) {
            $this->ordersLogger->info(Loc::getMessage('MS_SITE') . Loc::getMessage('LOG_PAY_DELETE_ERROR', ["#ORDER_ID#" => $this->orderSite['ID']]) . $exception->getMessage());
        }


        if ($result->isSuccess()) {
            $this->ordersLogger->info(Loc::getMessage('MS_SITE') . Loc::getMessage('LOG_ORDER_PAY_DELETE', ["#ORDER_ID#" => $this->orderSite['ID']]));
        } else {
            $errors_res = $result->getErrors();
            $this->ordersLogger->info(Loc::getMessage('MS_SITE') . Loc::getMessage('LOG_PAY_DELETE_ERROR2', ["#ORDER_ID#" => $this->orderSite['ID'], "#ID_PAY#" => $pay_id_must_del]) . $errors_res[0]->getMessage());
        }
    }

    public function setPaymentToSite()
    {
        if (empty($this->orderSite['ID']) || (!$this->can_update && !$this->can_add)) {
            return false;
        }

        $order = Order::load($this->orderSite['ID']);

        $id_pay_system = $this->GetPaySystemIdByName($this->getPropValById($this->type_pay));

        $paymentCollection = $order->getPaymentCollection();
        $update = false;

        foreach ($paymentCollection as $orderPayment) {

            if ($orderPayment->getField('XML_ID') == $this->pay_ms['externalCode']) {
                $update = true;
                if ($this->can_update) {
                    //set update
                    if ($orderPayment->isPaid()) {
                        $orderPayment->setField("PAID", 'N');
                    }

                    if (!empty($id_pay_system)) {
                        $orderPayment->setPaySystemService(PaySystemManager::getObjectById($id_pay_system));
                    }

                    $orderPayment->setField("SUM", ($this->pay_ms['sum'] / 100));
                    $orderPayment->setField("XML_ID", $this->pay_ms['externalCode']);
                    $orderPayment->setField("CURRENCY", $order->getCurrency());
                    $orderPayment->setField('PAY_VOUCHER_DATE', new DateTime($this->pay_ms['moment'], "Y-m-d H:i:s"));
                    $orderPayment->setField("PAY_VOUCHER_NUM", $this->pay_ms['incomingNumber']);

                    if ($orderPayment->isPaid() != $this->pay_ms['applicable']) {
                        $orderPayment->setField("PAID", $this->pay_ms['applicable'] ? 'Y' : 'N');
                    }
                }
            }
        }
        if (!$update && $this->can_add) {
            if (!empty($id_pay_system)) {
                //create
                $payment = $paymentCollection->createItem(
                    PaySystemManager::getObjectById($id_pay_system)
                );
                $payment->setField("SUM", ($this->pay_ms['sum'] / 100));
                $payment->setField("XML_ID", $this->pay_ms['externalCode']);
                $payment->setField("CURRENCY", $order->getCurrency());
                $payment->setField('PAY_VOUCHER_DATE', new DateTime($this->pay_ms['moment'], "Y-m-d H:i:s"));
                $payment->setField("PAY_VOUCHER_NUM", $this->pay_ms['incomingNumber']);
                $payment->setField("PAID", $this->pay_ms['applicable'] ? 'Y' : 'N');
            } else {
                //set error to log
                $this->ordersLogger->info(Loc::getMessage('MS_SITE') . Loc::getMessage("ERROR_PAY_ID_EMPRY", ["#PLAT_DOC#" => $this->pay_ms['name']]));

                return false;
            }
        }

        try {
            $order->doFinalAction(true);
            $result = $order->save();
        } catch (SystemException $exception) {
            $this->ordersLogger->info(Loc::getMessage('MS_SITE') . Loc::getMessage('LOG_PAY_ADD_ERROR', ["#ORDER_ID#" => $this->orderSite['ID']]) . $exception->getMessage());
        }

        if ($result->isSuccess()) {
            $this->ordersLogger->info(Loc::getMessage('MS_SITE') . Loc::getMessage('LOG_ORDER_PAY_SAVE', ["#ORDER_ID#" => $this->orderSite['ID'], "#ID_PAY#" => $this->pay_ms['name']]));
        } else {
            $errors_res = $result->getErrors();
            $this->ordersLogger->info(Loc::getMessage('MS_SITE') . Loc::getMessage('LOG_PAY_SET_ERROR', ["#ORDER_ID#" => $this->orderSite['ID'], "#ID_PAY#" => $this->pay_ms['name']]) . $errors_res[0]->getMessage());
        }
    }

    private function GetPaySystemIdByName($pay_name)
    {
        $filter_pay = ['ACTIVE' => 'Y'];
        if (!empty($pay_name)) {
            $filter_pay["NAME"] = $pay_name;
        } else {
            return "";
        }
        $dbPaySystem = PaySystemManager::getList([
            'filter' => $filter_pay,
            'order' => [
                'SORT' => 'ASC',
                'PSA_NAME' => 'ASC'
            ]
        ]);
        $id_pay_system = 0;
        if ($paySystem = $dbPaySystem->fetch()) {
            $id_pay_system = $paySystem['PAY_SYSTEM_ID'];
        }

        return $id_pay_system;
    }

    private function getPropValById($prop_id)
    {
        foreach ($this->pay_ms['attributes'] as $attribute) {
            if ($attribute['id'] == $prop_id) {
                return ($attribute['type'] == 'customentity' ? $attribute['value']['name'] : $attribute['value']);
            }
        }

        return "";
    }

    public function isProcessPayment()
    {
        if (!!Option::get(Helper::MODULE_ID, "isAdvancedConfig", 0)) {
            $typeAdvancedConfig = Option::get(Helper::MODULE_ID, "typeConfig", 0);
            if ($typeAdvancedConfig == 'oneMS_ManySites') {
                $arOrganization = explode('/', $this->pay_ms['organization']['meta']['href']);
                $idOrganization = $arOrganization[count($arOrganization) - 1];
                $idSiteOrganizationMS = Option::get(Helper::MODULE_ID, 'aprixit_sync_order_organization');

                return $idOrganization == $idSiteOrganizationMS;
            }
        }

        return true;
    }
}