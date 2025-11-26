<?

class CAprixitHelp
{
    public static function CheckNotWorkedHook($href): bool
    {
        $id_hooks = CAprixitPropsDB::GetTempWebhooks();
        $arHref = explode('/', $href);
        $id_webhook = end($arHref);
        if (!in_array($id_webhook, $id_hooks)) {
            
            return true;
        }

        return false;
    }

    public static function ShowNote($text): string
    {
        return '<span class="zn_vopros">?<span class="aprixit_podskazka">' . $text . '</span></span>';
    }

    public static function CheckOrderFromDate($order_date): bool
    {
        $setting_date = COption::GetOptionString("design2u.syncms", "aprixit_sync_order_from_date");
        if (!empty($setting_date)) {
            global $DB;
            $res = $DB->CompareDates($order_date, $setting_date);
            if ($res == 1 || $res == 0) {
                return true;
            } else {
                return false;
            }
        }

        return true;
    }

	public static function ClearLogs(): string
	{
		$rootDir = $_SERVER['DOCUMENT_ROOT'];
		$mainLogSaveCountDay = COption::GetOptionString("design2u.syncms", "mainLogSaveCountDay", "10");
		$logSaveCountDay = COption::GetOptionString("design2u.syncms", "logSaveCountDay", "5");

		$entities = [
			'products',
			'sections',
			'bundles',
			'variants',
			'quantity',
			'images',
			'orders',
			'discounts',
			'settings'
		];

		foreach ($entities as $codeEntity) {
			\Design2u\Syncms\Logger\Logger::clearLogsByDate(
				$mainLogSaveCountDay,
				$logSaveCountDay,
				$rootDir,
				$codeEntity
			);
		}

		return "CAprixitHelp::ClearLogs();";
	}
}

?>