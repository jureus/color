<?php

namespace Design2u\Syncms\Tests;

use Bitrix\Main\Localization\Loc;

class TestPhpVersion extends AbstractTestObserver implements \SplObserver, Tester
{
    private $phpVersion;
    const CODE_TEST = 'phpVersion';
    const RECOMMENDED_VERSION = '8.1.0';
    const VERSION_PATTERN = '/^([0-9])\.([0-9])\.([0-9]*)$/';

    public function executeTest()
    {
        $arMatchCurrentVersion = [];
        $this->phpVersion = phpversion();
        $majorCurrentVersion = 0;
        if (preg_match(self::VERSION_PATTERN, $this->phpVersion, $arMatchCurrentVersion)) {
            [, $majorCurrentVersion] = $arMatchCurrentVersion;
        }

        $arMatchRecommendedVersion = [];
        $majorRecommendedVersion = 0;
        if (preg_match(self::VERSION_PATTERN, self::RECOMMENDED_VERSION, $arMatchRecommendedVersion)) {
            [, $majorRecommendedVersion] = $arMatchRecommendedVersion;
        }

        if (intval($majorCurrentVersion) == intval($majorRecommendedVersion)) {
            return $this->successAction();
        } else {
            return $this->errorAction();
        }
    }

    public function successAction()
    {
        return $this->sendResult(
            'success',
            Loc::getMessage('SUCCESS_PREFIX') . $this->phpVersion
        );
    }

    public function errorAction()
    {
        return $this->sendResult(
            'error',
            Loc::getMessage('SUCCESS_PREFIX') . $this->phpVersion
        );
    }

    public function warningAction()
    {
        return $this->sendResult(
            'warning',
            Loc::getMessage('SUCCESS_PREFIX') . $this->phpVersion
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