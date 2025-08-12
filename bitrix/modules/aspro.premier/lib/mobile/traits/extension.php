<?php

namespace Aspro\Premier\Mobile\Traits;

use Aspro\Premier\Functions\Extensions;
use Aspro\Premier\Functions\ExtensionsMobile;
use CPremier as Solution;

trait Extension
{
    public static function addExtensions()
    {
        global $APPLICATION, $arTheme;

        // register js and css libs
        Extensions::register();
        ExtensionsMobile::register();

        Extensions::init(['metrika.goals', 'logo']);

        if (
            $arTheme['ORDER_VIEW'] === 'Y'
            || $arTheme['CATALOG_COMPARE'] === 'Y'
            || $arTheme['SHOW_FAVORITE'] === 'Y'
        ) {
            /* item action */
            Extensions::init('item_action');
        }

        /* basket */
        if (Solution::IsBasketPage()) {
            Extensions::init(['basket', 'stickers']);
            if ($arTheme['SHOW_SHARE_BASKET'] === 'Y') {
                Extensions::init('share');
            }

            if (\Bitrix\Main\Loader::includeModule('currency')) {
                \CJSCore::Init(['currency']);
                $currencyFormat = \CCurrencyLang::GetFormatDescription(\CSaleLang::GetLangCurrency(SITE_ID));
            }

            if (is_array($currencyFormat)) {?>
                <script>function jsPriceFormat(_number) {
                    BX.Currency.setCurrencyFormat('<?= \CSaleLang::GetLangCurrency(SITE_ID); ?>', <?= \CUtil::PhpToJSObject($currencyFormat, false, true); ?>);
                    return BX.Currency.currencyFormat(_number, '<?= \CSaleLang::GetLangCurrency(SITE_ID); ?>', true);
                }</script>
            <?}
            }

        /* order */
        if (Solution::IsOrderPage()) {
            Extensions::init(['validate', 'order', 'eye.password']);
        }

        ExtensionsMobile::init('gesture');

        /* define real region */
        if ($arTheme['USE_REGIONALITY'] === 'Y') {
            Extensions::init('regions.define');
        }
    }
}
?>
