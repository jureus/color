<?if(!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED!==true)die();?>
<?use \Bitrix\Main\Web\Json;

// need for solution class and variables
if (!include_once($_SERVER['DOCUMENT_ROOT'].SITE_TEMPLATE_PATH.'/vendor/php/solution.php')) {
	die(Json::encode(['error' => 'Error include solution constants']));
}
$arParams['RIGHT_LINK_EXTERNAL'] = true;
?>
<?$APPLICATION->IncludeComponent(
	'aspro:vk.premier',
	$arParams['VIEW_TYPE'],
	Array(
		'COMPOSITE_FRAME_MODE' => $arParams['COMPOSITE_FRAME_MODE'],
		'COMPOSITE_FRAME_TYPE' => $arParams['COMPOSITE_FRAME_TYPE'],
		'API_TOKEN_VK' => $arParams['API_TOKEN_VK'],
		'GROUP_ID_VK' => $arParams['GROUP_ID_VK'],
		'TITLE' => $arParams['TITLE'],
		'SHOW_TITLE' => $arParams['SHOW_TITLE'],
		'TITLE_POSITION' => $arParams['TITLE_POSITION'],
		'VK_TEXT_LENGTH' => $arParams['VK_TEXT_LENGTH'],
		'CACHE_TYPE' => $arParams['CACHE_TYPE'],
		'CACHE_TIME' => $arParams['CACHE_TIME'],
		'CACHE_GROUPS' => $arParams['CACHE_GROUPS'],
		'RIGHT_LINK_EXTERNAL' => $arParams['RIGHT_LINK_EXTERNAL'],
		'MOBILE_SCROLLED' => $arParams['MOBILE_SCROLLED'],
		'MAXWIDTH_WRAP' => $arParams['MAXWIDTH_WRAP'],
		'ELEMENTS_ROW' => $arParams['ELEMENTS_IN_ROW'],
		'BORDERED' => $arParams['BORDERED'],
		'WIDE' => $arParams['WIDE'],
		'OFFSET' => $arParams['OFFSET'],
		'FON' => $arParams['FON'],
	)
);?>