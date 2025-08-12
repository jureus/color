<?if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();?>

<?if ($iSectionsCount && $arParams['INCLUDE_SUBSECTIONS'] != 'N'):?>
	<?$this->SetViewTarget("top_content", 600);?>
		<div class="section-block">
			<?
			$sViewElementTemplate = ($arParams["SECTION_TYPE_VIEW"] == "FROM_MODULE" ? TSolution::getFrontParametrValue("SECTION_TYPE_VIEW_CATALOG") : $arParams["SECTION_TYPE_VIEW"]);
			?>
			<?@include_once($sViewElementTemplate.'.php');?>
		</div>
	<?$this->EndViewTarget();?>
<?endif;?>

<?if ($iSectionsCount && $arParams['INCLUDE_SUBSECTIONS'] == 'N'):?>
	<div class="section-block">
		<?$sViewElementTemplate = ($arParams["SECTION_TYPE_VIEW"] == "FROM_MODULE" ? TSolution::getFrontParametrValue("SECTION_TYPE_VIEW_CATALOG") : $arParams["SECTION_TYPE_VIEW"]);?>
		<?@include_once($sViewElementTemplate.'.php');?>
	</div>
<?endif;?>

<?
$isAjax = "N";

if (
	isset($_SERVER["HTTP_X_REQUESTED_WITH"]) && 
	strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == "xmlhttprequest" && 
	isset($_GET["ajax_get"]) && $_GET["ajax_get"] == "Y" || 
	(isset($_GET["ajax_basket"]) && $_GET["ajax_basket"]=="Y")
) {
	$isAjax = "Y";
}

if (
	isset($_SERVER["HTTP_X_REQUESTED_WITH"]) && 
	strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == "xmlhttprequest" && 
	isset($_GET["ajax_get_filter"]) && $_GET["ajax_get_filter"] == "Y"
) {
	$isAjaxFilter = "Y";
	$isAjax = "N";
}
?>
<div class="inner_wrapper relative">
	<?if ($isAjax == "N"):?>
		<?
		$frame = new \Bitrix\Main\Composite\BufferArea('catalog-elements-block');
		$frame->begin();
		$frame->setAnimation(true);
		?>
	<?endif;?>

	<?if ($isAjax == "Y"):?>
		<?$APPLICATION->RestartBuffer();?>
	<?endif;?>

	<?if ($isAjax == "N"):?>
		<div class="ajax_load">
	<?endif;?>

	<?// section elements?>
	<?
	if ($arParams['SECTION_ELEMENTS_TYPE_VIEW'] === 'FROM_MODULE') {
		$viewType = TSolution::getFrontParametrValue('ELEMENTS_PAGE_SERVICES');
		$arParams['LINE_ELEMENT_COUNT'] = TSolution::getFrontParametrValue("ELEMENTS_COUNT_SERVICES_{$viewType}");
		$arParams['ELEMENTS_IMAGES'] = TSolution::getFrontParametrValue("ELEMENTS_IMAGES_SERVICES_{$viewType}");
		$arParams['ELEMENTS_BORDERED'] = TSolution::getFrontParametrValue("ELEMENTS_BORDERED_SERVICES_{$viewType}");
		$arParams['ELEMENTS_FON'] = TSolution::getFrontParametrValue("ELEMENTS_FON_SERVICES_{$viewType}");
	}
	?>
	<?$sViewElementsTemplate = 'services_block';?>
	<?include_once($sViewElementsTemplate.'.php');?>

<?if ($isAjax == "N"):?>
	</div> <?// .<div class="ajax_load">?>
	<?$frame->end();?>
	
	</div> <?// .<div class="inner_wrapper">?>
<?else:?>
	<?die();?>
<?endif;?>