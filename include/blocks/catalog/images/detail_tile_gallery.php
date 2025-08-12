<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

//options from \Aspro\Functions\CAsproPremier::showBlockHtml
$arOptions = $arConfig['PARAMS'];
$arParams = $arOptions['arParams'];

$countPhoto = $arOptions['countPhoto'];
$countVisiblePhoto = 4;
$hasPopupVideo = $arOptions['hasPopupVideo'];

$arResult = $arConfig['ITEM'];
?>
<?if ($countPhoto):?>
	<div class="grid-list grid-list--items grid-list--items-2 gap gap--4 mobile-scrolled mobile-scrolled--items-2 mobile-offset1 js-detail-img" data-count-visible-photo="<?=$countVisiblePhoto;?>" data-more-gallery="<?=GetMessage('SHOW_MORE_GALLERY')?>">
		<?$gallerySalt = \Bitrix\Main\Security\Random::getInt();?>
		<?foreach ($arResult['GALLERY'] as $i => $arImage):?>
			<?$url = $arImage['BIG']['src'] ? $arImage['BIG']['src'] : $arImage['SRC'];?>
			<?$isFirstImage = !$i;?>
			<?
			$wrapperClasses = ['detail-gallery-big-aspect-wrapper detail-gallery-big__item toggle-white-grey-bg image-rounded-x overflow-block'];
			if ($isFirstImage) {
				$wrapperClasses[] = 'swiper-slide-active';
			}
			if (++$i > $countVisiblePhoto) {
				$wrapperClasses[] = 'hidden';
			}
			$wrapperClass = TSolution\Utils::implodeClasses($wrapperClasses);
			?>
			<div class="<?=$wrapperClass;?>">
				<a href="<?=$url?>" data-fancybox="gallery_<?=$gallerySalt;?>" class="detail-gallery-big__link popup_link fancy fancy-thumbs" title="<?=$arImage['TITLE'];?>">
					<img class="detail-gallery-big__picture object-fit-cover" loading="lazy" decoding="async" src="<?=$url;?>" alt="<?=$arImage['ALT'];?>"/>
				</a>

				<?if ($hasPopupVideo && $isFirstImage):?>
					<div class="video-block video-block--absolute video-block--bottom-left ml ml--12 mb mb--12">
						<a class="video-block__play video-block__play--circle various video_link image dark-color" href="<?=$arResult['POPUP_VIDEO']?>" title="<?=\Bitrix\Main\Localization\Loc::getMessage("VIDEO")?>"></a>
					</div>
				<?endif;?>
			</div>
		<?endforeach;?>
		<?if ($countPhoto > $countVisiblePhoto):?>
			<div class="show-more-gallery"><button type="button" class="btn btn-default btn-transparent-bg show-more-gallery__btn"><?=GetMessage('SHOW_MORE_GALLERY');?></button></div>
		<?endif?>
	</div>
<?else:?>
	<div class="detail-gallery-big__item detail-gallery-big__item--no-image centered toggle-white-grey-bg overflow-block image-rounded-x">
		<img class="detail-gallery-big__picture" src="<?=SITE_TEMPLATE_PATH.'/images/svg/noimage_product.svg'?>" data-src=""/>
		<?if ($hasPopupVideo):?>
			<div class="video-block video-block--absolute video-block--bottom-left ml ml--12 mb mb--12">
				<a class="video-block__play video-block__play--circle various video_link image dark-color" href="<?=$arResult['POPUP_VIDEO']?>" title="<?=\Bitrix\Main\Localization\Loc::getMessage("VIDEO")?>"></a>
			</div>
		<?endif;?>
	</div>
<?endif;?>