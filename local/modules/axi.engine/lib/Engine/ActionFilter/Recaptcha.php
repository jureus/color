<?php

namespace Axi\Engine\ActionFilter;

use Bitrix\Main\Engine\ActionFilter\Base;
use Bitrix\Main\Engine\Controller;
use Bitrix\Main\Error;
use Bitrix\Main\Event;
use Bitrix\Main\EventResult;

final class Recaptcha extends Base
{
	public function listAllowedScopes(): array
	{
		return [
			Controller::SCOPE_AJAX,
		];
	}

	public function onBeforeAction(Event $event): ?EventResult
	{
		/** @var \Bitrix\Main\Engine\Component\InlineAction $action */
		$action   = $event->getParameter('action');
		$arFields = $action->getArguments()['arFields'];

		if (!\Axi\Recaptcha::verify($arFields['recaptcha_response'], $arFields['recaptcha_action'])) {
			$this->addError(new Error('Ошибка капчи'));

			return new EventResult(EventResult::ERROR, null, null, $this);
		}

		return null;
	}
}
