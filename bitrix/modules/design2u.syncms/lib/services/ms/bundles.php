<?php

namespace Design2u\Syncms\Services\MS;

use Design2u\Syncms\Helper;
use Design2u\Syncms\MS\Endpoints\Bundle;
use Design2u\Syncms\Services\Collection;

class Bundles
{
    private Bundle $msClient;

    public function __construct()
    {
        $this->msClient = Bundle::createByDefaultConnection();
    }

    public function getComponentItemsByBundleIDs(array $listIDs, array $listCodeEntities): array
    {
        $rowsBundles = $this->msClient
            ->setFilter([
                'id' => $listIDs
            ])
            ->setLimit(count($listIDs))
            ->setExpand('components')
            ->jsonGet()
            ->getResponseField('rows');

        $arIDsProductsToAssortmentFilter = [];
        if (!empty($rowsBundles)) {
            foreach ($rowsBundles as $arMSBundle) {
                if (!empty($arMSBundle['components']['rows'])) {
                    $listIDsItemsBundle = Collection::collect($arMSBundle['components']['rows'])->filter(function ($msComponent) use ($listCodeEntities) {
                        return in_array($msComponent['assortment']['meta']['type'], $listCodeEntities);
                    })->map(function ($msComponent) {
                        return Helper::extractIDFromPersonalHref($msComponent['assortment']['meta']['href']);
                    })->values()->toArray();

                    if (!empty($listIDsItemsBundle)) {
                        $arIDsProductsToAssortmentFilter = array_merge($arIDsProductsToAssortmentFilter, $listIDsItemsBundle);
                    }
                }
            }
        }

        return array_unique($arIDsProductsToAssortmentFilter);
    }
}