<?if(!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true ) die();?>

<?//options from \Aspro\Functions\CAsproPremier::showBlockHtml?>
<?$arOptions = $arConfig['PARAMS'];
TSolution\Extensions::init(['dropdown_select']);
?>

<div class="dropdown-select dropdown-select--with-dropdown">
    <button type="button" class="dropdown-select__title bordered btn--no-btn-appearance pointer dropdown-select__title--lg button-rounded-x">
        <span class="font_14"><?=($arOptions['HAS_YEAR'] ? $arOptions['YEAR'] : GetMessage($arOptions['ALL_ITEMS_LANG']));?></span>
        <?=TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/arrows.svg#down', 'fill-dark-target fill-dark-light-block dropdown-select__icon-down', ['WIDTH' => 5,'HEIGHT' => 4]);?>
    </button>
    <div class="dropdown-select__list dropdown-menu-wrapper dropdown-menu-wrapper--woffset">
        <div class="dropdown-menu-inner rounded-x">
            <div class="dropdown-select__list-item font_15">
                <?if ($arOptions['HAS_YEAR']):?>
                    <a class="dropdown-menu-item button-rounded-x dark_link" href="<?=$GLOBALS['APPLICATION']->GetCurPageParam('', array('year'));?>">
                        <span class=""><?=GetMessage($arOptions['ALL_ITEMS_LANG']);?></span>
                    </a>
                <?else:?>
                    <div class="dropdown-menu-item button-rounded-x dropdown-menu-item--current">
                        <span class=""><?=GetMessage($arOptions['ALL_ITEMS_LANG']);?></span>
                        <?=TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/form_icons.svg#checkmark', 'stroke-dark-light dropdown-menu-item__check-svg', ['WIDTH' => 12, 'HEIGHT' => 9]);?>
                    </div>
                <?endif;?>
            </div>
            <?foreach ($arOptions['ITEMS'] as $arItem):
                $bSelected = ($arOptions['HAS_YEAR'] && $arItem == $arOptions['YEAR']);?>
                <div class="dropdown-select__list-item font_15">
                    <?if ($bSelected):?>
                        <div class="dropdown-menu-item button-rounded-x dropdown-menu-item--current">
                            <span class=""><?=$arItem;?></span>
                            <?=TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/form_icons.svg#checkmark', 'stroke-dark-light dropdown-menu-item__check-svg', ['WIDTH' => 12, 'HEIGHT' => 9]);?>
                        </div>
                    <?else:?>
                        <a class="dropdown-menu-item button-rounded-x dark_link" href="<?=$GLOBALS['APPLICATION']->GetCurPageParam('year='.$arItem, array('year'));?>">
                            <span class=""><?=$arItem;?></span>
                        </a>
                    <?endif;?>
                </div>
            <?endforeach;?>
        </div>
    </div>
</div>