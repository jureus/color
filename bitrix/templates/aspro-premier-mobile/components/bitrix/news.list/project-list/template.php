<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true ) die();
$this->setFrameMode(true);

use \Bitrix\Main\Localization\Loc;

if (empty($arResult['ITEMS'])) return;

$templateData['ITEMS'] = true;

$bMobileScrolledItems = $arParams['MOBILE_SCROLLED'] !== 'N';

$bBigImage = $arParams['ELEMENTS_IN_ROW'] == 1;

$gridClasses = ['grid-list', TSolution\Functions::getGridClassByCount(['768', '992', '1200'], $arParams['ELEMENTS_IN_ROW'])];
if ($bMobileScrolledItems) {
	$gridClasses[] = 'mobile-scrolled mobile-scrolled--items-2';
	if ($arParams['WIDE'] !== 'Y' || $arParams['ITEMS_OFFSET'] !== 'N') {
		$gridClasses[] = 'mobile-offset';
	}
}
if ($arParams['ITEMS_OFFSET'] !== 'Y') {
	$gridClasses[] = 'grid-list--no-gap';
}

$maxwidthClasses = [];

// not in sections
if ($arParams['MAXWIDTH_WRAP'] !== 'N') {
	if ($arParams['WIDE'] !== 'Y') {
		$maxwidthClasses[] = 'maxwidth-theme';
	} else if ($arParams['ITEMS_OFFSET'] !== 'N') {
		$maxwidthClasses[] = 'maxwidth-theme maxwidth-theme--off';
	}
}

$itemWrapperClasses = ['project-list__wrapper', 'grid-list__item'];

$itemClasses = ['project-list__item', 'ui-card', 'ui-card--image-scale', 'relative', 'overflow-block'];
if ($arParams['ITEMS_OFFSET'] !== 'N') {
	$itemClasses[] = 'outer-rounded-x';
}

$imageClass = ['ui-card__image ui-card__image--min-height-300 width-100'];
$infoClass = ['ui-card__info--absolute'];
$fontClass = '';
if ($arParams['ELEMENTS_IN_ROW'] == 1) {
	$fontClass = 'font_28';
	$infoClass[] = 'ui-card__info--absolute-off-40';
	$imageClass[] = 'ui-card__image--ratio-2-614';
} elseif ($arParams['ELEMENTS_IN_ROW'] == 2) {
	$fontClass = 'font_24';
	$imageClass[] = 'ui-card__image--ratio-1-5';
} elseif ($arParams['ELEMENTS_IN_ROW'] == 3) {
	$fontClass = 'font_20';
	$imageClass[] = 'ui-card__image--ratio-1-5';
} else {
	$fontClass = 'font_18';
	$imageClass[] = 'ui-card__image--ratio-1-5';
}

$infoClass = TSolution\Utils::implodeClasses($infoClass);
$imageClass = TSolution\Utils::implodeClasses($imageClass);
?>
<?if (!$arParams['IS_AJAX']):?>
	<div class="project-list <?=$templateName?>-template">
		<?=TSolution\Functions::showTitleBlock([
			'PATH' => 'project-list',
			'PARAMS' => $arParams
		]);?>

		<div class="<?=TSolution\Utils::implodeClasses($maxwidthClasses)?>">
			<div class="<?=TSolution\Utils::implodeClasses($gridClasses)?>">
