<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use \Bitrix\Main\Localization\Loc;

$bTab = isset($tabCode) && $tabCode === 'articles';
?>
<?//show news block?>
<?if ($templateData['ARTICLES']['VALUE'] && $templateData['ARTICLES']['IBLOCK_ID']):?>
	<?if (!isset($html_articles)):?>
		<?$GLOBALS['arrArticlesFilter'] = array('ID' => $templateData['ARTICLES']['VALUE']);?>
		<?$GLOBALS['arrArticlesFilter'] = TSolution\Regionality::mergeFilterWithRegionFilter($GLOBALS['arrArticlesFilter']);?>
		<?ob_start();?>
		<?$bCheckAjaxBlock = TSolution::checkRequestBlock("articles-list-inner");?>
		<?$APPLICATION->IncludeComponent(
			"bitrix:news.list",
			"blog-list",
			array(
				"IBLOCK_TYPE" => "aspro_premier_content",
				"IBLOCK_ID" => $templateData['ARTICLES']['IBLOCK_ID'],
				"NEWS_COUNT" => "20",
				"SORT_BY1" => "ACTIVE_FROM",
				"SORT_ORDER1" => "DESC",
				"SORT_BY2" => "SORT",
				"SORT_ORDER2" => "ASC",
				"FILTER_NAME" => "arrArticlesFilter",
				"FIELD_CODE" => array(
					0 => "NAME",
					1 => "PREVIEW_TEXT",
					2 => "PREVIEW_PICTURE",
					3 => "DATE_ACTIVE_FROM",
					4 => "",
				),
				"PROPERTY_CODE" => array(
					0 => "PERIOD",
					1 => "REDIRECT",
					2 => "",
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
				"COUNT_IN_LINE" => "3",
				"SHOW_DATE" => "N",
				"ELEMENTS_IN_ROW" => 3,
				"MAXWIDTH_WRAP" => "N",
				"MOBILE_SCROLLED" => true,
				"NARROW" => false,
				"ITEMS_OFFSET" => false,
				"IMAGES" => "PICTURE",
				"IMAGE_POSITION" => "LEFT",
				"SHOW_PREVIEW" => false,
				"SHOW_SECTION" => "Y",
				"SHOW_SECTION_NAME" => "Y",
				"CHECK_REQUEST_BLOCK" => $bCheckAjaxBlock,
				"IS_AJAX" => TSolution::checkAjaxRequest() && $bCheckAjaxBlock,
				"NAME_SIZE" => "18",
				"SUBTITLE" => "",
				"SHOW_PREVIEW_TEXT" => "N",
				"MASONRY" => "N",
			),
			false,
			array("HIDE_ICONS" => "Y")
		);?>
		<?$html_articles = trim(ob_get_clean());?>
	<?endif;?>

	<?if ($html_articles && strpos($html_articles, 'error') === false):?>
		<?if ($bTab):?>
			<?if (!isset($bShow_articles)):?>
				<?$bShow_articles = true;?>
			<?else:?>
				<div class="tab-pane<?=(!($iTab++) ? ' active' : '')?>" id="articles">
					<?=$html_articles?>
				</div>
			<?endif;?>
		<?else:?>
			<div class="detail-block ordered-block articles" id="articles">
				<?TSolution\Template\Epilog\Blocks::showBlockTitle($arParams["~T_ARTICLES"]);?>
				<?=$html_articles;?>
			</div>
		<?endif;?>
	<?endif;?>
<?endif;?>