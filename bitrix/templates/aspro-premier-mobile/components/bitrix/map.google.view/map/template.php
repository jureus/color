<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();
//$this->setFrameMode(true);
global $APPLICATION;

$arThemeValues = TSolution::GetFrontParametrsValues(SITE_ID);
$isBaseCustom = $arThemeValues['BASE_COLOR'] == 'CUSTOM';
if ($isBaseCustom) {
	$baseColor = (strpos($arThemeValues['BASE_COLOR_CUSTOM'], '#') === false ? '#' : '').$arThemeValues['BASE_COLOR_CUSTOM'];
} else {
	$arBaseColors = TSolution::$arParametrsList['MAIN']['OPTIONS']['BASE_COLOR']['LIST'];
	$baseColor = $arBaseColors[$arThemeValues['BASE_COLOR']]['COLOR'];
}

if (!$baseColor) {
	$baseColor = '#365edc';
}

$frame = $this->createFrame()->begin('');
$frame->setAnimation(true);
$arTransParams = array(
	'INIT_MAP_TYPE' => $arParams['INIT_MAP_TYPE'],
	'INIT_MAP_LON' => $arResult['POSITION']['google_lon'],
	'INIT_MAP_LAT' => $arResult['POSITION']['google_lat'],
	'INIT_MAP_SCALE' => $arResult['POSITION']['google_scale'],
	'MAP_WIDTH' => $arParams['MAP_WIDTH'],
	'MAP_HEIGHT' => $arParams['MAP_HEIGHT'],
	'CONTROLS' => $arParams['CONTROLS'],
	'OPTIONS' => $arParams['OPTIONS'],
	'MAP_ID' => $arParams['MAP_ID'],
	'API_KEY' => $arParams['API_KEY'],
);

if ($arParams['DEV_MODE'] == 'Y'){
	$arTransParams['DEV_MODE'] = 'Y';
	if ($arParams['WAIT_FOR_EVENT'])
		$arTransParams['WAIT_FOR_EVENT'] = $arParams['WAIT_FOR_EVENT'];
}
$arParams["CLICKABLE"] = ( $arParams["CLICKABLE"] ? $arParams["CLICKABLE"] : "Y" );?>
	<div class="module-map">
		<div class="map-wr module-contacts-map-layout">
			<?$APPLICATION->IncludeComponent('bitrix:map.google.system', '.default', $arTransParams, false, array('HIDE_ICONS' => 'Y'));?>
		</div>
	</div>
<?$APPLICATION->AddHeadScript( $this->__folder.'/markerclustererplus.min.js', true )?>
<?//$APPLICATION->AddHeadScript( $this->__folder.'/infobox.js', true )?>
<script>
	if (!window.BX_GMapAddPlacemark_){
		window.BX_GMapAddPlacemark_ = function(markers, bounds, arPlacemark, map_id, clickable){
			var map = GLOBAL_arMapObjects[map_id];
			if (null == map) {
				return false;
			}

			if (!arPlacemark.LAT || !arPlacemark.LON) {
				return false;
			}

			var pt = new google.maps.LatLng(arPlacemark.LAT, arPlacemark.LON);
			bounds.extend(pt);

			var template = '<svg width="40" height="48" class="marker dynamic" viewBox="0 0 40 48" fill="none" xmlns="http://www.w3.org/2000/svg"><path class="fill-theme-svg" d="M32.2853 29.251C34.6044 26.4747 36 22.9003 36 19C36 10.1634 28.8366 3 20 3C11.1634 3 4 10.1634 4 19C4 22.9003 5.39559 26.4747 7.71465 29.251C7.94401 29.5256 8.18261 29.7926 8.42956 30.0511L20.0006 43L31.5819 30.039C31.8211 29.7882 32.0522 29.5296 32.2748 29.2636L32.2853 29.251Z" fill="#13B3F8"/><path d="M33.436 30.2133L33.4366 30.2126C35.9726 27.1766 37.5 23.2647 37.5 19C37.5 9.33502 29.665 1.5 20 1.5C10.335 1.5 2.5 9.33502 2.5 19C2.5 23.2647 4.02743 27.1766 6.56344 30.2126L6.56346 30.2126C6.80871 30.5062 7.06363 30.7919 7.32734 31.0687L18.8821 43.9995L20.0006 45.2512L21.1191 43.9995L32.6846 31.0562C32.94 30.7875 33.187 30.5108 33.425 30.2264L33.4255 30.2258L33.436 30.2133Z" stroke="white" stroke-opacity="0.48" stroke-width="3"/><circle cx="20" cy="19" r="6" fill="white"/></svg>';

			var markerSVG = template.replace('{{ color }}', '<?=$baseColor?>').replace('#', '%23');

			var icon = {
				anchor: new google.maps.Point(20, 48),
				url: 'data:image/svg+xml;utf-8, ' + markerSVG
			}
			
			var obPlacemark = new google.maps.Marker({
				'position': pt,
				'map': map,
				'icon': icon,
				'clickable': (clickable == "Y" ? true : false),
				// 'title': arPlacemark.TEXT || arPlacemark.HTML,
				'zIndex': 5,
				'html': arPlacemark.TEXT || arPlacemark.HTML
			});
			markers.push(obPlacemark);
			
			var infowindow = new google.maps.InfoWindow({
				content: arPlacemark.TEXT || arPlacemark.HTML
			});
			
			obPlacemark.addListener("click", function(){
				if (null != window['__bx_google_infowin_opened_' + map_id]) {
					window['__bx_google_infowin_opened_' + map_id].close();
				}
				infowindow.open(map, obPlacemark);

				window['__bx_google_infowin_opened_' + map_id] = infowindow;
			});

			google.maps.event.addListener(obPlacemark, 'mouseover', function() {
				obPlacemark.set("opacity","0.9");
			});

			google.maps.event.addListener(obPlacemark, 'mouseout', function() {
				obPlacemark.set("opacity","1");
			});

			if (
				BX.type.isNotEmptyString(arPlacemark.TEXT) 
				|| BX.type.isNotEmptyString(arPlacemark.HTML)
			) {
				obPlacemark.infowin = new google.maps.InfoWindow({
					content: "Loading..."
				});
				
			}

			return obPlacemark;
		}
	}

	if (null == window.BXWaitForMap_view){
		function BXWaitForMap_view(map_id){
			if (null == window.GLOBAL_arMapObjects)
				return;
		
			if (window.GLOBAL_arMapObjects[map_id])
				window['BX_SetPlacemarks_' + map_id]();
			else
				setTimeout('BXWaitForMap_view(\'' + map_id + '\')', 300);
		}
	}
