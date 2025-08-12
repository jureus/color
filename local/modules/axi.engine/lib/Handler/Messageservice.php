<?php

namespace Axi\Handler;


use Axi\Providers\MessageService\FileSms;
use Axi\Providers\MessageService\LcabsSms;

class Messageservice
{
	public static function onGetSmsSenders(): array
	{
		return [
			new FileSms(),
			new LcabsSms(),
		];
	}
}
