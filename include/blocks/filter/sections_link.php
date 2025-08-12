<?if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();?>

<?//options from \Aspro\Functions\CAsproPremier::showBlockHtml?>
<?
$arOptions = $arConfig['PARAMS'];
$bMobile = defined('TEMPLATE_TYPE') && TEMPLATE_TYPE === 'mobile';
TSolution\Extensions::init(['tabs']);
$noMarginClass = $arOptions['NO_MARGIN'] ? 'tabs--no-margin' : '';
?>

<div class="tabs tabs--in-section <?=$noMarginClass?> swipeignore<?=$bMobile ? '' : ' arrow_scroll';?>">
	<ul class="nav nav-tabs<?=$bMobile ? ' mobile-scrolled mobile-offset' : '';?>"> 
		<li class="font_14 button-rounded-x no-shrinked<?=($arOptions['SECTION'] ? '' : ' active');?>">
			<?if ($arOptions['SECTION']):?>
				<a href="<?=$arOptions['BASE_URL'];?>"><?=GetMessage($arOptions['ALL_ITEMS_LANG'])?></a>
			<?else:?>
				<span><?=GetMessage($arOptions['ALL_ITEMS_LANG'])?></span>
			<?endif;?>
		</li>

		<?foreach ($arOptions['ITEMS'] as $arItem):?>
			<?$bSelected = ($arOptions['SECTION'] && $arItem['ID'] == $arOptions['SECTION']['ID']);?>
			<li class="font_14 button-rounded-x no-shrinked<?=($bSelected ? ' active' : '');?>">
				<?if ($bSelected):?>
					<span><?=$arItem['NAME'];?></span>
				<?else:?>
					<a href="<?=$arItem['SECTION_PAGE_URL'];?>"><?=$arItem['NAME'];?></a>
				<?endif;?>
			</li>
		<?endforeach;?>
</div>