<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

use \Bitrix\Main\Localization\Loc;

$bTab = isset($tabCode) && $tabCode === 'buy_services';
?>
<?//show services buy block?>
<?if (
	$templateData['ORDER'] &&
	$templateData['SERVICES']['VALUE'] &&
	$templateData['SERVICES']['IBLOCK_ID']
):?>
	<?if(!isset($html_buy_services)):?>
		<?
		$bCheckAjaxBlock = TSolution::checkRequestBlock('services-buy-list-inner');
		$GLOBALS['arBuyServicesFilter'] = array('ID' => $templateData['SERVICES']['VALUE'], 'CATALOG_AVAILABLE' => 'Y');
		$GLOBALS['arBuyServicesFilter'] = TSolution\Regionality::mergeFilterWithRegionFilter($GLOBALS['arBuyServicesFilter']);
		?>
		<?ob_start();?>
		<?$APPLICATION->IncludeComponent(
				"bitrix:catalog.section",
				"services_buy_block",
				array(
					"FORM_ID_ORDER_SERVISE" => "order_services",
					"ORDER_VIEW" => $arParams["ORDER_VIEW"],
					"IBLOCK_ID" => $templateData['SERVICES']['IBLOCK_ID'],
					"PAGE_ELEMENT_COUNT" => "20",
					"SORT_BY1" => "ACTIVE_FROM",
					"SORT_ORDER1" => "DESC",
					"SORT_BY2" => "SORT",
					"SORT_ORDER2" => "ASC",
					"FILTER_NAME" => "arBuyServicesFilter",
					"FIELD_CODE" => array(
						"NAME",
						"PREVIEW_TEXT",
						"PREVIEW_PICTURE",
					),
					"CHECK_DATES" => "Y",
					"SHOW_SECTION" => "Y",
					"DETAIL_URL" => "",
					"AJAX_MODE" => "N",
					"AJAX_OPTION_JUMP" => "N",
					"AJAX_OPTION_STYLE" => "Y",
					"AJAX_OPTION_HISTORY" => "N",
					"CACHE_TYPE" => "A",
					"CACHE_TIME" => "3600000",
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
					"INCLUDE_SUBSECTIONS" => "N",
					"PAGER_TEMPLATE" => "ajax",
					"DISPLAY_TOP_PAGER" => "N",
					"DISPLAY_BOTTOM_PAGER" => "Y",
					"PAGER_TITLE" => "",
					"PAGER_SHOW_ALWAYS" => "N",
					"PAGER_DESC_NUMBERING" => "N",
					"PAGER_DESC_NUMBERING_CACHE_TIME" => "3600000",
					"PAGER_SHOW_ALL" => "N",
					"AJAX_OPTION_ADDITIONAL" => "",
					"SET_BROWSER_TITLE" => "N",
					"SET_META_KEYWORDS" => "N",
					"SET_META_DESCRIPTION" => "N",
					"COMPONENT_TEMPLATE" => "services_buy_block",
					"SET_LAST_MODIFIED" => "N",
					"STRICT_SECTION_CHECK" => "N",
					"SHOW_DETAIL_LINK" => "Y",
					"PAGER_BASE_LINK_ENABLE" => "N",
					"SHOW_404" => "N",
					"MESSAGE_404" => "",
					"SHOW_DATE" => "Y",
					"COUNT_IN_LINE" => "4",
					"SHOW_CHILD_SECTIONS" => "Y",
					"SHOW_CHILD_ELEMENTS" => "Y",
					"SHOW_ELEMENTS_IN_LAST_SECTION" => "N",
					"CHECK_REQUEST_BLOCK" => TSolution::checkRequestBlock("services"),
					"IS_AJAX" => TSolution::checkAjaxRequest(),
					"SHOW_PREVIEW_TEXT" => "Y",
					"COMPOSITE_FRAME_MODE" => "A",
					"COMPOSITE_FRAME_TYPE" => "AUTO",
					"BORDERED" => "Y",
					"ELEMENTS_IN_ROW" => "3",
					"FON" => "N",
					"IMAGES" => "N",
					"SHOW_MORE" => "N",
					"SHOW_TITLE_IN_BLOCK" => "Y",
					"MAXWIDTH_WRAP" => "N",
					"MOBILE_SCROLLED" => true,
					"SECTION_ID" => "",
					"SECTION_CODE" => "",
					"SECTION_USER_FIELDS" => array(
						0 => "",
						1 => "",
					),
					"SHOW_ALL_WO_SECTION" => "Y",
					"HIDE_NOT_AVAILABLE" => $arParams['HIDE_NOT_AVAILABLE'],
					"HIDE_NOT_AVAILABLE_OFFERS" => $arParams['HIDE_NOT_AVAILABLE_OFFERS'],
					"ELEMENT_SORT_FIELD" => "sort",
					"ELEMENT_SORT_ORDER" => "asc",
					"ELEMENT_SORT_FIELD2" => "id",
					"ELEMENT_SORT_ORDER2" => "desc",
					"LINE_ELEMENT_COUNT" => "3",
					"OFFERS_LIMIT" => "5",
					"BACKGROUND_IMAGE" => "-",
					"SECTION_URL" => "",
					"SECTION_ID_VARIABLE" => "SECTION_ID",
					"SEF_MODE" => "N",
					"BROWSER_TITLE" => "-",
					"META_KEYWORDS" => "-",
					"META_DESCRIPTION" => "-",
					"USE_MAIN_ELEMENT_SECTION" => "N",
					"ACTION_VARIABLE" => "action",
					"PRODUCT_ID_VARIABLE" => "id",
					"PRICE_CODE" => $arParams['PRICE_CODE'],
					"STORES" => $arParams['STORES'],
					"EXPRESSION_SERVICE_ORDER_BUTTON" => $arParams['EXPRESSION_SERVICE_ORDER_BUTTON'],
					"EXPRESSION_SERVICE_ADD_BUTTON" => $arParams['EXPRESSION_SERVICE_ADD_BUTTON'],
					"USE_PRICE_COUNT" => $arParams['USE_PRICE_COUNT'],
					"SHOW_PRICE_COUNT" => $arParams['SHOW_PRICE_COUNT'],
					"COMPATIBLE_MODE" => $arParams['COMPATIBLE_MODE'],
					"CONVERT_CURRENCY" => $arParams['CONVERT_CURRENCY'],
					"CURRENCY_ID" => $arParams['CURRENCY_ID'],
					"PRICE_VAT_INCLUDE" => $arParams['PRICE_VAT_INCLUDE'],
					"BASKET_URL" => $arParams['BASKET_URL'],
					"SHOW_POPUP_PRICE" => $arParams['SHOW_POPUP_PRICE'],
					"SHOW_DISCOUNT_TIME" => $arParams['SHOW_DISCOUNT_TIME'],
					"SHOW_DISCOUNT_PERCENT" => $arParams['SHOW_DISCOUNT_PERCENT'],
					"SHOW_MEASURE" => $arParams['SHOW_MEASURE'],
					"DISCOUNT_PRICE" => $arParams['DISCOUNT_PRICE'],
					"SHOW_OLD_PRICE" => $arParams['SHOW_OLD_PRICE'],
					"USE_REGION" => $arParams['USE_REGION'],
					"USE_PRODUCT_QUANTITY" => "N",
					"PRODUCT_QUANTITY_VARIABLE" => "quantity",
					"ADD_PROPERTIES_TO_BASKET" => "Y",
					"PRODUCT_PROPS_VARIABLE" => "prop",
					"PARTIAL_PRODUCT_PROPERTIES" => "N",
					"PRODUCT_PROPERTIES" => array(),
					"DISPLAY_COMPARE" => "N",
					"DISABLE_INIT_JS_IN_COMPONENT" => "N",
					"VISIBLE_COUNT" => $arParams["COUNT_SERVICES_IN_ANNOUNCE"] ?? 2,
				),
				false,
				array("HIDE_ICONS" => "Y")
			);?>
		<?$html_buy_services = trim(ob_get_clean());?>
	<?endif;?>

	<?if($html_buy_services && strpos($html_buy_services, 'error') === false):?>
		<?if($bTab):?>
			<?if(!isset($bShow_buy_services)):?>
				<?$bShow_buy_services = true;?>
			<?else:?>
				<div class="tab-pane <?=(!($iTab++) ? 'active' : '')?>" id="services">
					<?=$html_buy_services?>
				</div>
			<?endif;?>
		<?else:?>
			<div class="detail-block ordered-block buy_services" id="services">
				<?TSolution\Template\Epilog\Blocks::showBlockTitle($arParams["~T_BUY_SERVICES"]);?>
				<div class="services-buy-wrapper" data-product_id="<?=($templateData['CURRENT_OFFER_ID'] ?? $arResult['ID'])?>">
					<?=$html_buy_services?>
				</div>
			</div>
		<?endif;?>
	<?endif;?>
<?endif;?>