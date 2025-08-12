<?if(!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true ) die();?>
<?//$arOptions from \Aspro\Functions\CAsproPremier::showBlockHtml?>
<?
$arOptions = $arConfig['PARAMS'];
?>
<?if($arOptions['HEADING_COUNT_ELEMENTS']):?>
    <?if($arOptions['COUNT_ELEMENTS'] > 0):?>
        <span class="element-count-wrapper"><span class="element-count font_18 bordered button-rounded-x"><?=$arOptions['COUNT_ELEMENTS'];?></span></span>
    <?endif;?>
<?endif;?>