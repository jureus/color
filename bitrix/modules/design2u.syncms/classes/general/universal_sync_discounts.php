<?

use Bitrix\Main\Loader;
use Bitrix\Sale\Internals\DiscountTable;
use Bitrix\Main\Config\Option;
use Design2u\Syncms\Helper;
use Design2u\Syncms\Logger\DiscountLogger;
use Bitrix\Main\Localization\Loc;

Loader::includeModule('sale');
Loader::includeModule('iblock');

class CSyncDiscounts
{
    private $iblock_id;
    private $iblock_site;
    private $discountsMS;
    private $resultMass;
    private $productsExternalsMs;
    private $discountsLogger;

    function __construct($iblockID)
    {
        $this->iblock_id = $iblockID;
        $this->iblock_site = CIBlock::GetSite($this->iblock_id)->Fetch();
        $this->iblock_site = $this->iblock_site['LID'];

        $isCollectDetailLogs = Option::get(Helper::MODULE_ID, 'isCollectDetailLogs', 0);
        $this->discountsLogger = new DiscountLogger($_SERVER['DOCUMENT_ROOT'], !!$isCollectDetailLogs);
    }

    public function GetDiscountsMS()
    {
        $tempDiscounts = ApiMS::httpGet('entity/discount', 'DISC', 'MS_SITE');

        $this->discountsMS = $tempDiscounts['rows'];
        foreach ($this->discountsMS as $keydiscMS => $discMS) {
            if ($discMS['meta']['type'] != 'specialpricediscount' || $discMS['allProducts'] == 1 || empty($discMS['discount'])) {
                unset($this->discountsMS[$keydiscMS]);
            } else {
                $this->resultMass[$discMS['id']]['NAME'] = CAprixitHelp::CheckStrCharset($discMS['name']);
                $this->resultMass[$discMS['id']]['DISCOUNT'] = $discMS['discount'];
                $this->resultMass[$discMS['id']]['ACTION'] = 'ADD';
                $this->resultMass[$discMS['id']]['ACTIVE'] = $discMS['active'] == 1 ? 'Y' : 'N';
            }
        }

        $this->GetProductsMS();
    }

    private function GetProductsMS()
    {
        $ids_prods_ms = [];
        foreach ($this->discountsMS as $discountMS) {
            if (!empty($discountMS['assortment'])) {
                foreach ($discountMS['assortment'] as $product) {
                    $id_prod = explode('/', $product['meta']['href']);
                    $id_prod = $id_prod[count($id_prod) - 1];
                    $ids_prods_ms[] = $id_prod;
                    $this->resultMass[$discountMS['id']]['PRODUCTS'][$id_prod] = '';
                }
            }
        }

        if (!empty($ids_prods_ms)) {

            $products_ms = [];
            $ids_prods_ms = array_chunk($ids_prods_ms, 50);

            foreach ($ids_prods_ms as $ids_prod) {
                $ids_prods_ms_str = '';
                foreach ($ids_prod as $id_prod) {
                    $ids_prods_ms_str .= 'id=' . $id_prod . ';';
                }
                $products_ms_temp = ApiMS::httpGet('entity/product?limit=100&filter=' . $ids_prods_ms_str, 'DISC', 'MS_SITE');
                $products_ms = array_merge($products_ms, $products_ms_temp['rows']);
            }

            foreach ($products_ms as $product_ms) {
                $this->productsExternalsMs[$product_ms['id']] = $product_ms['externalCode'];
            }
        }
    }

    public function GetDiscountsSite()
    {
        if (!empty($this->resultMass)) {
            $arDBResultDiscSite = DiscountTable::getList(
                [
                    'filter' => [
                        "XML_ID" => array_keys($this->resultMass)
                    ]
                ]
            );
            while ($discount_ms = $arDBResultDiscSite->fetch()) {
                $this->resultMass[$discount_ms['XML_ID']]['ACTION'] = 'UPDATE';
                $this->resultMass[$discount_ms['XML_ID']]['ID'] = $discount_ms['ID'];
            }
            $this->GetProductsSite();
        }
    }

