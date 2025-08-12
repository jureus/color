<?php

namespace Axi;

use Bitrix\Main\Config\Option;
use Bitrix\Main\Diag\Helper;
use CForm;
use CSaleUserAccount;
use CUser;

class Common
{
	public const PATH_INCLUDE = '_include/';
	public const PATH_TEXT = self::PATH_INCLUDE . 'text/';
	public const PATH_HTML = self::PATH_INCLUDE . 'html/';

	/**
	 * Подключает текст
	 *
	 * @param string $sFileName  - имя файла без расширения (возможно с указанием раздела)
	 * @param string $sTitle  - заголовок включаемой области
	 * @param array $arParams  - массив параметров
	 * @param bool $isEditable  - запретить/разрешить редактирование в режиме правки
	 * @param string $sEditMode  - режим редактирования (html|text|php)
	 * @param string $sExtension  - расширение файла
	 */
	public static function includeText(
		$sFileName,
		$sTitle = null,
		$arParams = [],
		$isEditable = true,
		$sEditMode = 'text',
		$sExtension = '.php'
	): void {
		global $APPLICATION;

		$sPath    = SITE_DIR . self::PATH_TEXT . '/' . $sFileName . $sExtension;
		$realPath = $_SERVER['DOCUMENT_ROOT'] . $sPath;
		if (!\Bitrix\Main\IO\File::isFileExists($realPath)) {
			\Bitrix\Main\IO\File::putFileContents($realPath, 'Nут нет текста');
		}

		$APPLICATION->IncludeFile($sPath, $arParams, [
			'MODE'        => $sEditMode,
			'NAME'        => $sTitle,
			'SHOW_BORDER' => $isEditable,
		]);
	}

	/**
	 * Подключает файл
	 *
	 * @param string $sFileName  - имя файла без расширения (возможно с указанием раздела)
	 * @param array $arParams  - массив параметров
	 * @param bool $isEditable  - запретить/разрешить редактирование в режиме правки
	 * @param string $sEditMode  - режим редактирования (html|text|php)
	 * @param string $sExtension  - расширение файла
	 */
	public static function includeFile(
		$sFileName,
		$arParams = [],
		$isEditable = false,
		$sEditMode = 'php',
		$sExtension = '.php'
	): void {
		global $APPLICATION;
		$sPath = SITE_DIR . self::PATH_INCLUDE . $sFileName . $sExtension;
		$APPLICATION->IncludeFile($sPath, $arParams, [
			'MODE'        => $sEditMode,
			'SHOW_BORDER' => $isEditable,
		]);
	}

	/**
	 * Подключает HTML
	 *
	 * @param string $sFileName  - имя файла без расширения (возможно с указанием раздела)
	 * @param string $sTitle  - заголовок включаемой области
	 * @param array $arParams  - массив параметров
	 * @param bool $isEditable  - запретить/разрешить редактирование в режиме правки
	 * @param string $sEditMode  - режим редактирования (html|text|php)
	 * @param string $sExtension  - расширение файла
	 */
	public static function includeHtml(
		$sFileName,
		$sTitle = null,
		$arParams = [],
		$isEditable = false,
		$sEditMode = 'html',
		$sExtension = '.php'
	): void {
		global $APPLICATION;
		$sPath = SITE_DIR . self::PATH_HTML . $sFileName . $sExtension;
		$APPLICATION->IncludeFile($sPath, $arParams, [
			'MODE'        => $sEditMode,
			'NAME'        => $sTitle,
			'SHOW_BORDER' => $isEditable,
		]);
	}

	/**
	 * Вернет содержимое файла
	 *
	 * @param $sFileName
	 * @param string $sExtension  - расширение файла
	 *
	 * @return false|string
	 */
	public static function returnText($sFileName, $sExtension = '.php'): bool|string
	{
		$sPath = $_SERVER['DOCUMENT_ROOT'] . SITE_DIR . self::PATH_TEXT . $sFileName . $sExtension;

		return file_get_contents($sPath);
	}

	public static function getHeaderClass(): string
	{
		switch (self::getPageAlias()) {
			case "index-page":
				$class = "header--index";
				break;
			case "e404-page":
			case "text-page":
			default:
				$class = "header--inner";
				break;
		}

		return $class;
	}

	public static function getPageAlias(): string
	{
		$dir      = App::getInstance()->getDir();
		$dir      = str_replace('Array', '', $dir);
		$dirDepth = preg_match_all('/(\/\w+)/', $dir);

		$sAlias = "";
		if (empty($dir)) {
			$sAlias = "index-page";
		} else {
			$sAlias = "text-page";
		}

		if (defined('ERROR_404')) {
			$sAlias = "e404-page";
		}

		return $sAlias;
	}

