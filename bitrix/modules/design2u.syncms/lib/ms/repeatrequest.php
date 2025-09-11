<?php

namespace Design2u\Syncms\MS;

use Bitrix\Main\Web\Json;

trait RepeatRequest
{
    private $tryCount = 2;
    private $sleep = 1;

    public function send($method, $url, $arBody)
    {
        for ($i = 0; $i < $this->tryCount; $i++) {
            $response = $this->getMsConnect()->simpleQuery($method, $url, $arBody);

            if (!$this->checkStatusForException($response['status'])) {
                if ($this->isRawHttpResponse) {
                    $this->response = $response['response'];
                } else {
                    $this->response = trim($response['response']) ? Json::decode($response['response']) : trim($response['response']);
                }

                return true;
            }

            sleep($this->sleep);
        }

        throw new MSResponseException($response['status'], $response['response'], $url, 888);
    }
}