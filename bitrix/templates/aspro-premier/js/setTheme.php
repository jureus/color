<?php

use Aspro\Premier\PhoneAuth;
use Aspro\Premier\Validation as SolutionValidation;
use Bitrix\Main\Config\Option;
use Bitrix\Main\Loader;
use CPremier as Solution;
use CPremierRegionality as Regionality;

define('STATISTIC_SKIP_ACTIVITY_CHECK', true);
define('NO_KEEP_STATISTIC', true);
define('STOP_STATISTICS', true);
define('NO_AGENT_STATISTIC', true);
define('NO_AGENT_CHECK', true);
define('PUBLIC_AJAX_MODE', true);
define('NOT_CHECK_PERMISSIONS', true);

$SITE_ID = $_REQUEST['site_id'] ?? 's1';
define('SITE_ID', $SITE_ID);

$SITE_DIR = $_REQUEST['site_dir'] ?? '/';
define('SITE_DIR', $SITE_DIR);

$SITE_TEMPLATE_PATH = preg_replace('/\/js\/'.preg_quote(basename(__FILE__)).'$/i', '', $_SERVER['SCRIPT_NAME']);
define('SITE_TEMPLATE_PATH', $SITE_TEMPLATE_PATH);

require $_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/prolog_before.php';

// module already included on PageStart event
// Loader::includeModule(Solution::moduleID);

$arDomains = [];
$arSite = CSite::GetByID($SITE_ID)->Fetch();
if ($arSite) {
    $SITE_DIR = preg_replace('/\/+/', '/', '/'.$arSite['DIR'].'/');

    if ($arSite['SERVER_NAME']) {
        $arDomains[] = $arSite['SERVER_NAME'];
    }

    if (strlen($arSite['DOMAINS'])) {
        $arSite['DOMAINS'] = preg_replace('/\s+/', ',', $arSite['DOMAINS']);
        $arDomains = explode(',', $arSite['DOMAINS']);
    }
}

$strListDomains = implode(
    ',',
    array_unique(
        array_filter(
            $arDomains,
            function ($domain) {
                return strlen(trim($domain));
            }
        )
    )
);

$arFrontParametrs = Solution::GetFrontParametrsValues($SITE_ID, $SITE_DIR);

$tmp = $arFrontParametrs['DATE_FORMAT'];
$DATE_MASK = ($tmp == 'DOT' ? 'dd.mm.yyyy' : ($tmp == 'HYPHEN' ? 'dd-mm-yyyy' : ($tmp == 'SPACE' ? 'dd mm yyyy' : ($tmp == 'SLASH' ? 'dd/mm/yyyy' : 'dd:mm:yyyy'))));
$VALIDATE_DATE_MASK = ($tmp == 'DOT' ? '^[0-9]{1,2}\.[0-9]{1,2}\.[0-9]{4}$' : ($tmp == 'HYPHEN' ? '^[0-9]{1,2}\-[0-9]{1,2}\-[0-9]{4}$' : ($tmp == 'SPACE' ? '^[0-9]{1,2} [0-9]{1,2} [0-9]{4}$' : ($tmp == 'SLASH' ? '^[0-9]{1,2}\/[0-9]{1,2}\/[0-9]{4}$' : '^[0-9]{1,2}\:[0-9]{1,2}\:[0-9]{4}$'))));
$DATE_PLACEHOLDER = ($tmp == 'DOT' ? GetMessage('DATE_FORMAT_DOT') : ($tmp == 'HYPHEN' ? GetMessage('DATE_FORMAT_HYPHEN') : ($tmp == 'SPACE' ? GetMessage('DATE_FORMAT_SPACE') : ($tmp == 'SLASH' ? GetMessage('DATE_FORMAT_SLASH') : GetMessage('DATE_FORMAT_COLON')))));
$DATETIME_MASK = $DATE_MASK.' h:s';
$DATETIME_PLACEHOLDER = ($tmp == 'DOT' ? GetMessage('DATE_FORMAT_DOT') : ($tmp == 'HYPHEN' ? GetMessage('DATE_FORMAT_HYPHEN') : ($tmp == 'SPACE' ? GetMessage('DATE_FORMAT_SPACE') : ($tmp == 'SLASH' ? GetMessage('DATE_FORMAT_SLASH') : GetMessage('DATE_FORMAT_COLON'))))).' '.GetMessage('TIME_FORMAT_COLON');
$VALIDATE_DATETIME_MASK = ($tmp == 'DOT' ? '^[0-9]{1,2}\.[0-9]{1,2}\.[0-9]{4} [0-9]{1,2}\:[0-9]{1,2}$' : ($tmp == 'HYPHEN' ? '^[0-9]{1,2}\-[0-9]{1,2}\-[0-9]{4} [0-9]{1,2}\:[0-9]{1,2}$' : ($tmp == 'SPACE' ? '^[0-9]{1,2} [0-9]{1,2} [0-9]{4} [0-9]{1,2}\:[0-9]{1,2}$' : ($tmp == 'SLASH' ? '^[0-9]{1,2}\/[0-9]{1,2}\/[0-9]{4} [0-9]{1,2}\:[0-9]{1,2}$' : '^[0-9]{1,2}\:[0-9]{1,2}\:[0-9]{4} [0-9]{1,2}\:[0-9]{1,2}$'))));

