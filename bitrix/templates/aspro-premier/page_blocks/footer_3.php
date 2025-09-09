<?
include_once($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
include($_SERVER['DOCUMENT_ROOT'].SITE_DIR.'include/footer/settings.php');
?>
<footer id="footer" class="footer footer__divider--top footer-2 <?=htmlspecialcharsbx($footerColorClass)?>">
    <div class="footer__main-part">
        <div class="maxwidth-theme">
            <div class="footer__main-part-inner footer-grid footer-grid--4-992 p-block p-block--48">
                <div class="footer__part footer__part--left width-100">
                    <div class="footer__main-part-menu flexbox flexbox--direction-row">
                        <div class="footer__part-item">
                            <?$APPLICATION->IncludeComponent("bitrix:main.include", ".default",
                                array(
                                    "COMPONENT_TEMPLATE" => ".default",
                                    "PATH" => SITE_DIR."include/footer/menu/menu_bottom5.php",
                                    "AREA_FILE_SHOW" => "file",
                                    "AREA_FILE_SUFFIX" => "",
                                    "AREA_FILE_RECURSIVE" => "Y",
                                    "EDIT_TEMPLATE" => "include_area.php"
                                ),
                                false, array("HIDE_ICONS" => "Y")
                            );?>
                        </div>
                    </div>

                    <div class="footer__part footer__part-bottom">
                        <?//show subscribe & social?>
                        <?$visible = $bShowSubscribe || $bShowSocial;?>
                        <?$blockOptions = array(
                            'PARAM_NAME' => 'FOOTER_PS',
                            'BLOCK_TYPE' => 'FOOTER_ALL_BLOCK',
                            'TITLE' => '',
                            'IS_AJAX' => $bAjax,
                            'AJAX_BLOCK' => $ajaxBlock,
                            'VISIBLE' => $visible,
                            'WRAPPER' => 'flexbox flexbox--direction-row'.($visible ? ' pt pt--48' : ''),
                            'INNER_WRAPPER' => '',
                            'ITEMS' => [
                                [ // show subscribe
                                    'PARAM_NAME' => 'FOOTER_TOGGLE_SUBSCRIBE',
                                    'BLOCK_TYPE' => 'SUBSCRIBE',
                                    'SUBSCRIBE_TEMPLATE' => 'footer_compact',
                                    'VISIBLE' => $bShowSubscribe,
                                    'SUBSCRIBE_PARAMS' => array(),
                                    'SUBSCRIBE_MESSAGE' => "N",
                                    'WRAPPER' => 'footer__subscribe',
                                ],
                                [ //show social
                                    'PARAM_NAME' => 'FOOTER_TOGGLE_SOCIAL',
                                    'BLOCK_TYPE' => 'SOCIAL',
                                    'VISIBLE' => $bShowSocial,
                                    'HIDE_MORE' => false,
                                    'WRAPPER' => 'footer__social flexbox flexbox--direction-row flexbox--align-top',
                                ]
                            ]
                        );?>
                        <?=\TSolution\Functions::showFooterBlock($blockOptions);?>
                    </div>
                </div>

                <?//show phone, address, email wrapper, social wrapper?>
                <?$visible = (($bShowPhone && $bPhone) || $bShowEmail || $bShowAddress);?>
                <?$blockOptions = array(
                    'PARAM_NAME' => 'FOOTER_ALL_BLOCK',
                    'BLOCK_TYPE' => 'FOOTER_ALL_BLOCK',
                    'TITLE' => GetMessage('FOOTER_CONTACTS'),
                    'IS_AJAX' => $bAjax,
                    'AJAX_BLOCK' => $ajaxBlock,
                    'VISIBLE' => $visible,
                    'WRAPPER' => 'footer__part footer__part--right footer-grid-column-span',
                    'INNER_WRAPPER' => 'footer__info font_14',
                    'ITEMS' => [
                        [ //show phone and callback
                            'PARAM_NAME' => 'FOOTER_TOGGLE_PHONE',
                            'BLOCK_TYPE' => 'PHONE',
                            'VISIBLE' => $bShowPhone && $bPhone,
                            'DROPDOWN_TOP' => true,
                            'WRAPPER' => 'footer__phone footer__info-item',
                            'CALLBACK' => false,
                            'MESSAGE' => GetMessage("S_CALLBACK"),
                        ],
                        [ //show email
                            'PARAM_NAME' => 'FOOTER_TOGGLE_EMAIL',
                            'BLOCK_TYPE' => 'EMAIL',
                            'VISIBLE' => $bShowEmail,
                            'WRAPPER' => 'footer__info-item',
                            'NO_ICON' => true,
                        ],
                        [ //show address
                            'PARAM_NAME' => 'FOOTER_TOGGLE_ADDRESS',
                            'BLOCK_TYPE' => 'ADDRESS',
                            'VISIBLE' => $bShowAddress,
                            'WRAPPER' => 'footer__address footer__info-item',
                            'NO_ICON' => true,
                        ],
                    ]
                );?>
                <?=\TSolution\Functions::showFooterBlock($blockOptions);?>
            </div>
        </div>
    </div>

    <div class="footer__bottom-part secondary-color font_13">
        <div class="maxwidth-theme">
            <div class="footer__bottom-part-inner footer__divider--top p-block p-block--48">
                <div class="footer__bottom-part-items-wrapper gap gap--8 column-gap column-gap--32 row-gap row-gap--40">
                    <?//show pay systems?>
                    <?$blockOptions = array(
                        'PARAM_NAME' => 'FOOTER_TOGGLE_PAY_SYSTEMS',
                        'BLOCK_TYPE' => 'PAY_SYSTEMS',
                        'IS_AJAX' => $bAjax,
                        'AJAX_BLOCK' => $ajaxBlock,
                        'VISIBLE' => $bShowPaySystems,
                        'WRAPPER' => 'footer__pays footer__part-item',
                    );?>
                    <?=\TSolution\Functions::showFooterBlock($blockOptions);?>

                    <div class="footer__part-item line-block--gap line-block line-block--gap-32 line-block--flex-wrap line-block--shrink line-block--row-gap line-block--row-gap-16">
                        <?//show lang?>
                        <?
                        $arShowSites = TSolution\Functions::getShowSites();
                        $countSites = count($arShowSites);
                        $blockOptions = array(
                            'PARAM_NAME' => 'FOOTER_TOGGLE_LANG',
                            'BLOCK_TYPE' => 'LANG',
                            'IS_AJAX' => $bAjax,
                            'AJAX_BLOCK' => $ajaxBlock,
                            'VISIBLE' => $bShowLang && $countSites > 1,
                            'DROPDOWN_TOP' => true,
                            'WRAPPER' => 'footer__part-item footer__part-item-lang',
                            'SITE_SELECTOR_NAME' => $siteSelectorName,
                            'TEMPLATE' => 'main',
                            'SITE_LIST' => $arShowSites,
                        );?>
                        <?=TSolution\Functions::showFooterBlock($blockOptions);?>

                        <?//show theme block?>
                        <?$blockOptions = array(
                            'PARAM_NAME' => 'FOOTER_TOGGLE_THEME_SELECTOR',
                            'BLOCK_TYPE' => 'THEME_SELECTOR',
                            'SIZE' => 'sm',
                            'USE_TEXT' => 'Y',
                            'IS_AJAX' => $bAjax,
                            'AJAX_BLOCK' => $ajaxBlock,
                            'VISIBLE' => $bShowThemeSelector,
                            'PARAMS' => [
                                'USE_TEXT' => 'Y',
                            ],
                            'WRAPPER' => 'footer__part-item footer__part-item-theme',
                        );?>
                        <?=TSolution\Functions::showFooterBlock($blockOptions);?>

                        <div class="footer__part-item">
                            <div class="footer__license">
                                <?$APPLICATION->IncludeFile(SITE_DIR."include/footer/confidentiality.php", Array(), Array(
                                        "MODE" => "php",
                                        "NAME" => "Confidentiality",
                                        "TEMPLATE" => "include_area.php",
                                    )
                                );?>
                            </div>
                        </div>

                        <?if($arTheme['SHOW_OFFER']['VALUE'] === "Y"):?>
                            <div class="footer__part-item">
                                <div class="footer__offer">
                                    <?$APPLICATION->IncludeFile(SITE_DIR."include/footer/offer.php", Array(), Array(
                                            "MODE" => "php",
                                            "NAME" => "Offer",
                                            "TEMPLATE" => "include_area.php",
                                        )
                                    );?>
                                </div>
                            </div>
                        <?endif;?>
                    </div>

                    <div id="bx-composite-banner" class="footer__part-item"></div>

                    <?//show developer block?>
                    <?$blockOptions = array(
                        'PARAM_NAME' => 'FOOTER_TOGGLE_DEVELOPER',
                        'BLOCK_TYPE' => 'DEVELOPER',
                        'IS_AJAX' => $bAjax,
                        'AJAX_BLOCK' => $ajaxBlock,
                        'VISIBLE' => $bShowDeveloper,
                        'WRAPPER' => 'footer__part-item footer__developer',
                    );?>
                    <?=\TSolution\Functions::showFooterBlock($blockOptions);?>
                </div>

                <div class="footer__part-item flexbox gap gap--8 column-gap column-gap--32 column-gap column-gap--32 row-gap--to-768 row-gap--32 pt pt--48">
                    <div class="footer__part-item">
                        <div class="footer__copy">
                            <?$APPLICATION->IncludeFile(SITE_DIR."include/footer/copy.php", Array(), Array(
                                    "MODE" => "php",
                                    "NAME" => "Copyright",
                                    "TEMPLATE" => "include_area.php",
                                )
                            );?>
                        </div>
                    </div>

                    <?//show text block?>
                    <?$blockOptions = array(
                        'PARAM_NAME' => 'FOOTER_TOGGLE_TEXT',
                        'BLOCK_TYPE' => 'TEXT',
                        'IS_AJAX' => $bAjax,
                        'AJAX_BLOCK' => $ajaxBlock,
                        'VISIBLE' => $bShowText,
                        'WRAPPER' => 'footer__part-item footer__part-item-text',
                    );?>
                    <?=TSolution\Functions::showFooterBlock($blockOptions);?>
                </div>
            </div>
        </div>
    </div>
</footer>
