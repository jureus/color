<?php

namespace Design2u\Syncms\Logger;

class ProductLogger extends Logger
{
    const CODE_ENTITY = 'products';

    public function __construct($rootDir, $isWriteToDetailLog = false)
    {
        $logFormatter = new Formatter();
        parent::__construct($logFormatter, $rootDir, self::CODE_ENTITY, $isWriteToDetailLog);
    }
}