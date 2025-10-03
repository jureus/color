<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    exit;
}

$arOptions = $arConfig['PARAMS'];
?>

<div class="licence_block licence_block--as_text">
    <label>
        <span class="color_555"><?include str_replace('//', '/', $_SERVER['DOCUMENT_ROOT'].SITE_DIR.'include/licenses_text.php');?></span>
    </label>

    <input class="form-checkbox__input"
        type="checkbox"
        id="<?=$arOptions['INPUT_ID'];?>"
        name="<?=$arOptions['INPUT_NAME'];?>"
        value="Y"
        checked
        required
        >

    <?=TSolution\Validation::getFormField();?>
</div>
