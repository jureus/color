<?

use Bitrix\Catalog\Product\Basket as BxBasket;
use Bitrix\Currency\CurrencyManager;
use Bitrix\Main\Loader;
use Bitrix\Sale\Order;
use Bitrix\Sale\Basket;
use Bitrix\Main\Config\Option;
use Bitrix\Sale\PropertyValueCollection;
use Design2u\Syncms\Configurations\Orders as OrderConfigurations;
use Design2u\Syncms\Exceptions\SkipProcessException;
use Design2u\Syncms\Helper;
use Design2u\Syncms\Logger\OrderLogger;
use Bitrix\Main\SystemException;
use Bitrix\Catalog\ProductTable;
use Bitrix\Main\EventManager;
use Design2u\Syncms\MS\Endpoints\CustomerOrder;
use Design2u\Syncms\Services\Collection;
use Design2u\Syncms\Site\Catalog as CatalogService;
use Bitrix\Main\Localization\Loc;
use Design2u\Syncms\Services\Flow\Counterparty\CounterpartyLoaderResult;
use Design2u\Syncms\Services\Flow\Facades\Synchronization;
use Design2u\Syncms\Site\IBlock as IBlockHelper;
use Design2u\Syncms\Site\Options;

Loader::includeModule("sale");
Loader::includeModule("catalog");

class CSyncOrderToSite
{
    private array $orderMS = [];
    private $orderSite = false;
    private array $kontragentSite = [];
    private $mas_statuses;
    private $user_groups;
    private $sync_comment;
    private array $basket_positions = [];
    private $order_props;
    private $iblock_id;
    private $offers_iblock_id;
    public $set_from_prop;
    public $created_date;
    private bool $created_order = false;
    private int $set_products_full;
    private array $must_deactivated = [];
    private $site_id;
    private OrderLogger $orderLogger;
    private bool $isDontSendEmailNewUser;
    private int $order_regim_to_ms;
    private array $type_payments;
    private bool $isSeparateNamingDeliveryPositions;
    private OrderConfigurations $orderConfigs;
    private array $listAllDeliveryServices;

    function __construct()
    {
        $this->orderConfigs = new OrderConfigurations();
        $this->iblock_id = COption::GetOptionInt(Helper::MODULE_ID, 'aprixit_sync_id_iblock_prod');
        $this->user_groups = CAprixitPropsDB::GetUserAddGroup();
        $this->type_payments = CAprixitPropsDB::GetTypePayments();
        $this->sync_comment = COption::GetOptionInt(Helper::MODULE_ID, "aprixit_sync_order_description");
        $this->order_props = CAprixitPropsDB::GetOrderProps();
        $this->mas_statuses = array_flip($this->orderConfigs->getOrderStatusMapping());
        $this->set_from_prop = COption::GetOptionString(Helper::MODULE_ID, 'aprixit_sync_order_prop_to_site');
        $this->order_regim_to_ms = COption::GetOptionInt(Helper::MODULE_ID, "aprixit_sync_order_regim_to_ms");
        $this->set_products_full = COption::GetOptionInt(Helper::MODULE_ID, "aprixit_sync_set_products_full");
        $this->site_id = SITE_ID;
        $arRelationIBlocks = (new CatalogService())->getRelationSKUIBlockIDByIDCatalog($this->iblock_id);
        $this->offers_iblock_id = $arRelationIBlocks['IBLOCK_ID'];
        $this->isDontSendEmailNewUser = (bool) Option::get(Helper::MODULE_ID, 'isDontSendEmailNewUser', 0);
        $isCollectDetailLogs = Option::get(Helper::MODULE_ID, 'isCollectDetailLogs', 0);
        $this->orderLogger = new OrderLogger($_SERVER['DOCUMENT_ROOT'], !!$isCollectDetailLogs);
        $this->isSeparateNamingDeliveryPositions = Options::getBoolean("isCreateServicePerDelivery");
        $this->listAllDeliveryServices = $this->orderConfigs->getExtCodesAllDeliveryServices();
    }

