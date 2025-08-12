<?if(!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true ) die();?>

<?//options from \Aspro\Functions\CAsproPremier::showBlockHtml?>
<?$arOptions = $arConfig['PARAMS'];?>

<div class="contact-property contact-property--address">
	<?if ($arOptions['TITLE']):?>
		<div class="contact-property__label font_18 color_dark switcher-title"><?=$arOptions['TITLE'];?></div>
	<?endif;?>
	
	<?if ($arOptions['LABEL']):?>
		<div class="contact-property__label font_13 secondary-color"><?=$arOptions['LABEL'];?></div>
	<?endif;?>
	
	<div itemprop="address" class="contact-property__value <?=($arOptions['CLASS'] ?: 'color_dark')?>">
		<?=$arOptions['VALUE'];?>
	</div>
</div>