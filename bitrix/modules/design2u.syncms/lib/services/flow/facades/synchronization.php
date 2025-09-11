<?php

namespace Design2u\Syncms\Services\Flow\Facades;

use Bitrix\Main\Localization\Loc;
use Design2u\Syncms\Logger\Logger;
use Design2u\Syncms\Services\Flow\Counterparty\CounterpartyComparator;
use Design2u\Syncms\Services\Flow\Counterparty\CounterpartyDataTransformer;
use Design2u\Syncms\Services\Flow\Counterparty\CounterpartyLoader;
use Design2u\Syncms\Services\Flow\Counterparty\CounterpartyLoaderResult;
use Design2u\Syncms\Services\Flow\Counterparty\Settings;
use Design2u\Syncms\Services\Flow\ETL;
use Design2u\Syncms\Services\Flow\Counterparty\SiteExtractor as CounterpartySiteExtractor;
use Design2u\Syncms\Services\Flow\Counterparty\MSExtractor as CounterpartyMSExtractor;
/*use Design2u\Syncms\Services\Flow\Interfaces\ExtractorInterface;*/
use Design2u\Syncms\Services\Flow\ProductFolders\Comparator as ComparatorProductFolder;
use Design2u\Syncms\Services\Flow\ProductFolders\MSExtractor as MSExtractorProductFolder;
use Design2u\Syncms\Services\Flow\ProductFolders\Settings as ProductFoldersSettings;
use Design2u\Syncms\Services\Flow\ProductFolders\SiteExtractor as SiteExtractorProductFolder;
use Design2u\Syncms\Services\Flow\ProductFolders\ToSiteLoader as ProductFolderSiteLoader;
use Design2u\Syncms\Services\Flow\ProductFolders\Transformer as ProductFolderTransformer;
/*use Design2u\Syncms\Services\Flow\Products\Comparator as ProductComparator;
use Design2u\Syncms\Services\Flow\Products\FilterMSExtractor;
use Design2u\Syncms\Services\Flow\Products\MSExtractor as ProductMSExtractor;
use Design2u\Syncms\Services\Flow\Products\Settings as ProductSettings;
use Design2u\Syncms\Services\Flow\Products\SiteExtractor as ProductSiteExtractor;
use Design2u\Syncms\Services\Flow\Products\Transformer as ProductTransformer;*/
use Design2u\Syncms\Services\Flow\Services\MSExtractor as MSServiceExtractor;
use Design2u\Syncms\Services\Flow\Services\ServicesComparator;
use Design2u\Syncms\Services\Flow\Services\ServiceTransformer;
use Design2u\Syncms\Services\Flow\Services\Settings as ServiceSettings;
use Design2u\Syncms\Services\Flow\Services\SiteExtractor as SiteServiceExtractor;
use Design2u\Syncms\Services\Flow\Services\ToSiteServiceLoader;
use Design2u\Syncms\Services\Flow\Stores\MSExtractor as StoresMSExtractor;
use Design2u\Syncms\Services\Flow\Stores\Settings as StoresSettings;
use Design2u\Syncms\Services\Flow\Stores\SiteExtractor as StoresSiteExtractor;
use Design2u\Syncms\Services\Flow\Stores\StoresComparator;
use Design2u\Syncms\Services\Flow\Stores\StoresTransformer;
use Design2u\Syncms\Services\Flow\Stores\ToSiteLoader;

class Synchronization
{
    public static Logger $logger;

    public static function setLogger(Logger $logger): void
    {
        self::$logger = $logger;
    }

    public static function counterpartyToSite(mixed $sourceData, string $dataType): CounterpartyLoaderResult
    {
        $etl = new ETL(self::$logger);

        $msExtractor = new CounterpartyMSExtractor();

        switch ($dataType) {
            case "href";
                /*$msExtractor
                    ->setMSHref($sourceData);*/
                break;
            case "msCounterparty":
                $msExtractor
                    ->setRawDataMS($sourceData);
                break;
            case "listHref":
                break;
            default:
        }

        /** @var CounterpartyLoaderResult $synchResult */
        $synchResult = $etl
            ->setSettings(new Settings())
            ->extractFrom($msExtractor)
            ->extractTo(new CounterpartySiteExtractor())
            ->compare(new CounterpartyComparator("SITE"))
            ->transform(new CounterpartyDataTransformer())
            ->load(new CounterpartyLoader("SITE"));

        return $synchResult;
    }

    private static function counterpartyToMS($idUser, $idOrder = 0): CounterpartyLoaderResult
    {
        self::$logger->infoDetail(Loc::getMessage('APX_BEGIN_LOAD_COUNTERPARTY'));
        $etl = new ETL(self::$logger);

        $siteExtractor = (new CounterpartySiteExtractor())
            ->setIDUser($idUser);

        if ($idOrder) {
            $siteExtractor->setIDOrder($idOrder);
        }

        /** @var CounterpartyLoaderResult $resultAdd */
        $resultAdd = $etl
            ->setSettings(new Settings())
            ->extractFrom($siteExtractor)
            ->extractTo(new CounterpartyMSExtractor())
            ->compare(new CounterpartyComparator('MS'))
            ->transform(new CounterpartyDataTransformer())
            ->load(new CounterpartyLoader("MS"));

        return $resultAdd;
    }

