<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
    exit();
}

$arOptions = $arConfig['PARAMS'];
?>
<div class="preview_text lineclamp-2 secondary-color<?=$arOptions['ADDITIONAL_CLASS'] ? ' '.$arOptions['ADDITIONAL_CLASS'] : '';?>">
    <?=$arConfig['TITLE'];?>
</div>
