<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true ) die();

//options from \Aspro\Functions\CAsproPremier::showBlockHtml
$arOptions = $arConfig['PARAMS'];


$wrapperClassList = [];
if ($arOptions['WRAPPER_CLASS']) {
	$wrapperClassList[] = $arOptions['WRAPPER_CLASS'];
}
$wrapperClassList[] = 'grid-list'.TSolution\Functions::getGridClassByCount(['768', '992'], 4);
$wrapperClassList[] = 'mobile-scrolled mobile-offset mobile-scrolled--items-2';

$wrapperClassList = TSolution\Utils::implodeClasses($wrapperClassList);
?>
<div class="<?=$wrapperClassList;?>">
	<?foreach ($arOptions['ITEMS'] as $arItem):?>
		<div class="grid-list__item outer-rounded-x grey-bg">
			<div class="p p--20 color-theme-parent-all tizers-list__item--images-position-TOP tizers-list__item--column">
				<div class="flexbox">
					<div class="font_13 secondary-color"><?=$arItem['NAME'];?></div>
					<div class="font_15 color_dark mt mt--40"><?=$arItem['VALUE'];?></div>
				</div>
			</div>
		</div>
	<?endforeach;?>
</div>