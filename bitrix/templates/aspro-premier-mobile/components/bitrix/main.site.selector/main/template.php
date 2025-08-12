<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);
?>
<?if($arParams['IS_AJAX']):?>
	<link rel="stylesheet" href="<?=$stylesPath = $templateFolder.'/style.css';?>">
<?endif;?>
<?
$siteSelectorName = $arParams['SITE_SELECTOR_NAME'] ?? '';
$nameField = match ($siteSelectorName) {
	'FROM_LANG' => "LANG",
	'FROM_SITE_NAME' => "NAME",
	default => "NAME",
};
$arParams['ICON_SIZE'] = $arParams['ICON_SIZE'] ?: 'sm';
$arIconSize = match($arParams['ICON_SIZE']) {
	'md' => ['WIDTH' => 18, 'HEIGHT' => 18],
	default => ['WIDTH' => 15, 'HEIGHT' => 14],
};
$iconClassList = ['icon-block__icon icon-block__icon--'.$arParams['ICON_SIZE'].' fill-dark-target banner-light-icon-fill menu-light-icon-fill'];
?>
<div class="sites fill-dark-parent-all color-dark-parent-all">
	<div class="dropdown-select dropdown-select--with-dropdown">
		<div class="dropdown-select__list dropdown-menu-wrapper dropdown-menu-wrapper--visible dropdown-menu-wrapper--woffset<?=($arParams['DROPDOWN_TOP'] ? ' dropdown-menu-wrapper--top' : '')?><?=($arParams['DROPDOWN_HALF'] ? ' dropdown-menu-wrapper--half' : '')?> theme-root">
			<div class="dropdown-menu-inner button-rounded-x">
				<?
				$counter = 1;
				foreach ($arResult["SITES"] as $key => $arSite):?>
					<?
					$siteLink = '';

					if (
						(is_array($arSite['DOMAINS']) && strlen($arSite['DOMAINS'][0])) 
						|| strlen($arSite['DOMAINS'])
					) {
						$siteLink = is_array($arSite['DOMAINS']) ? $arSite['DOMAINS'][0] : $arSite['DOMAINS'];
						$siteLink .= $arSite['DIR'];

						if (strpos($siteLink, 'http://') === false && strpos($siteLink, 'https://') === false) {
							$siteLink = '//'.$siteLink;
						}
					}
					
					if ($arSite["CURRENT"] == "Y" && !$arParams['ONLY_ICON']) {
						$arCurrent = $arSite;
						$arCurrentLink = $siteLink;
					}
					
					$optionClassList = '';
					if ($counter === 1) {
						$optionClassList .= ' sites__option--first';
					}
					if ($counter === count($arResult["SITES"])) {
						$optionClassList .= ' sites__option--last';
					}
					?>
					<?if($arSite["CURRENT"] == "Y"):?>
						<div class="dropdown-select__list-item font_15">
							<div class="dropdown-menu-item button-rounded-x dropdown-menu-item--current">
								<div class="line-block line-block--gap line-block--justify-between stroke-dark-light">
									<span><?=$arSite[$nameField]?></span>
									<?=TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/form_icons.svg#checkmark', 'icon-block__icon icon-block__icon--sm stroke-dark-target', ['WIDTH' => 10, 'HEIGHT' => 7]);?>
								</div>
							</div>
						</div>
					<?else:?>
						<div class="dropdown-select__list-item font_15">
							<a class="dropdown-menu-item button-rounded-x dark_link" href="<?=$siteLink?>">
								<span><?=$arSite[$nameField]?></span>
							</a>
						</div>
					<?endif;?>
				<?
				$counter++;
				endforeach;?>
			</div>
		</div>

		<div class="sites__select icon-block fill-dark-light-block font_13">
			<span class="<?=TSolution\Utils::implodeClasses($iconClassList);?>">
				<?=TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/header_icons.svg#globe-'.$arParams['ICON_SIZE'], 'wrapper', $arIconSize);?>
			</span>

			<?if (!$arParams['ONLY_ICON']):?>
				<div class="icon-block__text sites__current link-opacity-color color-dark-target banner-light-text<?=($nameField === 'LANG') ? ' text-upper' : '';?>"><?=$arCurrent[$nameField]?></div>
				<?if (is_array($arResult["SITES"]) && count($arResult["SITES"]) > 1):?>
					<span class="fill-dark-target banner-light-icon-fill menu-light-icon-fill">
						<?=TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/arrows.svg#down', 'icon-block__icon icon-block__icon--dropdown dropdown-select__icon-down', ['WIDTH' => 5, 'HEIGHT' => 4]);?>
					</span>
				<?endif;?>
			<?endif;?>
		</div>
	</div>
</div>