<?endif;?>
		<?
		$counter = 1;
		foreach($arResult['ITEMS'] as $i => $arItem):?>
			<?
			// edit/add/delete buttons for edit mode
			$this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem['IBLOCK_ID'], 'ELEMENT_EDIT'));
			$this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem['IBLOCK_ID'], 'ELEMENT_DELETE'), array('CONFIRM' => Loc::getMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));

			// preview image
			$bImage = (isset($arItem['FIELDS']['PREVIEW_PICTURE']) && $arItem['PREVIEW_PICTURE']['SRC']);
			$nImageID = ($bImage ? (is_array($arItem['FIELDS']['PREVIEW_PICTURE']) ? $arItem['FIELDS']['PREVIEW_PICTURE']['ID'] : $arItem['FIELDS']['PREVIEW_PICTURE']) : "");
			$imageSrc = ($bImage ? CFile::getPath($nImageID) : SITE_TEMPLATE_PATH.'/images/svg/noimage_product.svg');


			$bShowSection = ($arParams['SHOW_SECTION_NAME'] == 'Y' && ($arItem['IBLOCK_SECTION_ID'] && $arResult['SECTIONS'][$arItem['IBLOCK_SECTION_ID']]));
			$bShowPreview = ($arItem['DISPLAY_PROPERTIES']['TASK_PROJECT']['VALUE']['TEXT'] && $arParams['SHOW_PREVIEW'] == 'Y');

			// additional class for mixitUp jquery plugin
			$mixitup_class = '';
			if (
				$arItem['IBLOCK_SECTION_ID'] && 
				(isset($arResult['SECTIONS']) && $arResult['SECTIONS'][$arItem['IBLOCK_SECTION_ID']])
			) {
				$mixitup_class .= ' s-'.$arResult['SECTIONS'][$arItem['IBLOCK_SECTION_ID']]['ID'];
			}

			if ($arItem['ACTIVE_FROM']) {
				if ($arDateTime = ParseDateTime($arItem['ACTIVE_FROM'], FORMAT_DATETIME)) {
					$mixitup_class .= ' d-'.$arDateTime['YYYY'];
				}
			}
			?>
			<div class="<?=TSolution\Utils::implodeClasses($itemWrapperClasses)?> <?=$mixitup_class;?>" data-ref="mixitup-target">
				<div class="<?=TSolution\Utils::implodeClasses($itemClasses)?>" id="<?=$this->GetEditAreaId($arItem['ID']);?>">
					<a class="project-list__item-link flexbox" href="<?=$arItem['DETAIL_PAGE_URL']?>">
						<?if ($imageSrc):?>
							<div class="project-list__item-image-wrapper dark-block-after <?=$imageClass;?>">
								<img src="<?=$imageSrc;?>" class="ui-card__img img" alt="<?=$arItem['PREVIEW_PICTURE']['ALT'] ?: $arItem['NAME'];?>" title="<?=$arItem['PREVIEW_PICTURE']['TITLE'] ?: $arItem['NAME'];?>" decoding="async" loading="lazy">
							</div>
						<?endif;?>

						<div class="project-list__item-content <?=$infoClass;?>">
							<?// section?>
							<?if ($bShowSection):?>
								<div class="project-list__item-section font_13 color_light--opacity mb mb--8 hide-600">
									<?=$arResult['SECTIONS'][$arItem['IBLOCK_SECTION_ID']]['NAME'];?>
								</div>
							<?endif;?>

							<div class="project-list__item-title switcher-title <?=$fontClass;?> color_light lineclamp-2">
								<?=$arItem['NAME'];?>
							</div>

							<?if ($bShowPreview):?>
								<div class="font_14 color_light--opacity mt mt--4 lineclamp-3">
									<?=$arItem['DISPLAY_PROPERTIES']['TASK_PROJECT']['VALUE']['TEXT'];?>
								</div>
							<?endif;?>
						</div>
					</a>
				</div>
			</div>
		<?
		$counter++;
		endforeach;?>

		<?if ($bMobileScrolledItems):?>
			<?if ($arParams['IS_AJAX']):?>
				<div class="wrap_nav bottom_nav_wrapper">
			<?endif;?>
				<?$bHasNav = (strpos($arResult["NAV_STRING"], 'more_text_ajax') !== false);?>
				<div class="bottom_nav mobile_slider <?=($bHasNav ? '' : ' hidden-nav');?>" data-parent=".project-list" data-append=".grid-list" <?=($arParams["IS_AJAX"] ? "style='display: none; '" : "");?>>
					<?if ($bHasNav && $arParams['DISPLAY_BOTTOM_PAGER']):?>
						<?=$arResult["NAV_STRING"]?>
					<?endif;?>
				</div>

			<?if ($arParams['IS_AJAX']):?>
				</div>
			<?endif;?>
		<?endif;?>

<?if (!$arParams['IS_AJAX']):?>
	</div> <?// .grid-list?>
<?endif;?>

	<?// bottom pagination?>
	<?if ($arParams['IS_AJAX']):?>
		<div class="wrap_nav bottom_nav_wrapper">
	<?endif;?>

	<div class="bottom_nav_wrapper nav-compact">
		<div class="bottom_nav <?=($bMobileScrolledItems ? 'hide-600' : '');?>" <?=($arParams['IS_AJAX'] ? "style='display: none; '" : "");?> data-parent=".project-list" data-append=".grid-list">
			<?if ($arParams['DISPLAY_BOTTOM_PAGER']):?>
				<?=$arResult['NAV_STRING']?>
			<?endif;?>
		</div>
	</div>

	<?if ($arParams['IS_AJAX']):?>
		</div>
	<?endif;?>

<?if (!$arParams['IS_AJAX']):?>
		</div> <?// .maxwidth?>
	</div> <?// .project-list?>
<?endif;?>