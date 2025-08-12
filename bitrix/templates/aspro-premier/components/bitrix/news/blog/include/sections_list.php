<?if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();?>

<?
TSolution\Functions::showBlockHtml([
    'FILE' => '/filter/sections_link.php',
    'PARAMS' => [
        'ITEMS' => $arParentSections,
        'ALL_ITEMS_LANG' => 'ALL_ARTICLES_SHORT',
        'BASE_URL' => $arParams['SEF_FOLDER'],
        'SECTION' => $arSection ?: [],
        'NO_MARGIN' => true,
    ],
]);
?>