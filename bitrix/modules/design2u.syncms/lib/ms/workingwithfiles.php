<?php

namespace Design2u\Syncms\MS;

use Bitrix\Main\Web\HttpClient as BitrixHttpClient;

trait WorkingWithFiles
{
    public function downloadFile($srcDownload, $uploadDir, $fileName = '')
    {
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir);
        }

        $this->msConnect->setRedirect(false);

        $locationString = $this
            ->simpleSend('GET', $srcDownload)
            ->getResponseHeader("location");

        $arPath = parse_url($locationString);
        $query = [];
        parse_str($arPath['query'], $query);
        $fileNameFromLocationString = $query['filename'];
        $arFileInfo = pathinfo($fileNameFromLocationString);

        if ((strlen(trim(strval($arFileInfo['filename']))) > 0) && !empty($arFileInfo['extension'])) {
            $newImageName = $fileName . '.' . $arFileInfo['extension'];
            $client = new BitrixHttpClient();
            $client->download($locationString, $uploadDir . $newImageName);

            return $uploadDir . $newImageName;
        }

        return false;
    }
}