<?php

CModule::AddAutoloadClasses(
    'aspro.premier',
    [
        'premier' => 'install/index.php',
        'CPremier' => 'classes/general/CPremier.php',
        'CPremierCache' => 'classes/general/CPremierCache.php',
        'CPremierTools' => 'classes/general/CPremierTools.php',
        'CPremierEvents' => 'classes/general/CPremierEvents.php',
        'CPremierCondition' => 'classes/general/CPremierCondition.php',
        'CPremierRegionality' => 'classes/general/CPremierRegionality.php',
        'Aspro\Solution\CAsproMarketing' => 'classes/general/CAsproMarketing.php',
        'Aspro\Functions\CAsproPremier' => 'lib/functions/CAsproPremier.php',
        'Aspro\Functions\CAsproPremierAdmin' => 'lib/functions/CAsproPremierAdmin.php',
        'Aspro\Functions\CAsproPremierSwitcher' => 'lib/functions/CAsproPremierSwitcher.php',
        'Aspro\Functions\CAsproPremierCRM' => 'lib/functions/CAsproPremierCRM.php',
        'Aspro\Functions\CAsproPremierCustom' => 'lib/functions/CAsproPremierCustom.php',
        'Aspro\Premier\Iconset' => 'lib/iconset.php',
        'Aspro\Premier\GS' => 'lib/gs.php',
        'Aspro\Premier\CrossSales' => 'lib/crosssales.php',
        'Aspro\Premier\MarketingPopup' => 'lib/marketingpopup.php',
        'Aspro\Premier\Property\ListUsersGroups' => 'lib/property/listusersgroups.php',
        'Aspro\Premier\Property\ListWebForms' => 'lib/property/listwebforms.php',
        'Aspro\Premier\Property\CustomFilter' => 'lib/property/customfilter.php',
        'Aspro\Premier\Property\CustomFilter\CondCtrl' => 'lib/property/customfilter/condctrl.php',
        'Aspro\Premier\Property\CustomFilter\CCatalogCondCtrlGroup' => 'lib/property/customfilter/condctrl.php',
        'Aspro\Premier\Property\ConditionType' => 'lib/property/conditiontype.php',
        'Aspro\Premier\Property\ModalConditions' => 'lib/property/modalconditions.php',
        'Aspro\Premier\Property\ModalConditions\CondCtrl' => 'lib/property/modalconditions/condctrl.php',
        'Aspro\Premier\Property\ModalConditions\CCatalogCondCtrlGroup' => 'lib/property/modalconditions/condctrl.php',
        'Aspro\Premier\Functions\ExtComponentParameter' => 'lib/functions/ExtComponentParameter.php',
        'Aspro\Premier\Functions\CSKU' => 'lib/functions/CSKU.php',
        'Aspro\Premier\Functions\CSKUTemplate' => 'lib/functions/CSKUTemplate.php',
        'Aspro\Premier\Functions\Extensions' => 'lib/functions/Extensions.php',
        'Aspro\Premier\Functions\ExtensionsMobile' => 'lib/functions/ExtensionsMobile.php',
        'Aspro\Premier\ShareBasketTable' => 'lib/sharebasket.php',
        'Aspro\Premier\ShareBasketItemTable' => 'lib/sharebasketitem.php',
        'Aspro\Premier\VoteIgnoreTable' => 'lib/voteignore.php',
        'Aspro\Premier\PhoneAuth' => 'lib/phoneauth.php',
        'Aspro\Premier\Traits\Admin\Options' => 'lib/traits/admin/options.php',
        'Aspro\Premier\Traits\Admin\Presets' => 'lib/traits/admin/presets.php',
        'Aspro\Premier\Traits\Admin\UI' => 'lib/traits/admin/ui.php',
        'Aspro\Premier\Traits\Consent' => 'lib/traits/consent.php',
        'Aspro\Premier\Traits\Css' => 'lib/traits/css.php',
        'Aspro\Premier\Traits\Events\User' => 'lib/traits/events/user.php',
        'Aspro\Premier\Traits\Serialize' => 'lib/traits/serialize.php',
    ]
);

if (!CJSCore::IsExtRegistered('aspro_core_condtree')) {
    CJSCore::RegisterExt(
        'aspro_core_condtree',
        [
            'js' => '/bitrix//js/jquery.uniform.min.js',
            'css' => '/bitrix/css/aspro.premier/catalog_cond.css',
            'lang' => '/bitrix/modules/aspro.premier/lang/'.LANGUAGE_ID.'/lib/js_core_tree.php',
            'rel' => ['core', 'date', 'window'],
        ]
    );
}
