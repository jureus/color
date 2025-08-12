<?
use Bitrix\Main\Localization\Loc;

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);

if (empty($arResult['STORES'])) return;

$templateData = [
	'MAP_ITEMS' => $arResult['MAP_ITEMS'] ?: [],
];

$bToggleMapItems = $arParams['VIEW_TYPE'] === 'ABSOLUTE';
$bWide = $arParams['WIDE'] === 'Y';
$bOffset = $arParams['OFFSET'] === 'Y';

$nCountItems = count($arResult['STORES']);

/* maxwidth wrapper classes */
$maxwidthClassList = [];
if (!$bWide || $bOffset) {
	$maxwidthClassList[] = 'maxwidth-theme';

	if ($bWide) {
		$maxwidthClassList[] = 'maxwidth-theme--no-maxwidth';
	}
}
/* */

/* map container classes */
$mapContainerClassList = ['map-container mb overflow-block'];
if ($nCountItems == 1) {
	$mapContainerClassList[] = 'one';
}

if ($bToggleMapItems) {
	$mapContainerClassList[] = 'button-rounded-x';
} else {
	$mapContainerClassList[] = 'outer-rounded-x relative';
}
/* */

/* map inner wrapper classes */
$mapItemsInnerWrapperClassList = ['line-block__item white-bg overflow-block'];
if ($bToggleMapItems) {
	$mapItemsInnerWrapperClassList[] = 'button-rounded-x';
} else {
	$mapItemsInnerWrapperClassList[] = 'bordered outer-rounded-x';
}
/* */

