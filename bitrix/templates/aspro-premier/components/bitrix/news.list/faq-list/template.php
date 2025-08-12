<?
if(!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);
if (empty($arResult['ITEMS'])) return;

$bColumns = $arParams['VIEW_TYPE'] === 'columns';
$iColumns = 2;
if ($bColumns) {
	$arItemColumns = array_fill(0, $iColumns, '');
}

$templateData['ITEMS'] = true;

$bShowTitle = $arParams['TITLE'] && $arParams['SHOW_TITLE'];
$bShowTitleLink = $arParams['RIGHT_TITLE'] && $arParams['RIGHT_LINK'];
$bShowLeftBlock = $arParams['LEFT_BLOCK'] && !$arParams['HIDE_LEFT_TEXT_BLOCK'];

$arParams['NAME_SIZE'] = $arParams['NAME_SIZE'] ?: 18;

$faqItemsClassList = ['flex-grow-1'];
if ($bColumns) {
	$faqItemsClassList[] = 'faq-items--grid grid-list row-gap row-gap--0';
	$faqItemsClassList[] = TSolution\Functions::getGridClassByCount([], $iColumns);
}
$faqItemsClassList = TSolution\Utils::implodeClasses($faqItemsClassList);
?>
<div class="faq-list <?=$templateName;?>-template">
	<?if (!$bShowLeftBlock):?>
		<?=\TSolution\Functions::showTitleBlock([
			'PATH' => 'faq-list',
			'PARAMS' => $arParams
		]);?>
	<?endif;?>

	<?if($arParams['MAXWIDTH_WRAP']):?>
		<div class="maxwidth-theme">
	<?endif;?>

		<div class="faq-container">
			<div class="flexbox flexbox--direction-row flexbox--column-t991">
				<?=\TSolution\Functions::showTitleInLeftBlock([
					'PATH' => 'faq-list',
					'PARAMS' => $arParams,
					'VISIBLE' => $bShowLeftBlock
				]);?>

				<div class="faq-items <?=$faqItemsClassList;?>">
					<?if (!$bColumns):?>
					<div class="accordion accordion-type-1">
					<?endif;?>
						<?foreach($arResult['ITEMS'] as $key => $arItem):?>
							<?
							// edit/add/delete buttons for edit mode
							$this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem['IBLOCK_ID'], 'ELEMENT_EDIT'));
							$this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem['IBLOCK_ID'], 'ELEMENT_DELETE'), array('CONFIRM' => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));

							$bShowBtn = $arItem['DISPLAY_PROPERTIES']['TITLE_BUTTON']['VALUE'] && ($arItem['DISPLAY_PROPERTIES']['LINK_BUTTON']['VALUE'] || $arItem['DISPLAY_PROPERTIES']['FORM_CODE']['VALUE']);

							if ($bColumns) ob_start();
							?>
							<div class="item-accordion-wrapper shadow-hovered shadow-no-border-hovered" id="<?=$this->GetEditAreaId($arItem['ID'])?>"<?=$bColumns ? " data-order='".$key."'" : '';?>>
								<a class="accordion-head accordion-close no-decoration" data-toggle="collapse" data-parent="#accordion<?=$arItem['ID']?>" href="#accordion<?=$arItem['ID']?>">
									<span class="switcher-title font_<?=$arParams['NAME_SIZE'];?>"><?=$arItem['NAME'];?></span>
									<?=TSolution::showIconSvg('right-arrow wrapper', SITE_TEMPLATE_PATH.'/images/svg/Plus_lg.svg');?>
								</a>
								<?if ($arItem['PREVIEW_TEXT'] || $bShowBtn):?>
									<div id="accordion<?=$arItem['ID']?>" class="panel-collapse collapse">
										<div class="accordion-body">
											<?if ($arItem['PREVIEW_TEXT']):?>
												<div class="accordion-preview">
													<?=$arItem['PREVIEW_TEXT']?>
												</div>
											<?endif;?>
											<?if ($bShowBtn):?>
												<div class="accordion-btn">
													<?if ($arItem['DISPLAY_PROPERTIES']['FORM_CODE']['VALUE']):?>
														<button type="button" class="btn btn-default btn-transparent-border animate-load" 
															data-event="jqm" 
															data-param-id="<?=TSolution::getFormID($arItem['DISPLAY_PROPERTIES']['FORM_CODE']['VALUE']);?>" 
															data-name="question"
														><?=$arItem['DISPLAY_PROPERTIES']['TITLE_BUTTON']['VALUE'];?></button>
													<?else:?>
														<a class="btn btn-default" href="<?=$arItem['DISPLAY_PROPERTIES']['LINK_BUTTON']['VALUE'];?>" target="_blank">
															<?=$arItem['DISPLAY_PROPERTIES']['TITLE_BUTTON']['VALUE'];?>
														</a>
													<?endif;?>
												</div>
											<?endif;?>
										</div>
									</div>
								<?endif;?>
							</div>
							<?
							if ($bColumns) {
								$arItemColumns[intval($key%$iColumns)] .= trim(ob_get_clean());
							}
							?>
						<?endforeach;?>
					<?if (!$bColumns):?>
					</div>
					<?endif;?>

					<?if ($bColumns):?>
						<?foreach ($arItemColumns as $items):?>
							<div class="accordion accordion-type-1 grid-list__item">
								<?=$items;?>
							</div>
						<?endforeach;?>
					<?endif;?>
				</div>
			</div>
		</div>

	<?if($arParams['MAXWIDTH_WRAP']):?>
		</div>
	<?endif;?>
</div>