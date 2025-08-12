<?
if(!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true ) die();

$this->setFrameMode(true);
use \Bitrix\Main\Localization\Loc;

$bShowRating = in_array('RATING', $arParams['PROPERTY_CODE']);

// preview image
$bLogoImage = isset($arResult['FIELDS']['DETAIL_PICTURE']) && $arResult['DETAIL_PICTURE']['SRC'];
$arImageTemp = $bLogoImage
	? $arResult['FIELDS']['DETAIL_PICTURE']
	: (
		(isset($arResult['FIELDS']['PREVIEW_PICTURE']) && $arResult['PREVIEW_PICTURE']['SRC'])
			? $arResult['FIELDS']['PREVIEW_PICTURE']
			: array()
	);
$bImage = $arImageTemp;
$nImageID = ($bImage ? $arImageTemp['ID'] : false);
$arImage = $bImage 
	? (
			$bLogoImage 
				? CFile::GetFileArray($nImageID)
				: CFile::ResizeImageGet($nImageID, array('width' => 120, 'height' => 120), BX_RESIZE_IMAGE_EXACT, true)
		) 
	: array();
$imageSrc = $bImage 
	? (
		$bLogoImage
			? $arImage['SRC']
			: $arImage['src']
	) 
	: '';

$imageAlt = $arResult['PREVIEW_PICTURE']['ALT'] ?? Loc::getMessage('AVATAR_OF_CLIENT', ['#NAME#' => $arResult['NAME']]);
$imageTitle = $arResult['PREVIEW_PICTURE']['TITLE'] ?? Loc::getMessage('AVATAR_OF_CLIENT', ['#NAME#' => $arResult['NAME']]);
?>
<div class="review-detail">
	<div class="review-detail__item p p--32">
		<div class="review-detail__item-header flexbox flexbox--direction-row gap gap--20 pb pb--32 border-bottom mb mb--32 flex-grow-0 flexbox--column-t991">
			<?if (strlen($imageSrc)):?>
				<div class="review__image review__image--small <?=$bLogoImage ? 'review__image--contain' : ' rounded';?>">
					<img src="<?=$imageSrc;?>" alt="<?=$imageAlt;?>" title="<?=$imageTitle;?>" loading="lazy" decoding="async" class="review__img img">
				</div>
			<?endif;?>

			<div class="flexbox">
				<div class="flexbox flex-grow-0 flexbox--direction-row gap gap--16">
					<div class="font_20 fw-500 lineclamp-3"><?=$arResult['NAME'];?></div>

					<?if ($bShowRating):?>
						<?$itemRating = $arResult['DISPLAY_PROPERTIES']['RATING']['VALUE'];?>
						<?if ($itemRating):?>
							<?TSolution\Functions::showBlockHtml([
								'FILE' => 'ui/rating-progressbar.php',
								'PARAMS' => [
									'STATIC' => true,
									'RATING' => $itemRating,
								],
							]);?>
						<?endif;?>
					<?endif;?>
				</div>

				<?$bPost = !!strlen($arResult['PROPERTIES']['POST']['VALUE'] ?? '');?>
				<?if ($bPost || $arResult['DISPLAY_ACTIVE_FROM']):?>
					<div class="review__info mt mt--6 line-height-0 secondary-color"><?
						if ($bPost):?><span class="category-separator-sibling category-separator-sibling--inline font_13"><?=$arResult['PROPERTIES']['POST']['VALUE'];?></span><?endif;?><?
						if ($bPost || $bDate):?><span class="category-separator"></span><?endif;?><?
						if ($arResult['DISPLAY_ACTIVE_FROM']):?><span class="category-separator-sibling category-separator-sibling--inline font_13"><?=$arResult['DISPLAY_ACTIVE_FROM'];?></span><?endif;?>
					</div>
				<?endif;?>
			</div>
		</div>

		<div class="review-detail__item-separator"></div>

		<?if ($arResult['PREVIEW_TEXT'] && strlen($arResult['PREVIEW_TEXT'])):?>
			<div class="review-detail__item-bottom font_15">
				<?if ($arResult['PREVIEW_TEXT_TYPE'] == 'text'):?>
					<p><?=$arResult['PREVIEW_TEXT'];?></p>
				<?else:?>
					<?=$arResult['PREVIEW_TEXT'];?>
				<?endif;?>
			</div>
		<?endif;?>
	</div>
</div>