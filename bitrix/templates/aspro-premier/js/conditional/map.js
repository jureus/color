if (typeof BX.Aspro.Map === 'undefined') {
	BX.namespace('Aspro.Map');

	BX.Aspro.Map = {
		openFullsreenMap: (element) => {
			element = (typeof element === 'object' && element && element instanceof Node) ? element : document.querySelector(element);
			if (element) {
				if (element.classList.contains('closer')) {
					return;
				}
			
				const currentMap = element.closest('.bx-map-view-layout');
				if (currentMap) {
					currentMap.querySelector('.map-mobile-opener')?.classList.add('closer');

					const mapId = (currentMap.querySelector('.bx-yandex-map') || currentMap.querySelector('.bx-google-map'))?.getAttribute('id');
					if (mapId) {
						window.openedYandexMapFrame = mapId;						
						if (!document.querySelector('div[data-mapId="' + mapId + '"]')) {
							const mapContainer = BX.create({
								tag: 'div',
								attrs: {
									'data-mapId': mapId,
								}
							});

							currentMap.parentNode.insertBefore(mapContainer, currentMap.nextSibling)
						}
					}
				
					let addClass = '';
					if (element.closest('.contacts-page-map-top')) {
						addClass += ' contacts-map-top-frame ';
					}
				
					let yandexMapFrame = BX.create({
						tag: 'div',
						attrs: {
							class: 'yandex-map__frame filter-none' + addClass,
						},
						children: [
							currentMap,
						],
					});

					let layout = document.querySelector('.layout__right-column > .body') || document.querySelector('.layout');
					if (layout) {
						layout.append(yandexMapFrame);
					}
				
					if (typeof map === 'object' && map !== null && 'container' in map) {
						window.map.container.fitToViewport();
					}
				}
			}
		},

		closeFullscreenMap: () => {
			const yandexMapFrame = document.querySelector('.yandex-map__frame');
			if (yandexMapFrame) {
				const currentMap = yandexMapFrame.querySelector('.bx-map-view-layout');
				if (currentMap) {
					currentMap.querySelector('.map-mobile-opener')?.classList.remove('closer');

					BX.Aspro.Map.closeBaloons();
					
					if (window.openedYandexMapFrame) {
						const yandexMapContainer = document.querySelector('div[data-mapId="' + window.openedYandexMapFrame + '"]');
						if (yandexMapContainer) {
							yandexMapContainer.append(currentMap);
						}
					}
			
					yandexMapFrame.remove();
			
					if (typeof map === 'object' && map !== null && 'container' in map) {
						window['map'].container.fitToViewport();
					}
				}
			}
		},

		closeBaloons:function() {
			document.querySelectorAll('.ymaps-b-balloon__close').forEach((button) => {
				BX.fireEvent(button, 'click');
			});

			document.querySelectorAll('.gm-style .gm-style-iw-c .gm-style-iw-chr button').forEach((button) => {
				BX.fireEvent(button, 'click');
			});
		},
	};

	BX.bindDelegate(
		document,
		'click',
		{
			class: 'map-mobile-opener',
		},
		function() {
			if (this.classList.contains("closer")) {
				BX.Aspro.Map.closeFullscreenMap();
			}
			else {
				BX.Aspro.Map.openFullsreenMap(this);
			}
		}
	);

	BX.addCustomEvent('onWindowResize', function (eventdata) {
		if (window.matchMedia('(min-width:768px)').matches) {
			BX.Aspro.Map.closeFullscreenMap();
		}
	});
}
