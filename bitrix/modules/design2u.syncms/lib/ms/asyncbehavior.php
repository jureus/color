<?php

namespace Design2u\Syncms\MS;

use Bitrix\Main\Application;

trait AsyncBehavior
{
    private string $resultTask;
    private string $statusTask;

    public function createNewAsyncTask(): self
    {
        $response = $this
            ->setQueryParam('async', 'true')
            ->disableRedirect()
            ->jsonGet();

        $this->resultTask = $response->getResponseHeader("Location");
        $this->statusTask = $response->getResponseHeader("Content-Location");

        return $this;
    }

    public function getUrlResultTask(): string
    {
        return $this->resultTask;
    }

    public function getUrlStatusTask(): string
    {
        return $this->statusTask;
    }

    public function constructAsyncHrefStatusByID(string $statusID): string
    {
        return self::BASE_PART_URL . "/async/" . $statusID;
    }

    public function downloadByResultHref(string $resultHref, string $path): string
    {
        $result = $this
            ->disableRedirect()
            ->simpleSend('GET', $resultHref);

        $location = $result->getResponseHeader('Location');

        print_r('FIRST LOCATION: ' . $location);

       /* print_r('Location');
        print_r($location);
        print_r('zxczxcz');*/

        /*print_r($location);
        print_r("\n");
        print_r($path);
        print_r("\n");*/

        $result = $this
//            ->enabledRedirect()
            ->download($location, $path);

        return "";
    }

    public function getStatusTaskByID(string $statusID): array
    {
        return $this
            ->setFullPath($this->constructAsyncHrefStatusByID($statusID))
            ->jsonGet()
            ->getResponse();
    }

    public function getStatusTaskByFullHref(string $statusHref): array
    {
        return $this
            ->setFullPath($statusHref)
            ->jsonGet()
            ->getResponse();
    }
}