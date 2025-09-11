<?php

namespace Design2u\Syncms\Services\Flow\Counterparty;

use Bitrix\Main\Localization\Loc;
use Design2u\Syncms\Services\Flow\Interfaces\CompareResultInterface;
use Design2u\Syncms\Services\Flow\Interfaces\TransformerInterface;
use Design2u\Syncms\Services\Flow\Interfaces\TransmissionDataInterface;
use Design2u\Syncms\Services\Flow\Traits\HasLogger;
use Design2u\Syncms\Services\Flow\Traits\HasSettings;

class CounterpartyDataTransformer implements TransformerInterface
{
    use HasLogger, HasSettings;

    public function transform(CompareResultInterface $compareResult): TransmissionDataInterface
    {
        switch ($compareResult->getDirection()) {
            case "MS":
                return $this->transformToMS($compareResult);
            case "SITE":
                return $this->transformToSite($compareResult);
        }

        throw new \Exception('Wrong direction');
    }

    private function transformToMS(CounterpartyCompareResult $compareResult): CounterpartyDataTransmission
    {
        $this->getLogger()->infoDetail(Loc::getMessage("APX_TRANSFORM_DATA_BEFORE_PROCESS_TO_MS"));

        $dataTransmission = new CounterpartyDataTransmission();

        $listSourceFieldsToChange = $compareResult->getListSourcesFieldsWillBeUpdated();
        $listSyncedFieldsToChange = $compareResult->getListSyncedFieldsWillBeUpdated();

        /** @var SiteData $sourceData */
        $sourceData = $compareResult->getDataSource();
        $dataTransmission->setDataSource($sourceData);
        $sourceFullDataUser = $sourceData->getArUserFullData();
        $syncedData = $compareResult->getDataSynced()->getMSData();

        $dataTransmission->setMSLoadResult($compareResult->getDataSynced()->getRawMSData());

        if ($compareResult->getAction() == 'DONT_UPDATE_BY_SETTINGS') {
            $this->getLogger()->infoDetail(Loc::getMessage("APX_DO_NOT_UPDATE_COUNTERPARTY_BY_SETTINGS_ONLY_CREATION"));
            $dataTransmission->setIsBreakUpdateByCondition(true);

            return $dataTransmission;
        }

        if ($compareResult->getAction() == 'NONE') {
            $this->getLogger()->infoDetail(Loc::getMessage("APX_NOTHING_TO_UPDATE"));

            return $dataTransmission;
        }

        if ($compareResult->getAction() == 'CREATE') {
            $this->getLogger()->infoDetail(Loc::getMessage("APX_COLLECT_DATA_BEFORE_CREATE"));
            $arFieldsCreate = [];
            foreach ($listSyncedFieldsToChange as $code => $value) {
                $arFieldsCreate[$code] = $value;
            }

            $arFieldsCreate['tags'] = [
                $this
                    ->getSettings()
                    ->getCounterpartyTag()
            ];

            $dataTransmission
                ->setChangeMSCreatePayload($arFieldsCreate)
                ->setRelatedActionToMS(
                    'SITE',
                    ['externalCode' => 'XML_ID'],
                    [
                        "KEY" => "ID",
                        "VALUE" => $sourceFullDataUser['ID'] ?? ''
                    ]
                );

            return $dataTransmission;
        }

        if ($compareResult->getAction() == 'UPDATE') {
            $this->getLogger()->infoDetail(Loc::getMessage("APX_COLLECT_DATA_BEFORE_UPDATE"));

            if (!empty($listSourceFieldsToChange)) {
                $arFieldsUpdate = [];
                foreach ($listSourceFieldsToChange as $code => $value) {
                    $arFieldsUpdate[$code] = $value;
                }
                $dataTransmission
                    ->setChangeSiteUpdatePayload([
                        "code" => "ID",
                        "value" => $sourceFullDataUser['ID']
                    ], $arFieldsUpdate);
            }

            if (!empty($listSyncedFieldsToChange)) {
                $arBodyToChange = [];
                foreach ($listSyncedFieldsToChange as $code => $value) {
                    $arBodyToChange[$code] = $value;
                }
                $dataTransmission
                    ->setChangeMSUpdatePayload([
                        "code" => 'id',
                        "value" => $syncedData['id']
                    ], $arBodyToChange);
            }
        }

        return $dataTransmission;
    }

    private function transformToSite(CounterpartyCompareResult $compareResult): CounterpartyDataTransmission
    {
        $dataTransmission = new CounterpartyDataTransmission();

        $dataTransmission->setDataSource($compareResult->getDataSource());

        switch ($compareResult->getAction()) {
            case "CREATE":
                $dataTransmission
                    ->setChangeSiteCreatePayload($compareResult->getListSyncedFieldsWillBeUpdated());

                break;
            case "UPDATE":
                /** @var SiteData $dataSynced */
                $dataSynced = $compareResult
                    ->getDataSynced();

                $arExistSiteData = $dataSynced->getArUserFullData();

                $dataTransmission
                    ->setChangeSiteUpdatePayload(
                        [
                            "code" => "ID",
                            "value" => $arExistSiteData['ID']
                        ],
                        $compareResult->getListSyncedFieldsWillBeUpdated(),
                    );

                break;
            default:
        }

        return $dataTransmission;
    }
}