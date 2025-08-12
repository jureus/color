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
	$maxProductImages = 6;

	$gridClass = ['grid-list'];
	$gridClass[] = \TSolution\Functions::getGridClassByCount(['992', '1200'], $arParams['ELEMENTS_IN_ROW']);

	$itemClass = ['grid-list__item flex-auto shadow-hovered shadow-no-border-hovered outer-rounded-x bordered p p--32 color-dark-parent-all flexbox flexbox--justify-between relative'];
	$productsClass = ['mt mt--auto'];

	if ($bMobileScrolledItems) {
		$gridClass[] = 'mobile-scrolled mobile-scrolled--items-2 mobile-offset';
	} else {
		$gridClass[] = 'grid-list--normal';
	}

	$fontClass = '';
	if ($arParams['ELEMENTS_IN_ROW'] == 2) {
		$fontClass = 'font_20';
	} else {
		$fontClass = 'font_18';
		$productsClass[] = 'landings-products--3-in-row';
	}

	$gridClass = Utils::implodeClasses($gridClass);
	$itemClass = Utils::implodeClasses($itemClass);
	$productsClass = Utils::implodeClasses($productsClass);
	?>
	<?if (!$arParams['IS_AJAX']):?>
		<div class="landings-list-card <?=$templateName?>-template">
			<?=TSolution\Functions::showTitleBlock([
				'PATH' => 'landings-list',
				'PARAMS' => $arParams
			]);?>
			<?if($bMaxWidthWrap):?>
				<div class="maxwidth-theme">
			<?endif;?>
				<div class="<?=$gridClass?>">
	<?endif;?>
			<?
			foreach($arResult['ITEMS'] as $i => $arItem):?>
				<?
				// edit/add/delete buttons for edit mode
				$this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem['IBLOCK_ID'], 'ELEMENT_EDIT'));
				$this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem['IBLOCK_ID'], 'ELEMENT_DELETE'), array('CONFIRM' => Loc::getMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));

				$bDetailLink = $arParams['SHOW_DETAIL_LINK'] != 'N' && (!strlen($arItem['DETAIL_TEXT']) ? ($arParams['HIDE_LINK_WHEN_NO_DETAIL'] !== 'Y' && $arParams['HIDE_LINK_WHEN_NO_DETAIL'] != 1) : true);

				$countImg = 0;
				$bShowProductImg = !empty($arItem['PROPERTIES']['PREVIEW_IMG_LIST']["VALUE"]) && is_array($arItem['PROPERTIES']['PREVIEW_IMG_LIST']["VALUE"]);
				?>

				<div class="<?=$itemClass?>" id="<?=$this->GetEditAreaId($arItem['ID']);?>">
					<div class="mb mb--48">
						<div class="<?=$fontClass?> flexbox flexbox--direction-row flexbox--justify-between gap gap--16 ">
							<span class="lineclamp-2 color_dark color-dark-target switcher-title "><?=$arItem['NAME']?></span>
							<?= TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH . '/images/svg/arrows.svg#right-hollow', 'arrow stroke_secondary mt mt--8', ['WIDTH' => 6, 'HEIGHT' => 12]); ?>
						</div>
						<? if (strlen($arItem['FIELDS']['PREVIEW_TEXT'])) : ?>
							<div class="font_14 mt mt--16 secondary-color lineclamp-3">
								<?= $arItem['FIELDS']['PREVIEW_TEXT']; ?>
							</div>
						<? endif; ?>
					</div>
					<?if($bShowProductImg):?>
						<div class="landings-products <?=$productsClass?>">
							<?foreach($arItem['PROPERTIES']['PREVIEW_IMG_LIST']["VALUE"] as $imgId):?>
								<?
								if($countImg >= $maxProductImages){
									break;
								}
								$productImgSrc = CFile::getPath($imgId);
								$countImg++;
								?>
								<div class="landings-products__item grey-bg-fixed rounded-6 ">
									<img src="<?=$productImgSrc?>" alt="<?=$arItem['NAME']?>" title="<?=$arItem['NAME']?>" class="landings-products__img object-fit-contain img">
								</div>
							<?endforeach;?>
						</div>
					<?endif;?>
					<?if($bDetailLink):?>
					<a href="<?=$arItem['DETAIL_PAGE_URL']?>" class="absolute-link"></a>
					<?endif;?>
				</div>
			<?endforeach;?>

			<?if ($bMobileScrolledItems):?>
				<?if($arParams['IS_AJAX']):?>
					<div class="wrap_nav bottom_nav_wrapper">
				<?endif;?>
					<?$bHasNav = (strpos($arResult["NAV_STRING"], 'more_text_ajax') !== false);?>
					<div class="bottom_nav mobile_slider <?=($bHasNav ? '' : ' hidden-nav');?>" data-parent=".landings-list-card" data-append=".grid-list" <?=($arParams["IS_AJAX"] ? "style='display: none; '" : "");?>>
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
			<div class="bottom_nav <?=($bMobileScrolledItems ? 'hide-600' : '');?>" <?=($arParams['IS_AJAX'] ? "style='display: none; '" : "");?> data-parent=".landings-list-card" data-append=".grid-list">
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