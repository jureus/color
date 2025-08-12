<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>
<div class="subscribe-side-block p-inline p-inline--20 pb pb--20 pt pt--40 bordered outer-rounded-x centered">
	<?=TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/news/ui-elements.svg#aside-subscribe', 'stroke-theme-svg', ['WIDTH' => 40, 'HEIGHT' => 40]);?>
	<div class="subscribe-side-block__text mt mt--16 <?=$arParams["PARAMS"]["DOP_CLASS"] ? $arParams["PARAMS"]["DOP_CLASS"] : ''?>">
		<span><?=GetMessage("SUBSCRIBE_TEXT")?></span>
	</div>
	<div class="subscribe-side-block__button pt pt--40">
		<div class="btn btn-secondary-black btn-wide btn-sm"  data-event="jqm" data-param-type="subscribe" data-name="subscribe">
			<?=GetMessage("ADD_USER")?>
		</div>
  </div>
</div>