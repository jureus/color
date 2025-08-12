<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

use \Bitrix\Main\Localization\Loc,
	\Bitrix\Main\Web\Json;

$slideClassList[] = 'review--small flexbox--align-start p p--32';

$slideClassList = TSolution\Utils::implodeClasses($slideClassList);
$sliderClassList = TSolution\Utils::implodeClasses($sliderClassList);

$arOptions['breakpoints'] = [
	601 => [
		'slidesPerView' => 1,
		'freeMode' => false,
	],
	768 => [
		'slidesPerView' => 2,
		'freeMode' => false,
	],
	992 => [
		'slidesPerView' => $arParams['ELEMENTS_IN_ROW'],
		'freeMode' => false,
	],
];
?>
<div class="<?=$sliderClassList;?>" data-plugin-options='<?=Json::encode($arOptions);?>'>
	<div class="swiper-wrapper">
		<?foreach ($arResult['ITEMS'] as $arItem):?>
			<?
			// edit/add/delete buttons for edit mode
			$this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem['IBLOCK_ID'], 'ELEMENT_EDIT'));
			$this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem['IBLOCK_ID'], 'ELEMENT_DELETE'), array('CONFIRM' => Loc::getMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
			
			// preview image
			$bLogoImage = isset($arItem['FIELDS']['DETAIL_PICTURE']) && $arItem['DETAIL_PICTURE']['SRC'];
			$arImageTemp = $bLogoImage
				? $arItem['FIELDS']['DETAIL_PICTURE']
				: (
					(isset($arItem['FIELDS']['PREVIEW_PICTURE']) && $arItem['PREVIEW_PICTURE']['SRC'])
						? $arItem['FIELDS']['PREVIEW_PICTURE']
						: array()
				);
			$bImage = $arImageTemp;
			$nImageID = ($bImage ? $arImageTemp['ID'] : false);
			$arImage = $bImage 
				? (
						$bLogoImage 
							? CFile::GetFileArray($nImageID)
							: CFile::ResizeImageGet($nImageID, array('width' => 56, 'height' => 56), BX_RESIZE_IMAGE_EXACT, true)
					) 
				: array();
			$imageSrc = $bImage 
				? (
					$bLogoImage
						? $arImage['SRC']
						: $arImage['src']
				) 
				: '';
			$imageAlt = $arItem['PREVIEW_PICTURE']['ALT'] ?? Loc::getMessage('AVATAR_OF_CLIENT', ['#NAME#' => $arItem['NAME']]);
			$imageTitle = $arItem['PREVIEW_PICTURE']['TITLE'] ?? Loc::getMessage('AVATAR_OF_CLIENT', ['#NAME#' => $arItem['NAME']]);
			?>

			<div class="<?=$slideClassList;?>" id="<?=$this->GetEditAreaId($arItem['ID']);?>">
				<div class="flexbox flexbox--direction-row gap gap--20 pb pb--32 border-bottom mb mb--32 flex-grow-0 flexbox--column-t991 width-100">
					<?if (strlen($imageSrc)):?>
						<div class="review__image review__image--small <?=$bLogoImage ? 'review__image--contain' : ' rounded';?>">
							<img src="<?=$imageSrc;?>" alt="<?=$imageAlt;?>" title="<?=$imageTitle;?>" loading="lazy" decoding="async" class="review__img img">
						</div>
					<?endif;?>

					<div class="flexbox">
						<div class="flexbox flexbox--direction-row flexbox--justify-between gap gap--16 flex-grow-0">
							<div class="font_20 fw-500 switcher-title link-opacity-color lineclamp-6"><?=$arItem['NAME'];?></div>

							<?if ($bShowRating):?>
								<?$itemRating = $arItem['DISPLAY_PROPERTIES']['RATING']['VALUE'];?>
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

						<?$bPost = !!strlen($arItem['PROPERTIES']['POST']['VALUE'] ?? '');?>
						<?if ($bPost || $arItem['DISPLAY_ACTIVE_FROM']):?>
							<div class="review__info mt mt--6 line-height-0 secondary-color"><?
								if ($bPost):?><span class="category-separator-sibling category-separator-sibling--inline font_13"><?=$arItem['PROPERTIES']['POST']['VALUE'];?></span><?endif;?><?
								if ($bPost || $bDate):?><span class="category-separator"></span><?endif;?><?
								if ($arItem['DISPLAY_ACTIVE_FROM']):?><span class="category-separator-sibling category-separator-sibling--inline font_13"><?=$arItem['DISPLAY_ACTIVE_FROM'];?></span><?endif;?>
							</div>
						<?endif;?>
					</div>
				</div>

				<?if (strlen($arItem['FIELDS']['PREVIEW_TEXT'])):?>
					<div class="font_15 flex-1">
						<div class="lineclamp-6 no-margin-p">
							<?if ($arItem['PREVIEW_TEXT_TYPE'] == 'text'):?>
								<p><?=$arItem['FIELDS']['PREVIEW_TEXT'];?></p>
							<?else:?>
								<?=$arItem['FIELDS']['PREVIEW_TEXT'];?>
							<?endif;?>
						</div>
					</div>
				<?endif;?>
				
				<div class="text-align-start mt mt--16">
					<button class="<?=$moreButtonClassList;?>" data-event="jqm" data-param-id="<?=$arItem['ID'];?>" data-param-type="review" data-name="review"><?=Loc::getMessage('MORE');?></button>
				</div>
			</div>
		<?endforeach;?>
	</div>

	<?/* pagination */?>
	<?if ($countSlides > 1):?>
		<?TSolution\Functions::showBlockHtml([
			'FILE' => 'ui/slider-pagination.php',
			'PARAMS' => [
				'CLASSES' => 'swiper-pagination--dark-light swiper-pagination--short',
			],
		]);?>
	<?endif;?>
	<?/** */?>
</div>