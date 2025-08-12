<?php

namespace Axi;


use Axi\Bot\Discord;
use Bitrix\Main\Config\Option;
use Bitrix\Main\Loader;
use Bitrix\Main\Mail\Internal\EventTable;
use Bitrix\Main\Type\DateTime;
use CAllAgent;
use CEventLog;
use Exception;

class MailChecker
{
	/** @var string Имя настройки в которой хранится последний проверенный ID */
	public const SETTING_LAST_CHECKED_ID = "axi_mail_work_checker_last_checked_event_id";

	/** @var string Имя настройки в которой хранится ID созанного агента */
	public const SETTING_AGENT_ID = "axi_mail_work_checker_agent_id";
	public const AGENT_FUNCTION = "\Axi\MailChecker::agent();";

	public const FILE_ERRORLOG = "/__error.log";

	private int $lastCheckedId;
	private array $arFailedEvents;
	private string $letterSubject;
	private string $letterBody;
	private bool $isDevMode;

	public function __construct()
	{
		$this->lastCheckedId = self::getLastCheckedId();
		$this->isDevMode     = Option::get("main", "update_devsrv") == "Y";
	}

	private static function getLastCheckedId(): int
	{
		return (int)Option::get(App::MODULE_ID, self::SETTING_LAST_CHECKED_ID, 0);
	}

	public static function agent(): string
	{
		try {
			(new MailChecker())->check();
		} catch (Exception $exception) {
			CEventLog::Log('ERROR', 'MailChecker', App::MODULE_ID, 'agent_catch', $exception->getMessage(), 's1');
		}

		return self::AGENT_FUNCTION;
	}

	public function check(): void
	{
		$this->setFailedEvents();
		if (count($this->arFailedEvents)) {
			$this->setSubject();
			$this->setBody();

			try {
				if (!$this->isDevMode) {
					$this->sendWarning();
				}
				$this->setLastCheckedId($this->lastCheckedId);
			} catch (Exception $e) {
				CEventLog::Log('ERROR', 'MailChecker', App::MODULE_ID, 'check_catch', $e->getMessage(), 's1');
			}
		}
	}

	public function runtime($message): void
	{
		if ($this->isDevMode) {
			return;
		}

		$this->setSubject(true);

		$arSite = App::getInstance()->getSiteData();
		$this->letterBody = "https://{$arSite['SERVER_NAME']}" . self::FILE_ERRORLOG;

		$this->sendWarning();
	}

	private function setFailedEvents(): void
	{
		$arFilter = [
			'SUCCESS_EXEC' => 'F',
			'>ID'          => $this->lastCheckedId,
		];
		if (Loader::includeModule('statistic')) {
			$arFilter['EVENT_NAME'] = 'STATISTIC_DAILY_REPORT';
		}
		$obEvents       = EventTable::getList(
			[
				'filter' => $arFilter,
				'select' => ['ID', 'DATE_EXEC', 'EVENT_NAME'],
				'order'  => ['ID' => 'ASC'],
			]
		);
		$arFailedEvents = [];
		if ($this->isErrorlogExist()) {
			$arFailedEvents[] = ['ID' => -1];
		}
		while ($event = $obEvents->fetch()) {
			$dateExec = $event['DATE_EXEC'];
			if ($dateExec instanceof DateTime) {
				$dateExecString = $dateExec->toString();
			} else {
				$dateExecString = $dateExec;
			}

			$arFailedEvents[] = [
				'ID'   => $event['ID'],
				'DATE' => $dateExecString,
				'INFO' => $event['EVENT_NAME'],
			];
		}

		$this->arFailedEvents = $arFailedEvents;
	}

	private function isErrorlogExist(): bool
	{
		return \Bitrix\Main\IO\File::isFileExists($_SERVER['DOCUMENT_ROOT'] . self::FILE_ERRORLOG);
	}

	private function setSubject($isRuntime = false): void
	{
		$app = App::getInstance();

		$arSite              = $app->getSiteData('s1');
		$this->letterSubject = "**";
		$this->letterSubject .=
			"На сайте «{$arSite['SITE_NAME']}» ({$arSite['SERVER_NAME']} [{$arSite['SERVER_HOST']}])";

		if ($isRuntime) {
			$this->letterSubject .= " произошла ошибка!";
		} else {
			$this->letterSubject .= " обнаружены проблемы";
		}

		$this->letterSubject .= "**";
	}

	private function setBody(): void
	{
		$sBody = "";
		$id    = 0;
		foreach ($this->arFailedEvents as $arEvent) {
			$id = $arEvent['ID'];

			if ($id == -1) {
				$logPath = self::FILE_ERRORLOG;
				$sBody   .= <<<TEXT
===================================
В корне сайта присутствует файл лога с ошибками ('`{$logPath}`')
===================================
TEXT;
			} else {
				$sBody .= <<<TEXT
===================================
Провалена попытка отправки [({$id}) {$arEvent['INFO']}] {$arEvent['DATE']}
===================================
TEXT;
			}

			$sBody .= PHP_EOL;
		}

		if ($id > 0) {
			$this->lastCheckedId = $id;
		}
		$this->letterBody = $sBody;
	}

	private function sendWarning(): void
	{
		$message = $this->letterSubject . PHP_EOL . $this->letterBody;
		Discord::send($message);
	}

	private static function setLastCheckedId($id): void
	{
		Option::set(App::MODULE_ID, self::SETTING_LAST_CHECKED_ID, (int)$id);
	}

	public static function install(): void
	{
		self::setLastCheckedId(0);

		$firstRunTime = strtotime('+1 min');
		$iAgentId     = CAllAgent::AddAgent(
			self::AGENT_FUNCTION,
			App::MODULE_ID,
			"N",
			3600,
			"",
			"Y",
			date("d.m.Y H:i:s", $firstRunTime),
			10000,
			false,
			false
		);
		Option::set(App::MODULE_ID, self::SETTING_AGENT_ID, (int)$iAgentId);
	}
}
