<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);

if (empty($arResult['SECTIONS'])) return;

$isAjax = $arParams['IS_AJAX'];

$randString = $this->randString();
$viewType = $arParams['SHOW_DETAIL_LINK'] !== 'N' ? 'type_2' : 'type_1';
?>

<div class="flexbox gap gap--48">
	<?foreach ($arResult['SECTIONS'] as $SID => $arSection):?>
		<?
		$arSectionButtons = CIBlock::GetPanelButtons($arSection['IBLOCK_ID'], 0, $arSection['ID'], array('SESSID' => false, 'CATALOG' => true));
		$this->AddEditAction($arSection['ID'], $arSectionButtons['edit']['edit_section']['ACTION_URL'], CIBlock::GetArrayByID($arSection['IBLOCK_ID'], 'SECTION_EDIT'));
		$this->AddDeleteAction($arSection['ID'], $arSectionButtons['edit']['delete_section']['ACTION_URL'], CIBlock::GetArrayByID($arSection['IBLOCK_ID'], 'SECTION_DELETE'), array('CONFIRM' => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
		?>
		<div class="relative" id="<?=$this->GetEditAreaId($arSection['ID']);?>">
			<?/* section info */?>
			<?if ($arParams['SHOW_SECTION_PREVIEW_DESCRIPTION'] === 'Y'):?>
				<?/* section title */?>
				<?if ($arParams['SHOW_SECTION_NAME'] != 'N' && strlen($arSection['NAME'])):?>
					<h3 class="switcher-title"><?=$arSection['NAME'];?></h3>
				<?endif;?>
				<?/* */?>

				<?/* section description */?>
				<?if (strlen($arSection['DESCRIPTION']) && strpos($_SERVER['REQUEST_URI'], 'PAGEN') === false):?>
					<div class="text_before_items mb mb--24">
						<?=$arSection['DESCRIPTION']?>
					</div>
				<?endif;?>
				<?/* */?>
			<?endif;?>
			<?/* */?>
			
			<div class="accordion-type-1">
				<?include __DIR__."/types/{$viewType}.php"?>
			</div>
		</div>
	<?endforeach;?>
</div>

<?// bottom pagination?>
<?if ($arParams['DISPLAY_BOTTOM_PAGER']):?>
	<div class="bottom_nav_wrapper">
		<div class="bottom_nav animate-load-state<?=($arResult['NAV_STRING'] ? ' has-nav' : '');?>" <?=($isAjax ? "style='display: none; '" : "");?> data-parent=".item-views" data-append=".items.row">
			<?=$arResult['NAV_STRING']?>
		</div>
	</div>
<?endif;?>