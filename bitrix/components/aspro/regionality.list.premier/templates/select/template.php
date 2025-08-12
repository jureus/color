<?
use Bitrix\Main\Localization\Loc;

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

global $arTheme;
$this->setFrameMode(true);

$bShowText = $arParams['ONLY_ICON'] != 'Y';
$arIconSize = match($arParams['ICON_SIZE']) {
	'md' => ['WIDTH' => 17, 'HEIGHT' => 17],
	default => ['WIDTH' => 11, 'HEIGHT' => 11],
};
$iconClassList = 'icon-block__icon icon-block__icon--'.$arParams['ICON_SIZE'].' banner-light-icon-fill fill-dark-target';
?>
<?if(!$arResult['POPUP']):?>
	<?if(
		(
			$arResult['USE_REGIONALITY'] &&
			$arResult['CURRENT_REGION']
		) ||
		(
			!$arResult['USE_REGIONALITY'] &&
			$arResult['SHOW_CITY'] &&
			strlen($arResult['CURRENT_REGION_TITLE_IN_HEADER'])
		)
	):?>
		<?if ($arResult['USE_REGIONALITY']):?>
			<div class="regions relative region_wrapper dropdown-select dropdown-select--with-dropdown fill-dark-parent-all color-dark-parent-all">
				<button type="button" class="js_city_change dropdown-select__title regions__chooser fill-dark-light-block btn--no-btn-appearance" data-name="city_chooser" data-param-href="<?=$arResult['URI'];?>" data-param-form_id="city_chooser">
					<?=TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/header_icons.svg#region-'.$arParams['ICON_SIZE'], $iconClassList, $arIconSize);?>
					<?if ($bShowText):?>
						<span class="regions__name icon-block__text font_13 color-dark-target link-opacity-color">
							<?=$arResult['CURRENT_REGION_TITLE_IN_HEADER'];?>
						</span>
					<?endif;?>
				</button>

				<div class="dropdown-select__list dropdown-menu-wrapper theme-root dropdown-menu-wrapper--woffset">
					<div class="dropdown-menu-inner rounded-x scrollbar">
						<?foreach($arResult['REGIONS'] as $id => $arItem):?>
							<div class="more_item dropdown-select__list-item">
								<span
									class="dropdown-menu-item font_15 button-rounded-x fill-monochrome<?=($id == $arResult['CURRENT_REGION']['ID'] ? ' dropdown-menu-item--current' : '')?>"
									data-region_id="<?=$arItem['ID']?>"
									data-prefix="<?=$arItem['PREFIX_URL'];?>"
									data-href="<?=urldecode($arItem['URL'])?>"
								><?=$arItem['NAME']?></span>
							</div>
						<?endforeach;?>
					</div>
				</div>
			</div>
		<?else:?>
			<div class="regions relative no-pointer-events">
				<button type="button" class="regions__chooser js_city_chooser js_city_change fill-dark-light-block btn--no-btn-appearance">
					<?=TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/header_icons.svg#region-'.$arParams['ICON_SIZE'], $iconClassList, $arIconSize);?>
					<?if ($bShowText):?>
						<span class="regions__name icon-block__text font_13 color-dark-target link-opacity-color">
							<?=$arResult['CURRENT_REGION_TITLE_IN_HEADER'];?>
						</span>
					<?endif;?>
				</button>
			</div>
		<?endif;?>
	<?endif;?>
<?endif;?>
