<?

use Bitrix\Main\Config\Option,
    Design2u\Syncms\Logger\OrderLogger,
    Design2u\Syncms\Helper,
    Bitrix\Main\Loader,
    Bitrix\Sale\PaymentCollection,
    Design2u\Syncms\MS\Endpoints\Organization,
    Design2u\Syncms\MS\EntityFactory,
    Bitrix\Main\Localization\Loc;
use Design2u\Syncms\MS\Endpoints\CustomEntity;

Loader::includeModule("sale");

class CSyncPaymentToMS
{
    private $pay_ms = [];
    private $order_ms = [];
    private $order_site = [];
    private $pay_site = [];
    private $type_doc;
    private $type_pay;
    private $can_add;
    private $can_update;
    private $can_delete;
    private $error_get_pay_ms = false;
    private $create_plat_by_pay;
    public $created_date;
    private OrderLogger $orderLogger;
    private $organization;

    function __construct($external_pay)
    {
        $this->getData($external_pay);
        if ($this->type_doc == 'paymentin') {
            $this->type_pay = COption::GetOptionString(Helper::MODULE_ID, 'aprixit_sync_payment_sposob');
        } else if ($this->type_doc == 'cashin') {
            $this->type_pay = COption::GetOptionString(Helper::MODULE_ID, 'aprixit_sync_payment_sposob_po');
        }

        $this->can_add = COption::GetOptionInt(Helper::MODULE_ID, 'aprixit_sync_pay_add');
        $this->can_update = COption::GetOptionInt(Helper::MODULE_ID, 'aprixit_sync_pay_upd');
        $this->can_delete = COption::GetOptionInt(Helper::MODULE_ID, 'aprixit_sync_pay_del');
        $this->organization = COption::GetOptionString(Helper::MODULE_ID, 'aprixit_sync_order_organization');
        $this->create_plat_by_pay = COption::GetOptionInt(Helper::MODULE_ID, "aprixit_sync_order_create_plat_by_pay");

        $isCollectDetailLogs = Option::get(Helper::MODULE_ID, 'isCollectDetailLogs', 0);
        $this->orderLogger = new OrderLogger($_SERVER['DOCUMENT_ROOT'], !!$isCollectDetailLogs);
    }

    public function getData($external_pay)
    {
        $dbResPay = PaymentCollection::getList([
            'select' => ['*'],
            'filter' => [
                '=XML_ID' => $external_pay,
            ]
        ]);

        if ($pay_site = $dbResPay->fetch()) {
            $this->pay_site = $pay_site;
            $this->getPayMS();
            $this->getOrder();
        }
    }

    private function getPayMS()
    {
        if (!empty($this->pay_site)) {
            $temp_pay = ApiMS::httpGet("entity/paymentin/?filter=externalCode=" . $this->pay_site['XML_ID']);
            if (!empty($temp_pay['rows'])) {
                $this->type_doc = 'paymentin';
                $this->pay_ms = $temp_pay['rows'][0];
            } else if (!empty($temp_pay['errors'])) {
                $this->type_doc = 'paymentin';
                $this->error_get_pay_ms = true;
            } else {
                $temp_pay = ApiMS::httpGet("entity/cashin/?filter=externalCode=" . $this->pay_site['XML_ID']);
                if (!empty($temp_pay['rows'])) {
                    $this->type_doc = 'cashin';
                    $this->pay_ms = $temp_pay['rows'][0];
                } else if (!empty($temp_pay['errors'])) {
                    $this->type_doc = 'paymentin';
                    $this->error_get_pay_ms = true;
                } else {
                    $this->type_doc = 'paymentin';
                }
            }
        }
    }

    private function getOrder()
    {
        $this->order_site = CSaleOrder::GetByID($this->pay_site['ORDER_ID']);
        $arOrderDateInsert = explode(' ', $this->order_site['DATE_INSERT']);
        $this->created_date = date('d.m.Y', strtotime(reset($arOrderDateInsert)));
        if (!empty($this->order_site)) {
            $temp_order = ApiMS::httpGet("entity/customerorder/?filter=externalCode=" . $this->order_site['ID']);
            if (!empty($temp_order['rows'])) {
                $this->order_ms = $temp_order['rows'][0];
            }
        }
    }

