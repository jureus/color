<?php

namespace Design2u\Syncms\Services\WebhookHandlers;

interface EntityHandler
{
    public function handle();
    public function createHandler(): bool;
    public function updateHandler(): bool;
    public function deleteHandler(): bool;
}