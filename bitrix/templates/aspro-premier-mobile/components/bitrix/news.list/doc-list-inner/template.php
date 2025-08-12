<?php if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();?>
<?php
$this->setFrameMode(true);

use \Bitrix\Main\Localization\Loc;

if (!$arResult['SECTIONS']) return;

// view type
$arParams['VIEW_TYPE'] = $arParams['VIEW_TYPE'] ?: 'list';
$bViewTypeBlock = $arParams['VIEW_TYPE'] === 'block';
$bViewTypeList = $arParams['VIEW_TYPE'] !== 'block';

// decorations
$bBordered = $arParams['BORDERED'] !== "N";
$bFon = $arParams['FON'] === "Y";

// settings
$bHasNav = (strpos($arResult["NAV_STRING"], 'more_text_ajax') !== false);
$bMobileScrolled = $arParams['MOBILE_SCROLLED'] === true || $arParams['MOBILE_SCROLLED'] === 'Y';

$listClasses = [];
if ($bMobileScrolled) {
	$listClasses[] = 'mobile-scrolled mobile-scrolled--items-2 mobile-offset';
}
if ($bViewTypeBlock) {
	$listClasses[] = 'grid-list--items grid-list--items-2-from-768 grid-list--items-3-from-1200 grid-list--gap-12';
}
if ($bViewTypeList) {
	$listClasses[] = 'grid-list--items grid-list--items-2-from-768 grid-list--no-gap grid-list--gap-column-12 ';
}

$itemClassList = ['fill-dark-parent-all shadow-hovered shadow-no-border-hovered outer-rounded-x'];
if ($bBordered) {
	$itemClassList[] = 'bordered';
}
if ($bFon) {
	$itemClassList[] = 'grey-bg';
}

$listClasses = TSolution\Utils::implodeClasses($listClasses);
$itemClassList = TSolution\Utils::implodeClasses($itemClassList);
?>
<div class="doc-list-inner doc-list-inner--view-<?=$arParams['VIEW_TYPE'];?> grid-list grid-list--items gap--48">
	<?foreach ($arResult['SECTIONS'] as $arSection):?>
		<?
		$areaSectionId = '';
		if ($arParams['LINKED_MODE'] == 'Y') {
			$panelButtons = CIBlock::GetPanelButtons($arSection['IBLOCK_ID'], 0, $arSection['ID'], ['SESSID' => false, 'CATALOG' => true]);
			$this->AddEditAction($arSection['ID'], $panelButtons['edit']['edit_section']['ACTION_URL'], CIBlock::GetArrayByID($arSection['IBLOCK_ID'], 'SECTION_EDIT'));
			$this->AddDeleteAction($arSection['ID'], $panelButtons['edit']['delete_section']['ACTION_URL'], CIBlock::GetArrayByID($arSection['IBLOCK_ID'], 'SECTION_DELETE'), ['CONFIRM' => Loc::getMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')]);

			$areaSectionId = $this->GetEditAreaId($arSection['ID']);
		}
		?>
		<div id="<?=$areaSectionId;?>" class="doc-list-inner__section">
			<?if ($arSection['NAME']):?>
				<div class="doc-list-inner__section-content mb mb--24">
					<?if ($arParams['SHOW_SECTION_NAME'] != 'N'):?>
						<?if (strlen($arSection['NAME'])):?>
							<div class="doc-list-inner__section-title switcher-title font_24 color_dark mb mb--16">
								<?=$arSection['NAME'];?>
							</div>
						<?endif;?>
					<?endif;?>

					<?if ($arParams['SHOW_SECTION_PREVIEW_DESCRIPTION'] == 'Y' && strlen($arSection['DESCRIPTION']) && strpos($_SERVER['REQUEST_URI'], 'PAGEN') === false):?>
						<div class="doc-list-inner__section-description">
							<?=$arSection['DESCRIPTION'];?>
						</div>
					<?endif;?>
				</div>
			<?endif;?>

			<div class="doc-list-inner__list grid-list grid-list--rounded <?=$listClasses;?>">
				<?if ($arParams['IS_AJAX']):?>
					<?$APPLICATION->RestartBuffer();?>
				<?endif;?>

				<?include __DIR__."/types/{$arParams['VIEW_TYPE']}.php";?>

				<?if ($arParams['SHOW_NAVIGATION_PAGER'] == 'Y' && $arParams['IS_AJAX']):?>
					<div class="bottom_nav_wrapper nav-compact">
						<div class="bottom_nav hide-600" <?=($arParams['IS_AJAX'] ? "style='display: none; '" : "");?>
								data-parent=".doc-list-inner" data-append=".doc-list-inner__list">
							<?if ($arParams['DISPLAY_BOTTOM_PAGER']):?>
								<?=$arResult['NAV_STRING'];?>
							<?endif;?>
						</div>
					</div>
					<?die();?>
				<?endif;?>

				<?if ($bMobileScrolled && $arParams['SHOW_NAVIGATION_PAGER'] == 'Y'):?>
					<div class="bottom_nav mobile_slider <?=($bHasNav ? '' : ' hidden-nav');?>"
						data-parent=".doc-list-inner"
						data-append=".doc-list-inner__list"
						<?=($arParams['IS_AJAX'] ? "style='display: none; '" : "");?>
					>
						<?if ($bHasNav):?>
							<?=$arResult['NAV_STRING'];?>
						<?endif;?>
					</div>
				<?endif;?>
			</div>
		</div>
	<?endforeach;?>

	<?// bottom pagination?>
	<?if ($arParams['SHOW_NAVIGATION_PAGER'] == 'Y' && $arParams['DISPLAY_BOTTOM_PAGER']):?>
		<div class="wrap_nav bottom_nav_wrapper">
			<div class="bottom_nav_wrapper nav-compact">
				<div class="bottom_nav hide-600"
					data-parent=".doc-list-inner"
					data-append=".doc-list-inner__list"
					<?=($arParams['IS_AJAX'] ? "style='display: none; '" : "");?>
				>
					<?=$arResult['NAV_STRING'];?>
				</div>
			</div>
		</div>
	<?endif;?>
</div>
