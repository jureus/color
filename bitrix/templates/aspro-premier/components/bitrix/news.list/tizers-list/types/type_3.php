<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Localization\Loc;

$gridListClasses = ['grid-list'];
$gridListClasses[] = TSolution\Functions::getGridClassByCount(['992', '1200'], $arParams['ELEMENTS_COUNT']);
if ($bMobileScrolled) {
	$gridListClasses[] = 'mobile-scrolled mobile-offset mobile-scrolled--items-2';
}

$gridItemClasses = ['grid-list__item color-theme-parent-all ui-card--image-scale'];

$imageWrapperClasses = $infoClasses = $nameClasses = $textClasses = [];

if ($arParams['TEXT_POSITION'] == 'BOTTOM') {
	$imageWrapperClasses[] = 'outer-rounded-x';
	$infoClasses[] = 'mt mt--12';
	$nameClasses[] = 'link-opacity-color';
}
else {
	$imageCardRatio = match(strval($arParams["ELEMENTS_COUNT"])){
		'4' => 'ui-card__image--ratio-1',
		'5' => 'ui-card__image--ratio-0-787',
		default => '',
	};
	$imageWrapperClasses[] = 'height-100 ' . $imageCardRatio;
	$infoClasses[] = 'ui-card__info--absolute';
	$gridItemClasses[] = 'cover outer-rounded-x';
	$nameClasses[] = 'color_light relative z-index-1';
	$textClasses[] = 'color_light relative z-index-1';
}

$gridListClasses = implode(' ', $gridListClasses);
$gridItemClasses = implode(' ', $gridItemClasses);
$imageWrapperClasses = implode(' ', $imageWrapperClasses);
$infoClasses = implode(' ', $infoClasses);
$nameClasses = implode(' ', $nameClasses);
$textClasses = implode(' ', $textClasses);
?>
<div class="ui-cards <?=$gridListClasses?>">
	<?foreach ($arResult['ITEMS'] as $arItem):?>
		<?
		$this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem['IBLOCK_ID'], 'ELEMENT_EDIT'));
		$this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem['IBLOCK_ID'], 'ELEMENT_DELETE'), ['CONFIRM' => Loc::getMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')]);

		$name = $arItem['NAME'];
		$link = $arItem['PROPERTIES']['LINK']['VALUE'];
		?>
		<div class="ui-card <?=$gridItemClasses?>" id="<?=$this->GetEditAreaId($arItem['ID'])?>">
			<?if ($link && $arParams['TEXT_POSITION'] !== 'BOTTOM'):?>
				<a href="<?=$link?>" class="ui-card__link"></a>
			<?endif;?>

			<?						
			$image = ($arItem['DETAIL_PICTURE'] ? $arItem['DETAIL_PICTURE']['ID'] : '');
			$imagePath = $image ? CFile::GetPath($image) : '';
			?>
			<div class="ui-card__image <?=$imageWrapperClasses?>">
				<?if ($link && $arParams['TEXT_POSITION'] == 'BOTTOM'):?>
					<a href="<?=$link?>">
				<?endif;?>

					<img 
						src="<?=$imagePath?>" 
						class="ui-card__img img" 
						alt="<?=htmlspecialcharsbx(empty($arItem['DETAIL_PICTURE']['ALT']) ? $arItem['NAME'] : $arItem['DETAIL_PICTURE']['ALT'])?>" 
						title="<?=htmlspecialcharsbx(empty($arItem['DETAIL_PICTURE']['TITLE']) ? $arItem['NAME'] : $arItem['DETAIL_PICTURE']['TITLE'])?>"
					/>

				<?if ($link && $arParams['TEXT_POSITION'] == 'BOTTOM'):?>
					</a>
				<?endif;?>
			</div>

			<div class="ui-card__info <?=$infoClasses?>">
				<?if ($link && $arParams['TEXT_POSITION'] == 'BOTTOM'):?>
					<a class="ui-card__title switcher-title font_16 color-theme-target dark_link <?=$nameClasses?>" href="<?=$link?>">
				<?else:?>
					<div class="ui-card__title switcher-title font_16 <?=$nameClasses?>">
				<?endif;?>

						<?=$name?>

				<?if ($link && $arParams['TEXT_POSITION'] == 'BOTTOM'):?>
					</a>
				<?else:?>
					</div>
				<?endif;?>
				
				<?if (strlen($arItem['FIELDS']['DETAIL_TEXT'])):?>
					<div class="ui-card__text font_14 mt mt--8 <?=$textClasses?>"><?=$arItem['DETAIL_TEXT']?></div>
				<?endif;?>
			</div>
		</div>
	<?endforeach;?>
</div>