    public function GetProductsSite()
    {
        $res = CIBlockElement::GetList(
            ['SORT' => 'ASC'],
            [
                "IBLOCK_ID" => intval($this->iblock_id),
                "XML_ID" => $this->productsExternalsMs
            ],
            false,
            false,
            [
                "ID", "NAME", "XML_ID"
            ]);
        $productsSitetemp = [];
        while ($ob = $res->GetNextElement()) {
            $arFields = $ob->GetFields();
            $productsSitetemp[$arFields['XML_ID']] = $arFields['ID'];
        }

        foreach ($this->resultMass as $key_disc => $discount) {
            foreach ($discount['PRODUCTS'] as $key_prod => $product) {
                $this->resultMass[$key_disc]['PRODUCTS'][$key_prod] = $productsSitetemp[$this->productsExternalsMs[$key_prod]];
            }
            if (!empty($this->resultMass[$key_disc]['PRODUCTS'])) {
                $this->resultMass[$key_disc]['PRODUCTS'] = array_values($this->resultMass[$key_disc]['PRODUCTS']);
            }
        }
    }

    public function StartSynk()
    {
        if (is_array($this->resultMass) || is_object($this->resultMass)) {
            foreach ($this->resultMass as $key_disc => $discount) {
                if ($discount['ACTION'] == 'ADD') {
                    $this->CreateDiscount($discount['PRODUCTS'], $discount['DISCOUNT'], $discount['ACTIVE'], $discount['NAME'], $key_disc);
                } else if ($discount['ACTION'] == 'UPDATE') {
                    $this->UpdateDiscount($discount['PRODUCTS'], $discount['DISCOUNT'], $discount['ACTIVE'], $discount['NAME'], $key_disc, $discount['ID']);
                }
            }
        }
    }

    private function UpdateDiscount($productsId, $percent, $active, $name, $externalCode, $discountID): void
    {
        if (empty($productsId)) {
            $this->discountsLogger->info(Loc::getMessage('LOG_DISCOUNT_UPDATE_ERROR_EMPTY_LIST_ITEMS'));
            return;
        }

        global $APPLICATION;
        $arFields = [
            "LID" => $this->iblock_site,
            "NAME" => 'MS_' . $name,
            "ACTIVE" => $active,
            'XML_ID' => $externalCode,
            'PRIORITY' => 1,
            'SORT' => 1,
            "LAST_DISCOUNT" => "N",
            "PRESET_ID" => "Sale\Handlers\DiscountPreset\SimpleProduct",
            "CONDITIONS" => [
                "CLASS_ID" => "CondGroup",
                "DATA" => ["All" => "AND", "True" => "True"],
                'CHILDREN' => [
                    [
                        'CLASS_ID' => 'CondBsktProductGroup',
                        'DATA' => [
                            'Found' => 'Found',
                            'All' => 'OR'
                        ],
                        'CHILDREN' => [
                            [
                                'CLASS_ID' => 'CondIBElement',
                                'DATA' => [
                                    'logic' => 'Equal',
                                    'value' => $productsId
                                ]
                            ]
                        ]
                    ]
                ]
            ],
            "ACTIONS" => [
                "CLASS_ID" => "CondGroup",
                "DATA" => ["All" => "AND"],
                "CHILDREN" => [
                    [
                        'CLASS_ID' => "ActSaleBsktGrp",
                        'DATA' => [
                            "Type" => "Discount",
                            "Value" => $percent,
                            "Unit" => "Perc",
                            'Max' => 0,
                            'All' => 'OR',
                            'True' => 'True',
                        ],
                        'CHILDREN' => [
                            [
                                'CLASS_ID' => 'ActSaleSubGrp',
                                'DATA' => [
                                    'All' => 'AND',
                                    'True' => 'True'
                                ],
                                'CHILDREN' => [
                                    [
                                        'CLASS_ID' => 'CondIBElement',
                                        'DATA' => [
                                            'logic' => 'Equal',
                                            'value' => $productsId
                                        ]
                                    ]
                                ]
                            ]
                        ]
                    ]
                ]
            ],
            "USER_GROUPS" => [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12]
        ];

        $discountID = (int)CSaleDiscount::Update($discountID, $arFields);
        if ($discountID <= 0) {
            if ($ex = $APPLICATION->GetException()) {
                $this->discountsLogger->info('<span style="color: red;">' . $ex->GetString() . '</span>');
            } else {
                $this->discountsLogger->info(Loc::getMessage('LOG_DISCOUNT_OBNOV_ERROR'));
            }
        } else {
            $this->discountsLogger->info(Loc::getMessage('LOG_DISCOUNT_OBNOV') . $discountID);
        }
    }

