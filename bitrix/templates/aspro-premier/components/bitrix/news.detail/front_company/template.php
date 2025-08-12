<?if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();?>
<?$this->setFrameMode(true);?>
<?

use \Bitrix\Main\Localization\Loc;?>

<div class="company-item <?=$templateName?>-template">
	<?
	$imagePosition = $arParams['IMAGE_POSITION'];
	$bRegion = (is_array($arParams['REGION']) &&  $arParams['REGION']);
	$bWideBlock = false;
	$bImageOffset = $arParams['IMAGE_OFFSET'] === 'Y';
	$bBordered = $arParams['BORDERED'] === 'Y';
	$bShowImage = $arParams['IMAGE'] === 'Y';

	$bHasUrl = (isset($arResult['DISPLAY_PROPERTIES']['URL']) && strlen($arResult['DISPLAY_PROPERTIES']['URL']['VALUE']));
	$bShowBtn = (isset($arResult['DISPLAY_PROPERTIES']['MORE_BUTTON_TITLE']) && strlen($arResult['DISPLAY_PROPERTIES']['MORE_BUTTON_TITLE']['VALUE']) && $bHasUrl);
	$title = ($arResult['DISPLAY_PROPERTIES']['COMPANY_NAME']['VALUE'] ? $arResult['DISPLAY_PROPERTIES']['COMPANY_NAME']['VALUE'] : $arResult['NAME']);
	if ($bRegion && $arParams['REGION']['PROPERTY_COMPANY_TITLE_VALUE']) {
		$title =  $arParams['REGION']['PROPERTY_COMPANY_TITLE_VALUE'];
	}

	$mainText = $dopText = '';
	if ($arResult['FIELDS']['PREVIEW_TEXT']) {
		$mainText = ($bRegion && $arParams['~REGION']['DETAIL_TEXT'] ? $arParams['~REGION']['DETAIL_TEXT'] : $arResult['PREVIEW_TEXT']);
	}
	if ($arResult['FIELDS']['DETAIL_TEXT'] && $arParams['SHOW_ADDITIONAL_TEXT'] == 'Y') {
		$dopText = ($bRegion && $arParams['~REGION']['PREVIEW_TEXT'] ? $arParams['~REGION']['PREVIEW_TEXT'] : $arResult['DETAIL_TEXT']);
	}

	if ($arParams['IMAGE'] !== "N") {
		$bImage = strlen($arResult['PREVIEW_PICTURE']['SRC']);
		$arImage = ($bImage ? CFile::ResizeImageGet($arResult['PREVIEW_PICTURE']['ID'], array('width' => 2000, 'height' => 2000), BX_RESIZE_IMAGE_PROPORTIONAL_ALT, true) : array());
		$imageSrc = ($bImage ? $arImage['src'] : '');
	}

	$wrapperClass = 'company-front-wrapper relative';

	if ($bShowImage) {
		$wrapperClass .= ' company-image-type';
	}

	$obVideo = new TSolution\Video\Block(
		($arResult['PROPERTIES']['VIDEO_SOURCE']['VALUE_XML_ID'] ?? ''),
		($arResult['PROPERTIES']['VIDEO_SRC']['VALUE'] ?? ''),
		($arResult['PROPERTIES']['VIDEO']['VALUE'] ?? '')
	);
	$templateData['USE_VIDEO'] = $obVideo->isExists;
	?>

	<div class="company-item__wrapper company-item--<?=$arParams['TYPE_BLOCK'];?>">
		<?ob_start();?>
		<h3 class="index-block__title switcher-title">
			<a class="company-item__link dark_link stroke-theme-hover" href="<?=str_replace('//', '/', $arResult['DISPLAY_PROPERTIES']['URL']['VALUE']);?>">
				<span><?=$title;?></span>
			</a>
		</h3>
		<?$topBlockHtml = ob_get_clean();?>

		<?ob_start();?>
			<?if ($bShowBtn):?>
				<div class="line-block line-block--gap line-block--gap-12">
					<a href="<?=str_replace('//', '/', $arResult['DISPLAY_PROPERTIES']['URL']['VALUE']);?>" class="btn btn-default btn-elg">
						<?=$arResult['DISPLAY_PROPERTIES']['MORE_BUTTON_TITLE']['VALUE']?>
					</a>

					<?if (!$imageSrc && $templateData['USE_VIDEO']):?>
						<?=$obVideo->show([
							'BUTTON_CLASS' => 'video-block__play--elg'
						]);?>
					<?endif;?>
				</div>
			<?endif;?>
		<?$buttonHtml = ob_get_clean();?>

		<?ob_start();?>
			<?if ($mainText):?>
				<div class="company-item__text mt mt--20 index-block__preview"><?=$mainText;?></div>
			<?endif;?>
		<?$mainTextHtml = ob_get_clean();?>

		<?ob_start();?>
			<?if ($imageSrc):?>
				<div class="company-item__picture outer-rounded-x" style="background-image: url(<?=$imageSrc?>)">
					<?if ($templateData['USE_VIDEO']):?>
						<?=$obVideo->show([
							'BLOCK_CLASS' => 'video-block--scale video-block--cover',
							'BUTTON_CLASS' => 'video-block__play--circle video-block__play--transparent ml ml--24 mb mb--24'
						]);?>
					<?endif;?>
				</div>
			<?endif;?>
		<?$pictureHtml = ob_get_clean();?>

		<?if (!$bWideBlock):?>
			<div class="maxwidth-theme">
		<?endif;?>

			<div class="flexbox <?=($imagePosition === 'LEFT' ? 'flexbox--direction-row-reverse' : 'flexbox--direction-row')?> gap gap--x <?=$wrapperClass?>">
				<div class="company-item__heading flexbox flexbox--justify-between outer-rounded-x relative <?=($imageSrc ? ' flex-50' : '')?> <?=( $bBordered ? 'bordered' : '')?>">
					<?if ($bWideBlock):?>
						<div class="maxwidth-theme--half">
					<?endif;?>

						<div class="company-item__title">
							<?=$topBlockHtml;?>

							<?if ($mainText && $imageSrc):?>
								<?=$mainTextHtml;?>
							<?endif;?>

							<?if (!$imageSrc && $mainText):?>
								<?=$mainTextHtml;?>
							<?endif;?>
						</div>

					<?if ($bWideBlock):?>
						</div>
					<?endif;?>

					<?=$buttonHtml;?>
				</div>
				<div class="company-item__right<?=$imageSrc ? ' flex-50' : '';?>">
					<?if (!$bWideBlock):?>
						<div class="sticky-block company-item__info">
					<?endif;?>
					
						<?if ($imageSrc):?>
							<div class="<?=($bWideBlock ? 'sticky-block' : '');?> company-item__picture-wrapper">
								<?=$pictureHtml;?>
							</div>
						<?endif;?>

					<?if (!$bWideBlock):?>
						</div>
					<?endif;?>
				</div>
			</div>

		<?if (!$bWideBlock):?>
			</div>
		<?endif;?>
	</div>
</div>