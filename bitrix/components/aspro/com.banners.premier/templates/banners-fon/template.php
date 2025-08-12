<?if(!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();?>
<?$this->setFrameMode(true);?>

<?if($arResult['ITEMS']):?>
	<?
	
	$bNarrow = $arParams['WIDE'] !== 'Y';
	$bItemOffset = $arParams['ITEMS_OFFSET'] === 'Y';
	$bOneElement = $arParams['ELEMENTS_ROW'] == 1 && count($arResult['ITEMS']) === 1;
	$bTagsBottom = $arParams['TAGS_POSITION'] === 'BOTTOM';
	$bTextCenter = $arParams['TEXT_POSITION'] === 'CENTER';

	$bMobileScrolledItems = (
		!isset($arParams['MOBILE_SCROLLED']) || 
		(isset($arParams['MOBILE_SCROLLED']) && $arParams['MOBILE_SCROLLED'])
	);
	
	$gridClass = ['grid-list grid-list--items-'.$arParams['ELEMENTS_ROW']];
	$tagsClass = ['flexbox flexbox--direction-row flexbox--wrap gap gap--8 mt mt--20 card-banner__buttons'];
	$itemClass = ['card-banner relative bg-image-cover grey-bg overflow-block flexbox flex-auto flexbox--align-center flexbox--justify-between grid-list__item'];
	$imageClass = ['card-banner__image flexbox flexbox--row flexbox--justify-center flexbox--align-end relative z-index-1 height-100 width-100'];

	if($arParams['ELEMENTS_ROW'] != 1 ){
		$gridClass[] = \TSolution\Functions::getGridClassByCount(['992', '1200'], $arParams['ELEMENTS_ROW']);
	} else {
		$gridClass[] = 'grid-list--items';
	}
	
	if (!$bOneElement && $bMobileScrolledItems) {
		$gridClass[] = 'mobile-scrolled mobile-offset mobile-scrolled--items-2';
	} else {
		$gridClass[] = 'grid-list--normal';
	}

	if($bTagsBottom){
		$tagsClass[] = 'absolute child-offset z-index-2';
	}

	if($arParams['TEXT_POSITION'] === 'CENTER'){
		$tagsClass[] = 'flexbox--justify-center';
	}

	if ($bItemOffset) {
		$itemClass[] = 'outer-rounded-x';
	} else {
		$gridClass[] = 'gap';
	}
	
	if ($arParams['ELEMENTS_ROW'] == 3) {
		$imageClass[] = 'card-banner__image--380';
		$itemClass[] = 'parent-offset-32';
	} else if ($arParams['ELEMENTS_ROW'] == 4) {
		$imageClass[] = 'card-banner__image--320';
		$itemClass[] = 'parent-offset-32';
	} else{
		$imageClass[] = 'card-banner__image--440';
		$itemClass[] = 'parent-offset-40';
	}

	$gridClass = implode(' ', $gridClass);
	$imageClass = implode(' ', $imageClass);
	$tagsClass = implode(' ', $tagsClass);
	$itemClass = implode(' ', $itemClass);
	?>

	<div class="banners-fon-list <?=$templateName?>-template">

		<?if($bNarrow):?>
			<div class="maxwidth-theme">
		<?elseif ($bItemOffset):?>
			<div class="maxwidth-theme maxwidth-theme--no-maxwidth">
		<?endif;?>

			<div class="<?=$gridClass?>">

				<?foreach ($arResult['ITEMS'] as $arItem) {
					$this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem['IBLOCK_ID'], 'ELEMENT_EDIT'));
					$this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem['IBLOCK_ID'], 'ELEMENT_DELETE'), array('CONFIRM' => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
					$bUrl = (isset($arItem['DISPLAY_PROPERTIES']['URL']) && $arItem['DISPLAY_PROPERTIES']['URL']['VALUE']);
					$sUrl = ($bUrl ? str_replace('//', '/', $arItem['DISPLAY_PROPERTIES']['URL']['VALUE']) : '');

					$bActivePicture = $arItem['PREVIEW_PICTURE'] && $arItem['PREVIEW_PICTURE']['SRC'];
					$bFonPicture = $arItem['DETAIL_PICTURE'] && $arItem['DETAIL_PICTURE']['SRC'];
					$bShowLink = ($arItem['DISPLAY_PROPERTIES']['BTN_LINK']['VALUE'] || $arItem['DISPLAY_PROPERTIES']['BTN_FORM_ID']['VALUE'] );
					
					$bLightColor = !empty($arItem['PROPERTIES']['TEXTCOLOR']['VALUE_XML_ID']) && $arItem['PROPERTIES']['TEXTCOLOR']['VALUE_XML_ID'] === 'light' && $bFonPicture;
					$classTextColor = $bLightColor ? 'color_light' : 'color_dark';
					
					?>
					<?ob_start();?>
						<?if($sUrl):?>
							<a class="card-banner__link absolute-link" href="<?=$sUrl?>"></a>
						<?endif;?>
					<?$linkHtml = ob_get_clean();?>
					
					<div class="<?=$itemClass?> <?=$bFonPicture ? 'theme-light' : ''?>" id="<?=$this->GetEditAreaId($arItem['ID']);?>" <?if ($bFonPicture):?>style="background-image:url(<?=$arItem['DETAIL_PICTURE']['SRC'];?>)"<?endif;?>>
						<?=$linkHtml?>
						<div class="card-banner__info padding-by-offset z-index-2 <?=$bTextCenter ? 'centered' : 'width-100'?>">
							<?if($arItem['DISPLAY_PROPERTIES']['TOP_TEXT'] && $arItem['DISPLAY_PROPERTIES']['TOP_TEXT']['VALUE']):?>
								<div class="font_13 <?= $classTextColor ?> <?= $classTextColor ?>--opacity"><?=$arItem['DISPLAY_PROPERTIES']['TOP_TEXT']['VALUE'];?></div>
							<?endif;?>

							<?if($sUrl):?>
								<a class="<?=$arParams['ELEMENTS_ROW'] > 2 ? 'font_20' : 'font_28'?> switcher-title no-decoration lineclamp-2 mt mt--6 flexbox flexbox--inline <?=$bLightColor ? 'color_light' : 'dark_link'?>" href="<?=$sUrl?>">
							<?else:?>
								<div class="<?=$arParams['ELEMENTS_ROW'] > 2 ? 'font_20' : 'font_28'?> switcher-title lineclamp-2 mt mt--6 flexbox flexbox--inline <?=$bLightColor ? 'color_light' : 'color_dark'?>">
							<?endif;?>
								<?=$arItem['NAME'];?>
							<?if($sUrl):?>
								</a>
							<?else:?>
								</div>
							<?endif;?>

							<?if ($arItem['FIELDS']['PREVIEW_TEXT']):?>
								<div class="font_15 mt mt--12 lineclamp-3 <?=$bLightColor ? 'color_light' : ''?>">
									<?=$arItem['PREVIEW_TEXT'];?>
								</div>
							<?endif;?>

							<?if($arItem['TAGS']):?>
								<div class="<?=$tagsClass?>">
									<?
									$bLightTag = $bTagsBottom || $bLightColor;
									$tagClass = 'chip chip--small chip--transparent';
									$tagClass .= $bLightTag ? ' chip--white theme-light' : ' chip--grey-border';
									// $tagClass .= $bTagsBottom ? ' chip--white' : ($bLightColor ? ' chip--white-hover' : ' chip--grey-border');
									?>
									<?foreach($arItem['TAGS'] as $arTags):?>
										<?if($arTags['UF_LINK']):?>
											<a class="<?=$tagClass?>" href="<?=$arTags['UF_LINK']?>">
										<?else:?>
											<span class="<?=$tagClass?>">
										<?endif;?>
											<span class="chip__label font_13 fw-500 <?=$bLightTag ? '' : 'color_222'?>">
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
						
						<?if($sUrl):?>
							<a class="<?=$imageClass?>" href="<?=$sUrl?>">
						<?else:?>
							<div class="<?=$imageClass?>">
						<?endif;?>
							<?if($bActivePicture):?>
								<img class="card-banner__img object-fit-contain no-pointer-events img" src="<?=$arItem['PREVIEW_PICTURE']['SRC']?>" alt="<?=$arItem['PREVIEW_PICTURE']['ALT']?$arItem['PREVIEW_PICTURE']['ALT']:$arItem['NAME']?>" title="<?=$arItem['PREVIEW_PICTURE']['TITLE']?$arItem['PREVIEW_PICTURE']['TITLE']:$arItem['NAME']?>">
							<?endif;?>
						<?if($sUrl):?>
							</a>
						<?else:?>
							</div>
						<?endif;?>
						
					</div>
				<?}?>
			</div>

		<?if($bNarrow || $bItemOffset):?>
			</div>
		<?endif;?>

	</div>
<?endif;?>