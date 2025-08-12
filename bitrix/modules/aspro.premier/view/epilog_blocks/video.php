<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

$bTab = isset($tabCode) && $tabCode === 'video';
?>
<?//show video block?>
<?if ($templateData['VIDEO']):?>
	<?if ($bTab):?>
		<?if (!isset($bShow_video)):?>
			<?$bShow_video = true;?>
		<?else:?>
			<div class="tab-pane<?=(!($iTab++) ? ' active' : '')?>" id="video">
				<?$APPLICATION->ShowViewContent('PRODUCT_VIDEO_INFO');?>
			</div>
		<?endif;?>
	<?else:?>
		<div class="detail-block ordered-block video" id="video">
			<?TSolution\Template\Epilog\Blocks::showBlockTitle($arParams["~T_VIDEO"]);?>
			<?$APPLICATION->ShowViewContent('PRODUCT_VIDEO_INFO');?>
		</div>
	<?endif;?>
	<?TSolution\Extensions::init(['ui-card', 'iframe_appear', 'skeleton', 'video']);?>
<?endif;?>