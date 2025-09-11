<?php

declare(strict_types=1);

namespace Design2u\Syncms\Services\Json\StreamParser;

interface PositionAware
{
    /**
     * Returns a number of processed bytes from the beginning.
     *
     * @return int
     */
    public function getPosition();
}