// get banner`s index of current preset
$currentBannerIndex = Solution::getCurrentPresetBannerIndex($SITE_ID);

// phone auth
[$bPhoneAuthSupported, $bPhoneAuthShow, $bPhoneAuthRequired, $bPhoneAuthUse] = PhoneAuth::getOptions();

// region
$arCurrentRegion = [];
if ($arFrontParametrs['USE_REGIONALITY'] === 'Y') {
    $arCurrentRegion = Regionality::getCurrentRegion();
}

header('Content-Type: application/javascript;charset='.LANG_CHARSET);
header('Expires: Mon, 10 Jun 2013 00:00:00 GMT');
header('Cache-Control: no-store, no-cache, must-revalidate');
header('Cache-Control: post-check=0, pre-check=0', false);
header('Pragma: no-cache');
?>
var arAsproOptions = window[solutionName] = ({
    SOLUTION_ID: '<?=Solution::moduleID;?>',
    SOLUTION_NAME: '<?=Solution::solutionName;?>',
    PARTNER_NAME: '<?=Solution::partnerName;?>',
    SITE_DIR: '<?=htmlspecialcharsbx($SITE_DIR);?>',
    SITE_ID: '<?=htmlspecialcharsbx($SITE_ID);?>',
    SITE_TEMPLATE_PATH: '<?=$SITE_TEMPLATE_PATH;?>',
    SITE_ADDRESS: '<?=$strListDomains;?>',
    FORM: ({
        ASK_FORM_ID: 'ASK',
        SERVICES_FORM_ID: 'SERVICES',
        FEEDBACK_FORM_ID: 'FEEDBACK',
        CALLBACK_FORM_ID: 'CALLBACK',
        RESUME_FORM_ID: 'RESUME',
        TOORDER_FORM_ID: 'TOORDER'
    }),
    PAGES : ({
        CATALOG_PAGE_URL: "<?=$arFrontParametrs['CATALOG_PAGE_URL'];?>",
        COMPARE_PAGE_URL: "<?=$arFrontParametrs['COMPARE_PAGE_URL'];?>",
        SEARCH_PAGE_URL: "<?=$arFrontParametrs['SEARCH_PAGE_URL'];?>",
        BASKET_PAGE_URL: "<?=$arFrontParametrs['BASKET_PAGE_URL'];?>",
        SHARE_BASKET_PAGE_URL: "<?=$arFrontParametrs['SHARE_BASKET_PAGE_URL'];?>",
        ORDER_PAGE_URL: "<?=$arFrontParametrs['ORDER_PAGE_URL'];?>",
        PERSONAL_PAGE_URL: "<?=$arFrontParametrs['PERSONAL_PAGE_URL'];?>",
        SUBSCRIBE_PAGE_URL: "<?=$arFrontParametrs['SUBSCRIBE_PAGE_URL'];?>",
    }),
    PRICES : ({
        MIN_PRICE: "<?=trim(Option::get(Solution::moduleID, 'MIN_ORDER_PRICE', '0', $SITE_ID));?>",
    }),
    THEME: <?=CUtil::PhpToJSObject(
        array_merge(
            $arFrontParametrs,
            [
                'DATE_MASK' => $DATE_MASK,
                'DATE_PLACEHOLDER' => $DATE_PLACEHOLDER,
                'VALIDATE_DATE_MASK' => $VALIDATE_DATE_MASK,
                'DATETIME_MASK' => $DATETIME_MASK,
                'DATETIME_PLACEHOLDER' => $DATETIME_PLACEHOLDER,
                'VALIDATE_DATETIME_MASK' => $VALIDATE_DATETIME_MASK,
                'INSTAGRAMM_INDEX' => isset($arFrontParametrs[$arFrontParametrs['INDEX_TYPE'].'_INSTAGRAMM_INDEX']) ? $arFrontParametrs[$arFrontParametrs['INDEX_TYPE'].'_INSTAGRAMM_INDEX'] : 'Y',
                'USE_PHONE_AUTH' => $bPhoneAuthUse ? 'Y' : 'N',
                'IS_BASKET_PAGE' => Solution::IsBasketPage($arFrontParametrs['BASKET_PAGE_URL']),
                'IS_ORDER_PAGE' => Solution::IsOrderPage($arFrontParametrs['ORDER_PAGE_URL']),
            ]
        )
    );?>,
    PRESETS: <?=CUtil::PhpToJSObject(
        [
            'VALUE' => Solution::getCurrentPreset($SITE_ID),
            'LIST' => Solution::$arPresetsList,
        ]
    );?>,
    THEMATICS: <?=CUtil::PhpToJSObject(
        [
            'VALUE' => Solution::getCurrentThematic($SITE_ID),
            'LIST' => Solution::$arThematicsList,
        ]
    );?>,
    REGIONALITY: ({
        USE_REGIONALITY: '<?=$arFrontParametrs['USE_REGIONALITY'];?>',
        REGIONALITY_VIEW: '<?=$arFrontParametrs['REGIONALITY_VIEW'];?>',
        CURRENT_REGION_ID: '<?=$arCurrentRegion ? $arCurrentRegion['ID'] : '';?>',
    }),
    COUNTERS: ({
        YANDEX_COUNTER: 1,
        GOOGLE_COUNTER: 1,
        YANDEX_ECOMERCE: '<?=Option::get(Solution::moduleID, 'YANDEX_ECOMERCE', false, $SITE_ID);?>',
        GOOGLE_ECOMERCE: '<?=Option::get(Solution::moduleID, 'GOOGLE_ECOMERCE', false, $SITE_ID);?>',
        GA_VERSION: '<?=Option::get(Solution::moduleID, 'GA_VERSION', 'v3', $SITE_ID);?>',
        TYPE: {
            ONE_CLICK: '<?=GetMessage('ONE_CLICK_BUY');?>',
            QUICK_ORDER: '<?=GetMessage('QUICK_ORDER');?>',
        },
        GOOGLE_EVENTS: {
            ADD2BASKET: '<?=trim(Option::get(Solution::moduleID, 'BASKET_ADD_EVENT', 'addToCart', $SITE_ID));?>',
            REMOVE_BASKET: '<?=trim(Option::get(Solution::moduleID, 'BASKET_REMOVE_EVENT', 'removeFromCart', $SITE_ID));?>',
            CHECKOUT_ORDER: '<?=trim(Option::get(Solution::moduleID, 'CHECKOUT_ORDER_EVENT', 'checkout', $SITE_ID));?>',
            PURCHASE: '<?=trim(Option::get(Solution::moduleID, 'PURCHASE_ORDER_EVENT', 'gtm.dom', $SITE_ID));?>',
        }
    }),
    OID: '<?=$arFrontParametrs['CATALOG_OID'];?>',
    JS_ITEM_CLICK: ({
        precision: 6,
        precisionFactor: Math.pow(10, 6)
    }),
    MODULES: {
        sale: <?=Solution::isSaleMode() && Loader::includeModule('sale') ? 'true' : 'false';?>,
    },
    VALIDATION: {
        FORM_INPUT_NAME: '<?=SolutionValidation::getFormFieldName();?>'
    },
    <?if ($currentBannerIndex > 1):?>
        CURRENT_BANNER_INDEX: <?=$currentBannerIndex;?>,
    <?endif;?>
});
<?require $_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/epilog_after.php';?>
