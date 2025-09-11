<?php

namespace Design2u\Syncms\MS;

trait HasMetadata
{
    public function getAllMetadata(): HttpClient
    {
        return $this->setPersonalPartHref('metadata')->jsonGet();
    }
}