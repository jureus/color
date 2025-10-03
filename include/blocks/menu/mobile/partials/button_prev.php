<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    exit;
}

// options from \Aspro\Functions\CAsproPremier::showBlockHtml
$arOptions = $arConfig['PARAMS'];
?>

<li class="mobilemenu__menu-item mobilemenu__menu-item--no-hover mb mb--20">
    <button type="button" class="stroke-black-parent-all wrapper-hover-parent-all mobilemenu__menu-item-back btn--no-btn-appearance ml ml--4" title="<?=GetMessage('PREMIER_T_MENU_BACK');?>" aria-label="<?=GetMessage('PREMIER_T_MENU_BACK');?>">
        <?=TSolution::showSpriteIconSvg(
            SITE_TEMPLATE_PATH.'/images/svg/arrows.svg#left-16-17',
            'wrapper wrapper--32 wrapper-hover-target button-rounded-x arrow-all__item-arrow stroke-black-target stroke-use-icon-on-card',
            [
                'WIDTH' => 16,
                'HEIGHT' => 17
            ]
        );?>
    </button>
</li>
