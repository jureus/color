<?if(!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();?>
<?$this->setFrameMode(true);?>

<?if($arResult['ITEMS']):?>
	<?
	
	$bNarrow = $arParams['WIDE'] !== 'Y';
	$bItemOffset = $arParams['ITEMS_OFFSET'] === 'Y';
	$bOneElement = $arParams['ELEMENTS_ROW'] == 1 && count($arResult['ITEMS']) === 1;

	$bMobileScrolledItems = (
		!isset($arParams['MOBILE_SCROLLED']) || 
		(isset($arParams['MOBILE_SCROLLED']) && $arParams['MOBILE_SCROLLED'])
	);

	$elementsInRow = 4;
	$gridClass = ['grid-list grid-list--auto-masonry--6-in-loop-span-3rd-from-1200 grid-list--auto-masonry--6-in-loop-span-4th-from-1200'];
	$gridClass[] = \TSolution\Functions::getGridClassByCount(['768', '992', '1200'], $elementsInRow);
	$tagsClass = ['card-banner__buttons z-index-2 absolute child-offset flexbox flexbox--direction-row flexbox--wrap gap gap--8 mt mt--20'];
	$itemClass = ['card-banner parent-offset-32 relative bg-image-cover grey-bg overflow-block flexbox flex-auto grid-list__item'];
	$imageClass = ['card-banner__image flexbox flexbox--row flexbox--justify-center flexbox--align-end relative z-index-1 height-100 width-100 card-banner__image--260'];
	
	if (!$bOneElement && $bMobileScrolledItems) {
		$gridClass[] = 'mobile-scrolled mobile-offset mobile-scrolled--items-2';
	} else {
		$gridClass[] = 'grid-list--normal';
	}

	if ($bItemOffset) {
		$itemClass[] = 'outer-rounded-x';
	} else {
		$gridClass[] = 'gap';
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
						<div class="card-banner__info padding-by-offset flex-1 z-index-2">
							<?if($arItem['DISPLAY_PROPERTIES']['TOP_TEXT'] && $arItem['DISPLAY_PROPERTIES']['TOP_TEXT']['VALUE']):?>
								<div class="font_13 <?= $classTextColor ?> <?= $classTextColor ?>--opacity"><?=$arItem['DISPLAY_PROPERTIES']['TOP_TEXT']['VALUE'];?></div>
							<?endif;?>

							<?if($sUrl):?>
								<a class="font_20 switcher-title no-decoration lineclamp-2 mt mt--6 flexbox flexbox--inline <?=$bLightColor ? 'color_light' : 'dark_link'?>" href="<?=$sUrl?>">
							<?else:?>
								<div class="font_20 switcher-title lineclamp-2 mt mt--6 flexbox flexbox--inline <?=$bLightColor ? 'color_light' : 'color_dark'?>">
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
									$tagClass = 'chip chip--small chip--white theme-light';
									?>
									<?foreach($arItem['TAGS'] as $arTags):?>
										<?if($arTags['UF_LINK']):?>
											<a class="<?=$tagClass?>" href="<?=$arTags['UF_LINK']?>">
										<?else:?>
											<span class="<?=$tagClass?>">
										<?endif;?>
											<span class="chip__label font_13 fw-500">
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