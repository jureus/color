<?if(!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();?>
<?$this->setFrameMode(true);?>

<?if($arResult['ITEMS']):?>
	<?
	$bNarrow = $arParams['WIDE'] !== 'Y';
	$bItemOffset = $arParams['ITEMS_OFFSET'] !== 'N';
	$bOneElement = $arParams['ELEMENTS_ROW'] == 1 && count($arResult['ITEMS']) === 1;

	$bMaxWidthWrap = (
        !isset($arParams['MAXWIDTH_WRAP']) ||
        (isset($arParams['MAXWIDTH_WRAP']) && $arParams['MAXWIDTH_WRAP'] !== "N")
    );

	$bMobileScrolledItems = (
		!isset($arParams['MOBILE_SCROLLED']) || 
		(isset($arParams['MOBILE_SCROLLED']) && $arParams['MOBILE_SCROLLED'])
	);
	
	$gridClass = ['grid-list row-gap row-gap--40'];
	$gridClass[] = \TSolution\Functions::getGridClassByCount(['992', '1200'], $arParams['ELEMENTS_ROW']);
	
	
	if (!$bOneElement && $bMobileScrolledItems) {
		$gridClass[] = 'mobile-scrolled mobile-offset mobile-scrolled--items-2';
	} else {
		$gridClass[] = 'grid-list--normal';
	}

	$itemClass = ['ui-card grid-list__item'];
	$imageClass = ['ui-card__image image-rounded-x'];
	$infoClass = ['ui-card__info flexbox mt mt--16'];
	$tagsClass = ['flexbox flexbox--direction-row flexbox--wrap gap gap--8 mt mt--16 flex-grow-0 relative'];

	if ($arParams['TEXT_POSITION'] === 'CENTER') {
		$infoClass[] = 'centered';
		$tagsClass[] = 'flexbox--justify-center';
	}

	$itemClass[] = 'color-dark-parent-all';

	$fontClass = 'font_20';
	$bUseImageScale = true;
	if ($arParams['ELEMENTS_ROW'] == 1) {
		$fontClass = 'font_28';
		$imageClass[] = 'ui-card__image--banner-ratio-full-width';
		$bUseImageScale = false;
	} elseif ($arParams['ELEMENTS_ROW'] == 2) {
		$fontClass = 'font_24';
		$imageClass[] = 'ui-card__image--ratio-1-21';
	} elseif ($arParams['ELEMENTS_ROW'] == 3) {
		$fontClass = 'font_20';
		$imageClass[] = 'ui-card__image--ratio-1';
	} elseif ($arParams['ELEMENTS_ROW'] == 4) {
		$fontClass = 'font_18';
		$imageClass[] = 'ui-card__image--ratio-0-891';
	}

	$gridClass = implode(' ', $gridClass);
	$tagsClass = implode(' ', $tagsClass);
	$itemClass = implode(' ', $itemClass);
	$infoClass = implode(' ', $infoClass);
	$imageClass = implode(' ', $imageClass);
	?>

	<div class="banners-img-with-text-list <?=$templateName?>-template">
		<?if($bNarrow):?>
			<div class="maxwidth-theme">
		<?elseif ($bItemOffset):?>
			<div class="maxwidth-theme maxwidth-theme--no-maxwidth">
		<?endif;?>

			<div class="ui-cards <?=$gridClass?>">
				<?foreach ($arResult['ITEMS'] as $arItem) {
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
					<div class="<?=$itemClass?> <?=$bUrl && $bUseImageScale ? 'ui-card--image-scale' : ''?>" id="<?=$this->GetEditAreaId($arItem['ID']);?>">
						<div class="<?=$imageClass?>">
							<?=$linkHtml?>
							<img src="<?=$pictureSrc;?>" class="ui-card__img img <?=($sUrl ? ' shine' : '');?>" alt="<?=($arItem['PREVIEW_PICTURE']['ALT'] ? $arItem['PREVIEW_PICTURE']['ALT'] : $arItem['NAME']);?>" title="<?=($arItem['PREVIEW_PICTURE']['TITLE'] ? $arItem['PREVIEW_PICTURE']['TITLE'] : $arItem['NAME']);?>" />
						</div>
						<div class="<?=$infoClass?>">
							<?if($arItem['DISPLAY_PROPERTIES']['TOP_TEXT'] && $arItem['DISPLAY_PROPERTIES']['TOP_TEXT']['VALUE']):?>
								<div class="font_13 lineclamp-2 mb mb--6 relative z-index-1"><?=$arItem['DISPLAY_PROPERTIES']['TOP_TEXT']['VALUE'];?></div>
							<?endif;?>
							
							<?if($sUrl):?>
								<a class="<?=$fontClass?> dark_link color-dark-target fw-500 lineclamp-2 mb mb--auto relative z-index-1" href="<?=$sUrl?>">
							<?else:?>
								<div class="<?=$fontClass?> fw-500 lineclamp-2 mb mb--auto relative z-index-1">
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
											<a class="chip chip--transparent bordered z-index-2" href="<?=$arTags['UF_LINK']?>">
										<?else:?>
											<span class="chip chip--transparent bordered z-index-2">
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
						</div>
					</div>
				<?}?>
			</div>

		<?if($bNarrow || $bItemOffset):?>
			</div>
		<?endif;?>

	</div>
<?endif;?>