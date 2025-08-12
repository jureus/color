<?php

namespace Axi;

use Bitrix\Main\IO\File;
use CAdminException;
use CFileMan;
use CUpdateClient;

class AdminPanel
{
	public static function ThrowException(array $arErrors): bool
	{
		global $APPLICATION;

		if (!empty($arErrors)) {
			$obAdminException = new CAdminException([]);
			foreach ($arErrors as $sError) {
				$obAdminException->AddMessage(["text" => $sError]);
			}

			$APPLICATION->ThrowException($obAdminException);

			return false;
		}

		return true;
	}

	public static function install(): void
	{
		self::addPageProperties();
	}

	public static function addPageProperties($arNewProps = []): void
	{
		if (empty($arNewProps)) {
			$arNewProps = [
				'title'       => 'Заголовок окна браузера',
				'description' => 'Описание страницы',
				'keywords'    => 'Ключевые слова',
				'robots'      => 'Robots',
				'canonical'   => 'Canonical',
			];
		}
		$arSites   = \Bitrix\Main\SiteTable::getList()->fetchAll();
		$arSites[] = ['LID' => ''];
		foreach ($arSites as $arSite) {
			$arSiteProps = CFileMan::GetPropstypes($arSite['LID']);
			$needUpdate  = false;
			foreach (array_keys($arNewProps) as $requredPropertyKey) {
				if (!in_array($requredPropertyKey, array_keys($arSiteProps))) {
					$arSiteProps[$requredPropertyKey] = $arNewProps[$requredPropertyKey];
					$needUpdate                       = true;
				}
			}
			if ($needUpdate) {
				$arPropsUpdate = [];
				foreach ($arSiteProps as $propKey => $propValue) {
					$arPropsUpdate[$propKey] = $propValue;
				}
				CFileMan::SetPropstypes($arPropsUpdate, false, $arSite['LID']);
			}
		}
	}

	public static function getLicenseKey()
	{
		$includeUC = $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/classes/general/update_client.php';

		if (!File::isFileExists($includeUC)) {
			return '';
		}
		require_once $includeUC;

		return CUpdateClient::GetLicenseKey();
	}

	public static function getLicenseInfo(): array
	{
		$key = self::getLicenseKey();
		if (empty($key)) {
			return [];
		}

		$arUpdateList = CUpdateClient::GetUpdatesList($errorMessage, 'en', 'Y');
		$arClient     = $arUpdateList['CLIENT'][0]['@'];
		$arLicense    = [];
		if (!empty($arClient) && is_array($arClient)) {
			$arLicense = [
				'key'        => $key,
				'date_to'    => strtotime($arClient['DATE_TO']),
				'partner_id' => $arClient['PARTNER_ID'],
			];
		}

		return $arLicense;
	}

	public static function replaceRenewLink(&$content): void
	{
		if (str_contains($content, '/bitrix/admin/buy_support.php?')) {
			$key     = md5(self::getLicenseKey());
			$content = str_replace(
				'/bitrix/admin/buy_support.php?',
				"https://www.web-axioma.ru/buy-renew/?for={$key}&",
				$content
			);
		}
	}
}
