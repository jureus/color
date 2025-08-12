<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

// options from TSolution\Functions::showBlockHtml
$arOptions = $arConfig['PARAMS'];
$arPhones = $arOptions['PHONES'];

if (!$arPhones) return;

TSolution\Extensions::init('phones_dropdown');
?>
<div class="phones__inner phones__inner--with_dropdown fill-theme-parent <?=htmlspecialcharsbx($arOptions['CLASS'])?>">
	<?if ($arOptions['PHONE']):?>
		<span class="icon-block__only-icon fill-theme-hover menu-light-icon-fill fill-dark-light-block fill-theme-target">
			<?=$arOptions['PHONE']?>
		</span>
	<?endif;?>

	<div id="mobilephones" class="phones__dropdown">
		<div class="mobilephones__menu-dropdown dropdown dropdown--relative scrollbar mobile-scroll">
			<span class="mobilephones__close fill-dark-light fill-theme-hover" title="<?=htmlspecialcharsbx($arOptions['CLOSE_TITLE'])?>">
				<?=$arOptions['CLOSE']?>
			</span>

			<div class="mobilephones__menu-item mobilephones__menu-item--title">
				<span class="font_18 fw-500 color_dark">
					<?=$arOptions['TITLE']?>
				</span>
			</div>

			<?foreach ($arPhones as $arItem):?>
				<div class="mobilephones__menu-item">
					<div class="link-wrapper bg-opacity-theme-parent-hover fill-theme-parent-all">
						<a class="dark_link phone" href="<?=$arItem['HREF']?>" rel="nofollow">
							<span class="mobilephones__menu-item-content flexbox flexbox--direction-row flexbox--justify-between">
								<span class="mobilephones__menu-item-text">
									<span class="font_14"><?=$arItem['PHONE']?></span>

									<?if (strlen($arItem['DESCRIPTION'])):?>
										<span class="phones__phone-descript font_13 secondary-color"><?=$arItem['DESCRIPTION']?></span>
									<?endif;?>
								</span>

								<?=$arItem['ICON']?>
							</span>
						</a>
					</div>
				</div>
			<?endforeach;?>

			<?if ($arOptions['ADDITIONAL_BLOCKS']):?>
				<?foreach ($arOptions['ADDITIONAL_BLOCKS'] as $block):?>
					<?=$block?>
				<?endforeach;?>
			<?endif?>

			<?if ($arOptions['ADDITIONAL_DROPDOWNS']):?>
				<div class="mobilephones__additional-blocks">
					<?foreach ($arOptions['ADDITIONAL_DROPDOWNS'] as $block):?>
						<?=$block?>
					<?endforeach;?>
				</div>
			<?endif?>
		</div>
	</div>
</div>
