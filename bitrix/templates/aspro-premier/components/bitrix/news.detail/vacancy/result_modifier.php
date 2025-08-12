<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

$arResult['FORMATED_PROPERTIES'] = [];
foreach ($arResult["DISPLAY_PROPERTIES"] as $code => $arProperty) {
	// linked props
	if ($arProperty['PROPERTY_TYPE'] == 'E' || $arProperty['PROPERTY_TYPE'] == 'G') {
		continue;
	}
	
	$arResult['FORMATED_PROPERTIES'][] = [
		'NAME' => $arProperty['NAME'],
		'VALUE' => match ($code) {
			'SITE' => "<a href='{$arProperty['VALUE']}' target='_blank' rel='nofollow'>{$arProperty['VALUE']}</a>",
			'EMAIL' => "<a href='mailto:{$arProperty['VALUE']}'>{$arProperty['VALUE']}</a>",
			default => (
				is_array($arProperty['VALUE'])
					? implode(', ', $arProperty['VALUE'])
					: $arProperty['VALUE']
			)
		},
	];
}