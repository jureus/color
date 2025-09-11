<?php

namespace Design2u\Syncms\DB\Services;

use Bitrix\Main\Entity\AddResult;
use Design2u\Syncms\DB\ORM\AsyncBufferTable;

class AsyncBuffer
{
    public function addNewBufferLine(string $process, array $arFields): AddResult
    {
        return AsyncBufferTable::add([
            "ASYNC_PROCESS" => $process,
            "ENTITY" => $arFields["ENTITY"] ?? "",
            "UUID" => $arFields["UUID"] ?? "",
            "EXT_CODE_ENTITY" => $arFields["EXT_CODE_ENTITY"] ?? "",
            "DATA_ENTITY" => $arFields["DATA_ENTITY"] ?? [],
        ]);
    }
}