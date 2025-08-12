<?php

namespace Axi;

use Bitrix\Main\PhoneNumber\Format;
use Bitrix\Main\PhoneNumber\Parser;
use Bitrix\Main\Web\DOM\Document;
use CUtil;

class Fields
{
	public static function isJson($string, $return = false)
	{
		$arData = json_decode($string, true);

		if (json_last_error() != JSON_ERROR_NONE) {
			dtf([json_last_error(), $string], "__json_error.log");
		}

		return (json_last_error() == JSON_ERROR_NONE)
			? ($return ? $arData : true)
			: ($return ? $string : false);
	}

	public static function isEmail($email)
	{
		return filter_var($email, FILTER_VALIDATE_EMAIL);
	}

	/**
	 * @param string|null $phone  Phone in any format (ex: +7-905-900-11-11)
	 * @param string|null $mode  ''(79059001111), e164(+79059001111), national(8 (905) 900-11-11), international(+7 905 900-11-11)
	 *
	 * @return string
	 */
	public static function formatPhone(?string $phone = '', ?string $mode = ''): string
	{
		if (!$phone) {
			return '';
		}

		$arModes = [
			'national'      => Format::NATIONAL,
			'international' => Format::INTERNATIONAL,
			'e164'          => Format::E164,
		];

		$phoneNumbers = preg_replace('/[^0-9]+/', '', $phone);
		if (!$phoneNumbers) {
			return $phone;
		}
		if (!in_array($mode, array_keys($arModes))) {
			return $phoneNumbers;
		}

		$obPhone = Parser::getInstance()->parse($phoneNumbers);
		if (mb_strlen($phoneNumbers) < 10) {
			return $mode != 'e164' ? $obPhone->format() : $phoneNumbers;
		} else {
			return $obPhone->format($arModes[$mode]);
		}
	}

	public static function translit($string, $max_len = 100, $safe_chars = ""): string
	{
		return CUtil::translit(
			$string,
			"ru",
			[
				"max_len"               => $max_len,
				"safe_chars"            => $safe_chars,
				"replace_space"         => '-',
				"replace_other"         => '-',
				"delete_repeat_replace" => true,
				"change_case"           => 'L',
			]
		);
	}

	/**
	 * @param int $value
	 * @param array $titles  array("день", "дня", "дней")
	 *
	 * @return string
	 */
	public static function wordPlural(int $value, array $titles): string
	{
		$cases   = [2, 0, 1, 1, 1, 2];
		$rest100 = $value % 100;

		return $titles[($rest100 > 4 && $rest100 < 20) ? 2 : $cases[min($value % 10, 5)]];
	}

	public static function getCounterFromIndex(int $i)
	{
		if ($i++ < 0) {
			return 00;
		}

		return $i > 9 ? $i : "0{$i}";
	}

	/**
	 * Для работы со свойствами типа HTML/текст
	 *
	 * @param mixed $arValue  - массив, который формирует битрикс. Имеет вид ["TEXT", "TYPE"]
	 */
	public static function getFormatedText($arValue)
	{
		if (is_array($arValue)) {
			if (key_exists("TYPE", $arValue)) {
				switch ($arValue["TYPE"]) {
					case "HTML":
						return htmlspecialchars_decode($arValue["TEXT"]);
					default:
						return $arValue["TEXT"];
				}
			}
		}

		return $arValue;
	}

	public static function injectLozad($content): string
	{
		$document = new Document();
		$document->loadHTML($content);

		$arImages = $document->querySelectorAll('img');
		foreach ($arImages as $image) {
			/** @var \Bitrix\Main\Web\DOM\Element $image */
			$srcOriginal = $image->getAttribute('src');
			$arResize    = File::getImageVariants($srcOriginal);
			$image->setAttribute('srcset', $arResize['LAZY_PREVIEW']);
			$image->setAttribute('data-srcset', $arResize['FULL']);
			$image->setClassName('lozad');
		}

		return $document->saveHTML();
	}

	public static function normalizeLink($sURL)
	{
		$protocol = '';
		if (mb_strpos($sURL, 'http://') !== false) {
			$sURL     = str_replace('http://', '', $sURL);
			$protocol = 'http://';
		} elseif (mb_strpos($sURL, 'https://') !== false) {
			$sURL     = str_replace('https://', '', $sURL);
			$protocol = 'https://';
		} elseif (mb_substr($sURL, 0, 2) == '//') {
			$sURL     = mb_substr($sURL, 2);
			$protocol = '//';
		}
		return $protocol . preg_replace('#\/{2,}#', '/', $sURL);
	}

	public static function remapById($array, $key = 'ID'): array
	{
		$arResult = [];
		foreach ($array as $value) {
			$arResult[$value[$key]] = $value;
		}

		return $arResult;
	}
}