    public function setData()
    {
        $this->set_data = [
            'sum' => floatval($this->pay_site['SUM']) * 100,
            'externalCode' => strval($this->pay_site['XML_ID'])
        ];

        if (!empty($this->pay_site['PAY_VOUCHER_DATE'])) {
            $this->set_data['moment'] = $this->pay_site['PAY_VOUCHER_DATE']->format("Y-m-d H:i:s");
        }

        if (!empty($this->pay_site['PAY_VOUCHER_NUM'])) {
            $this->set_data['incomingNumber'] = $this->pay_site['PAY_VOUCHER_NUM'];
        }

        $this->set_data['applicable'] = ($this->pay_site['PAID'] == 'Y');

        $this->setTypePay();

        if (empty($this->pay_ms)) {
            $this->set_data['organization']['meta'] = Organization::createMetaArrayByID($this->organization, ['mediaType']);
            $this->set_data['agent'] = $this->order_ms['agent'];
        }

        if (!empty($this->pay_ms['operations'])) {
            $this->set_data['operations'] = $this->pay_ms['operations'];
        } else {
            $this->set_data['operations'] = [['meta' => $this->order_ms['meta']]];
        }

        $this->set_data['operations'][0]['linkedSum'] = $this->set_data['sum'];
    }

    private function setTypePay()
    {
        if (!empty($this->type_pay)) {
            $result_get = ApiMS::httpGet('entity/' . $this->type_doc . '/metadata/attributes');
            if (!empty($result_get['rows'])) {
                foreach ($result_get['rows'] as $attr) {
                    if ($attr['id'] == $this->type_pay) {
                        if ($attr['type'] == 'customentity') {
                            $url = explode('/', $attr['customEntityMeta']['href']);
                            $id = $url[10];
                            if ($res_val = $this->CheckVariant($id, $this->pay_site['PAY_SYSTEM_NAME'])) {
                                $this->set_data['attributes'][] = [
                                    'meta' => EntityFactory::getEntity($this->type_doc)::createAttributeMetadataByID($attr['id']),
                                    'value' => $res_val
                                ];
                            } else {
                                $this->set_data['attributes'][] = [
                                    'meta' => EntityFactory::getEntity($this->type_doc)::createAttributeMetadataByID($attr['id']),
                                    'value' => $this->createItemCustomEntity($id, $this->pay_site['PAY_SYSTEM_NAME'])
                                ];
                            }
                        } else {
                            $this->set_data['attributes'][] = [
                                'meta' => EntityFactory::getEntity($this->type_doc)::createAttributeMetadataByID($attr['id']),
                                'value' => $this->pay_site['PAY_SYSTEM_NAME']
                            ];
                        }
                    }
                }
            }
        }
    }

    private function CheckVariant($id, $name)
    {
        $result_get = ApiMS::httpGet('entity/customentity/' . $id . '?filter=name=' . urlencode($name));
        if (!empty($result_get['rows'][0]['meta'])) {

            return ['meta' => $result_get['rows'][0]['meta']];
        } else {

            return false;
        }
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

    private function CheckFields()
    {
        if (empty($this->set_data['agent'])) {
            unset($this->set_data['agent']);
        }

        foreach ($this->set_data['operations'] as $key_operation => $operation) {
            if (empty($operation['meta'])) {
                unset($this->set_data['operations'][$key_operation]);
            }
        }

        if (empty($this->set_data['operations'])) {
            unset($this->set_data['operations']);
        }
    }

    public function setPaymentToMS(): void
    {
        $this->CheckFields();

        if (empty($this->pay_ms)) {
            if ($this->can_add && $this->error_get_pay_ms == false && !empty($this->set_data['agent'])) {
                if ($this->pay_site['PAID'] == 'Y' || !$this->create_plat_by_pay) {
                    $result = EntityFactory::getEntity($this->type_doc)::createByDefaultConnection()
                        ->setAllBodyFields($this->set_data)
                        ->jsonPost()
                        ->getResponse();

                    $this->orderLogger->info(Loc::getMessage('SITE_MS') . Loc::getMessage('PAY_CREATED', ["#PLAT_ID#" => $result['name']]));
                }
            }
        } else if ($this->can_update) {
            $result = EntityFactory::getEntity($this->type_doc)::createByDefaultConnection()
                ->setPersonalPartHref($this->pay_ms['id'])
                ->setAllBodyFields($this->set_data)
                ->jsonPut()
                ->getResponse();

            $this->orderLogger->info(Loc::getMessage('SITE_MS') . Loc::getMessage('PAY_UPDATED', ["#PLAT_ID#" => $result['name']]));
        }
    }

    public function deletePaymentInMS(): void
    {
        if (!empty($this->pay_ms) && $this->can_delete) {
            $result = EntityFactory::getEntity($this->type_doc)::createByDefaultConnection()
                ->setPersonalPartHref($this->pay_ms['id'])
                ->jsonDelete()
                ->getResponse();

            $this->orderLogger->info(Loc::getMessage('SITE_MS') . Loc::getMessage('PAY_DELETED', ["#PLAT_ID#" => $result['name']]));
        }
    }
}