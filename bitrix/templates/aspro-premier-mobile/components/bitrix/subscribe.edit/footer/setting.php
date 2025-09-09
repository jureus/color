<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    exit;
}
?>
<div class="subscribe-block footer-grid footer-grid--3-992">
    <?ob_start(); ?>
        <?$APPLICATION->IncludeFile(SITE_DIR.'include/footer/left_subscribe_text.php', [], ['MODE' => 'php', 'NAME' => 'Subscribe text']);?>
    <?$html = trim(ob_get_clean()); ?>
    <?if ($html):?>
        <div class="subscribe-block__part--left footer-grid-column-span">
            <div class="subscribe-block__text font_15 fw-600">
                <?=$html; ?>
            </div>
        </div>
    <?endif; ?>

    <div class="subscribe-block__part--right<?= $html ? ' width-100' : ''; ?>">
        <div class="form">
            <form action="<?=SITE_DIR.$arParams['PAGE']; ?>" method="post" name="subscribe-footer" class="subscribe-form">
                <?=bitrix_sessid_post(); ?>
                <input type="hidden" name="FORMAT" value="html" />
                <input type="hidden" name="PostAction" value="Add" />
                <input type="hidden" name="ID" value="<?=$arResult['SUBSCRIPTION']['ID']; ?>" />

                <?foreach ($arResult['RUBRICS'] as $arRubric):?>
                    <input type="hidden" name="RUB_ID[]" value="<?=$arRubric['ID']; ?>" />
                <?endforeach; ?>

                <input type="text" name="EMAIL" class="form-control subscribe-input required" placeholder="<?=GetMessage('EMAIL_INPUT'); ?>" value="<?=$arResult['USER_EMAIL'] ? $arResult['USER_EMAIL'] : (strlen($arResult['SUBSCRIPTION']['EMAIL']) ? $arResult['SUBSCRIPTION']['EMAIL'] : $arResult['REQUEST']['EMAIL']); ?>" size="30" maxlength="255" />

                <div class="subscribe-form__save">
                    <input type="submit" name="Save" class="subscribe-btn" value="" />
                    <?=TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/arrows.svg#right-16-16', ' subscribe-form__right-arrow', [
                        'WIDTH' => 16,
                        'HEIGHT' => 16,
                    ]); ?>
                </div>
            </form>
        </div>
    </div>
</div>
