<?php

use Bitrix\Main\Page\Asset;
use Bitrix\Main\Web\Json;

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    exit;
}

// options from TSolution\Functions::showBlockHtml
$arOptions = $arConfig['PARAMS'];
$arPhones = $arOptions['PHONES'];

if (!$arPhones) {
    return;
}

Asset::getInstance()->addJs(SITE_TEMPLATE_PATH.'/js/phones.js');
TSolution\Extensions::init('phones_dropdown');
?>
<div class="phones__inner fill-theme-parent<?=htmlspecialcharsbx($arOptions['WRAPPER_CLASS_LIST']);?>">
    <?if ($arPhones):?>
        <button type="button"
            class="btn--no-btn-appearance xpopover-toggle phones__phone-link phones__phone-first dark_link font_14 fw-500 banner-light-text menu-light-text icon-block__name"
            data-xpopover='<?=Json::encode([
                'placement' => 'bottom',
                'offset' => '-16px, -37px',
                'sticky' => false,
                'hideOnChanged' => false,
                'checkVerticalPosition' => true,
            ]);?>'
            >
            <?=$arPhones[0]['PHONE'];?>

            <template class="xpopover-template">
                <div class="scrollbar">
                    <div class="xpopover-content">
                        <div class="phones__dropdown">
                            <div class="dropdown flexbox gap gap--24 dropdown--top-reverse">
                                <div class="phones__dropdown-items phones__dropdown-items--phones dropdown--top-reverse flexbox gap gap--20">
                                    <?foreach ($arPhones as $arItem):?>
                                        <div class="phones__dropdown-item <?=htmlspecialcharsbx($arItem['WRAPPER_CLASS_LIST']);?>">
                                            <a class="dark_link flexbox flexbox--direction-row flexbox--justify-between <?=htmlspecialcharsbx($arItem['LINK_CLASS_LIST']);?>" rel="nofollow" href="<?=$arItem['HREF'];?>">
                                                <span class="phones__phone-link-text flexbox dropdown--top-reverse gap gap--2">
                                                    <span class="phones__phone-title font_14 fw-500"><?=$arItem['PHONE'];?></span>

                                                    <?if (strlen($arItem['DESCRIPTION'])):?>
                                                        <span class="phones__phone-descript font_13 secondary-color"><?=$arItem['DESCRIPTION'];?></span>
                                                    <?endif;?>
                                                </span>

                                                <?=$arItem['ICON'];?>
                                            </a>
                                        </div>
                                    <?endforeach;?>
                                </div>

                                <?if ($arOptions['ADDITIONAL_BLOCKS']):?>
                                    <div class="phones__dropdown-items phones__dropdown-items--additional-b dropdown--top-reverse flexbox gap gap--20">
                                        <?foreach ($arOptions['ADDITIONAL_BLOCKS'] as $block):?>
                                            <?=$block;?>
                                        <?endforeach;?>
                                    </div>
                                <?endif;?>
                            </div>

                            <?if ($arOptions['ADDITIONAL_DROPDOWNS']):?>
                                <div class="dropdown dropdown--relative dropdown--no-shadow dropdown--top-reverse">
                                    <?foreach ($arOptions['ADDITIONAL_DROPDOWNS'] as $arDropdown):?>
                                        <?if ($arDropdown):?>
                                            <div class="phones__dropdown-items phones__dropdown-items--additional-d dropdown--top-reverse flexbox gap gap--12">
                                                <?foreach ($arDropdown as $block):?>
                                                    <?=$block;?>
                                                <?endforeach;?>
                                            </div>
                                        <?endif;?>
                                    <?endforeach;?>
                                </div>
                            <?endif;?>
                        </div>
                    </div>
                </div>
            </template>
        </button>

        <?if ($arOptions['MORE_ARROW']):?>
            <span class="more-arrow banner-light-icon-fill menu-light-icon-fill fill-dark-light-block">
                <?=$arOptions['MORE_ARROW'];?>
            </span>
        <?endif;?>
    <?endif;?>
</div>
