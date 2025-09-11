<?php

namespace Design2u\Syncms\Logger;

use Bitrix\Main\Type\DateTime;

class LogManager
{
    const LIST_ALL_LOGS_ENTITIES = [
        'bundles',
        'discounts',
        'images',
        'orders',
        'products',
        'quantity',
        'sections',
        'variants'
    ];

    private $rootDir;
    private $filter = [
        'isSimple' => true,
        'isDetail' => true
    ];

    public function __construct($rootDir)
    {
        $this->rootDir = $rootDir;
    }

    public function setEntityLogInFilter(array $entities)
    {
        $this->filter['entities'] = $entities;

        return $this;
    }

    public function setDatesLogInFilter(string $firstDate, $lastDate = false)
    {
        $arDates = [];
        $firstDate = new DateTime($firstDate, 'd.m.Y');
        if (!$lastDate) {
            $lastDate = $firstDate;
        }
        $lastDate = new DateTime($lastDate, 'd.m.Y');

        $diffInterval = $firstDate->getDiff($lastDate);

        if (!$diffInterval->days) {
            $arDates[] = $firstDate->format('d.m.Y');
        } else {
            $beginDate = $diffInterval->invert ? $lastDate : $firstDate;
            $endDate = $diffInterval->invert ? $firstDate : $lastDate;

            $diffDays = $beginDate->getDiff($endDate)->days;
            $arDates[] = $beginDate->format('d.m.Y');
            for ($i = 0; $i < $diffDays; $i++) {
                $arDates[] = $beginDate->add('1D')->format('d.m.Y');
            }
        }

        $this->filter['dates'] = $arDates;

        return $this;
    }

    public function setIsDetailLogInFilter(bool $value)
    {
        $this->filter['isSimple'] = $value;

        return $this;
    }

    public function setIsSimpleLogInFilter(bool $value)
    {
        $this->filter['isDetail'] = $value;

        return $this;
    }

    public function getFilter(): array
    {
        return $this->filter;
    }
}