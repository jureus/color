<?php

namespace Axi\Models;

use Bitrix\Main\Application;
use Bitrix\Main\ORM\Fields\IntegerField;
use Bitrix\Main\ORM\Fields\StringField;
use Bitrix\Main\ORM\Fields\TextField;

class YandexMetricaActionTable extends \Bitrix\Main\ORM\Data\DataManager
{
	public static function getTableName(): string
	{
		return 'axi_yandex_metrica_action';
	}

	public static function getMap(): array
	{
		return [
			(new IntegerField('ID'))
				->configurePrimary()
				->configureAutocomplete(),
			new StringField('SID'),
			new StringField('UID'),
			new TextField('ACTION'),
		];
	}

	public static function install(): void
	{
		if (!Application::getConnection()->isTableExists(self::getTableName())) {
			YandexMetricaActionTable::getEntity()->createDbTable();
		}
	}

	public static function prepareData(array $arAction = [], $uid = null): array
	{
		if (empty($uid)) {
			$uid = !empty($_COOKIE['_ym_uid']) ? $_COOKIE['_ym_uid'] : 0;
		}
		if (empty($uid)) {
			return [];
		}

		$arResult = [
			'UID' => $uid,
			'SID' => SITE_ID,
		];

		if (!empty($arAction)) {
			$arResult['ACTION'] = serialize($arAction);
		}

		return $arResult;
	}

	public static function register(array $data, $uid = null): int
	{
		$arData = self::prepareData($data, $uid);
		if (empty($arData)) {
			return 0;
		}

		$result = self::add($arData);
		if (!$result->isSuccess()) {
			return 0;
		} else {
			return $result->getId();
		}
	}

	public static function getActions($uid = null): array
	{
		$arFilter = self::prepareData([], $uid);
		if (empty($arFilter)) {
			return [];
		}

		$actions  = self::getList([
			'filter' => $arFilter,
		]);
		$arResult = [];
		while ($arRow = $actions->fetch()) {
			$arResult[] = [
				'ID'     => $arRow['ID'],
				'ACTION' => unserialize($arRow['ACTION']),
			];
		}

		return $arResult;
	}

	public static function clear(array $arId): void
	{
		$arParams = ['filter' => ['ID' => $arId]];
		if (empty($arId)) {
			$arParams = [];
		}

		$arItems = self::getList($arParams)->fetchAll();
		foreach ($arItems as $arItem) {
			self::delete($arItem['ID']);
		}
	}
}
