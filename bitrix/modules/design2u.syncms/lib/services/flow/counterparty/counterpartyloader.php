<?php

namespace Design2u\Syncms\Services\Flow\Counterparty;

use Bitrix\Main\EventManager;
use Bitrix\Main\Localization\Loc;
use Design2u\Syncms\Helper;
use Design2u\Syncms\MS\Endpoints\Counterparty;
use Design2u\Syncms\Services\Flow\Interfaces\DataSourceInterface;
use Design2u\Syncms\Services\Flow\Interfaces\ETLResultInterface;
use Design2u\Syncms\Services\Flow\Interfaces\LoaderInterface;
use Design2u\Syncms\Services\Flow\Interfaces\ResultFormatterInterface;
use Design2u\Syncms\Services\Flow\Interfaces\TransmissionDataInterface;
use Design2u\Syncms\Services\Flow\Traits\HasLogger;
use Design2u\Syncms\Services\Flow\Traits\HasSettings;

class CounterpartyLoader implements LoaderInterface
{
    use HasLogger, HasSettings;

    private string $direction;

    public function __construct(string $direction)
    {
        $this->direction = $direction;
    }

    public function setResultFormatter(ResultFormatterInterface $formatter): ETLResultInterface
    {
        return false;
    }

    /**
     * @param CounterpartyDataTransmission $transmissionData
     * @return ETLResultInterface
     */
    public function loadData(TransmissionDataInterface $transmissionData): ETLResultInterface
    {
        $counterpartySynchResult = new CounterpartyLoaderResult();

        if ($transmissionData->isBreakUpdateByCondition()) {
            $counterpartySynchResult
                ->setMSResult($transmissionData->getMsLoadResult())
                ->setSiteResult($transmissionData->getSiteLoadResult());

            return $counterpartySynchResult;
        }

        $this->getLogger()->infoDetail(Loc::getMessage("APX_BEGIN_UPLOAD_COUNTERPARTY"));

        $listEntitiesByEndpoints = $transmissionData->getChangeEntityStore();

        $this->getLogger()->infoDetail(Loc::getMessage("APX_CHECKED_ENTITY_ON_MS"));

        /** @var DataSourceInterface $siteSource */
        $sourceData = $transmissionData->getDataSource();

        switch ($this->direction) {
            case "MS":
                /** @var SiteData $siteSource */
                $arSourceUserData = $sourceData->getArUserFullData();
                $siteUserID = $arSourceUserData['ID'];
                break;
            case "SITE":
                /** @var MSData $sourceData */
                $arMSFormatData = $sourceData->getMSData();
                break;
        }

        foreach ($listEntitiesByEndpoints['MS'] as $arMSEntity) {
            $eventHandlers = EventManager::getInstance()
                ->findEventHandlers(
                    Helper::MODULE_ID,
                    "OnBeforeAprixSendUserToMS"
                );

            if ($arMSEntity['action'] == 'CREATE') {
                $this->getLogger()->info(Loc::getMessage("APX_CREATE_COUNTERPARTY_TO_MS"));

                foreach ($eventHandlers as $event) {
                    ExecuteModuleEventEx($event, ['CREATE', &$arMSEntity['fields'], $siteUserID]);
                }

                $saveMSResult = Counterparty::createByDefaultConnection()
                    ->setAllBodyFields($arMSEntity['fields'])
                    ->jsonPost()
                    ->getResponse();

                $this->logger->info(Loc::getMessage("APX_RESPONSE_MS_CREATE_COUNTERPARTY", [
                    "#NAME#" => $saveMSResult['name'],
                    "#EXTERNAL_CODE#" => $saveMSResult['externalCode']
                ]));

                $counterpartySynchResult->setMSResult($saveMSResult);

                if ($arRelatedFields = $transmissionData->getStoreRelatedActionToMS()) {
                    $arSiteUpdateFields = [];
                    foreach ($arRelatedFields['arBinds'] as $findKey => $updatedKey) {
                        if ($arRelatedFields['updateEndpoint'] == 'SITE') {
                            $arSiteUpdateFields[$updatedKey] = $saveMSResult[$findKey];
                        }
                    }

                    if ($arRelatedFields['primaryKey']['KEY'] == 'ID') {
                        $siteUser = new \CUser();
                        $siteUser->Update($arRelatedFields['primaryKey']['VALUE'], $arSiteUpdateFields);
                    }
                }

                $eventHandlers = EventManager::getInstance()
                    ->findEventHandlers(
                        Helper::MODULE_ID,
                        "OnAfterAprixSendUserToMS"
                    );
                foreach ($eventHandlers as $event) {
                    ExecuteModuleEventEx($event, [$arSourceUserData, $saveMSResult['id']]);
                }

            } elseif ($arMSEntity['action'] == 'UPDATE') {
                $this->getLogger()->info(Loc::getMessage("APX_UPDATE_COUNTERPARTY_TO_MS"));

                foreach ($eventHandlers as $event) {
                    ExecuteModuleEventEx($event, ['UPDATE', &$arMSEntity['fields'], $siteUserID]);
                }

                $saveMSResult = Counterparty::createByDefaultConnection()
                    ->setPersonalPartHref($arMSEntity['primaryKey']['value'])
                    ->setAllBodyFields($arMSEntity['fields'])
                    ->jsonPut()
                    ->getResponse();

                $this->logger->info(Loc::getMessage("APX_RESPONSE_MS_UPDATE_COUNTERPARTY", [
                    "#NAME#" => $saveMSResult['name'],
                    "#EXTERNAL_CODE#" => $saveMSResult['externalCode']
                ]));

                $counterpartySynchResult->setMSResult($saveMSResult);

                $eventHandlers = EventManager::getInstance()
                    ->findEventHandlers(
                        Helper::MODULE_ID,
                        "OnAfterAprixSendUserToMS"
                    );
                foreach ($eventHandlers as $event) {
                    ExecuteModuleEventEx($event, [$arSourceUserData, $saveMSResult['id']]);
                }
            }
        }

        $this->getLogger()->infoDetail(Loc::getMessage("APX_CHECKED_ENTITY_ON_SITE"));

        foreach ($listEntitiesByEndpoints['SITE'] as $arSiteEntity) {
            if ($arSiteEntity['action'] == 'CREATE') {
                $user = new \CUser();
                $idNewUser = $user->Add($arSiteEntity["fields"]);
                $counterpartySynchResult
                    ->setSynchError($user->LAST_ERROR)
                    ->setSynchAction("CREATE")
                    ->setMSResult($arMSFormatData ?? [])
                    ->setSiteResult(array_merge($arSiteEntity["fields"], ["ID" => $idNewUser]));
            } elseif ($arSiteEntity['action'] == 'UPDATE') {
                if ($arSiteEntity['primaryKey']['code'] == 'ID') {
                    $user = new \CUser();
                    $user->Update($arSiteEntity['primaryKey']['value'], $arSiteEntity['fields']);
                    $counterpartySynchResult
                        ->setMSResult($arMSFormatData ?? [])
                        ->setSiteResult(array_merge($arSiteEntity["fields"], ["ID" => $arSiteEntity['primaryKey']['value']]))
                        ->setSynchError($user->LAST_ERROR)
                        ->setSynchAction('UPDATE');
                }
            }
        }

        if (
            empty($counterpartySynchResult->getSiteResult()) &&
            empty($counterpartySynchResult->getMSResult())
        ) {
            $counterpartySynchResult
                ->setMSResult($transmissionData->getMsLoadResult())
                ->setSiteResult($transmissionData->getSiteLoadResult());
        }

        return $counterpartySynchResult;
    }
}