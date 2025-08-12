<?php

use \Bitrix\Main\Localization\Loc;

$bTab = isset($tabCode) && $tabCode === 'projects';
?>
<?if ($templateData['PROJECTS'] && $templateData['PROJECTS']['IBLOCK_ID'] && $templateData['PROJECTS']['VALUE']):?>
	<?if (!isset($html_projects)):?>
		<?
		$GLOBALS['arrProjectsFilter'] = ['ID' => $templateData['PROJECTS']['VALUE']];
		?>
		<?$GLOBALS['arrProjectsFilter'] = TSolution\Regionality::mergeFilterWithRegionFilter($GLOBALS['arrProjectsFilter']);?>
		<?ob_start();?>
			<?$bCheckAjaxBlock = TSolution::checkRequestBlock("projects-list-inner");?>
			<?$APPLICATION->IncludeComponent(
				"bitrix:news.list",
				"project-list",
				array(
					"IBLOCK_TYPE" => "aspro_".TSolution::solutionName."_content",
					"IBLOCK_ID" => $templateData['PROJECTS']['IBLOCK_ID'],
					"NEWS_COUNT" => "20",
					"SORT_BY1" => "SORT",
					"SORT_ORDER1" => "ASC",
					"SORT_BY2" => "ID",
					"SORT_ORDER2" => "DESC",
					"FILTER_NAME" => "arrProjectsFilter",
					"FIELD_CODE" => array(
						0 => "NAME",
						1 => "PREVIEW_TEXT",
						2 => "PREVIEW_PICTURE",
						3 => "",
					),
					"PROPERTY_CODE" => array(
						0 => "LINK",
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
					"ACTIVE_DATE_FORMAT" => "j F Y",
					"SET_TITLE" => "N",
					"SET_STATUS_404" => "N",
					"INCLUDE_IBLOCK_INTO_CHAIN" => "N",
					"ADD_SECTIONS_CHAIN" => "N",
					"HIDE_LINK_WHEN_NO_DETAIL" => "N",
					"PARENT_SECTION" => "",
					"PARENT_SECTION_CODE" => "",
					"INCLUDE_SUBSECTIONS" => "Y",
					"PAGER_TEMPLATE" => ".default",
					"DISPLAY_TOP_PAGER" => "N",
					"DISPLAY_BOTTOM_PAGER" => "N",
					"PAGER_TITLE" => "",
					"PAGER_SHOW_ALWAYS" => "N",
					"PAGER_DESC_NUMBERING" => "N",
					"PAGER_DESC_NUMBERING_CACHE_TIME" => "36000",
					"PAGER_SHOW_ALL" => "N",
					"AJAX_OPTION_ADDITIONAL" => "",

					"ELEMENTS_IN_ROW" => "2",
					"SHOW_SECTION" => "N",
					"CHECK_REQUEST_BLOCK" => $bCheckAjaxBlock,
					"IS_AJAX" => TSolution::checkAjaxRequest() && $bCheckAjaxBlock,
					"SHOW_PREVIEW_TEXT" => "N",
					"FORM_ID_ORDER_SERVISE" => "order_services",
					"MAXWIDTH_WRAP" => "N",
					"MOBILE_SCROLLED" => "Y",
				),
				false, array("HIDE_ICONS" => "Y")
			);?>
		<?$html_projects = trim(ob_get_clean());?>
	<?endif;?>
	
	<?if ($html_projects && strpos($html_projects, 'error') === false):?>
		<?if ($bTab):?>
			<?if (!isset($bShow_projects)):?>
				<?$bShow_projects = true;?>
			<?else:?>
				<div class="tab-pane<?=(!($iTab++) ? ' active' : '');?>" id="projects">
					<?=$html_projects;?>
				</div>
			<?endif;?>
		<?else:?>
			<div class="detail-block ordered-block projects" id="projects">
				<?TSolution\Template\Epilog\Blocks::showBlockTitle($arParams["~T_PROJECTS"]);?>
				<?=$html_projects;?>
			</div>
		<?endif;?>
	<?endif;?>
<?endif;?>