<?
if(!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true ) die();
$this->setFrameMode(true);

$gridClass = ['ui-cards grid-list grid-list--items grid-list--items-2-from-601 grid-list--normal'];
$gridClass = implode(' ', $gridClass);
?>
<?if(empty($arResult['PROPERTIES']['PHOTOS']['VALUE'])):?>
    <div class="alert alert-warning"><?=GetMessage("ELEMENT_PROPERTY_ERROR")?></div>
<?else:?>
	<div class="<?=$gridClass?>">
		<?foreach($arResult['PROPERTIES']['PHOTOS']['VALUE'] as $photoId):?>
			<?
			$arImage = CFile::GetFileArray($photoId);
			$imageSrc = $arImage['SRC'];
			$imageDescr = $arImage['DESCRIPTION'];
			?>
			<div  class="ui-card grid-list__item ui-card--image-scale color-dark-parent-all outer-rounded-x">
				<div class="ui-card__photo">
					<div class="ui-card__image ui-card__image--ratio-1-21">
						<a class="detail-gallery-big__link popup_link fancy fancy-thumbs cover cover--full" href="<?=$imageSrc;?>" data-fancybox="gallery_fast_view" title="<?=htmlspecialcharsbx($imageDescr)?>">
                            <img src="<?=$imageSrc;?>" class="ui-card__img img shine" alt="<?=($arItem['PREVIEW_PICTURE']['ALT'] ? $arItem['PREVIEW_PICTURE']['ALT'] : $arItem['NAME']);?>" title="<?=($arItem['PREVIEW_PICTURE']['TITLE'] ? $arItem['PREVIEW_PICTURE']['TITLE'] : $arItem['NAME']);?>" />
						</a>
					</div>
				</div>
			</div>
		<?endforeach;?>
	</div>
<?endif;?>
