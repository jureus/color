<?php

namespace Design2u\Syncms\Site;

use Bitrix\Sale\Internals\StatusLangTable;

class Demand
{
    private $lang;

    public function __construct($lang)
    {
        $this->lang = $lang;
    }

    public function getListStatuses(): array
    {
        $statusResult = StatusLangTable::getList([
            'order' => ['STATUS.SORT' => 'ASC'],
            'filter' => ['STATUS.TYPE' => 'D', 'LID' => $this->lang],
            'select' => ['STATUS_ID', 'NAME'],
        ]);
        $formatListStates = [];
        while ($statusDemand = $statusResult->fetch()) {
            $formatListStates[] = [
                'code' => $statusDemand['STATUS_ID'],
                'value' => $statusDemand['NAME'] . " [{$statusDemand['STATUS_ID']}]"
            ];
        }

        return $formatListStates;
    }
}