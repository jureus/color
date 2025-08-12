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

$arParams['CURRENT_BASE_PAGE'] = TSolution\CacheableUrl::get();
$arParams['PAGER_BASE_LINK'] = TSolution\CacheableUrl::get();
$arParams['PAGER_BASE_LINK_ENABLE'] = "Y";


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
	$arTmp = reset($arResult["TABS"]);
	$arParams["FILTER_HIT_PROP"] = $arTmp["CODE"];?>
	<div class="element-list <?=$blockClasses?> <?=$templateName?>-template" data-block_key="<?=$sBufferKey?>">
		<?$navHtml = '';?>
		<?if (count($arResult["TABS"]) > 1):?>
			<?ob_start();?>
				<div class="nav-tabs-wrapper tabs swipeignore">
					<div class="nav-tabs font_14 flexbox flexbox--direction-row gap gap--8 relative <?=($arParams["IS_MOBILE_TEMPLATE"] ? 'mobile-scrolled mobile-offset' : '');?>" data-template="<?=$arParams['TYPE_TEMPLATE']?>" >
						<?$i = 0;?>
						<?foreach ($arResult["TABS"] as $key => $arItem):?>
							<button class="nav-tabs__item no-shrinked btn--no-btn-appearance bg-theme-active color-theme-hover-no-active <?=(!$i ? 'active clicked' : '');?>" data-code="<?=$key;?>"><?=$arItem['TITLE']?></button>
							<?++$i;?>
						<?endforeach;?>
					</div>
				</div>
			<?$navHtml = ob_get_clean();?>
		<?endif;?>

		<?TSolution\Functions::showTitleBlock([
			'PATH' => $arParams['PREVIEW_TEXT_INCLUDE_NAME'] ?: $arParams['TYPE_TEMPLATE'],
			'PARAMS' => $arParams,
			'BOTTOM_BLOCK' => $navHtml
		]);?>

		<?if($arParams['NARROW']):?>
			<div class="maxwidth-theme">
		<?elseif($arParams['ITEMS_OFFSET']):?>
			<div class="maxwidth-theme maxwidth-theme--no-maxwidth">
		<?endif;?>
				<div class="line-block line-block--align-flex-stretch line-block--block">
					<div class="wrapper_tabs line-block__item flex-1 width-100">
						<span class="js-request-data request-data" data-value=""<?=($arResult['BLOCK_FILE'] ? ' data-action="'.$arResult['BLOCK_FILE'].'"' : '')?>></span>
						<div class="js-tabs-ajax">
							<?$i = 0;?>
							<?foreach ($arResult["TABS"] as $key => $arItem):?>
								<?
								$signedFilter = $arItem['FILTER'] ? $signer->signParameters($this->__component->getName(), $arItem['FILTER']) : '';
								?>
								<div class="tab-content-block <?=(!$i ? 'active ' : 'loading-state');?>" data-code="<?=$key?>" data-filter="<?=$signedFilter;?>">
									<?
										if ($bAjax) {
											$GLOBALS['APPLICATION']->RestartBuffer();
										}

										if (!$i) {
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
								<?++$i;?>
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
