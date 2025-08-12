<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

//options from \Aspro\Functions\CAsproPremier::showBlockHtml
$arOptions = $arConfig['PARAMS'];
$arParams = $arOptions['arParams'];
?>
<?if ($arParams['TOP_GALLERY_VIEW'] !== 'BLOCK'):?>
	<?include('detail_slider_gallery.php');?>
<?else:?>
	<?include('detail_tile_gallery.php');?>
<?endif;?>