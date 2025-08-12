<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();
$this->setFrameMode(false);
use \Bitrix\Main\Localization\Loc;

$isOCB = $arParams['IBLOCK_ID'] == TSolution::getFormID(VENDOR_PARTNER_NAME.'_'.VENDOR_SOLUTION_NAME.'_quick_buy');
?>
<div class="flexbox">
	<div class="form popup<?=($arResult['isFormNote'] == 'Y' ? ' success' : '')?><?=($arResult['isFormErrors'] == 'Y' ? ' error' : '')?>">
		<?if ($arResult["isFormNote"] == "Y") {?>
			<div class="form-header">
				<div class="text">
					<div class="title switcher-title font_24 color_222"><?=$arResult["IBLOCK_TITLE"]?></div>
				</div>
			</div>
			<div class="form-body">
				<div class="form-inner form-inner--popup">
					<div class="form-send">
						<div class="flexbox flexbox--direction-column flexbox--align-center">
							<div class="form-send__icon">
								<?=TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/form_icons.svg#success-80-80', 'fill-more-theme', ['WIDTH' => 80,'HEIGHT' => 80]);?>
							</div>
							<div class="form-send__info">
								<div class="form-send__info-title switcher-title font_24"><?=Loc::getMessage($isOCB ? "PHANKS_ORDER_TEXT" : "PHANKS_TEXT")?></div>
								<div class="form-send__info-text">
									<?if ($arResult["isFormErrors"] == "Y"):?>
										<?=$arResult["FORM_ERRORS_TEXT"]?>
									<?else:?>
										<?if ($arParams["SUCCESS_MESSAGE"]):?>
											<?=$arParams["~SUCCESS_MESSAGE"];?>
										<?else:?>
											<?=Loc::getMessage("SUCCESS_SUBMIT_FORM");?>
										<?endif;?>
										<script>
											if (arAsproOptions['THEME']['USE_FORMS_GOALS'] !== 'NONE') {
												var id = '_'+'<?=$arParams["IBLOCK_ID"]?>';
												var eventdata = {goal: 'goal_webform_success' + (arAsproOptions['THEME']['USE_FORMS_GOALS'] === 'COMMON' ? '' : id), params: <?=CUtil::PhpToJSObject($arParams, false)?>};
												BX.onCustomEvent('onCounterGoals', [eventdata]);
											}
											$('.ocb_frame').addClass('compact');
										</script>
									<?endif;?>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="form-footer">
				<?if ($arParams["DISPLAY_CLOSE_BUTTON"] != "N"):?>
					<div class="btn btn-transparent-border btn-lg jqmClose btn-wide"><?=($arParams["CLOSE_BUTTON_NAME"] ? $arParams["CLOSE_BUTTON_NAME"] : Loc::getMessage("SEND_MORE"));?></div>
				<?endif;?>
			</div>
		<?}else{?>
			<?=$arResult["FORM_HEADER"]?>
				<div class="form-header">
					<div class="text">
						<?if ($arResult["isIblockTitle"]) {?>
							<div class="title switcher-title font_24 color_222"><?=$arResult["IBLOCK_TITLE"]?></div>
						<?}?>
						<?if ($arResult["isIblockDescription"] && $arResult["IBLOCK_DESCRIPTION"]) {
							if ($arResult["IBLOCK_DESCRIPTION_TYPE"] == "text") {?>
								<div class="form_desc font_16"><p><?=$arResult["IBLOCK_DESCRIPTION"]?></p></div>
							<?}else{?>
								<div class="form_desc fornt_16"><?=$arResult["IBLOCK_DESCRIPTION"]?></div>
							<?}
						}?>
					</div>
				</div>
				<div class="form-body">
					<?if ($arResult['isFormErrors'] == 'Y'):?>
						<div class="form-error alert alert-danger">
							<?=$arResult['FORM_ERRORS_TEXT']?>
						</div>
					<?endif;?>
					
					<?if (is_array($arResult["QUESTIONS"])):?>
						<?foreach($arResult["QUESTIONS"] as $FIELD_SID => $arQuestion) {
							if ($arQuestion['STRUCTURE'][0]['FIELD_TYPE'] == 'hidden') {
								echo $arQuestion["HTML_CODE"];
							}else{?>
								<div class="row <?=(strpos($FIELD_SID, 'HIDDEN') !== false ? 'hidden' : '');?>" data-SID="<?=$FIELD_SID?>">
									<div class="col-md-12 <?=($arQuestion['FIELD_TYPE'] == 'checkbox' ? 'style_check bx_filter' : '');?>">
										<div class="form-group  <?=($arQuestion['VALUE'] || (in_array($arQuestion['FIELD_TYPE'], array('list', 'file', 'date', 'datetime', 'video', 'directory', 'sequence'))) ? "input-filed" : "");?>">
											
											<?=str_replace('for="', 'for="POPUP_', $arQuestion["CAPTION"]);?>
											<div class="input">
												<?=str_replace('id="', 'id="POPUP_', $arQuestion["HTML_CODE"])?>
												<?if ($arQuestion['FIELD_TYPE'] == "file" && $arQuestion['MULTIPLE'] == 'Y'):?>
													<div class="add_file color-theme"><span><?=GetMessage('JS_FILE_ADD');?></span></div>
												<?endif;?>
											</div>
											<?if (!empty($arQuestion["HINT"])) {?>
												<div class="hint"><?=$arQuestion["HINT"]?></div>
											<?}?>
										</div>
									</div>
								</div>
							<?}
						}?>
					<?endif;?>
					<?if ($arResult["isUseCaptcha"] === "Y"):?>
						<div class="captcha-row">
							<?=$arResult["CAPTCHA_CAPTION"];?>
							<div class="captcha_image">
								<img src="/bitrix/tools/captcha.php?captcha_sid=<?=htmlspecialcharsbx($arResult["CAPTCHACode"])?>" class="captcha_img" />
								<input type="hidden" name="captcha_sid" class="captcha_sid" value="<?=htmlspecialcharsbx($arResult["CAPTCHACode"])?>" />
								<div class="captcha_reload"></div>
								<span class="refresh"><a href="javascript:;" rel="nofollow"><?=GetMessage("REFRESH")?></a></span>
							</div>
							<div class="captcha_input">
								<input type="text" class="inputtext form-control captcha" name="captcha_word" size="30" maxlength="50" value="" required />
							</div>
						</div>
						<script type="text/javascript">BX.onCustomEvent("onRenderCaptcha");</script>
					<?endif;?>
				</div>
				<div class="form-footer clearfix">
					<div>
						<?=str_replace('class="', 'class="btn-lg btn-wide ', $arResult["SUBMIT_BUTTON"])?>
						<input type="hidden" value="web_form_submit" name="web_form_submit">
					</div>
					<?if ($arParams["SHOW_LICENCE"] == "Y"):?>
						<div class="licence_block">
							<label for="licenses_popup_<?=$arParams["IBLOCK_ID"];?>">
								<span><?include(str_replace('//', '/', $_SERVER['DOCUMENT_ROOT'].SITE_DIR."include/licenses_text.php"));?></span>
							</label>
							<input type="checkbox" class="form-checkbox__input" id="licenses_popup_<?=$arParams["IBLOCK_ID"];?>" checked name="licenses_popup" required value="Y">
						</div>
					<?endif;?>
				</div>
			<?=$arResult["FORM_FOOTER"]?>
		<?}?>
	</div>
