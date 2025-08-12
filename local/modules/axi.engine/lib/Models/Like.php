<?php

namespace Axi\Models;

use Axi\Highloadblock;
use Axi\Traits\Singleton;
use Bitrix\Main\Application;
use Bitrix\Main\Service\GeoIp;

class Like
{
	use Singleton;

	public const HL_ID = 2;

	private ?array $arUserLikes = null;
	private ?string $userHash = null;

	public static function toggle($arElementIds): array
	{
		$obLike = Like::getInstance();

		foreach ($arElementIds as $elementId) {
			$arFilter = [
				'UF_USER_HASH' => $obLike->getUserHash(),
				'UF_ENTITY'    => $elementId,
			];
			$arLike   = Highloadblock::getInstance()->getElement(self::HL_ID, $arFilter);
			$arLike['ID'] ? $obLike->remove($arLike['ID']) : $obLike->add($elementId);
		}

		$obLike->arUserLikes = null;

		return Like::getData($arElementIds);
	}

	private function remove($id): void
	{
		Highloadblock::getInstance()->deleteElement(self::HL_ID, $id);
	}

	private function add($elementId): void
	{
		$arFields = [
			'UF_USER_HASH' => $this->getUserHash(),
			'UF_ENTITY'    => $elementId,
		];
		Highloadblock::getInstance()->addElement(self::HL_ID, $arFields);
	}

	public static function getData($arElementIds): array
	{
		$obLike = Like::getInstance();

		$arUserLikes = $obLike->getUserLikes();
		$arResult    = [
			"count" => $obLike->getUserLikesCount(),
			"items" => [],
		];

		foreach ($arElementIds as $elementId) {
			$arResult["items"][] = [
				"id"    => $elementId,
				"liked" => in_array($elementId, $arUserLikes),
			];
		}

		return $arResult;
	}

	private function getUserLikesCount(): int
	{
		if (is_null($this->arUserLikes)) {
			$this->getUserLikes();
		}

		return count($this->arUserLikes);
	}

	private function getUserLikes(): array
	{
		if (is_null($this->arUserLikes)) {
			$arFilter          = ['UF_USER_HASH' => $this->getUserHash()];
			$arLikesRaw        = Highloadblock::getInstance()->getElementList(self::HL_ID, $arFilter);
			$this->arUserLikes = array_column($arLikesRaw, 'UF_ENTITY');
		}

		return $this->arUserLikes;
	}

	private function getUserHash(): string
	{
		if (is_null($this->userHash)) {
			global $USER;
			if ($USER->IsAuthorized()) {
				$salt           = "authorizeduser";
				$this->userHash = md5("{$USER->GetID()}-$salt");
			} else {
				$obServer       = Application::getInstance()->getContext()->getServer();
				$sUserAgent     = $obServer->getUserAgent();
				$ipAddress      = GeoIp\Manager::getRealIp();
				$this->userHash = md5(md5($sUserAgent) . md5($ipAddress));
			}
		}

		return $this->userHash;
	}

	public static function getLikedProductIds(): array
	{
		$obLike = Like::getInstance();

		$arUserLikes = $obLike->getUserLikes();

		$catalogIblockId = Catalog::IBLOCK_ID;
		$sProductPrefix  = "IB_{$catalogIblockId}_";

		$arProductsId = [];
		foreach ($arUserLikes as $userLike) {
			if (mb_substr_count($userLike, $sProductPrefix) > 0) {
				$arProductsId[] = str_replace($sProductPrefix, '', $userLike);
			}
		}

		return $arProductsId;
	}
}
