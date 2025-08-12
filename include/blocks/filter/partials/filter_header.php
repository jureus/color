<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    exit;
}

// options from \Aspro\Functions\CAsproPremier::showBlockHtml
$arOptions = $arConfig['PARAMS'];

// title
$titleClassList = ['line-block line-block--gap font_16 font_weight--500'];
if ($arOptions['TITLE_CLASS']) {
    $titleClassList[] = $arOptions['TITLE_CLASS'];
}

// button
$buttonClassList = ['btn--no-btn-appearance color-theme font_14'];
if ($arOptions['RESET_BUTTON_CLASS']) {
    $buttonClassList[] = $arOptions['RESET_BUTTON_CLASS'];
}

$titleClassList = TSolution\Utils::implodeClasses($titleClassList);
$buttonClassList = TSolution\Utils::implodeClasses($buttonClassList);
?>
<div class="bx_filter_parameters_box title color_222 font_18 fw-500">
    <div class="bx_filter_parameters_box_title">
        <div class="line-block line-block--gap line-block--justify-between">
            <div class="<?= $titleClassList; ?>">
                <?= $arOptions['TITLE']; ?>
            </div>

            <?if ($arOptions['RESET_BUTTON_TITLE']) { ?>
                <div class="line-block line-block--gap line-block--align-flex-start flex-1">
                    <button type="reset" class="<?= $buttonClassList; ?>">
                        <?= $arOptions['RESET_BUTTON_TITLE']; ?>
                    </button>
                </div>
            <?}?>

            <div class="line-block line-block--gap line-block--align-flex-end line-block--justify-end flex-1">
                <button type="button" class="btn--no-btn-appearance _close">
                    <?= TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/header_icons.svg#close-14-14', 'wrapper fill-grey-hover', ['WIDTH' => 14, 'HEIGHT' => 14]); ?>
                </button>
            </div>
        </div>
    </div>
</div>
