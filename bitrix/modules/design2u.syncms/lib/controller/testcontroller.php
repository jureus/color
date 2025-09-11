<?php

namespace Design2u\Syncms\Controller;

use Bitrix\Main\Engine\Controller;
use Bitrix\Main\Web\HttpClient;
use Design2u\Syncms\MS\Endpoints\Organization;
use Design2u\Syncms\MS\MSConnect;
use Design2u\Syncms\MS\MSResponseException;

class TestController extends Controller
{
    public function testAction(): array
    {
        $msConnect = new MSConnect([
            'login' => 'admin@site24',
            'password' => '495b77c7b'
        ]);

        $organization = new Organization($msConnect);
        try {
            $result = $organization
                ->jsonGet()
                ->getResponse();
        } catch (\Throwable $exception) {
            /*$result[] = $exception->getMessage();
            $result[] = get_class($exception);
            $result[] = $exception->getStatusResponse();*/
        }

        return [
            'test' => 'asczxczxczxczxc',
            'result' => $result
        ];
    }

    public function configureActions()
    {
        return [
            'test' => [
                "prefilters" => [

                ]
            ]
        ];
    }
}