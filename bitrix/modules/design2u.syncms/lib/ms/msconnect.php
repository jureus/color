<?php

namespace Design2u\Syncms\MS;

use Bitrix\Main\Config\Option;
use Bitrix\Main\Web\HttpClient;
use Bitrix\Main\Web\Json;
use Bitrix\Main\Web\HttpHeaders;
use Design2u\Syncms\Helper;

class MSConnect
{
    private HttpClient $httpClient;

    public function __construct(array $access)
    {
        $streamTimeout = intval(Option::get(Helper::MODULE_ID, "stream_timeout", 120));

        if (empty($access)) {
            throw new \Exception('Error credentials');
        }

        $this->httpClient = new HttpClient();

        if (isset($access['token'])) {
            $this->setHeader('Authorization', "Bearer " . $access['token']);
        } elseif (isset($access['login']) && isset($access['password'])) {
            $this->login = $access['login'];
            $this->password = $access['password'];
            $this->setHeader(
                'Authorization',
                "Basic " . base64_encode($access['login'] . ':' . $access['password'])
            );
        } else {
            throw new \Exception('Access data is not enough');
        }

        $this
            ->httpClient
            ->setCompress(true)
            ->setStreamTimeout($streamTimeout);
    }

    public function simpleQuery($method, $url, $body = false): array
    {
        $this->httpClient->query($method, $url, $body ? Json::encode($body) : null);
        $responseStatus = $this->httpClient->getStatus();

        return [
            "response" => $this->httpClient->getResult(),
            "status" => $responseStatus
        ];
    }

    public function downloadFile($href, $pathToUpload): bool
    {
//        $this->httpClient->setHeader('Authorization', "");
        print_r("\n");
        print_r("\n");
        print_r("\n");
        print_r("Href: " . $href);
        print_r("\n");
        print_r("Path to upload" . $pathToUpload);
        print_r("\n");

        $this->httpClient->clearHeaders();

        $result = $this->httpClient->download($href, $pathToUpload);

        print_r($this->httpClient->getRequestHeaders()->toArray());

        print_r($this->httpClient->getStatus());
        print_r('Body');
        print_r($result);
        print_r('end Body');

        return $result;
    }

    public function setHeader($name, $value, $isReplace = true): self
    {
        $this->httpClient->setHeader($name, $value, $isReplace);

        return $this;
    }

    public function getHeader($nameHeader)
    {
        return $this->httpClient->getRequestHeaders()->get($nameHeader);
    }

    public function getResponseHeaders(): HttpHeaders
    {
        return $this->httpClient->getHeaders();
    }

    public function setRedirect($value): self
    {
        $this->httpClient->setRedirect($value);

        return $this;
    }

    public function setCompress($value): self
    {
        $this->httpClient->setCompress($value);

        return $this;
    }
}