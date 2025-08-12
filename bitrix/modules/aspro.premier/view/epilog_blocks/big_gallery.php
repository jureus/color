<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use \Bitrix\Main\Localization\Loc;

$bTab = isset($tabCode) && $tabCode === 'big_gallery';
?>
<?//show gallery block?>
<?if ($templateData['BIG_GALLERY']):?>
	<?if ($bTab):?>
		<?if (!isset($bShow_big_gallery)):?>
			<?$bShow_big_gallery = true;?>
		<?else:?>
			<div class="tab-pane<?=(!($iTab++) ? ' active' : '');?>" id="big_gallery">
				<?$APPLICATION->ShowViewContent('PRODUCT_BIG_GALLERY_INFO');?>
			</div>
		<?endif;?>
	<?else:?>
		<div class="detail-block ordered-block big_gallery" id="big_gallery">
			<?TSolution\Template\Epilog\Blocks::showBlockTitle($arParams["~T_BIG_GALLERY"]);?>
			<?$APPLICATION->ShowViewContent('PRODUCT_BIG_GALLERY_INFO');?>
		</div>
	<?endif;?>
	<?TSolution\Extensions::init(['gallery']);?>
<?endif;?>