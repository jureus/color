<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use \Bitrix\Main\Localization\Loc;

$bTab = isset($tabCode) && $tabCode === 'preview_text';
?>
<?//show desc block?>
<?if ($templateData['PREVIEW_TEXT']):?>
	<?if ($bTab):?>
		<?if (!isset($bShow_preview_text)):?>
			<?$bShow_preview_text = true;?>
		<?else:?>
			<div class="tab-pane<?=(!($iTab++) ? ' active' : '')?>" id="preview_text">
				<?$APPLICATION->ShowViewContent('PRODUCT_PREVIEW_TEXT_INFO');?>
			</div>
		<?endif;?>
	<?else:?>
		<div class="detail-block ordered-block preview_text" id="preview_text">
			<?$APPLICATION->ShowViewContent('PRODUCT_PREVIEW_TEXT_INFO');?>
		</div>
	<?endif;?>
<?endif;?>