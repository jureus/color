<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use \Bitrix\Main\Localization\Loc;

$bTab = isset($tabCode) && $tabCode === 'order_form';
?>
<?//show order and sale block?>

<?if ($templateData['ORDER_BTN']):?>
	<?if ($bTab):?>
		<?if (!isset($bShow_order_form)):?>
			<?$bShow_order_form = true;?>
		<?else:?>
			<div class="tab-pane<?=(!($iTab++) ? ' active' : '');?>" id="order_form">
				<?$APPLICATION->ShowViewContent('PRODUCT_ORDER_SALE_INFO');?>
			</div>
		<?endif;?>
	<?else:?>
		<div class="detail-block ordered-block order_form" id="order_form">
			<div class="outer-rounded-x bordered p p--32">
				<?$APPLICATION->ShowViewContent('PRODUCT_ORDER_SALE_INFO');?>
			</div>
		</div>
	<?endif;?>
<?endif;?>