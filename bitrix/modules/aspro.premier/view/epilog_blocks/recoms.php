<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

$bTab = isset($tabCode) && $tabCode === 'recoms';
?>
<?//show recoms block?>
<?if (
	TSolution::isSaleMode() &&
	isset($arParams['USE_BIG_DATA']) &&
	$arParams['USE_BIG_DATA'] === 'Y'
):?>
	<?if (!isset($html_recoms)):?>
		<?ob_start();?>
			<?$APPLICATION->IncludeComponent(
				"aspro:wrapper.block.premier", 
				"recoms", 
				array(
					"CACHE_FILTER" => "N",
					"CACHE_GROUPS" => "N",
					"CACHE_TIME" => "36000000",
					"CACHE_TYPE" => "N",
					"COMPONENT_TEMPLATE" => "recoms",
					"SHOW_TITLE" => "N",
					"TITLE" => "",
					"ELEMENT_COUNT" => $arParams["BIGDATA_COUNT"] ?? "5",
					"RCM_TYPE" => $arParams["RCM_TYPE"] ?? "similar",
					"RCM_PROD_ID" => $arResult["ID"],
					"SHOW_FROM_SECTION" => ($arParams["BIGDATA_SHOW_FROM_SECTION"] ?? "N") === "Y" ? "Y" : "N",
					"SHOW_FROM_SECTION" => "Y",
					"SECTION_ID" => empty($arResult["SECTION"]["ID"]) ? "" : $arResult["SECTION"]["ID"],
				),
				false,
				array("HIDE_ICONS" => "Y")
			);?>
		<?$html_recoms = trim(ob_get_clean());?>
	<?endif;?>

	<?if ($html_recoms && strpos($html_recoms, 'error') === false):?>
		<?if ($bTab):?>
			<?if (!isset($bShow_recoms)):?>
				<?$bShow_recoms = true;?>
			<?else:?>
				<div class="tab-pane <?=(!($iTab++) ? 'active' : '')?>" id="recoms">
					<?=$html_recoms?>
				</div>
			<?endif;?>
		<?else:?>
			<div class="detail-block ordered-block recoms hidden" id="recoms">
				<?TSolution\Template\Epilog\Blocks::showBlockTitle($arParams['~T_RECOMS']);?>
				<?=$html_recoms?>
			</div>
		<?endif;?>
	<?endif;?>
<?endif;?>