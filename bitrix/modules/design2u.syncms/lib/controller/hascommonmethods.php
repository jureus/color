<?php

namespace Design2u\Syncms\Controller;

use Design2u\Syncms\Helper;
use Design2u\Syncms\MS\Endpoints\Organization;
use Design2u\Syncms\MS\Endpoints\PriceType as PriceTypeMSClient;
use Design2u\Syncms\MS\Endpoints\Store;
use Design2u\Syncms\Services\Collection;
use Design2u\Syncms\Site\Catalog;

trait HasCommonMethods
{
    public function getFormatMSOrganization(): array
    {
        $msOrganizations = Organization::createByDefaultConnection()
            ->jsonGet()
            ->getResponseField("rows");

        if (!empty($msOrganizations)) {
            return Collection::collect($msOrganizations)
                ->map(fn ($arMsOrganization) => [
                    "code" => $arMsOrganization["id"],
                    "value" => Helper::checkAndCorrectEncoding($arMsOrganization["name"])
                ])
                ->toArray();
        }

        return [];
    }

    public function getFormatMSStores(): array
    {
        $msStores = Store::createByDefaultConnection()
            ->jsonGet()
            ->getResponseField("rows");

        if (!empty($msStores)) {
            return Collection::collect($msStores)
                ->map(fn ($arMSStore) => [
                    "code" => $arMSStore["id"],
                    "value" => Helper::checkAndCorrectEncoding($arMSStore["name"])
                ])
                ->toArray();
        }

        return [];
    }

    public function getFormatSitePrices(): array
    {
        $arPrices = (new Catalog())->getListAllGroupPriceByLangID(LANGUAGE_ID);

        if (!empty($arPrices)) {
            return Collection::collect($arPrices)
                ->map(fn ($arPrice) => [
                    "code" => $arPrice["ID"],
                    "value" => "[" . $arPrice['NAME'] . "] ". $arPrice["LANG_NAME"]
                ])
                ->toArray();
        }

        return [];
    }

    public function getFormatMSPrices(): array
    {
        $rawListPrices = PriceTypeMSClient::createByDefaultConnection()
            ->jsonGet()
            ->getResponse();

        if (!empty($rawListPrices)) {
            return Collection::collect($rawListPrices)
                ->map(fn ($arMSPrice) => [
                    "code" => $arMSPrice["id"],
                    "value" => $arMSPrice["name"]
                ])
                ->toArray();
        }

        return [];
    }
}