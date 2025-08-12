<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use \Bitrix\Main\Localization\Loc;

$bTab = isset($tabCode) && $tabCode === 'brands';
?>

<?//show docs block?>
<?if ($templateData['BRANDS']['VALUE'] && $templateData['BRANDS']['IBLOCK_ID']):?>
	<?if (!isset($html_brands)):?>
		<?$GLOBALS['arBrandsFilter'] = array('ID' => $templateData['BRANDS']['VALUE']);?>
		<?ob_start();?>
			<?$APPLICATION->IncludeComponent(
				"bitrix:news.list", 
				"brands-list", 
				array(
					"IBLOCK_TYPE" => "aspro_".TSolution::solutionName."_content",
					"IBLOCK_ID" => $templateData['BRANDS']['IBLOCK_ID'],
					"NEWS_COUNT" => "999",
					"SORT_BY1" => "SORT",
					"SORT_ORDER1" => "DESC",
					"SORT_BY2" => "SORT",
					"SORT_ORDER2" => "ASC",
					"FILTER_NAME" => "arBrandsFilter",
					"FIELD_CODE" => array(
						0 => "PREVIEW_PICTURE",
						1 => "",
					),
					"PROPERTY_CODE" => array(
						0 => "",
						1 => "",
					),
					"CHECK_DATES" => "Y",
					"DETAIL_URL" => "",
					"AJAX_MODE" => "N",
					"AJAX_OPTION_JUMP" => "N",
					"AJAX_OPTION_STYLE" => "Y",
					"AJAX_OPTION_HISTORY" => "N",
					"CACHE_TYPE" => "A",
					"CACHE_TIME" => "36000000",
					"CACHE_FILTER" => "Y",
					"CACHE_GROUPS" => "N",
					"PREVIEW_TRUNCATE_LEN" => "",
					"ACTIVE_DATE_FORMAT" => "d.m.Y",
					"SET_TITLE" => "N",
					"SET_STATUS_404" => "N",
					"INCLUDE_IBLOCK_INTO_CHAIN" => "N",
					"ADD_SECTIONS_CHAIN" => "N",
					"HIDE_LINK_WHEN_NO_DETAIL" => "N",
					"PARENT_SECTION" => "",
					"PARENT_SECTION_CODE" => "",
					"DISPLAY_TOP_PAGER" => "N",
					"DISPLAY_BOTTOM_PAGER" => "N",
					"PAGER_TITLE" => "",
					"PAGER_SHOW_ALWAYS" => "N",
					"PAGER_TEMPLATE" => "ajax",
					"PAGER_DESC_NUMBERING" => "N",
					"PAGER_DESC_NUMBERING_CACHE_TIME" => "3600",
					"PAGER_SHOW_ALL" => "N",
					"DISPLAY_DATE" => "Y",
					"DISPLAY_NAME" => "Y",
					"DISPLAY_PICTURE" => "N",
					"DISPLAY_PREVIEW_TEXT" => "N",
					"AJAX_OPTION_ADDITIONAL" => "",
					"COMPONENT_TEMPLATE" => "brands-list",
					"SET_BROWSER_TITLE" => "N",
					"SET_META_KEYWORDS" => "N",
					"SET_META_DESCRIPTION" => "N",
					"SET_LAST_MODIFIED" => "N",
					"INCLUDE_SUBSECTIONS" => "Y",
					"STRICT_SECTION_CHECK" => "N",
					"PAGER_BASE_LINK_ENABLE" => "N",
					"SHOW_404" => "N",
					"MESSAGE_404" => "",
					"COMPOSITE_FRAME_MODE" => "A",
					"COMPOSITE_FRAME_TYPE" => "AUTO",
					"FRONT_PAGE" => TSolution::IsMainPage(),
					"BORDERED" => "Y",
					"SLIDER" => "Y",
					"ELEMENTS_IN_ROW" => "6",
					"MAXWIDTH_WRAP" => "N"
				),
				false
			);?>
		<?$html_brands = ob_get_clean();?>
	<?endif;?>

	<?if ($bTab):?>
		<?if (!isset($bShow_brands)):?>
			<?$bShow_brands = true;?>
		<?else:?>
			<div class="tab-pane brands<?=(!($iTab++) ? ' active' : '');?>" id="brands">
				<?=$html_brands;?>
			</div>
		<?endif;?>
	<?else:?>
		<div class="detail-block ordered-block brands" id="brands">
			<?TSolution\Template\Epilog\Blocks::showBlockTitle($arParams["~T_BRANDS"]);?>
			<?=$html_brands;?>
		</div>
	<?endif;?>
<?endif;?>