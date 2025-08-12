<?
if(!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

if(!isset($arParams['CACHE_TIME']))
	$arParams['CACHE_TIME'] = 36000000;

$arFrontParametrs = TSolution::GetFrontParametrsValues(SITE_ID);
$arParams['ITEMS_GAP'] = $arParams['ITEMS_GAP'] ?: '16';

if($this->StartResultCache(false, array(($arParams['CACHE_GROUPS'] === 'N'? false : $USER->GetGroups()), $arResult['ITEMS'], $bUSER_HAVE_ACCESS, $arNavigation))){
	$this->SetResultCacheKeys(array(
		'SOCIAL_VK',
		'SOCIAL_FACEBOOK',
		'SOCIAL_TWITTER',
		'SOCIAL_INSTAGRAM',
		'SOCIAL_TELEGRAM',
		'SOCIAL_ODNOKLASSNIKI',
		'SOCIAL_YOUTUBE',
		'SOCIAL_MAIL',
		'SOCIAL_ZEN',
		'SOCIAL_VIBER',
		'SOCIAL_WHATS',
		'SOCIAL_TIKTOK',
		'SOCIAL_PINTEREST',
		'SOCIAL_SNAPCHAT',
		'SOCIAL_LINKEDIN',
		'SOCIAL_ASPRO_LINK',
		'SOCIAL_RUTUBE',
	));

	$arResult['ITEMS'] = array(
		"SOCIAL_VK" => array(
			'VALUE' => $arFrontParametrs['SOCIAL_VK'],
			'ICON_CLASS' => 'vkontakte',
		),
		"SOCIAL_FACEBOOK" => array(
			'VALUE' => $arFrontParametrs['SOCIAL_FACEBOOK'],
			'ICON_CLASS' => 'facebook',
		),
		"SOCIAL_TWITTER" => array(
			'VALUE' => $arFrontParametrs['SOCIAL_TWITTER'],
			'ICON_CLASS' => 'twitter',
		),
		"SOCIAL_INSTAGRAM" => array(
			'VALUE' => $arFrontParametrs['SOCIAL_INSTAGRAM'],
			'ICON_CLASS' => 'instagram',
		),
		"SOCIAL_TELEGRAM" => array(
			'VALUE' => $arFrontParametrs['SOCIAL_TELEGRAM'],
			'ICON_CLASS' => 'telegram',
		),
		"SOCIAL_YOUTUBE" => array(
			'VALUE' => $arFrontParametrs['SOCIAL_YOUTUBE'],
			'ICON_CLASS' => 'youtube',
		),
		"SOCIAL_ODNOKLASSNIKI" => array(
			'VALUE' => $arFrontParametrs['SOCIAL_ODNOKLASSNIKI'],
			'ICON_CLASS' => 'odnoklassniki',
		),
		"SOCIAL_MAIL" => array(
			'VALUE' => $arFrontParametrs['SOCIAL_MAIL'],
			'ICON_CLASS' => 'mymailru',
		),
		"SOCIAL_TIKTOK" => array(
			'VALUE' => $arFrontParametrs['SOCIAL_TIKTOK'],
			'ICON_CLASS' => 'tiktok',
		),
		"SOCIAL_VIBER" => array(
			'VALUE' => $arFrontParametrs['SOCIAL_VIBER'],
			'ICON_CLASS' => 'viber',
			'CUSTOM_DESKTOP' => $arFrontParametrs['SOCIAL_VIBER_CUSTOM_DESKTOP'],
			'CUSTOM_MOBILE' => $arFrontParametrs['SOCIAL_VIBER_CUSTOM_MOBILE'],
		),
		"SOCIAL_WHATS" => array(
			'VALUE' => $arFrontParametrs['SOCIAL_WHATS'],
			'ICON_CLASS' => 'whatsapp',
			'CUSTOM_DESKTOP' => $arFrontParametrs['SOCIAL_WHATS_CUSTOM'],
			'ADD_TEXT' => $arFrontParametrs['SOCIAL_WHATS_TEXT'],
		),
		"SOCIAL_ZEN" => array(
			'VALUE' => $arFrontParametrs['SOCIAL_ZEN'],
			'ICON_CLASS' => 'yandex-zen',
		),
		"SOCIAL_PINTEREST" => array(
			'VALUE' => $arFrontParametrs['SOCIAL_PINTEREST'],
			'ICON_CLASS' => 'pinterest',
		),
		"SOCIAL_SNAPCHAT" => array(
			'VALUE' => $arFrontParametrs['SOCIAL_SNAPCHAT'],
			'ICON_CLASS' => 'snapchat',
		),
		"SOCIAL_LINKEDIN" => array(
			'VALUE' => $arFrontParametrs['SOCIAL_LINKEDIN'],
			'ICON_CLASS' => 'linkedin',
		),
		"SOCIAL_ASPRO_LINK" => array(
			'VALUE' => $arFrontParametrs['SOCIAL_ASPRO_LINK'],
			'ICON_CLASS' => 'aspro-link',
		),
		"SOCIAL_RUTUBE" => array(
			'VALUE' => $arFrontParametrs['SOCIAL_RUTUBE'],
			'ICON_CLASS' => 'rutube',
		),
	);

	$this->IncludeComponentTemplate();
}
?>