$maxwidthClassList = TSolution\Utils::implodeClasses($maxwidthClassList);
$mapItemsInnerWrapperClassList = TSolution\Utils::implodeClasses($mapItemsInnerWrapperClassList);
?>
<div class="map-list <?=$templateName;?>-template">
	<?=TSolution\Functions::showTitleBlock([
		'PATH' => 'map-list',
		'PARAMS' => $arParams,
	]);?>

	<div class="map-wrapper relative">
		<div class="<?=$maxwidthClassList;?>">
			<?if (!$bToggleMapItems):?>
				<div class="map-list__items-container line-block line-block--gap line-block--align-normal">
			<?endif;?>

				<div class="map-list__items-wrapper<?=$bToggleMapItems ? '' : ' map-list__items-wrapper--aside';?> relative">
					<?if ($bToggleMapItems):?>
						<?$mapContainerClassList[] = 'map-container--toggle _hidden';?>
						<button type="button" class="map-list__items-toggle btn--no-btn-appearance p-block p-block--12 p-inline p-inline--20 button-rounded-x _btn-map-items__toggle-list _open">
							<span class="icon-block line-block line-block--gap line-block--gap-12">
								<span class="icon-block__icon icon-block__icon--no-offset">
									<?=TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/header_icons.svg#burger', 'fill-use-icon-on-card fill-dark-target', ['WIDTH' => 14,'HEIGHT' => 14]);?>
								</span>
								<span class="font_15 fw-500">
									<?=Loc::getMessage('SHOW_LIST_BUTTON_TITLE');?>
								</span>
							</span>
						</button>
					<?endif;?>

					<div class="<?=TSolution\Utils::implodeClasses($mapContainerClassList);?>">
						<div class="map-items height-100<?=$nCountItems == 1 ? ' hidden' : '';?>">
							<div class="line-block line-block--column line-block--gap line-block--gap-0 line-block--align-normal height-100">
								<?if ($bToggleMapItems):?>
									<div class="line-block__item no-shrinked white-bg hide-767">
										<div class="map-container__top pl pl--24 pr pr--8 pb pb--16 pt pt--8">
											<div class="line-block line-block--gap line-block--justify-between">
												<div class="map-container__title switcher-title font_18 fw-500 pt pt--8 link-opacity-color"><?=Loc::getMessage('MAP_CONTAINER_TITLE');?></div>

												<button class="map-container__top-button btn--no-btn-appearance fill-dark-parent-all icon-block__icon icon-block__icon--lg _btn-map-items__toggle-list _close">
													<?=TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/header_icons.svg#close', 'fill-use-icon-on-card fill-dark-target', ['WIDTH' => 14,'HEIGHT' => 14]);?>
												</button>
											</div>
										</div>
									</div>
								<?endif;?>
								
								<div class="map-items__inner-wrapper <?=$mapItemsInnerWrapperClassList;?>">
									<div class="scrollbar height-100">
										<div class="map-items__inner">
											<?foreach ($arResult['MAP_ITEMS'] as $arItem):?>
												<?
												// edit/add/delete buttons for edit mode
												$this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem['IBLOCK_ID'], 'ELEMENT_EDIT'));
												$this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem['IBLOCK_ID'], 'ELEMENT_DELETE'), array('CONFIRM' => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
												?>
												<div class="map-items__item fill-theme-hover p p--20 relative pointer _btn-map-items__show-detail" 
													data-coordinates="<?=$arItem['GPS_N'];?>,<?=$arItem['GPS_S'];?>" 
													data-id="<?=$arItem['ID'];?>" 
													id="<?=$this->GetEditAreaId($arItem['ID']);?>"
												>
													<div class="line-block line-block--gap line-block--gap-24 line-block--align-normal line-block--justify-between">
														<div class="line-block__item">
															<div class="map-items__item-title switcher-title font_15 fw-500 title-text link-opacity-color"><?=$arItem['NAME']?></div>
															
															<?if ($arItem['SCHEDULE']):?>
																<div class="font_13 secondary-color mt mt--8"><?=$arItem['SCHEDULE'];?></div>
															<?endif;?>

															<a href="<?=$arItem['URL'];?>" class="btn btn-secondary-black font_14 mt mt--16"><?=$arParams['MORE_BUTTON_TEXT'] ?? Loc::getMessage('MORE_BUTTON_TEXT_DEFAULT');?></a>
														</div>

														<div class="line-block__item">
															<button class="btn--no-btn-appearance icon-block__icon icon-block__icon--md" title="<?=$arParams['MORE_BUTTON_TEXT'] ?? Loc::getMessage('MORE_BUTTON_TEXT_DEFAULT');?>">
																<?=TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/arrows.svg#right-hollow', 'stroke-use-icon-on-card', ['WIDTH' => 6,'HEIGHT' => 12]);?>
															</button>
														</div>
													</div>
												</div>
											<?endforeach;?>
										</div>
									</div>
								</div>
							</div>
						</div>

						<div class="map-detail-items white-bg height-100" <?=($nCountItems == 1 ? "style='display:block;'" : "")?>>
							<div class="line-block line-block--column line-block--gap line-block--gap-0 line-block--align-normal height-100">
								<div class="map-items__inner-wrapper height-100 <?=$mapItemsInnerWrapperClassList;?>">
									<?foreach ($arResult['MAP_ITEMS'] as $arItem):?>
										<div class="map-detail-items__item map-detail-items__item--hidden height-100" <?=($nCountItems == 1 ? "style='display:block;'" : "")?> 
											data-coordinates="<?=$arItem['GPS_N'];?>,<?=$arItem['GPS_S'];?>" 
											data-id="<?=$arItem['ID'];?>"
										>
											<div class="line-block line-block--gap line-block--gap-0 line-block--column line-block--align-normal height-100">
												<?if ($nCountItems > 1):?>
													<div class="line-block__item no-shrinking mb mb--20">
														<div class="line-block line-block--gap line-block--justify-between">
															<div class="p p--8">
																<button class="btn--no-btn-appearance fill-dark-parent-all map-detail-items__item-button map-detail-items__item-button--back _btn-map-items__show-list m m--8">
																	<?=TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/arrows.svg#left-pointer', 'stroke-use-icon-on-card fill-dark-target', ['WIDTH' => 16,'HEIGHT' => 14]);?>
																</button>
															</div>
															
															<?if ($bToggleMapItems):?>
																<div class="p p--8 hide-767">
																	<button type="button" class="btn--no-btn-appearance fill-dark-parent-all map-detail-items__item-button map-detail-items__item-button--close _btn-map-items__toggle-list _close m m--8">
																		<?=TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/header_icons.svg#close', 'fill-use-icon-on-card fill-dark-target', ['WIDTH' => 14,'HEIGHT' => 14]);?>
																	</button>
																</div>
															<?endif;?>
														</div>
													</div>
												<?endif;?>
												
												<div class="line-block__item height-100">
													<div class="scrollbar height-100 p-inline p-inline--20 pb pb--20 flexbox">
														<div class="map-items__item-title switcher-title font_18 fw-500 title-text">
															<a href="<?=$arItem['URL'];?>" class="no-decoration"><?=$arItem['NAME'];?></a>
														</div>
														
														<?if ($arItem['METRO'] || $arItem['SCHEDULE'] || $arItem['EMAIL'] || $arItem['PHONE']):?>
															<div class="map-items__item-props mt mt--8">
																<?if ($arItem['METRO']):?>
																	<div class="map-detail-items__item-property flex-1 no-shrinked overflow-block">
																		<div class="map-detail-items__item-property-value font_13 secondary-color"><?=Loc::getMessage('T_METRO');?> <?=$arItem['METRO_HTML'];?></div>
																	</div>
																<?endif;?>
																<?if ($arItem['SCHEDULE']):?>
																	<div class="map-detail-items__item-property flex-1 no-shrinked overflow-block mt mt--4">
																		<div class="map-detail-items__item-property-value font_13 secondary-color"><?=$arItem['SCHEDULE'];?></div>
																	</div>
																<?endif;?>
																<?if ($arItem['PHONE']):?>
																	<div class="map-detail-items__item-property flexbox flex-1 no-shrinked overflow-block mt mt--20">
																		<div class="map-detail-items__item-property-title font_13 secondary-color"><?=Loc::getMessage('T_PHONE');?></div>
																		<div class="map-detail-items__item-property-value font_15 title-text">
																			<div class="map-detail-item__item-property-value-container line-block line-block--column line-block--gap line-block--align-flex-start">
																				<?=$arItem['PHONE_HTML'];?>
																			</div>
																		</div>
																	</div>
																<?endif;?>
																<?if ($arItem['EMAIL']):?>
																	<div class="map-detail-items__item-property flexbox flex-1 no-shrinked overflow-block mt mt--16">
																	<div class="map-detail-items__item-property-title font_13 secondary-color"><?=Loc::getMessage('T_EMAIL');?></div>
																		<?if ($arItem['EMAIL_HTML']):?>
																			<div class="map-detail-items__item-property-value font_15 title-text"><?=$arItem['EMAIL_HTML'];?></div>
																		<?else:?>
																			<div class="map-detail-items__item-property-value font_15 title-text"><a class="no-decoration" href="mailto:<?=$arItem['EMAIL'];?>"><?=$arItem['EMAIL'];?></a></div>
																		<?endif;?>
																	</div>
																<?endif;?>
															</div>
														<?endif;?>
														
														<div class="map-detail-items__item-buttons mt mt--auto pt pt--24">
															<a href="<?=$arItem['URL'];?>" class="btn btn-wide btn-secondary-black"><?=Loc::getMessage('DETAIL_LINK_URL');?></a>
														</div>
													</div>
												</div>
											</div>
										</div>
									<?endforeach;?>
								</div>
							</div>
						</div>
					</div>
				</div>