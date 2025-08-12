<?php

namespace Aspro\Premier\Popover;

use Aspro\Premier\Product\Prices;

class PricesTable extends Base
{
    public static function initExtensions()
    {
        parent::initExtensions();
    }

    public function __construct(Prices $prices)
    {
        $position = $prices->options['POPOVER_POSITION'] ?? 'bottom';
        $offset = [0, '5px'];
        if ($position === 'top') {
            $offset = [0, '-5px'];
        }

        return parent::__construct(
            [
                'trigger' => 'click',
                'placement' => [$position],
                'offset' => $offset,
                'sticky' => $prices->options['STICKY'] ?? false,
                'hideOnChanged' => false,
            ],
            function () use ($prices) {
                $prices->showPopup();
            }
        );
    }
}
