<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

// options from TSolution\Functions::showBlockHtml
$arOptions = $arConfig['PARAMS'];
$arPhones = $arOptions['PHONES'];

if (!$arPhones) return;
?>
<div class="mobilemenu__menu">
	<div class="mobilemenu__menu-item mobilemenu__menu-item--parent">
		<div class="link-wrapper fill-dark-parent-all color-dark-parent-all">
			<a class="icon-block no-decoration color-dark-target" href="<?=$arPhones[0]['HREF']?>" rel="nofollow">
				<span class="icon-block__content">
					<span class="font_15 fw-500"><?=$arPhones[0]['PHONE']?></span>

					<?if (isset($arPhones[0]['DESCRIPTION'])):?>
						<span class="phones__phone-descript font_13 secondary-color"><?=$arPhones[0]['DESCRIPTION']?></span>
					<?endif;?>
					
					<?=$arOptions['MORE_ARROW']?>
				</span>
			</a>
			<span class="toggle_block"></span>
		</div>
		
		<ul class="mobilemenu__menu-dropdown dropdown dropdown--no-shadow line-block--gap-0">
			<?=$arOptions['BACK_BUTTON'];?>
			
			<?if ($arOptions['MENU_TITLE']):?>
				<li class="mobilemenu__menu-item mobilemenu__menu-item--title">
					<div class="link-wrapper">
						<span class="flexbox pt pt--8 mb mb--16">
							<span class="line-block line-block--gap line-block--gap-16">
								<span class="font_18 fw-500 color_dark"><?=$arOptions['MENU_TITLE'];?></span>
							</span>
						</span>
					</div>
				</li>
			<?endif;?>

			<?foreach ($arPhones as $arItem):?>
				<li class="mobilemenu__menu-item">
					<div class="link-wrapper fill-dark-parent-all">
						<a class="dark_link phone flexbox flexbox--direction-row flexbox--justify-between p-block p-block--12" href="<?=$arItem['HREF']?>" rel="nofollow">
							<div class="mobile__menu-item-text">
								<span class="font_15 fw-500"><?=$arItem['PHONE']?></span>
								
								<?if (strlen($arItem['DESCRIPTION'])):?>
									<span class="phones__phone-descript font_13 secondary-color">
										<?=$arItem['DESCRIPTION'];?>
									</span>
								<?endif;?>
							</div>

							<?=$arItem['ICON'];?>
						</a>
					</div>
				</li>
			<?endforeach;?>

			<?if ($arOptions['CALLBACK']):?>
				<li class="mobilemenu__menu-item mobilemenu__menu-item--callback mt mt--16">
					<?=$arOptions['CALLBACK'];?>
				</li>
			<?endif;?>
		</ul>
	</div>
</div>