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

global $isFixedTopSearch;
$INPUT_ID_TMP = $INPUT_ID;
if (isset($isFixedTopSearch) && $isFixedTopSearch) {
    $CONTAINER_ID .= 'tf';
    $INPUT_ID .= 'tf';
    $isFixedTopSearch = false;
}

$bShowSearchType = SearchTitle::isNeed2ShowWhere();
if ($bShowSearchType) {
    $searchType = SearchTitle::getType();
    Extensions::init('dropdown_select');
}

$bShowCloseButton = $arParams['SHOW_CLOSE_BUTTON'] !== 'N';
?>
<?if ($arParams['SHOW_INPUT'] !== 'N'):?>
    <div class="search-wrapper<?=$bShowCloseButton ? ' search-wrapper--min-width-720' : '';?> width-100 mi mi--auto">
        <div id="<?=$CONTAINER_ID;?>">
            <div class="maxwidth-theme maxwidth-theme--conditional">
                <div class="line-block line-block--gap line-block--gap line-block--gap-16 line-block--align-center">
                    <form action="<?=$arResult['FORM_ACTION'];?>" class="search<?=$bShowSearchType ? ' search--hastype' : '';?> width-100">
                        <div class="search-input-div">
                            <input class="search-input font_16 banner-light-text form-control" id="<?=$INPUT_ID;?>" type="text" name="q" value="" placeholder="<?=Loc::getMessage('CT_BST_SEARCH_BUTTON');?>" size="40" maxlength="50" autocomplete="off" />
                        </div>

                        <div class="search-button-div">
                            <button class="btn btn--no-rippple btn-clear-search fill-dark-light-block banner-light-icon-fill light-opacity-hover" type="reset" name="rs">
                                <?=TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/header_icons.svg#close-9-9', 'clear ', ['WIDTH' => 9, 'HEIGHT' => 9]);?>
                            </button>

                            <?if ($bShowSearchType):?>
                                <div class="dropdown-select dropdown-select--with-dropdown searchtype">
                                    <input type="hidden" name="type" value="<?=$searchType;?>" />

                                    <div class="dropdown-select__title font_14 font_large fill-dark-light banner-light-text opacity_5">
                                        <span><?=Loc::getMessage($searchType === 'all' ? 'SEARCH_IN_SITE' : 'SEARCH_IN_CATALOG');?></span>
                                        <?=TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/arrows.svg#down', 'dropdown-select__icon-down banner-light-icon-fill', ['WIDTH' => 5, 'HEIGHT' => 3]);?>
                                    </div>

                                    <div class="dropdown-select__list dropdown-menu-wrapper dropdown-menu-wrapper--woffset theme-root" role="menu">
                                        <!--noindex-->
                                        <div class="dropdown-menu-inner button-rounded-x rounded--bottom">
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

                            <button class="btn btn-search btn--no-rippple fill-dark-light-block banner-light-icon-fill light-opacity-hover" type="submit" name="s" value="<?=Loc::getMessage('CT_BST_SEARCH_BUTTON');?>">
                                <?=TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/header_icons.svg#search-18-18', 'search ', ['WIDTH' => 18, 'HEIGHT' => 18]);?>
                            </button>
                        </div>
                    </form>

                    <?if ($bShowCloseButton):?>
                        <button type="button" class="btn btn-auto-height btn--no-ripple btn--no-btn-appearance inline-search-hide search-input-close btn-close fill-use-icon-on-card fill-use-icon-on-card--hover visible-991">
                            <?=TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/header_icons.svg#close-16-16', 'clear wrapper wrapper--hover wrapper--32 button-rounded-x', ['WIDTH' => 14, 'HEIGHT' => 14]);?>
                        </button>
                    <?endif;?>
                </div>
            </div>

            <?SearchTitle::includeInputTools(
                'corp',
                [
                    'INPUT' => '#'.$INPUT_ID,
                    'MIN_QUERY_LEN' => 2,
                ]
            );?>
        </div>

        <?if ($bShowCloseButton):?>
            <button type="button" class="btn btn-auto-height btn--no-ripple btn--no-btn-appearance inline-search-hide search-input-close btn-close fill-use-icon-on-card fill-use-icon-on-card--hover absolute offset--top-right mr mr--8 mt mt--8 hide-991">
                <?=TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/header_icons.svg#close-16-16', 'clear wrapper wrapper--hover wrapper--32 button-rounded-x', ['WIDTH' => 14, 'HEIGHT' => 14]);?>
            </button>
        <?endif;?>
    </div>
<?endif;?>

<script type="text/javascript">
var jsControl = new JCTitleSearch2({
    'AJAX_PAGE' : '<?=CUtil::JSEscape(POST_FORM_ACTION_URI);?>',
    'CONTAINER_ID': '<?=$CONTAINER_ID;?>',
    'INPUT_ID': '<?=$INPUT_ID;?>',
    'INPUT_ID_TMP': '<?=$INPUT_ID;?>',
    'MIN_QUERY_LEN': 2,
    'DROPDOWN_TYPE': 'absolute',
});

BX.message({
    'CT_BST_SEARCH_BUTTON': '<?=Loc::getMessage('CT_BST_SEARCH_BUTTON');?>',
    'CT_BST_SEARCH_VOICE_BUTTON': '<?=Loc::getMessage('CT_BST_SEARCH_VOICE_BUTTON');?>',
});
</script>
