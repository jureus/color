<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();
$this->setFrameMode(true);

if (!$isHideLeftBlock && $APPLICATION->GetProperty("HIDE_LEFT_BLOCK_DETAIL") == "Y"){
	$APPLICATION->SetPageProperty("HIDE_LEFT_BLOCK", "Y");
	$APPLICATION->AddViewContent('container_inner_class', ' contents_page ');
	$APPLICATION->AddViewContent('wrapper_inner_class', ' wide_page ');
	if (!$isWidePage){
		$APPLICATION->AddViewContent('right_block_class', ' maxwidth-theme ');		
	}
}

// get element
$arItemFilter = TSolution::GetCurrentElementFilter($arResult["VARIABLES"], $arParams);
$arElement = TSolution\Cache::CIblockElement_GetList(
	[
		"CACHE" => [
			"TAG" => TSolution\Cache::GetIBlockCacheTag($arParams["IBLOCK_ID"]), 
			"MULTI" => "N",
		],
	], 
	$arItemFilter, 
	false, 
	false, 
	['ID', 'PREVIEW_TEXT', 'IBLOCK_SECTION_ID', 'PREVIEW_PICTURE', 'DETAIL_PICTURE']
);
?>

<?$this->__component->__template->SetViewTarget('under_sidebar_content');?>
	<?TSolution\Functions::showBlockHtml([
		'FILE' => '/menu/blog_side_subscribe.php',
		'PARAMS' => [
			'DOP_CLASS' => 'font_weight--500 color_dark font_normal switcher-title',
		],
	]);?>
<?$this->__component->__template->EndViewTarget();?>

<?if (!$arElement && $arParams['SET_STATUS_404'] !== 'Y'):?>
	<div class="alert alert-warning"><?=GetMessage("ELEMENT_NOTFOUND");?></div>
<?elseif (!$arElement && $arParams['SET_STATUS_404'] === 'Y'):?>
	<?TSolution::goto404Page();?>
<?else:?>
	
	<?if ($arElement):?>
		<?$this->SetViewTarget('more_text_title');?>
			<?if ($arParams["USE_SHARE"] == "Y"):?>
				<?TSolution\Functions::showHeadingIcons([
					'CONTENT' => TSolution\Functions::showShareBlock([
						'INNER_CLASS' => 'item-action__inner item-action__inner--sm',
						'CLASS' => 'top',
						'RETURN' => true,
					]),
				]);?>
			<?endif;?>

			<?if ($arParams['USE_RSS'] !== 'N'):?>
				<?TSolution\Functions::showHeadingIcons([
					'CONTENT' => TSolution\Functions::ShowRSSIcon([
						'INNER_CLASS' => 'item-action__inner item-action__inner--sm',
						'URL' => $arResult['FOLDER'].$arResult['URL_TEMPLATES']['rss'],
						'RETURN' => true,
					]),
				])?>
			<?endif;?>
		<?$this->EndViewTarget();?>
	<?endif;?>

	<?TSolution::AddMeta([
		'og:description' => $arElement['PREVIEW_TEXT'],
		'og:image' => (
			($arElement['PREVIEW_PICTURE'] || $arElement['DETAIL_PICTURE']) 
				? CFile::GetPath($arElement['PREVIEW_PICTURE'] ?: $arElement['DETAIL_PICTURE']) 
				: false
		),
	]);?>
	<?//element?>
	<?$sViewElementTemplate = $arParams["ELEMENT_TYPE_VIEW"];?>
	<?@include_once('page_blocks/'.$sViewElementTemplate.'.php');?>
<?endif;?>

<div class="bottom-links-block">
	<?// back url?>
	<?TSolution\Functions::showBackUrl([
		'URL' => ((isset($arSection) && $arSection) ? $arSection['SECTION_PAGE_URL'] : $arResult['FOLDER'].$arResult['URL_TEMPLATES']['news']),
		'TEXT' => ($arParams['T_PREV_LINK'] ? $arParams['T_PREV_LINK'] : GetMessage('BACK_LINK')),
	]);?>
</div>
