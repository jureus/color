<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    exit;
}

use Bitrix\Main\Localization\Loc;
?>
<div class="form-body pt pt--64 pb pb--64">
    <div class="form-send">
        <div class="flexbox flexbox--direction-column flexbox--align-center">
            <div class="form-send__icon">
                <?=TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/form_icons.svg#success-80-80', 'fill-more-theme', [
                    'WIDTH' => 80,
                    'HEIGHT' => 80
                ]);?>
            </div>
            <div class="form-send__info">
                <div class="form-send__info-title switcher-title font_24">
                    <?=Loc::getMessage('SUBSCRIBE__POPUP__TITLE_SUCCESS');?>
                </div>
                <div class="form-send__info-text">
                    <?=Loc::getMessage('SUBSCRIBE__POPUP__MESSAGE_SUCCESS');?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    BX.Aspro.Utils.readyDOM(() => {
        $('.jqmClose').closest('.jqmWindow').jqmAddClose('.jqmClose');
    });
</script>
