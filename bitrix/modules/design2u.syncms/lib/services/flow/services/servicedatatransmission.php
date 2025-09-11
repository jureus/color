<?php

namespace Design2u\Syncms\Services\Flow\Services;

use Design2u\Syncms\Services\Flow\Interfaces\TransmissionDataInterface;

class ServiceDataTransmission implements TransmissionDataInterface
{
    private array $changeEntityService = [];

    public function setChangeSiteCreatePayload(array $arFields, string $idOperation = "", string $entity = "iblockelement"): string
    {
        $uniqID = uniqid();

        $this->changeEntityService['SITE'][$uniqID] = [
            "primaryKey" => $idOperation,
            "entity" => $entity,
            "action" => 'CREATE',
            "fields" => $arFields
        ];

        return $uniqID;
    }

    public function getChangeEntityService(): array
    {
        return $this->changeEntityService;
    }

    public function setChangeSiteUpdatePayload(array $arFields, string $idOperation = "", string $entity = "iblockelement"): string
    {
        $uniqID = uniqid();

        $this->changeEntityService['SITE'][$uniqID] = [
            "primaryKey" => $idOperation,
            "entity" => $entity,
            "action" => 'UPDATE',
            "fields" => $arFields
        ];

        return $uniqID;
    }
}