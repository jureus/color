<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

//options from \Aspro\Functions\CAsproPremier::showBlockHtml
$arOptions = $arConfig['PARAMS'];

$gallerySetting = $arOptions['gallerySetting'];
$countPhoto = $arOptions['countPhoto'];
$isMoreThanOnePhoto = $arOptions['isMoreThanOnePhoto'];
$bShowSelectOffer = $arOptions['bShowSelectOffer'];
$hasPopupVideo = $arOptions['hasPopupVideo'];

$arResult = $arConfig['ITEM'];
?>
<div class="gallery-wrapper__aspect-ratio-container">

	<?//thumbs ?>
	<?if ($isMoreThanOnePhoto || $bShowSelectOffer || $hasPopupVideo):?>
		<div class="detail-gallery-big-slider-thumbs">
			<div class="gallery-slider-thumb-wrapper">
				<?if ($isMoreThanOnePhoto || $bShowSelectOffer):?>
					<div class="gallery-slider-thumb__container<?=($hasPopupVideo ? ' gallery-slider-thumb__container--with-popup' : '');?><?=(!$isMoreThanOnePhoto && $bShowSelectOffer ? ' hidden' : '');?>">
						<div class="gallery-slider-thumb-button gallery-slider-thumb-button--prev slider-nav swiper-button-prev swiper-button-lock" style="display: none">
							<?= TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH . '/images/svg/arrows.svg#up-lg', 'stroke-dark-light', [
								'WIDTH' => 16,
								'HEIGHT' => 16
							]); ?>
						</div>

						<div class="gallery-slider-thumb js-detail-img-thumb swiper slider-solution gallery-slider-thumb__container--hide-navigation"
							data-size="<?= $countPhoto; ?>"
							data-slide-class-list="<?= $gallerySetting['THUMBS']['SLIDE_CLASS_LIST']; ?>"
							<?if (isset($gallerySetting['THUMBS']['PLUGIN_OPTIONS']) && count($gallerySetting['THUMBS']['PLUGIN_OPTIONS'])):?>
							data-plugin-options='<?= \Bitrix\Main\Web\Json::encode($gallerySetting['THUMBS']['PLUGIN_OPTIONS']); ?>'
							<?endif;?>
						>
							<div class="gallery__thumb-wrapper thumb swiper-wrapper" >
								<?if ($isMoreThanOnePhoto):?>
									<?foreach ($arResult['GALLERY'] as $i => $arImage):?>
										<?$url = $arImage['SMALL']['src'] ? $arImage['SMALL']['src'] : $arImage['SRC'];?>
										<div id="thumb-photo-<?=$i?>" class="<?= $gallerySetting['THUMBS']['SLIDE_CLASS_LIST']; ?>">
											<img class="gallery__picture rounded-x" loading="lazy" src="<?=$url;?>" alt="<?=$arImage['ALT'];?>" title="<?=$arImage['TITLE'];?>"/>
										</div>
									<?endforeach;?>
								<?endif;?>
							</div>
						</div>

						<div class="gallery-slider-thumb-button gallery-slider-thumb-button--next slider-nav swiper-button-next swiper-button-lock" style="display: none">
							<?=TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH . '/images/svg/arrows.svg#down-lg', 'stroke-dark-light', [
								'WIDTH' => 16,
								'HEIGHT' => 16
							]);?>
						</div>
					</div>
				<?endif;?>

				<?if ($hasPopupVideo):?>
					<div class="video-block flexbox--justify-center">
						<a class="video-block__play video-block__play--circle various video_link image dark-color" href="<?=$arResult['POPUP_VIDEO']?>" title="<?=\Bitrix\Main\Localization\Loc::getMessage("VIDEO")?>"></a>
					</div>
				<?endif;?>
			</div>
		</div>
	<?endif;?>

	<?//big images ?>
	<div class="detail-gallery-big-slider-main detail-gallery-big-aspect-wrapper toggle-white-grey-bg">
		<div class="detail-gallery-big-slider big js-detail-img swiper slider-solution slider-solution--show-nav-hover"
			data-slide-class-list="<?= $gallerySetting['MAIN']['SLIDE_CLASS_LIST']; ?> toggle-white-grey-bg"
			<?if (isset($gallerySetting['MAIN']['PLUGIN_OPTIONS']) && count($gallerySetting['MAIN']['PLUGIN_OPTIONS'])):?>
			data-plugin-options='<?= \Bitrix\Main\Web\Json::encode($gallerySetting['MAIN']['PLUGIN_OPTIONS']); ?>'
			<?endif;?>
		>
			<?if ($countPhoto):?>
				<div class="detail-gallery-big-slider__wrapper swiper-wrapper">
					<?foreach ($arResult['GALLERY'] as $i => $arImage):?>
						<?$url = $arImage['BIG']['src'] ? $arImage['BIG']['src'] : $arImage['SRC'];?>
						<div id="big-photo-<?=$i?>" class="<?= $gallerySetting['MAIN']['SLIDE_CLASS_LIST']; ?> toggle-white-grey-bg">
							<a href="<?=$url?>" data-fancybox="gallery" class="detail-gallery-big__link popup_link fancy fancy-thumbs" title="<?=$arImage['TITLE'];?>">
								<img class="detail-gallery-big__picture" loading="lazy" decoding="async" src="<?=$url;?>" alt="<?=$arImage['ALT'];?>"/>
							</a>
						</div>
					<?endforeach;?>
				</div>

				<?TSolution\Functions::showBlockHtml([
					'FILE' => 'ui/slider-navigation.php',
					'PARAMS' => [
						'CLASSES' => 'slider-nav slider-nav--blur',
						'SVG_CLASSES' => 'stroke-use-svg-fff',
					]
				]);?>
			<?else:?>
				<div class="detail-gallery-big-slider__wrapper swiper-wrapper">
					<div class="detail-gallery-big__item detail-gallery-big__item--big detail-gallery-big__item--no-image swiper-slide">
						<span class="detail-gallery-big__link">
							<img class="detail-gallery-big__picture" src="<?=SITE_TEMPLATE_PATH.'/images/svg/noimage_product.svg'?>" data-src="" />
						</span>
					</div>
				</div>
			<?endif;?>
		</div>

		<?TSolution\Functions::showBlockHtml([
			'FILE' => 'ui/slider-pagination.php',
			'PARAMS' => [
				'CLASSES' => 'swiper-pagination--bottom visible-767 swiper-pagination--compact',
			]
		]);?>
	</div>
</div>
