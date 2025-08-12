<?php

namespace Axi\B24;

use Axi\App;
use Axi\Common;
use Axi\Form\Base;
use CFormResult;

class Lead extends Rest
{
	/**
	 * @param string $title
	 * @param array $arFields  ['NAME', 'COMMENT', 'PHONE', 'EMAIL']
	 *
	 * @return string|array
	 * @throws \Exception
	 */
	public static function add(string $title, array $arFields): string|array
	{
		if (empty($arFields['RESPONSIBLE_ID'])) {
			$arFields['RESPONSIBLE_ID'] = Common::GCS('B24_LEAD_RESPONSIBLE');
		}
		if (!App::isProd() || empty($arFields['RESPONSIBLE_ID'])) {
			$arFields['RESPONSIBLE_ID'] = self::getResponsible('lead');
		}

		$arLeadFields = [
			"TITLE"              => $title,
			"NAME"               => $arFields['NAME'] ?? "",
			"SECOND_NAME"        => "",
			"SOURCE_ID"          => "WEBFORM",
			"SOURCE_DESCRIPTION" => $_SERVER["HTTP_REFERER"],
			"LAST_NAME"          => "",
			"STATUS_ID"          => "NEW",
			"OPENED"             => "Y",
			"ASSIGNED_BY_ID"     => $arFields['RESPONSIBLE_ID'],
			"CURRENCY_ID"        => "RUB",
			"COMMENTS"           => nl2br($arFields['COMMENT'] ?? ""),
		];
		if (!empty($arFields['PHONE'])) {
			$arLeadFields['PHONE'] = [
				[
					"VALUE"      => $arFields['PHONE'],
					"VALUE_TYPE" => "WORK",
				],
			];
		}
		if (!empty($arFields['EMAIL'])) {
			$arLeadFields['EMAIL'] = [
				[
					"VALUE"      => $arFields['EMAIL'],
					"VALUE_TYPE" => "WORK",
				],
			];
		}
		if (!empty($_REQUEST['b24_trace'])) {
			$arLeadFields['TRACE'] = $_REQUEST['b24_trace'];
		}

		$arUtm = \Axi\App::getInstance()->getUtm();
		if (!empty($arUtm)) {
			$arLeadFields = array_merge($arLeadFields, $arUtm);
		}

		$arData = [
			"fields" => $arLeadFields,
			"params" => [
				"REGISTER_SONET_EVENT" => "Y",
			],
		];

		return self::query('crm.lead.add', $arData);
	}

	public static function addByFormResult($resultId): array|string
	{
		CFormResult::GetDataByID($resultId, [], $arForm, $arAnswer);
		$title           = "Заявка из формы «{$arForm['NAME']}»";
		$arFields        = [];
		$arFields['COMMENT'] = $addComment = '';
		$arFields['RESPONSIBLE_ID'] = '';
		foreach ($arAnswer as $arItem) {
			foreach ($arItem as $arRow) {
				switch ($arRow['SID']) {
					case 'NAME':
						$arFields['NAME'] = $arRow['USER_TEXT'];
						break;
					case 'PHONE':
						$arFields['PHONE'] = $arRow['USER_TEXT'];
						break;
					case 'EMAIL':
						$arFields['EMAIL'] = $arRow['USER_TEXT'];
						break;
					case 'COMMENT':
						$arFields['COMMENT'] .= $arRow['USER_TEXT'];
						break;
					case 'B24_LEAD_RESPONSIBLE':
						$value = (int)$arRow['USER_TEXT'];
						if ($value > 0) {
							$arFields['RESPONSIBLE_ID'] = $value;
						}
						break;
				}

				$addComment .= "{$arRow['TITLE']}: {$arRow['USER_TEXT']}" . PHP_EOL;
			}
		}
		$arFields['COMMENT'] .= PHP_EOL . PHP_EOL . $addComment;

		return self::add($title, $arFields);
	}
}