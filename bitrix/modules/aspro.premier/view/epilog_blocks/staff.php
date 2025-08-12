<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use \Bitrix\Main\Localization\Loc;

$bTab = isset($tabCode) && $tabCode === 'staff';
?>
<?//show staff block?>
<?if ($templateData['STAFF']['VALUE'] && $templateData['STAFF']['IBLOCK_ID']):?>
	<?if (!isset($html_staff)):?>
		<?$GLOBALS['arrStaffFilter'] = array('ID' => $templateData['STAFF']['VALUE']);?>
		<?$GLOBALS['arrStaffFilter'] = TSolution\Regionality::mergeFilterWithRegionFilter($GLOBALS['arrStaffFilter']);?>
		<?ob_start();?>
			<?$bCheckAjaxBlock = TSolution::checkRequestBlock("staff-list");?>
			<?$APPLICATION->IncludeComponent(
				"bitrix:news.list",
				"staff-block",
				array(
					"IBLOCK_TYPE" => "aspro_".TSolution::solutionName."_content",
					"IBLOCK_ID" => $templateData['STAFF']['IBLOCK_ID'],
					"NEWS_COUNT" => "10",
					"SORT_BY1" => "SORT",
					"SORT_ORDER1" => "ASC",
					"SORT_BY2" => "ID",
					"SORT_ORDER2" => "DESC",
					"FILTER_NAME" => "arrStaffFilter",
					"FIELD_CODE" => array(
						0 => "NAME",
						1 => "PREVIEW_TEXT",
						2 => "PREVIEW_PICTURE",
						3 => "",
					),
					"PROPERTY_CODE" => array(
						0 => "EMAIL",
						1 => "POST",
						2 => "PHONE",
						3 => "",
					),
					"CHECK_DATES" => "Y",
					"DETAIL_URL" => "",
					"AJAX_MODE" => "N",
					"AJAX_OPTION_JUMP" => "N",
					"AJAX_OPTION_STYLE" => "Y",
					"AJAX_OPTION_HISTORY" => "N",
					"CACHE_TYPE" => "A",
					"CACHE_TIME" => "3600000",
					"CACHE_FILTER" => "Y",
					"CACHE_GROUPS" => "N",
					"PREVIEW_TRUNCATE_LEN" => "230",
					"ACTIVE_DATE_FORMAT" => "j F Y",
					"SET_TITLE" => "N",
					"SET_STATUS_404" => "N",
					"INCLUDE_IBLOCK_INTO_CHAIN" => "N",
					"ADD_SECTIONS_CHAIN" => "N",
					"HIDE_LINK_WHEN_NO_DETAIL" => "N",
					"PARENT_SECTION" => "",
					"PARENT_SECTION_CODE" => "",
					"INCLUDE_SUBSECTIONS" => "N",
					"PAGER_TEMPLATE" => "",
					"DISPLAY_TOP_PAGER" => "N",
					"DISPLAY_BOTTOM_PAGER" => "N",
					"PAGER_TITLE" => "",
					"PAGER_SHOW_ALWAYS" => "N",
					"PAGER_DESC_NUMBERING" => "N",
					"PAGER_DESC_NUMBERING_CACHE_TIME" => "3600000",
					"PAGER_SHOW_ALL" => "N",
					"SET_BROWSER_TITLE" => "N",
					"SET_META_KEYWORDS" => "N",
					"SET_META_DESCRIPTION" => "N",
					"TITLE" => "",
					"RIGHT_TITLE" => "",
					"RIGHT_LINK" => "",
					"COMPONENT_TEMPLATE" => "staff-list",
					"SET_LAST_MODIFIED" => "N",
					"STRICT_SECTION_CHECK" => "N",
					"SHOW_DETAIL_LINK" => "Y",
					"PAGER_BASE_LINK_ENABLE" => "N",
					"SHOW_404" => "N",
					"MESSAGE_404" => "",
					"SHOW_DATE" => "N",
					"COUNT_IN_LINE" => "4",
					"SHOW_SECTIONS" => "Y",
					"ELEMENTS_IN_ROW" => "4",
					"DOTS_0" => "Y",
					"DOTS_380" => "Y",
					"DOTS_768" => "Y",
					"DOTS_1200" => "Y",
					"ITEM_380" => "2",
					"ITEM_768" => "3",
					"FRONT_PAGE" => false,
					"NARROW" => false,
					"SHOW_TITLE" => false,
					"TITLE_CENTER" => false,
					"TITLE_POSITION" => "",
					"ITEMS_OFFSET" => true,
					"SHOW_NEXT" => false,
					"SUBTITLE" => "",
					"SHOW_PREVIEW_TEXT" => "N",
					"COMPOSITE_FRAME_MODE" => "A",
					"COMPOSITE_FRAME_TYPE" => "AUTO",
					"CHECK_REQUEST_BLOCK" => $bCheckAjaxBlock,
					"IS_AJAX" => TSolution::checkAjaxRequest() && $bCheckAjaxBlock,
					"LINKED_MODE" => "Y"
				),
				false,
				array("HIDE_ICONS" => "Y")
			);?>
		<?$html_staff = trim(ob_get_clean());?>
	<?endif;?>

	<?if ($html_staff && strpos($html_staff, 'error') === false):?>
		<?if ($bTab):?>
			<?if (!isset($bShow_staff)):?>
				<?$bShow_staff = true;?>
			<?else:?>
				<div class="tab-pane<?=(!($iTab++) ? ' active' : '')?>" id="staff">
					<?TSolution\Template\Epilog\Blocks::showBlockTitle($arParams["~T_STAFF"]);?>
					<?=$html_staff;?>
				</div>
			<?endif;?>
		<?else:?>
			<div class="detail-block ordered-block staff" id="staff">
				<?TSolution\Template\Epilog\Blocks::showBlockTitle($arParams["~T_STAFF"]);?>
				<?=$html_staff;?>
			</div>
		<?endif;?>
	<?endif;?>
<?endif;?>