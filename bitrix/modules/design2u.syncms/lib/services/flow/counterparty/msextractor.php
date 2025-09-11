<?php

namespace Design2u\Syncms\Services\Flow\Counterparty;

use _PHPStan_4c4f22f13\Nette\Neon\Exception;
use Bitrix\Main\Localization\Loc;
use Design2u\Syncms\MS\Endpoints\Counterparty;
use Design2u\Syncms\Services\Collection;
use Design2u\Syncms\Services\Flow\Interfaces\DataSourceInterface;
use Design2u\Syncms\Services\Flow\Interfaces\ExtractorInterface;
use Design2u\Syncms\Services\Flow\Traits\HasLogger;
use Design2u\Syncms\Services\Flow\Traits\HasSettings;

class MSExtractor implements ExtractorInterface
{
    use HasLogger, HasSettings;

    private DataSourceInterface $dataSource;
    private string $hrefLinkCounterparty;
    private array $msCounterparty = [];

    public function formatMSResponseCounterparty($msCounterparty)
    {
        if (empty($msCounterparty)) {
            return [];
        }

        $listFields = [
            'name',
            'id',
            'externalCode',
            'attributes',
            'email',
            'phone',
            'inn',
            'ogrn',
            'okpo',
            'kpp',
            'legalTitle',
            'legalAddress',
            'tags',
            'companyType',
            'legalFirstName',
            'legalLastName',
            'legalAddress'
        ];

        $formatResponse = [];

        foreach ($msCounterparty as $codeField => $valueField) {
            if (in_array($codeField, $listFields)) {
                $formatResponse[$codeField] = $valueField;
            }
        }

        return $formatResponse;
    }

    public function getExtractData(): DataSourceInterface
    {
        $this->getLogger()->infoDetail(Loc::getMessage("APX_BEGIN_MS_EXTRACT_DATA"));
        $responseMSData = new MSData();

        if (!empty($this->msCounterparty)) {
            $formatMSData = $this->formatMSResponseCounterparty($this->msCounterparty);
            $responseMSData->setMSData($formatMSData);
            $responseMSData->setRawMSData($this->msCounterparty);

            return $responseMSData;
        }

        /** @var SiteData $dataSource */
        $dataSource = $this->dataSource;

        /** @var Settings $settings */
        $settings = $this->getSettings();

        $arUserInfo = $dataSource->getArUserFullData();
        $externalCode = $arUserInfo['XML_ID'];
        $msCounterpartyConnect = Counterparty::createByDefaultConnection();


        if ($externalCode) {
            $this->getLogger()->infoDetail(Loc::getMessage("APX_BEGIN_FIND_COUNTERPARTY_BY_EXTERNAL_CODE", ["#EXTERNAL_CODE#" => $externalCode]));
            $targetCounterparty = Collection::collect($msCounterpartyConnect
                ->setFilter([
                    "externalCode" => $externalCode
                ])
                ->jsonGet()
                ->getResponseField('rows'))->first();

            $formatMSData = $this->formatMSResponseCounterparty($targetCounterparty);

            if (!empty($formatMSData)) {
                $this->getLogger()->infoDetail(Loc::getMessage("APX_FINDED_COUNTERPARTY_RESULT", ["#ID#" => $formatMSData['id']]));
                $responseMSData->setMSData($formatMSData);
                $responseMSData->setRawMSData($targetCounterparty);

                return $responseMSData;
            } else {
                $this->getLogger()->infoDetail(Loc::getMessage("APX_DONT_FINDED_COUNTERPARTY"));
            }
        } else {
            $this->getLogger()->infoDetail(Loc::getMessage("APX_EMPTY_EXTERNAL_CODE"));
        }

        $synchField = $settings->getFieldSynchCounterparty();
        $userEmail = $arUserInfo['EMAIL'];

        if ($synchField == 'email' || $synchField == 'phone') {
            switch ($synchField) {
                case "email":
                    if (empty($userEmail)) {
                        $this->getLogger()->infoDetail(Loc::getMessage("APX_DONT_FINDED_COUNTERPARTY"));

                        return $responseMSData;
                    }
                    $this->getLogger()->infoDetail(Loc::getMessage("APX_BEGIN_FIND_COUNTERPARTY_BY_EMAIL", ["#EMAIL#" => $userEmail]));
                    $msCounterpartyConnect
                        ->setFilter(
                            ["email" => $userEmail],
                            false,
                            true
                        );

                    break;
                case "phone":
                    if (empty($arUserInfo["PERSONAL_PHONE"])) {
                        $this->getLogger()->infoDetail(Loc::getMessage("APX_DONT_FINDED_COUNTERPARTY"));

                        return $responseMSData;
                    }
                    $this->getLogger()->infoDetail(Loc::getMessage("APX_BEGIN_FIND_COUNTERPARTY_BY_USER_PHONE", ["#PHONE#" => $arUserInfo["PERSONAL_PHONE"]]));
                    $msCounterpartyConnect
                        ->dropFilter()
                        ->setSearch($arUserInfo["PERSONAL_PHONE"]);

                    break;
            }

            $targetCounterparty = Collection::collect($msCounterpartyConnect
                ->jsonGet()
                ->getResponseField('rows'))->first();

            $formatMSData = $this->formatMSResponseCounterparty($targetCounterparty);

            if (!empty($formatMSData)) {
                $this->getLogger()->infoDetail(Loc::getMessage("APX_FINDED_COUNTERPARTY_RESULT", ["#ID#" => $formatMSData['id']]));
                $responseMSData->setMSData($formatMSData);
                $responseMSData->setRawMSData($targetCounterparty);
            } else {
                $this->getLogger()->infoDetail(Loc::getMessage("APX_DONT_FINDED_COUNTERPARTY"));
            }
        }

        return $responseMSData;
    }

    public function setSourceData(DataSourceInterface $dataSource): ExtractorInterface
    {
        $this->dataSource = $dataSource;

        return $this;
    }

    public function setMSHref(string $msHref): self
    {
        $this->hrefLinkCounterparty = $msHref;

        return $this;
    }

    public function setRawDataMS(array $sourceData): self
    {
        $this->msCounterparty = $sourceData;

        return $this;
    }
}