    private function setFromProp(): void
    {
        $temp_set_from_prop = true;
        if (!empty($this->set_from_prop)) {
            $temp_set_from_prop = false;
            foreach ($this->orderMS['attributes'] as $attr) {
                if ($attr['id'] == $this->set_from_prop) {
                    $temp_set_from_prop = (bool)$attr['value'];
                    break;
                }
            }
        }
        $this->set_from_prop = $temp_set_from_prop;
        $arDateMoment = explode(' ', $this->orderMS['moment']);
        $this->created_date = date('d.m.Y', strtotime(reset($arDateMoment)));
    }

    public function getOrderMS(string $href): bool
    {
        $clearHref = Helper::getClearHrefWithoutQueryByFullHref($href);

        $this->orderMS = CustomerOrder::createByDefaultConnection()
            ->setFullPath($clearHref)
            ->setExpand("agent,positions.assortment.product,positions.assortment.components")
            ->jsonGet()
            ->getResponse();

        if (!$this->isProcessOrder($this->orderMS['organization']['meta']['href'])) {
            return false;
        }

        $this
            ->checkAndAdjustOrderPropsByTypePerson($this->orderMS['agent']['companyType'])
            ->setFromProp();

        return empty($this->orderMS['deleted']);
    }

    public function getOrderSite(): bool
    {
        $this->orderSite = [];
        $temp_orders = Order::getList(
            [
                'select' => ["*"],
                'filter' => [
                    [
                        "LOGIC" => "OR",
                        "ID" => trim($this->orderMS['externalCode']),
                        "XML_ID" => trim($this->orderMS['externalCode']),
                    ]
                ],
                'order' => ['ID' => 'desc']
            ]
        )->fetchAll();

        foreach ($temp_orders as $temp_order) {
            if (strval($temp_order['XML_ID']) === strval($this->orderMS['externalCode']) || strval($temp_order['ID']) === strval($this->orderMS['externalCode'])) {
                $this->orderSite = $temp_order;
                break;
            }
        }

        return !empty($this->orderSite);
    }

    private function checkAndAdjustOrderPropsByTypePerson(string $type_person): self
    {
        $this->order_props = !empty($this->order_props[$type_person]) ? array_flip($this->order_props[$type_person]) : [];

        return $this;
    }

    public function checkAndSyncSiteUser(): bool
    {
        $msCounterparty = $this->orderMS['agent'];

        Synchronization::setLogger($this->orderLogger);
        /** @var CounterpartyLoaderResult $synchResult */
        $synchResult = Synchronization::counterpartyToSite($msCounterparty, "msCounterparty");

        $lineError = $synchResult->getSynchError();
        $arResultSiteData = $synchResult->getSiteResult();
        $arResultMSData = $synchResult->getMSResult();
        $actionSynch = $synchResult->getSynchAction();

        $this->kontragentSite = $arResultSiteData;
        $this->kontragentSite['MS']['type_kontragent'] = $arResultMSData['companyType'] ?? "";

        if (($actionSynch == "CREATE") && ($arResultSiteData["ID"] > 0)) {
            if (!$this->isDontSendEmailNewUser) {
                $arEventFields = [
                    "EMAIL_TO" => $arResultSiteData["EMAIL"],
                    "SITE_DOMEN" => Helper::getCalculateSiteDomain(),
                    "LOGIN" => $arResultSiteData["EMAIL"],
                    "PASS" => $arResultSiteData["PASSWORD"]
                ];
                CEvent::Send("APRIX_NEW_USER", $this->site_id, $arEventFields);
            }
            $this->orderLogger->info(Loc::getMessage('MS_SITE') . Loc::getMessage('LOG_OK_USER_ONE') . Helper::checkAndCorrectEncoding($this->kontragentSite['NAME']) . Loc::getMessage('LOG_OK_USER_TWO') . $arResultSiteData["ID"]);
        } elseif (!empty($lineError)) {
            $this->orderLogger->info(Loc::getMessage('MS_SITE') . Loc::getMessage('LOG_ERROR_USER') . $lineError . " " . Loc::getMessage('LOG_NOT_OK_USER_ONE') . " " . Helper::checkAndCorrectEncoding($arResultSiteData['NAME']));

            return false;
        }

        return true;
    }

