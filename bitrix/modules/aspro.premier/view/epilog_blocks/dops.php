<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use \Bitrix\Main\Localization\Loc;

$bTab = isset($tabCode) && $tabCode === 'dops';
?>
<?//show dops block?>
<?if ($arParams["SHOW_DOPS"] === 'Y'):?>
	<?if ($bTab):?>
		<?if (!isset($bShow_dops)):?>
			<?$bShow_dops = true;?>
		<?else:?>
			<div class="tab-pane<?=(!($iTab++) ? ' active' : '');?>" id="dops">
				<?$APPLICATION->ShowViewContent('PRODUCT_DOPS_INFO');?>
			</div>
		<?endif;?>
	<?else:?>
		<div class="detail-block ordered-block dops" id="dops">
			<?TSolution\Template\Epilog\Blocks::showBlockTitle($arParams["~T_DOPS"]);?>
			<?$APPLICATION->ShowViewContent('PRODUCT_DOPS_INFO');?>
		</div>
	<?endif;?>
<?endif;?>