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
			<div class="regions relative">
				<button type="button" class="regions__chooser js_city_chooser animate-load btn--no-btn-appearance color-dark-parent-all fill-dark-light-block" data-event="jqm" data-name="city_chooser" data-param-href="<?=$arResult['URI'];?>" data-param-form_id="city_chooser">
					<?=TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/header_icons.svg#region-'.$arParams['ICON_SIZE'], $iconClassList, $arIconSize);?>
					<?if ($bShowText):?>
						<span class="regions__name icon-block__text font_13 color-dark-target link-opacity-color">
							<?=$arResult['CURRENT_REGION_TITLE_IN_HEADER'];?>
						</span>
					<?endif;?>
				</button>
			</div>
		<?else:?>
			<div class="regions relative no-pointer-events">
				<button type="button" class="regions__chooser js_city_chooser btn--no-btn-appearance color-dark-parent-all fill-dark-light-block">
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
<?else:?>
	<div class="form-body popup_regions <?=($arResult['ONLY_SEARCH_ROW'] ? 'only_search' : '')?>">
		<div class="autocomplete-block loadings" id="title-search-city">
			<div class="wrapper searchinput searchinput--lg">
				<input class="form-control autocomplete text" type="text" placeholder="<?=Loc::getMessage('CITY_PLACEHOLDER')?>">
				<div class="js-autocomplete-block"></div>
			</div>

			<?if($arResult['FAVORITS']):?>
				<div class="favorits">
					<div class="cities line-block line-block--4 line-block--flex-wrap">
						<?foreach($arResult['FAVORITS'] as $arItem):?>
							<div class="item favorits__item line-block__item font_13">
								<a href="<?=$arItem['URL']?>" data-id="<?=$arItem['ID']?>" data-locid="<?=$arItem['LOCATION_ID']?>" class="name favorits__link js-change-region chip chip--sm"><span class="chip__label"><?=$arItem['NAME']?></span></a>
							</div>
						<?endforeach;?>
					</div>
				</div>
			<?endif;?>
		</div>

		<?if(!$arResult['ONLY_SEARCH_ROW']):?>
			<div class="items ext_view">
				<?if($arResult['REGIONS']):?>
					<div class="block regions level1">
						<div class="title font_18 font_weight--600 color_dark"><?=GetMessage('OKRUG')?></div>
						<div class="items_block scrollbar"></div>
					</div>

					<div class="block regions level2">
						<div class="title font_18 font_weight--600 color_dark"><?=GetMessage('REGION')?></div>
						<div class="items_block scrollbar"></div>
					</div>

					<div class="block cities">
						<div class="title font_18 font_weight--600 color_dark"><?=Loc::getMessage('CITY')?></div>
						<div class="items_block scrollbar"></div>
					</div>
				<?endif;?>
			</div>
			<script>
			BX.message({
				OKRUG: '<?=GetMessageJS('OKRUG')?>',
				REGION: '<?=GetMessageJS('REGION')?>',
				CITY: '<?=GetMessageJS('CITY')?>',
			});
			</script>
		<?endif;?>
	</div>
<?endif;?>
