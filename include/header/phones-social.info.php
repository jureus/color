<?if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();?>

<?$APPLICATION->IncludeComponent(
    "aspro:social.info.premier",
    "",
    array(
        "CACHE_TYPE" => "A",
        "CACHE_TIME" => "3600000",
        "CACHE_GROUPS" => "N",
        'SVG' => false,
        'IMAGES' => true,
        'WRAPPER' => 'phones__dropdown-item phones__dropdown-item--social',
        'ITEMS_GAP' => '12',
    ),
    false
);?>