<?php

namespace Axi\Sale\Restrictions;

use Bitrix\Main\Engine\CurrentUser;
use Bitrix\Main\GroupTable;
use Bitrix\Sale\Internals\Entity;
use Bitrix\Sale\Services\Base\Restriction;

class ForUserGroup extends Restriction
{
	public static function getClassTitle(): string
	{
		return 'custom: доступно для групп пользователей';
	}

	public static function getClassDescription(): string
	{
		return 'custom: Будет доступно только для указанных групп пользователей';
	}

	public static function getParamsStructure($entityId = 0): array
	{
		$arUserGroups = [];
		$obUserGroups = GroupTable::getList([
			'select' => ['ID', 'NAME'],
		]);
		while ($arGroup = $obUserGroups->fetch()) {
			$arUserGroups[$arGroup['ID']] = "[{$arGroup['ID']}] {$arGroup['NAME']}";
		}

		return [
			"USER_GROUPS" => [
				'TYPE'     => 'ENUM',
				'MULTIPLE' => 'Y',
				'LABEL'    => 'Группы пользователей',
				'OPTIONS'  => $arUserGroups,
			],
		];
	}

	protected static function extractParams(Entity $entity)
	{
		$user = CurrentUser::get();

		if (empty($user)) {
			return [];
		}

		return $user->getUserGroups();
	}

	public static function check($params, array $restrictionParams, $serviceId = 0): bool
	{
		if (empty($params)) {
			return false;
		}

		if (empty($restrictionParams['USER_GROUPS'])) {
			return true;
		}

		$arIntersect = array_intersect($params, $restrictionParams['USER_GROUPS']);
		if (!empty($arIntersect)) {
			return true;
		}

		return false;
	}
}
