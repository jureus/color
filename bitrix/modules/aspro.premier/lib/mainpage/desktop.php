<?php

namespace Aspro\Premier\Mainpage;

use CPremier as Solution;

class Desktop extends Base
{
    const BLOCK_PREFIX = '';

    protected function __construct()
    {
        parent::__construct();
    }

    protected function getIndexOptions(): array
    {
        return Solution::$arParametrsList['INDEX_PAGE']['OPTIONS']['INDEX_TYPE'];
    }

    public function getThemeIndexOptions(): array
    {
        $this->checkThemeOptions();

        return $GLOBALS['arTheme']['INDEX_TYPE']['SUB_PARAMS'][$this->getIndexType()];
    }

    protected function getBaseFilePath(): string
    {
        return str_replace('//', '/', $_SERVER['DOCUMENT_ROOT'].'/'.SITE_DIR.'indexblocks');
    }
}
