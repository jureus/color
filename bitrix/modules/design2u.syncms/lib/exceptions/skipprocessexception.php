<?php

namespace Design2u\Syncms\Exceptions;

class SkipProcessException extends \Exception
{
    private string $reason = "";

    public function setReason(string $reason): self
    {
        $this->reason = $reason;

        return $this;
    }

    public function getReason(): string
    {
        return $this->reason;
    }
}