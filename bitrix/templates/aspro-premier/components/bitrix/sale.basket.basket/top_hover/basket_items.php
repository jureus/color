<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use Aspro\Premier\Itemaction;

//echo ShowError($arResult["ERROR_MESSAGE"]);

if (!include_once($_SERVER['DOCUMENT_ROOT'].SITE_TEMPLATE_PATH.'/vendor/php/solution.php')) {
	return false;
}

$bDelayColumn  = false;
$bDeleteColumn = false;
$bWeightColumn = false;
$bPropsColumn  = false;
$rowCols = 0;

$showOldPrice = \Bitrix\Main\Config\Option::get("aspro.premier", "SHOW_OLD_PRICE", 'Y') === 'Y';

$bHasServices = false;


if ($normalCount > 0) :
	global $arBasketItems; ?>

	<?
	foreach ($arResult["GRID"]["HEADERS"] as $id => $arHeader) {
		if ($arHeader["id"] == "DELETE") {
			$bDeleteColumn = true;
		}
		if ($arHeader["id"] == "TYPE") {
			$bTypeColumn = true;
		}
		if ($arHeader["id"] == "QUANTITY") {
			$bQuantityColumn = true;
		}
		if ($arHeader["id"] == "DISCOUNT") {
			$bDiscountColumn = true;
		}
	}
	?>
	<? foreach ($arResult["GRID"]["HEADERS"] as $id => $arHeader) :
		if (in_array($arHeader["id"], array("TYPE", "DISCOUNT"))) {
			continue;
		} // some header columns are shown differently
		elseif ($arHeader["id"] == "PROPS") {
			$bPropsColumn = true;
			continue;
		} elseif ($arHeader["id"] == "DELAY") {
			$bDelayColumn = true;
			continue;
		} elseif ($arHeader["id"] == "WEIGHT") {
			$bWeightColumn = true;
		} elseif ($arHeader["id"] == "DELETE") {
			continue;
		} ?>
	<? endforeach; ?>

	<div class="basket_wrap dropdown dropdown--relative dropdown-product-outer mt mt--8 outer-rounded-x">
		<div class="items_wrap cart dropdown-product overflow-block pt pt--8">
			<? if (isset($arResult["ITEMS_IBLOCK_ID"])) { ?>
				<div class="iblockid" data-iblockid="<?= $arResult["ITEMS_IBLOCK_ID"]; ?>"></div>
			<? } ?>
			<div class="items scrollbar dropdown-product__items">
				<? foreach ($arResult["GRID"]["ROWS"] as $k => $arItem) :
					
					$isServices = false;
					if ($arItem["PROPS"]) {
						$arPropsByCode = array_column($arItem["PROPS"], NULL, "CODE");
						$isServices = isset($arPropsByCode[Itemaction\Service::BASKET_PROPERTY_CODE_SERVICE_PRODUCT]) && $arPropsByCode[Itemaction\Service::BASKET_PROPERTY_CODE_SERVICE_PRODUCT]["VALUE"] > 0;
						$idParentProduct = $arPropsByCode[Itemaction\Service::BASKET_PROPERTY_CODE_SERVICE_PRODUCT]["VALUE"];
					}

					if ($isServices)
						$bHasServices = true;

					$currency = $arItem["CURRENCY"];
					if ($arItem["DELAY"] == "N" && $arItem["CAN_BUY"] == "Y") :
						$arBasketItems[] = $arItem["PRODUCT_ID"]; ?>
						<div class="dropdown-product__item p-block p-block--16 p-inline p-inline--20 <?= ($isServices ? 'hidden' : '') ?>" data-id="<?= $arItem["ID"] ?>" product-id="<?= $arItem["PRODUCT_ID"] ?>" data-iblockid="<?= $arItem["IBLOCK_ID"] ?>" <? if ($arItem["QUANTITY"] > $arItem["AVAILABLE_QUANTITY"]) : ?>data-error="no_amounth" <? endif; ?> <? if ($isServices) : ?>data-product_id="<?= $idParentProduct ?>" <? endif; ?>>
							<div class="line-block line-block-gap line-block--gap line-block--gap-20 line-block--align-normal">
								<div class="line-block__item">
									<div class="dropdown-product__item-image">
										<? if (strlen($arItem["PREVIEW_PICTURE"]["SRC"]) > 0) { ?>
											<? if (strlen($arItem["DETAIL_PAGE_URL"]) > 0) : ?><a href="<?= $arItem["DETAIL_PAGE_URL"] ?>" class="thumb flexbox"><? endif; ?>
												<img src="<?= $arItem["PREVIEW_PICTURE"]["SRC"] ?>" alt="<?= (is_array($arItem["PREVIEW_PICTURE"]["ALT"]) ? $arItem["PREVIEW_PICTURE"]["ALT"] : $arItem["NAME"]); ?>" title="<?= (is_array($arItem["PREVIEW_PICTURE"]["TITLE"]) ? $arItem["PREVIEW_PICTURE"]["TITLE"] : $arItem["NAME"]); ?>" />
												<? if (strlen($arItem["DETAIL_PAGE_URL"]) > 0) : ?></a><? endif; ?>
										<? } elseif (strlen($arItem["DETAIL_PICTURE"]["SRC"]) > 0) { ?>
											<? if (strlen($arItem["DETAIL_PAGE_URL"]) > 0) : ?><a href="<?= $arItem["DETAIL_PAGE_URL"] ?>" class="thumb flexbox"><? endif; ?>
												<img src="<?= $arItem["DETAIL_PICTURE"]["SRC"] ?>" alt="<?= (is_array($arItem["DETAIL_PICTURE"]["ALT"]) ? $arItem["DETAIL_PICTURE"]["ALT"] : $arItem["NAME"]); ?>" title="<?= (is_array($arItem["DETAIL_PICTURE"]["TITLE"]) ? $arItem["DETAIL_PICTURE"]["TITLE"] : $arItem["NAME"]); ?>" />
												<? if (strlen($arItem["DETAIL_PAGE_URL"]) > 0) : ?></a><? endif; ?>
										<? } else { ?>
											<? if (strlen($arItem["DETAIL_PAGE_URL"]) > 0) : ?><a href="<?= $arItem["DETAIL_PAGE_URL"] ?>" class="thumb flexbox"><? endif; ?>
												<img src="<?= SITE_TEMPLATE_PATH ?>/images/svg/noimage_product.svg" alt="<?= $arItem["NAME"] ?>" title="<?= $arItem["NAME"] ?>" width="64" height="64" />
												<? if (strlen($arItem["DETAIL_PAGE_URL"]) > 0) : ?></a><? endif; ?>
										<? } ?>
									</div>
								</div>
								<div class="line-block__item flex-1 line-block line-block--gap line-block--gap-0 line-block--align-flex-start">
									<div class="dropdown-product__item-info flex-1 line-block__item">
										<div class="dropdown-product__item-prices line-block line-block--gap line-block--gap-8 line-block--flex-wrap line-block--row-gap line-block--row-gap-0">
											<div class="line-block__item">
												<?
												(new TSolution\Product\Prices(
													[
														'CATALOG_MEASURE' => '',
													],
													[
														'SHOW_DISCOUNT_PERCENT' => 'N',
														'SHOW_DISCOUNT_DIFF' => 'N',
														'SHOW_OLD_PRICE' => 'Y',
														'CONVERT_CURRENCY' => 'N'
													],
													[
														'SHOW_SCHEMA' => false,
														'PRICES' => [
															'VALUE' => $arItem['FULL_PRICE'],
															'PRINT_VALUE' => $arItem['FULL_PRICE_FORMATED'],
															'DISCOUNT_VALUE' => $arItem['PRICE'],
															'PRINT_DISCOUNT_VALUE' => $arItem['PRICE_FORMATED'],
															'PRICE_CURRENCY' => $arItem['CURRENCY'],
															'DISCOUNT_DIFF_PERCENT' => $arItem["DISCOUNT_PRICE_PERCENT"],
														],
														'PRICEOLD_WEIGHT' => 400,
													]
												))->show();
												?>
											</div>
											<?if($arItem['QUANTITY'] > 1):?>
												<div class="line-block__item">
													<span class="color_dark font_16 fw-500"><?= ' x ' . $arItem['QUANTITY'];// . ' ' . $arItem['MEASURE_TEXT']; ?></span>
												</div>
											<?endif;?>
											
										</div>

										<div class="font_14 dropdown-product__item-title lineclamp-3 mt mt--4">
											<? if (strlen($arItem["DETAIL_PAGE_URL"]) > 0) : ?><a class="dark_link" href="<?= $arItem["DETAIL_PAGE_URL"] ?>"><? endif; ?><?= $arItem["NAME"] ?><? if (strlen($arItem["DETAIL_PAGE_URL"]) > 0) : ?></a><? endif; ?>
										</div>																				
										
										<? $bLinlServices = isset($arItem["LINK_SERVICES"]) && is_array($arItem["LINK_SERVICES"]) && count($arItem["LINK_SERVICES"]) > 0; ?>
										<? if ($bLinlServices) : ?>
											<div class="services_top_hover_wrap mt mt--10">
												<? foreach ($arItem["LINK_SERVICES"] as $arService) : ?>
													<div class="services_top_hover_item">
														<div class="services_top_hover_item_info">
															<div class="services_top_hover_item_info_inner">
																<span class="services_top_hover_item_title secondary-color font_14"><?= $arService["NAME"] ?></span>
															</div>
														</div>
														<div class="services_top_hover_item_price">
															<span class="price color_dark">
																<span class="price__row">
																	<span class="price">
																		<span class="price__new-val font_16">
																			<?= $arService["SUM_FORMATED"] ?>
																		</span>
																	</span>
																	<? if ($showOldPrice && $arService["NEED_SHOW_OLD_SUM"]) : ?>
																		<span class="price__old fw-400">
																			<del class="price__old-val font_12 secondary-color"><?= $arService["SUM_FULL_PRICE_FORMATED"] ?></del>
																		</span>
																	<? endif; ?>

																	<span class="services_top_hover_item_x font_14"> x </span>
																	<span class="services_top_hover_item_quantity font_14"><?= $arService["QUANTITY"] ?></span>
																</span>
															</span>
														</div>
													</div>
												<? endforeach; ?>
											</div>
										<? endif; ?>
									</div>
									<? if ($bDeleteColumn) : ?>
										<div class="line-block__item no-shrinked dropdown-product__item-remove pointer remove fill-dark-light-block " title="<?=GetMessage('T_BUTTON_REMOVE_ITEM')?>">
											<?=TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH."/images/svg/header_icons.svg#remove", "remove wrapper", ['WIDTH' => 18,'HEIGHT' => 18]);?>
										</div>
									<? endif; ?>
								</div>
							</div>
						</div>
					<? endif; ?>
				<? endforeach; ?>
			</div>
		</div>

		<div class="foot dropdown-product-foot mr mr--20 ml ml--20 pt pt--20 pb pb--20 border-top">
			<div class="line-block line-block--gap line-block--gap-24 flexbox--justify-between cart-total pb pb--20">
				<div class="line-block__item cart-total__text font_18 color_dark">
					<?=GetMessage('SALE_TOTAL');?>
				</div>
				<div class="line-block__item cart-total__value">
					<span class="font_20 fw-500 color_dark"><?=$arResult["allSum_FORMATED"]?></span>
					<? if ($bHasServices) : ?>
						<div class="services_include"><span class="font_13 darken"><?= GetMessage("INCLUDE_SERVICES") ?></span></div>
					<? endif; ?>
				</div>
			</div>
			<? if ($arError["ERROR"]) : ?>
				<div class="top_error_block rounded-x flexbox flexbox--row flexbox--justify-between gap gap--16 flexbox--align-start bg_red_opacity p-inline p-inline--20 p-block p-block--16 mb mb--20">
					<span class="top_error_text font_14 color_dark">
						<?= $arError["TEXT"]; ?>
					</span>
					<?/*<img class="top_error_icon" src="<?=SITE_TEMPLATE_PATH.'/images/svg/warning.svg'?>">*/?>
					<?=TSolution::showIconSvg('warning no-shrinked top_error_icon', SITE_TEMPLATE_PATH.'/images/svg/warning.svg');?>
				</div>
			<? endif; ?>
			<div class="buttons">
				<div class="wrap_button ">
					<a href="<?= $arParams["PATH_TO_BASKET"] ?>" class="btn btn-default btn-lg btn-wide"><span><?= GetMessage("GO_TO_BASKET") ?></span></a>
				</div>
			</div>
		</div>
		
	</div>
<? endif; ?>
