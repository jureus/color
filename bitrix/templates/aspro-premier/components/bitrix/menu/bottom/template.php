<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);

$indexSection = $arParams['ROOT_MENU_TYPE'];
?>
<?if ($arResult):?>
    <?
    if (!function_exists('ShowSubItems2')){
        function ShowSubItems2($arItem, $indexSection){
            ?>
            <?if ($arItem['CHILD']):?>
                <?
                $noMoreSubMenuOnThisDepth = false;
                $count = count($arItem['CHILD']);
                $lastIndex = count($arItem['CHILD']) - 1;
                ?>
                <?foreach($arItem['CHILD'] as $i => $arSubItem):?>
                    <?if (!$i):?>
                        <div id="<?=$indexSection?>" class="wrap_menu_compact_mobile hide-768 overflow-block">
                            <div class="min-height-0">
                                <div class="wrap">
                    <?endif;?>

                        <?$bLink = strlen($arSubItem['LINK']);?>
                        <div class="item-link">
                            <div class="item font_14<?=($arSubItem['SELECTED'] ? ' active' : '')?>">
                                <div class="title">
                                    <?if ($bLink):?>
                                        <a class="no-decoration base-to-title-hover" href="<?=$arSubItem['LINK']?>"><?=$arSubItem['TEXT']?></a>
                                    <?else:?>
                                        <span><?=$arSubItem['TEXT']?></span>
                                    <?endif;?>
                                </div>
                            </div>
                        </div>

                        <?$noMoreSubMenuOnThisDepth |= TSolution::isChildsSelected($arSubItem['CHILD']);?>

                    <?if ($i && $i === $lastIndex || $count == 1):?>
                                </div>
                            </div>
                        </div>
                    <?endif;?>
                <?endforeach;?>
            <?endif;?>
            <?
        }
    }
    ?>

    <div class="bottom-menu">
        <div class="items">
            <?$lastIndex = count($arResult) - 1;?>
            <?$countElements = count($arResult);?>
            <?foreach($arResult as $i => $arItem):?>
                <?if ($i === 1):?>
                    <div id="<?=$indexSection?>" class="wrap_menu_compact_mobile hide-768 overflow-block">
                        <div class="min-height-0">
                            <div class="wrap">
                <?endif;?>
                    <?
                        $bLink = !empty($arItem['LINK']);

                        $hasChildren = isset($arItem['CHILD']) && is_array($arItem['CHILD']);
                        $isFirstItemInMulti = ($countElements > 1 && $i === 0);
                        $shouldShowArrow = $hasChildren || $isFirstItemInMulti;

                        $itemLinkClasses = $shouldShowArrow
                            ? "items-child line-block line-block--gap line-block--gap-12 flexbox--justify-between pointer fill-dark-parent-all"
                            : "";
                    ?>
                    <div class="item-link <?=$itemLinkClasses?>" data-parent="#<?=$indexSection?>" data-target="#<?=$indexSection?>">
                        <div class="item<?=($arItem['SELECTED'] ? ' active' : '')?>">
                            <div class="<?=($i ? ' font_14' : 'title font_15 fw-500')?>">
                                <?if ($bLink):?>
                                    <a class="<?=($i ? 'no-decoration base-to-title-hover' : 'dark_link')?>" href="<?=$arItem['LINK']?>"><?=$arItem['TEXT']?></a>
                                <?else:?>
                                    <span><?=$arItem['TEXT']?></span>
                                <?endif;?>
                            </div>
                        </div>

                        <?if ($shouldShowArrow):?>
                            <?=TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH."/images/svg/arrows.svg#down", "fill-dark-light-block fill-dark-target visible-767 wrapper wrapper--12", ['WIDTH' => 5,'HEIGHT' => 3]);?>
                        <?endif;?>
                    </div>

                <?if ($i && $i === $lastIndex):?>
                            </div>
                        </div>
                    </div>
                <?endif;?>
                <?ShowSubItems2($arItem, $indexSection);?>
            <?endforeach;?>
        </div>
    </div>
<?endif;?>
