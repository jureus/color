<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);

$bImage = isset($arResult["FIELDS"]["DETAIL_PICTURE"]) && strlen($arResult["FIELDS"]["DETAIL_PICTURE"]['SRC']);

$bDetailText = isset($arResult["FIELDS"]["DETAIL_TEXT"]) && strlen($arResult["FIELDS"]["DETAIL_TEXT"]);
$bPreviewText = isset($arResult["FIELDS"]["PREVIEW_TEXT"]) && strlen($arResult["FIELDS"]["PREVIEW_TEXT"]);
$bCallbackForm = $arParams['FORM'] === 'Y';

$templateData = [];
TSolution\Template\Page::setLinkedBlocks($arResult, $arParams, $templateData);
?>
<div class="vacancy-detail detail <?=($templateName = $component->{"__parent"}->{"__template"}->{"__name"});?> flexbox gap gap--48">
	<?if ($bImage || $arResult['FORMATED_PROPERTIES']):?>
		<div class="vacancy-detail__top flexbox gap gap--12">
			<?if ($bImage):?>
				<div class="ui-card">
					<div class="ui-card__image ui-card__image--ratio-vacancy">
						<img src="<?=$arResult['DETAIL_PICTURE']['SRC'];?>" 
							class="ui-card__img img image-rounded-x" 
							alt="<?=$arResult['DETAIL_PICTURE']['ALT'] ?: $arResult['NAME'];?>" 
							title="<?=$arResult['DETAIL_PICTURE']['TITLE'] ?: $arResult['NAME'];?>" 
							loading="lazy" decoding="async"
						>
					</div>
				</div>
			<?endif;?>

			<?if ($arResult['FORMATED_PROPERTIES']):?>
				<?TSolution\Functions::showBlockHtml([
					'FILE' => 'ui/teasers.php',
					'PARAMS' => [
						'ITEMS' => $arResult['FORMATED_PROPERTIES'],
					],
				])?>
			<?endif;?>
		</div>
	<?endif;?>

	<?if ($bPreviewText|| $bDetailText || $bCallbackForm):?>
		<div class="vacancy-detail__description flexbox gap gap--32">
			<?if ($bPreviewText):?>
				<div class="vacancy-detail__description-preview no-margin-p font_20">
					<?if ($arResult["DETAIL_TEXT_TYPE"] == "text"):?>
						<p><?=$arResult["FIELDS"]["PREVIEW_TEXT"];?></p>
					<?else:?>
						<?=$arResult["FIELDS"]["PREVIEW_TEXT"];?>
					<?endif;?>
				</div>
			<?endif;?>
			
			<?if ($bDetailText):?>
				<div class="vacancy-detail__description-detail no-margin-p">
					<?if ($arResult["DETAIL_TEXT_TYPE"] == "text"):?>
						<p><?=$arResult["FIELDS"]["DETAIL_TEXT"];?></p>
					<?else:?>
						<?=$arResult["FIELDS"]["DETAIL_TEXT"];?>
					<?endif;?>
				</div>
			<?endif;?>

			<?if ($bCallbackForm):?>
				<div class="order-info-btns flexbox flexbox--row">
					<div>
						<button class="btn btn-default btn-lg animate-load" 
							data-event="jqm" 
							data-name="resume" 
							data-autoload-POST="<?=TSolution::formatJsName($arResult['NAME']);?>" 
							data-param-id="<?=$arParams["FORM_ID"] ?: TSolution::getFormID(TSolution::partnerName.'_'.TSolution::solutionName.'_resume');?>"
							data-autohide=""
						><?=$arParams["FORM_BUTTON_TITLE"] ?: GetMessage('FORM_BUTTON_TITLE');?></button>
					</div>
				</div>
			<?endif;?>
		</div>
	<?endif;?>
</div>