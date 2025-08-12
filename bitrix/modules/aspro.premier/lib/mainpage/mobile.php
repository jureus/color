<?php

namespace Aspro\Premier\Mainpage;

use CPremier as Solution;

class Mobile extends Base
{
    const BLOCK_PREFIX = 'MOBILE_';

    protected function __construct()
    {
        parent::__construct();
    }

    protected function getIndexOptions(): array
    {
        return Solution::$arParametrsList['MOBILE']['OPTIONS']['SHOW_MOBILE_INDEX_TYPE']['DEPENDENT_PARAMS']['MOBILE_INDEX_TYPE'];
    }

    public function getThemeIndexOptions(): array
    {
        $this->checkThemeOptions();

        return $GLOBALS['arTheme']['SHOW_MOBILE_INDEX_TYPE']['DEPENDENT_PARAMS']['MOBILE_INDEX_TYPE']['SUB_PARAMS'][$this->getIndexType()];
    }

    protected function getBaseFilePath(): string
    {
        return str_replace('//', '/', $_SERVER['DOCUMENT_ROOT'].'/'.SITE_DIR.'indexblocksmobile');
    }
}
