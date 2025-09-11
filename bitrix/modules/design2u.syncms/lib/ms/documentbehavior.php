<?php

namespace Design2u\Syncms\MS;

trait DocumentBehavior
{
    public function getMetadata(): HttpClient
    {
        return $this->setPersonalPartHref('metadata')->jsonGet();
    }

    public static function createStateMetadataByID($idState, array $exceptions = []): array
    {
        $arMeta = [
            "href" => static::BASE_PART_URL . static::ENDPOINT_PART_URL . "/metadata/states/" . $idState,
            "metadataHref" => static::BASE_PART_URL . static::ENDPOINT_PART_URL . "/metadata",
            "type" => "state",
        ];

        if (!empty($exceptions)) {
            foreach ($exceptions as $exceptionKey) {
                unset($arMeta[$exceptionKey]);
            }
        }

        return $arMeta;
    }

}