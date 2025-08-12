<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);

use Bitrix\Main\Localization\Loc;
?>
<?if($arParams['IS_AJAX']):?>
	<link rel="stylesheet" href="<?=$stylesPath = str_replace($_SERVER['DOCUMENT_ROOT'], '', __DIR__).'/style.css';?>">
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
$iconClassList = ['icon-block__icon icon-block__icon--'.$arParams['ICON_SIZE'].' fill-dark-target'];
?>
<?if($arResult['SITES']):?>
	<div class="mobilemenu__menu mobilemenu__menu--sites">
		<ul class="mobilemenu__menu-list">
			<li class="mobilemenu__menu-item mobilemenu__menu-item--with-icon mobilemenu__menu-item--parent">
				<div class="link-wrapper bg-opacity-theme-parent-hover fill-theme-parent-all color-theme-parent-all">
					<?foreach ($arResult['SITES'] as $arSite):?>
						<?if ($arSite['CURRENT'] === 'Y'):?>
							<button class="btn--no-btn-appearance toggle_block color-dark-parent-all fill-dark-light-block width-100 text-align-left line-block line-block--gap line-block--gap-12<?=$nameField === 'LANG' ? ' text-upper' : '';?>" title="<?=htmlspecialcharsbx($arSite[$nameField]);?>">
								<span class="<?=TSolution\Utils::implodeClasses($iconClassList);?>">
									<?=TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/header_icons.svg#globe-'.$arParams['ICON_SIZE'], 'wrapper', $arIconSize);?>
								</span>
								<span class="font_15 flex-1 color-dark-target link-opacity-color">
									<?=$arSite[$nameField];?>
								</span>
								<?=TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/arrows.svg#right', 'icon-block__icon icon-block__icon--sm down fill-dark-target fill-dark-light-block', ['WIDTH' => 4, 'HEIGHT' => 5]);?>
							</button>
						<?endif;?>
					<?endforeach;?>
				</div>

				<ul class="mobilemenu__menu-dropdown dropdown line-block--gap-0">
					<?/* back button */?>
					<?TSolution\Functions::showBlockHtml(['FILE' => 'menu/mobile/partials/button_prev.php']);?>
					<?/** */?>

					<li class="mobilemenu__menu-item mobilemenu__menu-item--title">
						<div class="link-wrapper">
							<span class="flexbox pt pt--8 mb mb--16">
								<span class="line-block line-block--gap line-block--gap-16">
									<span class="font_18 fw-500 color_dark"><?=Loc::getMessage('T_'.$nameField);?></span>
								</span>
							</span>
						</div>
					</li>

					<?foreach($arResult['SITES'] as $arSite):?>
						<?
						$siteLink = '';
						if(
							(
								is_array($arSite['DOMAINS']) && 
								strlen($arSite['DOMAINS'][0])
							) || 
							strlen($arSite['DOMAINS'])
						){
							$siteLink = is_array($arSite['DOMAINS']) ? $arSite['DOMAINS'][0] : $arSite['DOMAINS'];
							$siteLink .= $arSite['DIR'];

							if(strpos($siteLink, 'http://') === false && strpos($siteLink, 'https://') === false){
								$siteLink = '//'.$siteLink;
							}
						}
						?>
						<li class="mobilemenu__menu-item<?=($arSite['CURRENT'] === 'Y' ? ' mobilemenu__menu-item--selected' : '');?>">
							<div class="link-wrapper stroke-dark-light-block color-dark-parent-all stroke-dark-parent-all">
								<a class="no-decoration color-dark-target" href="<?=$siteLink;?>" title="<?=htmlspecialcharsbx($arSite[$nameField]);?>">
									<span class="line-block line-block--gap line-block--justify-between">
										<span class="font_14 text-upper"><?=$arSite[$nameField];?></span>
										<?if ($arSite['CURRENT'] === 'Y'):?>
											<?=TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/form_icons.svg#checkmark', 'icon-block__icon icon-block__icon--sm stroke-dark-target', ['WIDTH' => 10, 'HEIGHT' => 7]);?>
										<?endif;?>
									</span>
								</a>
							</div>
						</li>
					<?endforeach;?>
				</ul>
			</li>
		</ul>
	</div>
<?endif;?>