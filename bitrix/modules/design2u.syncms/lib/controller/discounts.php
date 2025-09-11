<?php

namespace Design2u\Syncms\Controller;

use Bitrix\Main\Config\Option;
use Design2u\Syncms\Helper;
use Bitrix\Main\Engine\Controller;

class Discounts extends Controller
{
    use HasSettingsLogger;

    public function getAllSettings()
    {
        return [
            'isActiveSyncDiscounts' => !!(Option::get(Helper::MODULE_ID, "aprixit_sync_start_disc", 0)),
            'intervalSyncDiscounts' => \AprixitSyncProps::GetIntervalDisc(),
        ];
    }

    public function getSettingsAction():array
    {
        return $this->getAllSettings();
    }

    public function saveSettingsAction(array $params):array
    {
        Option::set(Helper::MODULE_ID, "aprixit_sync_start_disc", $params['isActive'] ? 1 : 0);

        if(ctype_digit($params['syncInterval'])){
            \AprixitSyncProps::SetIntervalDisc(intval($params['syncInterval']));
        }else{
            \AprixitSyncProps::SetIntervalDisc(2);
        }

        $this->infoSettingsLogWithUser("SAVE_DISCOUNT_SETTINGS");

        return array_merge(
            ["syncIndicator" => Option::get(Helper::MODULE_ID, "aprixit_sync_start_disc") == 1 ? ["code" => 'enabledDiscountSync', 'color' => 'green'] : ["code" => 'disabledDiscountSync', 'color' => 'red']],
            $this->getAllSettings()
        );
    }

    public function configureActions()
    {
        return [
            'getSettings' => [],
            'saveSettings' => [],
        ];
    }
}