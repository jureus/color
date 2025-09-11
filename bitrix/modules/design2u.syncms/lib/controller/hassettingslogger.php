<?php

namespace Design2u\Syncms\Controller;

use Bitrix\Main\Application;
use Bitrix\Main\Config\Option;
use Bitrix\Main\Localization\Loc;
use Design2u\Syncms\Helper;
use Design2u\Syncms\Logger\SettingLogger;

trait HasSettingsLogger
{
    public function infoLogDetail(string $message): void
    {
        $isCollectDetailLog = (bool)Option::get(Helper::MODULE_ID, 'isCollectDetailLogs', 0);
        $settingsLogger = new SettingLogger(Application::getDocumentRoot(), $isCollectDetailLog);

        $settingsLogger->infoDetail($message);
    }

    public function infoSettingsLogWithUser($codeLangFile, $additionalInterpolation = []): void
    {
        global $USER;
        $isCollectDetailLog = (bool)Option::get(Helper::MODULE_ID, 'isCollectDetailLogs', 0);
        $settingsLogger = new SettingLogger(Application::getDocumentRoot(), $isCollectDetailLog);

        $arInterpolation = [
            "#USER_LOGIN#" => $USER->GetLogin() . " [" . $USER->GetID() .  "]"
        ];

        if (!empty($additionalInterpolation)) {
            $arInterpolation = array_merge($arInterpolation, $additionalInterpolation);
        }

        $settingsLogger->info(Loc::getMessage($codeLangFile, $arInterpolation));
    }
}