<?
if(!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true ) die();

use \Bitrix\Main\Localization\Loc;
$this->setFrameMode(true);
?>

<?if($arResult['ITEMS']):?>
	<div class="sale-linked <?=$templateName?>-template">
		<?$title = $arParams['TITLE'] ?: GetMessage('SALES_TITLE_BLOCK')?>
		<div class="fw-500 font_14 color_222 mb mb--8"><?=$title;?></div>

		<div class="grid-list grid-list--items outer-rounded-x bordered gap gap--0 overflow-block">
			<?foreach($arResult['ITEMS'] as $i => $arItem):?>
				<?
				// edit/add/delete buttons for edit mode
				$this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem['IBLOCK_ID'], 'ELEMENT_EDIT'));
				$this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem['IBLOCK_ID'], 'ELEMENT_DELETE'), array('CONFIRM' => Loc::getMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
				?>
				<div class="sale-linked__item p p--16 border-bottom link-opacity-color link-opacity-color--hover" id="<?=$this->GetEditAreaId($arItem['ID'])?>" data-event="jqm" data-param-form_id="fast_view_sale" data-name="fast_view_sale" data-param-iblock_id="<?=$arItem["IBLOCK_ID"];?>" data-param-id="<?=$arItem["ID"];?>">
					<div class="line-block line-block--gap line-block--gap-12 line-block--align-normal">
						<span>
							<?=TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH . '/images/svg/catalog/item_icons.svg#sale', '', [
								'WIDTH' => 24,
								'HEIGHT' => 24,
							]);?>
						</span>
						<span class="font_14 flexbox--align-self-center">
							<?=$arItem['NAME'];?>
						</span>
					</div>	
				</div>
			<?endforeach;?>
		</div>
	</div>
<?endif;?>