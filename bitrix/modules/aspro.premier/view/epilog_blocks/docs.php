<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use \Bitrix\Main\Localization\Loc;

$bTab = isset($tabCode) && $tabCode === 'docs';
?>
<?//show docs block?>
<?if ($templateData['DOCUMENTS']):?>
	<?if ($bTab):?>
		<?if (!isset($bShow_docs)):?>
			<?$bShow_docs = true;?>
		<?else:?>
			<div class="tab-pane<?=(!($iTab++) ? ' active' : '');?>" id="docs">
				<?$APPLICATION->ShowViewContent('PRODUCT_FILES_INFO');?>
			</div>
		<?endif;?>
	<?else:?>
		<div class="detail-block ordered-block docs" id="docs">
			<?TSolution\Template\Epilog\Blocks::showBlockTitle($arParams["~T_DOCS"]);?>
			<?$APPLICATION->ShowViewContent('PRODUCT_FILES_INFO');?>
		</div>
	<?endif;?>
	<?TSolution\Extensions::init(['docs', 'rounded_columns']);?>
<?endif;?>