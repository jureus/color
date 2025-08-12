<?
use Bitrix\Main\Localization\Loc,
	TSolution\Product\Quantity;

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

$frame = $this->createFrame()->begin();

$bUseMap = TSolution::GetFrontParametrValue('CONTACTS_USE_MAP', SITE_ID) != 'N' && in_array('COORDINATES', $arParams['FIELDS']);
$typeMap = TSolution::GetFrontParametrValue('CONTACTS_TYPE_MAP', SITE_ID);

$mapLAT = $mapLON = $cntMapShops = $cntEmptyShops = 0;
$arPlacemarks = [];

$title = $arParams['MAIN_TITLE'] ?: GetMessage('MAIN_TITLE_DEFAULT');

$arParams['FIELDS'] = is_array($arParams['FIELDS']) && $arParams['FIELDS'] ? $arParams['FIELDS'] : [];

$htmlContent = $htmlDetailsContent = '';
?>
<?ob_start();?>
<?if ($arResult['STORES']):?>
	<?			
	// get shops
	$arShops = [];
	$dbRes = CIBlock::GetList(
		[],
		[
			'CODE' => 'aspro_premier_shops',
			'ACTIVE' => 'Y',
			'SITE_ID' => SITE_ID,
		]
	);
	if ($arShopsIblock = $dbRes->Fetch()) {
		$dbRes = CIBlockElement::GetList(
			[],
			[
				'ACTIVE' => 'Y',
				'IBLOCK_ID' => $arShopsIblock['ID']
			],
			false,
			false,
			[
				'ID',
				'DETAIL_PAGE_URL',
				'PROPERTY_LINK_STORE'
			]
		);
		while ($arShop = $dbRes->GetNext()) {
			$arShops[$arShop['PROPERTY_LINK_STORE_VALUE']] = $arShop;
		}
	}

	foreach ($arResult['STORES'] as $pid => $arStore) {
		$amount = (isset($arStore['REAL_AMOUNT']) ? $arStore['REAL_AMOUNT'] : $arStore['AMOUNT']);

		if (
			$amount <= 0 &&
			$arParams['SHOW_EMPTY_STORE'] == 'N'
		) {
			$cntEmptyShops++;
			continue;
		}
	}
	?>
	
	<?if($cntEmptyShops == count($arResult['STORES'])):?>
		<?ShowError(GetMessage('NO_STORES'));?>
	<?endif;?>

	<div class="stores-list<?=(!$bUseMap || $arParams['SHOW_GENERAL_STORE_INFORMATION'] === 'Y' ? ' stores-list--onerow' : '')?><?=($arParams['SHOW_GENERAL_STORE_INFORMATION'] === 'Y' ? ' stores-list--general' : '')?> gap gap--12">
		<div class="stores-list__items__wrapper">
			<div class="stores-list__items bordered">
				<div class="stores-list__items__inner scrollbar">
					<?foreach ($arResult['STORES'] as $pid => $arStore):?>
						<?
						$amount = Quantity::getPositive(isset($arStore['REAL_AMOUNT']) ? $arStore['REAL_AMOUNT'] : $arStore['AMOUNT']);
						if (
							$amount <= 0 &&
							$arParams['SHOW_EMPTY_STORE'] == 'N'
						) {
							continue;
						}

						$arStatus = Quantity::getStatus([
							'ITEM' => [],
							'PARAMS' => [
							],
							'TOTAL_COUNT' => $amount,
						]);
						$status = $arStatus['NAME'];
						$statusCode = $arStatus['CODE'];

						if (
							$arParams['USE_MIN_AMOUNT'] == 'Y' &&
							intval($arParams['MIN_AMOUNT']) > 0
						) {
							$status = $amount > intval($arParams['MIN_AMOUNT']) ? GetMessage('S_MANY') : GetMessage('S_FEW');
						}

						if ($arParams['SHOW_GENERAL_STORE_INFORMATION'] === 'Y') {
							$arStore['ADDRESS'] = GetMessage('S_GENERAL');
						}
						elseif (isset($arStore['TITLE'])) {
							if (
								in_array('TITLE', $arParams['FIELDS']) ||
								in_array('ADDRESS', $arParams['FIELDS'])
							) {
								$setTitle = in_array('TITLE', $arParams['FIELDS']) && strlen($arStore['TITLE']);
								$setAddress = in_array('ADDRESS', $arParams['FIELDS']) && strlen($arStore['ADDRESS']);
								$storeName = ($setTitle ? $arStore['TITLE'] : '');
								$storeName .= $setTitle && $setAddress ? ', ' : '';
								$storeName .= ($setAddress ? $arStore['ADDRESS'] : '');
							}
							else {
								$storeName = $arStore['TITLE'].(strlen($arStore['ADDRESS']) && strlen($arStore['TITLE']) ? ', ' : '').$arStore['ADDRESS'];
							}
							
							$arStore['ADDRESS'] = $storeName;
						}
		
						$phones = '';
						$arStore['PHONE'] = (is_array($arStore['PHONE']) ? $arStore['PHONE'] : ($arStore['PHONE'] ? array($arStore['PHONE']) : array()));
						foreach ($arStore['PHONE'] as $phone) {
							$phones .= '<div class="value"><a class="dark_link" rel= "nofollow" href="tel:'.str_replace(array(' ', ',', '-', '(', ')'), '', $phone).'">'.$phone.'</a></div>';
						}
						
						$emails = '';
						$arStore['EMAIL'] = (is_array($arStore['EMAIL']) ? $arStore['EMAIL'] : ($arStore['EMAIL'] ? array($arStore['EMAIL']) : array()));
						foreach ($arStore['EMAIL'] as $email) {
							$emails .= '<a class="dark_link" rel= "nofollow" href="mailto:' .$email. '">' .$email . '</a>';
						}
		
						$metrolist = '';
						$arStore['METRO'] = (is_array($arStore['METRO']) ? $arStore['METRO'] : ($arStore['METRO'] ? array($arStore['METRO']) : array()));
						foreach ($arStore['METRO'] as $metro) {
							$metrolist .= '<span class="metro"><i></i>'. $metro . '</span>';
						}
		
						if (TSolution::GetFrontParametrValue("STORES_SOURCE", SITE_ID) == 'IBLOCK') {
							$arStore['URL'] = $arShops[$arStore['ID']]['DETAIL_PAGE_URL'];
						}
		
						if (
							$bUseMap &&
							$bHasCoords = ($arStore['GPS_N'] && $arStore['GPS_S'])
						) {
							$mapLAT += $arStore['GPS_N'];
							$mapLON += $arStore['GPS_S'];
		
							$popupOptions = [
								'ITEM' => [
									'NAME' => $arStore['ADDRESS'],
									'URL' => $arStore['URL'],
									'EMAIL' => $arStore['EMAIL'],
									'EMAIL_HTML' => $emails,
									'PHONE' => $arStore['PHONE'],
									'PHONE_HTML' => $phones,
									'METRO' => $arStore['METRO'],
									'METRO_HTML' => $metrolist,
									'SCHEDULE' => $arStore['SCHEDULE'],
									'DISPLAY_PROPERTIES' => [
										'METRO' => [
											'NAME' => GetMessage('MYMS_TPL_METRO'),
										],
										'SCHEDULE' => [
											'NAME' => GetMessage('MYMS_TPL_SCHEDULE'),
										],
										'PHONE' => [
											'NAME' =>  GetMessage('MYMS_TPL_PHONE'),
										],
										'EMAIL' => [
											'NAME' => GetMessage('MYMS_TPL_EMAIL'),
										]
									]
								],
								'PARAMS' => [
									'TITLE' => '',
									'BTN_CLASS' => 'btn btn-secondary-black',
								],
								'SHOW_QUESTION_BTN' => 'Y',
								'SHOW_SOCIAL' => 'N',
								'SHOW_CLOSE' => 'N',
								'SHOW_TITLE' => 'N',
							];
			
							$arPlacemarks[] = array(
								"LAT" => $arStore['GPS_N'],
								"LON" => $arStore['GPS_S'],
								"TEXT" => TSolution\Functions::getItemMapHtml($popupOptions),
							);

							++$cntMapShops;
						}

						$bShowMetro = in_array('UF_METRO', $arParams['FIELDS']) && $arStore['METRO'];
						$bShowSchedule = in_array('SCHEDULE', $arParams['FIELDS']) && strlen($arStore['SCHEDULE'])
						?>
						<div class="stores-list__item p p--20 pointer color-theme-parent-all<?=($bHasCoords ? ' show_on_map' : '')?>" data-coordinates="<?=($bHasCoords ? $arStore['GPS_N'].','.$arStore['GPS_S'] : '')?>">
							<div class="stores-list__item__inner line-block line-block--align-normal line-block--justify-between line-block--gap line-block--gap-24">
								<div class="line-block__item flexbox gap gap--8">
									<div class="stores-list__item-title font_15 fw-500">
										<?if ($arStore['URL']):?>
											<a class="switcher-title color-theme-target no-decoration" href="<?=$arStore['URL']?>"><?=$arStore['ADDRESS']?></a>
										<?else:?>
											<span class="switcher-title color-theme-target"><?=$arStore['ADDRESS']?></span>
										<?endif;?>
									</div>
	
									<?if (in_array('SCHEDULE', $arParams['FIELDS']) && strlen($arStore['SCHEDULE'])):?>
										<div class="stores-list__item-schedule font_13 secondary-color"><?=$arStore['SCHEDULE']?></div>
									<?endif;?>

									<?if (strlen($status)):?>
										<div class="stores-list__item-status font_12">
											<?TSolution\Product\Quantity::show(
												$statusCode, 
												$status, 
												[
													'USE_SHEMA_ORG' => false,
												]
											);?>
										</div>
									<?endif;?>
								</div>

								<?if ($arParams['SHOW_GENERAL_STORE_INFORMATION'] !== 'Y'):?>
									<div class="line-block__item">
										<button class="btn--no-btn-appearance icon-block__icon icon-block__icon--md" title="<?=$arParams['MORE_BUTTON_TEXT'] ?? Loc::getMessage('MORE_BUTTON_TEXT_DEFAULT');?>">
											<?=TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/arrows.svg#right-hollow', 'stroke-use-icon-on-card', ['WIDTH' => 6,'HEIGHT' => 12]);?>
										</button>
									</div>
								<?endif;?>
							</div>
						</div>

						<?if($arParams['SHOW_GENERAL_STORE_INFORMATION'] !== 'Y'):?>
							<?ob_start();?>
							<div class="stores-list__detail height-100 relative">
								<div class="stores-list__detail__inner line-block line-block--column line-block--align-normal line-block--gap line-block--gap-0 height-100">
									<div class="line-block__item no-shrinking mb mb--16">
										<div class="line-block line-block--gap line-block--justify-between">
											<div class="p p--8">
												<button class="btn--no-btn-appearance fill-dark-parent-all stores-list__detail__button stores-list__detail__button--back _btn-map-items__show-list m m--8">
													<?=TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/arrows.svg#left-pointer', 'stroke-use-icon-on-card fill-dark-target', ['WIDTH' => 16,'HEIGHT' => 14]);?>
												</button>
											</div>
										</div>
									</div>

									<div class="line-block__item height-100 overflow-block">
										<div class="scrollbar height-100 p-inline p-inline--20 pb pb--20 flexbox flex-grow-0 gap gap--12">
											<div class="stores-list__detail-title font_18 fw-500">
												<?if ($arStore['URL']):?>
													<a class="switcher-title no-decoration" href="<?=$arStore['URL']?>"><?=$arStore['ADDRESS']?></a>
												<?else:?>
													<span class="switcher-title"><?=$arStore['ADDRESS']?></span>
												<?endif;?>
											</div>

											<?if ($bShowMetro || $bShowSchedule):?>
												<div class="flexbox flex-grow-0 gap gap--8">
													<?if ($bShowMetro):?>
														<div class="stores-list__detail-property stores-list__detail-property--metro">
															<div class="stores-list__detail-value font_13 secondary-color"><?=GetMessage('S_METRO')?> <?=$arStore['METRO'][0]?></div>
														</div>
													<?endif;?>

													<?if ($bShowSchedule):?>
														<div class="stores-list__detail-property stores-list__detail-property--schedule">
															<div class="stores-list__detail-value font_13 secondary-color"><?=$arStore['SCHEDULE']?></div>
														</div>
													<?endif;?>
												</div>
											<?endif;?>

											<?if (strlen($status)):?>
												<div class="stores-list__detail-property stores-list__detail-property--status mt mt--4 mb mb--4 font_12">
													<?TSolution\Product\Quantity::show(
														$statusCode, 
														$status, 
														[
															'USE_SHEMA_ORG' => false,
														]
													);?>
												</div>
											<?endif;?>

											<?if (in_array('PHONE', $arParams['FIELDS']) && $arStore['PHONE']):?>
												<div class="stores-list__detail-property stores-list__detail-property--phone flexbox flex-grow-0 gap gap--2">
													<div class="stores-list__detail-subtitle font_13 secondary-color"><?=GetMessage('S_PHONE')?></div>
													<div class="stores-list__detail-value font_15 flexbox gap gap--2">
														<?foreach($arStore['PHONE'] as $phone):?>
															<a class="dark_link" rel="nofollow" href="tel:<?=str_replace(array(' ', ',', '-', '(', ')'), '', $phone)?>"><?=$phone?></a>
														<?endforeach;?>
													</div>
												</div>
											<?endif;?>

											<?if (in_array('EMAIL', $arParams['FIELDS']) && $arStore['EMAIL']):?>
												<div class="stores-list__detail-property stores-list__detail-property--email flexbox flex-grow-0 gap gap--2">
													<div class="stores-list__detail-subtitle font_13 secondary-color"><?=GetMessage('S_EMAIL')?></div>
													<div class="stores-list__detail-value font_15">
														<a class="dark_link" rel="nofollow" href="mailto:<?=$arStore['EMAIL'][0]?>"><?=$arStore['EMAIL'][0]?></a>
													</div>
												</div>
											<?endif;?>


											<?if (in_array('DESCRIPTION', $arParams['FIELDS']) && $arStore['DESCRIPTION']):?>
												<div class="stores-list__detail-property stores-list__detail-property--description">
													<div class="stores-list__detail-value font_13 secondary-color"><?=$arStore['DESCRIPTION']?></div>
												</div>
											<?endif;?>

											<?if ($arStore['URL']):?>
												<div class="stores-list__detail-bottom-buttons mt mt--auto pt pt--16">
													<a class="btn btn-wide btn-secondary-black" href="<?=$arStore['URL']?>"><?=GetMessage('S_GOTO_STORE_DETAIL')?></a>
												</div>
											<?endif;?>
										</div>
									</div>
								</div>
							</div>
							<?
							$htmlDetailsContent .= trim(ob_get_clean());
							?>
						<?endif;?>
					<?endforeach;?>
				</div>
			</div>
		</div>

		<?if($arParams['SHOW_GENERAL_STORE_INFORMATION'] !== 'Y'):?>
			<div class="stores-list__details__wrapper">
				<div class="stores-list__details bordered">
					<div class="stores-list__details__inner">
						<?=$htmlDetailsContent?>
					</div>
				</div>
			</div>
		<?endif;?>

		<?if ($cntMapShops):?>
			<?
			$mapLAT = floatval($mapLAT / $cntMapShops);
			$mapLON = floatval($mapLON / $cntMapShops);
			?>
			<div class="stores-list__map__wrapper">
				<div class="stores-list__map map-view relative bordered outer-rounded-x">
					<div class="stores-list__map__inner">
						<?if($typeMap == 'GOOGLE'):?>
							<?$APPLICATION->IncludeComponent(
								"bitrix:map.google.view",
								"map",
								array(
									"API_KEY" => \Bitrix\Main\Config\Option::get('fileman', 'google_map_api_key', ''),
									"INIT_MAP_TYPE" => "ROADMAP",
									"COMPONENT_TEMPLATE" => "map",
									"COMPOSITE_FRAME_MODE" => "A",
									"COMPOSITE_FRAME_TYPE" => "AUTO",
									"CONTROLS" => array(
										0 => "SMALL_ZOOM_CONTROL",
										1 => "TYPECONTROL",
									),
									"OPTIONS" => array(
										0 => "ENABLE_DBLCLICK_ZOOM",
										1 => "ENABLE_DRAGGING",
									),
									"MAP_DATA" => serialize(array("google_lat" => $mapLAT, "google_lon" => $mapLON, "google_scale" => 17, "PLACEMARKS" => $arPlacemarks)),
									"MAP_WIDTH" => "100%",
									"MAP_HEIGHT" => "640",
									"MAP_ID" => "",
									"ZOOM_BLOCK" => array(
										"POSITION" => "right center",
									)
								),
								false
							);?>
						<?else:?>
							<?$APPLICATION->IncludeComponent(
								"bitrix:map.yandex.view",
								"map",
								array(
									"API_KEY" => \Bitrix\Main\Config\Option::get('fileman', 'yandex_map_api_key', ''),
									"INIT_MAP_TYPE" => "MAP",
									"COMPONENT_TEMPLATE" => "map",
									"COMPOSITE_FRAME_MODE" => "A",
									"COMPOSITE_FRAME_TYPE" => "AUTO",
									"CONTROLS" => array(
										0 => "ZOOM",
										1 => "SMALLZOOM",
										2 => "TYPECONTROL",
									),
									"OPTIONS" => array(
										0 => "ENABLE_DBLCLICK_ZOOM",
										1 => "ENABLE_DRAGGING",
									),
									"MAP_DATA" => serialize(array("yandex_lat" => $mapLAT, "yandex_lon" => $mapLON, "yandex_scale" => 17, "PLACEMARKS" => $arPlacemarks)),
									"MAP_WIDTH" => "100%",
									"MAP_HEIGHT" => "100%",
									"MAP_ID" => "",
									"ZOOM_BLOCK" => array(
										"POSITION" => "right center",
									)
								),
								false
							);?>
						<?endif;?>
					</div>
				</div>
			</div>
		<?endif;?>
	</div>
<?else:?>
	<?ShowError(GetMessage('NO_STORES'));?>
<?endif;?>
<?
$htmlContent = trim(ob_get_clean());
?>
<div class="form popup stores_block_wrap<?=($cntMapShops ? ' has_map' : '')?>">
	<div class="form-header">
		<div class="text">
			<div class="title switcher-title font_24 color_dark"><?=$title?></div>
		</div>
	</div>

	<div class="form-body">
		<?if (strlen($arResult['ERROR_MESSAGE'])):?>
			<?ShowError($arResult['ERROR_MESSAGE']);?>
		<?endif;?>

		<?=$htmlContent?>
	</div>
</div>