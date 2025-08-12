<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

//options from \Aspro\Functions\CAsproPriority2::showBlockHtml
$bMobile = defined('TEMPLATE_TYPE') && TEMPLATE_TYPE === 'mobile';
$arOptions = $arConfig['PARAMS'];
?>

<div class="tabs arrow_scroll tabs--in-section<?=$bMobile ? '' : ' arrow_scroll';?>">
	<ul class="nav-tabs relative<?=$bMobile ? ' mobile-scrolled mobile-offset' : '';?>">
		<li class="font_14 button-rounded-x<?=$arOptions['HAS_YEAR'] ? '' : ' active';?>">
			<?if ($arOptions['HAS_YEAR']):?>
				<a href="<?=$GLOBALS['APPLICATION']->GetCurPageParam('', array('year'));?>" class="nav-tabs__item button-rounded-x color-theme-hover no-decoration<?=$arOptions['HAS_YEAR'] ? '' : ' active';?>">
					<?=GetMessage($arOptions['ALL_ITEMS_LANG']);?>
				</a>
			<?else:?>
				<span class="nav-tabs__item button-rounded-x<?=$arOptions['HAS_YEAR'] ? '' : ' active';?>">
					<?=GetMessage($arOptions['ALL_ITEMS_LANG']);?>
				</span>
			<?endif;?>
		</li>
		
		<?foreach ($arOptions['ITEMS'] as $value):?>
			<?$bSelected = ($arOptions['HAS_YEAR'] && $value == $arOptions['YEAR']);?>
			<li class="font_14 button-rounded-x<?=$bSelected ? ' active' : '';?>">
				<?if (!$bSelected):?>
					<a href="<?=$GLOBALS['APPLICATION']->GetCurPageParam('year='.$value, ['year']);?>" class="nav-tabs__item button-rounded-x color-theme-hover no-decoration<?=$bSelected ? ' active' : '';?>">
						<?=$value;?>
					</a>
				<?else:?>
					<span class="nav-tabs__item button-rounded-x<?=$bSelected ? ' active' : '';?>">
						<?=$value;?>
					</span>
				<?endif;?>
			</li>
		<?endforeach;?>
	</ul>
</div>