	public static function getLayoutContentClass(): string
	{
		switch (self::getPageAlias()) {
			case "index-page":
				$class = "layout__content--index layout__content--nopt";
				break;
			case "e404-page":
				$class = "layout__content--404";
				break;
			default:
				$class = "inner-content";
				break;
		}

		return $class;
	}

	public static function getContacts()
	{
		$obCache = new Cache("1min");
		if ($obCache->startCache()) {
			$arResult = [
				'EMAIL'         => self::GCS('CONTACTS_EMAIL'),
				'PHONE'         => self::GCS('CONTACTS_PHONE'),
				'PHONE_NUMBERS' => Fields::formatPhone(self::GCS('CONTACTS_PHONE'), 'e164'),
			];
			$obCache->endCache($arResult);
		} else {
			$arResult = $obCache->getCacheData();
		}

		return $arResult;
	}

	/**
	 * Обертка для модуля grain.customsettings
	 *
	 * @param $code string Символьный код опции
	 *
	 * @return string Значение опции
	 */
	public static function GCS(string $code): string
	{
		return Option::get("grain.customsettings", $code) ?? "";
	}

	public static function getValidFormID(&$form_id)
	{
		if (!is_numeric($form_id)) {
			$by     = 'id';
			$order  = 'asc';
			$rsForm = CForm::GetList(
				$by,
				$order,
				['ACTIVE' => 'Y', 'SID' => $form_id, 'SID_EXACT_MATCH' => 'N', 'SITE' => [SITE_ID]]
			);
			if ($item = $rsForm->Fetch()) {
				$form_id = $item['ID'];
			}
		}

		return $form_id;
	}

	public static function cleanShop(): void
	{
		$arOrders = \Bitrix\Sale\Internals\OrderTable::getList([
			'select' => ['ID', 'PAYED'],
		])->fetchAll();
		foreach ($arOrders as $arOrder) {
			if ($arOrder['PAYED'] == 'Y') {
				\Bitrix\Sale\Compatible\OrderCompatibility::cancel($arOrder['ID'], 'Y');
			}
			\Bitrix\Sale\Compatible\OrderCompatibility::delete($arOrder['ID']);
		}

		$arArchiveOrders = \Bitrix\Sale\Internals\OrderArchiveTable::getList([
			'select' => ['ID'],
		])->fetchAll();
		foreach ($arArchiveOrders as $arOrder) {
			\Bitrix\Sale\Archive\Manager::delete($arOrder['ID']);
		}

		$arBaskets = \Bitrix\Sale\Internals\BasketTable::getList([
			'select' => ['ID'],
		]);
		foreach ($arBaskets as $arBasket) {
			\Bitrix\Sale\Internals\BasketTable::delete($arBasket['ID']);
		}

		$arArchiveBaskets = \Bitrix\Sale\Internals\BasketArchiveTable::getList([
			'select' => ['ID'],
		]);
		foreach ($arArchiveBaskets as $arArchiveBasket) {
			\Bitrix\Sale\Internals\BasketArchiveTable::delete($arArchiveBasket['ID']);
		}

		$arBasketProperties = \Bitrix\Sale\Internals\BasketPropertyTable::getList([
			'select' => ['ID'],
		])->fetchAll();
		foreach ($arBasketProperties as $arBasketProperty) {
			\Bitrix\Sale\Internals\BasketPropertyTable::delete($arBasketProperty['ID']);
		}

		$arFUsers = \Bitrix\Sale\Internals\FuserTable::getList([
			'select' => ['ID'],
		])->fetchAll();
		foreach ($arFUsers as $arFUser) {
			\Bitrix\Sale\Internals\FuserTable::delete($arFUser['ID']);
		}

		$obAcc = CSaleUserAccount::GetList();
		while ($arAcc = $obAcc->GetNext()) {
			CSaleUserAccount::Delete($arAcc['ID']);
		}

		$arAdmins   = \Bitrix\Main\UserTable::getList([
			'filter' => ['GROUPS.GROUP_ID' => 1],
			'select' => ['ID', 'LOGIN'],
		])->fetchAll();
		$arAdminsId = array_column($arAdmins, 'ID');
		$arUsers    = \Bitrix\Main\UserTable::getList([
			'filter' => ['!ID' => $arAdminsId],
			'select' => ['ID'],
		])->fetchAll();
		foreach ($arUsers as $arUser) {
			CUser::Delete($arUser['ID']);
		}

		\Axi\Message::cleanEvents();
	}
}
