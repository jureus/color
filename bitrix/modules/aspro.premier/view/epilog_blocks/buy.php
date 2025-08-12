<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use \Bitrix\Main\Localization\Loc;

$bTab = isset($tabCode) && $tabCode === 'buy';
?>
<?//show buy block?>
<?if ($arParams["SHOW_BUY"] === 'Y'):?>
	<?if ($bTab):?>
		<?if (!isset($bShow_buy)):?>
			<?$bShow_buy = true;?>
		<?else:?>
			<div class="tab-pane<?=(!($iTab++) ? ' active' : '');?>" id="buy">
				<?$APPLICATION->ShowViewContent('PRODUCT_BUY_INFO');?>
			</div>
		<?endif;?>
	<?else:?>
		<div class="detail-block ordered-block buy" id="buy">
			<?TSolution\Template\Epilog\Blocks::showBlockTitle($arParams["~T_BUY"]);?>
			<?$APPLICATION->ShowViewContent('PRODUCT_BUY_INFO');?>
		</div>
	<?endif;?>
<?endif;?>