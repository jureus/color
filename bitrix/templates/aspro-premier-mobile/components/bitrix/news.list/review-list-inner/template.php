<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    exit;
}

$this->setFrameMode(true);

use Bitrix\Main\Localization\Loc;

if (empty($arResult['ITEMS'])) {
    return;
}

$bHasNav = (strpos($arResult['NAV_STRING'], 'more_text_ajax') !== false);
$bMobileScrolled = $arParams['MOBILE_SCROLLED'] === true || $arParams['MOBILE_SCROLLED'] === 'Y';

$listClasses = ' grid-list--items';
if ($bMobileScrolled) {
    $listClasses .= ' mobile-scrolled mobile-scrolled--items-2 mobile-offset grid-list--gap-24';
}
?>
<div class="review-list-inner review-list-inner--view-<?=$arParams['VIEW_TYPE'] ?: 'list'; ?>">
	<div class="review-list-inner__list grid-list <?=$listClasses; ?>">
		<?if ($arParams['IS_AJAX']):?>
			<?$APPLICATION->RestartBuffer(); ?>
		<?endif; ?>

		<?foreach ($arResult['ITEMS'] as $i => $arItem):?>
			<?php
            $this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem['IBLOCK_ID'], 'ELEMENT_EDIT'));
		    $this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem['IBLOCK_ID'], 'ELEMENT_DELETE'), ['CONFIRM' => Loc::getMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')]);

		    // preview image
		    $bLogoImage = isset($arItem['FIELDS']['DETAIL_PICTURE']) && $arItem['DETAIL_PICTURE']['SRC'];
		    $arImageTemp = $bLogoImage
		        ? $arItem['FIELDS']['DETAIL_PICTURE']
		        : (
		            (isset($arItem['FIELDS']['PREVIEW_PICTURE']) && $arItem['PREVIEW_PICTURE']['SRC'])
		                ? $arItem['FIELDS']['PREVIEW_PICTURE']
		                : []
		        );
		    $bImage = $arImageTemp;
		    $nImageID = ($bImage ? $arImageTemp['ID'] : false);
		    $arImage = $bImage
		        ? (
		            $bLogoImage
		                ? CFile::GetFileArray($nImageID)
		                : CFile::ResizeImageGet($nImageID, ['width' => 56, 'height' => 56], BX_RESIZE_IMAGE_EXACT, true)
		        )
		        : [];
		    $imageSrc = $bImage
		        ? (
		            $bLogoImage
		                ? $arImage['SRC']
		                : $arImage['src']
		        )
		        : '';
		    $imageAlt = $arItem['PREVIEW_PICTURE']['ALT'] ?? Loc::getMessage('AVATAR_OF_CLIENT', ['#NAME#' => $arItem['NAME']]);
		    $imageTitle = $arItem['PREVIEW_PICTURE']['TITLE'] ?? Loc::getMessage('AVATAR_OF_CLIENT', ['#NAME#' => $arItem['NAME']]);

		    $bDetailLink = $arParams['SHOW_DETAIL_LINK'] != 'N' && (!strlen($arItem['DETAIL_TEXT']) ? ($arParams['HIDE_LINK_WHEN_NO_DETAIL'] !== 'Y' && $arParams['HIDE_LINK_WHEN_NO_DETAIL'] != 1) : true);
		    ?>
			<div class="review-list-inner__wrapper  grid-list__item stroke-theme-parent-all colored_theme_hover_bg-block animate-arrow-hover grid-list-border-outer">
				<div class="review-list-inner__item overflow-block relative height-100 shadow-hovered shadow-no-border-hovered outer-rounded-x bordered" id="<?=$this->GetEditAreaId($arItem['ID']); ?>">
					<div class="review-list-inner__row p p--32">
						<div class="review-list-inner__top relative pb pb--32 border-bottom">
							<div class="review-list-inner__line review-list-inner__line--between line-block line-block--justify-between line-block--align-flex-start line-block--gap line-block--gap-16">
								<div class="review-list-inner__line line-block line-block--justify-between line-block--gap line-block--gap-20">
									<?if ($imageSrc):?>
										<div class="review__image review__image--small <?=$bLogoImage ? 'review__image--contain' : 'rounded'; ?>">
											<img src="<?=$imageSrc; ?>" class="review__img img" alt="<?=$imageAlt; ?>" title="<?=$imageTitle; ?>" loading="lazy" decoding="async">
										</div>
									<?endif; ?>

									<div class="review-list-inner__name-wrapper">
										<div class="review-list-inner__name color_dark switcher-title font_18 lineclamp-3"><?=$arItem['NAME']; ?></div>

										<?$bPost = (bool) strlen($arItem['PROPERTIES']['POST']['VALUE'] ?? ''); ?>
										<?if ($bPost || $arItem['DISPLAY_ACTIVE_FROM']):?>
											<div class="review__info mt mt--6 line-height-0 secondary-color"><?php
		                                        if ($bPost):?><span class="category-separator-sibling category-separator-sibling--inline font_13"><?=$arItem['PROPERTIES']['POST']['VALUE']; ?></span><?endif; ?><?php
										    if ($bPost || $bDate):?><span class="category-separator"></span><?endif; ?><?php
										    if ($arItem['DISPLAY_ACTIVE_FROM']):?><span class="category-separator-sibling category-separator-sibling--inline font_13"><?=$arItem['DISPLAY_ACTIVE_FROM']; ?></span><?endif; ?>
											</div>
										<?endif; ?>
									</div>
								</div>
								<?if (isset($arItem['DISPLAY_PROPERTIES']['RATING']) && $arItem['DISPLAY_PROPERTIES']['RATING']['VALUE']):?>
									<?$itemRating = $arItem['DISPLAY_PROPERTIES']['RATING']['VALUE']; ?>
									<?if ($itemRating):?>
										<?TSolution\Functions::showBlockHtml([
										    'FILE' => 'ui/rating-progressbar.php',
										    'PARAMS' => [
										        'STATIC' => true,
										        'RATING' => $itemRating,
										    ],
										]); ?>
									<?endif; ?>
								<?endif; ?>
							</div>
						</div>

						<div class="review-list-inner__middle relative mt mt--32">
							<?// element preview text?>
							<?if (strlen($arItem['FIELDS']['PREVIEW_TEXT'])):?>
								<div class="review-list-inner__text width-100 relative">
									<?if ($arItem['PREVIEW_TEXT_TYPE'] == 'text'):?>
										<p><?=$arItem['FIELDS']['PREVIEW_TEXT']; ?></p>
									<?else:?>
										<?=$arItem['FIELDS']['PREVIEW_TEXT']; ?>
									<?endif; ?>
								</div>
							<?endif; ?>
						</div>

						<?if(isset($arItem['DISPLAY_PROPERTIES']['DOCUMENTS']) && $arItem['DISPLAY_PROPERTIES']['DOCUMENTS']['VALUE'] || isset($arItem['DISPLAY_PROPERTIES']['VIDEO']) && $arItem['DISPLAY_PROPERTIES']['VIDEO']['VALUE']):?>
							<div class="review-list-inner__bottom mt mt--32">
								<?if(isset($arItem['DISPLAY_PROPERTIES']['DOCUMENTS']) && $arItem['DISPLAY_PROPERTIES']['DOCUMENTS']['VALUE']):?>
									<div class="review-list-inner__docs-wrapper">
										<div class="review-list-inner__docs line-block line-block--flex-wrap line-block--gap line-block--gap-12 line-block--justify-between line-block--align-flex-start flexbox--column-to-600">
											<?foreach ($arItem['DISPLAY_PROPERTIES']['DOCUMENTS']['VALUE'] as $documentItem):?>
												<div class="review-list-inner__doc-item line-block__item flex-grow-1">
													<div class="line-block line-block--gap line-block--gap-16">
														<?php
										            $documentFile = TSolution::GetFileInfo($documentItem);

											    if (!$documentFile) {
											        continue;
											    }

											    $isDocumentImage = false;
											    if (in_array($documentFile['TYPE'], ['jpg', 'jpeg', 'bmp', 'gif', 'png'])) {
											        $isDocumentImage = true;
											    }
											    ?>
														<div class="file-type review-list-inner__doc-icon line-block--self-start">
															<i class="file-type__icon file-type__icon--<?=$documentFile['TYPE']; ?>"></i>
														</div>

														<div class="review-list-inner__doc-info">
															<?if ($isDocumentImage):?>
																<a href="<?=$documentFile['SRC']; ?>"
																	class="review-list-inner__doc-name font_14 doc-list-inner__name dark_link switcher-title lineclamp-3 fancy"
																	data-caption="<?=htmlspecialchars($documentFile['DESCRIPTION']); ?>">
																	<?=$documentFile['DESCRIPTION']; ?>
																</a>
															<?else:?>
																<a href="<?=$documentFile['SRC']; ?>" target="_blank"
																	class="review-list-inner__doc-name font_14 doc-list-inner__name dark_link switcher-title lineclamp-3"
																	title="<?=htmlspecialchars($documentFile['DESCRIPTION']); ?>">
																	<?=$documentFile['DESCRIPTION']; ?>
																</a>
															<?endif; ?>

															<div class="review-list-inner__doc-label secondary-color font_13"><?=$documentFile['FILE_SIZE_FORMAT']; ?></div>
														</div>
													</div>
												</div>
											<?endforeach; ?>
										</div>
									</div>
								<?endif; ?>

								<?if (isset($arItem['DISPLAY_PROPERTIES']['VIDEO']) && $arItem['DISPLAY_PROPERTIES']['VIDEO']['VALUE']):?>
									<div class="grid-list grid-list--items grid-list--items-3-from-1200 grid-list--items-2-from-992 grid-list--items-2-from-768 grid-list--items-2-from-601">
										<?foreach ($arItem['DISPLAY_PROPERTIES']['VIDEO']['~VALUE'] as $video):?>
											<div class="grid-list__item">
												<?=$video; ?>
											</div>
										<?endforeach; ?>
									</div>
								<?endif; ?>
							</div>
							<?endif; ?>
						</div>
					<?if ($arItem['FIELDS']['DETAIL_TEXT']):?>
						<div class="review-list-inner__row review-list-inner__row--answer p-block p-block--24 p-inline p-inline--32 line-block line-block--align-flex-start line-block--gap line-block--gap-16 bordered shadow-no-border-hovered__target relative">
							<?=TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/rate.svg#answer', 'review-icon mt mt--6', ['WIDTH' => 12, 'HEIGHT' => 12]); ?>
							<div class="review-list-inner__line review-list-inner__line--answer">
								<div class="review-list-inner__answer">
									<?if($arItem['DISPLAY_PROPERTIES']['STAFF']['VALUE']):?>
										<div class="review-list-inner__label-answer color_dark font_15 fw-500"><?=$arItem['DISPLAY_PROPERTIES']['STAFF']['VALUE']; ?></div>
									<?endif; ?>

									<?// element preview text?>
									<?if (strlen($arItem['FIELDS']['DETAIL_TEXT'])):?>
										<div class="review-list-inner__text width-100 relative font_15 mt mt--8">
											<?if ($arItem['DETAIL_TEXT_TYPE'] == 'text'):?>
												<p><?=$arItem['FIELDS']['DETAIL_TEXT']; ?></p>
											<?else:?>
												<?=$arItem['FIELDS']['DETAIL_TEXT']; ?>
											<?endif; ?>
										</div>
									<?endif; ?>
								</div>
							</div>
						</div>
					<?endif; ?>
				</div>
			</div>
		<?endforeach; ?>

		<?if ($arParams['IS_AJAX']):?>
			<div class="bottom_nav_wrapper nav-compact">
				<div class="bottom_nav hide-600"<?= $arParams['IS_AJAX'] ? " style='display: none; '" : ''; ?>
						data-parent=".review-list-inner" data-append=".review-list-inner__list">
					<?if ($arParams['DISPLAY_BOTTOM_PAGER']):?>
						<?=$arResult['NAV_STRING']; ?>
					<?endif; ?>
				</div>
			</div>
			<?exit; ?>
		<?endif; ?>

		<?if ($bMobileScrolled && $arParams['DISPLAY_BOTTOM_PAGER'] == 'Y'):?>
			<div class="bottom_nav mobile_slider<?= $bHasNav ? '' : ' hidden-nav'; ?>"
				data-parent=".review-list-inner"
				data-append=".review-list-inner__list"
				<?= $arParams['IS_AJAX'] ? "style='display: none; '" : ''; ?>
			>
				<?if ($bHasNav):?>
					<?=$arResult['NAV_STRING']; ?>
				<?endif; ?>
			</div>
		<?endif; ?>
	</div>

	<?// bottom pagination?>
	<?if ($arParams['DISPLAY_BOTTOM_PAGER']):?>
		<div class="wrap_nav bottom_nav_wrapper">
			<div class="bottom_nav_wrapper nav-compact">
				<div class="bottom_nav hide-600" <?= $arParams['IS_AJAX'] ? "style='display: none; '" : ''; ?>
						data-parent=".review-list-inner" data-append=".review-list-inner__list">
					<?=$arResult['NAV_STRING']; ?>
				</div>
			</div>
		</div>
	<?endif; ?>
</div>
