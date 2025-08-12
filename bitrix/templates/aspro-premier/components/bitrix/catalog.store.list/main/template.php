<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);

$blockClasses = 'contacts-list--items-close';
$gridClass = 'grid-list grid-list--items gap';
$itemWrapperClasses = 'grid-list__item stroke-theme-parent-all colored_theme_hover_bg-block';
$itemClasses = 'height-100 flexbox flexbox--direction-row animate-arrow-hover color-theme-parent-all';
$imageWrapperClasses = '';
$imageClasses = 'image-rounded-x';
?>
<?if(strlen($arResult["ERROR_MESSAGE"])>0) ShowError($arResult["ERROR_MESSAGE"]);?>
<div class="contacts-list mt mt--24 <?=$blockClasses?> <?=$templateName?>-template">
    <div class="<?=$gridClass?>">
        <?foreach ($arResult['STORES'] as $arStore):?>
            <?
            // detail url
            $detailUrl = $arStore['URL'];
            $bDetailLink = true;

            // preview picture
            $bImage = isset($arStore['DETAIL_IMG']) && strlen($arStore['DETAIL_IMG']['SRC']);
            $imageSrc = ($bImage ? $arStore['DETAIL_IMG']['SRC'] : false);

            // address
            $address = $arStore['ADDRESS'];

            $bHasCoords = ($arStore['GPS_N'] && $arStore['GPS_S']);

            // clear fix for items without coords
            $htmlCoord = '';
            ?>
            <div class="contacts-list__wrapper <?=$itemWrapperClasses?>">
                <div class="contacts-list__item p-block p-block--28 <?=$itemClasses?><?=($imageSrc ? '' : ' contacts-list__item-without-image')?>">
                    <?if($bDetailLink):?>
                        <a class="arrow-all arrow-all--wide stroke-theme-target" href="<?=$detailUrl?>">
                            <?=TSolution::showIconSvg(' arrow-all__item-arrow', SITE_TEMPLATE_PATH.'/images/svg/Arrow_lg.svg');?>
                            <div class="arrow-all__item-line colored_theme_hover_bg-el"></div>
                        </a>
                    <?endif;?>
                    
                    <?if($imageSrc):?>
                        <div class="contacts-list__item-image-wrapper <?=$imageWrapperClasses?>">
                            <?if($bDetailLink):?>
                                <a class="contacts-list__item-link" href="<?=$detailUrl?>">
                            <?else:?>
                                <span class="contacts-list__item-link">
                            <?endif;?>
                                <span class="contacts-list__item-image <?=$imageClasses?>" style="background-image: url(<?=$imageSrc?>);"></span>
                            <?if($bDetailLink):?>
                                </a>
                            <?else:?>
                                </span>
                            <?endif;?>
                        </div>
                    <?endif;?>

                    <div class="contacts-list__item-text-wrapper flex-1">
                        <div class="contacts-list__item-text-top-part flexbox flexbox--direction-row">
                            <div class="contacts-list__item-col contacts-list__item-col--left">
                                <?// element name?>
                                <div class="contacts-list__item-title switcher-title font_16">
                                    <?if($bDetailLink):?>
                                        <a class="dark_link color-theme-target" href="<?=$detailUrl?>"><?=$address?></a>
                                    <?else:?>
                                        <span class="color_dark"><?=$address?></span>
                                    <?endif;?>
                                </div>

                                <?if(
                                    $arParams['USE_MAP'] === 'Y' &&
                                    $bHasCoords
                                ):?>
                                    <?ob_start();?>
                                    <span class="text_wrap font_14 color-theme" data-coordinates="<?=($bHasCoords ? $arStore['GPS_N'].','.$arStore['GPS_S'] : '')?>">
                                        <a class="text dotted fw-500"><?=GetMessage('SHOW_ON_MAP')?></a>
                                    </span>
                                    <?$htmlCoord = trim(ob_get_clean());?>

                                    <?if($htmlCoord):?>
                                        <div class="contacts-list__item-coord show_on_map contacts-list__item--hidden-f1300"><?=$htmlCoord?></div>
                                    <?endif;?>
                                <?endif;?>

                                <div class="flexbox gap gap--6 mt mt--8 font_13 secondary-color">
                                    <?if($arStore['METRO']):?>
                                        <div class="contacts-list__item-metro">
                                            <?foreach((array)$arStore['METRO'] as $metro):?>
                                                <div class="contacts-list__item-metro__value"><span><?=$metro?></span></div>
                                            <?endforeach;?>
                                        </div>
                                    <?endif;?>

                                    <?if(
                                        $arParams['SCHEDULE'] === 'Y' &&
                                        $arStore['SCHEDULE']
                                    ):?>
                                        <div class="contacts-list__item-schedule"><span><?=$arStore['SCHEDULE']?></span></div>
                                    <?endif;?>
                                </div>

                                <?ob_start();?>
                                <div class="flexbox gap gap--8 font_14">
                                    <?if(
                                        $arParams['PHONE'] === 'Y' &&
                                        $arStore['PHONE']
                                    ):?>
                                        <div class="contacts-list__item-phones line-block__item">
                                            <?foreach((array)$arStore['PHONE'] as $phone):?>
                                                <div class="contacts-list__item-phone">
                                                    <a class="dark_link" href="tel:<?=str_replace(array(' ', ',', '-', '(', ')'), '', $phone)?>"><?=$phone?></a>
                                                </div>
                                            <?endforeach;?>
                                        </div>
                                    <?endif;?>

                                    <?if($arStore['EMAIL']):?>
                                        <div class="contacts-list__item-emails line-block__item">
                                            <?foreach((array)$arStore['EMAIL'] as $email):?>
                                                <div class="contacts-list__item-email">
                                                    <a class="dark_link" href="mailto:<?=$email?>"><?=$email?></a>
                                                </div>
                                            <?endforeach;?>
                                        </div>
                                    <?endif;?>
                                </div>
                                <?$htmlInfo = trim(ob_get_clean());?>

                                <?if($htmlInfo):?>
                                    <div class="contacts-list__item-info contacts-list__item--hidden-f1300"><?=$htmlInfo?></div>
                                <?endif;?>
                            </div>

                            <div class="contacts-list__item-col contacts-list__item-col--right contacts-list__item--hidden-t1299">
                                <?if($htmlInfo):?>
                                    <div class="contacts-list__item-info"><?=$htmlInfo?></div>
                                <?endif;?>

                                <?if($htmlCoord):?>
                                    <div class="contacts-list__item-coord show_on_map"><?=$htmlCoord?></div>
                                <?endif;?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?endforeach;?>
    </div>
</div>