<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    exit;
}

use CPremier as Solution;
?>
<div id="one_click_buy">
    <div class="flexbox">
        <div class="form<?=$arResult['IS_POPUP'] ? ' popup' : '';?>">
            <div class="form-header">
                <div class="text">
                    <div class="title switcher-title font_24 color_222"><?=GetMessage('FORM_HEADER_CAPTION');?></div>
                </div>
            </div>

            <form mmethod="POST" id="one_click_buy_form" action="<?=$arResult['SCRIPT_PATH'];?>/script.php" enctype="multipart/form-data">
                <?=bitrix_sessid_post();?>

                <input type="hidden" name="SITE_ID" value="<?=$arResult['SITE_ID'];?>" />

                <?if (intval($arParams['IBLOCK_ID'])):?>
                    <input type="hidden" name="IBLOCK_ID" value="<?=intval($arParams['IBLOCK_ID']);?>" />
                <?endif;?>

                <?if (intval($arParams['ELEMENT_ID'])):?>
                    <input type="hidden" name="ELEMENT_ID" value="<?=intval($arParams['ELEMENT_ID']);?>" />
                <?endif;?>

                <?if ((float) $arParams['ELEMENT_QUANTITY']):?>
                    <input type="hidden" name="ELEMENT_QUANTITY" value="<?=(float) $arParams['ELEMENT_QUANTITY'];?>" />
                <?endif;?>

                <?if (strlen($arParams['OFFER_PROPERTIES'])):?>
                    <input type="hidden" name="OFFER_PROPERTIES" value="<?=$arParams['OFFER_PROPERTIES'];?>" />
                <?endif;?>

                <?if ($arParams['BUY_ALL_BASKET'] == 'Y'):?>
                    <input type="hidden" name="BUY_TYPE" value="ALL" />
                <?endif;?>

                <input type="hidden" name="PROPERTIES" value='<?=serialize($arParams['PROPERTIES']);?>' />
                <input type="hidden" name="PERSON_TYPE_ID" value="<?=$arParams['DEFAULT_PERSON_TYPE'];?>" />
                <input type="hidden" name="PAY_SYSTEM_ID" value="<?=$arParams['DEFAULT_PAYMENT'];?>" />
                <input type="hidden" name="DELIVERY_ID" value="<?=$arParams['DEFAULT_DELIVERY'];?>" />
                <input type="hidden" name="CURRENCY" value="<?=$arParams['DEFAULT_CURRENCY'];?>" />

                <div class="form-body">
                    <div id="one_click_buy_result" class="form-inner form-inner--popup" style="display:none;">
                        <div class="form-send">
                            <div class="flexbox flexbox--direction-column flexbox--align-center">
                                <div class="form-send__icon" style="display:none;">
                                    <?=Solution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/form_icons.svg#success-80-80', 'fill-more-theme', ['WIDTH' => 80, 'HEIGHT' => 80]);?>
                                </div>
                                <div class="form-send__info">
                                    <div class="form-send__info-title switcher-title font_24">
                                        <div id="one_click_buy_result_success"><?=GetMessage('ORDER_SUCCESS');?></div>
                                    </div>
                                    <div class="form-send__info-text">
                                        <div id="one_click_buy_result_text" class="alert alert-danger"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <?foreach ($arParams['PROPERTIES'] as $field):?>
                        <?php
                        $class = 'form-control';
                        if ($field === 'COMMENT') {
                            $class .= ' inputtextarea';
                        } else {
                            $class .= ' inputtext';
                        }
                        ?>
                        <div class="row" data-sid="<?=$field;?>">
                            <div class="col-md-12">
                                <div class="form-group fill-animate">
                                    <label class="font_13" for="one_click_buy_id_<?=$field;?>">
                                        <span>
                                            <?if ($field == 'COMMENT'):?>
                                                <?=GetMessage('CAPTION_'.$field);?>
                                            <?else:?>
                                                <?=$arResult['PROPS'][$field]['TITLE'];?>
                                            <?endif;?>

                                            <?if (in_array($field, $arParams['REQUIRED'])):?>
                                                <span class="required-star">*</span>
                                            <?endif;?>
                                        </span>
                                    </label>

                                    <div class="input">
                                        <?php
                                        if ($field == 'PHONE') {
                                            $class .= ' phone';
                                        }

                                        $required = in_array($field, $arParams['REQUIRED']) ? ' required' : '';
                                        ?>
                                        <?if ($field == 'COMMENT'):?>
                                            <textarea name="ONE_CLICK_BUY[<?=$field;?>]" id="one_click_buy_id_<?=$field;?>" class="<?=$class;?>"<?=$required;?>></textarea>
                                        <?else:?>
                                            <?if ($arResult['PROPS'][$field]['TYPE'] == 'FILE'):?>
                                                <div class="files" data-code="<?=$field;?>" data-required="<?=in_array($field, $arParams['REQUIRED']) ? 'Y' : 'N';?>">
                                                    <div class="inner_file">
                                                        <div class="wrapper_file">
                                                            <span class="remove" title="<?=GetMessage('REMOVE_FILE');?>"><i></i></span>
                                                            <input type="file" <?=$required;?> name="ONE_CLICK_BUY[<?=$field;?>][]">
                                                        </div>
                                                    </div>
                                                </div>
                                                <?if ($arResult['PROPS'][$field]['MULTIPLE'] == 'Y'):?>
                                                    <div class="btn_block_file"><span class="btn btn-default btn-xs"><?=GetMessage('ADD_BTN');?></span></div>
                                                <?endif;?>
                                            <?else:?>
                                                <input type="<?=$field === 'EMAIL' ? 'email' : ($field === 'PHONE' ? 'tel' : 'text');?>" name="ONE_CLICK_BUY[<?=$field;?>]" value="<?=$value;?>" class="<?=$class;?>" id="one_click_buy_id_<?=$field;?>"<?=$required;?>/>
                                            <?endif;?>
                                        <?endif;?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?endforeach;?>

                    <?if ($arResult['USE_CAPTCHA'] === 'Y'):?>
                        <div class="captcha-row clearfix fill-animate">
                            <label class="font_13"><span><?=GetMessage('CAPTCHA_LABEL');?>&nbsp;<span class="required-star">*</span></span></label>
                            <div class="captcha_image">
                                <?$code = htmlspecialcharsbx($APPLICATION->CaptchaGetCode());?>
                                <img data-src="" src="/bitrix/tools/captcha.php?captcha_sid=<?=$code;?>" class="captcha_img" />
                                <input type="hidden" name="captcha_sid" class="captcha_sid" value="<?=$code;?>" />
                                <div class="captcha_reload"></div>
                                <span class="refresh"><a href="javascript:;" rel="nofollow"><?=GetMessage('REFRESH');?></a></span>
                            </div>
                            <div class="captcha_input">
                                <input type="text" class="inputtext form-control captcha" name="captcha_word" size="30" maxlength="50" value="" required />
                            </div>
                        </div>
                        <script type="text/javascript">BX.onCustomEvent("onRenderCaptcha");</script>
                        <template class="ocb-captcha-place"></template>
                    <?endif;?>

                    <?if ($arParams['SHOW_DELIVERY_NOTE'] === 'Y'):?>
                        <div class="delivery_note_wrapper fill-dark-light">
                            <div class="delivery_note">
                                <div class="title"><?=GetMessage('DELIVERY_NOTE_TITLE');?></div>
                                <?=Solution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/arrows.svg#down-7-5', 'dropdown-select__icon-down', ['WIDTH' => 7, 'HEIGHT' => 5]);?>
                            </div>
                            <div class="text font_13" style="display: none;"><?$APPLICATION->IncludeFile(SITE_DIR.'include/oneclick_delivery_text.php', [], ['MODE' => 'html']);?></div>
                        </div>
                    <?endif;?>

                    <?php
                    $showLicence = $arParams['SHOW_LICENCE'] === 'Y';
                    $showOferta = $arParams['SHOW_OFFER'] === 'Y';
                    ?>
                    <?if ($showLicence || $showOferta):?>
                        <div class="userconsent-wrap mb mb--16">
                            <?if ($showLicence):?>
                                <?TSolution\Functions::showBlockHtml([
                                    'FILE' => 'consent/userconsent.php',
                                    'PARAMS' => [
                                        'OPTION_CODE' => 'AGREEMENT_ONE_CLICK_BUY',
                                        'SUBMIT_TEXT' => GetMessage('ORDER_BUTTON_CAPTION'),
                                        'REPLACE_FIELDS' => [],
                                        'INPUT_NAME' => 'licenses_popup',
                                        'INPUT_ID' => 'licenses_popup_OCB',
                                        'PARENT_COMPONENT' => $this->getComponent(),
                                    ]
                                ]);?>
                            <?endif;?>

                            <?if ($showOferta):?>
                                <?TSolution\Functions::showBlockHtml([
                                    'FILE' => 'consent/public_offer.php',
                                    'PARAMS' => [
                                        'INPUT_NAME' => 'offer_popup_OCB',
                                        'INPUT_ID' => 'offer_popup_OCB',
                                    ]
                                ]);?>
                            <?endif;?>
                        </div>
                    <?endif;?>
                </div>

                <div class="form-footer clearfix mt mt--12">
                    <div>
                        <button type="submit" id="one_click_buy_form_button" class="btn btn-default btn-lg btn-wide" value="<?=htmlspecialcharsbx(GetMessage('ORDER_BUTTON_CAPTION'));?>" name="one_click_buy_form_button">
                            <span><?=GetMessage('ORDER_BUTTON_CAPTION');?></span>
                        </button>
                        <div class="btn btn-secondary-black btn-lg jqmClose btn-wide"><?=GetMessage('ONE_CLICK_CLOSE');?></div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script type="text/javascript">
    var ocb_files = [], ocb_files_index = 0, ocbTmpFiles = [];

    if (!funcDefined('showOneClickSmsCode')){
        function showOneClickSmsCode(data){
            $form = $('#one_click_buy .form');

            $('#one_click_buy_result').hide();
            if (('err' in data) && data.err){
                $('#one_click_buy_result_text').addClass('alert-danger').removeClass('alert-success').html(data.err);
                $('#one_click_buy_result').show();
            } else {
                $('#one_click_buy_result_success').hide();
                $('#one_click_buy_result_text').empty();
            }

            $('#one_click_buy_form_button').removeClass('loadings');
            $form.find('.form-footer button[type=submit]').prop('disabled', true);

            var rand =  Math.round(1 - 0.5 + Math.random() * 9999);
            var bHideInput = data.ext.WAIT_BEFORE_RESEND > 0;

            $form.find('.form-header .text').first().siblings().remove();
            $form.find('.form-header').append(`
                <div class="text">
                    <div class="title switcher-title font_24 color_222"><?=GetMessage('ONE_CLICK_BUY_SMS_SENDED_TITLE');?></div>
                    <div class="form_desc font_16">` + data.message + `</div>
                </div>
            `);

            $form.find('.sms_confirm').remove();
            $(`
                <div class="sms_confirm">
                    <div class="form-group fill-animate phone_code">
                        <label class="font_13">
                            <span>
                                <?=GetMessage('ONE_CLICK_SMS_CODE_LABEL');?>
                                <span class="star">*</span>
                            </span>
                        </label>
                        <div class="input">
                            <input type="text" name="ONE_CLICK_BUY[SMS_CODE]" value="" class="inputtext form-control required" id="one_click_buy_id_SMS_CODE">
                            <input type="hidden" name="ONE_CLICK_BUY[SIGNED_DATA]" value="` + data.ext.SIGNED_DATA + `">
                            <input type="hidden" name="USER_PHONE_NUMBER" value="` + data.ext.PHONE_NUMBER + `" />
                        </div>
                    </div>

                    <div id="bx_one_click_register_error` + rand + `">
                        <span class="errortext"></span>
                    </div>
                    <div id="bx_one_click_register_resend` + rand + `"></div>
                </div>
            `).insertAfter($form.find('#one_click_buy_result'));

            $form.addClass('compact form--send-sms').removeClass('sending');
            $form.closest('.jqmWindow').addClass('compact')
            oneClickReInitCaptcha(data);

            $('#one_click_buy .phone_code input[type=text]').phonecode(
                {
                    USER_PHONE_NUMBER: data.ext.PHONE_NUMBER,
                    USER_ID: data.ext.USER_ID,
                },
                function(input, data, response) {
                    if (
                        typeof response !== 'undefined' &&
                        response === 'true'
                    ) {
                        let $form = $(input).closest('.form');

                        if (
                            $form.length &&
                            !$form.find('button[type=submit].loadings').length
                        ) {
                            $form.find('.form-footer button[type=submit]').prop('disabled', false);
                            $form.find('.form-footer button[type=submit]').trigger('click');
                        }
                    }
                }
            );

            new BX.PhoneAuth({
                containerId: 'bx_one_click_register_resend' + rand + '',
                errorContainerId: 'bx_one_click_register_error' + rand + '',
                interval: data.ext.RESEND_INTERVAL,
                data: {signedData: data.ext.SIGNED_DATA},
                onError:
                    function(response){
                        $('#one_click_buy_result_success').hide();
                        $('#one_click_buy_result').addClass('compact').addClass('alert').addClass('alert-danger').removeClass('alert-success');
                        $('#one_click_buy_result, #one_click_buy_form').show();
                        oneClickReInitCaptcha(data);

                        var errorDiv = document.getElementsByClassName('one_click_buy_result')[0];
                        var errorNode = BX.findChildByClassName(errorDiv, 'one_click_buy_result_text');
                        errorNode.innerHTML = '';
                        for(var i = 0; i < response.errors.length; i++){
                            errorNode.innerHTML = errorNode.innerHTML + BX.util.htmlspecialchars(response.errors[i].message) + '<br>';
                        }
                    }
            });

            if (bHideInput){
                setTimeout(function(){
                    $('#one_click_buy_form .sms_confirm .form-control.bg,#one_click_buy_form .sms_confirm .but-r').fadeIn();
                }, data.ext.RESEND_INTERVAL * 1000);
            }

            $('#one_click_buy_id_SMS_CODE').focus()
        }
    }

    if (!funcDefined('oneClickReInitCaptcha')){
        function oneClickReInitCaptcha(data){
            if (typeof data.ext === 'object' && data.ext.captcha_html){
                let oldcaptcha = $('#one_click_buy_form .captcha-row');
                if (oldcaptcha.length) {
                    $(data.ext.captcha_html).insertBefore(oldcaptcha);
                    oldcaptcha.remove();
                }
            }
        }
        BX.onCustomEvent("onRenderCaptcha");
    }

    if (!funcDefined('oneClickResultHandler')){
        function oneClickResultHandler(form_url, bPopup, type, data){
            $('.sms_confirm').remove();

            if (data.result == 'Y'){
                if (typeof data.ext === 'object' && data.ext.CODE === 'SHOW_SMS_FIELD'){
                    showOneClickSmsCode(data);
                }
                else{
                    if (arAsproOptions['COUNTERS'][(type == 'basket' ? 'USE_FASTORDER_GOALS' : 'USE_1CLICK_GOALS')] !== 'N'){
                        var eventdata = {goal: (type == 'basket' ? 'goal_fastorder_success' : 'goal_1click_success')};
                        BX.onCustomEvent('onCounterGoals', [eventdata])
                    }

                    let successMessage = '<?=GetMessage('ONE_CLICK_SUCCESS');?>';
                    successMessage = successMessage.replace('#ORDER_ID#', data.message);

                    if (ocb_files.length){
                        var obData = new FormData(),
                            bHasFiles = false;

                        $.each(ocb_files, function(key, value){
                            if (value){
                                bHasFiles = true;
                                obData.append(key+'_'+value.code , value[0]);
                            }
                        });

                        if (bHasFiles){
                            $.ajax({
                                url: form_url+'?uploadfiles&orderID='+data.message,
                                type: 'POST',
                                data: obData,
                                cache: false,
                                dataType: 'json',
                                processData: false, // Don't process the files
                                contentType: false, // this is string query
                                error: function(data, exception){
                                    $('.ocb_frame').removeClass('compact');
                                    $('#one_click_buy .form').removeClass('compact success');
                                    $('#one_click_buy_result_success').hide();
                                    $('#one_click_buy_result_text').addClass('alert-danger').removeClass('alert-success').html('Error with files');
                                    $('#one_click_buy_result').show();
                                    $('#one_click_buy_form_button').removeClass('loadings');
                                    $('#one_click_buy_form').closest('.form').removeClass('sending form--send-sms');
                                    oneClickReInitCaptcha(data);
                                },
                                success: function(respond, textStatus, jqXHR){
                                    purchaseCounter(data.message, arAsproOptions["COUNTERS"]["TYPE"][type == 'basket' ? 'QUICK_ORDER' : 'ONE_CLICK']);

                                    $('.ocb_frame').addClass('compact');
                                    $('#one_click_buy .form').addClass('compact success');
                                    $('#one_click_buy_result_success').show();
                                    $('#one_click_buy_result_text').removeClass('alert alert-danger').html(successMessage);
                                    $('#one_click_buy .form-send__icon').show();
                                    $('#one_click_buy_result').show();
                                    $('#one_click_buy_form').closest('.form').removeClass('sending form--send-sms');
                                }
                            });
                        }
                        else{
                            purchaseCounter(data.message, arAsproOptions["COUNTERS"]["TYPE"][type == 'basket' ? 'QUICK_ORDER' : 'ONE_CLICK']);

                            $('.ocb_frame').addClass('compact');
                            $('#one_click_buy .form').addClass('compact success');
                            $('#one_click_buy_result_success').show();
                            $('#one_click_buy_result_text').removeClass('alert alert-danger').html(successMessage);
                            $('#one_click_buy .form-send__icon').show();
                            $('#one_click_buy_result').show();
                            $('#one_click_buy_form').closest('.form').removeClass('sending form--send-sms');
                        }
                    }
                    else{
                        purchaseCounter(data.message, arAsproOptions["COUNTERS"]["TYPE"][type == 'basket' ? 'QUICK_ORDER' : 'ONE_CLICK']);

                        $('.ocb_frame').addClass('compact');
                        $('#one_click_buy .form').addClass('compact success');
                        $('#one_click_buy_result_success').show();
                        $('#one_click_buy_result_text').removeClass('alert alert-danger').html(successMessage);
                        $('#one_click_buy .form-send__icon').show();
                        $('#one_click_buy_result').show();
                        $('#one_click_buy_form').closest('.form').removeClass('sending form--send-sms');
                    }
                }
            }
            else{
                if (('err' in data) && data.err){
                    data.message=data.message+' \n'+data.err;
                }

                if ($('.ocb_frame .goods-popup').length) {
                    $('.ocb_frame').removeClass('compact');
                }
                $('#one_click_buy .form').removeClass('compact success');
                $('#one_click_buy_result_success').hide();
                $('#one_click_buy_result_text').addClass('alert-danger').removeClass('alert-success').html(data.message);
                $('#one_click_buy_result').show();
                $('#one_click_buy_form_button').removeClass('loadings');
                $('#one_click_buy_form').closest('.form').removeClass('sending form--send-sms');
                oneClickReInitCaptcha(data);
            }

            $('.one_click_buy_modules_button', self).removeClass('disabled');
        }
    }

    // unbind all handlers in custom templates
    $('#one_click_buy_form').unbind();

    $('#one_click_buy_form').validate({
        rules: {
            "ONE_CLICK_BUY['EMAIL']": {email : true},
            <?php
            foreach ($arParams['REQUIRED'] as $key => $value) {
                echo '"ONE_CLICK_BUY['.$value.']": {required : true}';
                if ($arParams['REQUIRED'][$key + 1]) {
                    echo ',';
                }
            }
            ?>
        },
        errorPlacement: function( error, element ){
            let afterThis = $(element[0].closest('.inner_file') || element[0].closest('.uploader') || element[0].closest('.iti') || element[0]);
            error.insertAfter(afterThis);
        },
        submitHandler: function(form){
            if ($(form).valid()){
                BX.Aspro?.Validation?.appendSolutionField?.(form);

                if ($(form).find('input.error').length || $(form).find('textarea.error').length){
                    return false;
                }
                else {
                    (new Promise((resolve, reject) => {
                        if (BX.Aspro?.Captcha) {
                            if (arAsproOptions.THEME.ONE_CLICK_BUY_CAPTCHA === 'Y') {
                                BX.Aspro.Captcha.onSubmit({form: form}).then((result) => {
                                    resolve(result);
                                }).catch((e) => {
                                    reject(e);
                                });

                                return;
                            }
                        }

                        resolve(true);
                    })).then((result) => {
                        if (result) {
                            let form_url = $(form).attr('action');
                            let bPopup =  $(form).closest('.popup').length;
                            var type = $(form).find('input[name=BUY_TYPE]').length && $(form).find('input[name=BUY_TYPE]').val() === 'ALL' ? 'basket' : '1ckick';

                            $(form).closest('.form').addClass('sending');
                            $('#one_click_buy_form_button').addClass('loadings');

                            $.ajax({
                                url: form_url,
                                data: $(form).serializeArray(),
                                type: 'POST',
                                dataType: 'json',
                                error: function(data) {
                                    oneClickResultHandler(form_url, bPopup, type, {result: 'N', message: '', err: '<?=GetMessage('ONE_CLICK_REQUEST_ERROR');?>'});
                                },
                                success: function(data) {
                                    oneClickResultHandler(form_url, bPopup, type, data);
                                }
                            });
                        }
                    });

                    return false;
                }
            }
        },
        messages:{
            licenses_popup: {
                required : BX.message('JS_REQUIRED_LICENSES')
            },
            offer_popup_OCB: {
                required : BX.message('JS_REQUIRED_OFFER')
            },
        }
    });

    $('.ocb_frame .jqmClose').on('click', function(e){
        e.preventDefault();
        $(this).closest('.ocb_frame').jqmHide();
    });

    BX.Aspro.Utils.readyDOM(() => {
        $(document).off('change', '#one_click_buy_form input[type=file]');

        $(document).on('change', '#one_click_buy_form input[type=file]', function(){
            var index = 0;

            if (ocbTmpFiles['i_'+$(this).offset().top] >=0)
                index = ocbTmpFiles['i_'+$(this).offset().top];
            else
            {
                ocbTmpFiles['i_'+$(this).offset().top] = ocb_files_index;
                index = ocbTmpFiles['i_'+$(this).offset().top];
                ocb_files_index++;
            }
            if (this.files.length)
            {
                this.files[0].code = $(this).closest('.files').data('code');
                ocb_files[index] = this.files;
                ocb_files[index].code = $(this).closest('.files').data('code');
                $(this).parent().addClass('file');
            }
            else
            {
                delete ocb_files[index];
                $(this).parent().removeClass('file');
            }
        });

        $('.btn_block_file .btn').click(function(){
            var block = $(this).closest('.form-control').find('.files');
            $('<div class="inner_file"><div class="wrapper_file"><span class="remove" title="<?=GetMessage('REMOVE_FILE');?>"><i></i></span><input type="file" '+(block.data('required') == 'Y' ? 'required' : '')+' name="ONE_CLICK_BUY['+block.data('code')+'][]"></div></div>').appendTo(block)
        });

        $(document).on('click', '#one_click_buy_form .files .wrapper_file .remove', function(){
            $(this).closest('.wrapper_file').find('input').val('').change();
        });

        $('#one_click_buy_form .delivery_note').on('click', function(e){
            e.preventDefault();
            $(this).closest('.delivery_note').toggleClass('opened');
            $(this).closest('.delivery_note_wrapper').find('.text').slideToggle();
        });

        $('#one_click_buy_form .delivery_note .text a').on('click', function(e){
            e.preventDefault();
            var href = $(this).attr('href');
            if (typeof href !== 'undefined' && href.length){
                window.open(href, '_blank');
            }
        });

        $('.captcha_reload').on('click', function(e){
            var captcha = $(this).parents('.captcha-row');
            e.preventDefault();
            $.ajax({
                url: arAsproOptions['SITE_DIR'] + 'ajax/captcha.php'
            }).done(function(text){
                captcha.find('input[name=captcha_sid]').val(text);
                captcha.find('img').attr('src', '/bitrix/tools/captcha.php?captcha_sid=' + text);
                captcha.find('input[name=captcha_word]').val('').removeClass('error');
                captcha.find('.captcha_input').removeClass('error').find('.error').remove();
            });
        });

        <?if ($arParams['BUY_ALL_BASKET'] == 'Y'):?>
            if (arAsproOptions['COUNTERS']['USE_FASTORDER_GOALS'] !== 'N'){
                var eventdata = {goal: 'goal_fastorder_begin'};
                BX.onCustomEvent('onCounterGoals', [eventdata])
            }
        <?else:?>
            if (arAsproOptions['COUNTERS']['USE_1CLICK_GOALS'] !== 'N'){
                var eventdata = {goal: 'goal_1click_begin'};
                BX.onCustomEvent('onCounterGoals', [eventdata])
            }
        <?endif;?>

        if (
            typeof appAspro === 'object' &&
            appAspro &&
            appAspro.phone
        ) {
            appAspro.phone.init($('.ocb_frame input.phone'));
        }
    });
</script>
