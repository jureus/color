<?php

namespace Design2u\Syncms\Logger;

class SettingLogger extends Logger
{
    const CODE_ENTITY = 'settings';

    public function __construct($rootDir, $isWriteToDetailLog = false)
    {
        $logFormatter = new Formatter();
        parent::__construct($logFormatter, $rootDir, self::CODE_ENTITY, $isWriteToDetailLog);
    }
}