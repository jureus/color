<?php

namespace Design2u\Syncms\Tests;

use Bitrix\Main\Config\Option,
    Design2u\Syncms\Helper,
    Bitrix\Main\Localization\Loc;

class TestLogs extends AbstractTestObserver implements \SplObserver, Tester
{
    const CODE_TEST = 'logs';
    private $listWarning = [];
    private $logSaveCountDay = 0;

    public function executeTest()
    {
        $isCollectDetailLogs = Option::get(Helper::MODULE_ID, 'isCollectDetailLogs', 0);
        $this->logSaveCountDay = Option::get(Helper::MODULE_ID, 'logSaveCountDay', "5");

        if ($isCollectDetailLogs) {
            $this->listWarning[] = Loc::getMessage('WARNING_ENABLED_DETAIL_LOG');
        }

        if ($this->logSaveCountDay > 7) {
            $this->listWarning[] = Loc::getMessage('WARNING_INTERVAL');
        }

        return empty($this->listWarning) ? $this->successAction() : $this->warningAction();
    }

    public function successAction(): array
    {
        return $this->sendResult(
            'success',
            Loc::getMessage('SUCCESS_RESPONSE', [
                "#DAYS#" => $this->logSaveCountDay
            ])
        );
    }

    public function errorAction(): array
    {
        return $this->sendResult(
            'error',
            ''
        );
    }

    public function warningAction(): array
    {
        return $this->sendResult(
            'warning',
            implode("<br />", $this->listWarning)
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