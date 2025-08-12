<?
use Bitrix\Main\Localization\Loc,
	CPremier as Solution;

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();
Loc::loadMessages(__FILE__);

$arComponentParameters['PARAMETERS'] = [];

$bSaleMode = Solution::isSaleMode();

if ($bSaleMode) {
	$statusList = [];
	$listStatusNames = \Bitrix\Sale\OrderStatus::getAllStatusesNames(LANGUAGE_ID);
	foreach ($listStatusNames as $key => $data) {
		$statusList[$key] = $data;
	}
}

$arComponentParameters = [
	'GROUPS' => [
		'MAIN' => [
			'NAME' => Loc::getMessage('T_SPOF_GROUP_MAIN'),
			'SORT' => '100',
		],
		'STATUSES' => [
			'NAME' => Loc::getMessage('T_SPOF_GROUP_STATUSES'),
			'SORT' => '100',
		],
	],
	'PARAMETERS' => [
		'BY_STATUS' => [
			'NAME' => Loc::getMessage('T_SPOF_BY_STATUS'),
			'TYPE' => 'CHECKBOX',
			'DEFAULT' => 'Y',
			'PARENT' => 'MAIN',
			'REFRESH' => 'Y',
		],
		'BY_PAYED' => [
			'NAME' => Loc::getMessage('T_SPOF_BY_PAYED'),
			'TYPE' => 'CHECKBOX',
			'DEFAULT' => 'Y',
			'PARENT' => 'MAIN',
		],
		'BY_YEAR' => [
			'NAME' => Loc::getMessage('T_SPOF_BY_YEAR'),
			'TYPE' => 'CHECKBOX',
			'DEFAULT' => 'Y',
			'PARENT' => 'MAIN',
		],
	],
];

if ($bSaleMode) {
	if ($arCurrentValues['BY_STATUS'] !== 'N') {
		$arComponentParameters['GROUPS']['STATUSES'] = [
			'NAME' => Loc::getMessage('T_SPOF_GROUP_STATUSES'),
			'SORT' => '100',
		];

		$arComponentParameters['PARAMETERS'] = array_merge(
			$arComponentParameters['PARAMETERS'],
			[
				'HIDE_STATUSES' => [
					'NAME' => Loc::getMessage('T_SPOF_HIDE_STATUSES'),
					'TYPE' => 'LIST',
					'VALUES' => $statusList,
					'MULTIPLE' => 'Y',
					'DEFAULT' => [],
					'PARENT' => 'STATUSES',
					'SIZE' => 5,
				],
			]
		);
	}
}
