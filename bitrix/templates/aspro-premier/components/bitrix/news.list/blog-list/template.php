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
	$elementsInRow = $arParams['ELEMENTS_IN_ROW'] ?? 4;
	$bMasonry = $arParams['MASONRY'] !== 'N';

	$gridClass = ['grid-list'];
	$gridClass[] = \TSolution\Functions::getGridClassByCount(['992', '1200'], $elementsInRow);

	if($bMasonry){
		$gridClass[] = 'ui-cards--26-in-loop-span-4-1st-from-1200 ui-cards--26-in-loop-span-4-14th-from-1200 grid-list--auto-masonry--26-in-loop-span-4-1st-from-1200 grid-list--auto-masonry--26-in-loop-span-4-14th-from-1200';
	}

	$itemClass = ['ui-card grid-list__item ui-card--image-scale color-dark-parent-all'];
	$infoClass = ['ui-card__info flexbox gap mt mt--12 gap--8 flexbox--justify-start'];
	$gridClass[] = 'row-gap row-gap--40';	

	if ($bMobileScrolledItems) {
		$gridClass[] = 'mobile-scrolled mobile-scrolled--items-2 mobile-offset';
	} else {
		$gridClass[] = 'grid-list--normal';
	}

	$gridClass = Utils::implodeClasses($gridClass);
	$itemClass = Utils::implodeClasses($itemClass);
	$infoClass = Utils::implodeClasses($infoClass);
	?>
	<?if (!$arParams['IS_AJAX']):?>
		<div class="news-list-masonry <?=$templateName?>-template">
			<?=TSolution\Functions::showTitleBlock([
				'PATH' => 'news-list',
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

				// show date
				$bActiveDate = (
					$arItem['ACTIVE_FROM'] && 
					(
						in_array('DATE_ACTIVE_FROM', $arParams['FIELD_CODE']) ||
						in_array('ACTIVE_FROM', $arParams['FIELD_CODE'])
					)
				);

				$bShowSection = ($arParams['SHOW_SECTION_NAME'] == 'Y' && ($arItem['IBLOCK_SECTION_ID'] && $arResult['SECTIONS'][$arItem['IBLOCK_SECTION_ID']]));

				$bDetailLink = $arParams['SHOW_DETAIL_LINK'] != 'N' && (!strlen($arItem['DETAIL_TEXT']) ? ($arParams['HIDE_LINK_WHEN_NO_DETAIL'] !== 'Y' && $arParams['HIDE_LINK_WHEN_NO_DETAIL'] != 1) : true);
				?>

				<div class="news-list-masonry__item <?=$itemClass?>" id="<?=$this->GetEditAreaId($arItem['ID']);?>">
					<?if($bDetailLink):?>
						<a href="<?=$arItem['DETAIL_PAGE_URL']?>" class="ui-card__link"></a>
					<?endif;?>

					<div class="ui-card__image image-rounded-x">
						<img src="<?=$imageSrc?>" class="ui-card__img img" alt="<?=$arItem['PREVIEW_PICTURE']['ALT']?$arItem['PREVIEW_PICTURE']['ALT']:$arItem['NAME']?>" title="<?=$arItem['PREVIEW_PICTURE']['TITLE']?$arItem['PREVIEW_PICTURE']['TITLE']:$arItem['NAME']?>" />
						<?if($bShowSection):?>
							<div class="sticker sticker--offset-16">
								<div>
									<div class="sticker__item sticker__item--blur font_12"><?=$arResult['SECTIONS'][$arItem['IBLOCK_SECTION_ID']]['NAME']?></div>
								</div>
							</div>
						<?endif;?>
					</div>
					<div class="<?=$infoClass?>">
						<div class="">
							<div class="ui-card__title color_dark color-dark-target font_16 fw-500 lineclamp-3"><?=$arItem['NAME']?></div>
							<?/* if ($bMasonry && strlen($arItem['FIELDS']['PREVIEW_TEXT'])) : ?>
								<div class="ui-card__description font_14 secondary-color lineclamp-4 mt mt--8">
									<?= $arItem['FIELDS']['PREVIEW_TEXT']; ?>
								</div>
							<? endif; */?>
						</div>
						<?if($bActiveDate):?>
							<div class="ui-card__text font_13 secondary-color"><?=$arItem['DISPLAY_ACTIVE_FROM']?></div>
						<?endif;?>
					</div>
					
				</div>
			<?endforeach;?>

			<?if ($bMobileScrolledItems):?>
				<?if($arParams['IS_AJAX']):?>
					<div class="wrap_nav bottom_nav_wrapper">
				<?endif;?>
					<?$bHasNav = (strpos($arResult["NAV_STRING"], 'more_text_ajax') !== false);?>
					<div class="bottom_nav mobile_slider <?=($bHasNav ? '' : ' hidden-nav');?>" data-parent=".news-list-masonry" data-append=".grid-list" <?=($arParams["IS_AJAX"] ? "style='display: none; '" : "");?>>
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
			<div class="bottom_nav <?=($bMobileScrolledItems ? 'hide-600' : '');?>" <?=($arParams['IS_AJAX'] ? "style='display: none; '" : "");?> data-parent=".news-list-masonry" data-append=".grid-list">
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