</script>
<?if (is_array($arResult['POSITION']['PLACEMARKS']) && ($cnt = count($arResult['POSITION']['PLACEMARKS']))):?>
	<script type="text/javascript">
		function BX_SetPlacemarks_<?echo $arParams['MAP_ID']?>(){
			var markers = [];
			bounds = new google.maps.LatLngBounds();
			<?for($i = 0; $i < $cnt; $i++):?>
				BX_GMapAddPlacemark_(markers, bounds, <?echo CUtil::PhpToJsObject($arResult['POSITION']['PLACEMARKS'][$i])?>, '<?echo $arParams['MAP_ID']?>', '<?=$arParams["CLICKABLE"];?>');
			<?endfor;?>
			<?if( $arParams["ORDER"] != "Y" ){?>
				/*cluster icon*/
				map = window.GLOBAL_arMapObjects['<?echo $arParams['MAP_ID']?>'];

				var template = ['<svg xmlns=\'http://www.w3.org/2000/svg\' width=\'56\' height=\'56\' viewBox=\'0 0 56 56\'>',
							"<defs><style>.cls-cluster, .cls-cluster3 {fill: %23fff;}.cls-cluster {opacity: 0.5;}</style></defs>",
							"<circle class='cls-cluster' cx='28' cy='28' r='28'/>",
							"<circle class='cls-cluster2' cx='28' cy='28' r='25' fill='{{ color }}'/>",
							"<circle class='cls-cluster3' cx='28' cy='28' r='18'/>",
						"</svg>"].join('');

				var markerSVG = template.replace('{{ color }}', '<?=$baseColor?>').replace('#', '%23');

				var clusterOptions = {
					zoomOnClick: true,
					averageCenter: true,
					clusterClass: 'cluster',
					styles: [{
						url: 'data:image/svg+xml;utf-8,' + markerSVG,
						height: 56, 
						width: 56,
						textColor: '#333',
						textSize: 13,
						lineHeight: '56px'
						// fontFamily: 'Ubuntu'
					}]
				}
				var markerCluster = new MarkerClusterer(map, markers, clusterOptions);
			
				center = bounds.getCenter();
				<?if ( $cnt > 1 ){?>
					map.fitBounds(bounds);
				<?} else {?>
					map.setCenter({lat: +<?=$arResult['POSITION']['PLACEMARKS'][0]['LAT'];?>, lng: +<?=$arResult['POSITION']['PLACEMARKS'][0]['LON'];?>});
					map.setZoom(17);
				<?}?>
			<?}?>
			
			/*reinit map*/
			//google.maps.event.trigger(map,'resize');
		}

		function BXShowMap_<?echo $arParams['MAP_ID']?>() {
			BXWaitForMap_view('<?echo $arParams['MAP_ID']?>');
		}

		BX.ready(BXShowMap_<?echo $arParams['MAP_ID']?>);

		$(document).ready(function(){
			let t = setInterval(
				function(){
					if (
						typeof window.GLOBAL_arMapObjects === 'object' &&
						window.GLOBAL_arMapObjects
					) {
						clearInterval(t);

						var map = window.GLOBAL_arMapObjects['<?echo $arParams['MAP_ID']?>'];
						$('.contacts-list__item .show_on_map > span,.stores-list__item.show_on_map').on('click', function(){
							var arCoordinates = $(this).data('coordinates').split(',');
							
							$('.contacts__tabs .tabs .nav-tabs li a[href="#map"]').trigger('click');

							if ($('.contacts__map').length) {
								scrollToBlock($('.contacts__map'));
							}
							
							map.setCenter( new google.maps.LatLng( arCoordinates[0], arCoordinates[1] ) );
							map.setZoom(<?=$arResult['POSITION']['google_scale']?>);
						});
					}
				}, 100
			);
        });
	</script>
<?endif;?>