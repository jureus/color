<?php

namespace Axi\Providers\MessageService;


use Axi\App;
use Axi\Bot\Discord;
use Axi\MailChecker;
use Bitrix\Main\Web\HttpClient;
use Bitrix\Main\Web\Json;
use Bitrix\MessageService\Sender\Base;
use Bitrix\MessageService\Sender\Result;
use Bitrix\MessageService\Sender\Result\SendMessage;

class FileSms extends Base
{
	/**
	 * @return string
	 */
	public function getShortName(): string
	{
		return "filesms";
	}

	/**
	 * Check can use state of provider.
	 *
	 * @return bool
	 */
	public function canUse(): bool
	{
		return true;
	}

	public function getFromList(): array
	{
		return [
			[
				'id'   => $this->getId(),
				'name' => $this->getName(),
			],
		];
	}

	public function getId(): string
	{
		return "file.sms";
	}

	/**
	 * @return string
	 */
	public function getName(): string
	{
		return "File SMS service";
	}

	/**
	 * @param array $arFields
	 *
	 * @return Result\SendMessage Send operation result.
	 * @throws \Bitrix\Main\ArgumentException
	 */
	public function sendMessage(array $arFields): SendMessage
	{
		$smsId = md5(json_encode($arFields));

		logtf($arFields, "sms.log");

		$host = App::getInstance()->getHost();
		$sMessage = $host . PHP_EOL . "=============" . PHP_EOL;
		$sMessage .= "{$arFields['MESSAGE_TO']} — {$arFields['MESSAGE_BODY']}";

		Discord::send($sMessage);

		$obResult = new SendMessage();
		$obResult->setExternalId($smsId);
		$obResult->setAccepted();

		return $obResult;
	}
}
