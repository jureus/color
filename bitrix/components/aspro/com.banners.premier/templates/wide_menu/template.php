<?
if(!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);

if (empty($arResult['ITEMS'])) return;
?>
<div class="side_banners">
	<?foreach ($arResult['ITEMS'] as $arItem):?>
		<?
		if (!$arParams['HIDE_ICONS']) {
			$this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem['IBLOCK_ID'], 'ELEMENT_EDIT'));
			$this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem['IBLOCK_ID'], 'ELEMENT_DELETE'), array('CONFIRM' => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
		}

		$picture = $arItem['PREVIEW_PICTURE']['SRC'] ?: $arItem['DETAIL_PICTURE']['SRC'];
		$link = $arItem['PROPERTIES']['LINKIMG']['VALUE'];
		$arItem['FORMAT_NAME'] = strip_tags($arItem['~NAME']);
		?>
		<div class="ui-card ui-card--image-scale cover cover--full image-rounded-x" <?=$arParams['HIDE_ICONS'] ? '' : 'id="'.$this->GetEditAreaId($arItem['ID']).'"';?>>
			<div class="ui-card__image ui-card__image--ratio-264-320">
				<img src="<?=$picture;?>" class="ui-card__img img" alt="<?=htmlspecialcharsbx($arItem['FORMAT_NAME']);?>" title="<?=htmlspecialcharsbx($arItem['FORMAT_NAME']);?>" decoding="async">
			</div>
			
			<div class="ui-card__info ui-card__info--absolute ui-card__info--absolute-off-20 flexbox gap gap--4">
				<?if (strlen(trim($arItem['PREVIEW_TEXT']))):?>
					<div class="color_light--opacity font_13 lineclamp-2 z-index-1">
						<?=$arItem['PREVIEW_TEXT'];?>
					</div>
				<?endif;?>
	
				<div class="switcher-title color_light lineclamp-2 z-index-1">
					<?=$arItem['~NAME'];?>
				</div>
			</div>

			<?if ($link):?>
				<a href="<?=$link;?>" class="ui-card__link"></a>
			<?endif;?>
		</div>
	<?endforeach;?>
</div>