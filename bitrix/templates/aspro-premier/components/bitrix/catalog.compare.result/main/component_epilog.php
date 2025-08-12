<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
/** @var array $templateData */
/** @var @global CMain $APPLICATION */
global $APPLICATION;

?>
<?
$arExtensions = ['catalog', 'owl_carousel', 'chip'];
if (1 || $arParams['SHOW_RATING'] === 'Y') {
	$arExtensions[] = 'rating';
	$arExtensions[] = 'rate';
}
\TSolution\Extensions::init($arExtensions);

$APPLICATION->SetAdditionalCSS(SITE_TEMPLATE_PATH.'/css/owl-styles.css');
?>