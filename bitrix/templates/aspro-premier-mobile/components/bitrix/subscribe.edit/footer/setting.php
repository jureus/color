<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();
?>
<div class="subscribe-block footer-grid footer-grid--3-992">
	<?ob_start();?>
	<?$APPLICATION->IncludeFile(SITE_DIR."include/footer/left_subscribe_text.php", Array(), Array(
			"MODE" => "php",
			"NAME" => "Subscribe text",
		)
	);?>
	<?$html = trim(ob_get_clean());?>
	<?if ($html):?>
		<div class="subscribe-block__part--left footer-grid-column-span">
			<div class="subscribe-block__text font_15 fw-600">
				<?=$html;?>
			</div>
		</div>
	<?endif;?>

	<div class="subscribe-block__part--right<?=($html ? ' width-100' : '')?>">
		<div class="form">
			<form action="<?=SITE_DIR.$arParams['PAGE']?>" method="post" class="subscribe-form">
				<?=bitrix_sessid_post();?>
				<input type="hidden" name="FORMAT" value="html" />
				<input type="hidden" name="PostAction" value="Add" />
				<input type="hidden" name="ID" value="<?=$arResult['SUBSCRIPTION']['ID']?>" />

				<?foreach ($arResult['RUBRICS'] as $arRubric):?>
					<input type="hidden" name="RUB_ID[]" value="<?=$arRubric['ID']?>" />
				<?endforeach;?>

				<input type="text" name="EMAIL" class="form-control subscribe-input required" placeholder="<?=GetMessage('EMAIL_INPUT')?>" value="<?=$arResult['USER_EMAIL'] ? $arResult['USER_EMAIL'] : (strlen($arResult['SUBSCRIPTION']['EMAIL']) ? $arResult['SUBSCRIPTION']['EMAIL'] : $arResult['REQUEST']['EMAIL'])?>" size="30" maxlength="255" />

                <?
                $isShowLicenses = TSolution::GetFrontParametrValue('SHOW_LICENCE') == "Y";
                $isLicenseAsCheckbox = TSolution::GetFrontParametrValue('LICENCE_AS_CHECKBOX') == "Y";
                $isShowLicensesAsCheckBox = $isShowLicenses && $isLicenseAsCheckbox;
                $isShowLicensesAsText = $isShowLicenses && !$isLicenseAsCheckbox;
                ?>

				<?if ($isShowLicensesAsText && !$arResult["ID"] ):?>
					<div class="licence_block">
						<label for="licenses_popup_subscribe">
							<span><?include(str_replace('//', '/', $_SERVER['DOCUMENT_ROOT'].SITE_DIR."include/licenses_text.php"))?></span>
						</label>
						<input type="checkbox" class="form-checkbox__input" id="licenses_popup_subscribe" checked name="licenses_subscribe" required value="Y">
					</div>
				<?endif;?>

				<div class="subscribe-form__save">
					<input type="submit" name="Save" class="subscribe-btn" value="" />
					<?=TSolution::showSpriteIconSvg(
						SITE_TEMPLATE_PATH.'/images/svg/arrows.svg#right-16-16',
						' subscribe-form__right-arrow', [
							'WIDTH' => 16,
							'HEIGHT' => 16
						]
					);?>
				</div>
			</form>
		</div>
	</div>
</div>
