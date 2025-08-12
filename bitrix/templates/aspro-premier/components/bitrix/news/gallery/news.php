<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>
<?$this->setFrameMode(true);?>
<?
global $arTheme, $APPLICATION;
$arTheme['LEFT_BLOCK']['VALUE'] = $isHideLeftBlock;
$APPLICATION->SetPageProperty('MENU', ($arTheme['LEFT_BLOCK']['VALUE'] ? 'Y' : 'N' ));
?>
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
	<?TSolution::CheckComponentTemplatePageBlocksParams($arParams, __DIR__);?>

	<?// rss?>
	<?$this->SetViewTarget('product_share');?>
		<?if($arParams['USE_RSS'] !== 'N'):?>
			<div class="colored_theme_hover_bg-block">
				<?=TSolution::ShowRSSIcon($arResult['FOLDER'].$arResult['URL_TEMPLATES']['rss']);?>
			</div>
		<?endif;?>
	<?$this->EndViewTarget();?>

    <?// intro text?>
    <?ob_start();?>
    <?$APPLICATION->IncludeComponent(
	    "bitrix:main.include",
	    "",
	    Array(
		    "AREA_FILE_SHOW" => "page",
		    "AREA_FILE_SUFFIX" => "inc",
		    "EDIT_TEMPLATE" => ""
	    )
    );?>
    <?$html = ob_get_contents();
    ob_end_clean();?>
    <?if($html && $arParams['SHOW_PREVIEW_TEXT'] === 'Y'):?>
	    <div class="text_before_items mb mb--32">
		    <?$APPLICATION->IncludeComponent(
			    "bitrix:main.include",
			    "",
			    Array(
				    "AREA_FILE_SHOW" => "page",
				    "AREA_FILE_SUFFIX" => "inc",
				    "EDIT_TEMPLATE" => ""
			    )
		    );?>
	    </div>
    <?endif;?>

	<?// show filter?>
	<?if($arParams['USE_FILTER'] != 'N'):?>
		<div class="top-content-row flexbox flexbox--direction-row mb mb--32">
			<?include('include/filter.php')?>
		</div>
	<?endif;?>

	<?if (TSolution::checkAjaxRequest()):?>
		<?$APPLICATION->RestartBuffer()?>
	<?endif;?>

	<?// section elements?>
	<?$sViewElementsTemplate = ($arParams["SECTION_ELEMENTS_TYPE_VIEW"] == "FROM_MODULE" ? $arTheme["GALLERY_LIST_PAGE"]["VALUE"] : $arParams["SECTION_ELEMENTS_TYPE_VIEW"]);?>
    <?@include_once('page_blocks/'.$sViewElementsTemplate.'.php');?>

	<?if (TSolution::checkAjaxRequest()):?>
		<?die()?>
	<?endif;?>
<?endif;?>