    private function createOrder(): void
    {
        $this->checkActiveProducts();
        $order = Order::create($this->site_id, $this->kontragentSite['ID']);

        $person_type = $this->type_payments[$this->kontragentSite['MS']['type_kontragent']];
        if ($person_type) {
            $order->setPersonTypeId($person_type);
        }
        $currencyCode = CurrencyManager::getBaseCurrency();
        $order->setField('CURRENCY', $currencyCode);
        $order->setField('XML_ID', $this->orderMS['externalCode']);

        if (!empty($this->orderMS['description']) && $this->sync_comment) {
            $order->setField('USER_DESCRIPTION', $this->orderMS['description']);
        }

        $basket = Basket::create($this->site_id);
        $back_to_buy_zero = [];

        foreach ($this->basket_positions as $productId => $productData) {

            if ($this->set_products_full && $productData['CAN_BUY_ZERO'] != 'Y') {
                $back_to_buy_zero[$productId] = $productData['CAN_BUY_ZERO_ORIG'];
                ProductTable::update($productId, [
                    'CAN_BUY_ZERO' => 'Y'
                ]);
            }

            $item = $basket->createItem('catalog', $productId);
            $mass_put_item = [
                'QUANTITY' => $productData['QUANTITY'],
                'PRICE' => $productData['PRICE'],
                'CURRENCY' => $currencyCode,
                'PRODUCT_XML_ID' => $productData['PRODUCT_XML_ID'],
                'LID' => $this->site_id,
                'CUSTOM_PRICE' => 'Y',
                'PRODUCT_PROVIDER_CLASS' => BxBasket::getDefaultProviderName(),
            ];
            if (!empty($productData['TYPE'])) {
                $item->setField('TYPE', $productData['TYPE']);
            }
            $item->setFields($mass_put_item);
        }

        $order->setBasket($basket);

        $propertyCollection = $order->getPropertyCollection();
        foreach ($this->order_props as $key_prop_site => $key_prop_ms) {
            $this->setPropertyByCodeAndIDAttribute($propertyCollection, $key_prop_site, $key_prop_ms);
        }

        try {
            $order->doFinalAction(true);
            $result = $order->save();
            $this->orderSite['ID'] = $order->getId();
            $this->created_order = true;
        } catch (SystemException $exception) {
            $this->orderLogger->info(Loc::getMessage('MS_SITE') . Loc::getMessage('LOG_ORDER_ADD_ERROR') . $this->orderSite['ID'] . ' ' . $exception->getMessage());
        }

        if (!empty($back_to_buy_zero)) {
            foreach ($back_to_buy_zero as $buy_zero_id => $buy_zero_val) {
                ProductTable::update($buy_zero_id, [
                    'CAN_BUY_ZERO' => $buy_zero_val
                ]);
            }
        }

        if ($result->isSuccess()) {
            $this->orderSite['ID'] = $order->getId();
            $this->setMSOrderExternalCode();
            $this->orderLogger->info(Loc::getMessage('MS_SITE') . Loc::getMessage('LOG_ORDER_ADD') . $this->orderSite['ID']);
        } else {
            $this->orderLogger->info(Loc::getMessage('MS_SITE') . Loc::getMessage('LOG_ORDER_ADD_ERROR'));
            $this->orderLogger->infoDetail($result->getErrors(), [], [basename(__FILE__), __LINE__]);
        }

        $this->deactivateProductsByCondition();
    }

    public function setStatus(): void
    {
        if (($this->created_order && in_array($this->order_regim_to_ms, [1, 2])) || (!$this->created_order && in_array($this->order_regim_to_ms, [1, 3]))) {
            if (!empty($this->orderSite['ID'])) {
                if ($this->orderMS['state']['meta']['href']) {
                    $status = ApiMS::httpGet($this->orderMS['state']['meta']['href'], 'ORDER', 'MS_SITE');
                    if (!empty($this->mas_statuses[$status['id']])) {
                        CSaleOrder::StatusOrder($this->orderSite['ID'], $this->mas_statuses[$status['id']]);
                        $this->orderLogger->info(Loc::getMessage('MS_SITE') . Loc::getMessage('LOG_ORDER_SET_STATUS_OK') . $this->orderSite['ID']);
                    } else {
                        $this->orderLogger->info(Loc::getMessage('MS_SITE') . Loc::getMessage('LOG_STATUS_NET_ONE') . $this->orderSite['ID'] . Loc::getMessage('LOG_STATUS_NET_TWO'));
                    }
                } else {
                    $this->orderLogger->info(Loc::getMessage('MS_SITE') . Loc::getMessage("UPDATE_STATE_EMPTY_MS_STATE", [
                            "#ORDER_ID#" => $this->orderSite['ID']
                        ])
                    );
                }
            }
        }
    }

