<?php

namespace Design2u\Syncms\Tests;

use Bitrix\Main\DB\Exception;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\ModuleManager;
use Bitrix\Main\Web\HttpClient;
use Bitrix\Main\Web\Json;
use Design2u\Syncms\Helper;

class TestModuleVersion extends AbstractTestObserver implements \SplObserver, Tester
{
    const CODE_TEST = 'moduleVersion';
    const TEST_URL = 'https://user6000.devaprix.ru/aprix/rest/module/version';

    private $currentVersionModule = 0;
    private $recommendedVerison = 0;

    public function executeTest()
    {
        $this->currentVersionModule = ModuleManager::getVersion(Helper::MODULE_ID);

        $httpClient = new HttpClient();
        $response = $httpClient->get(self::TEST_URL);

        if (!$response || $httpClient->getStatus() != 200) {
            return $this->warningAction();
        }

        $jsonResponse = Json::decode($response);

        if (!isset($jsonResponse['data']['recommendedModuleID'])) {
            return $this->warningAction();
        }

        $this->recommendedVerison = $jsonResponse['data']['recommendedModuleID'];

        if ($this->currentVersionModule == $this->recommendedVerison) {
            return $this->successAction();
        } else {
            return $this->errorAction();
        }
    }

    public function successAction()
    {
        return $this->sendResult(
            'success',
            Loc::getMessage('TEST_MODULE_SUCCESS', [
               '#CURRENT_VERSION#' => $this->currentVersionModule
            ])
        );
    }

    public function errorAction()
    {
        return $this->sendResult(
            'error',
            Loc::getMessage('TEST_VERSION_ERROR', [
                '#CURRENT_VERSION#' => $this->currentVersionModule,
                '#STABLE_VERSION#' => $this->recommendedVerison
            ])
        );
    }

    public function warningAction()
    {
        return $this->sendResult(
            'warning',
            Loc::getMessage('TEST_MODULE_VERSION_EXCEPTION')
        );
    }

    public function getTitleTest()
    {
        return Loc::getMessage('TEST_TITLE');
    }

    public function getMoreInfoTest()
    {
        return Loc::getMessage('DESCRIPTION');
    }
}