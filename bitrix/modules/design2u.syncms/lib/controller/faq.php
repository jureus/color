<?php

namespace Design2u\Syncms\Controller;

use Bitrix\Main\Engine\Controller;
use Design2u\Syncms\Tests\TestCatalogLinks;
use Design2u\Syncms\Tests\TestLogs;
use Design2u\Syncms\Tests\TestModuleVersion;
use Design2u\Syncms\Tests\TestPhpVersion;
use Design2u\Syncms\Tests\TestsHub;
use Design2u\Syncms\Tests\TestTimeAgents;
use Design2u\Syncms\Tests\TestWebhooks;
use Design2u\Syncms\Services\MS\Webhooks;

class Faq extends Controller
{
    public function runTestAction(array $params): array
    {
        $testsHub = new TestsHub($params['step']);
        $testsHub->attach(new TestPhpVersion());
        $testsHub->attach(new TestTimeAgents());
        $testsHub->attach(new TestModuleVersion());
        $testsHub->attach(new TestLogs());
        $testsHub->attach(new TestWebhooks());
        $testsHub->attach(new TestCatalogLinks());

        return $testsHub->runTest();
    }

    public function getAllWebhooksDescriptionAction()
    {
        return [
            'allWebhooksDictionary' => Webhooks::getDictionaryAllHooks($_SERVER)
        ];
    }

    public function configureActions()
    {
        return [

        ];
    }
}