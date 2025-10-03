<?
use Bitrix\Main\Localization\Loc;

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

//options from \Aspro\Functions\CAsproPremier::showBlockHtml
$arOptions = $arConfig['PARAMS'];
?>
<!-- noindex -->
<div class="mobilemenu__menu mobilemenu__menu--regions">
    <ul class="mobilemenu__menu-list">
        <li class="mobilemenu__menu-item mobilemenu__menu-item--with-icon<?=$arOptions['USE_REGIONALITY'] ? ' mobilemenu__menu-item--parent' : '';?>">
            <div class="p-inline p-inline--8">
                <?if ($arOptions['USE_REGIONALITY']):?>
                    <button type="button" class="btn--no-btn-appearance fill-dark-light-block bg-opacity-dark-parent-hover fill-dark-parent-all color-dark-parent-all line-block line-block--gap toggle_block">
                        <?=TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/header_icons.svg#region-sm', 'icon-block__icon icon-block__icon--no-offset region mobilemenu__menu-item-svg fill-dark-target', ['WIDTH' => 11, 'HEIGHT' => 11]); ?>
                        <span class="font_15 link-opacity-color color-dark-target"><?=$arOptions['CURRENT_REGION_TITLE_IN_HEADER']?></span>
                    </button>
                <?else:?>
                    <div class="line-block line-block--gap">
                        <?=TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/header_icons.svg#region-sm', 'icon-block__icon icon-block__icon--no-offset region mobilemenu__menu-item-svg fill-dark-light', ['WIDTH' => 11, 'HEIGHT' => 11]); ?>
                        <span class="font_15 link-opacity-color"><?=$arOptions['CURRENT_REGION_TITLE_IN_HEADER']?></span>
                    </div>
                <?endif;?>
            </div>

            <?if ($arOptions['USE_REGIONALITY']):?>
                <ul class="mobilemenu__menu-dropdown dropdown gap">
                    <?/* back button */?>
                    <?TSolution\Functions::showBlockHtml(['FILE' => 'menu/mobile/partials/button_prev.php']);?>
                    <?/** */?>

                    <li class="mobilemenu__menu-item mobilemenu__menu-item--title">
                        <div class="link-wrapper">
                            <div class="mobilemenu__item-link no-decoration flexbox pt pt--8 mb mb--16 stroke-dark-parent-all stroke-dark-light mobilemenu__menu-parent-link">
                                <span class="font_18 fw-500"><?=$arOptions['CURRENT_REGION_TITLE_IN_HEADER'];?></span>
                            </div>
                        </div>
                    </li>

                    <li class="menu_autocomplete menu_autocomplete--regions mb mb--16 mt">
                        <div class="h-search autocomplete-block" id="title-search-city">
                            <div class="relative search fill-dark-light-block">
                                <input id="mobile-region-search" class="autocomplete text search-input font_15 form-control" type="text" placeholder="<?=Loc::getMessage('CITY_PLACEHOLDER');?>">
                                <div class="search-button-div">
                                    <div class="search_icon btn-search"><?=TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/header_icons.svg#search-18-18', 'header__icon', ['WIDTH' => 18, 'HEIGHT' => 18]);?></div>
                                </div>
                                <div class="clean_icon" style="display:none"><?=TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/header_icons.svg#close-14-14', '', ['WIDTH' => 14,'HEIGHT' => 14])?></div>
                            </div>
                        </div>
                    </li>

                    <li class="menu-item-fixed scrollbar m-block">
                        <ul class="mobile-cities pl">
                            <?if (!$arOptions['ONLY_SEARCH_ROW']):?>
                                <li><div class="loadings" style="height:47px;"></div></li>
                            <?endif;?>
                        </ul>
                    </li>
                </ul>
            <?endif;?>
        </li>
    </ul>
</div>
<!-- /noindex -->
