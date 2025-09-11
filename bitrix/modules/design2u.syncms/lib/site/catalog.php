<?php

namespace Design2u\Syncms\Site;

use Bitrix\Catalog\CatalogIblockTable;
use Bitrix\Catalog\GroupLangTable;
use Bitrix\Catalog\GroupTable;
use Bitrix\Catalog\Model\Price;
use Bitrix\Catalog\Model\Product;
use Bitrix\Iblock\IblockTable;
use Bitrix\Main\DB\SqlExpression;
use Bitrix\Main\Entity\ReferenceField;
use Bitrix\Main\ORM\Data\Result;

class Catalog
{
    public function getAllCatalogs(): array
    {
        $arReturnList = [];
        $result = CatalogIblockTable::getList([
            'select' => [
                'IBLOCK_ID',
                'PRODUCT_IBLOCK_ID',
                'SKU_PROPERTY_ID',
                'IBLOCK_NAME' => 'IBLOCK.NAME',
                'IBLOCK_CODE' => 'IBLOCK.CODE',
                'IBLOCK_ACTIVE' => 'IBLOCK.ACTIVE',
                'IBLOCK_TYPE_ID' => 'IBLOCK.IBLOCK_TYPE_ID'
            ],
            'filter' => [
                'PRODUCT_IBLOCK_ID' => 0,
                'IBLOCK.ACTIVE' => 'Y'
            ],
            'runtime' => [
                new ReferenceField(
                    'IBLOCK',
                    IblockTable::class,
                    ['=this.IBLOCK_ID' => 'ref.ID']
                )
            ],
            'order' => ['IBLOCK.SORT' => 'ASC', 'IBLOCK.NAME' => 'ASC']
        ]);

        while ($catalog = $result->fetch()) {
            $arReturnList[] = $catalog;
        }

        return $arReturnList;
    }

    public function getRelationSKUIBlockIDByIDCatalog($idCatalog): array
    {
        $catalogIblock = CatalogIblockTable::getList([
            'filter' => ['PRODUCT_IBLOCK_ID' => $idCatalog],
            'select' => ['IBLOCK_ID', 'SKU_PROPERTY_ID']
        ])->fetch();

        return [
            'IBLOCK_ID' => $catalogIblock['IBLOCK_ID'] ?? 0,
            'SKU_PROPERTY_ID' => $catalogIblock['SKU_PROPERTY_ID'] ?? 0
        ];
    }

    public function getTypeCatalogProduct($idProduct)
    {
        $arCatalogProduct = Product::getList([
            "filter" => [
                "ID" => $idProduct
            ]
        ])->fetch();

        if (!empty($arCatalogProduct)) {
            return $arCatalogProduct["TYPE"];
        }

        return 0;
    }

    public function updateQuantityByID($idProduct, $quantity, $reserve = false): Result
    {
        $findItem = Product::getList([
            'filter' => [
                'ID' => $idProduct
            ],
            'select' => [
                "ID"
            ]
        ])->fetch();

        $arFields = [
            'QUANTITY' => $quantity
        ];

        if ($reserve) {
            $arFields['QUANTITY_RESERVED'] = $reserve;
        }

        Product::clearCache();

        if ($findItem && $findItem['ID'] > 0) {
            return Product::update($idProduct, $arFields);
        }

        $arFields['ID'] = $idProduct;

        return Product::add($arFields);
    }

    public function getListProductsByFilter(array $arFilter, array $additionalFields = []): array
    {
        $arResult = [];
        $arSelect = [
            "ID",
            "TYPE",
            "NAME" => "IBLOCK_ELEMENT.NAME",
            "ELEMENT_XML_ID" => "IBLOCK_ELEMENT.XML_ID",
            "ELEMENT_IBLOCK_ID" => "IBLOCK_ELEMENT.IBLOCK_ID",
            "VAT_ID"
        ];

        if (!empty($additionalFields)) {
            $arSelect = array_merge($arSelect, $additionalFields);
        }

        $dbProducts = Product::getList([
            "order" => ["ID" => "ASC"],
            "filter" => $arFilter,
            "select" => $arSelect
        ]);

        while ($rp = $dbProducts->fetch()) {
            $arResult[$rp["ID"]] = $rp;
        }

        return $arResult;
    }

    public function addOrUpdateProduct(array $arFields): Result
    {
        $arProduct = Product::getList([
            "filter" => [
                "ID" => $arFields['ID']
            ]
        ])->fetch();

        Product::clearCache();

        if (!empty($arProduct)) {

            return Product::update($arFields['ID'], $arFields);
        }

        return Product::add($arFields);
    }

    public function getListAllGroupPriceByLangID(string $langID): array
    {
        $dbPrices = GroupTable::getList([
            'select' => [
                'ID',
                'NAME',
                'SORT',
                'BASE',
                'LANG_NAME' => 'LANG.NAME'
            ],
            'runtime' => [
                'LANG' => [
                    'data_type' => GroupLangTable::class,
                    'reference' => [
                        '=this.ID' => 'ref.CATALOG_GROUP_ID',
                        '=ref.LANG' => new SqlExpression('?s', $langID)
                    ]
                ]
            ]
        ]);

        return $dbPrices->fetchAll();
    }

    public function setPriceProductByParams(int $productID, int $groupID, float $price, string $currency = "RUB"): self
    {
        $dbPrices = Price::getList([
            "filter" => [
                "PRODUCT_ID" => $productID,
                "CATALOG_GROUP_ID" => $groupID
            ]
        ]);
        $arPrices = [];
        while ($arPrice = $dbPrices->fetch()) {
            $arPrices[] = $arPrice;
        }

        if (count($arPrices) == 1) {
            $arAddResult = Price::update($arPrices[0]["ID"], [
                "PRODUCT_ID" => $productID,
                "CATALOG_GROUP_ID" => $groupID,
                "PRICE" => $price,
                "CURRENCY" => $currency
            ]);

            $arErrors = $arAddResult->getErrorMessages();
            if (!empty($arErrors)) {
                new \Exception(implode("; ", $arErrors));
            }
        } elseif(count($arPrices) == 0) {
            $arResultUpdate = Price::add([
                "PRODUCT_ID" => $productID,
                "CATALOG_GROUP_ID" => $groupID,
                "PRICE" => $price,
                "CURRENCY" => $currency
            ]);

            $arErrors = $arResultUpdate->getErrorMessages();
            if (!empty($arErrors)) {
                new \Exception(implode("; ", $arErrors));
            }
        }

        return $this;
    }
}