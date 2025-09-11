<?php

namespace Design2u\Syncms\Tests;

use Bitrix\Catalog\CatalogIblockTable,
    Bitrix\Main\Localization\Loc,
    Bitrix\Main\Config\Option,
    Design2u\Syncms\Helper;
use Bitrix\Main\Loader;

class TestCatalogLinks extends AbstractTestObserver implements Tester, \SplObserver
{
    const CODE_TEST = 'catalogLinks';

    private $textResponse = '';

    public function executeTest()
    {
        $idCatalog = Option::get(Helper::MODULE_ID, "aprixit_sync_id_iblock_prod", 0);

        if (Loader::includeModule('catalog')) {
            $db = CatalogIblockTable::getList([
                'select' => [
                    "IBLOCK_ID",
                    "PRODUCT_IBLOCK_ID",
                    "SKU_PROPERTY_ID"
                ],
                'filter' => [
                    'PRODUCT_IBLOCK_ID' => $idCatalog
                ]
            ]);
            $arBinds = [];
            while ($rs = $db->fetch()) {
                $arBinds[] = $rs;
            }

            if (count($arBinds) > 1) {
                $this->textResponse = Loc::getMessage('ERROR_TEST_CATALOG_LINKS');
                return $this->errorAction();
            }
        } else {
            $this->textResponse = Loc::getMessage('ERROR_INCLUDE_MODULE_CATALOG');
            return $this->errorAction();
        }

        return $this->successAction();
    }

    public function successAction()
    {
        return $this->sendResult(
            'success',
            Loc::getMessage('SUCCESS_TEST_CATALOG_LINKS')
        );
    }

    public function errorAction()
    {
        $errorText = $this->textResponse ?? Loc::getMessage('ERROR_TEST_CATALOG_LINKS');

        return $this->sendResult('error', $errorText);
    }

    public function warningAction()
    {
        $warningText = $this->textResponse ?? 'warning';

        return $this->sendResult(
            'warning', $warningText
        );
    }

    public function getTitleTest()
    {
        return Loc::getMessage('TEST_TITLE');
    }

    public function getMoreInfoTest()
    {
        return Loc::getMessage('DESCRIPTION');
    }
}