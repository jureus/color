<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use \Bitrix\Main\Localization\Loc;

$bTab = isset($tabCode) && $tabCode === 'phototags';
?>
<?//show desc block?>
<?if ($templateData['BANNER_CHAR_PHOTOS']):?>
	<?if ($bTab):?>
		<?if (!isset($bShow_phototags)):?>
			<?$bShow_phototags = true;?>
		<?else:?>
			<div class="tab-pane<?=(!($iTab++) ? ' active' : '')?>" id="phototags">
				<?$APPLICATION->ShowViewContent('BANNER_CHAR_PHOTOS');?>
			</div>
		<?endif;?>
	<?else:?>
		<div class="detail-block ordered-block phototags" id="phototags">
			<?$APPLICATION->ShowViewContent('BANNER_CHAR_PHOTOS');?>
		</div>
	<?endif;?>
<?endif;?>