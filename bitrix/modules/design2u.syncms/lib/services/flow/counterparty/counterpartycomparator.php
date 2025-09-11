<?php

namespace Design2u\Syncms\Services\Flow\Counterparty;

use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Security\Random;
use Design2u\Syncms\Helper;
use Design2u\Syncms\MS\Endpoints\Counterparty;
use Design2u\Syncms\Services\Collection;
use Design2u\Syncms\Services\Flow\Interfaces\CompareETLInterface;
use Design2u\Syncms\Services\Flow\Interfaces\DataSourceInterface;
use Design2u\Syncms\Services\Flow\Traits\HasLogger;
use Design2u\Syncms\Services\Flow\Traits\HasSettings;

class CounterpartyComparator implements CompareETLInterface
{
    use HasLogger, HasSettings;

    private DataSourceInterface $dataSource;
    private DataSourceInterface $dataSynced;
    private string $toDirection;

    public function __construct(string $toDirection)
    {
        $this->toDirection = $toDirection;
    }

    public function setDataSource(DataSourceInterface $dataSource): CompareETLInterface
    {
        $this->dataSource = $dataSource;

        return $this;
    }

    public function setSyncedSource(DataSourceInterface $dataSynced): CompareETLInterface
    {
        $this->dataSynced = $dataSynced;

        return $this;
    }

    public function compareToSite(): CounterpartyCompareResult
    {
        /** @var Settings $settings */
        $settings = $this->getSettings();

        $compareResult = new CounterpartyCompareResult('SITE');

        /** @var MSData $msData */
        $msData = $this->dataSource;
        $formatMSData = $msData->getMSData();
        $compareResult->setSourceData($msData);

        /** @var SiteData $siteData */
        $siteData = $this->dataSynced;
        $arSiteUser = $siteData->getArUserFullData();
        $compareResult->setSyncedData($siteData);

        if (!empty($arSiteUser) && ($arSiteUser['ID'] > 0)) {
            $compareResult
                ->setAction("UPDATE");

            if (
                !empty($formatMSData['email']) &&
                ($formatMSData['email'] != $arSiteUser['EMAIL'])
            ) {
                $compareResult
                    ->setSyncedUpdatedField("EMAIL", $formatMSData['email']);
            }

            if (
                !empty($formatMSData['phone']) &&
                ($formatMSData['phone'] != $arSiteUser["PERSONAL_PHONE"])
            ) {
                $compareResult
                    ->setSyncedUpdatedField("PERSONAL_PHONE", $formatMSData['phone']);
            }

            $fio = explode(' ', Helper::checkAndCorrectEncoding($formatMSData['name']));

            if (
                !empty($fio[1]) &&
                ($fio[1] != $arSiteUser["NAME"])
            ) {
                $compareResult
                    ->setSyncedUpdatedField("NAME", $fio[1]);
            }

            if (
                !empty($fio[0]) &&
                ($fio[0] != $arSiteUser["LAST_NAME"])
            ) {
                $compareResult
                    ->setSyncedUpdatedField("LAST_NAME", $fio[0]);
            }

            if (
                !empty($fio[2]) &&
                ($fio[2] != $arSiteUser["SECOND_NAME"])
            ) {
                $compareResult
                    ->setSyncedUpdatedField("SECOND_NAME", $fio[2]);
            }
        } else {
            $compareResult
                ->setAction("CREATE");

            $newPassword = Random::getStringByArray(12, [
                    "abcdefghijklnmopqrstuvwxyz",
                    "ABCDEFGHIJKLNMOPQRSTUVWX­YZ",
                    "0123456789",
                    "!@#\$%^&*()",
                ]
            );

            $compareResult
                ->setSyncedUpdatedField("EMAIL", $formatMSData['email'] ?? "")
                ->setSyncedUpdatedField("LOGIN", $formatMSData['email'] ?? "")
                ->setSyncedUpdatedField("PERSONAL_PHONE", $formatMSData["phone"])
                ->setSyncedUpdatedField("ACTIVE", "Y")
                ->setSyncedUpdatedField("GROUP_ID", $settings->getListGroupsUserAdd())
                ->setSyncedUpdatedField("XML_ID", $formatMSData["externalCode"])
                ->setSyncedUpdatedField("PASSWORD", $newPassword)
                ->setSyncedUpdatedField("CONFIRM_PASSWORD", $newPassword);

            $fio = explode(' ', $formatMSData['name']);
            if (!empty($fio[1])) {
                $compareResult
                    ->setSyncedUpdatedField("NAME", $fio[1]);
            }

            if (!empty($fio[0])) {
                $compareResult
                    ->setSyncedUpdatedField("LAST_NAME", $fio[0]);
            }

            if (!empty($fio[2])) {
                $compareResult
                    ->setSyncedUpdatedField("SECOND_NAME", $fio[2]);
                /*for ($i = 3; $i < count($fio); $i++) {
                    $arFields['SECOND_NAME'] .= ' ' . $fio[$i];
                }*/
            }

            if (empty($arSiteUser["LOGIN"]) && !empty($formatMSData["phone"])) {
                $compareResult
                    ->setSyncedUpdatedField("LOGIN", preg_replace("/[^0-9]/", '', $formatMSData['phone']));
            }
        }

        return $compareResult;
    }

