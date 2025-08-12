<?if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();?>

<?// show top row?>
<?

// sections
$arFilter = [
    'IBLOCK_ID' => $arParams['IBLOCK_ID'],
    'ACTIVE' => 'Y',
    'DEPTH_LEVEL' => 1
];
$arSelect = array('ID', 'SORT', 'IBLOCK_ID', 'NAME', 'SECTION_PAGE_URL');
$arParentSections = TSolution\Cache::CIBLockSection_GetList(
    array(
        'SORT' => 'ASC',
        'NAME' => 'ASC',
        'CACHE' => array(
            'TAG' => TSolution\Cache::GetIBlockCacheTag($arParams['IBLOCK_ID']),
            'MULTI' => 'Y'
        )
    ),
    $arFilter,
    false,
    $arSelect
);

$bShowTabs = count((array)$arParentSections) > 1;
$bShowTags = !empty($arSideInfo['TAGS']);
?>
<?if($arParams['USE_FILTER'] != 'N' || $bShowTabs || $bShowTags):?>
    <div class="top-content-row mb mb--32">
        <div class="top-content-row__main line-block line-block--justify-between line-block--gap line-block--gap-24 line-block--align-flex-start flexbox--column-to-600">
            <?if($bShowTabs):?>
                <div class="top-content-row__tabs width-100 max-width-100 line-block__item">
                    <?include('sections_list.php')?>
                </div>
            <?endif;?>
            <div class="top-content-row__filters-wrap no-shrinked line-block__item line-block line-block--justify-between line-block--gap line-block--gap-24 flexbox--justify-between-to-600 width-100-to-600">
                <?if($arParams['USE_FILTER'] != 'N'):?>
                    <div class="top-content-row__filter line-block__item">
                        <?include('filter.php')?>
                    </div>
                <?endif;?>
                <?if($bShowTags):?>
                    <div class="top-content-row__tags-button line-block__item color-dark-parent-all">
                        <button type="button" class="blog-tags-button btn--no-btn-appearance dotted color_dark color-dark-target font_14"><?=GetMessage('T_TAGS')?></button>
                    </div>
                <?endif;?>
            </div>
        </div>
        <?if($bShowTags):?>
            <div class="top-content-row__tags-content" hidden>
                <?include('tags.php')?>
            </div>
        <?endif;?>
    </div>
<?endif;?>