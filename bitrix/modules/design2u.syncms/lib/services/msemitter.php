<?php

namespace Design2u\Syncms\Services;

use Bitrix\Main\Security\Random;
use Design2u\Syncms\MS\Endpoints\Product;

class MSEmitter
{
    private $pathTmpImageDir;

    public function __construct($pathTmpImageDir)
    {
        $this->pathTmpImageDir = $pathTmpImageDir;
    }

    public function downloadAndGetImage($hrefDownloadFile, $fileName = false)
    {
        $product = Product::createByDefaultConnection();
        
        if ($fileName) {
            $nameImage = $fileName;
        } else {
            $nameImage = Random::getString(10, true);
        }

        $downloadResult = $product->downloadFile(
            $hrefDownloadFile,
            $this->pathTmpImageDir,
            $nameImage
        );
        
        if ($downloadResult) {
            $arFile = \CFile::MakeFileArray($downloadResult);

            return $arFile;
        }

        return false;
    }
}