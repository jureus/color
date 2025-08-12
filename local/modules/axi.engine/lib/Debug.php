<?php

namespace Axi;

use Bitrix\Main\Application;
use Bitrix\Main\DB\Connection;
use Bitrix\Main\Diag\Debug as BXDebug;
use Bitrix\Main\Diag\FileLogger;
use Bitrix\Main\Diag\Helper;
use Bitrix\Main\Diag\LogFormatter;
use Bitrix\Main\Diag\SqlTracker;
use Bitrix\Main\IO\Directory;

class Debug
{
	private static int $iLabel = 0;

	private Connection $connection;
	private SqlTracker $tracker;
	private string $label;

	public function __construct()
	{
		$this->label = "axi_debug_" . self::$iLabel++;
		BXDebug::startTimeLabel($this->label);

		$this->connection = Application::getConnection();
		$this->tracker    = $this->connection->startTracker();
	}

	public static function dtf($var, $filename = "", $arOptions = []): void
	{
		$withCookie = $arOptions['WITH_COOKIE'] ?? '';
		if (!empty($withCookie) && $_COOKIE['debug'] != $withCookie) {
			return;
		}

		$backTraceLevel  = $arOptions['BACKTRACE_LEVEL'] ?? 0;
		$btLimit         = $backTraceLevel + 1;
		$arTraceLastFile = Helper::getBackTrace($btLimit)[$backTraceLevel];

		$date = date('Y.m.d H:i:s');
		$tag  = "{$date} [{$arTraceLastFile['file']} ({$arTraceLastFile['line']})]" . PHP_EOL;

		$mode = $arOptions['MODE'] ?? 'PRINT';
		if ($mode == 'DUMP') {
			BXDebug::dumpToFile($var, $tag, $filename);
		} else {
			BXDebug::writeToFile($var, $tag, $filename);
		}
	}

	public static function logtf($data, $fileName = "", $withTrace = false): void
	{
		$context = [
			'data'      => $data,
			'trace'     => $withTrace ? Helper::getBackTrace(6, null, 2) : "",
			'delimiter' => '===============================================================',
		];

		$message = "Host: {host}\n"
		           . "Date: {date}\n"
		           . "{data}\n"
		           . "{trace}"
		           . "{delimiter}\n";

		$logger = self::getLogger($fileName);
		$logger->debug($message, $context);
	}

	public static function getLogger($fileName): FileLogger
	{
		if (!$fileName) {
			$fileName = "_global.log";
		}

		$dRoot   = Application::getInstance()->getContext()->getServer()->getDocumentRoot();
		$dLog    = '_logs';
		$logPath = "{$dRoot}/{$dLog}/";

		$lastAvailableDate = new \Bitrix\Main\Type\DateTime();
		$lastAvailableDate->add('-30 days');
		$lastAvailableDate->setTime(0, 0);
		foreach (glob("{$logPath}/*") as $dir) {
			$logDir = new Directory($dir);
			if ($logDir->getModificationTime() < $lastAvailableDate->getTimestamp()) {
				$logDir->delete();
			}
		}

		$dDate   = date('Y-m-d');
		$logPath .= "{$dDate}/";
		Directory::createDirectory($logPath);
		$logPath .= $fileName;

		$logger    = new FileLogger($logPath, 0);
		$formatter = new LogFormatter(true);
		$logger->setFormatter($formatter);

		return $logger;
	}

	public function stop($dump = true): void
	{
		BXDebug::endTimeLabel($this->label);
		$this->connection->stopTracker();

		if ($dump) {
			BXDebug::dump(BXDebug::getTimeLabels());
			foreach ($this->tracker->getQueries() as $query) {
				BXDebug::dump($query->getSql());
				BXDebug::dump($query->getTime());
			}
		}
	}
}