    private function CreateDiscount($productsId, $percent, $active, $name, $externalCode)
    {
        if (empty($productsId)) {
            $this->discountsLogger->info(Loc::getMessage('LOG_DISCOUNT_CREATE_ERROR_EMPTY_LIST_ITEMS'));
            return;
        }

        global $APPLICATION;
        $arFields = [
            "LID" => $this->iblock_site,
            "NAME" => 'MS_' . $name,
            "ACTIVE" => $active,
            'XML_ID' => $externalCode,
            'PRIORITY' => 1,
            'SORT' => 1,
            "LAST_DISCOUNT" => "N",
            "PRESET_ID" => "Sale\Handlers\DiscountPreset\SimpleProduct",
            "CONDITIONS" => [
                "CLASS_ID" => "CondGroup",
                "DATA" => ["All" => "AND", "True" => "True"],
                'CHILDREN' => [
                    [
                        'CLASS_ID' => 'CondBsktProductGroup',
                        'DATA' => [
                            'Found' => 'Found',
                            'All' => 'OR'
                        ],
                        'CHILDREN' => [
                            [
                                'CLASS_ID' => 'CondIBElement',
                                'DATA' => [
                                    'logic' => 'Equal',
                                    'value' => $productsId
                                ]
                            ]
                        ]
                    ]
                ]
            ],
            "ACTIONS" => [
                "CLASS_ID" => "CondGroup",
                "DATA" => ["All" => "AND"],
                "CHILDREN" => [
                    [
                        'CLASS_ID' => "ActSaleBsktGrp",
                        'DATA' => [
                            "Type" => "Discount",
                            "Value" => $percent,
                            "Unit" => "Perc",
                            'Max' => 0,
                            'All' => 'OR',
                            'True' => 'True',
                        ],
                        'CHILDREN' => [
                            [
                                'CLASS_ID' => 'ActSaleSubGrp',
                                'DATA' => [
                                    'All' => 'AND',
                                    'True' => 'True'
                                ],
                                'CHILDREN' => [
                                    [
                                        'CLASS_ID' => 'CondIBElement',
                                        'DATA' => [
                                            'logic' => 'Equal',
                                            'value' => $productsId
                                        ]
                                    ]
                                ]
                            ]
                        ]
                    ]
                ]
            ],
            "USER_GROUPS" => [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12]
        ];

        $discountID = (int)CSaleDiscount::Add($arFields);
        if ($discountID <= 0) {
            if ($ex = $APPLICATION->GetException()) {
                $this->discountsLogger->info('<span style="color: red;">' . $ex->GetString() . '</span>');
            } else {
                $this->discountsLogger->info(Loc::getMessage('LOG_DISCOUNT_CREATE_ERROR'));
            }
        } else {
            $this->discountsLogger->info(Loc::getMessage('LOG_DISCOUNT_CREATE') . $discountID);
        }
    }
}
?>