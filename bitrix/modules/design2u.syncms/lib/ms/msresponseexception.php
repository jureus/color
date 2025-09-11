<?php

namespace Design2u\Syncms\MS;

use Bitrix\Main\Web\Json;
use Bitrix\Main\Localization\Loc;
use Design2u\Syncms\Helper;

class MSResponseException extends \Exception
{
    private $statusResponse;
    private mixed $response;
    private string $url;

    public function __construct($statusResponse, string $rawResponse = "", string $url, int $code = 0)
    {
        if (trim($rawResponse) && Helper::isJsonValid($rawResponse)) {
            $this->response = Json::decode($rawResponse);
            if (isset($this->response['errors'])) {
                $exceptionMessage = $this->formatErrors($this->response['errors']);
            } else {
                $exceptionMessage = $rawResponse;
            }
            parent::__construct($exceptionMessage, 200);
        } elseif (trim($rawResponse)) {
            parent::__construct(trim($rawResponse), 500);
        } else {
            $this->response = '';
            $exceptionMessage = Loc::getMessage('EMPTY_RESPONSE_ERROR');
            parent::__construct($exceptionMessage, 500);
        }

        $this->statusResponse = $statusResponse;
        $this->rawResponse = $rawResponse;
        $this->url = $url;
    }

    public function formatErrors($listErrors)
    {
        return implode('; ', array_map(function ($arError) {
            return $arError['error'];
        }, $listErrors));
    }

    public function getStatusResponse()
    {
        return $this->statusResponse;
    }

    public function getResponse(): string
    {
        return $this->response;
    }

    public function getRequestUrl(): string
    {
        return $this->url;
    }
}