    private function updateOrder(): void
    {
        $this->checkActiveProducts();

        $order = Order::load($this->orderSite['ID']);
        if ($this->sync_comment) {
            $order->setField('USER_DESCRIPTION', $this->orderMS['description']);
        }

        $person_type = $this->type_payments[$this->kontragentSite['MS']['type_kontragent']];
        if ($person_type) {
            $order->setPersonTypeId($person_type);
        }

        $currencyCode = CurrencyManager::getBaseCurrency();

        $basket = $order->getBasket();
        $basket->getFUserId();

        $not_deleted_item_ids = [];

        $handlers = EventManager::getInstance()->findEventHandlers(Helper::MODULE_ID, "OnAprixAddBasketItems");
        foreach ($handlers as $event) {
            ExecuteModuleEventEx($event, [$this->orderSite['ID'], &$not_deleted_item_ids]);
        }

        $exist_item_ids = [];
        $basketItems = $basket->getBasketItems();
        foreach ($basketItems as $basketItem) {
            if (!in_array($basketItem->GetId(), $not_deleted_item_ids) && !array_key_exists($basketItem->GetField('PRODUCT_ID'), $this->basket_positions)) {
                $basket->getItemById($basketItem->GetId())->delete();
            } else {
                $exist_item_ids[$basketItem->GetField('PRODUCT_ID')] = $basketItem->GetId();
            }
        }

        $back_to_buy_zero = [];

        foreach ($this->basket_positions as $productId => $productData) {
            $set_data_product = [
                // 'NAME' => $productData['NAME'],
                'QUANTITY' => $productData['QUANTITY'],
                'PRICE' => $productData['PRICE'],
                'CURRENCY' => $currencyCode,
                'PRODUCT_XML_ID' => $productData['PRODUCT_XML_ID'],
                'LID' => $this->site_id,
                'CUSTOM_PRICE' => 'Y',
                'PRODUCT_PROVIDER_CLASS' => BxBasket::getDefaultProviderName(),
            ];

            //hard product add
            if ($this->set_products_full && $productData['CAN_BUY_ZERO'] != 'Y') {
                $back_to_buy_zero[$productId] = $productData['CAN_BUY_ZERO_ORIG'];
                ProductTable::update($productId, [
                    'CAN_BUY_ZERO' => 'Y'
                ]);
            }

            if (array_key_exists($productId, $exist_item_ids)) {
                $item = $basket->getItemById($exist_item_ids[$productId]);
                $item->setFields($set_data_product);
            } else {
                $item = $basket->createItem('catalog', $productId);
                $item->setFields($set_data_product);
            }

            if (!empty($productData['TYPE'])) {
                $item->setField('TYPE', $productData['TYPE']);
            }
        }

        $basket->refresh();

        $propertyCollection = $order->getPropertyCollection();
        foreach ($this->order_props as $key_prop_site => $key_prop_ms) {
            $this->setPropertyByCodeAndIDAttribute($propertyCollection, $key_prop_site, $key_prop_ms);
        }

        $order->setField("CANCELED", $this->orderMS['applicable'] == 'true' ? "N" : "Y");

        try {
            $order->doFinalAction(true);
            $result = $order->save();
            $this->orderSite['ID'] = $order->getId();
        } catch (SystemException $exception) {
            $this->orderLogger->info(Loc::getMessage('MS_SITE') . Loc::getMessage('LOG_ORDER_UPDATE_ERROR') . $this->orderSite['ID'] . ' ' . $exception->getMessage());
        }

        if (!empty($back_to_buy_zero)) {
            foreach ($back_to_buy_zero as $buy_zero_id => $buy_zero_val) {
                ProductTable::update($buy_zero_id, [
                    'CAN_BUY_ZERO' => $buy_zero_val
                ]);
            }
        }

        $this->setMSOrderExternalCode();
        if ($result->isSuccess()) {
            $this->orderSite['ID'] = $order->getId();
            $this->orderLogger->info(Loc::getMessage('MS_SITE') . Loc::getMessage('LOG_ORDER_UPDATE') . $this->orderSite['ID']);
        } else {
            $this->orderLogger->info(Loc::getMessage('MS_SITE') . Loc::getMessage('LOG_ORDER_UPDATE_ERROR') . $this->orderSite['ID']);
            $this->orderLogger->infoDetail($result->getErrors(), [], [basename(__FILE__), __LINE__]);
        }

        $this->deactivateProductsByCondition();
    }

