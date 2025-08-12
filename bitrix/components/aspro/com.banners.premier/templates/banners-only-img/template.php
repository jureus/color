<?if(!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();?>
<?$this->setFrameMode(true);?>

<?if($arResult['ITEMS']):?>
	<?
	$bNarrow = $arParams['WIDE'] !== 'Y';
	$bItemOffset = $arParams['ITEMS_OFFSET'] === 'Y';

	$gridClass = ['grid-list'];
	$gridClass[] = \TSolution\Functions::getGridClassByCount(['768', '992', '1200'], $arParams['ELEMENTS_ROW']);
	$itemClass = ['image-banner relative'];
	if ($arParams['ELEMENTS_ROW'] == 1) {
		$itemClass[] = 'image-banner--one-low';
	} elseif ($arParams['ELEMENTS_ROW'] == 2) {
		// $gridClass[] = 'grid-list--items-1-767 grid-list--items-2-768';
		$itemClass[] = 'image-banner--aspect-726-256';
	} elseif ($arParams['ELEMENTS_ROW'] == 3) {
		// $gridClass[] = 'grid-list--items-3-1200 grid-list--items-2-992 grid-list--items-2-601';
		$itemClass[] = 'image-banner--aspect-480-256';
	} elseif($arParams['ELEMENTS_ROW'] == 4){
		// $gridClass[] = 'grid-list--items-4-1200 grid-list--items-3-992 grid-list--items-2-601';
		$itemClass[] = 'image-banner--aspect-357-256';
	}
	if ($bItemOffset) {
		$itemClass[] = 'outer-rounded-x';
	} else {
		$gridClass[] = 'gap';
	}

	$gridClass = implode(' ', $gridClass);
	$itemClass = implode(' ', $itemClass);
	?>
	<div class="image-banner-list <?=$templateName?>-template">

		<?if($bNarrow):?>
			<div class="maxwidth-theme">
		<?elseif ($bItemOffset):?>
			<div class="maxwidth-theme maxwidth-theme--no-maxwidth">
		<?endif;?>

			<div class="image-banner-items <?=$gridClass?>">
				<?foreach ($arResult['ITEMS'] as $arItem) {
					$this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem['IBLOCK_ID'], 'ELEMENT_EDIT'));
					$this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem['IBLOCK_ID'], 'ELEMENT_DELETE'), array('CONFIRM' => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
					$bUrl = (isset($arItem['DISPLAY_PROPERTIES']['URL']) && $arItem['DISPLAY_PROPERTIES']['URL']['VALUE']);
					$sUrl = ($bUrl ? str_replace('//', '/', $arItem['DISPLAY_PROPERTIES']['URL']['VALUE']) : '');
					$pictureSrc = !empty($arItem['PREVIEW_PICTURE']['SRC']) ? $arItem['PREVIEW_PICTURE']['SRC'] : SITE_TEMPLATE_PATH.'/images/svg/noimage_content.svg';
					?>
					<?if ($sUrl):?>
						<a href="<?=$sUrl;?>" class="<?=$itemClass?> brightness" title="<?=($arItem['PREVIEW_PICTURE']['TITLE']?$arItem['PREVIEW_PICTURE']['TITLE']:$arItem['NAME']);?>" id="<?=$this->GetEditAreaId($arItem['ID']);?>">
					<?else:?>
						<div class="<?=$itemClass?>" id="<?=$this->GetEditAreaId($arItem['ID']);?>">
					<?endif;?>
						<img src="<?=$pictureSrc?>" class="image-banner__img img image-banner__img--absolute" alt="<?=($arItem['PREVIEW_PICTURE']['ALT']?$arItem['PREVIEW_PICTURE']['ALT']:$arItem['NAME']);?>" title="<?=($arItem['PREVIEW_PICTURE']['TITLE']?$arItem['PREVIEW_PICTURE']['TITLE']:$arItem['NAME']);?>">
					<?if ($sUrl):?>
						</a>
					<?else:?>
						</div>
					<?endif;?>
				<?}?>
			</div>

		<?if($bNarrow || $bItemOffset):?>
			</div>
		<?endif;?>

	</div>
<?endif;?>