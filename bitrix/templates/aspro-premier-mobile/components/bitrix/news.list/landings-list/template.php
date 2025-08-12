<?
use \Bitrix\Main\Localization\Loc,
	Aspro\Premier\Utils;

if(!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true ) die();

$this->setFrameMode(true);
?>
<?if($arResult['ITEMS']):?>	
	<?
	$bMobileScrolledItems = (
		!isset($arParams['MOBILE_SCROLLED']) || 
		(isset($arParams['MOBILE_SCROLLED']) && $arParams['MOBILE_SCROLLED'])
	);

	$bMaxWidthWrap = (
        !isset($arParams['MAXWIDTH_WRAP']) ||
        (isset($arParams['MAXWIDTH_WRAP']) && $arParams['MAXWIDTH_WRAP'] !== "N")
    );

	$bShowButton = $arParams['ELEMENTS_IN_ROW'] == 1;

	$gridClass = ['grid-list'];
	$gridClass[] = \TSolution\Functions::getGridClassByCount(['992', '1200'], $arParams['ELEMENTS_IN_ROW']);

	$itemClass = ['ui-card cover grid-list__item outer-rounded-x ui-card--image-scale'];
	$infoClass = ['ui-card__info ui-card__info--absolute flexbox flexbox--direction-row flexbox--justify-between flexbox--align-end gap gap--24 z-index-1'];
	$imageClass = ['ui-card__image height-100'];

	if ($bMobileScrolledItems) {
		$gridClass[] = 'mobile-scrolled mobile-offset';
		if ($arParams['ELEMENTS_IN_ROW'] != 1) {
			$gridClass[] = 'mobile-scrolled--items-2';
		}
	} else {
		$gridClass[] = 'grid-list--normal';
	}

	$fontClass = '';
	if ($arParams['ELEMENTS_IN_ROW'] == 1) {
		$fontClass = 'font_28';
		$imageClass[] = 'ui-card__image--banner-ratio-full-width ui-card__image--banner-ratio-full-width-horizontal-rectangle';
		$infoClass[] = 'ui-card__info--absolute-off-40 flexbox--align-start-to-600 flexbox--column-to-600';
	} elseif ($arParams['ELEMENTS_IN_ROW'] == 2) {
		$fontClass = 'font_24';
		$imageClass[] = 'ui-card__image--ratio-1-235';
		$infoClass[] = 'ui-card__info--absolute-off-32';
	} elseif ($arParams['ELEMENTS_IN_ROW'] == 3) {
		$fontClass = 'font_20';
		$imageClass[] = 'ui-card__image--ratio-1';
	} else {
		$fontClass = 'font_18';
		$imageClass[] = 'ui-card__image--masonry-high';
	}

	$gridClass = Utils::implodeClasses($gridClass);
	$itemClass = Utils::implodeClasses($itemClass);
	$infoClass = Utils::implodeClasses($infoClass);
	$imageClass = Utils::implodeClasses($imageClass);
	?>
	<?if (!$arParams['IS_AJAX']):?>
		<div class="landings-list <?=$templateName?>-template">
			<?=TSolution\Functions::showTitleBlock([
				'PATH' => 'landings-list',
				'PARAMS' => $arParams
			]);?>
			<?if($bMaxWidthWrap):?>
				<div class="maxwidth-theme">
			<?endif;?>
				<div class="<?=$gridClass?> ui-cards">
	<?endif;?>
			<?
			foreach($arResult['ITEMS'] as $i => $arItem):?>
				<?
				// edit/add/delete buttons for edit mode
				$this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem['IBLOCK_ID'], 'ELEMENT_EDIT'));
				$this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem['IBLOCK_ID'], 'ELEMENT_DELETE'), array('CONFIRM' => Loc::getMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));

				// preview image
				$bImage = (isset($arItem['FIELDS']['PREVIEW_PICTURE']) && $arItem['PREVIEW_PICTURE']['SRC']);
				$nImageID = ($bImage ? (is_array($arItem['FIELDS']['PREVIEW_PICTURE']) ? $arItem['FIELDS']['PREVIEW_PICTURE']['ID'] : $arItem['FIELDS']['PREVIEW_PICTURE']) : "");
				$imageSrc = ($bImage ? CFile::getPath($nImageID) : SITE_TEMPLATE_PATH.'/images/svg/noimage_content.svg');

				$bShowSection = ($arParams['SHOW_SECTION_NAME'] == 'Y' && ($arItem['IBLOCK_SECTION_ID'] && $arResult['SECTIONS'][$arItem['IBLOCK_SECTION_ID']]));

				$bDetailLink = $arParams['SHOW_DETAIL_LINK'] != 'N' && (!strlen($arItem['DETAIL_TEXT']) ? ($arParams['HIDE_LINK_WHEN_NO_DETAIL'] !== 'Y' && $arParams['HIDE_LINK_WHEN_NO_DETAIL'] != 1) : true);
				?>

				<div class="<?=$itemClass?>" id="<?=$this->GetEditAreaId($arItem['ID']);?>">
					<div class="<?=$imageClass?>">
						<img src="<?=$imageSrc?>" class="ui-card__img img" alt="<?=$arItem['PREVIEW_PICTURE']['ALT']?$arItem['PREVIEW_PICTURE']['ALT']:$arItem['NAME']?>" title="<?=$arItem['PREVIEW_PICTURE']['TITLE']?$arItem['PREVIEW_PICTURE']['TITLE']:$arItem['NAME']?>" />
					</div>
					<div class="<?=$infoClass?>">
						
						<div class="flexbox">
							<?if($bShowSection):?>
								<div class="font_13 color_light color_light--opacity lineclamp-2 mb mb--8"><?=$arResult['SECTIONS'][$arItem['IBLOCK_SECTION_ID']]['NAME']?></div>
							<?endif;?>
							<div class="<?=$fontClass?> color_light fw-500 lineclamp-2"><?=$arItem['NAME']?></div>
						</div>
						<?if($bShowButton):?>
							<a href="<?=$arItem['DETAIL_PAGE_URL']?>" class="chip chip--large chip--white-blur z-index-1">
								<span class="chip__label font_15 fw-500"><?=Loc::getMessage('ALL_COLLECTION')?></span>
							</a>
						<?else:?>
							<?= TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH . '/images/svg/arrows.svg#right-hollow', 'arrow white-stroke mb mb--4', ['WIDTH' => 6, 'HEIGHT' => 12]); ?>
						<?endif;?>
					</div>

					<?if($bDetailLink):?>
					<a href="<?=$arItem['DETAIL_PAGE_URL']?>" class="ui-card__link"></a>
					<?endif;?>
				</div>
			<?endforeach;?>

			<?if ($bMobileScrolledItems):?>
				<?if($arParams['IS_AJAX']):?>
					<div class="wrap_nav bottom_nav_wrapper">
				<?endif;?>
					<?$bHasNav = (strpos($arResult["NAV_STRING"], 'more_text_ajax') !== false);?>
					<div class="bottom_nav mobile_slider <?=($bHasNav ? '' : ' hidden-nav');?>" data-parent=".landings-list" data-append=".grid-list" <?=($arParams["IS_AJAX"] ? "style='display: none; '" : "");?>>
						<?if ($bHasNav):?>
							<?=$arResult["NAV_STRING"]?>
						<?endif;?>
					</div>

				<?if($arParams['IS_AJAX']):?>
					</div>
				<?endif;?>
			<?endif;?>

	<?if (!$arParams['IS_AJAX']):?>
				</div>
	<?endif;?>

		<?// bottom pagination?>
		<?if($arParams['IS_AJAX']):?>
			<div class="wrap_nav bottom_nav_wrapper">
		<?endif;?>

		<div class="bottom_nav_wrapper nav-compact">
			<div class="bottom_nav <?=($bMobileScrolledItems ? 'hide-600' : '');?>" <?=($arParams['IS_AJAX'] ? "style='display: none; '" : "");?> data-parent=".landings-list" data-append=".grid-list">
				<?if($arParams['DISPLAY_BOTTOM_PAGER']):?>
					<?=$arResult['NAV_STRING']?>
				<?endif;?>
			</div>
		</div>

		<?if($arParams['IS_AJAX']):?>
			</div>
		<?endif;?>

	<?if (!$arParams['IS_AJAX']):?>
		<?if($bMaxWidthWrap):?>
			</div>
		<?endif;?>
		</div>
	<?endif;?>
<?endif;?>