    public function setOrder(): void
    {
        if (empty($this->orderSite)) {
            if (in_array($this->order_regim_to_ms, [1, 2])) {
                $this->createOrder();
            }
        } else {
            if (in_array($this->order_regim_to_ms, [1, 3])) {
                $this->updateOrder();
            }
        }
    }

    private function checkActiveProducts(): void
    {
        if (!empty($this->basket_positions)) {
            $db_res = CIBlockElement::GetList(
                [
                    "ID" => "DESC"
                ],
                [
                    "IBLOCK_ID" => [
                        $this->iblock_id,
                        $this->offers_iblock_id
                    ],
                    "ID" => array_keys($this->basket_positions)
                ],
                [
                    "ID",
                    "ACTIVE"
                ]
            );

            while (($ar_res = $db_res->Fetch())) {
                if ($ar_res["ACTIVE"] == 'N') {
                    IBlockHelper::activateProduct($ar_res["ID"]);
                    $this->must_deactivated[] = $ar_res["ID"];
                }
            }
        }
    }

    private function deactivateProductsByCondition(): void
    {
        foreach ($this->must_deactivated as $idProduct) {
            IBlockHelper::deactivateProduct($idProduct);
        }
    }

    private function setPropertyByCodeAndIDAttribute(PropertyValueCollection $propertyCollection, string $codeProperty, string $idAttribute): self
    {
        $newValue = "";
        foreach ($this->orderMS['attributes'] as $attribute) {
            if ($attribute['id'] == $idAttribute) {
                $newValue = match ($attribute['type']) {
                    'customentity' => $attribute['value']['name'],
                    'boolean' => ($attribute['value'] ? 'Y' : 'N'),
                    default => $attribute['value']
                };
            }
        }

        foreach ($propertyCollection as $property) {
            if ($property->getField('CODE') == $codeProperty) {
                $property->setValue($newValue);

                return $this;
            }
        }

        return $this;
    }

    private function setMSOrderExternalCode(): void
    {
        CustomerOrder::createByDefaultConnection()
            ->setDisabledWebhook()
            ->setPersonalPartHref($this->orderMS['id'])
            ->setAllBodyFields([
                "externalCode" => strval($this->orderSite['ID'])
            ])
            ->jsonPut();
    }

    private function getServicesWithoutDeliveries(array $listServices): array
    {
        if (!empty($listServices)) {

            return array_diff(
                $listServices,
                $this->listAllDeliveryServices
            );
        }

        return [];
    }

    public function checkProducts(): void
    {
        $formatExtCodes = $this->getExtCodePositionsByType();

        $formatExtCodes["service"] = $this->getServicesWithoutDeliveries($formatExtCodes["service"]);

        if (!empty($formatExtCodes["service"])) {
            Synchronization::setLogger($this->orderLogger);
            Synchronization::serviceToSiteByExtCodes($formatExtCodes["service"]);
        }

        //for products and variants
        $product_externals = array_unique(array_merge($formatExtCodes['product'], $formatExtCodes['variant']));
        if (!empty($product_externals)) {
            $workMS = new CSyncProducts(
                $product_externals,
                false,
                "_BY_ORDER"
            );
            $workMS->getProductsMS();
            $workMS->getProductsSite();
            $workMS->getModificationsMS();
            $workMS->startSynk();
        }

        //for bundles
        if (!empty($formatExtCodes['bundle'])) {
            $complect = new CSyncComplect($formatExtCodes['bundle'], false, "_BY_ORDER");
            $complect->GetComplectsMS();
            $complect->SetProductsToSite('product');
            $complect->SetProductsToSite('bundle');
            $complect->StartSynktoSite();
        }

        $this->getBasketPositions();
    }

