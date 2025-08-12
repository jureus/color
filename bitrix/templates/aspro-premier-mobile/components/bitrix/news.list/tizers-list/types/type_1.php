<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Localization\Loc;

$gridListClasses = ['grid-list'];
$gridListClasses[] = TSolution\Functions::getGridClassByCount(['992', '1200'], $arParams['ELEMENTS_COUNT']);
if ($bMobileScrolled) {
	$gridListClasses[] = 'mobile-scrolled mobile-offset mobile-scrolled--items-2';
}

$gridItemClasses = ['grid-list__item outer-rounded-x'];
if ($arParams['BORDERED'] === 'Y') {
	$gridItemClasses[] = 'bordered shadow-hovered shadow-no-border-hovered';
}

if ($arParams['FON'] === 'Y') {
	$gridItemClasses[] = 'grey-bg';
}
else {
	$gridItemClasses[] = 'white-bg';
}

$itemClasses = ['p p--24 color-theme-parent-all'];
$imageWrapperClasses = [];

if ($arParams['IMAGE_POSITION'] == 'TOP') {
	$itemClasses[] = 'tizers-list__item--column';
	$imageWrapperClasses[] = 'mb mb--40';
}
else {
	$imageWrapperClasses[] = 'mr mr--20';
}

$gridListClasses = implode(' ', $gridListClasses);
$gridItemClasses = implode(' ', $gridItemClasses);
$itemClasses = implode(' ', $itemClasses);
$imageWrapperClasses = implode(' ', $imageWrapperClasses);
?>
<div class="tizers-list__items-wrapper <?=$gridListClasses?>">
	<?foreach ($arResult['ITEMS'] as $arItem):?>
		<?
		$this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem['IBLOCK_ID'], 'ELEMENT_EDIT'));
		$this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem['IBLOCK_ID'], 'ELEMENT_DELETE'), ['CONFIRM' => Loc::getMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')]);

		$name = $arItem['NAME'];
		$link = $arItem['PROPERTIES']['LINK']['VALUE'];
		?>
		<div class="tizers-list__item-wrapper <?=$gridItemClasses?>">
			<div class="tizers-list__item <?=$itemClasses?>" id="<?=$this->GetEditAreaId($arItem['ID'])?>">
				<?
				$bNotInlineSvg = isset($arItem['PROPERTIES']['NOT_INLINE_SVG']) && $arItem['PROPERTIES']['NOT_INLINE_SVG']['VALUE'] === 'Y';
				
				$image = ($arItem['DETAIL_PICTURE'] ? $arItem['DETAIL_PICTURE']['ID'] : '');
				if (isset($arItem['PROPERTIES']['TIZER_ICON']) && $arItem['PROPERTIES']['TIZER_ICON']['VALUE']) {
					$image = $arItem['PROPERTIES']['TIZER_ICON']['VALUE'];
				}
				$imagePath = $image ? CFile::GetPath($image) : '';
				?>
				<?if ($image):?>
					<div class="tizers-list__item-image-wrapper <?=$imageWrapperClasses?>">
						<?if ($link):?>
							<a class="tizers-list__item-link flexbox" href="<?=$link?>">
						<?endif;?>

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

						<?if ($link):?>
							</a>
						<?endif;?>
					</div>
				<?endif;?>

				<div class="tizers-list__item-text-wrapper">
					<?if ($link):?>
						<a class="tizers-list__item-link dark_link tizers-list__item-name switcher-title color-theme-target font_16" href="<?=$link?>">
					<?else:?>
						<span class="tizers-list__item-name switcher-title link-opacity-color font_16">
					<?endif;?>

							<?=$name?>

					<?if ($link):?>
						</a>
					<?else:?>
						</span>
					<?endif;?>
					
					<?if (strlen($arItem['FIELDS']['DETAIL_TEXT'])):?>
						<span class="tizers-list__item-descr font_14"><?=$arItem['DETAIL_TEXT']?></span>
					<?endif;?>
				</div>
			</div>
		</div>
	<?endforeach;?>
</div>
