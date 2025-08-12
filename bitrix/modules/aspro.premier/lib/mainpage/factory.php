<?php

namespace Aspro\Premier\Mainpage;

use CPremier as Solution;

class Factory
{
    public static function create()
    {
        if (Solution::isMobileTemplate() && Solution::getFrontParametrValue('SHOW_MOBILE_INDEX_TYPE') === 'Y') {
            return Mobile::getInstance();
        }

        return Desktop::getInstance();
    }
}
