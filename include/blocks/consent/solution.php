<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    exit;
}

$arOptions = $arConfig['PARAMS'];

if (!TSolution\Validation::checkSolutionAgreement()) {
    return;
}
?>

<div class="form-checkbox mb mb--8 mt mt--4 relative licence_block">
    <label for="<?=$arOptions['INPUT_ID'];?>" class="form-checkbox__label">
        <span class="form-checbox__text"><?include TSolution\Validation::getSolutionLicensePath();?></span>
        <span class="form-checkbox__box form-box"></span>
    </label>

    <input class="form-checkbox__input form-checkbox__input--visible"
        type="checkbox"
        id="<?=$arOptions['INPUT_ID'];?>"
        name="<?=$arOptions['INPUT_NAME'];?>"
        value="Y"
        required
        <?=TSolution::GetFrontParametrValue('LICENCE_CHECKED') === 'Y' ? 'checked' : '';?>
        >

    <?if (isset($arOptions['HIDDEN_ERROR']) && $arOptions['HIDDEN_ERROR'] === 'Y'):?>
        <label data-for="<?=$arOptions['INPUT_ID'];?>" class="hidden error"><?=GetMessage('ERROR_FORM_LICENSE');?></label>
    <?endif;?>

    <?=TSolution\Validation::getFormField();?>
</div>
