<?php

namespace Design2u\Syncms\Logger;

class SectionLogger extends Logger
{
    const CODE_ENTITY = 'sections';

    public function __construct($rootDir, $isWriteToDetailLog = false)
    {
        $logFormatter = new Formatter();
        parent::__construct($logFormatter, $rootDir, self::CODE_ENTITY, $isWriteToDetailLog);
    }
}