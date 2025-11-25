<?php

namespace Axi\Handler;

use Bitrix\Main\Diag\ExceptionHandlerFormatter;
use Bitrix\Main\Diag\FileExceptionHandlerLog;
use Bitrix\Main\Diag\LogFormatter;
use Bitrix\Main\Web\Json;
use CUser;

class Error extends FileExceptionHandlerLog
{
	public function write($exception, $logType): void
	{
		$text = ExceptionHandlerFormatter::format($exception, false);
		$text .= "REQUEST: " . Json::encode($_REQUEST ?? []) . "\n";

		$context   = \Bitrix\Main\Context::getCurrent();
		$isConsole = $context === null || php_sapi_name() === 'cli';

		if ($isConsole) {
			$host          = 'console';
			$page          = $_SERVER['SCRIPT_NAME'] ?? 'console';
			$method        = 'CLI';
			$remote        = 'console';
			$referencePage = '';
		} else {
			$server        = $context->getServer();
			$host          = str_replace([':80', ':443'], '', $server->getHttpHost());
			$page          = $host . $server->getRequestUri();
			$method        = $server->getRequestMethod();
			$remote        = $server->getRemoteAddr();
			$referencePage = $server->get('HTTP_REFERER') ?? '';

			global $USER;
			if ($USER instanceof CUser && $USER->IsAuthorized()) {
				$remote = $USER->GetID();
			}
		}

		$logContext = [
			'date'          => date('Y-m-d H:i:s'),
			'type'          => static::logTypeToString($logType),
			'host'          => $host,
			'method'        => $method,
			'page'          => $page,
			'referencePage' => $referencePage,
			'userId'        => $remote,
		];

		$logLevel = static::logTypeToLevel($logType);

		$message = "{date} - Page: [{method}] {page} ({referencePage}) - User: {userId} - {type} - {$text}\n";

		$this->logger->log($logLevel, $message, $logContext);

		$formatter = new LogFormatter();
		$sMessage  = $formatter->format($message, $logContext);

		if (class_exists(\Axi\MailChecker::class)) {
			try {
				(new \Axi\MailChecker())->runtime($sMessage);
			} catch (\Throwable $e) {
			}
		}
	}
}

// Пример ветки конфигурации лога в файле /bitrix/.settings
/*
'log' => array(
    'class_name' => '\Axi\Handler\Error',
    // !!! related by /bitrix/ || /local/ if not use autoload
    'required_file' => 'modules/axi.engine/lib/Handler/Error.php',
    'settings' => array(
        'file' => '__error.log',
        'log_size' => 1000000,
    ),
),
*/