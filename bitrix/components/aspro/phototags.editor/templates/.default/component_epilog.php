<?
use Bitrix\Main\Localization\Loc, 
	Bitrix\Main\Page\Asset,
	Bitrix\Main\UI\Extension;

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

Loc::loadMessages(__FILE__);

Extension::load(['ls', 'popup', 'ui.alerts', 'ui.forms', 'ui.layout-form', 'ui.dialogs.messagebox']);

Asset::getInstance()->addJs($this->__template->__folder.'/vendor/swiper/swiper-bundle.js');
Asset::getInstance()->addCss($this->__template->__folder.'/vendor/swiper/swiper-bundle.min.css');

$APPLICATION->SetTitle(
	Loc::getMessage(
		'ASPRO_PHOTOTAGS_EDITOR_TITLE', [
			'#ELEMENT_NAME#' => htmlspecialcharsbx($arResult['ELEMENT']['NAME']),
		]
	)
);
