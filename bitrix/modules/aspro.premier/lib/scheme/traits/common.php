<?php

namespace Aspro\Premier\Scheme\Traits;

trait Common
{
    protected function getScheme(): string
    {
        return \CMain::IsHTTPS() ? 'https://' : 'http://';
    }

    protected function getSiteURL(): string
    {
        return $this->getScheme().$_SERVER['HTTP_HOST'];
    }
}
