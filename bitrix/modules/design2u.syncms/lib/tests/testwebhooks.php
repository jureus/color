<?php

namespace Design2u\Syncms\Tests;

use Bitrix\Main\Config\Option;
use Bitrix\Main\Localization\Loc;
use Design2u\Syncms\Helper;
use Design2u\Syncms\MS\MSConnect;
use Design2u\Syncms\Services\MS\Webhooks;

class TestWebhooks extends AbstractTestObserver implements \SplObserver, Tester
{
    const CODE_TEST = 'webhooks';

    private $listErrors = [];

    public function executeTest()
    {
        $msConnect = new MSConnect([
            'login' => Option::get(Helper::MODULE_ID, "aprixit_login"),
            'password' => Option::get(Helper::MODULE_ID, "aprixit_pass"),
        ]);

        $listRequiredWebhooks = Webhooks::getDictionaryAllHooks($_SERVER);
        $listAllSettingsModule = Option::getForModule(Helper::MODULE_ID);
        //$fullSiteDomain = Option::get(Helper::MODULE_ID, "webhookSiteDomain", Helper::getCalculateSiteDomain());
        $fullSiteDomain = Helper::getFullDomainByPriority();
        $listWebhooksMS = Webhooks::getFormatListWebhooksMS($msConnect, $fullSiteDomain);

        $this->listErrors = [];
        foreach ($listRequiredWebhooks as $codeOption => $arRequireParams) {
            $expectedURL = $arRequireParams['endpoint'];
            $idWebhook = (isset($listAllSettingsModule[$codeOption]) && $listAllSettingsModule[$codeOption] ? $listAllSettingsModule[$codeOption] : '');

            if (!isset($listWebhooksMS[$idWebhook])) {
                $this->listErrors[] = Loc::getMessage('ERROR_WEBHOOK_NEED_CREATE', [
                    "#WEBHOOK#" => Loc::getMessage('WH_GENITIVE_' . $codeOption)
                ]);
            } else if (!$idWebhook) {
                $this->listErrors[] = Loc::getMessage('ERROR_WEBHOOK_NEED_REGISTER', [
                    "#WEBHOOK#" => Loc::getMessage('WH_GENITIVE_' . $codeOption)
                ]);
            } else if ($expectedURL != $listWebhooksMS[$idWebhook]['url']) {
                $this->listErrors[] = Loc::getMessage('ERROR_WEBHOOK_VARIOUS_URL', [
                    "#WEBHOOK#" => Loc::getMessage('WH_GENITIVE_' . $codeOption)
                ]);
            }
        }

        if (!empty($this->listErrors)) {
            return $this->errorAction();
        } else {
            return $this->successAction();
        }
    }

    public function successAction()
    {
        return $this->sendResult(
            'success',
            Loc::getMessage('WEBHOOK_SUCCESS')
        );
    }

    public function errorAction()
    {
        return $this->sendResult(
            'error',
            implode("<br />", $this->listErrors)
        );
    }

    public function warningAction()
    {
        return $this->sendResult(
            'warning',
            ''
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