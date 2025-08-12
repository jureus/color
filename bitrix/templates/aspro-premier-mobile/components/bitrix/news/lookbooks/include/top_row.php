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
?>
<?if($bShowTabs):?>
    <div class="top-content-row">
        <div class="top-content-row__main line-block line-block--justify-between line-block--gap line-block--gap-24 line-block--align-flex-start flexbox--column-to-600">
            <div class="top-content-row__tabs width-100 max-width-100 line-block__item">
                <?include('sections_list.php')?>
            </div>
        </div>
    </div>
<?endif;?>