<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Localization\Loc,
	CPremier as Solution,
	Aspro\Premier\Functions\Extensions;

Loc::loadMessages(__FILE__);

Extensions::init(['filter_panel', 'smart_filter']);

if(Solution::isMobileTemplate()){
	$APPLICATION->AddHeadScript(Aspro\Premier\Mobile\General::$solutionPath . '/js/mobile.min.js');
}

$bByStatus = $arParams['BY_STATUS'] === 'Y' && $arResult['BY_STATUS'];
$bByPayed = $arParams['BY_PAYED'] === 'Y';
$bByYear = $arParams['BY_YEAR'] === 'Y' && $arResult['BY_YEAR'];
?>
<?if ($bByStatus || $bByPayed || $bByYear):?>
	<div id="orders-filter--<?=$arResult['RAND']?>" class="personal__block personal__block--orders-filter">
		<div class="filter-panel flexbox flexbox--direction-row flexbox--justify-between">
			<div class="filter-panel__part-left">
				<div class="line-block line-block--8 filter-panel__main-info">
					<div class="line-block__item filter-panel__filter visible-767">
						<div class="dark_link dropdown-select">
							<button type="button" class="btn--no-btn-appearance dropdown-select__title font_14 fill-dark-light bordered rounded-x bx-filter-title filter_title <?=($arResult['ACTIVE_FILTER'] ? ' active-filter' : '')?>">
								<?=TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/catalog/item_icons.svg#filter', 'mr mr--12', ['WIDTH' => 13, 'HEIGHT' => 12]);?>
								<span class="dropdown-select__title-text"><?=Loc::getMessage('SPOF_T_FILTER_TITLE')?></span>
							</button>
						</div>
					</div>

					<?if ($bByStatus):?>
						<div class="line-block__item hide-767">
							<div class="dropdown-select dropdown-select--with-dropdown" data-name="by_status">
								<div class="dropdown-select__title font_14 fill-dark-light bordered rounded-x">
									<?foreach ($arResult['BY_STATUS'] as $arStatus):?>
										<?if ($arStatus['SELECTED']):?>
											<span><?=htmlspecialcharsbx($arStatus['NAME'])?></span>
											<?break;?>
										<?endif;?>
									<?endforeach;?>
									<?=Solution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/arrows.svg#down', 'dropdown-select__icon-down', ['WIDTH' => 5, 'HEIGHT' => 3]);?>
								</div>

								<div class="dropdown-select__list dropdown-menu-wrapper dropdown-menu-wrapper--woffset" role="menu">
									<div class="dropdown-menu-inner outer-rounded-x">
										<?foreach ($arResult['BY_STATUS'] as $arStatus):?>
											<div class="dropdown-select__list-item font_15">
												<?if ($arStatus['SELECTED']):?>
													<span class="dropdown-menu-item color_222 dropdown-menu-item--current" data-url="<?=$arStatus['URL']?>">
														<span><?=htmlspecialcharsbx($arStatus['NAME'])?></span>
														<?=TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/form_icons.svg#checkmark', 'stroke-dark-light dropdown-menu-item__check-svg', ['WIDTH' => 12, 'HEIGHT' => 9]);?>
													</span>
												<?else:?>
													<a href="<?=$arStatus['URL']?>" class="dropdown-menu-item dark_link" rel="nofollow prefetch">
														<span><?=htmlspecialcharsbx($arStatus['NAME'])?></span>
														<?=TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/form_icons.svg#checkmark', 'stroke-dark-light dropdown-menu-item__check-svg', ['WIDTH' => 12, 'HEIGHT' => 9]);?>
													</a>
												<?endif;?>
											</div>
										<?endforeach;?>
									</div>
								</div>
							</div>
						</div>
					<?endif;?>

					<?if ($bByPayed):?>
						<div class="line-block__item hide-767">
							<div class="dropdown-select dropdown-select--with-dropdown" data-name="by_payed">
								<div class="dropdown-select__title font_14 fill-dark-light bordered rounded-x">
									<?foreach ($arResult['BY_PAYED'] as $arStatus):?>
										<?if ($arStatus['SELECTED']):?>
											<span><?=htmlspecialcharsbx($arStatus['NAME'])?></span>
											<?break;?>
										<?endif;?>
									<?endforeach;?>
									<?=Solution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/arrows.svg#down', 'dropdown-select__icon-down', ['WIDTH' => 5, 'HEIGHT' => 3]);?>
								</div>

								<div class="dropdown-select__list dropdown-menu-wrapper dropdown-menu-wrapper--woffset" role="menu">
									<div class="dropdown-menu-inner outer-rounded-x">
										<?foreach ($arResult['BY_PAYED'] as $arStatus):?>
											<div class="dropdown-select__list-item font_15">
												<?if ($arStatus['SELECTED']):?>
													<span class="dropdown-menu-item color_222 dropdown-menu-item--current" data-url="<?=$arStatus['URL']?>">
														<span><?=htmlspecialcharsbx($arStatus['NAME'])?></span>
														<?=TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/form_icons.svg#checkmark', 'stroke-dark-light dropdown-menu-item__check-svg', ['WIDTH' => 12, 'HEIGHT' => 9]);?>
													</span>
												<?else:?>
													<a href="<?=$arStatus['URL']?>" class="dropdown-menu-item dark_link" rel="nofollow prefetch">
														<span><?=htmlspecialcharsbx($arStatus['NAME'])?></span>
														<?=TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/form_icons.svg#checkmark', 'stroke-dark-light dropdown-menu-item__check-svg', ['WIDTH' => 12, 'HEIGHT' => 9]);?>
													</a>
												<?endif;?>
											</div>
										<?endforeach;?>
									</div>
								</div>
							</div>
						</div>
					<?endif;?>

					<?if ($bByYear):?>
						<div class="line-block__item hide-767">
							<div class="dropdown-select dropdown-select--with-dropdown" data-name="by_year">
								<div class="dropdown-select__title font_14 fill-dark-light bordered rounded-x">
									<?foreach ($arResult['BY_YEAR'] as $arStatus):?>
										<?if ($arStatus['SELECTED']):?>
											<span><?=htmlspecialcharsbx($arStatus['NAME'])?></span>
											<?break;?>
										<?endif;?>
									<?endforeach;?>
									<?=Solution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/arrows.svg#down', 'dropdown-select__icon-down', ['WIDTH' => 5, 'HEIGHT' => 3]);?>
								</div>

								<div class="dropdown-select__list dropdown-menu-wrapper dropdown-menu-wrapper--woffset" role="menu">
									<div class="dropdown-menu-inner outer-rounded-x">
										<?foreach ($arResult['BY_YEAR'] as $arStatus):?>
											<div class="dropdown-select__list-item font_15">
												<?if ($arStatus['SELECTED']):?>
													<span class="dropdown-menu-item color_222 dropdown-menu-item--current" data-url="<?=$arStatus['URL']?>">
														<span><?=htmlspecialcharsbx($arStatus['NAME'])?></span>
														<?=TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/form_icons.svg#checkmark', 'stroke-dark-light dropdown-menu-item__check-svg', ['WIDTH' => 12, 'HEIGHT' => 9]);?>
													</span>
												<?else:?>
													<a href="<?=$arStatus['URL']?>" class="dropdown-menu-item dark_link" rel="nofollow prefetch">
														<span><?=htmlspecialcharsbx($arStatus['NAME'])?></span>
														<?=TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/form_icons.svg#checkmark', 'stroke-dark-light dropdown-menu-item__check-svg', ['WIDTH' => 12, 'HEIGHT' => 9]);?>
													</a>
												<?endif;?>
											</div>
										<?endforeach;?>
									</div>
								</div>
							</div>
						</div>
					<?endif;?>
				</div>

				
				<div class="filter-compact-block swipeignore filter-compact-block--orders">
					<div class="bx_filter bx_filter_vertical compact swipeignore ">
						<div class="bx_filter_section clearfix">
							<form name="orders_filter_form" action="<?=$arResult['LIST_URL']?>" method="get" class="smartfilter">
								<div class="bx_filter_parameters_box title color_222 font_18 fw-500 visible-767">
									<div class="bx_filter_parameters_box_title filter_title<?=($arResult['ACTIVE_FILTER'] ? ' active-filter' : '')?>">
										<?//=Solution::showIconSvg("catalog fill-dark-light", SITE_TEMPLATE_PATH.'/images/svg/catalog/filter.svg', '', '', true, false);?>
										<span><?=Loc::getMessage('SPOF_T_FILTER_TITLE')?></span>
										<?=TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/header_icons.svg#close-14-14', 'svg-close close-icons fill-grey-hover', ['WIDTH' => 14, 'HEIGHT' => 14]);?>
									</div>
								</div>

								<div class="bx_filter_parameters compact__parameters line-block line-block--gap line-block--gap-8 line-block--flex-wrap mobile-scroll scrollbar">
									<?if ($bByStatus):?>
										<div class="bx_filter_parameters_box prop_type_S dropdown-select dropdown-select--with-dropdown">
											<div class="bx_filter_parameters_box_title title font_14 dropdown-select__title bordered rounded-x">
												<span class="text"><?=Loc::getMessage('SPOF_T_STATUS_TITLE')?></span>
												<?=\TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH . '/images/svg/arrows.svg#right-big', 'stroke-dark-light dropdown-select__arrow-right ml ml--4', ['WIDTH' => 16,'HEIGHT' => 16]);?>
												<?=\TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH . '/images/svg/arrows.svg#down-big', 'stroke-dark-light dropdown-select__arrow-down ml ml--4', ['WIDTH' => 16,'HEIGHT' => 16]);?>
											</div>

											<div class="bx_filter_block dropdown-select__list dropdown-menu-wrapper">
												<div class="dropdown-menu-inner outer-rounded-x filter_values">
													<div class="bx_filter_parameters_box_container ">
														<div class="scrolled scrollbar">
															<?foreach ($arResult['BY_STATUS'] as $arStatus):?>
																<div class="form-radiobox">
																	<input type="radio" value="<?=$arStatus['URL']?>" name="by_status" id="by_status_<?=$arStatus['ID']?>" class="form-radiobox__input"<?=($arStatus['SELECTED'] ? ' checked' : '')?>>
																	<label class="bx_filter_param_label form-radiobox__label color-theme-hover" for="by_status_<?=$arStatus['ID']?>">
																		<span class="bx_filter_input_checkbox"><span><?=htmlspecialcharsbx($arStatus['NAME'])?></span></span>
																		<span class="form-radiobox__box"></span>
																	</label>
																</div>
															<?endforeach;?>
														</div>
													</div>
												</div>
											</div>
										</div>
									<?endif;?>

									<?if ($bByPayed):?>
										<div class="bx_filter_parameters_box prop_type_S dropdown-select dropdown-select--with-dropdown">
											<div class="bx_filter_parameters_box_title title font_14 dropdown-select__title bordered rounded-x">
												<span class="text"><?=Loc::getMessage('SPOF_T_PAY_STATUS_TITLE')?></span>
												<?=\TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH . '/images/svg/arrows.svg#right-big', 'stroke-dark-light dropdown-select__arrow-right ml ml--4 visible-767', ['WIDTH' => 16,'HEIGHT' => 16]);?>
												<?=\TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH . '/images/svg/arrows.svg#down-big', 'stroke-dark-light dropdown-select__arrow-down ml ml--4 visible-767', ['WIDTH' => 16,'HEIGHT' => 16]);?>
											</div>

											<div class="bx_filter_block dropdown-select__list dropdown-menu-wrapper">
												<div class="dropdown-menu-inner outer-rounded-x filter_values">
													<div class="bx_filter_parameters_box_container ">
														<div class="scrolled scrollbar">
															<?foreach ($arResult['BY_PAYED'] as $arStatus):?>
																<div class="form-radiobox">
																	<input type="radio" value="<?=$arStatus['URL']?>" name="by_payed" id="by_payed_<?=$arStatus['ID']?>" class="form-radiobox__input"<?=($arStatus['SELECTED'] ? ' checked' : '')?>>
																	<label class="bx_filter_param_label form-radiobox__label color-theme-hover" for="by_payed_<?=$arStatus['ID']?>">
																		<span class="bx_filter_input_checkbox"><span><?=htmlspecialcharsbx($arStatus['NAME'])?></span></span>
																		<span class="form-radiobox__box"></span>
																	</label>
																</div>
															<?endforeach;?>
														</div>
													</div>
												</div>
											</div>
										</div>
									<?endif;?>

									<?if ($bByYear):?>
										<div class="bx_filter_parameters_box prop_type_S dropdown-select dropdown-select--with-dropdown">
											<div class="bx_filter_parameters_box_title title font_14 dropdown-select__title bordered rounded-x">
												<span class="text"><?=Loc::getMessage('SPOF_T_YEAR_TITLE')?></span>
												<?=\TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH . '/images/svg/arrows.svg#right-big', 'stroke-dark-light dropdown-select__arrow-right ml ml--4 visible-767', ['WIDTH' => 16,'HEIGHT' => 16]);?>
												<?=\TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH . '/images/svg/arrows.svg#down-big', 'stroke-dark-light dropdown-select__arrow-down ml ml--4 visible-767', ['WIDTH' => 16,'HEIGHT' => 16]);?>
											</div>

											<div class="bx_filter_block dropdown-select__list dropdown-menu-wrapper">
												<div class="dropdown-menu-inner outer-rounded-x filter_values">
													<div class="bx_filter_parameters_box_container ">
														<div class="scrolled scrollbar">
															<?foreach ($arResult['BY_YEAR'] as $arStatus):?>
																<div class="form-radiobox">
																	<input type="radio" value="<?=$arStatus['URL']?>" name="by_year" id="by_year_<?=$arStatus['ID']?>" class="form-radiobox__input"<?=($arStatus['SELECTED'] ? ' checked' : '')?>>
																	<label class="bx_filter_param_label form-radiobox__label color-theme-hover" for="by_year_<?=$arStatus['ID']?>">
																		<span class="bx_filter_input_checkbox"><span><?=htmlspecialcharsbx($arStatus['NAME'])?></span></span>
																		<span class="form-radiobox__box"></span>
																	</label>
																</div>
															<?endforeach;?>
														</div>
													</div>
												</div>
											</div>
										</div>
									<?endif;?>
								</div>
							
								<div class="bx_filter_button_box active hidden">
									<div class="bx_filter_block">
										<div class="bx_filter_parameters_box_container flexbox flexbox--direction-row">
											<input class="bx_filter_search_button btn btn-default" type="submit" name="set_filter" value="<?=Loc::getMessage('SPOF_T_APPLY_FILTER_BUTTON')?>">
											<button class="bx_filter_search_reset btn btn-transparent-bg btn-default" type="reset" name="del_filter"<?=($arResult['ACTIVE_FILTER'] ? '' : ' style="display:none;"')?>><?=Loc::getMessage('SPOF_T_CLEAR_FILTER_BUTTON')?></button>
										</div>
									</div>
								</div>
							</form>
							<div style="clear: both;"></div>
						</div>
					</div>
				</div>
			</div>
		</div>

		<script>
		BX.ready(function(){
			new JOrdersFilter(
				'#orders-filter--<?=$arResult['RAND']?>',
				<?=CUtil::PhpToJSObject([
					'ordersContainer' => '.personal__block--orders',
				], false, true)?>
			);
		});
		</script>
	</div>
	
<?endif;?>