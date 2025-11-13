<?php

namespace Axi\Restrictions\Delivery;

use Axi\App;
use Axi\Regionality;
use Bitrix\Sale\Services\Base\Restriction;

class ExcludeDeliverySystem extends Restriction
{
	protected static function extractParams($entity): array
	{
		$shopIdCookie = App::getCookie(Regionality::COOKIE_SELECTED_SHOP_ID);
		return $shopIdCookie !== null ? [$shopIdCookie] : [];
	}

	public static function check($params, array $restrictionParams, $serviceId = 0): bool
	{
		$shopIdCookie = App::getCookie(Regionality::COOKIE_SELECTED_SHOP_ID);

		$allowedValues = [$restrictionParams['allowed_values']] ?? [];

		if (!in_array($shopIdCookie, $allowedValues)) {
			return false;
		}

		return true;
	}

	public static function getClassTitle(): string
	{
		return 'custom: Ограничение доставки по куке пользователя';
	}

	public static function getClassDescription(): string
	{
		return 'custom: Служба доставки будет доступна только если кука магазина совпадает с разрешёнными значениями';
	}


	public static function getParamsStructure($entityId = 0): array
	{
		return [
			'allowed_values' => [
				'TYPE'    => 'STRING',
				'LABEL'   => 'Разрешённые значения куки (Число)',
				'DEFAULT' => '',
			],
		];
	}
}
