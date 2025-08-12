<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);

use Bitrix\Main\Localization\Loc,
	TSolution\SearchQuery;
?>
<?if ($arResult['ITEMS']):?>
	<?if (!function_exists('showAsproLandingItems')):?>
		<?
		function showAsproLandingItems($arParams = [
			'ITEMS' => [],
			'COUNT' => 10,
			'PARAMS' => []
		]) {
			ob_start();?>
				<?$i = 0;?>
				<?$catalogDir = preg_replace('/[\?].*/', '', $arParams['ITEMS'][0]['DETAIL_PAGE_URL']);?>
				<!-- noindex -->
				<div class="landings-list__info landings-list__info--mobiled">
					<?
					$textExpand = Loc::getMessage("SHOW_STEP_ALL");
					$textHide = Loc::getMessage("HIDE");
					$opened = "N";
					$classOpened = "";
					$arParams["COUNT"] = (int)$arParams["COUNT"];
					$count = count($arParams['ITEMS']);

					$bWithHidden = false;

					foreach ($arParams['ITEMS'] as $key => $arItem) {
						++$i;
						$bHidden = ($i > $arParams["COUNT"] && $arParams["COUNT"]);

						if ($bHidden) {
							$bWithHidden = true;
						}

						$url = SearchQuery::getLandingUrl(
							$catalogDir,
							$arItem['PROPERTIES']['URL_CONDITION']['VALUE'],
							$arItem['PROPERTIES']['REDIRECT_URL']['VALUE'],
							$arItem['PROPERTIES']['QUERY']['VALUE']
						);

						if ($url) {
							$arFilterQuery = TSolution\Functions::checkActiveFilterPage($arParams['PARAMS']["SEF_CATALOG_URL"], $url);
							$bActiveFilter = ($arFilterQuery && !in_array('clear', $arFilterQuery));
							$curDir = $GLOBALS['APPLICATION']->GetCurDir();
							$curDirDec = urldecode(str_replace(' ', '+', $curDir));
							$urlDec= urldecode($url);
							$urlDecCP = iconv("utf-8","windows-1251", $urlDec);
							$bCurrentUrl = ($curDirDec == $urlDec) || ($curDir == $urlDec) || ($curDir == $urlDecCP);

							if ($bCurrentUrl) {
								if($bActiveFilter){
									$arParams['ITEMS'][$key]['ACTIVE'] = 'Y';
									$arParams['ITEMS'][$key]['ACTIVE_URL'] = $bCurrentUrl ? 'Y' : 'N';
								}
							}
						}
					}
					?>
					<?$i = 0;?>
					<div class="landings-list__info-wrapper <?=($bWithHidden ? 'last' : '');?> mobile-scrolled mobile-scrolled--items-auto mobile-offset">
						<div class="line-block line-block--gap line-block--gap-8 line-block--flex-wrap">
							<?foreach ($arParams['ITEMS'] as $arItem):?>
								<?
								++$i;
								$bHidden = ($i > $arParams["COUNT"] && $arParams["COUNT"]);

								$url = SearchQuery::getLandingUrl(
									$catalogDir,
									$arItem['PROPERTIES']['URL_CONDITION']['VALUE'],
									$arItem['PROPERTIES']['REDIRECT_URL']['VALUE'],
									$arItem['PROPERTIES']['QUERY']['VALUE']
								);

								$class = '';
								if ($bHidden) {
									if ($arItem['ACTIVE_URL'] != 'Y') {
										$class .= 'hidden js-hidden';
									} else {
										if ($i > $arParams['COUNT'] && $count == $i) {
											$bHidden = false;
										}
									}
								}
								if ($arItem['ACTIVE_URL'] == 'Y') {
									$class = 'active';
								}
								$wrapperClass = 'landings-list__name ';
								$innerClass = 'chip chip--toggle bg-theme-active color-theme-hover-no-active chip--max-width';
								$itemClass = 'chip__label';
								?>
								<div class="line-block__item landings-list__item <?=$class;?>">
									<div class="font_14 <?=$wrapperClass;?>">
										<?if (strlen($url)):?>
											<?if ($arItem['ACTIVE_URL'] == 'Y'):?>
												<span class="<?=$innerClass;?> landings-list__item--active bg-theme-active active <?=($bActiveFilter ? 'landings-list__item--reset' : '');?>" title="<?=Loc::getMessage('RESET_LANDING');?>">
													<span class="<?=$itemClass;?>">
														<span><?=$arItem['NAME']?></span>
													</span>
													<?if($arItem['ACTIVE']):?>
														<span class="landings-list__clear-filter chip__icon" title="<?=Loc::getMessage('RESET_LANDING');?>">
															<?=TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/catalog/item_icons.svg#close-12-12', 'delete_filter fill-use-button-color', ['WIDTH' => 12, 'HEIGHT' => 12]);?>
														</span>
													<?endif;?>
												</span>
											<?else:?>
												<a class="<?=$innerClass;?>" href="<?=$url?>"><span class="<?=$itemClass;?>"><?=$arItem['NAME']?></span></a>
											<?endif;?>
										<?else:?>
											<span class="<?=$innerClass;?>"><span class="<?=$itemClass;?>"><?=$arItem['NAME']?></span></span>
										<?endif?>
									</div>
								</div>
							<?endforeach;?>

							<?if ($bHidden):?>
								<div class="line-block__item landings-list__item font_14">
									<button type="button" class="landings-list__name landings-list__item--js-more colored chip chip--transparent bordered <?=$classOpened;?>" data-opened="<?=$opened;?>" data-visible="<?=$arParams['COUNT'];?>">
										<span class="chip__label" data-opened="<?=$opened;?>" data-text="<?=$textHide;?>"><?=$textExpand;?></span>
									</button>
								</div>
							<?endif;?>
						</div>
					</div>
				</div>
				<!-- /noindex -->
			<?$html = ob_get_clean();
			return $html;
		}
		?>
	<?endif;?>

	<div class="seo_block landings-list <?=$templateName?>?> mt mt--32">
		<?if ($arParams["TITLE_BLOCK"]):?>
			<h3 class="search-title landings-list__title"><?=htmlspecialcharsbx($arParams["TITLE_BLOCK"])?></h3>
		<?endif;?>

		<?=showAsproLandingItems([
			'ITEMS' => $arResult['ITEMS'],
			'COUNT' => $arParams['SHOW_COUNT'],
			'PARAMS' => $arParams,
		])?>
	</div>
<?endif;?>