<?
use \Bitrix\Main\Localization\Loc;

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
	$bFon = $arParams['FON'] === 'Y';
	$bBordered = $arParams['BORDERED'] !== 'N';

	$gridClass = ['grid-list'];
	$gridClass[] = \TSolution\Functions::getGridClassByCount(['768', '992', '1200'], $arParams['ELEMENTS_IN_ROW']);

	if ($bMobileScrolledItems) {
		$gridClass[] = 'mobile-scrolled mobile-scrolled--items-2 mobile-offset';
	} else {
		$gridClass[] = 'grid-list--normal';
	}

	$itemClass = [];
	$itemClass[] = $bFon ? 'grey-bg' : 'white-bg';
	if($bBordered){
		$itemClass[] = 'bordered';
	}	

	$gridClass = implode(' ', $gridClass);
	$itemClass = implode(' ', $itemClass);
	?>
	<?if (!$arParams['IS_AJAX']):?>
		<div class="news-list-simple <?=$templateName?>-template">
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

				// show date
				$bActiveDate = (
					$arItem['ACTIVE_FROM'] && 
					(
						in_array('DATE_ACTIVE_FROM', $arParams['FIELD_CODE']) ||
						in_array('ACTIVE_FROM', $arParams['FIELD_CODE'])
					)
				);

				$bDetailLink = $arParams['SHOW_DETAIL_LINK'] != 'N' && (!strlen($arItem['DETAIL_TEXT']) ? ($arParams['HIDE_LINK_WHEN_NO_DETAIL'] !== 'Y' && $arParams['HIDE_LINK_WHEN_NO_DETAIL'] != 1) : true);

				?>

				<div class="news-list-simple__item flexbox flex-auto flexbox--justify-between p p--28 outer-rounded-x grid-list__item shadow-hovered shadow-no-border-hovered color-dark-parent-all <?=$itemClass?>" id="<?=$this->GetEditAreaId($arItem['ID']);?>">
					<div class="flexbox gap gap--12">
						<?if($bDetailLink):?>
							<a href="<?=$arItem['DETAIL_PAGE_URL']?>" class="dark_link switcher-title font_18 color-dark-target lineclamp-3">
								<?=$arItem['NAME']?>
							</a>
						<?else:?>
							<span class="color_dark switcher-title font_18 lineclamp-3">
								<?=$arItem['NAME']?>
							</span>
						<?endif;?>
						<?if(strlen($arItem['FIELDS']['PREVIEW_TEXT'])):?>
							<div class="secondary-color font_14 lineclamp-4">
								<?=$arItem['FIELDS']['PREVIEW_TEXT'];?>
							</div>
						<?endif;?>
					</div>
					<?if($bActiveDate):?>
						<div class="font_13 primary-color mt mt--auto">
							<?=$arItem['DISPLAY_ACTIVE_FROM']?>
						</div>
					<?endif;?>
				</div>
			<?endforeach;?>

			<?if ($bMobileScrolledItems):?>
				<?if($arParams['IS_AJAX']):?>
					<div class="wrap_nav bottom_nav_wrapper">
				<?endif;?>
					<?$bHasNav = (strpos($arResult["NAV_STRING"], 'more_text_ajax') !== false);?>
					<div class="bottom_nav mobile_slider <?=($bHasNav ? '' : ' hidden-nav');?>" data-parent=".news-list-simple" data-append=".grid-list" <?=($arParams["IS_AJAX"] ? "style='display: none; '" : "");?>>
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
			<div class="bottom_nav <?=($bMobileScrolledItems ? 'hide-600' : '');?>" <?=($arParams['IS_AJAX'] ? "style='display: none; '" : "");?> data-parent=".news-list-simple" data-append=".grid-list">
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