    /**
     * @return array{bundle: array, product: array, variant: array, service: array}
     */
    private function getExtCodePositionsByType(): array
    {
        $listExtCodes = [
            "bundle" => [],
            "product" => [],
            "variant" => [],
            "service" => []
        ];

        $positions = $this->orderMS['positions']['rows'];

        foreach ($positions as $position) {
            $typePosition = $position['assortment']['meta']['type'];
            switch ($typePosition) {
                case "bundle":
                case "service":
                case "product":
                    $listExtCodes[$typePosition][] = $position['assortment']['externalCode'];
                    break;
                case "variant":
                    $listExtCodes[$typePosition][] = $position['assortment']['product']['externalCode'];
                    break;
            }
        }

        return Collection::collect($listExtCodes)
            ->map(fn($arExtCodes) => array_unique($arExtCodes))
            ->toArray();
    }

    private function getBasketPositions(): void
    {
        $externals_positions = [];
        $orderPositions = $this->orderMS['positions']['rows'];

        if (empty($orderPositions)) {
            return;
        }

        $positionsWithoutDeliveries = Collection::collect($orderPositions)->filter(function($arPosition) {
            if (
                ($arPosition['assortment']['meta']['type'] == 'service') &&
                in_array($arPosition['assortment']['externalCode'], $this->listAllDeliveryServices)
            ) {
                return false;
            }

            return true;
        })->toArray();

        foreach ($positionsWithoutDeliveries as $position) {
            if (in_array($position['assortment']['meta']['type'], ['product', 'variant', 'bundle', 'service'])) {
                $externals_positions[$position['assortment']['externalCode']]['QUANTITY'] = $position['quantity'];
                if (!empty($position['discount'])) {
                    $pos_price = $position['price'] / 100;
                    $pos_price = $pos_price - (($pos_price / 100) * $position['discount']);
                } else {
                    $pos_price = $position['price'] / 100;
                }

                $externals_positions[$position['assortment']['externalCode']]['PRICE'] = $pos_price;
            }
        }

        if (!empty($externals_positions)) {
            $iblocks = [];
            if (!empty($this->offers_iblock_id)) {
                $iblocks[] = $this->offers_iblock_id;
            }
            if (!empty($this->iblock_id)) {
                $iblocks[] = $this->iblock_id;
            }
            $filter = [
                "ELEMENT_XML_ID" => array_keys($externals_positions)
            ];
            $filter['ELEMENT_IBLOCK_ID'] = $iblocks;

            if (empty($filter['ELEMENT_IBLOCK_ID'])) {
                throw new Exception('Required iblock IDs are not set');
            }

            $arProducts = (new CatalogService())
                ->getListProductsByFilter($filter, [
                    "CAN_BUY_ZERO",
                    "CAN_BUY_ZERO_ORIG"
                ]);

            foreach ($arProducts as $idProduct => $arProduct) {
                $this->basket_positions[$idProduct] = array_merge(
                    $externals_positions[$arProduct['ELEMENT_XML_ID']],
                    [
                        'PRODUCT_XML_ID' => $arProduct['ELEMENT_XML_ID'],
                        'NAME' => $arProduct['NAME'],
                        'CAN_BUY_ZERO' => $arProduct['CAN_BUY_ZERO'],
                        'CAN_BUY_ZERO_ORIG' => $arProduct['CAN_BUY_ZERO_ORIG']
                    ]
                );
                if ($arProduct['TYPE'] == 2) {
                    $this->basket_positions[$arProduct['ID']]['TYPE'] = CSaleBasket::TYPE_SET;
                }
            }
        }
    }

    private function isProcessOrder(string $organizationHref): bool
    {
        if (!!Option::get(Helper::MODULE_ID, "isAdvancedConfig", 0)) {
            $typeAdvancedConfig = Option::get(Helper::MODULE_ID, "typeConfig", 0);
            if ($typeAdvancedConfig == 'oneMS_ManySites') {
                $arOrganization = explode('/', $organizationHref);
                $idOrganization = $arOrganization[count($arOrganization) - 1];
                $idSiteOrganizationMS = Option::get(Helper::MODULE_ID, 'aprixit_sync_order_organization');

                return $idOrganization == $idSiteOrganizationMS;
            }
        }

        return true;
    }
}
?>
