<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

$this->setFrameMode(true);
?>
<?if ($arResult['ITEMS']):?>
	<?
	$templateData['ITEMS'] = true;
	$gridClass = 'grid-list--items grid-list--items-1';

	$itemClass = ' outer-rounded-x color-theme-parent-all';
	?>
	<div class="catalog-items <?=$templateName?>_template <?=(count($arResult['ITEMS']) > 1 ? 'catalog-items--tags-items' : 'catalog-items--tags-one-item')?>">
		<div class="catalog-block">
			<div class="grid-list <?=$gridClass?>">

				<?foreach($arResult['ITEMS'] as $arItem):?>
					<?
					$this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arParam['IBLOCK_ID'], 'ELEMENT_EDIT'));
					$this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arParam['IBLOCK_ID'], 'ELEMENT_DELETE'), array('CONFIRM' => GetMessage('CT_BCS_ELEMENT_DELETE_CONFIRM')));

					$arItem['strMainID'] = $this->GetEditAreaId($arItem['ID']);

					$elementName = ((isset($arItem['IPROPERTY_VALUES']['ELEMENT_PAGE_TITLE']) && $arItem['IPROPERTY_VALUES']['ELEMENT_PAGE_TITLE']) ? $arItem['IPROPERTY_VALUES']['ELEMENT_PAGE_TITLE'] : $arItem['NAME']);
					$dataItem = TSolution::getDataItem($arItem);

					/* sku replace start */
					$arCurrentOffer = $arItem['SKU']['CURRENT'];

					if ($arCurrentOffer) {
						$arItem['PARENT_IMG'] = '';
						if ($arItem['PREVIEW_PICTURE']) {
							$arItem['PARENT_IMG'] = $arItem['PREVIEW_PICTURE'];
						}
						elseif ($arItem['DETAIL_PICTURE']) {
							$arItem['PARENT_IMG'] = $arItem['DETAIL_PICTURE'];
						}

						$oid = \Bitrix\Main\Config\Option::get(VENDOR_MODULE_ID, 'CATALOG_OID', 'oid');
						if ($oid) {
							$arItem['DETAIL_PAGE_URL'].= '?'.$oid.'='.$arCurrentOffer['ID'];
							$arCurrentOffer['DETAIL_PAGE_URL'] = $arItem['DETAIL_PAGE_URL'];
						}

						if ($arParams['SHOW_GALLERY'] === 'Y') {
							if ($arCurrentOffer['PREVIEW_PICTURE']) {
								$arCurrentOffe['DETAIL_PICTURE'] = $arCurrentOffer['PREVIEW_PICTURE'];
							}
							$arOfferGallery = TSolution\Functions::getSliderForItem([
								'TYPE' => 'catalog_block',
								'PROP_CODE' => $arParams['OFFER_ADD_PICT_PROP'],
								// 'ADD_DETAIL_SLIDER' => false,
								'ITEM' => $arCurrentOffer,
								'PARAMS' => $arParams,
							]);
							if ($arOfferGallery) {
								$arItem['GALLERY'] = array_merge($arOfferGallery, $arItem['GALLERY']);
								array_splice($arItem['GALLERY'], $arParams['MAX_GALLERY_ITEMS']);
							}
						} 
						else {
							if ($arCurrentOffer['PREVIEW_PICTURE'] || $arCurrentOffer['DETAIL_PICTURE']) {
								if ($arCurrentOffer['PREVIEW_PICTURE']) {
									$arItem['PREVIEW_PICTURE'] = $arCurrentOffer['PREVIEW_PICTURE'];
								} elseif ($arCurrentOffer['DETAIL_PICTURE']) {
									$arItem['PREVIEW_PICTURE'] = $arCurrentOffer['DETAIL_PICTURE'];
								}
							}
							if (!$arCurrentOffer['PREVIEW_PICTURE'] && !$arCurrentOffer['DETAIL_PICTURE']) {
								if ($arItem['PREVIEW_PICTURE']) {
									$arCurrentOffer['PREVIEW_PICTURE'] = $arItem['PREVIEW_PICTURE'];
								} elseif ($arItem['DETAIL_PICTURE']) {
									$arCurrentOffer['PREVIEW_PICTURE'] = $arItem['DETAIL_PICTURE'];
								}
							}
						}
						
						$arItem['NAME'] = $arCurrentOffer['NAME'];
						$elementName = $arCurrentOffer['NAME'];
						$dataItem = TSolution::getDataItem($arCurrentOffer);
					}
					/* sku replace end */?>
					
					<div class="catalog-block__wrapper grid-list__item grid-list-border-outer <?=($arCurrentOffer ? 'has-offers' : '')?>" data-hovered="false">				
						<div class="catalog-block__item p p--20 <?=$itemClass?>" id="<?=$arItem['strMainID']?>">
							<div class="catalog-block__inner flexbox height-100">
								<?=TSolution\Product\Image::showImage(
									array_merge(
										[
											'ITEM' => $arItem,
											'PARAMS' => array_merge(
												$arParams,
												[
													'SHOW_STICKERS' => 'N',
													'SHOW_FAST_VIEW' => 'N',
												]
											),
										],
										[
											'TYPE' => 'catalog_block',
											'ADDITIONAL_IMG_CLASS' => 'js-replace-img',
											'ADDITIONAL_WRAPPER_CLASS' => ($arParams['IMG_CORNER'] == 'Y' ? 'catalog-block__item--img-corner' : ''),
										]
									)
								)?>

								<div 
									class="catalog-block__info flex-1 flexbox flexbox--justify-between" 
									data-id="<?=($arCurrentOffer ? $arCurrentOffer['ID'] : $arItem['ID'])?>"
									data-item="<?=$dataItem?>"
								>
									<div class="catalog-block__info-top">
										<div class="catalog-block__info-inner">
											<?// element title?>
											<div class="catalog-block__info-title lineclamp-3 font_13">
												<a href="<?=$arItem['DETAIL_PAGE_URL']?>" class="dark_link switcher-title js-popup-title color-theme-target"><span><?=$elementName?></span></a>
											</div>

											<?// element price?>
											<?
											$prices = (new TSolution\Product\Prices(
												($arCurrentOffer ?: $arItem),
												$arParams,
												[
													'WRAPPER_CLASS' => 'mt mt--6',
												]
											))->show();
											?>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				<?endforeach;?>

			</div> <?//.js_append ajax_load block grid-list?>
		</div> <?//.catalog-block?>
	</div> <?//.catalog-items?>
<?endif;?>