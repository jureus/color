<?php

namespace Design2u\Syncms\Services\Flow\ProductFolders;

use Design2u\Syncms\Services\Flow\Interfaces\ETLResultInterface;

class LoaderResult implements ETLResultInterface
{
    public function getResult()
    {
        return "SUCCESS";
    }
}