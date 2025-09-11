<?php

declare(strict_types=1);

namespace Design2u\Syncms\Services\Json\StreamParser\Exception;

class SyntaxErrorException extends JsonMachineException
{
    public function __construct(string $message, int $position)
    {
        parent::__construct($message." At position $position.");
    }
}
