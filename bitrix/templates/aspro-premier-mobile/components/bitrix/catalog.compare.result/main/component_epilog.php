<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
/** @var array $templateData */
/** @var @global CMain $APPLICATION */
global $APPLICATION;

?>
<?
$arExtensions = ['catalog', 'owl_carousel', 'bootstrap.lite', 'tabs', 'chip', 'images'];
if ($arParams['SHOW_RATING'] === 'Y') {
	$arExtensions[] = 'rating';
	$arExtensions[] = 'rate';
}
$arExtensionsMobile = ['counter'];

\TSolution\Extensions::init($arExtensions);
\TSolution\ExtensionsMobile::init($arExtensionsMobile);

$APPLICATION->SetAdditionalCSS(Aspro\Premier\Mobile\General::$solutionPath."/css/owl-styles.css");
?>