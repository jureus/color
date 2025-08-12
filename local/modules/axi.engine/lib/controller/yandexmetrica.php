<?php

namespace Axi\Engine\Controller;

use Axi\Models\YandexMetricaActionTable;
use Bitrix\Main\Engine\Controller;
use Bitrix\Main\Engine\Response\AjaxJson;

class YandexMetrica extends Controller
{
	public function configureActions(): array
	{
		return [
			'getActions'   => [
				'prefilters'  => [],
				'postfilters' => [],
			],
			'clearActions' => [
				'prefilters'  => [],
				'postfilters' => [],
			],
		];
	}

	// axi:engine.yandexMetrica.getActions
	public function getActionsAction(): AjaxJson
	{
		return AjaxJson::createSuccess(YandexMetricaActionTable::getActions());
	}

	// axi:engine.yandexMetrica.clearActions
	public function clearActionsAction($arActions = []): AjaxJson
	{
		if (!empty($arActions) && is_array($arActions)) {
			YandexMetricaActionTable::clear($arActions);
		}

		return AjaxJson::createSuccess();
	}
}
