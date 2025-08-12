<?php

namespace Axi\Providers\MessageService;


use Axi\Sms\Lcabs;
use Bitrix\Main\Error;
use Bitrix\MessageService\Sender\Base;
use Bitrix\MessageService\Sender\Result;
use Bitrix\MessageService\Sender\Result\SendMessage;

class LcabsSms extends Base
{
	/**
	 * @return string
	 */
	public function getShortName(): string
	{
		return "axisms";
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
		return "axi.sms";
	}

	/**
	 * @return string
	 */
	public function getName(): string
	{
		return "AXI SMS service";
	}

	/**
	 * @param array $arFields
	 *
	 * @return Result\SendMessage Send operation result.
	 */
	public function sendMessage(array $arFields): SendMessage
	{
		$smsId    = md5(json_encode($arFields));
		$arParams = [
			'messages' => [
				[
					'recipient' => $arFields['MESSAGE_TO'],
					'text'      => $arFields['MESSAGE_BODY'],
					'id'        => $smsId,
				],
			],
		];

		$arResponse = (new Lcabs($arParams))->sendText();

		$obResult = new SendMessage();
		$obResult->setExternalId($smsId);

		if ($arResponse['success'] === true) {
			$obResult->setAccepted();
		} else {
			$obResult->addError(new Error("Ошибка службы СМС: {$arResponse['error']['descr']}"));
		}

		return $obResult;
	}
}
