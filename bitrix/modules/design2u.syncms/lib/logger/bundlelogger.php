<?php

namespace Design2u\Syncms\Logger;

class BundleLogger extends Logger
{
    const CODE_ENTITY = 'bundles';

    public function __construct($rootDir, $isWriteToDetailLog = false)
    {
        $logFormatter = new Formatter();
        parent::__construct($logFormatter, $rootDir, self::CODE_ENTITY, $isWriteToDetailLog);
    }
}