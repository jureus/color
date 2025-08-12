<?if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();?>
<?//$arOptions from \Aspro\Functions\CAsproPremier::showBlockHtml?>
<?
use \Bitrix\Main\Localization\Loc;
use TSolution\Template\DisplayTypes as DisplayTypes;

$arOptions = $arConfig['PARAMS'];

$currentDisplayType = DisplayTypes::getInstance()->getCurrent();
?>
<div class="filter-panel__part-right hide-600">
	<div class="toggle-panel">
		<?foreach (DisplayTypes::ITEMS as $displayType):?>
			<?
			$url = TSolution\Utils::getCurPageParamRawUrlEncoded(
				['display' => $displayType], 
				$arOptions['DEL_URL_PARAMS']
			);
			?>
			<?if ($currentDisplayType == $displayType):?>
				<span title="<?=DisplayTypes::getLang($displayType);?>" class="toggle-panel__item toggle-panel__item--current"><?=TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/catalog/toggle_view.svg#'.$displayType, 'fill-dark-light', ['WIDTH' => '12px', 'HEIGHT' => '12px']);?></span>
			<?else:?>
				<a rel="nofollow prefetch" href="<?=$url;?>" data-url="<?=$url?>" title="<?=DisplayTypes::getLang($displayType);?>" class="toggle-panel__item <?=DisplayTypes::getInstance()->getConditionalVisibleClass($displayType);?>"><?=TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/catalog/toggle_view.svg#'.$displayType, 'fill-dark-light', ['WIDTH' => '12px', 'HEIGHT' => '12px']);?></a>
			<?endif;?>
		<?endforeach;?>
	</div>
</div>
<?TSolution\Extensions::init('toggle_panel');?>