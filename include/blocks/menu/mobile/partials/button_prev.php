<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

//options from \Aspro\Functions\CAsproPremier::showBlockHtml
$arOptions = $arConfig['PARAMS'];
?>

<li class="mobilemenu__menu-item mobilemenu__menu-item--no-hover mb mb--24">
    <div class="p-inline p-inline--8 stroke-dark-parent-all color-dark-parent-all">
        <button type="button" class="mobilemenu__menu-item-back font_14 btn--no-btn-appearance width-100">
            <span class="line-block line-block--gap line-block--gap-12 color-dark-target link-opacity-color">
                <?=TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/arrows.svg#left-hollow', 'wrapper arrow-all__item-arrow stroke-dark-target stroke-dark-light', ['WIDTH' => 6, 'HEIGHT' => 12])?>
                <?=GetMessage('PREMIER_T_MENU_BACK');?>
            </span>
        </button>
    </div>
</li>