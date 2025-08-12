<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

//options from \Aspro\Functions\CAsproPremier::showBlockHtml
$bMobile = defined('TEMPLATE_TYPE') && TEMPLATE_TYPE === 'mobile';
$arOptions = $arConfig['PARAMS'];
?>

<div class="tabs arrow_scroll tabs--in-section<?=$bMobile ? '' : ' arrow_scroll';?>">
	<ul class="nav nav-tabs font_14 font_weight--600<?=$bMobile ? ' mobile-scrolled mobile-offset' : '';?>">
		<li class="bordered rounded-4 active">
			<a href="#all" data-toggle="tab" data-filter="all"><?=GetMessage($arOptions['ALL_ITEMS_LANG']);?></a>
		</li>
		
		<?foreach ($arOptions['ITEMS'] as $value):?>
			<li class="bordered rounded-4 ">
				<a href="#d-<?=$value?>" data-toggle="tab" data-filter=".d-<?=$value?>">
					<?=$value?>
				</a>
			</li>
		<?endforeach;?>
	</ul>
</div>