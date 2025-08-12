<?if(!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();?>
<?$this->setFrameMode(true);?>

<?if($arResult['ITEMS']):?>
	<?
	$bNarrow = $arParams['WIDE'] !== 'Y';
	$bItemOffset = $arParams['ITEMS_OFFSET'] === 'Y';

	$bMaxWidthWrap = (
        !isset($arParams['MAXWIDTH_WRAP']) ||
        (isset($arParams['MAXWIDTH_WRAP']) && $arParams['MAXWIDTH_WRAP'] !== "N")
    );

	$bMobileScrolledItems = (
		!isset($arParams['MOBILE_SCROLLED']) || 
		(isset($arParams['MOBILE_SCROLLED']) && $arParams['MOBILE_SCROLLED'])
	);
	
	$elementsInRow = 4;
	$gridClass = ['ui-cards grid-list'];
	$gridClass[] = \TSolution\Functions::getGridClassByCount(['992', '1200'], $elementsInRow);
	
	if ($bMobileScrolledItems) {
		$gridClass[] = 'mobile-scrolled mobile-offset mobile-scrolled--items-2';
	} else {
		$gridClass[] = 'grid-list--normal';
	}

	$itemClass = ['ui-card grid-list__item cover'];
	$imageClass = ['ui-card__image height-100'];
	$infoClass = ['ui-card__info flexbox  ui-card__info--absolute'];
	$tagsClass = ['flexbox flexbox--direction-row flexbox--wrap gap gap--8 mt mt--16 relative'];

	if ($arParams['TEXT_POSITION'] === 'CENTER') {
		$infoClass[] = 'centered';
		$tagsClass[] = 'flexbox--justify-center';
	}

	$fontClass = 'font_20';

	$arColumnSpan = [
		'100' => '4',
		'75' => '3',
		'50' => '2',
	];

	if ($bItemOffset) {
		$itemClass[] = 'outer-rounded-x';
	} else {
		$gridClass[] = 'gap';
	}

	$gridClass = implode(' ', $gridClass);
	$infoClass = implode(' ', $infoClass);
	$tagsClass = implode(' ', $tagsClass);
	$itemClass = implode(' ', $itemClass);
	$imageClass = implode(' ', $imageClass);
	?>

	<div class="banners-with-text-list <?=$templateName?>-template">
		<?if($bNarrow):?>
			<div class="maxwidth-theme">
		<?elseif ($bItemOffset):?>
			<div class="maxwidth-theme maxwidth-theme--no-maxwidth">
		<?endif;?>

			<div class="ui-cards <?=$gridClass?>">
				<?foreach ($arResult['ITEMS'] as $arItem) {
					$bItemType = $arItem['PROPERTIES']['TYPE_BLOCK']['VALUE_XML_ID'] ?: '25';
					$columnSpan = !empty($arColumnSpan[$bItemType]) ? $arColumnSpan[$bItemType] : '';

					$this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem['IBLOCK_ID'], 'ELEMENT_EDIT'));
					$this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem['IBLOCK_ID'], 'ELEMENT_DELETE'), array('CONFIRM' => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
					$bUrl = (isset($arItem['DISPLAY_PROPERTIES']['URL']) && $arItem['DISPLAY_PROPERTIES']['URL']['VALUE']);
					$sUrl = ($bUrl ? str_replace('//', '/', $arItem['DISPLAY_PROPERTIES']['URL']['VALUE']) : '');
					$pictureSrc = !empty($arItem['PREVIEW_PICTURE']['SRC']) ? $arItem['PREVIEW_PICTURE']['SRC'] : SITE_TEMPLATE_PATH.'/images/svg/noimage_content.svg';
					?>
					<?ob_start();?>
						<?if($sUrl):?>
							<a class="ui-card__link" href="<?=$sUrl?>"></a>
						<?endif;?>
					<?$linkHtml = ob_get_clean();?>
					<div class="<?=$itemClass?> <?=$bUrl ? 'ui-card--image-scale' : ''?> <?=$columnSpan ? 'grid-column-span grid-column-span--'.$columnSpan : ''?>" id="<?=$this->GetEditAreaId($arItem['ID']);?>">
						<?=$linkHtml?>
						<div class="<?=$imageClass?> <?=$columnSpan ? 'ui-card__image--masonry-high-span-'.$columnSpan : 'ui-card__image--masonry-high'?>">
							<img src="<?=$pictureSrc;?>" class="ui-card__img img <?=($sUrl ? ' shine' : '');?>" alt="<?=($arItem['PREVIEW_PICTURE']['ALT'] ? $arItem['PREVIEW_PICTURE']['ALT'] : $arItem['NAME']);?>" title="<?=($arItem['PREVIEW_PICTURE']['TITLE'] ? $arItem['PREVIEW_PICTURE']['TITLE'] : $arItem['NAME']);?>" />
						</div>
						<div class="<?=$infoClass?>">
							<?if($arItem['DISPLAY_PROPERTIES']['TOP_TEXT'] && $arItem['DISPLAY_PROPERTIES']['TOP_TEXT']['VALUE']):?>
								<div class="font_13 color_light color_light--opacity lineclamp-2 mb mb--8 relative z-index-1"><?=$arItem['DISPLAY_PROPERTIES']['TOP_TEXT']['VALUE'];?></div>
							<?endif;?>
							
							<?if($sUrl):?>
								<a class="<?=$fontClass?> color_light fw-500 no-decoration lineclamp-2 mb mb--auto relative z-index-1" href="<?=$sUrl?>">
							<?else:?>
								<div class="<?=$fontClass?> color_light fw-500 lineclamp-2 mb mb--auto relative z-index-1">
							<?endif;?>
								<?=$arItem['NAME'];?>
							<?if($sUrl):?>
								</a>
							<?else:?>
								</div>
							<?endif;?>
							

							<?if($arItem['TAGS']):?>
								<div class="<?=$tagsClass?>">
									<?foreach($arItem['TAGS'] as $arTags):?>
										<?if($arTags['UF_LINK']):?>
											<a class="chip chip--transparent chip--white-hover z-index-2" href="<?=$arTags['UF_LINK']?>">
										<?else:?>
											<span class="chip chip--transparent chip--white-hover z-index-2">
										<?endif;?>
											<span class="chip__label font_14">
												<?=$arTags['UF_NAME'];?>
											</span>
										<?if($arTags['UF_LINK']):?>
											</a>
										<?else:?>
											</span>
										<?endif;?>
									<?endforeach;?>
								</div>
							<?endif;?>
							<?=$linkHtml?>
						</div>
						
					</div>
				<?}?>
			</div>

		<?if($bNarrow || $bItemOffset):?>
			</div>
		<?endif;?>

	</div>
<?endif;?>