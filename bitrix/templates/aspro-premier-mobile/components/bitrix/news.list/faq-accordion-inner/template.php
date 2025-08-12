<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);

use \Bitrix\Main\Localization\Loc;

$bHasNav = (strpos($arResult["NAV_STRING"], 'more_text_ajax') !== false);
?>
<?// intro text?>
<?ob_start();?>
<?$APPLICATION->IncludeComponent(
	"bitrix:main.include",
	"",
	Array(
		"AREA_FILE_SHOW" => "page",
		"AREA_FILE_SUFFIX" => "inc",
		"EDIT_TEMPLATE" => ""
	)
);?>
<?$html = ob_get_clean();?>
<?if (trim($html)):?>
	<div class="text_before_items mb mb--40">
		<?=$html;?>
	</div>
<?endif;?>

<?
if (empty($arResult['SECTIONS'])) return;

$gridClasses = ['grid-list grid-list--items'];
if ($arParams['ITEMS_OFFSET'] == 'Y') {
	$gridClasses[] = 'grid-list--gap-32';
} else {
	$gridClasses[] = 'gap';
}

$gridClasses = TSolution\Utils::implodeClasses($gridClasses);
?>
<div class="tabs arrow_scroll swipeignore">
	<ul class="nav nav-tabs mobile-scrolled mobile-offset">
		<?$i = 0;?>
		<?foreach ($arResult['SECTIONS'] as $arSection):?>
			<li class="nav__item <?=$i == 0 ? 'active' : '';?>">
				<a href="#faq-section-<?=$arSection['ID'];?>" data-toggle="tab"><?=$arSection['NAME'];?></a>
			</li>
			<?$i++;?>
		<?endforeach;?>
	</ul>
</div>

<div class="tab-content">
	<?$i = 0;?>
	<?foreach ($arResult['SECTIONS'] as $arSection):?>
		<div class="tab-pane <?=$i == 0 ? 'active' : '';?>" id="faq-section-<?=$arSection['ID'];?>">
			<div class="faq-accordion__list accordion-type-1 <?=$gridClasses;?>">
				<?if ($arParams['IS_AJAX']) $APPLICATION->RestartBuffer();?>

				<?foreach ($arSection['ITEMS'] as $i => $arItem):?>
					<?
					$this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem['IBLOCK_ID'], 'ELEMENT_EDIT'));
					$this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem['IBLOCK_ID'], 'ELEMENT_DELETE'), ['CONFIRM' => Loc::getMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')]);
					$areaElementId = $this->GetEditAreaId($arItem['ID']);
					$hasAnswerText = isset($arItem['FIELDS']['PREVIEW_TEXT']) && $arItem['FIELDS']['PREVIEW_TEXT'];
					?>
					<div class="grid-list__item item-accordion-wrapper <?=$hasAnswerText ? 'shadow-hovered shadow-no-border-hovered' : '';?>  faq-accordion__wrapper">
						<div id="<?=$areaElementId;?>" class="faq-accordion__item">
							<a class="accordion-head width-100 accordion-close collapsed accordion-close" <?=$hasAnswerText ? 'data-toggle="collapse"' : '';?>
									data-parent="#accordion-<?=$areaElementId;?>"
									href="#accordion-<?=$areaElementId;?>">
								<div class="accordion-head-inner line-block line-block--justify-between line-block--gap line-block--gap-24 line-block--flex-wrap">
									<div class="line-block line-block--column line-block--align-flex-start line-block--gap line-block--gap-12 line-block--shrink text-align-left">
										<span class="switcher-title fw-500 font_18"><?=$arItem['NAME'];?></span>
									</div>
								</div>

								<?if ($hasAnswerText):?>
									<?=TSolution::showIconSvg('right-arrow wrapper', SITE_TEMPLATE_PATH.'/images/svg/Plus_lg.svg');?>
								<?endif;?>
							</a>
							<div id="accordion-<?=$areaElementId;?>" class="panel-collapse collapse">
								<div class="accordion-body">
									<div class="faq-accordion__preview-text  accordion-preview">
										<?if ($hasAnswerText):?>
											<div class="faq-accordion__detail-text">
												<?if ($arItem['PREVIEW_TEXT_TYPE'] == 'text'):?>
													<p><?=$arItem['FIELDS']['PREVIEW_TEXT'];?></p>
												<?else:?>
													<?=$arItem['FIELDS']['PREVIEW_TEXT'];?>
												<?endif;?>
											</div>
											<?if ($arItem['DISPLAY_PROPERTIES']['LINK_BUTTON']):?>
												<div class="faq-accordion__btn-wrapper">
													<a href="<?=$arItem['DISPLAY_PROPERTIES']['LINK_BUTTON']['VALUE'];?>" class="btn btn-default btn-lg has-ripple">
														<span><?=$arItem['DISPLAY_PROPERTIES']['TITLE_BUTTON']['VALUE'] ?: Loc::getMessage('FAI__BTN__LINK');?></span>
													</a>
												</div>
											<?endif;?>
										<?endif;?>
									</div>
								</div>
							</div>
						</div>
					</div>
				<?endforeach;?>

				<?if ($arParams['IS_AJAX']) die();?>
			</div>
		</div>
		<?$i++;?>
	<?endforeach;?>
</div>