<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

/**
 * @var array $arParams
 * @var array $arSection
 */
?>
<?foreach ($arSection['ITEMS'] as $index => $arItem):?>
	<?
	$this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem['IBLOCK_ID'], 'ELEMENT_EDIT'));
	$this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem['IBLOCK_ID'], 'ELEMENT_DELETE'), array('CONFIRM' => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));

	$tabID = "accordion-$randString-$index";
	?>
	<div class="item-accordion-wrapper shadow-hovered shadow-no-border-hovered" id="<?=$this->GetEditAreaId($arItem['ID']);?>">
		<a role="button" href="#<?=$tabID;?>" class="accordion-head width-100 accordion-close collapsed accordion-close" data-toggle="collapse" data-parent="#<?=$tabID;?>">
			<div class="accordion-head-inner line-block line-block--justify-between line-block--gap line-block--gap-12 line-block--flex-wrap">
				<div class="line-block line-block--column line-block--align-flex-start line-block--gap line-block--gap-12 line-block--shrink text-align-left">
					<span class="switcher-title font_18"><?=$arItem['NAME'];?></span>

					<?if ($arItem['DISPLAY_PROPERTIES']):?>
						<div class="font_13 secondary-color">
							<?
							$arProps = [];
							foreach ($arItem['DISPLAY_PROPERTIES'] as $code => $arProperty) {
								if ($code !== 'PAY') {
									$html = '<span class="category-separator-sibling category-separator-sibling--inline category-separator-sibling--padding-right">';
									
									if ($code === 'QUALITY') {
										$html .= $arProperty['NAME'].': ';
									}

									if (is_array($arProperty['DISPLAY_VALUE'])) {
										$html .= implode('&nbsp;/&nbsp;', $arProperty['DISPLAY_VALUE']);
									} else {
										$html .= $arProperty['DISPLAY_VALUE'];
									}

									$html .= '</span>';
									$arProps[] = $html;
								}
							}
							?>
							<?=implode('<span class="category-separator category-separator--no-margin-left"></span>', $arProps);?>
						</div>
					<?endif;?>
				</div>
				
				<?if (
					isset($arItem['DISPLAY_PROPERTIES']['PAY']) 
					&& $arItem['DISPLAY_PROPERTIES']['PAY']['DISPLAY_VALUE']
				):?>
					<div class="color_dark font_16 fw-500 no-shrinked pr pr--32">
						<?=$arItem['DISPLAY_PROPERTIES']['PAY']['DISPLAY_VALUE'];?>
					</div>
				<?endif;?>
			</div>
			<?=TSolution::showIconSvg('right-arrow wrapper', SITE_TEMPLATE_PATH.'/images/svg/Plus_lg.svg');?>
		</a>
		
		<div class="panel-collapse collapse" id="<?=$tabID;?>">
			<div class="accordion-body">
				<?/* preview text */?>
				<?if (strlen($arItem['FIELDS']['PREVIEW_TEXT'])):?>
					<div class="font_15 no-margin-p">
						<?if ($arItem['PREVIEW_TEXT_TYPE'] == 'text'):?>
							<p><?=$arItem['FIELDS']['PREVIEW_TEXT']?></p>
						<?else:?>
							<?=$arItem['FIELDS']['PREVIEW_TEXT']?>
						<?endif;?>
					</div>
				<?endif;?>
				<?/* */?>

				<?/* form button */?>
				<?if ($arParams['FORM'] === 'Y'):?>
					<div class="order-info-btns flexbox flexbox--row">
						<div>
							<button class="btn btn-default btn-lg animate-load" 
								data-event="jqm" 
								data-name="resume" 
								data-autoload-POST="<?=TSolution::formatJsName($arItem['NAME']);?>" 
								data-param-id="<?=$arParams["FORM_ID"] ?: TSolution::getFormID(TSolution::partnerName.'_'.TSolution::solutionName.'_resume');?>"
								data-autohide=""
							><?=$arParams["FORM_BUTTON_TITLE"] ?: GetMessage('FORM_BUTTON_TITLE');?></button>
						</div>
					</div>
				<?endif;?>
				<?/* */?>
			</div>
		</div>
	</div>
<?endforeach;?>