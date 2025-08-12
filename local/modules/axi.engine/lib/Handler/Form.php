<?php

namespace Axi\Handler;

use Bitrix\Main\Application;

class Form
{
	public static function onAfterResultAdd($WEB_FORM_ID, $RESULT_ID): void
	{
		$app = Application::getInstance();
		// $app->addBackgroundJob(["\\Axi\\B24", "addLead"], [$RESULT_ID]);
	}
}
