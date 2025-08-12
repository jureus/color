<?php

namespace Aspro\Premier\Popover;

use Aspro\Premier\Functions\ExtensionsMobile;

class Dropdown extends Base
{
    public function __construct(string $html = '')
    {
        parent::__construct(
            [
                'trigger' => 'click',
                'placement' => ['bottom', 'right'],
                'offset' => '-100%, 4px',
                'sticky' => false,
                'hideOnChanged' => false,
                'zIndex' => 3,
            ],
            function () use ($html) {
                echo $html;
            }
        );
    }

    public static function initExtensions()
    {
        parent::initExtensions();

        ExtensionsMobile::init(['popover.dropdown']);
    }

    protected static function getContentClass(): string
    {
        return 'xpopover-content--top-offset';
    }

    protected static function getContainerClass(): string
    {
        return 'xpopover--no-block-gutters-from-381 xpopover--dropdown';
    }
}
