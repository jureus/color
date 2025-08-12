<?
if(!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true ) die();

use \Bitrix\Main\Localization\Loc;
$this->setFrameMode(true);

$elTitle = $arParams['ELEMENT_TITLE'] ? $arParams['ELEMENT_TITLE'] : GetMessage('PRODUCT_TITLE');
?>

<?if($arResult['ITEMS']):?>
	<div class="sale-linked <?=$templateName?>-template grid-list grid-list--items gap gap--16">
		<?foreach($arResult['ITEMS'] as $i => $arItem):?>
			<?
			// edit/add/delete buttons for edit mode
			$this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem['IBLOCK_ID'], 'ELEMENT_EDIT'));
			$this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem['IBLOCK_ID'], 'ELEMENT_DELETE'), array('CONFIRM' => Loc::getMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
			
			?>
			<?
			$bNotInlineSvg = isset($arItem['PROPERTIES']['NOT_INLINE_SVG']) && $arItem['PROPERTIES']['NOT_INLINE_SVG']['VALUE'] === 'Y';
			
			$image = ($arItem['DETAIL_PICTURE'] ? $arItem['DETAIL_PICTURE']['ID'] : '');
			if (isset($arItem['PROPERTIES']['TIZER_ICON']) && $arItem['PROPERTIES']['TIZER_ICON']['VALUE']) {
				$image = $arItem['PROPERTIES']['TIZER_ICON']['VALUE'];
			}
			$imagePath = $image ? CFile::GetPath($image) : '';
			?>
			<div class="line-block line-block--gap line-block--gap-12 line-block--align-normal" id="<?=$this->GetEditAreaId($arItem['ID'])?>">
				<div class="">
					<?if (strpos($imagePath, '.svg') !== false && !$bNotInlineSvg):?>
						<?=TSolution::showIconSvg(' fill-theme tizers-list__item-image-icon', $imagePath);?>
					<?else:?>
						<img 
							src="<?=$imagePath?>" 
							class="tizers-list__item-image-picture" 
							alt="<?=htmlspecialcharsbx(empty($arItem['DETAIL_PICTURE']['ALT']) ? $arItem['NAME'] : $arItem['DETAIL_PICTURE']['ALT'])?>" 
							title="<?=htmlspecialcharsbx(empty($arItem['DETAIL_PICTURE']['TITLE']) ? $arItem['NAME'] : $arItem['DETAIL_PICTURE']['TITLE'])?>"
						/>
					<?endif;?>
				</div>
				<span class="font_13 color_222 flexbox--align-self-center">
					<?=$arItem['NAME'];?>
				</span>
			</div>
		<?endforeach;?>
	</div>
<?endif;?>