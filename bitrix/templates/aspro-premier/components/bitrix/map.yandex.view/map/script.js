BX.Aspro.Loader.addExt('map');

window.BX_YMapAddPlacemark = function(map, arPlacemark, isClustered){
	if (null == map)
		return false;

	if(!arPlacemark.LAT || !arPlacemark.LON)
		return false;

	var props = {};

	
	if (null != arPlacemark.TEXT && arPlacemark.TEXT.length > 0)
	{
		var value_view = '';

		if (arPlacemark.TEXT.length > 0)
		{
			var rnpos = arPlacemark.TEXT.indexOf("\n");
			value_view = rnpos <= 0 ? arPlacemark.TEXT : arPlacemark.TEXT.substring(0, rnpos);
		}

		props.balloonContent = arPlacemark.TEXT.replace(/\n/g, '<br />');
		props.hintContent = value_view;
	}

	if (null != arPlacemark.HTML && arPlacemark.HTML.length > 0)
	{
		props.balloonContent = arPlacemark.HTML;
	}

	var option = {
		item: arPlacemark.ITEM_ID,
		// hideIconOnBalloonOpen: false,
		hasHint: false,
		// hasBalloon: false,
	};
	
	if(arAsproOptions['THEME']['DEFAULT_MAP_MARKET'] != 'Y')
	{
		var markerSVG = ymaps.templateLayoutFactory.createClass('<svg width="40" height="48" class="marker dynamic" viewBox="0 0 40 48" fill="none" xmlns="http://www.w3.org/2000/svg"><path class="fill-theme-svg" d="M32.2853 29.251C34.6044 26.4747 36 22.9003 36 19C36 10.1634 28.8366 3 20 3C11.1634 3 4 10.1634 4 19C4 22.9003 5.39559 26.4747 7.71465 29.251C7.94401 29.5256 8.18261 29.7926 8.42956 30.0511L20.0006 43L31.5819 30.039C31.8211 29.7882 32.0522 29.5296 32.2748 29.2636L32.2853 29.251Z" fill="#13B3F8"/><path d="M33.436 30.2133L33.4366 30.2126C35.9726 27.1766 37.5 23.2647 37.5 19C37.5 9.33502 29.665 1.5 20 1.5C10.335 1.5 2.5 9.33502 2.5 19C2.5 23.2647 4.02743 27.1766 6.56344 30.2126L6.56346 30.2126C6.80871 30.5062 7.06363 30.7919 7.32734 31.0687L18.8821 43.9995L20.0006 45.2512L21.1191 43.9995L32.6846 31.0562C32.94 30.7875 33.187 30.5108 33.425 30.2264L33.4255 30.2258L33.436 30.2133Z" stroke="white" stroke-opacity="0.48" stroke-width="3"/><circle cx="20" cy="19" r="6" fill="white"/></svg>');

		option.iconImageSize = [40, 48];
		option.iconLayout = markerSVG;
	}
	
	var obPlacemark = new ymaps.Placemark(
		[arPlacemark.LAT, arPlacemark.LON],
		props,
		option,
		{balloonCloseButton: true}
	);

	if(!isClustered) { map.geoObjects.add(obPlacemark); }

	return obPlacemark;
}

if (!window.BX_YMapAddPolyline)
{
	window.BX_YMapAddPolyline = function(map, arPolyline)
	{
		if (null == map)
			return false;

		if (null != arPolyline.POINTS && arPolyline.POINTS.length > 1)
		{
			var arPoints = [];
			for (var i = 0, len = arPolyline.POINTS.length; i < len; i++)
			{
				arPoints.push([arPolyline.POINTS[i].LAT, arPolyline.POINTS[i].LON]);
			}
		}
		else
		{
			return false;
		}

		var obParams = {clickable: true};
		if (null != arPolyline.STYLE)
		{
			obParams.strokeColor = arPolyline.STYLE.strokeColor;
			obParams.strokeWidth = arPolyline.STYLE.strokeWidth;
		}
		var obPolyline = new ymaps.Polyline(
			arPoints, {balloonContent: arPolyline.TITLE}, obParams
		);

		map.geoObjects.add(obPolyline);

		return obPolyline;
	}
}