<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();
if (
	!isset($arParams['SHOW_MAP_LIST']) 
	|| $arParams['SHOW_MAP_LIST'] === 'FROM_THEME'
) {
	$arParams['SHOW_MAP_LIST'] = TSolution::getFrontParametrValue('SHOW_PROJECTS_MAP');
}

if (
	!isset($arParams['MAP_TYPE'])
	|| $arParams['MAP_TYPE'] === 'FROM_THEME'
) {
	$arParams['MAP_TYPE'] = TSolution::getFrontParametrValue('CONTACTS_TYPE_MAP');
}
?>

<?if ($arParams['SHOW_MAP_LIST'] === 'Y'):?>
	<?
	$mapLAT = $mapLON = $iCountShops = 0;
	$arItems = $arSections = $arPlacemarks = [];
	$arItems = TSolution\Cache::CIblockElement_GetList(
		[
			"CACHE" => [
				"TAG" => TSolution\Cache::GetIBlockCacheTag($arParams["IBLOCK_ID"])
			],
		], 
		$arItemFilter,
		false, 
		false, 
		array('ID', 'NAME', 'PREVIEW_PICTURE', 'PROPERTY_MAP', 'DETAIL_PAGE_URL', 'IBLOCK_SECTION_ID', 'PROPERTY_INFO')
	);

	foreach ($arItems as $arItem) {
		if (!in_array($arItem['IBLOCK_SECTION_ID'] ,$arSections)) {
			if (is_array($arItem['IBLOCK_SECTION_ID'])) {
				foreach ($arItem['IBLOCK_SECTION_ID'] as $tmpSection) {
					if (!in_array($tmpSection,$arSections)) {
						$arSections[] = $tmpSection;
					}
				}
			} else {
				$arSections[] = $arItem['IBLOCK_SECTION_ID'];
			}
		}
	}

	if ($arSections) {
		$arSections = TSolution\Cache::CIBlockSection_GetList(
			array(
				"CACHE" => array(
					"TAG" => TSolution\Cache::GetIBlockCacheTag($arParams["IBLOCK_ID"]), 
					"MULTI" => "N", 
					'GROUP' => 'ID'
				)
			), 
			array(
				'IBLOCK_ID' => $arParams['IBLOCK_ID'], 
				'ID' => $arSections
			), 
			false,
			array("ID", 'NAME')
		);
	}

	if ($arItems) {
		foreach ($arItems as $arItem) {
			if ($arItem['PROPERTY_MAP_VALUE']) {
				$arCoords = explode(',', $arItem['PROPERTY_MAP_VALUE']);
				$mapLAT += $arCoords[0];
				$mapLON += $arCoords[1];
				$html = '<div class="pane-info-wrapper p p--24"><div class="pane-info line-block line-block--gap line-block--gap-20 line-block--align-flex-start line-block--flex-wrap line-block--justify-center">';
				if ($arItem['PREVIEW_PICTURE']) {
					$html .= '<div class="pane-info__image">'
										.'<a href="'.$arItem['DETAIL_PAGE_URL'].'" class="pane-info__image-wrapper d-block relative image-rounded-x overflow-block">'
											.'<img class="pane-info__image-img img" data-src="" src="'.CFile::GetPath($arItem['PREVIEW_PICTURE']).'" alt="'.$arItem['NAME'].'" title="'.$arItem['NAME'].'" decoding="async" loading="lazy">'
										.'</a>'
									.'</div>';
				}
				$html .= '<div class="body-info flex-1">';

				if (is_array($arItem['IBLOCK_SECTION_ID']) || is_array($arItem['DETAIL_PAGE_URL'])) {
					if (is_array($arItem['IBLOCK_SECTION_ID'])) {
						$firstKey = array_keys($arItem['IBLOCK_SECTION_ID'])[0];
						if(isset($arSections[$arItem['IBLOCK_SECTION_ID'][$firstKey]]) && $arSections[$arItem['IBLOCK_SECTION_ID'][$firstKey]]['NAME']){
							$html .= '<div class="section_name font_13 secondary-color">'.$arSections[$arItem['IBLOCK_SECTION_ID'][$firstKey]]['NAME'].'</div>';
						}
					}
					if (is_array($arItem['DETAIL_PAGE_URL'])) {
						$firstKey = array_keys($arItem['DETAIL_PAGE_URL'])[0];
						$html .= '<div class="title font_16 fw-500">'.'<div class="name"><a class="dark-color" href="'.$arItem['DETAIL_PAGE_URL'][$firstKey].'">'.$arItem['NAME'].'</a></div></div>';
						if (isset($arItem['PROPERTY_INFO_VALUE']) && $arItem['PROPERTY_INFO_VALUE']['TEXT']) {
							$html .= '<div class="info font_16 secondary-color">'.$arItem['~PROPERTY_INFO_VALUE']['TEXT'].'</div>';
						}
					}
				} else {
					if (
						isset($arSections[$arItem['IBLOCK_SECTION_ID']]) && 
						$arSections[$arItem['IBLOCK_SECTION_ID']]['NAME']
					) {
						$html .= '<div class="section_name font_13 secondary-color">'.$arSections[$arItem['IBLOCK_SECTION_ID']]['NAME'].'</div>';
					}
					$html .= '<div class="title font_16 fw-500">'.'<div class="name"><a class="dark_link color-theme-target" href="'.$arItem['DETAIL_PAGE_URL'].'">'.$arItem['NAME'].'</a></div></div>';
					if (isset($arItem['PROPERTY_INFO_VALUE']) && $arItem['PROPERTY_INFO_VALUE']['TEXT']) {
						$html .= '<div class="info font_16 secondary-color">'.$arItem['~PROPERTY_INFO_VALUE']['TEXT'].'</div>';
					}
				}
		
				
				$html .= '</div></div></div>';
				$arPlacemarks[] = array(
					"ID" => $arItem["ID"],
					"LAT" => $arCoords[0],
					"LON" => $arCoords[1],
					"TEXT" => $arItem['NAME'],
					"TEXT" => $html,
					"HTML" => $html
				);
				++$iCountShops;
			}
		}
		?>
		<?if ($iCountShops):?>
			<?
			$mapLAT = floatval($mapLAT / $iCountShops);
			$mapLON = floatval($mapLON / $iCountShops);
			?>
			<?ob_start()?>
				<div class="contacts-page-map-top projects mb mb--48">
					<div class="maxwidth-theme">
						<div class="bordered outer-rounded-x overflow-block map-view relative">
							<?if ($arParams['MAP_TYPE'] !== 'GOOGLE'):?>
								<?$APPLICATION->IncludeComponent(
									"bitrix:map.yandex.view",
									"map",
									array(
										"INIT_MAP_TYPE" => "MAP",
										"MAP_DATA" => serialize(array("yandex_lat" => $mapLAT, "yandex_lon" => $mapLON, "yandex_scale" => 19, "PLACEMARKS" => $arPlacemarks)),
										"MAP_WIDTH" => "100%",
										"MAP_HEIGHT" => "480",
										"CONTROLS" => array(
											0 => "ZOOM",
											1 => "TYPECONTROL",
											2 => "SCALELINE",
										),
										"OPTIONS" => array(
											0 => "ENABLE_DBLCLICK_ZOOM",
											1 => "ENABLE_DRAGGING",
										),
										"MAP_ID" => "MAP_v33",
										"COMPONENT_TEMPLATE" => "map"
									),
									false, ['HIDE_ICONS' => 'Y']
								);?>
							<?else:?>
								<?$APPLICATION->IncludeComponent(
									"bitrix:map.google.view",
									"map",
									array(
										"INIT_MAP_TYPE" => "MAP",
										"MAP_DATA" => serialize(array("google_lat" => $mapLAT, "google_lon" => $mapLON, "google_scale" => 19, "PLACEMARKS" => $arPlacemarks)),
										"MAP_WIDTH" => "100%",
										"MAP_HEIGHT" => "480",
										"CONTROLS" => array(
											0 => "ZOOM",
											1 => "TYPECONTROL",
											2 => "SCALELINE",
										),
										"OPTIONS" => array(
											0 => "ENABLE_DBLCLICK_ZOOM",
											1 => "ENABLE_DRAGGING",
										),
										"MAP_ID" => "MAP_v33",
										"COMPONENT_TEMPLATE" => "map"
									),
									false, ['HIDE_ICONS' => 'Y']
								);?>
							<?endif;?>
						</div>
					</div>
				</div>
			<?$html=ob_get_clean();?>
			<?$APPLICATION->AddViewContent('top_section_filter_content', $html);?>
			<?TSolution\Extensions::init(['contacts', 'map']);?>
		<?endif;?>
	<?}?>
<?endif;?>