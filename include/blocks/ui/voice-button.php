<?
if(!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true ) die();

//options from \Aspro\Functions\CAsproPremier::showBlockHtml
$arOptions = $arConfig['PARAMS'];

$classList = ['btn--no-btn-appearance btn--no-ripple fill-dark-light-block'];
if ($arOptions['CLASS']) {
	$classList[] = $arOptions['CLASS'];
}

$classList = TSolution\Utils::implodeClasses($classList);
?>

<button type="button" class="media-device media-device--fill <?=$classList;?>" title="<?=$arOptions['TITLE'];?>">
	<?=TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH . '/images/svg/header_icons.svg#microphone', 'media-device__icon wrapper', [
		'WIDTH' => 16, 
		'HEIGHT' => 18
	]);?>
	<?=TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH . '/images/svg/header_icons.svg#microphone-active', 'media-device__icon-active wrapper', [
		'WIDTH' => 16, 
		'HEIGHT' => 18
	]);?>
</button>