<?
use Bitrix\Main\Localization\Loc,
	Aspro\Phototags\ORM\TagsTable;

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

Loc::loadMessages(__FILE__);
$this->setFrameMode(true);

$uniqId = 'aspro_photoags__editor--'.$arResult['RAND'];
$arJsPresets = $arJsTags = [];
?>
<div class="aspro_photoags__editor-wrapper">
	<div id="<?=$uniqId?>" class="aspro_photoags__editor">
		<?if ($arResult['PHOTOS']):?>
			<div class="ui-form">
				<div class="ui-form-row-inline-wa">
					<div class="ui-form-row">
						<div class="aspro_photoags__editor__form">
							<div class="ui-form-label">
								<div class="ui-ctl-label-text"><?=Loc::getMessage('ASPRO_PHOTOTAGS_EDITOR_PRESETS')?></div>
							</div>

							<div class="ui-form-content">
								<div class="aspro_photoags__editor__presets ui-ctl ui-ctl-after-icon ui-ctl-dropdown">
									<div class="ui-ctl-after ui-ctl-icon-angle"></div>
									<select class="ui-ctl-element">
										<?foreach ($arResult['PRESETS'] as $i => $arItem):?>
											<?if (is_array($arItem) && $arItem):?>
												<?
												$presetCode = $i;
												$title = htmlspecialcharsbx($arItem['TITLE'] ?? '');
												$options = isset($arItem['OPTIONS']) && is_array($arItem['OPTIONS']) ? $arItem['OPTIONS'] : [];
												?>
												<?if (isset($arItem['VALUES']) && is_array($arItem['VALUES'])):?>
													<optgroup label="<?=$title?>">
														<?foreach ($arItem['VALUES'] as $y => $arSubItem):?>
															<?
															$presetCode = $i.'_'.$y;
															$subTitle = htmlspecialcharsbx($arSubItem['TITLE'] ?? '');
															$options = isset($arSubItem['OPTIONS']) && is_array($arSubItem['OPTIONS']) ? $arSubItem['OPTIONS'] : [];
															
															$arJsPresets[$presetCode] = $arSubItem['OPTIONS'];
															?>
															<option value="<?=$presetCode?>"><?=$subTitle?></option>
														<?endforeach;?>
													</optgroup>
												<?else:?>
													<?$arJsPresets[$presetCode] = $arItem['OPTIONS']?>
													<option value="<?=$presetCode?>"><?=$title?></option>
												<?endif;?>
											<?endif;?>
										<?endforeach;?>
									</select>
								</div>
							</div>
						</div>
					</div>

					<div class="ui-form-row">
						<div class="aspro_photoags__editor__legend">
							<div class="ui-alert ui-alert-warning">
								<div class="ui-alert-message">
									<div style="display:inline-block;vertical-align:middle;margin-right:20px;">
										<div class="aspro_photoags__editor__tag" title="<?=Loc::getMessage('ASPRO_PHOTOTAGS_EDITOR_TAG_PRODUCT_EMPTY')?>"></div>
										<?=Loc::getMessage('ASPRO_PHOTOTAGS_EDITOR_LEGEND_EMPTY')?>
									</div>
									
									<div style="display:inline-block;vertical-align:middle;">
										<div class="aspro_photoags__editor__tag aspro_photoags__editor__tag--product" title="<?=Loc::getMessage('ASPRO_PHOTOTAGS_EDITOR_TAG_PRODUCT_FILLED')?>"></div>
										<?=Loc::getMessage('ASPRO_PHOTOTAGS_EDITOR_LEGEND_FILLED')?>
									</div>
									<br />
									<?=Loc::getMessage('ASPRO_PHOTOTAGS_EDITOR_LEGEND')?>
								</div>
							</div>
						</div>
					</div>
				</div>

				<div class="ui-form-row">
					<div class="aspro_photoags__editor__swiper swiper">
						<div class="swiper-wrapper">
							<?foreach ($arResult['PHOTOS'] as $photoId => $arPhoto):?>
								<?
								$field = $arPhoto['FIELD'];
								$fieldName = ($arResult['AVAILABLE_FIELDS'][$field] ?? $field).($arPhoto['MAX_INDEX'] > 1 ? ' - '.($arPhoto['INDEX'] + 1).' / '.$arPhoto['MAX_INDEX'] : '');

								foreach ($arPhoto['TAGS'] as $tagId) {
									$arTag = $arResult['TAGS'][$tagId] ?? [];

									if ($arTag) {
										$productId = $arTag['PRODUCT_ID'];

										$arTag = [
											'id' => $tagId,
											'xmlId' => $arTag['XML_ID'],
											'fileId' => $arTag['FILE_ID'],
											'field' => $field,
											'x' => round(floatval($arTag['X']), $arResult['COORDS_PRECISION']),
											'y' => round(floatval($arTag['Y']), $arResult['COORDS_PRECISION']),
											'productId' => 0,
											'title' => '',
										];

										$arProduct = $productId && isset($arResult['PRODUCTS'][$productId]) ? $arResult['PRODUCTS'][$productId] : [];
	
										if ($arProduct) {
											$arTag['productId'] = $productId;
											$arTag['title'] = $arProduct['NAME'];
										}
	
										$arJsTags[$tagId] = $arTag;
									}
								}
								?>
								<div class="swiper-slide">
									<div class="swiper-slide__image">
										<img 
											src="<?=$arPhoto['SRC']?>" 
											title="<?=htmlspecialcharsbx(Loc::getMessage('ASPRO_PHOTOTAGS_EDITOR_LEGEND_ADD'))?>" 
											alt="" 
											data-photoid="<?=$photoId?>" 
											data-field="<?=$field?>" 
										/>
									</div>
									<div class="swiper-slide__caption"><?=htmlspecialcharsbx($fieldName)?></div>
								</div>
							<?endforeach;?>
						</div>

						<div class="swiper-pagination"></div>

						<div class="swiper-button-prev"></div>
						<div class="swiper-button-next"></div>
					</div>
				</div>
			</div>

			<script>
			BX.message({
				ASPRO_PHOTOTAGS_EDITOR_TAG_PRODUCT_TITLE: '<?=GetMessageJS('ASPRO_PHOTOTAGS_EDITOR_TAG_PRODUCT_TITLE')?>',
				ASPRO_PHOTOTAGS_EDITOR_TAG_PRODUCT_EMPTY: '<?=GetMessageJS('ASPRO_PHOTOTAGS_EDITOR_TAG_PRODUCT_EMPTY')?>',
				ASPRO_PHOTOTAGS_EDITOR_TAG_PRODUCT_NONAME: '<?=GetMessageJS('ASPRO_PHOTOTAGS_EDITOR_TAG_PRODUCT_NONAME')?>',
				ASPRO_PHOTOTAGS_EDITOR_ALERT_ERROR_TITLE: '<?=GetMessageJS('ASPRO_PHOTOTAGS_EDITOR_ALERT_ERROR_TITLE')?>',
				ASPRO_PHOTOTAGS_EDITOR_ONCLOSE_NEED_SAVE_TITLE: '<?=GetMessageJS('ASPRO_PHOTOTAGS_EDITOR_ONCLOSE_NEED_SAVE_TITLE')?>',
				ASPRO_PHOTOTAGS_EDITOR_ONCLOSE_NEED_SAVE_MESSAGE: '<?=GetMessageJS('ASPRO_PHOTOTAGS_EDITOR_ONCLOSE_NEED_SAVE_MESSAGE')?>',
				ASPRO_PHOTOTAGS_EDITOR_ONCLOSE_NEED_SAVE_BUTTON_OK: '<?=GetMessageJS('ASPRO_PHOTOTAGS_EDITOR_ONCLOSE_NEED_SAVE_BUTTON_OK')?>',
				ASPRO_PHOTOTAGS_EDITOR_TAG_MENU_EDIT_PRODUCT: '<?=GetMessageJS('ASPRO_PHOTOTAGS_EDITOR_TAG_MENU_EDIT_PRODUCT')?>',
				ASPRO_PHOTOTAGS_EDITOR_TAG_MENU_CHANGE_PRODUCT: '<?=GetMessageJS('ASPRO_PHOTOTAGS_EDITOR_TAG_MENU_CHANGE_PRODUCT')?>',
				ASPRO_PHOTOTAGS_EDITOR_TAG_MENU_DELETE_PRODUCT: '<?=GetMessageJS('ASPRO_PHOTOTAGS_EDITOR_TAG_MENU_DELETE_PRODUCT')?>',
				ASPRO_PHOTOTAGS_EDITOR_TAG_MENU_DELETE_TAG: '<?=GetMessageJS('ASPRO_PHOTOTAGS_EDITOR_TAG_MENU_DELETE_TAG')?>',
				ASPRO_PHOTOTAGS_EDITOR_ONTAGDELETE_MESSAGE: '<?=GetMessageJS('ASPRO_PHOTOTAGS_EDITOR_ONTAGDELETE_MESSAGE')?>',
				ASPRO_PHOTOTAGS_EDITOR_ONTAGDELETE_TITLE: '<?=GetMessageJS('ASPRO_PHOTOTAGS_EDITOR_ONTAGDELETE_TITLE')?>',
				ASPRO_PHOTOTAGS_EDITOR_ONTAGDELETE_BUTTON_OK: '<?=GetMessageJS('ASPRO_PHOTOTAGS_EDITOR_ONTAGDELETE_BUTTON_OK')?>',
			});

			BX.ready(() => {
				BX.Aspro.Phototags.Editor.Tag.coordsPrecision = <?=var_export($arResult['COORDS_PRECISION'])?>;

				new BX.Aspro.Phototags.Editor(
					'#<?=$uniqId?>',
					<?=CUtil::PhpToJSObject([
						'iblockId' => $arResult['IBLOCK']['ID'],
						'elementId' => $arResult['ELEMENT']['ID'],
						'propertyId' => $arResult['PROPERTY']['ID'],
						'presets' => $arJsPresets,
						'tags' => $arJsTags,
						'signedParams' => $arResult['SIGNED_PARAMS'],
					], false, true)?>
				);
			});
			</script>
		<?else:?>
			<div class="ui-alert ui-alert-warning">
				<span class="ui-alert-message">
					<?if ($arResult['SELECTED_FIELDS']):?>
						<?=Loc::getMessage('ASPRO_PHOTOTAGS_EDITOR_EMPTY_PHOTOS')?>
						<ul>
							<?foreach ($arResult['SELECTED_FIELDS'] as $field):?>
								<li><?=$arResult['AVAILABLE_FIELDS'][$field]?></li>
							<?endforeach;?>
						</ul>
					<?else:?>
						<?=Loc::getMessage('ASPRO_PHOTOTAGS_EDITOR_EMPTY_SELECTED_FIELDS')?>
					<?endif;?>
				</span>
			</div>
		<?endif;?>
	</div>
</div>