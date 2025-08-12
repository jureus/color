<?php

namespace Aspro\Premier\Mobile\Traits;

use Aspro\Premier\Functions\Extensions;
use Aspro\Premier\Functions\ExtensionsMobile;

trait UIKit
{
    public static function initExtensions()
    {
        if (\CSite::InDir(SITE_DIR.'info/more/elements/')) {
            Extensions::init(['tabs']);
            ExtensionsMobile::init(['accordion']);
        }
    }
}
