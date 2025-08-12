<?php

namespace Axi\Handler;

use Axi\MailChecker;
use Bitrix\Main\Context;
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
		$text .= "REQUEST: " . Json::encode($_REQUEST) . "\n";

		$server = Context::getCurrent()->getServer();
		$host   = str_replace([':80', ':443'], '', $server->getHttpHost());
		$page   = $host . $server->getRequestUri();

		$remote = $server->getRemoteAddr();
		global $USER;
		if ($USER instanceof CUser && $USER->IsAuthorized()) {
			$remote = $USER->GetID();
		}

		$context = [
			'date'          => date('Y-m-d H:i:s'),
			'type'          => static::logTypeToString($logType),
			'host'          => $host,
			'method'        => $server->getRequestMethod(),
			'page'          => $page,
			'referencePage' => $server->get('HTTP_REFERER'),
			'userId'        => $remote,
		];

		$logLevel = static::logTypeToLevel($logType);

		$message = "{date} - Page: [{method}] {page} ({referencePage}) - User: {userId} - {type} - {$text}\n";

		$this->logger->log($logLevel, $message, $context);

		$formatter = new LogFormatter();
		$sMessage  = $formatter->format($message, $context);

		(new MailChecker())->runtime($sMessage);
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