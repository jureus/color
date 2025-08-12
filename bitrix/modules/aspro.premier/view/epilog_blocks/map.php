<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use \Bitrix\Main\Localization\Loc;

$bTab = isset($tabCode) && $tabCode === 'map';
?>
<?//show map block?>
<?if ($templateData['MAP']):?>
	<?if (!isset($html_map)):?>
		<?ob_start();?>
			<div class="bordered outer-rounded-x map-view">
				<?
				$arShop = [];
				$mapLAT = $mapLON = 0;
				$gps_S = $gps_N = 0;

				if ($arStoreMap = explode(',', $templateData['MAP'])) {
					$gps_S = $arStoreMap[0];
					$gps_N = $arStoreMap[1];
					
					if ($gps_S && $gps_N) {
						$mapLAT += $gps_S;
						$mapLON += $gps_N;

						$html = '<div class="pane-info-wrapper p p--24"><div class="pane-info line-block line-block--gap line-block--gap-20 line-block--align-flex-start line-block--flex-wrap line-block--justify-center">';
						if ($templateData['PREVIEW_PICTURE']) {
							$html .= '<div class="pane-info__image">'
												.'<div class="pane-info__image-wrapper relative image-rounded-x overflow-block">'
													.'<img class="pane-info__image-img img" data-src="" src="'.CFile::GetPath($templateData['PREVIEW_PICTURE']['ID']).'" alt="'.$arResult['NAME'].'" title="'.$arResult['NAME'].'" decoding="async" loading="lazy">'
												.'</div>'
											.'</div>';
						}
						$html .= '<div class="body-info flex-1">';

						if (is_array($arResult['IBLOCK_SECTION_ID']) || is_array($arResult['DETAIL_PAGE_URL'])) {
							if (is_array($arResult['IBLOCK_SECTION_ID'])) {
								$firstKey = array_keys($arResult['IBLOCK_SECTION_ID'])[0];
								if(isset($arSections[$arResult['IBLOCK_SECTION_ID'][$firstKey]]) && $arSections[$arResult['IBLOCK_SECTION_ID'][$firstKey]]['NAME']){
									$html .= '<div class="section_name font_13 secondary-color">'.$arSections[$arResult['IBLOCK_SECTION_ID'][$firstKey]]['NAME'].'</div>';
								}
							}
							if (is_array($arResult['DETAIL_PAGE_URL'])) {
								$firstKey = array_keys($arResult['DETAIL_PAGE_URL'])[0];
								$html .= '<div class="title font_16 fw-500">'.'<div class="name color_222">'.$arResult['NAME'].'</div></div>';
								if (isset($templateData['MAP_DOP_INFO']) && $templateData['MAP_DOP_INFO']['TEXT']) {
									$html .= '<div class="info font_16 secondary-color">'.$templateData['MAP_DOP_INFO']['TEXT'].'</div>';
								}
							}
						} elseif ($arResult['IBLOCK_SECTION_ID']) {
							if (
								isset($arResult['SECTION']) && 
								$arResult['SECTION']['PATH']
							) {
								$html .= '<div class="section_name font_13 secondary-color">'.$arResult['SECTION']['PATH'][0]['NAME'].'</div>';
							}
							$html .= '<div class="title font_16 fw-500 mt mt--6"><div class="name color_222">'.$arResult['NAME'].'</div></div>';
							if (isset($templateData['MAP_DOP_INFO']['TEXT']) && $templateData['MAP_DOP_INFO']['TEXT']) {
								$html .= '<div class="info font_16 secondary-color">'.$templateData['MAP_DOP_INFO']['TEXT'].'</div>';
							}
						}
		
						
						$html .= '</div></div></div>';
						
						$arPlacemarks[] = [
							"ID" => $arResult["ID"],
							"LAT" => $gps_S,
							"LON" => $gps_N,
							"TEXT" => $html,
							"HTML" => $html
						];
					}
				}

				$arShop["PLACEMARKS"] = $arPlacemarks;
				$arShop["POINTS"] = [
					"LAT" => $mapLAT,
					"LON" => $mapLON,
				];
				?>
				<?if ($arShop['PLACEMARKS']):?>
					<?if ($arParams['MAP_TYPE'] == 'GOOGLE'):?>
						<?$APPLICATION->IncludeComponent(
							"bitrix:map.google.view",
							"map",
							Array(
								"API_KEY" => \Bitrix\Main\Config\Option::get('fileman','google_map_api_key',''),
								"COMPONENT_TEMPLATE" => "map",
								"COMPOSITE_FRAME_MODE" => "A",
								"COMPOSITE_FRAME_TYPE" => "AUTO",
								"CONTROLS" => array(0=>"ZOOM",1=>"SMALL_ZOOM_CONTROL",),
								"INIT_MAP_TYPE" => "ROADMAP",
								"MAP_DATA" => serialize(array("google_lat" => $arShop["POINTS"]["LAT"], "google_lon" => $arShop["POINTS"]["LON"], "google_scale" => 20, "PLACEMARKS" => $arShop["PLACEMARKS"])),
								"MAP_HEIGHT" => "500",
								"MAP_ID" => "",
								"MAP_WIDTH" => "100%",
								"OPTIONS" => array(0=>"ENABLE_DBLCLICK_ZOOM",1=>"ENABLE_DRAGGING",),
								"ZOOM_BLOCK" => array("POSITION"=>"right center",)
							),
							false,
							Array(
									'HIDE_ICONS' => 'Y'
							)
						);?>
					<?else:?>
						<?$APPLICATION->IncludeComponent(
							"bitrix:map.yandex.view",
							"map",
							Array(
								"API_KEY" => \Bitrix\Main\Config\Option::get('fileman','yandex_map_api_key',''),
								"COMPONENT_TEMPLATE" => "map",
								"COMPOSITE_FRAME_MODE" => "A",
								"COMPOSITE_FRAME_TYPE" => "AUTO",
								"CONTROLS" => array(0=>"ZOOM",1=>"SMALLZOOM",3=>"TYPECONTROL",4=>"SCALELINE",),
								"INIT_MAP_TYPE" => "ROADMAP",
								"KEY" => "AKk9BlwBAAAAcf5CSgMAHyfAq9knnHW9nsNrwnKOBpJ8-FUAAAAAAAAAAABE8lP1ifeROCbNOEGuF0oRi1P0xQ==",
								"MAP_DATA" => serialize(array("yandex_lat" => $arShop["POINTS"]["LAT"], "yandex_lon" => $arShop["POINTS"]["LON"], "yandex_scale" => 15, "PLACEMARKS" => $arShop["PLACEMARKS"])),
								"MAP_HEIGHT" => "500",
								"MAP_ID" => "",
								"MAP_WIDTH" => "100%",
								"OPTIONS" => array(0=>"ENABLE_DBLCLICK_ZOOM",1=>"ENABLE_DRAGGING",),
								"ZOOM_BLOCK" => array("POSITION"=>"right center",)
							),
							false,
							Array(
								'HIDE_ICONS' => 'Y'
							)
						);?>
					<?endif;?>
				<?endif;?>
			</div>
		<?$html_map = trim(ob_get_clean());?>
	<?endif;?>
	
	<?if ($html_map):?>
		<?if ($bTab):?>
			<?if (!isset($bShow_map)):?>
				<?$bShow_map = true;?>
			<?else:?>
				<div class="tab-pane ordered-block map<?=(!($iTab++) ? ' active' : '');?>" id="map">
					<div class="map-view outer-rounded-x overflow-block">
						<?=$html_map;?>
					</div>
				</div>
			<?endif;?>
		<?else:?>
			<div class="detail-block ordered-block map contacts-page-map-top" id="map">
				<?TSolution\Template\Epilog\Blocks::showBlockTitle($arParams["~T_MAP"]);?>
				<div class="map-view outer-rounded-x overflow-block">
					<?=$html_map;?>
				</div>
			</div>
		<?endif;?>
	<?endif;?>
<?endif;?>