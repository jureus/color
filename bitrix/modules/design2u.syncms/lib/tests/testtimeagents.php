<?php

namespace Design2u\Syncms\Tests;

use Bitrix\Main\Type\DateTime;
use Design2u\Syncms\Site\Agent;
use Bitrix\Main\Localization\Loc;

class TestTimeAgents extends AbstractTestObserver implements \SplObserver, Tester
{
    const CODE_TEST = 'timeAgents';
    const LIST_AGENTS_NAME = [
        "StartSync::StartProducts();",
        "StartSync::StartBundles();",
        "StartSync::StartDisc();",
        "CAprixitHelp::ClearLogs();",
        "StartSync::StartFolders();",
        "StartSync::StartOrdersAgent();",
        "StartSync::StartModifications();",
        "StartSync::StartQuantity();",
        "StartSync::StartImages();",
        "CAprixitPropsDB::ClearAllWebhook();",
        "StartSync::CheckAprixAgents();"
    ];

    private $arErrors = [];

    public function executeTest()
    {
        $formatListAgentsModule = (new Agent())->getFormatListAgents();
        $this->arErrors = [];
        $listAgents = [];
        foreach ($formatListAgentsModule as ['active' => $active, 'lastExec' => $lastExec, 'interval' => $secondInterval, "name" => $agentName]) {
            if ($active != 'Y') {
                $this->arErrors[] = Loc::getMessage('NOT_ACTIVE_AGENT', ["#AGENT_NAME#" => $agentName]);
            }

            $lastExecTimestamp = (new DateTime($lastExec))->getTimestamp();
            $nowDTTimestamp = time();
            $limitTimeForCompare = $secondInterval * 2;
            $secondsAfterLastExec = $nowDTTimestamp - $lastExecTimestamp;

            if ($secondsAfterLastExec >= $limitTimeForCompare) {
                $this->arErrors[] = Loc::getMessage('TOO_LATE_EXECUTE', [
                    "#AGENT_NAME#" => $agentName,
                    "#SECONDS#" => $secondsAfterLastExec,
                ]);
            }

            $listAgents[] = $agentName;
        }

        $missedAgents = array_diff(self::LIST_AGENTS_NAME, $listAgents);
        if (!empty($missedAgents)) {
            $this->arErrors = array_merge($this->arErrors, array_map(function($agentName) {
                return Loc::getMessage('DONT_EXIST_AGENT', [
                    "#AGENT_NAME#" => $agentName
                ]);
            }, $missedAgents));
        }

        if (empty($this->arErrors)) {
            return $this->successAction();
        } else {
            return $this->errorAction();
        }
    }

    public function successAction()
    {
        return $this->sendResult(
            'success',
            Loc::getMessage('SUCCESS_TEXT')
        );
    }

    public function errorAction()
    {
        return $this->sendResult(
            'error',
            implode("\n", $this->arErrors)
        );
    }

    public function warningAction()
    {
        return $this->sendResult(
            'warning',
            'Warning'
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