    public function compareAdvancedConfigProp($arCurrentAttributes): array
    {
        /** @var Settings $settings */
        $settings = $this->getSettings();
        if ($settings->getIsAdvancedConfig()) {
            if ($settings->getTypeAdvancedConfig() == 'oneMS_ManySites') {
                $propForSetSiteInfo = $settings->getMultiSiteCounterpartyProp();
                if ($propForSetSiteInfo) {
                    $urlSite = $settings
                        ->getMainContext()
                        ->getServer()
                        ->getServerName();

                    $advancedAttribute = Collection::collect($arCurrentAttributes)->filter(function ($msAttribute) use ($propForSetSiteInfo) {
                        return $msAttribute['id'] == $propForSetSiteInfo;
                    })->first();

                    if (empty($advancedAttribute) || ($advancedAttribute['value'] != $urlSite)) {
                        return [
                            'meta' => Counterparty::createAttributeMetadataByID($propForSetSiteInfo),
                            'value' => $urlSite
                        ];
                    }
                }
            }
        }

        return [];
    }

    public function compareToMS(): CounterpartyCompareResult
    {
        /** @var Settings $settings */
        $settings = $this->getSettings();

        $this->logger->infoDetail(Loc::getMessage('APX_BEGIN_COMPARE_COUNTERPARTY'));
        $compareResult = new CounterpartyCompareResult('MS');
        /** @var MSData $dataSynced */
        $dataSynced = $this->dataSynced;
        $compareResult->setSyncedData($dataSynced);

        /** @var SiteData $dataSource */
        $dataSource = $this->dataSource;
        $compareResult->setSourceData($dataSource);

        $syncedData = $dataSynced->getMSData();
        $sourcePhoneOrder = $dataSource->getPhoneOrder();
        $sourceUserFullData = $dataSource->getArUserFullData();
        $sourceRelationFields = $dataSource->getArRelationFields();

        if (!empty($syncedData)) {
            $this->logger->infoDetail(Loc::getMessage("APX_CHECK_USER_AND_COUNTERPARTY_BEFORE_POSSIBLE_UPDATE"));

            if ($settings->isDontUpdateCounterparty()) {
                $compareResult->setAction('DONT_UPDATE_BY_SETTINGS');

                return $compareResult;
            }

            if (!empty($sourceRelationFields)) {
                if ($sourceRelationFields['companyType'] != $syncedData['companyType']) {
                    $this->logger->infoDetail(Loc::getMessage("APX_USER_AND_COUNTERPARTY_TYPES_DO_NOT_MATCH"));
                    $compareResult->setSyncedUpdatedField(
                        'companyType',
                        $sourceRelationFields['companyType']
                    );
                }
            }

            if ($sourceUserFullData['XML_ID'] != $syncedData['externalCode']) {
                $this->logger->infoDetail(Loc::getMessage("APX_EXTERNAL_CODES_DO_NOT_MATCH"));
                $compareResult->setSourceUpdatedField('XML_ID', $syncedData['externalCode']);
            }

            if (
                !empty($sourceUserFullData['EMAIL']) &&
                $sourceUserFullData['EMAIL'] != $syncedData['email']
            ) {
                $this->logger->infoDetail(Loc::getMessage("APX_EMAILS_DO_NOT_MATCH"));
                $compareResult->setSyncedUpdatedField('email', $sourceUserFullData['EMAIL']);
            }

            if (Helper::constructNameCounterparty($sourceUserFullData) != $syncedData['name']) {
                $this->logger->infoDetail(Loc::getMessage("APX_GENERATED_COUNTERPARTY_NAME_DOES_NOT_MATCH_SITE_NAME"));
                $compareResult
                    ->setSyncedUpdatedField(
                        'name',
                        Helper::constructNameCounterparty($sourceUserFullData)
                    );
            }

            if ($sourcePhoneOrder != $syncedData['phone']) {
                $this->logger->infoDetail(Loc::getMessage("APX_USER_AND_COUNTERPARTY_PHONES_DO_NOT_MATCH"));
                $compareResult->setSyncedUpdatedField('phone', $sourcePhoneOrder);
            }

            foreach ($sourceRelationFields as $codeField => $sourceValue) {
                if ($codeField != 'companyType') {
                    if (trim($sourceValue) != $syncedData[$codeField]) {
                        $this->logger->infoDetail(
                            Loc::getMessage("APX_PROPERTY_SITE_DOES_NOT_MATCH_MOYSKLAD", ["#CODE_FIELD#" => $codeField])
                        );
                        $compareResult
                            ->setSyncedUpdatedField($codeField, $sourceValue);
                    }
                }
            }

            $resultCompareAdvancedConfigAttributes = $this->compareAdvancedConfigProp($syncedData['attributes']);

            if (!empty($resultCompareAdvancedConfigAttributes)) {
                $compareResult
                    ->setAnotherSyncedUpdatedField(
                        'attributes',
                        $resultCompareAdvancedConfigAttributes
                    );
            }

            if (
                !empty($compareResult->getListSourcesFieldsWillBeUpdated()) ||
                !empty($compareResult->getListSyncedFieldsWillBeUpdated())
            ) {
                $this->logger->infoDetail(Loc::getMessage("APX_SETTING_UPDATE_FLAG"));
                $compareResult->setAction('UPDATE');
            } else {
                $this->logger->infoDetail(Loc::getMessage("APX_NO_CHANGES_FOUND_FOR_UPDATE"));
            }
        } else {
            $this->logger->infoDetail(Loc::getMessage("APX_SETTING_CREATION_FLAG"));
            $compareResult->setAction('CREATE');
            if (!empty($sourceUserFullData['EMAIL'])) {
                $compareResult
                    ->setSyncedUpdatedField('email', $sourceUserFullData['EMAIL']);
            }

            $compareResult
                ->setSyncedUpdatedField('name',
                    !empty(Helper::constructNameCounterparty($sourceUserFullData)) ?
                        Helper::constructNameCounterparty($sourceUserFullData) :
                        ($sourceUserFullData['EMAIL'] ?? "")
                );

            if (!empty($sourcePhoneOrder)) {
                $compareResult->setSyncedUpdatedField('phone', $sourcePhoneOrder);
            }

            if (!empty($sourceRelationFields)) {
                $compareResult->setSyncedUpdatedField('companyType', $sourceRelationFields['companyType']);
                foreach ($sourceRelationFields as $codeField => $sourceValue) {
                    if ($codeField != 'companyType') {
                        $compareResult
                            ->setSyncedUpdatedField($codeField, $sourceValue);
                    }
                }
            }
        }

        return $compareResult;
    }

    public function runCompare(): CounterpartyCompareResult
    {
        switch ($this->toDirection) {
            case 'MS':
                return $this->compareToMS();
            case 'SITE':
                return $this->compareToSite();
            default:
                throw new \Exception(Loc::getMessage("APX_SYNC_DIRECTION_FOR_ORDERS_NOT_SPECIFIED"));
        }
    }
}