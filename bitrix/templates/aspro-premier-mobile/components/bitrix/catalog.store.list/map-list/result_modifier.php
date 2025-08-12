<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

if ($arResult['STORES']) {
	$arTmpItems = $arTmpItems2 = [];
	$arExtFilter = $GLOBALS[$arParams['FILTER_NAME']] ?: [];

	$dbRes = CCatalogStore::GetList(
		['ID' => 'ASC'], 
		array_merge(['ACTIVE' => 'Y'], $arExtFilter), 
		false, 
		false, 
		[
			'ID', 'ADDRESS', 'SORT',
			'SCHEDULE', 'EMAIL',
			'UF_METRO', 'UF_PHONES',
		]
	);
	while ($arStore = $dbRes->Fetch()) {
		$arTmp = [
			'EMAIL' => $arStore['EMAIL'] ?: [],
		];

		$arTmp['METRO'] = TSolution::unserialize($arStore['UF_METRO']) ?: [];
		if ($arTmp['METRO']) {
			$arTmp['METRO_HTML'] = array_reduce($arTmp['METRO'], function($acc, $metro) {
				$acc .= '<span class="metro"><i></i>'.$metro.'</span>';

				return $acc;
			}, '');
		}

		$arTmp['PHONES'] = TSolution::unserialize($arStore['UF_PHONES']) ?: [];
		if ($arTmp['PHONES']) {
			$arTmp['PHONE_HTML'] = array_reduce($arTmp['PHONES'], function($acc, $phone) {
				$acc .= '<div class="value"><a class="no-decoration" rel= "nofollow" href="tel:'.str_replace([' ', ',', '-', '(', ')'], '', $phone).'">'.$phone.'</a></div>';
				return $acc;
			}, '');
		}

		$arTmpItems2[$arStore['ID']] = $arTmp;
	}

	foreach ($arResult['STORES'] as $key => $arItem) {
		if (!isset($arTmpItems2[$arItem['ID']])) {
			continue;
		}

		array_unshift($arTmpItems2[$arItem['ID']]['PHONES'], $arItem['PHONE']);

		$arTmpItems2[$arItem['ID']]['PHONE_HTML'] = 
			'<div class="value"><a class="no-decoration" rel= "nofollow" href="tel:'.str_replace([' ', ',', '-', '(', ')'], '', $arItem['PHONE']).'">'.$arItem['PHONE'].'</a></div>'
			. (string)$arTmpItems2[$arItem['ID']]['PHONE_HTML'];

		$arTmpItems[$key] = array(
			'ID' => $arItem['ID'],
			'NAME' => $arItem['TITLE'],
			'ADDRESS' => $arItem['TITLE'],
			'URL' => $arItem['URL'],
			'EMAIL' => $arTmpItems2[$arItem['ID']]['EMAIL'],
			'SCHEDULE' => htmlspecialcharsBack($arItem['SCHEDULE']),
			'GPS_N' => $arItem['GPS_N'],
			'GPS_S' => $arItem['GPS_S'],
			'PHONE' => $arTmpItems2[$arItem['ID']]['PHONES'],
			'METRO' => $arTmpItems2[$arItem['ID']]['METRO'],
			'PHONE_HTML' => $arTmpItems2[$arItem['ID']]['PHONE_HTML'],
			'METRO_HTML' => $arTmpItems2[$arItem['ID']]['METRO_HTML'],
			'DISPLAY_PROPERTIES' => [
				'METRO' => [
					'NAME' => GetMessage('T_METRO'),
				],
				'SCHEDULE' => [
					'NAME' => GetMessage('T_SCHEDULE'),
				],
				'PHONE' => [
					'NAME' =>  GetMessage('T_PHONE'),
				],
				'EMAIL' => [
					'NAME' => GetMessage('T_EMAIL'),
				]
			]
		);
	}

	$arResult['MAP_ITEMS'] = $arTmpItems;
}
