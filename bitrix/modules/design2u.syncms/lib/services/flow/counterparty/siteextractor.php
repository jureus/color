<?php

namespace Design2u\Syncms\Services\Flow\Counterparty;

use Bitrix\Main\Localization\Loc;
use Bitrix\Main\UserTable;
use Bitrix\Sale\Internals\OrderPropsValueTable;
use Bitrix\Sale\Order;
use Design2u\Syncms\Services\Collection;
use Design2u\Syncms\Services\Flow\Interfaces\DataSourceInterface;
use Design2u\Syncms\Services\Flow\Interfaces\ExtractorInterface;
use Design2u\Syncms\Services\Flow\Traits\HasLogger;
use Design2u\Syncms\Services\Flow\Traits\HasSettings;

class SiteExtractor implements ExtractorInterface
{
    use HasLogger, HasSettings;

    private int $idUser;
    private int $idOrder;
    private DataSourceInterface $dataSource;

    public function setIDUser(int $idUser): self
    {
        $this->idUser = $idUser;

        return $this;
    }

    public function setIDOrder(int $idOrder): self
    {
        $this->idOrder = $idOrder;

        return $this;
    }

    public function getOrderFieldsByCounterpartyRelationFields(Order $siteOrder): array
    {
        /** @var Settings $settings */
        $settings = $this->settings;
        $relationFieldsCounterparty = $settings->getRelationPropsCounterparty();

        $idPersonType = $siteOrder->getPersonTypeId();

        $result = [];
        $typePayers = $settings->baseTypePayers;
        krsort($typePayers);
        $typeCounterparty = array_search($idPersonType, $typePayers);
        if ($typeCounterparty) {
            $result['companyType'] = $typeCounterparty;
            $relationFields = $relationFieldsCounterparty[$typeCounterparty];
            if (!empty($relationFields)) {
                $dbPropsValue = OrderPropsValueTable::getList([
                    "filter" => [
                        "ORDER_ID" => $siteOrder->getId(),
                        "CODE" => array_unique(array_values($relationFields))
                    ],
                    "select" => [
                        "CODE", "VALUE"
                    ]
                ]);
                while ($orderPropValue = $dbPropsValue->fetch()) {
                    $propCode = $orderPropValue['CODE'];
                    $findPropsCode = Collection::collect($relationFields)->filter(function ($siteCode) use ($propCode) {
                        return $siteCode == $propCode;
                    })->toArray();

                    if (!empty($findPropsCode)) {
                        foreach ($findPropsCode as $msCode => $siteCode) {
                            $result[$msCode] = $orderPropValue['VALUE'];
                        }
                    }
                }
            }
        }

        return $result;
    }

    public function getUserDataByOrderID($idOrder): array
    {
        $siteOrder = Order::load($idOrder);

        $relationCounterpartyFields = $this->getOrderFieldsByCounterpartyRelationFields($siteOrder);

        $phoneAttribute = $siteOrder
            ->getPropertyCollection()
            ->getPhone()
        ;

        return [
            "relationCounterpartyFields" => $relationCounterpartyFields,
            "phoneOrder" => !empty($phoneAttribute) ? $phoneAttribute->getValue() : ""
        ];
    }

    public function getExtractData(): DataSourceInterface
    {
        if (!empty($this->idUser) && ($this->idUser > 0)) {
            $this->getLogger()->infoDetail(Loc::getMessage("APX_BEGIN_SITE_EXTRACT_DATA", ["#ID#" => $this->idUser]));
            $counterpartySiteData = new SiteData();
            $arUser = \CUser::GetByID($this->idUser)->Fetch();

            $counterpartySiteData
                ->setSiteUserFullData($arUser);

            if (isset($this->idOrder) && ($this->idOrder > 0)) {
                $arUserOrderData = $this->getUserDataByOrderID($this->idOrder);
                $counterpartySiteData
                    ->setRelationFields($arUserOrderData['relationCounterpartyFields']);
            }

            if (!empty($arUser['PERSONAL_PHONE'])) {
                $counterpartySiteData->setPhoneOrder($arUser['PERSONAL_PHONE']);
            } elseif (isset($arUserOrderData['phoneOrder']) && !empty($arUserOrderData['phoneOrder'])) {
                $counterpartySiteData->setPhoneOrder($arUserOrderData['phoneOrder']);
            }

            return $counterpartySiteData;
        } elseif (isset($this->dataSource) && !empty($this->dataSource->getMSData())) {
            $counterpartySiteData = new SiteData();
            $msData = $this->dataSource->getMSData();

            $arSiteUser = UserTable::getList([
                "filter" => [
                    "XML_ID" => $msData['externalCode']
                ]
            ])->fetch();

            if (!empty($arSiteUser) && ($arSiteUser['ID'] > 0)) {
                $counterpartySiteData->setSiteUserFullData($arSiteUser);
            }

            return $counterpartySiteData;
        } else {
            throw new \Exception(Loc::getMessage("APX_ID_USER_DONT_SET"));
        }
    }

    public function setSourceData(DataSourceInterface $dataSource): ExtractorInterface
    {
        $this->dataSource = $dataSource;

        return $this;
    }
}