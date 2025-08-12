<div class="mt mt--32">
    <?$APPLICATION->IncludeComponent(
        "bitrix:search.tags.cloud",
        "main",
        Array( 
            "CACHE_TIME" => "86400",
            "CACHE_TYPE" => "A",
            "CHECK_DATES" => "Y",
            "COLOR_NEW" => "3E74E6",
            "COLOR_OLD" => "C0C0C0",
            "COLOR_TYPE" => "N",
            "FILTER_NAME" => "",
            "FONT_MAX" => "50",
            "FONT_MIN" => "10",
            "PAGE_ELEMENTS" => "150",
            "TAGS_ELEMENT" => $arSideInfo['TAGS'],
            "FILTER_NAME" => $arParams["FILTER_NAME"],
            "PERIOD" => "",
            "PERIOD_NEW_TAGS" => "",
            "SHOW_CHAIN" => "N",
            "SORT" => "NAME",
            "TAGS_INHERIT" => "Y",
            "URL_SEARCH" => SITE_DIR."search/index.php",
            "WIDTH" => "100%",
            "arrFILTER" => array("iblock_aspro_premier_content"),
            "arrFILTER_iblock_aspro_premier_content" => array($arParams["IBLOCK_ID"])
        ), $component
    );?>
</div>