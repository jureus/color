<div class="layout__left-column hide-991 border-right relative">
    <div class="layout__sticky-block sticky pt pt--32 pb pb--8">
        <div class="line-block line-block--column line-block--gap line-block--gap-32 line-block--align-normal height-100">
            <?/* logo */?>
            <div class="line-block__item no-shrinked">
                <div class="p-inline p-inline--20">
                    <div class="logo <?=htmlspecialcharsbx($logoClass);?>">
                        <?TSolution::ShowBufferedLogo();?>
                    </div>
                </div>
            </div>
            <?/** */?>

            <?/* catalog */?>
            <div class="line-block__item">
                <?$APPLICATION->IncludeComponent(
                    "bitrix:main.include",
                    ".default",
                    [
                        "COMPONENT_TEMPLATE" => ".default",
                        "PATH" => SITE_DIR."include/header/menu.left_catalog_sections.php",
                        "AREA_FILE_SHOW" => "file",
                        "AREA_FILE_SUFFIX" => "",
                        "AREA_FILE_RECURSIVE" => "Y",
                        "EDIT_TEMPLATE" => "include_area.php",
                    ],
                    false,
                    [
                        "HIDE_ICONS" => "Y",
                    ]
                );?>
            </div>
            <?/** */?>
        </div>
    </div>
</div>
<?TSolution\Extensions::init('left_column');?>
