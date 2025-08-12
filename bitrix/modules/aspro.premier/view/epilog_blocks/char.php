<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use \Bitrix\Main\Localization\Loc;

$bTab = isset($tabCode) && $tabCode === 'char';
?>
<?//show char block?>
<?if ($templateData['SHOW_CHARACTERISTICS']):?>
	<?if ($bTab):?>
        <?$arTabs[$tabCode] = ['classList' => []];

        if (empty($templateData['VISIBLE_PROPS_BLOCK'])) {
            $arTabs[$tabCode]['classList'][] = 'hidden';
        }?>
		<?if (!isset($bShow_char)):?>
			<?$bShow_char = true;?>
		<?else:?>
			<div class="tab-pane<?=(!($iTab++) ? ' active' : '')?>" id="char">
				<?$APPLICATION->ShowViewContent('PRODUCT_PROPS_INFO');?>
			</div>
		<?endif;?>
	<?else:?>
		<div class="detail-block ordered-block char <?=empty($templateData['VISIBLE_PROPS_BLOCK']) ? ' hidden' : '';?>" id="char">
			<?TSolution\Template\Epilog\Blocks::showBlockTitle($arParams["~T_CHAR"]);?>
			<?$APPLICATION->ShowViewContent('PRODUCT_PROPS_INFO');?>
		</div>
	<?endif;?>
	<?TSolution\Extensions::init(['chars']);?>
<?endif;?>
