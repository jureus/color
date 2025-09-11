<?php

namespace Design2u\Syncms\Services\Flow\Traits;

trait HasDirection
{
    protected $direction;

    public function setDirection(string $direction): self
    {
        $this->direction = $direction;

        return $this;
    }
}