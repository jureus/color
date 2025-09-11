<?php

namespace Design2u\Syncms\MS;

trait EntityBehavior
{
    public static function createPersonalLinkByID(string $idEntity): string
    {
        return static::BASE_PART_URL . static::ENDPOINT_PART_URL . "/" . $idEntity;
    }

    public static function createPersonalLinkByIDWithSubEntity($idEntity, $idSubEntity): string
    {
        return static::BASE_PART_URL . static::ENDPOINT_PART_URL . "/" . $idEntity . '/' . $idSubEntity;
    }

    public static function extractUUIDFromHref($href, $isDropQuery = false)
    {
        if ($isDropQuery) {
            $arPath = parse_url($href);
            $href = $arPath['path'];
        }

        $arMatch = [];
        if (preg_match(self::PATTERN_PERSONAL_LINK, $href, $arMatch)) {
            return $arMatch[1];
        }

        return '';
    }

    public static function createMetaArrayByID(string $idEntity, array $exceptions = []): array
    {
        $arMeta = [
            'href' => self::createPersonalLinkByID($idEntity),
            'metadataHref' => static::BASE_PART_URL . static::ENDPOINT_PART_URL . '/metadata',
            'type' => static::CODE_ENTITY,
            'mediaType' => 'application/json'
        ];

        if (!empty($exceptions)) {
            foreach ($exceptions as $exceptionKey) {
                unset($arMeta[$exceptionKey]);
            }
        }

        return $arMeta;
    }

    public function getHashTableFromRows($keyForKey, $keyForValue): array
    {
        $rows = $this->getResponseField('rows');

        $arResult = [];
        if (!empty($rows)) {
            foreach ($rows as $row) {
                $arResult[$row[$keyForKey]] = $row[$keyForValue];
            }
        }

        return $arResult;
    }

    public function getAllEntities(int $sleepTime = 0): array
    {
        $listAllEntities = [];

        do {
            if (isset($arMetaResponse['nextHref'])) {
                $this->send("GET", $arMetaResponse['nextHref'], false);
                $msResponse = $this;
            } else {
                $msResponse = $this->jsonGet();
            }

            $arMetaResponse = $msResponse->getResponseField("meta");
            $listRowsResponse = $msResponse->getResponseField("rows");
            $listAllEntities = array_merge($listAllEntities, $listRowsResponse);

            if (!empty($sleepTime)) {
                usleep($sleepTime);
            }

        } while (isset($arMetaResponse['nextHref']));

        return $listAllEntities;
    }

    public function getAllEntitiesByFilter(array $arFilter, $stepItems, int $sleepTime = 0): array
    {
        return $this
            ->setLimit($stepItems)
            ->setFilter($arFilter)
            ->getAllEntities($sleepTime);
    }
}