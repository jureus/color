<?
use \Bitrix\Main\Localization\Loc;

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

$context = \Bitrix\Main\Context::getCurrent();
$request = $context->getRequest();
$ajaxBlock = $request->getPost('BLOCK');
$bAjax = $ajaxBlock && $request->getPost('IS_AJAX') == 'Y';

global $arTheme;

if ($bAjax) {
	CModule::includeModule(TSolution::moduleID);
	$arTheme = $APPLICATION->IncludeComponent("aspro:theme.".TSolution::solutionName, "", array(), false);
	Loc::loadMessages(SITE_TEMPLATE_PATH.'/header.php');
}

$arRegion = TSolution\Regionality::getCurrentRegion();
if ($arRegion) {
	$bPhone = (bool)$arRegion['PHONES'];
} else {
	$bPhone = (bool)TSolution::getFrontParametrValue('HEADER_PHONES');
}

$footerType = TSolution::getFrontParametrValue('FOOTER_TYPE');
$footerColor = strtolower(TSolution::getFrontParametrValue('FOOTER_COLOR_'.$footerType));
$footerColorClass = 'footer--color-'.$footerColor.($footerColor === 'dark' ? ' theme-dark' : '');

$bShowSubscribe = TSolution::getFrontParametrValue('FOOTER_TOGGLE_SUBSCRIBE_'.$footerType) === 'Y' && \Bitrix\Main\ModuleManager::isModuleInstalled('subscribe');
$bShowPhone = TSolution::getFrontParametrValue('FOOTER_TOGGLE_PHONE_'.$footerType) === 'Y';
$bShowCallback = TSolution::getFrontParametrValue('FOOTER_TOGGLE_CALLBACK_'.$footerType) === 'Y';
$bShowAddress = TSolution::getFrontParametrValue('FOOTER_TOGGLE_ADDRESS_'.$footerType) === 'Y';
$bShowSocial = TSolution::getFrontParametrValue('FOOTER_TOGGLE_SOCIAL_'.$footerType) === 'Y';
$bShowEmail = TSolution::getFrontParametrValue('FOOTER_TOGGLE_EMAIL_'.$footerType) === 'Y';
$bShowPaySystems = TSolution::getFrontParametrValue('FOOTER_TOGGLE_PAY_SYSTEMS_'.$footerType) === 'Y';
$bShowLang = TSolution::getFrontParametrValue('FOOTER_TOGGLE_LANG_'.$footerType) === 'Y';
$bShowThemeSelector = TSolution::getFrontParametrValue('FOOTER_TOGGLE_THEME_SELECTOR_'.$footerType) === 'Y';
$bShowDeveloper = TSolution::getFrontParametrValue('FOOTER_TOGGLE_DEVELOPER_'.$footerType) === 'Y';
$bShowText = TSolution::getFrontParametrValue('FOOTER_TOGGLE_TEXT_'.$footerType) === 'Y';

$bCallback = TSolution::getFrontParametrValue('SHOW_CALLBACK') === 'Y';
$siteSelectorName = TSolution::getFrontParametrValue('SITE_SELECTOR_NAME');
