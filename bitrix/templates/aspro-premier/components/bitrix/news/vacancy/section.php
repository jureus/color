<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();
$this->setFrameMode(true);

// geting section items count and section [ID, NAME]
$arItemFilter = TSolution::GetCurrentSectionElementFilter($arResult["VARIABLES"], $arParams);
$arSectionFilter = TSolution::GetCurrentSectionFilter($arResult["VARIABLES"], $arParams);
$itemsCnt = TSolution\Cache::CIblockElement_GetList(
	[
		"CACHE" => [
			"TAG" => TSolution\Cache::GetIBlockCacheTag($arParams["IBLOCK_ID"])
		]
	], 
	$arItemFilter, 
	[]
);
$arSection = TSolution\Cache::CIblockSection_GetList(
	[
		"CACHE" => [
			"TAG" => TSolution\Cache::GetIBlockCacheTag($arParams["IBLOCK_ID"]), 
			"MULTI" => "N"
		],
	], 
	$arSectionFilter, 
	false,
	['ID', 'DESCRIPTION', 'PICTURE', 'DETAIL_PICTURE'], 
	true
);
TSolution::AddMeta([
	'og:description' => $arSection['DESCRIPTION'],
	'og:image' => (
		($arSection['PICTURE'] || $arSection['DETAIL_PICTURE']) 
			? CFile::GetPath($arSection['PICTURE'] ?: $arSection['DETAIL_PICTURE']) 
			: false
	),
]);
?>
<?if (!$arSection && $arParams['SET_STATUS_404'] !== 'Y'):?>
	<div class="alert alert-warning"><?=GetMessage("SECTION_NOTFOUND");?></div>
<?elseif (!$arSection && $arParams['SET_STATUS_404'] === 'Y'):?>
	<?TSolution::goto404Page();?>
<?else:?>

	<?$this->SetViewTarget('more_text_title');?>
		<?if ($arParams['USE_RSS'] !== 'N'):?>
			<?TSolution\Functions::showHeadingIcons([
				'CONTENT' => TSolution\Functions::ShowRSSIcon([
					'INNER_CLASS' => 'item-action__inner item-action__inner--sm',
					'URL' => $arResult['FOLDER'].$arResult['URL_TEMPLATES']['rss'],
					'RETURN' => true,
				]),
			]);?>
		<?endif;?>
	<?$this->EndViewTarget();?>

	<?if (!$itemsCnt):?>
		<div class="alert alert-warning"><?=GetMessage("SECTION_EMPTY");?></div>
	<?else:?>
		<?$isAjax = (isset($_SERVER["HTTP_X_REQUESTED_WITH"]) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == "xmlhttprequest") 
			|| strtolower($_REQUEST['ajax']) == 'y';?>
		<?if ($isAjax) $APPLICATION->RestartBuffer();?>

		<?/* section elements */?>
		<?$sViewElementsTemplate = $arParams["SECTION_ELEMENTS_TYPE_VIEW"];?>
		<?@include_once('page_blocks/'.$sViewElementsTemplate.'.php');?>
		<?/* */?>

		<?if ($isAjax) die();?>
	<?endif;?>
<?endif;?>