<?php

namespace Axi\Seo;

use Axi\App;
use Axi\Highloadblock;
use Bitrix\Main\Type\DateTime;

class Page404
{

	private const HL_NAME      = 'AxiSeoPage404';
	private const HL_TABLENAME = 'axi_seo_page404';

	public static function getHLBlock()
	{
		$arFields = [
			[
				'NAME'  => 'DATE',
				'TYPE'  => 'datetime',
				'LABEL' => [
					'ru' => 'Дата',
					'en' => 'Date'
				],
			],
			[
				'NAME'  => 'URL',
				'TYPE'  => 'string',
				'LABEL' => [
					'ru' => 'URL',
					'en' => 'URL'
				],
			],
			[
				'NAME'  => 'REFERER',
				'TYPE'  => 'string',
				'LABEL' => [
					'ru' => 'Referer',
					'en' => 'Referer'
				],
			],
		];

		$Hl = Highloadblock::getInstance();
		$id = $Hl->getHLBlock(self::HL_NAME, self::HL_TABLENAME, arFields: $arFields);
		return $id;
	}

	public static function addToReport()
	{
		$idHLB = self::getHLBlock();
		if (!$idHLB) {
			return;
		}
		$HL        = Highloadblock::getInstance();
		$oApp      = App::getInstance();
		$date      = new DateTime();
		$host      = $oApp->getHost();
		$arElement = [
			'UF_DATE'    => $date,
			'UF_URL'     => $oApp->getUri(),
			'UF_REFERER' => $oApp->getReferer(),
		];
		if (!empty($arElement['UF_REFERER']) && mb_str_contains($arElement['UF_REFERER'], $host)) {
			$HL->addElement($idHLB, $arElement);
		}
	}

	public static function setRobots()
	{
		global $APPLICATION;
		$APPLICATION->SetPageProperty("robots", "noindex, follow");
	}
}