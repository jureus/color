<?
include_once('const.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/prolog_before.php');
if(\Bitrix\Main\Loader::includeModule('aspro.popup')){
	$APPLICATION->IncludeComponent(
		"aspro:marketing.popup", 
		"premier", 
		array(
			'SHOW_FORM' => 'Y'
		),
		false, array('HIDE_ICONS' => 'Y')
	);
}
?>
<span class="jqmClose top-close fill-grey-hover" onclick="window.b24form = false;" title="<?=\Bitrix\Main\Localization\Loc::getMessage('CLOSE_BLOCK');?>"><?=CPremier::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/header_icons.svg#close-14-14', '', ['WIDTH' => 14,'HEIGHT' => 14]);?></span>