    public static function counterpartyToMSByOnlyUserID($idUser): CounterpartyLoaderResult
    {
        self::$logger->info(Loc::getMessage('APX_BEGIN_LOAD_COUNTERPARTY'));
        $synchResult = self::counterpartyToMS($idUser);
        self::$logger->info(Loc::getMessage("APX_END_LOAD_COUNTERPARTY"));

        return $synchResult;
    }

    public static function counterpartyToMSByOrder($idUser, $idOrder = 0): CounterpartyLoaderResult
    {
        self::$logger->info(Loc::getMessage('APX_BEGIN_LOAD_COUNTERPARTY'));
        $synchResult = self::counterpartyToMS($idUser, $idOrder);
        self::$logger->info(Loc::getMessage("APX_END_LOAD_COUNTERPARTY"));

        return $synchResult;
    }

    public static function storesToSite()
    {
        $etl = new ETL(self::$logger);

        return $etl
            ->setSettings(new StoresSettings())
            ->extractFrom(new StoresMSExtractor())
            ->extractTo(new StoresSiteExtractor())
            ->compare(new StoresComparator())
            ->transform((new StoresTransformer())->setDirection('toSite'))
            ->load(new ToSiteLoader())
            ->getResult();
    }

    public static function syncActionProductFoldersByMSSections()
    {
        $etl = new ETL(self::$logger);

        return $etl
            ->setSettings(new ProductFoldersSettings())
            ->extractFrom(new MSExtractorProductFolder())
            ->extractTo(new SiteExtractorProductFolder())
            ->compare(new ComparatorProductFolder())
            ->transform(new ProductFolderTransformer())
            ->load(new ProductFolderSiteLoader())
            ->getResult();
    }

    public static function serviceToSiteByHref(string $href)
    {
        $etl = new ETL(self::$logger);

        return $etl
            ->setSettings(new ServiceSettings())
            ->extractFrom((new MSServiceExtractor())->setHrefService($href))
            ->extractTo(new SiteServiceExtractor())
            ->compare(new ServicesComparator("SITE"))
            ->transform(new ServiceTransformer())
            ->load(new ToSiteServiceLoader())
            ->getResult();
    }

    public static function serviceToSiteByExtCodes(array $listExtCodes)
    {
        $etl = new ETL(self::$logger);

        return $etl
            ->setSettings(new ServiceSettings())
            ->extractFrom((new MSServiceExtractor())->setListExternalCodes($listExtCodes))
            ->extractTo(new SiteServiceExtractor())
            ->compare(new ServicesComparator("SITE"))
            ->transform(new ServiceTransformer())
            ->load(new ToSiteServiceLoader())
            ->getResult();
    }

    /*public static function orderToMS($idOrder, $pathToRoot = false)
    {
        $etl = new ETL(self::$logger);

        /** @var OrdersETLResult $resultAdd */
        /*return $etl
            ->setSettings(new OrdersSettings())
            ->extractFrom((new SiteExtractor())->setOrderID($idOrder))
            ->extractTo(new MSExtractor())
            ->compare(new OrderComparator('MS'))
            ->transform(new OrdersTransformer())
            ->load(new ToMSLoader());
    }*/

    /*public static function syncProductFolderToSiteByMSHref($msFolderHref)
    {
        $etl = new ETL(self::$logger);

        return $etl
            ->setSettings(new ProductFoldersSettings())
            ->extractFrom((new MSExtractorProductFolder())->setMSHrefProductFolder($msFolderHref))
            ->extractTo(new SiteExtractorProductFolder())
            ->compare(new ComparatorProductFolder())
            ->transform(new ProductFolderTransformer())
            ->load(new ProductFolderSiteLoader())
            ->getResult();
    }*/

    /*public static function productToSiteByExtCodes(array $listExtCodes = [])
    {
        $msFilter = new FilterMSExtractor();

        return self::productToSite(
            (new ProductMSExtractor())->setFilter($msFilter)
        );
    }*/

    //public static function productToSiteByHrefs(array $listHrefs = [])
    //{
        //$msFilter = new FilterMSExtractor();

        /*return self::productToSite(
            (new ProductMSExtractor())->setFilter($msFilter)
        );*/
    //}

   /* public static function productToSiteStepByStep()
    {*/
        //$msFilter = new FilterMSExtractor();

        /*return self::productToSite(
            (new ProductMSExtractor())->setFilter($msFilter)
        );*/
    //}

    /*public static function productToSite(ExtractorInterface $msExtractor)
    {
        $etl = new ETL(self::$logger);

        $msExtractor = new ProductMSExtractor();

        return $etl
            ->setSettings(new ProductSettings())
            ->extractFrom($msExtractor);*/
            /*->extractTo(new ProductSiteExtractor())
            ->compare(new ProductComparator())
            ->transform(new ProductTransformer())
            ->load(new \Design2u\Syncms\Services\Flow\Products\ToSiteLoader());*/

//        return $synchResult;
    //}
}