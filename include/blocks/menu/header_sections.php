<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    exit;
}

// options from \Aspro\Functions\CAsproPremier::showBlockHtml
$arOptions = $arConfig['PARAMS'];

$isMobile = $arOptions['IS_MOBILE'] === 'Y';
?>
<?if ($isMobile):?>
    <div class="scrollbar scrollbar--horizontal mobile-scrolled mobile-scrolled--items-auto mobile-offset grid-list--no-gap flexbox flexbox--row gap gap--16 pb pb--10 pb--compensate">
<?else:?>
    <div class="drag-scroll header__top-sections-inner scroll-header-tags">
        <div class="drag-scroll__content-wrap">
            <div class="drag-scroll__content line-block line-block--gap line-block--gap-24">
<?endif;?>

<?foreach ($arOptions['SECTIONS'] as $arSection):?>
    <?php
    $bHasBackground = (bool) strlen($arSection['UF_BG_IMAGE'] ?? '');
    $bHasIcon = (bool) strlen($arSection['UF_CATALOG_ICON'] ?? '');
    $bHasLightText = (bool) $arSection['UF_BG_TEXT_LIGHT'];

    $linkClassList = ['line-block__item no-decoration no-shrinked'];
    $svgClass = ['fill-dark-light'];
    if ($bHasBackground) {
        $linkClassList[] = 'scroll-header-tags__item--bg';
        $linkClassList[] = $bHasLightText ? 'theme-dark' : 'theme-light';
    } else {
        $linkClassList[] = 'fill-dark-parent-all link-button-color-target';
        $svgClass[] = 'fill-dark-target fill-button-color-target';
    }

    $linkClassList = TSolution\Utils::implodeClasses($linkClassList);
    ?>
    <a class="scroll-header-tags__item <?=$linkClassList;?>" href="<?=$arSection['UF_MEGA_MENU_LINK'];?>" draggable="false">
        <span class="scroll-header-tags__item-container line-block line-block--0 outer-rounded-x"<?=$bHasBackground ? ' style="background-image: url('.$arSection['UF_BG_IMAGE'].')" data-src' : '';?>>
            <?if ($bHasIcon):?>
                <span class="icon-block__icon">
                    <?if ($arSection['UF_DARKLIGHT_CATALOG_ICON']):?>
                        <?TSolution\Functions::showSVG([
                            'PATH' => $arSection['UF_CATALOG_ICON'],
                            'FILL_CLASS' => TSolution\Utils::implodeClasses($svgClass),
                        ]);?>
                    <?else:?>
                        <img data-src src="<?=$arSection['UF_CATALOG_ICON'];?>" alt="<?=$arSection['NAME'];?>" title="<?=$arSection['NAME'];?>">
                    <?endif;?>
                </span>
            <?endif;?>
            <span class="font_15<?=$bHasIcon ? ' icon-block__text' : '';?>"><?=$arSection['NAME'];?></span>
        </span>
    </a>
<?endforeach;?>

<?if ($isMobile):?>
    </div>
<?else:?>
            </div>
        </div>
    </div>
<?endif;?>

<?php
$arExtensions = ['scroll_header_tags'];
if (!$isMobile) {
    $arExtensions[] = 'drag_scroll';
    ?>
    <script>
        BX.Aspro.Utils.readyDOM(() => new JSDragScroll('.scroll-header-tags'));
    </script>
    <?
}

TSolution\Extensions::init($arExtensions);
?>
