<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    exit;
}

use Aspro\Premier\Functions\Extensions;
use Aspro\Premier\SearchTitle;
use Bitrix\Main\Localization\Loc;

$this->setFrameMode(true);
IncludeModuleLangFile(__FILE__);

Extensions::init(['searchtitle']);

$INPUT_ID = CUtil::JSEscape(trim($arParams['~INPUT_ID']) ?: 'title-search-input');
$CONTAINER_ID = CUtil::JSEscape(trim($arParams['~CONTAINER_ID']) ?: 'title-search');

$inputText = Loc::getMessage('CT_BST_SEARCH_INPUT');
$svg = 'search_lg';

$bShowSearchType = SearchTitle::isNeed2ShowWhere();
if ($bShowSearchType) {
    $searchType = SearchTitle::getType();
    Extensions::init('dropdown_select');
}
$bMaxwidthTheme = $arParams['MAXWIDTH_THEME'] !== 'N';
?>
<?if ($arParams['SHOW_INPUT'] !== 'N'):?>
    <div class="inline-search-block inline-search-block--big fixed with-close button-rounded-x rounded--to-992 rounded--bottom-to-992">
        <div class="flexbox flexbox--row flexbox--align-start p-inline p-inline--12">
            <div id="<?=$CONTAINER_ID;?>" class="search-wrapper width-100 pt pt--24 pb pb--24 relative mi mi--auto">
                <div class="line-block line-block--gap line-block--gap line-block--gap-24 line-block--conditional-to-992 line-block--align-center">
                    <form action="<?=$arResult['FORM_ACTION'];?>" class="search<?=$bShowSearchType ? ' search--hastype' : '';?> line-block__item flex-1">
                        <div class="search-input-div">
                            <input type="text" class="search-input form-control"
                                id="<?=$INPUT_ID;?>"
                                name="q"
                                placeholder="<?=$inputText;?>"
                                size="40"
                                maxlength="50"
                                autocomplete="off"
                                value=""
                                >
                        </div>

                        <div class="search-button-div">
                            <button class="btn btn--no-ripple btn-clear-search fill-dark-light-block banner-light-icon-fill light-opacity-hover" type="reset" name="rs">
                                <?=TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/header_icons.svg#close-9-9', 'clear ', ['WIDTH' => 9, 'HEIGHT' => 9]);?>
                            </button>

                            <?if ($bShowSearchType):?>
                                <div class="dropdown-select dropdown-select--with-dropdown searchtype">
                                    <input type="hidden" name="type" value="<?=$searchType;?>" />

                                    <div class="dropdown-select__title font_14 font_large fill-dark-light banner-light-text opacity_5">
                                        <span><?=Loc::getMessage($searchType === 'all' ? 'SEARCH_IN_SITE' : 'SEARCH_IN_CATALOG');?></span>
                                        <?=TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/arrows.svg#down-7-5', 'dropdown-select__icon-down banner-light-icon-fill', ['WIDTH' => 7, 'HEIGHT' => 5]);?>
                                    </div>

                                    <div class="dropdown-select__list dropdown-menu-wrapper dropdown-menu-wrapper--woffset theme-root" role="menu">
                                        <!--noindex-->
                                        <div class="dropdown-menu-inner button-rounded-x">
                                            <div class="dropdown-select__list-item font_15">
                                                <span class="dropdown-menu-item button-rounded-x<?= $searchType === 'all' ? ' color_222 dropdown-menu-item--current' : ' dark_link';?>" data-type="all">
                                                    <span><?=Loc::getMessage('SEARCH_IN_SITE_FULL');?></span>
                                                </span>
                                            </div>
                                            <div class="dropdown-select__list-item font_15">
                                                <span class="dropdown-menu-item button-rounded-x<?= $searchType === 'catalog' ? ' color_222 dropdown-menu-item--current' : ' dark_link';?>" data-type="catalog">
                                                    <span><?=Loc::getMessage('SEARCH_IN_CATALOG_FULL');?></span>
                                                </span>
                                            </div>
                                        </div>
                                        <!--/noindex-->
                                    </div>
                                </div>
                            <?endif;?>

                            <?php
                            if (TSolution::GetFrontParametrValue('SHOW_VOICE_SEARCH') === 'Y') {
                                TSolution\Functions::showBlockHtml([
                                    'FILE' => 'ui/voice-button.php',
                                    'PARAMS' => [
                                        'CLASS' => 'opacity_5 banner-light-icon-fill _voice-trigger',
                                        'TITLE' => Loc::getMessage('T_VOICE_BUTTON_TITLE'),
                                    ],
                                ]);
                            }
                            ?>

                            <button class="btn btn-search btn--no-ripple fill-dark-light-block banner-light-icon-fill light-opacity-hover" type="submit" name="s" value="<?=Loc::getMessage('CT_BST_SEARCH_BUTTON');?>">
                                <?=TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/header_icons.svg#search-18-18', 'search ', ['WIDTH' => 18, 'HEIGHT' => 18]);?>
                            </button>
                        </div>
                    </form>

                    <button type="button" class="btn btn-auto-height btn--no-ripple btn--no-btn-appearance inline-search-hide search-input-close btn-close fill-use-icon-on-card fill-use-icon-on-card--hover visible-991">
                        <?=TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/header_icons.svg#close-16-16', 'clear wrapper wrapper--hover wrapper--32 button-rounded-x', ['WIDTH' => 14, 'HEIGHT' => 14]);?>
                    </button>
                </div>

                <?SearchTitle::includeInputTools('fixed', [
                    'INPUT' => '#'.$INPUT_ID,
                    'MIN_QUERY_LEN' => 2,
                    'MAXWIDTH_THEME' => $arParams['MAXWIDTH_THEME'] ?? 'Y',
                ]);?>
            </div>

            <button type="button" class="btn btn-auto-height btn--no-ripple btn--no-btn-appearance inline-search-hide search-input-close btn-close fill-use-icon-on-card fill-use-icon-on-card--hover absolute offset--top-right mr mr--8 mt mt--8 hide-991">
                <?=TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/header_icons.svg#close-16-16', 'clear wrapper wrapper--hover wrapper--32 button-rounded-x', ['WIDTH' => 14, 'HEIGHT' => 14]);?>
            </button>
        </div>
    </div>
<?endif;?>

<script>
var jsControl2 = new JCTitleSearch2({
    'AJAX_PAGE' : '<?=CUtil::JSEscape(POST_FORM_ACTION_URI);?>',
    'CONTAINER_ID': '<?=$CONTAINER_ID;?>',
    'INPUT_ID': '<?=$INPUT_ID;?>',
    'INPUT_ID_TMP': '<?=$INPUT_ID;?>',
    'DROPDOWN_TYPE': 'relative',
    'MIN_QUERY_LEN': 2,
});

BX.message({
    'CT_BST_SEARCH_BUTTON': '<?=Loc::getMessage('CT_BST_SEARCH_BUTTON');?>',
    'CT_BST_SEARCH_VOICE_BUTTON': '<?=Loc::getMessage('CT_BST_SEARCH_VOICE_BUTTON');?>',
});
</script>