</div>

<script>
	BX.message({
		FORM_FILE_DEFAULT: '<?=Loc::getMessage('FORM_FILE_DEFAULT')?>',
	});

	if (
		typeof appAspro === 'object' &&
		appAspro &&
		appAspro.phone
	) {
		appAspro.phone.init($('.popup form[name="<?=$arResult["IBLOCK_CODE"]?>"] input.phone'));
	}

	$(document).ready(function() {
		$('.popup form[name="<?=$arResult["IBLOCK_CODE"]?>"]').validate({
			ignore: ".ignore",
			submitHandler: function(form) {
				if ($('.popup form[name="<?=$arResult["IBLOCK_CODE"]?>"]').valid()) {
					$(form).find('button[type="submit"]').attr('disabled', 'disabled');

					BX.onCustomEvent('onSubmitForm', [{
						type: 'form_submit',
						form: form,
						form_name: '<?=$arResult["IBLOCK_CODE"]?>',
					}]);
				}
			},
			messages:{
				licenses_popup: {
					required : BX.message('JS_REQUIRED_LICENSES')
				}
			}
		});
		
		if (arAsproOptions['THEME']['DATE_MASK'].length) {
			$('.popup form[name="<?=$arResult["IBLOCK_CODE"]?>"] input.date').inputmask('datetime', {
				'inputFormat': arAsproOptions['THEME']['DATE_MASK'],
				'placeholder': arAsproOptions['THEME']['DATE_PLACEHOLDER'],
				'showMaskOnHover': false,
			});
		}

		if (arAsproOptions['THEME']['DATETIME_MASK'].length) {
			$('.popup form[name="<?=$arResult["IBLOCK_CODE"]?>"] input.datetime').inputmask('datetime', {
				'inputFormat': arAsproOptions['THEME']['DATETIME_MASK'],
				'placeholder': arAsproOptions['THEME']['DATETIME_PLACEHOLDER'],
				'showMaskOnHover': false,
			});
		}

		$('.jqmClose').closest('.jqmWindow').jqmAddClose('.jqmClose');

		$('.popup form[name="<?=$arResult["IBLOCK_CODE"]?>"] input[type=file]').uniform({
			fileButtonHtml: BX.message('JS_FILE_BUTTON_NAME'),
			fileDefaultHtml: BX.message('FORM_FILE_DEFAULT'),
		});

		$(document).on('change', '.popup form[name="<?=$arResult["IBLOCK_CODE"]?>"] input[type=file]', function() {
			if ($(this).val()) {
				$(this).closest('.uploader').addClass('files_add');
				$(this).valid();
			}
			else {
				$(this).closest('.uploader').removeClass('files_add');
			}
		});

		$('.popup form[name="<?=$arResult["IBLOCK_CODE"]?>"] .add_file').on('click', function() {
			var container = $(this).closest('.input'),
				index = container.find('input[type=file]').length+1,
				name = container.find('input[type=file]:first').attr('name');
			$('<input type="file" id="POPUP_FILE'+index+'" name="'+name.replace('n0', 'n'+index)+'"   class="inputfile" value="" />').insertBefore($(this));
			$('.popup form[name="<?=$arResult["IBLOCK_CODE"]?>"] input[type=file]').uniform({fileButtonHtml: BX.message('JS_FILE_BUTTON_NAME'), fileDefaultHtml: BX.message('FORM_FILE_DEFAULT')});
		});
	});
</script>