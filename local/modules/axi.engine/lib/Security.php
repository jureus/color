<?php

namespace Axi;

use Bitrix\Main\Loader;
use CSecurityIPRule;
use Axi\App;
use Bitrix\Main\Application;

class Security
{
	public static $signatures = [
		'base64',
		'file_put_contents',
		'file_get_contents',
		'fwrite',
		'fread',
		'action=getphpversion',
		'echo',
		'accesson',
		'wget ',
		'curl ',
		'shell_',
		'xxd ',
		'xxd%',
		'DOCUMENT_ROOT',
		'\'>/var/',
		'\'>>/var/',
		'\'>/home/',
		'\'>>/home/',
	];

	public static $logfile = 'security.log';

	public static function autorun()
	{
		global $APPLICATION;
		$CheckRequest = App::getSetting('security', 'CheckRequest');

		if ($CheckRequest !== 'Y') {
			return;
		}

		if (self::IsDangerRequest(true)) {
			$ip = App::getClientIp();

			logtf("Попытка вторжения с {$ip}", self::$logfile);

			$BlockIP = App::getSetting('security', 'BlockIP');

			if ($BlockIP == 'Y') {
				$BlockTime = App::getSetting('security', 'BlockTime') ?? "+1 hour";
				self::BlockIP($ip, "Axi.engine: попытка вторжения с {$ip}", '-1 minute', $BlockTime);
			}

			$BlockBadRequest = App::getSetting('security', 'BlockBadRequest');
			if ($BlockBadRequest == 'Y') {
				$APPLICATION->RestartBuffer();
				echo 'Axi.Engine::Security Block Bad Request';
				$app = Application::getInstance();
				$app->terminate();
				die();
			}
		}
	}

	public static function BlockIP($ip, $name = '', $dateFrom = "-1 minute", $dateTo = "+1 hour")
	{
		if (!preg_match('/^(([1-9]?[0-9]|1[0-9]{2}|2[0-4][0-9]|25[0-5]).){3}([1-9]?[0-9]|1[0-9]{2}|2[0-4][0-9]|25[0-5])$/', $ip)) {
			return false;
		}

		$whiteIP = App::getSetting('security', 'whiteIP');
		if (is_array($whiteIP)) {
			foreach ($whiteIP as $pattern) {
				if (preg_match('/^' . $pattern . '$/', $ip)) {
					return false;
				}
			}
		}

		Loader::includeModule('security');

		$res = CSecurityIPRule::GetList(
			[
				'ID',
				'ACTIVE',
				'ACTIVE_FROM',
				'ACTIVE_TO',
				'NAME',
			],
			[
				'IP' => $ip,
			],
			[]
		);

		$rule = new CSecurityIPRule();

		$arFields = [
			"RULE_TYPE"     => "M",
			"ACTIVE"        => "Y",
			"ADMIN_SECTION" => "Y",
			"SITE_ID"       => false,
			"SORT"          => "500",
			"NAME"          => !empty($name) ? $name : "Axi.engine: Заблокирован {$ip}",
			"ACTIVE_FROM"   => date("d.m.Y H:i:s", strtotime($dateFrom)),
			"ACTIVE_TO"     => date("d.m.Y H:i:s", strtotime($dateTo)),
			"INCL_IPS"      => ["n0" => $ip],
			"EXCL_IPS"      => ["n0" => ""],
			"INCL_MASKS"    => ["n0" => "/*"],
			"EXCL_MASKS"    => ["n0" => ""],
		];

		if ($arRule = $res->GetNext()) {
			if (empty($arRule["ACTIVE_TO"])) {
				$arFields["ACTIVE_TO"] = '';
			}
			if (strtotime($arRule["ACTIVE_FROM"]) < strtotime($arFields["ACTIVE_FROM"])) {
				$arFields["ACTIVE_FROM"] = $arRule["ACTIVE_FROM"];
			}
			$result = $rule->Update($arRule["ID"], $arFields);
			if ($result > 0) {
				return true;
			} else {
				return false;
			}
		} else {
			$result = $rule->Add($arFields);
			if ($result > 0) {
				return true;
			} else {
				return false;
			}
		}
	}

	public static function IsDangerRequest($log = false)
	{
		$result     = false;
		$signatures = self::$signatures;
		$checkContent = mb_strtolower($_SERVER['QUERY_STRING']);
		if ($_SERVER['REQUEST_METHOD'] == 'POST') {
			$checkContent .= mb_strtolower(file_get_contents('php://input'));
		}
		if (function_exists('getallheaders')) {
			foreach (getallheaders() as $name => $value) {
				if (strtolower($name) == 'refered') {
					continue;
				}
				$checkContent .= mb_strtolower($name) . ':' . mb_strtolower($value) . "\n";
			}
		}
		if (strpos($checkContent, '%') !== false) {
			$checkContent2 = urldecode($checkContent);
			if (strpos($checkContent2, '%') !== false) {
				$checkContent2 .= urldecode($checkContent2);
			}
			$checkContent .= $checkContent2;
		}
		$foundSignateres = [];
		foreach ($signatures as $signature) {
			$signature = mb_strtolower($signature);
			if (strpos($checkContent, $signature) !== false) {
				$foundSignateres[] = $signature;
				$result            = true;
			}
		}

		if ($result && $log) {
			logtf($foundSignateres, self::$logfile);
		}

		return $result;
	}
}