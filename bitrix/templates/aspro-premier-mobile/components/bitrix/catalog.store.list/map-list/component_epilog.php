<?
// if (empty($templateData['MAP_ITEMS'])) return;

$arShop = TSolution\Functions::prepareShopListArray($templateData['MAP_ITEMS'], $arParams);
$bToggleMapItems = $arParams['VIEW_TYPE'] === 'ABSOLUTE';
$bWide = $arParams['WIDE'] === 'Y';
$bOffset = $arParams['OFFSET'] === 'Y';
?>
        <div class="map-view relative outer-rounded-x overflow-block<?=$bToggleMapItems ? '' : ' flex-1';?>">
			<?$dynamicArea = new \Bitrix\Main\Composite\StaticArea('shops-map-block');?>
				<?if ($arParams["MAP_TYPE"] == 1):?>
					<?$APPLICATION->IncludeComponent(
						"bitrix:map.google.view",
						"map",
						array(
							"INIT_MAP_TYPE" => "ROADMAP",
							"MAP_DATA" => serialize(array(
								"google_lat" => $arShop["POINTS"]["LAT"], 
								"google_lon" => $arShop["POINTS"]["LON"], 
								"google_scale" => 16, 
								"PLACEMARKS" => $arShop["PLACEMARKS"],
							)),
							"MAP_WIDTH" => "100%",
							"MAP_HEIGHT" => "528",
							"CONTROLS" => array(
									0 => "SMALL_ZOOM_CONTROL",
									1 => "TYPECONTROL",
							),
							"OPTIONS" => array(
								0 => "ENABLE_DBLCLICK_ZOOM",
								1 => "ENABLE_DRAGGING",
							),
							"MAP_ID" => "",
							"ZOOM_BLOCK" => array(
								"POSITION" => "right center",
							),
							"COMPONENT_TEMPLATE" => "map",
							"API_KEY" => \Bitrix\Main\Config\Option::get('fileman', 'google_map_api_key', ''),
							"COMPOSITE_FRAME_MODE" => "A",
							"COMPOSITE_FRAME_TYPE" => "AUTO"
						),
						false, array("HIDE_ICONS" =>"Y")
					);?>
				<?else:?>
					<?$APPLICATION->IncludeComponent(
						"bitrix:map.yandex.view",
						"map",
						array(
							"INIT_MAP_TYPE" => "ROADMAP",
							"MAP_DATA" => serialize(array(
								"yandex_lat" => $arShop["POINTS"]["LAT"], 
								"yandex_lon" => $arShop["POINTS"]["LON"], 
								"yandex_scale" => 17, 
								"PLACEMARKS" => $arShop["PLACEMARKS"],
							)),
							"MAP_WIDTH" => "100%",
							"MAP_HEIGHT" => "528",
							"CONTROLS" => array(
								0 => "ZOOM",
								1 => "SMALLZOOM",
								2 => "TYPECONTROL",
							),
							"OPTIONS" => array(
								0 => "ENABLE_DBLCLICK_ZOOM",
								1 => "ENABLE_DRAGGING",
							),
							"MAP_ID" => "",
							"ZOOM_BLOCK" => array(
								"POSITION" => "right center",
							),
							"COMPONENT_TEMPLATE" => "map",
							"API_KEY" => \Bitrix\Main\Config\Option::get('fileman', 'yandex_map_api_key', ''),
							"COMPOSITE_FRAME_MODE" => "A",
							"COMPOSITE_FRAME_TYPE" => "AUTO"
						),
						false, array("HIDE_ICONS" =>"Y")
					);?>
				<?endif;?>
			<?$dynamicArea->finishDynamicArea();;?>
		</div>

      <?if (!$bToggleMapItems):?>
				</div>
			<?endif;?>

		</div> <? //.maxwidth-theme?>
	</div> <? //.map-wrapper?>
</div> <? //.map-list?>
<style>.ajax-container.ajax-container--map {--loaded: 1;}</style>