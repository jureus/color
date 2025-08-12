<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>
<?$this->setFrameMode(true);?>

<?
global $APPLICATION;
$bShowLeftBlock = (TSolution::getFrontParametrValue('PROJECT_PAGE_LEFT_BLOCK') === 'Y' && !defined('ERROR_404'));
$APPLICATION->SetPageProperty('MENU', ($bShowLeftBlock ? 'Y' : 'N'));
?>

<?// intro text?>
<?ob_start();?>
<?$APPLICATION->IncludeComponent(
	"bitrix:main.include",
	"",
	Array(
		"AREA_FILE_SHOW" => "page",
		"AREA_FILE_SUFFIX" => "inc",
		"EDIT_TEMPLATE" => ""
	), ['HIDE_ICONS' => 'Y']
);?>
<?$html = ob_get_clean();?>
<?if ($html):?>
	<div class="text_before_items"><?=$html;?></div>
<?endif;?>
<?
$arItemFilter = TSolution::GetIBlockAllElementsFilter($arParams);

if ($arParams['CACHE_GROUPS'] == 'Y') {
	$arItemFilter['CHECK_PERMISSIONS'] = 'Y';
	$arItemFilter['GROUPS'] = $GLOBALS["USER"]->GetGroups();
}

$itemsCnt = TSolution\Cache::CIblockElement_GetList(array("CACHE" => array("TAG" => TSolution\Cache::GetIBlockCacheTag($arParams["IBLOCK_ID"]))), $arItemFilter, array());?>

<?if (!$itemsCnt):?>
	<div class="alert alert-warning"><?=GetMessage("SECTION_EMPTY")?></div>
<?else:?>
	<?
	// filter
	$headerBlockType = $arParams['TYPE_HEAD_BLOCK'];
	$bShowHeaderBlock = $arParams['USE_FILTER'] === 'Y' && $headerBlockType !== 'none';
	if (
		!$headerBlockType
		|| $headerBlockType === 'FROM_THEME'
	) {
		$arParams['USE_FILTER'] = "Y";
	
		$bShowHeaderBlock = TSolution::getFrontParametrValue('PROJECTS_SHOW_HEAD_BLOCK') === 'Y';
		$headerBlockType = TSolution::getFrontParametrValue('SHOW_HEAD_BLOCK_TYPE_PROJECTS');
	
		if (
			$arParams["FILTER_NAME"] == '' 
			|| !preg_match("/^[A-Za-z_][A-Za-z01-9_]*$/", $arParams["FILTER_NAME"])
		) {
			$arParams["FILTER_NAME"] = "arrFilter";
		}
	}
	?>
	<?TSolution::CheckComponentTemplatePageBlocksParams($arParams, __DIR__);?>
	
	<?$this->SetViewTarget('more_text_title');?>
		<?if($arParams['USE_RSS'] !== 'N'):?>
			<?TSolution\Functions::showHeadingIcons([
				'CONTENT' => TSolution\Functions::ShowRSSIcon(
					array(
						'INNER_CLASS' => 'item-action__inner--sm  item-action__inner',
						'URL' => $arResult['FOLDER'].$arResult['URL_TEMPLATES']['rss'],
						'RETURN' => true,
					)
				)])?>
			<?$arExtensions[] = 'item_action';?>
			<?\TSolution\Extensions::init($arExtensions);?>
		<?endif;?>
	<?$this->endViewTarget()?>
	
	<?// show top map?>
	<?include('include/top-map.php')?>

	<?$bUseMixLink = $bShowHeaderBlock && in_array($headerBlockType, ['sections_mix', 'years_mix']);?>
	<?if ($bUseMixLink):?>
		<div class="mixitup-container">
	<?endif;?>

	<?// get SECTIONS and TAG for right block?>
	<?$arSideInfo = TSolution\Functions::getSectionsWithElementCount([
		'FILTER' => $arItemFilter,
		'PARAMS' => $arParams
	]);?>

	<?// show filter?>
	<?include('include/filter.php')?>

	<?if (TSolution::checkAjaxRequest()):?>
		<?$APPLICATION->RestartBuffer();?>
	<?endif;?>

	<?$sViewElementsTemplate = ($arParams["SECTION_ELEMENTS_TYPE_VIEW"] == "FROM_MODULE" ? TSolution::getFrontParametrValue('PROJECTS_PAGE') : $arParams["SECTION_ELEMENTS_TYPE_VIEW"]);?>
	<?@include_once('page_blocks/'.$sViewElementsTemplate.'.php');?>

	<?if (TSolution::checkAjaxRequest()):?>
		<?die();?>
	<?endif;?>

	<?if ($bUseMixLink):?>
		</div>
	<?endif;?>

<?endif;?>