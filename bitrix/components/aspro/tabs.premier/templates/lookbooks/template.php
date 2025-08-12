<?
use Bitrix\Main\Component\ParameterSigner;
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
/** @var CBitrixComponentTemplate $this */
/** @var array $arParams */
/** @var array $arResult */
/** @global CDatabase $DB */

use \Bitrix\Main\Loader;

$this->setFrameMode(true);

$context = \Bitrix\Main\Context::getCurrent();
$request = $context->getRequest();
$sBufferKey = $arParams['COMPONENT_TEMPLATE']."_".$arParams['COMPONENT_CALL_INDEX'];
$bAjax = TSolution::checkAjaxRequest() && $request['AJAX_REQUEST'] === 'Y';
$signer = new ParameterSigner();

if (
	$arResult["TABS"] &&
	(
		!$bAjax ||
		(
			$bAjax &&
			(
				$request['TABS_REQUEST'] === 'Y' ||
				TSolution::checkRequestBlock($arResult['BLOCK_CODE'])
			)
		)
	)
):?>
	<?
	$arParams['SET_TITLE'] = 'N';
	$arParams['SET_BROWSER_TITLE'] = 'N';

	$arTmp = reset($arResult["TABS"]);
	$arParams["FILTER_HIT_PROP"] = $arTmp["CODE"];
	$arParams["SHOW_FAVORITE"] = TSolution::GetFrontParametrValue('SHOW_FAVORITE');
	$arParams["SHOW_DISCOUNT_TIME"] = TSolution::GetFrontParametrValue('SHOW_DISCOUNT_TIME');
	$arParams["SHOW_DISCOUNT_PERCENT"] = TSolution::GetFrontParametrValue('SHOW_DISCOUNT_PERCENT');
	$arParams["SHOW_OLD_PRICE"] = TSolution::GetFrontParametrValue('SHOW_OLD_PRICE');
	$arParams["HIDE_NOT_AVAILABLE"] = TSolution::GetFrontParametrValue('HIDE_NOT_AVAILABLE');
	$arParams["HIDE_NOT_AVAILABLE_OFFERS"] = TSolution::GetFrontParametrValue('HIDE_NOT_AVAILABLE_OFFERS');
	$arParams["SHOW_RATING"] = Loader::includeModule('blog') ? TSolution::GetFrontParametrValue('SHOW_RATING') : false;
	$arParams["CONVERT_CURRENCY"] = TSolution::GetFrontParametrValue('CONVERT_CURRENCY');
	$arParams["CURRENCY_ID"] = TSolution::GetFrontParametrValue('CURRENCY_ID');
	$arParams["PRICE_VAT_INCLUDE"] = TSolution::GetFrontParametrValue('PRICE_VAT_INCLUDE');
	$arParams["OFFERS_LIMIT"] = TSolution::GetFrontParametrValue('CATALOG_SKU_LIMIT');
	$arParams["NEWS_COUNT"] = $arParams["PAGE_ELEMENT_COUNT"];
	$arParams["IS_AJAX"] = $arParams['AJAX_REQUEST'] === 'Y';
	$arParams["SORT_BY1"] = $arParams['ELEMENT_SORT_FIELD']	;
	$arParams["SORT_BY2"] = $arParams['ELEMENT_SORT_FIELD2'];
	$arParams["SORT_ORDER1"] = $arParams['ELEMENT_SORT_ORDER'];
	$arParams["SORT_ORDER2"] = $arParams['ELEMENT_SORT_ORDER2'];
	?>
	<div class="element-list <?=$blockClasses?> <?=$templateName?>-template" data-block_key="<?=$sBufferKey?>">
		<?$navHtml = '';?>
		<?if (count($arResult["TABS"]) > 1):?>
			<?ob_start();?>
				<div class="nav-tabs-wrapper tabs">
					<div class="nav-tabs font_14 flexbox flexbox--direction-row gap gap--8 relative <?=($arParams["IS_MOBILE_TEMPLATE"] ? 'mobile-scrolled mobile-offset' : '');?>" data-template="<?=$arParams['TYPE_TEMPLATE']?>" >
						<?$iteratorTabs = 0;?>
						<?foreach ($arResult["TABS"] as $key => $arItem):?>
							<button class="nav-tabs__item no-shrinked btn--no-btn-appearance bg-theme-active color-theme-hover-no-active <?=(!$iteratorTabs ? 'active clicked' : '');?>" data-code="<?=$key;?>"><?=$arItem['TITLE']?></button>
							<?++$iteratorTabs;?>
						<?endforeach;?>
					</div>
				</div>
			<?$navHtml = ob_get_clean();?>
		<?endif;?>
		
		<?=TSolution\Functions::showTitleBlock([
			'PATH' => 'lookbooks-list',
			'PARAMS' => $arParams,
			'BOTTOM_BLOCK' => $navHtml
		]);?>

		<?if($arParams['NARROW']):?>
			<div class="maxwidth-theme">
		<?elseif($arParams['ITEMS_OFFSET']):?>
			<div class="maxwidth-theme maxwidth-theme--no-maxwidth">
		<?endif;?>
				<div class="line-block line-block--align-flex-stretch line-block--block">
					<div class="wrapper_tabs line-block__item flex-1">
						<span class="js-request-data request-data" data-value=""<?=($arResult['BLOCK_FILE'] ? ' data-action="'.$arResult['BLOCK_FILE'].'"' : '')?>></span>
						<div class="js-tabs-ajax">
							<?$iteratorTabs = 0;?>
							<?foreach ($arResult["TABS"] as $key => $arItem):?>
								<?
								$signedFilter = $arItem['FILTER'] ? $signer->signParameters($this->__component->getName(), $arItem['FILTER']) : '';
								?>
								<div class="tab-content-block <?=(!$iteratorTabs ? 'active ' : '');?>" data-code="<?=$key?>" data-filter="<?=$signedFilter;?>">
								<?if ($iteratorTabs):?>
									<?
									$skeletonFilePath = __DIR__."/skeletons/".$arParams['TYPE_TEMPLATE'].".php";
									if(file_exists($skeletonFilePath)){
										include $skeletonFilePath;
									}									
									?>
								<?endif;?>
									<?
										if ($bAjax) {
											$GLOBALS['APPLICATION']->RestartBuffer();
										}

										if (!$iteratorTabs) {
											if (!$bAjax && $arItem["FILTER"]) {
												// save original global filter & replace by tab filter
												$oldGlobalFilter = $GLOBALS[$arParams["FILTER_NAME"]];
												$GLOBALS[$arParams["FILTER_NAME"]] = $arItem["FILTER"];
											}

											include __DIR__."/page_blocks/".$arParams['TYPE_TEMPLATE'].".php";

											if (!$bAjax && $arItem["FILTER"]) {
												// restore original global filter
												$GLOBALS[$arParams["FILTER_NAME"]] = $oldGlobalFilter;
											}
										}

										if ($bAjax) {
											die();
										}
									?>
								</div>
								<?++$iteratorTabs;?>
							<?endforeach;?>
						</div>
					</div>
				</div>
		<?if($arParams['NARROW'] || $arParams['ITEMS_OFFSET']):?>
		</div>
		<?endif;?>
	</div>
	<script>try{window.tabsInitOnReady('<?=$sBufferKey?>');}catch(e){console.log(e);}</script>
<?endif;?>