<?php

use Bitrix\Main\IO\File;

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    exit;
}

$arOptions = $arConfig['PARAMS'];

$path =  str_replace('//', '/', Bitrix\Main\Application::getDocumentRoot().SITE_DIR.'include/offer_text.php');

if (!File::isFileExists($path)) {
    return;
}
if (!strlen(trim(strip_tags(File::getFileContents($path))))) {
    return;
}
?>

<div class="form-checkbox mt mt--12 relative offer_block">
    <label for="<?=$arOptions['INPUT_ID'];?>" class="form-checkbox__label">
        <span class="form-checbox__text"><?include $path;?></span>
        <span class="form-checkbox__box form-box"></span>
    </label>

    <input class="form-checkbox__input form-checkbox__input--visible"
        type="checkbox"
        id="<?=$arOptions['INPUT_ID'];?>"
        name="<?=$arOptions['INPUT_NAME'];?>"
        value="Y"
        required
        <?=TSolution::GetFrontParametrValue('OFFER_CHECKED') === 'Y' ? 'checked' : '';?>
        >

    <?if (isset($arOptions['HIDDEN_ERROR']) && $arOptions['HIDDEN_ERROR'] === 'Y'):?>
        <label data-for="<?=$arOptions['INPUT_ID'];?>" class="hidden error"><?=GetMessage('ERROR_FORM_LICENSE');?></label>
    <?endif;?>
</div>



