<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);

use \Bitrix\Main\Localization\Loc;

$title = ($arResult['DISPLAY_PROPERTIES']['COMPANY_NAME']['VALUE'] ? $arResult['DISPLAY_PROPERTIES']['COMPANY_NAME']['VALUE'] : $arResult['NAME']);
if ($bRegion && $arParams['REGION']['PROPERTY_COMPANY_TITLE_VALUE']) {
	$title =  $arParams['REGION']['PROPERTY_COMPANY_TITLE_VALUE'];
}
$mainText = $dopText = '';
if ($arResult['FIELDS']['PREVIEW_TEXT']) {
	$mainText = ($bRegion && $arParams['~REGION']['DETAIL_TEXT'] ? $arParams['~REGION']['DETAIL_TEXT'] : $arResult['PREVIEW_TEXT']);
}
if ($arParams['IMAGE'] !== "N") {
	$bImage = strlen($arResult['PREVIEW_PICTURE']['SRC']);
	$arImage = ($bImage ? CFile::ResizeImageGet($arResult['PREVIEW_PICTURE']['ID'], array('width' => 2000, 'height' => 2000), BX_RESIZE_IMAGE_PROPORTIONAL_ALT, true) : array());
	$imageSrc = ($bImage ? $arImage['src'] : '');
}
$bHasUrl = (isset($arResult['DISPLAY_PROPERTIES']['URL']) && strlen($arResult['DISPLAY_PROPERTIES']['URL']['VALUE']));
$bShowBtn = (isset($arResult['DISPLAY_PROPERTIES']['MORE_BUTTON_TITLE']) && strlen($arResult['DISPLAY_PROPERTIES']['MORE_BUTTON_TITLE']['VALUE']) && $bHasUrl);
$isCentered = $arParams['IS_CENTERED'] === 'Y';

$obVideo = new TSolution\Video\Block(
	($arResult['PROPERTIES']['VIDEO_SOURCE']['VALUE_XML_ID'] ?? ''),
	($arResult['PROPERTIES']['VIDEO_SRC']['VALUE'] ?? ''),
	($arResult['PROPERTIES']['VIDEO']['VALUE'] ?? '')
);
$templateData['USE_VIDEO'] = $obVideo->isExists;
?>

<?ob_start();?>
	<?if ($bShowBtn):?>
		<div class="line-block line-block--gap line-block--gap-12">
			<a href="<?=str_replace('//', '/', $arResult['DISPLAY_PROPERTIES']['URL']['VALUE']);?>" class="btn btn-default btn--no-ripple">
				<?=$arResult['DISPLAY_PROPERTIES']['MORE_BUTTON_TITLE']['VALUE']?>
			</a>

			<?if (!$imageSrc && $templateData['USE_VIDEO']):?>
				<?=$obVideo->show([
					'BUTTON_CLASS' => 'video-block__play--sm',
				]);?>
			<?endif;?>
		</div>
	<?endif;?>
<?$buttonHtml = ob_get_clean();?>

<div class="company-item <?=$templateName?>-template">
	<div class="maxwidth-theme">
		<div class="text-block<?=$isCentered ? ' text-block--centered-column' : '';?>">
			<div class="text-block__info">
				<a href="<?=str_replace('//', '/', $arResult['DISPLAY_PROPERTIES']['URL']['VALUE']);?>" class="font_28 dark_link switcher-title"><?=$title;?></a>
				<div class="mt mt--20"><?=$mainText;?></div>
			</div>
			<?=$buttonHtml;?>
		</div>
		
		<?if ($imageSrc):?>
			<div class="about image-rounded-x about--free-height mt mt--40">
				<img src="<?=$imageSrc;?>" alt="" title="" loading="lazy" decoding="async" class="about__bg">
				<?if ($templateData['USE_VIDEO']):?>
					<?=$obVideo->show([
						'BLOCK_CLASS' => 'video-block--center video-block--scale video-block--cover',
						'BUTTON_CLASS' => 'video-block__play--circle video-block__play--xl video-block__play--transparent ml ml--24 mb mb--24'
					]);?>
				<?endif;?>
			</div>
		<?endif;?>
	</div>
</div>