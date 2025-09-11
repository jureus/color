<?php

namespace Design2u\Syncms\Services\MS;

use Design2u\Syncms\Helper;
use Design2u\Syncms\MS\Endpoints\ProductFolder;

class ProductFolders
{
    public static function getListSectionsForSettings(): array
    {
        $listAllMSFolders = ProductFolder::createByDefaultConnection()
            ->setLimit(1000)
            ->getAllEntities();

        $arResult = [];

        foreach ($listAllMSFolders as $folder) {
            $ref_id = !empty($folder['pathName']) ? $folder['pathName'] . '/' . $folder['name'] : $folder['name'];
            $arResult['REFERENCE'][] = Helper::checkAndCorrectEncoding($ref_id);
            $arResult['REFERENCE_ID'][] = Helper::checkAndCorrectEncoding($ref_id);
        }

        return $arResult;
    }
}