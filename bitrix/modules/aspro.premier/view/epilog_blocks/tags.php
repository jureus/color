<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

$bTab = isset($tabCode) && $tabCode === 'tags';
?>
<?//show tags block?>
<?if ($arParams["DETAIL_USE_TAGS"] == "Y" && $templateData["TAGS"]):?>
	<?if (!isset($html_tags)):?>
		<?ob_start();?>
			<?$arTags = explode(",", $templateData['TAGS']);?>
			<div class="line-block line-block--6 line-block--6-vertical line-block--flex-wrap">
				<?foreach ($arTags as $text):?>
					<div class="line-block__item">
						<a href="<?=SITE_DIR;?>search/index.php?tags=<?=htmlspecialcharsex($text);?>" class="bordered chip chip--transparent" rel="nofollow">
							<span class="chip__label font_14"><?=$text;?></span>
						</a>
					</div>
				<?endforeach;?>
			</div>
		<?$html_tags = trim(ob_get_clean());?>
	<?endif;?>

	<?if ($html_tags && strpos($html_tags, 'error') === false):?>
		<?if ($bTab):?>
			<?if (!isset($bShow_tags)):?>
				<?$bShow_tags = true;?>
			<?else:?>
				<div class="tab-pane<?=(!($iTab++) ? ' active' : '')?>" id="tags">
					<?=$html_tags;?>
				</div>
			<?endif;?>
		<?else:?>
			<div class="detail-block ordered-block tags" id="tags">
				<?=$html_tags;?>
			</div>
		<?endif;?>
	<?endif;?>
<?endif;?>
<?TSolution\Extensions::init('chip');?>