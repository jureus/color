<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use \Bitrix\Main\Localization\Loc;

$bTab = isset($tabCode) && $tabCode === 'delivery';
?>
<?//show delivery block?>
<?if ($arParams["SHOW_DELIVERY"] === 'Y'):?>
	<?if ($bTab):?>
		<?if (!isset($bShow_delivery)):?>
			<?$bShow_delivery = true;?>
		<?else:?>
			<div class="tab-pane<?=(!($iTab++) ? ' active' : '');?>" id="delivery">
				<?$APPLICATION->ShowViewContent('PRODUCT_DELIVERY_INFO');?>
			</div>
		<?endif;?>
	<?else:?>
		<div class="detail-block ordered-block delivery" id="delivery">
			<?TSolution\Template\Epilog\Blocks::showBlockTitle($arParams["~T_DELIVERY"]);?>
			<?$APPLICATION->ShowViewContent('PRODUCT_DELIVERY_INFO');?>
		</div>
	<?endif;?>
<?endif;?>