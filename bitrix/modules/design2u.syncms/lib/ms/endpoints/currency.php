<?php

namespace Design2u\Syncms\MS\Endpoints;

use Design2u\Syncms\MS\EntityBehavior;
use Design2u\Syncms\MS\HttpClient;
use Design2u\Syncms\MS\RepeatRequest;

class Currency extends HttpClient
{
    use RepeatRequest, EntityBehavior;

    const CODE_ENTITY = 'currency';
    const ENDPOINT_PART_URL = "/entity/currency";

    public function getActiveCurrencies(): Currency
    {
        return $this
            ->setFilter([
                'archived' => ['false'],
            ])
            ->jsonGet();
    }

    public function getHashTableCurrenciesByIsoCodes(): array
    {
        return $this
            ->getActiveCurrencies()
            ->getHashTableFromRows(
                'isoCode',
                'id'
            );
    }

    public function getHashTableCurrenciesByIDs(): array
    {
        return $this
            ->getActiveCurrencies()
            ->getHashTableFromRows(
                'id',
                'isoCode'
            );
    }
}