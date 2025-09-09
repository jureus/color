<?
include_once($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
include($_SERVER['DOCUMENT_ROOT'].SITE_DIR.'include/footer/settings.php');
?>
<footer id="footer" class="footer footer__divider--top footer_simple footer_simple_1 <?=htmlspecialcharsbx($footerColorClass)?>">
    <div class="footer__bottom-part secondary-color font_14">
        <div class="maxwidth-theme">
            <div class="footer__bottom-part-inner p-block p-block--48">
                <div class="footer__bottom-part-items-wrapper gap gap--16 column-gap column-gap--32 row-gap row-gap--32">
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
                </div>
            </div>
        </div>
    </div>

    <?if(
        $bAjax &&
        preg_match('/^FOOTER_/', $ajaxBlock)
    ) {
        $APPLICATION->restartBuffer();
        die();
    }?>
</footer>
