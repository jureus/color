<?php

namespace Design2u\Syncms\MS;

use Design2u\Syncms\Services\Collection;

trait AttributesBehavior
{
    public static function createPersonalLinkAttributeByID($idAttribute): string
    {
        return static::BASE_PART_URL . static::ENDPOINT_PART_URL . '/metadata/attributes/' . $idAttribute;
    }

    public static function createAttributeMetadataByID($idAttribute, array $exceptions = []): array
    {
        $arMeta = [
            'href' => self::createPersonalLinkAttributeByID($idAttribute),
            'type' => 'attributemetadata',
            'mediaType' => 'application/json'
        ];

        if (!empty($exceptions)) {
            foreach ($exceptions as $exceptionKey) {
                unset($arMeta[$exceptionKey]);
            }
        }

        return $arMeta;
    }

    public function getAttributes()
    {
        return $this->setPersonalPartHref('metadata/attributes')->jsonGet();
    }

    public function getFormatAttributesByType(array $arTypes = []): array
    {
        $rawListAttributes = $this
            ->setPersonalPartHref('metadata/attributes')
            ->jsonGet()
            ->getResponseField('rows');

        if (!empty($arTypes)) {
            return Collection::collect($rawListAttributes)
                ->filter(fn ($arAttribute) => in_array($arAttribute['type'], $arTypes))
                ->values()
                ->toArray();
        }

        return $rawListAttributes;
    }
}