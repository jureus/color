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
	?>
	<div class="item-accordion-wrapper shadow-hovered shadow-no-border-hovered" id="<?=$this->GetEditAreaId($arItem['ID']);?>">
		<div class="accordion-head accordion-head--visual-only width-100 no-decoration pr pr--24">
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
			<?if (
				!$arParams['HIDE_LINK_WHEN_NO_DETAIL']
				|| (
					$arParams['HIDE_LINK_WHEN_NO_DETAIL'] 
					&& !!strlen(trim($arItem['DETAIL_TEXT']))
				)
			):?>
				<a href="<?=$arItem['DETAIL_PAGE_URL'];?>" class="item-link-absolute"></a>
			<?endif;?>
		</div>
	</div>
<?endforeach;?>