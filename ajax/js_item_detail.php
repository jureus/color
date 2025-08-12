<?
use \Bitrix\Main\Loader;

include_once('const.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/prolog_before.php');

// need for solution class and variables
if (!include_once($_SERVER['DOCUMENT_ROOT'].SITE_TEMPLATE_PATH.'/vendor/php/solution.php')) {
	return false;
}

$context = \Bitrix\Main\Application::getInstance()->getContext();
$request = $context->getRequest();
$arPost = $request->getPostList()->toArray();

global $APPLICATION;
$arPost = $APPLICATION->ConvertCharsetArray($arPost, 'UTF-8', LANG_CHARSET);

if (!strlen($arPost["SITE_ID"])) {
	$arPost["SITE_ID"] = SITE_ID;
}

$bDetail = $arPost["IS_DETAIL"] === 'Y';

if($arPost["PARAMS"]){
	$arPropsTmp = [];
	foreach ($arPost as $key => $value) {
		if (strpos($key, 'PROP_') !== false) {
			$arPropsTmp[$key] = $value;
		}
	}
	$arSelectedProps = json_encode($arPropsTmp);

	if (!$arPost["PARAMS"]['ADD_PICT_PROP']) {
		$arPost["PARAMS"]['ADD_PICT_PROP'] = 'MORE_PHOTO';
	}

	$obSKU = new TSolution\SKU($arPost["PARAMS"]);
	$obSKU->getTreePropsByFilter([
		'=IBLOCK_ID' => $arPost['SKU_IBLOCK_ID'],
		'CODE' => $arPost["PARAMS"]['SKU_TREE_PROPS']
	]);

	$bCatalogSKU = $arPost['PARAMS']['USE_CATALOG_SKU'];

	$arSelect = array("ID", "IBLOCK_ID", "NAME");
	/* select prices */
	if (TSolution::isSaleMode() && $arPost["PRICE_PARAMS"]["PRICE_CODE"]) {
		$arPricesIDs = TSolution\Product\Price::getPricesID($arPost["PRICE_PARAMS"]["PRICE_CODE"], true);
		if ($arPricesIDs) {
			foreach ($arPricesIDs as $priceID) {
				$arSelect[] = "CATALOG_GROUP_".$priceID;
			}
		} else {
			$arSelect[] = "CATALOG_QUANTITY";
		}
	}
	/**/

	$arFilter = [
		'PROPERTY_CML2_LINK' => $arPost['ID'],
		'ACTIVE' => 'Y',
		'IBLOCK_ID' => $arPost['SKU_IBLOCK_ID']
	];
	if ($arPost["OFFERS_ID"] && is_array($arPost["OFFERS_ID"])) {
		$arFilter['ID'] = $arPost["OFFERS_ID"];
	}

	$obSKU->getItemsByFilter($arFilter, $arSelect);

	$obSKU->getItemsProps($arPost['SKU_IBLOCK_ID']);

	// set only existed values for props
	$obSKU->getNeedValues(false); // without OFFERS field
	$obSKU->getPropsValue();
	$obSKU->getMatrix();


	if (TSolution::isSaleMode() && $arPost["PRICE_PARAMS"]["PRICE_CODE"]) {
		$obSKU->getCatalogPricesType($arPost["PRICE_PARAMS"]["PRICE_CODE"]);
		$obSKU->setCatalogPrices();
	}

	/* get element */
	$arElement = TSolution\Cache::CIBlockElement_GetList(
		[
			"CACHE" => [
				"TAG" => TSolution\Cache::GetIBlockCacheTag($arPost['IBLOCK_ID']),
				'MULTI' => 'N'
			]
		],
		[
			'ID' => $arPost['ID'],
			'ACTIVE' => 'Y'
		],
		false,
		false,
		[
			'ID',
			'NAME',
			'IBLOCK_ID',
			'PREVIEW_PICTURE',
			'DETAIL_PICTURE',
			'DETAIL_PAGE_URL',
			'PROPERTY_'.$arPost["PARAMS"]['ADD_PICT_PROP'],
			'PROPERTY_HIT',
			'PROPERTY_SALE_TEXT'
		]
	);

	if (
		(!$bDetail && ($arElement['DETAIL_PICTURE'] && $arElement['PREVIEW_PICTURE'])) ||
		(!$arElement['DETAIL_PICTURE'] && $arElement['PREVIEW_PICTURE'])
	) {
		$arElement['DETAIL_PICTURE'] = $arElement['PREVIEW_PICTURE'];
	}
	if ($arElement['PROPERTY_'.$arPost["PARAMS"]['ADD_PICT_PROP'].'_VALUE']) {
		$arElement['PROPERTIES'][$arPost["PARAMS"]['ADD_PICT_PROP']]['PROPERTY_TYPE'] = 'F';
		foreach ((array)$arElement['PROPERTY_'.$arPost["PARAMS"]['ADD_PICT_PROP'].'_VALUE'] as $value) {
			$arElement['PROPERTIES'][$arPost["PARAMS"]['ADD_PICT_PROP']]['VALUE'][] = $value;
		}
	}
	/* */

	$arItems = [];
	$bShowCompare = $arPost['PARAMS']['DISPLAY_COMPARE'] != 'false';
	$bShowFavorit = $arPost['PARAMS']['SHOW_FAVORITE'] == 'Y';

	// remove FV_ from IMG_PARAMS
	if ($arPost['PARAMS']['SHOW_GALLERY'] !== 'Y' && $arPost['IMG_PARAMS']) {
		$arImgParams = $arPost['IMG_PARAMS'];
		$arPost['IMG_PARAMS'] = [];
		foreach ($arImgParams as $key => $value) {
			$arPost['IMG_PARAMS'][str_replace('FV_', '', $key)] = $value;
		}
	}

	foreach ($obSKU->items as $arItem) {
		if ($arElement['DETAIL_PAGE_URL']) {
			$arItem['DETAIL_PAGE_URL'] = $arElement['DETAIL_PAGE_URL'];
			if ($arPost["OID"]) {
				$arItem['DETAIL_PAGE_URL'] .= '?'.$arPost["OID"].'='.$arItem['ID'];
			}
		}

		if ($arPost['PRICE_PARAMS']['PARAMS']['IS_GIFT']) {
			foreach ($arItem['PRICES'] as $priceCode => $value) {
				$arItem['PRICES'][$priceCode]['DISCOUNT_VALUE'] = $arItem['PRICES'][$priceCode]['DISCOUNT_DIFF'];
				$arItem['PRICES'][$priceCode]['PRINT_DISCOUNT_VALUE'] = $arItem['PRICES'][$priceCode]['PRINT_DISCOUNT_DIFF'];
			}
		}

		$arItem['PRICES_HTML'] = TSolution\Product\Price::show(
			array_merge(
				(array)$arPost['PRICE_PARAMS'],
				[
					'ITEM' => $arItem,
					'SHOW_SCHEMA' => false,
					'RETURN' => true,
				]
			)
		);
		
		$pictureID = $arItem['PREVIEW_PICTURE'];
		if (!$pictureID && $arItem['DETAIL_PICTURE']) {
			$pictureID = $arItem['DETAIL_PICTURE'];
		}
		if ($pictureID) {
			$arItem['PICTURE_SRC'] = \CFile::GetPath($pictureID);
		}
		$bPreviewFromElement = false;
		if ($arElement['PREVIEW_PICTURE'] && !$pictureID) {
			$arItem['PREVIEW_PICTURE'] = $arElement['PREVIEW_PICTURE'];
			$bPreviewFromElement = true;
		}

		if ($arPost['PARAMS']['SHOW_GALLERY'] === 'Y') {
			if(!$bPreviewFromElement && $arItem["PREVIEW_PICTURE"]){
				if(!$bDetail){
					$arItem["DETAIL_PICTURE"] = $arItem["PREVIEW_PICTURE"];
				} else if(!$arItem["DETAIL_PICTURE"]) {
					$arItem["DETAIL_PICTURE"] = $arItem["PREVIEW_PICTURE"];
				}
			}

			$arOfferGallery = TSolution\Functions::getSliderForItem([
				'TYPE' => 'catalog_block',
				'PROP_CODE' => $arPost["PARAMS"]['ADD_PICT_PROP'],
				// 'ADD_DETAIL_SLIDER' => false,
				'ITEM' => $arItem,
				'PARAMS' => $arParams,
			]);

			$arItem['GALLERY'] = TSolution\Functions::getSliderForItem([
				'TYPE' => 'catalog_block',
				'PROP_CODE' => $arPost["PARAMS"]['ADD_PICT_PROP'],
				// 'ADD_DETAIL_SLIDER' => false,
				'ITEM' => $arElement,
				'PARAMS' => $arParams,
			]);

			$arItem['GALLERY'] = array_merge($arOfferGallery, $arItem['GALLERY']);

			if(!$bDetail)
				array_splice($arItem['GALLERY'], $arPost['MAX_GALLERY_ITEMS']);

			$arItem['GALLERY_HTML'] = TSolution\Product\Image::showImage(
				array_merge(
					(array)$arPost['IMG_PARAMS'],
					[
						'ITEM' => $arItem,
						'PARAMS' => $arPost['PARAMS'],
						'RETURN' => true
					]
				)
			);
		} else {
			$arItem['FAST_VIEW_HTML'] = TSolution\Product\Common::showFastView(
				array_merge(
					(array)$arPost['IMG_PARAMS'],
					[
						'ITEM' => $arItem,
						'PARAMS' => $arPost['PARAMS'],
						'RETURN' => true
					]
				)
			);
		}
		
		$arItem['ICONS_HTML'] = '';
		$arIconProps = $arPost['PARAMS']['ICONS_PROPS'] ?? [];
		if ($bShowFavorit) {
			$arItem['ICONS_HTML'] .= TSolution\Product\Common::getActionIcon(array_merge([
				'ITEM' => $arItem,
				'PARAMS' => $arPost['PARAMS'],
				'CATALOG_IBLOCK_ID' => $arItem['IBLOCK_ID'],
				'ITEM_ID' => $arItem['ID'],
			], $arIconProps));
		}
		
		if ($bShowCompare) {
			$arItem['ICONS_HTML'] .= TSolution\Product\Common::getActionIcon(array_merge([
				'ITEM' => TSolution::isSaleMode() ? $arItem : $arElement,
				'PARAMS' => $arPost['PARAMS'],
				'TYPE' => 'compare',
				'SVG_SIZE' => ['WIDTH' => 20,'HEIGHT' => 16],
				'CATALOG_IBLOCK_ID' => $arElement['IBLOCK_ID'],
				'ITEM_ID' => $arElement['ID'],
			], $arIconProps));
		}

		$arItem['BASKET_JSON'] = TSolution::getDataItem($arItem, false);
		if ($arItem['DETAIL_PAGE_URL']) {
			$arItem['BASKET_JSON']['DETAIL_PAGE_URL'] = $arItem['DETAIL_PAGE_URL'];
		}
		$arItem['OFFER_PROP'] = TSolution::PrepareItemProps($arItem['DISPLAY_PROPERTIES']);

		//unset HINT in prop if not show HINTS 
		if ($arItem['OFFER_PROP'] && $arPost['PARAMS']['SHOW_HINTS'] !== 'Y') {
			foreach ($arItem['OFFER_PROP'] as $key => $arProp) {
				if ($arProp['HINT']) {
					unset($arItem['OFFER_PROP'][$key]['HINT']);
				}
			}
		}

		$totalCount = TSolution\Product\Quantity::getTotalCount([
			'ITEM' => $arItem, 
			'PARAMS' => $arPost['PARAMS']
		]);
		$arItem['STATUS'] = TSolution\Product\Quantity::getStatus([
			'ITEM' => $arItem, 
			'PARAMS' => $arPost['PARAMS'],
			'TOTAL_COUNT' => $totalCount,
			'IS_DETAIL' => $bDetail,
		]);

		$arBasketConfig = TSolution\Product\Basket::getOptions(array_merge(
			(array)$arPost['BASKET_PARAMS'], 
			[
				'ITEM' => $arItem,
				'IS_OFFER' => true,
				'PARAMS' => $obSKU->config,
				'TOTAL_COUNT' => $totalCount,
				// 'ORDER_BTN' => ($arItem["DISPLAY_PROPERTIES"]["FORM_ORDER"]["VALUE_XML_ID"] == "YES"),
				'SHOW_COUNTER' => false,
			]
		));
		$arItem['BASKET_HTML'] = $arBasketConfig['HTML'];

		if ($bDetail) {
			$arItem['VIEWED_PARAMS'] = TSolution\Product\Common::getViewedParams([
				'ITEM' => $arItem,
			]);
		}

		$arItems[] = $arItem;
	}

	//remove CATALOG_* fields
	if ($arItems) {
		foreach ($arItems as $key => $arItem) {
			$arItemTmp = array_filter($arItem, function($key){
				return strpos($key, 'CATALOG_') === false;
			}, ARRAY_FILTER_USE_KEY);
			$arItems[$key] = $arItemTmp;
		}
	}
	
	?>
	<script>
		GetRowValues = function(arFilter, index)
		{
			var i = 0,
				j,
				arValues = [],
				boolSearch = false,
				boolOneSearch = true;

			if (0 === arFilter.length) {
				for (i = 0; i < obOffers.length; i++) {
					if (!BX.util.in_array(obOffers[i].TREE[index], arValues))
						arValues[arValues.length] = obOffers[i].TREE[index];
				}
				boolSearch = true;
			} else {
				for (i = 0; i < obOffers.length; i++) {
					boolOneSearch = true;
					for (j in arFilter) {
						if (arFilter[j]) {
							if (arFilter[j].toString() !== obOffers[i].TREE[j]) {
								boolOneSearch = false;
								break;
							}
						}
					}

					if (boolOneSearch) {
						if (!BX.util.in_array(obOffers[i].TREE[index], arValues))
							arValues[arValues.length] = obOffers[i].TREE[index];
						boolSearch = true;
					}
				}
			}
			return (boolSearch ? arValues : false);
		};

		ChangeInfo = function()
		{
			var i = 0,
				j,
				index = -1,
				compareParams,
				selectedValues = {},
				boolOneSearch = true;

			if ($(containerClass).data('selected')) {
				selectedValues = $(containerClass).data('selected');
			}

			for (i = 0; i < obOffers.length; i++) {
				boolOneSearch = true;
				for (j in selectedValues) {
					if (selectedValues[j]) {
						if (selectedValues[j].toString() !== obOffers[i].TREE[j]) {
							boolOneSearch = false;
							break;
						}
					}
				}
				if (boolOneSearch) {
					index = i;
					break;
				}
			}

			if (-1 < index) {
				UpdateStatus(index, '.js-replace-status:first');
				UpdateStatus(index, '.js-popup-block-adaptive .js-replace-status:first');
				UpdateArticle(index, '.js-replace-article:first');
				UpdateArticle(index, '.js-popup-block-adaptive .js-replace-article:first');
				UpdatePrice(index, '.js-popup-price:first');
				UpdatePrice(index, '.js-popup-block-adaptive .js-popup-price:first');
				UpdateItemInfoForBasket(index, '[data-item]:first');
				UpdateItemInfoForBasket(index, '.js-popup-block-adaptive [data-item]:first');
				UpdateBtnBasket(index, '.js-replace-btns:first');
				UpdateBtnBasket(index, '.js-popup-block-adaptive .js-replace-btns:first');
				UpdateProps(index);
				UpdateImages(index);
				UpdateSideIcons(index);
				UpdateLink(index);
				UpdateName(index, '.switcher-title:first');
				UpdateSKUBlocks(index);
				Add2Viewed(index);
				JItemActionBasket.markItems();
				JItemActionCompare.markItems();
				JItemActionFavorite.markItems();
				JItemActionSubscribe.markItems();
			}
		};

		Add2Viewed = function(index) {
			let viewedParams = obOffers[index]['VIEWED_PARAMS'];
			if (
				typeof viewedParams === 'object' &&
				viewedParams
			) {
				if (typeof JViewed === 'function') {
					JViewed.get().addProduct(
						viewedParams.ID,
						viewedParams
					);
				}
			}
		}

		UpdateName = function (index, selector)
		{
			const $node = wrapper.find(selector);
			if ($node.length && CheckWrapper($node)) {
				$node.text(obOffers[index]['NAME'])
			}
		}
		UpdateLink = function (index)
		{
			const $titleLink = wrapper.find('.js-popup-title:first')
			if ($titleLink.length && CheckWrapper($titleLink)) {
				let url = $titleLink.attr('href');
				const $detailBlock = wrapper.find('.detail-block');
				if (arAsproOptions['OID']) {
					const re = new RegExp('(' + arAsproOptions['OID'] + '=)' + '(\\d+)');
					if (url && !$detailBlock.length) {
						const matches = url.match(re);
						if (matches && matches.length === 3) {
							url = url.replace(matches[2], obOffers[index]['ID'])
							$titleLink.attr('href', url)
							if (wrapper.find('.image-list__link').length) {
								wrapper.find('.image-list__link').attr('href', url)
							}
						}

						const $moreLink = wrapper.find('.js-replace-more')
						if ($moreLink.length) {
							$moreLink.attr('href', url)
						}
						const data = wrapper.find('[data-item]:first').data('item');
						if (data) {
							data['DETAIL_PAGE_URL'] = url;
							wrapper.find('[data-item]:first').data('item', data)
						}

					} else {
						let href = window.location.href
						let matches = href.match(re);
						if (matches && matches.length === 3) {
							href = href.replace(matches[2], obOffers[index]['ID'])
						} else {
							let queryString = location.search;
							if (queryString) {
								matches = queryString.match(re);
								if (!matches) {
									queryString += '&'+arAsproOptions['OID']+'='+obOffers[index]['ID']
								}
							} else {
								queryString = '?'+arAsproOptions['OID']+'='+obOffers[index]['ID']
							}
							href = location.pathname+queryString;
						}
						history.replaceState(null, null, href);
					}
				}
			}
		}
		UpdateStatus = function (index, selector)
		{
			const $status = wrapper.find(selector);
			if ($status.length && CheckWrapper($status)) {
				let value = $status.closest('[data-value]').data('value');
				let code = $status.closest('[data-code]').data('code');
				let state = $status.closest('[data-state]').data('state');
				let $iconContainer = $status.closest('.status-container').find('.status__svg-icon');
				let $icon = $iconContainer.find('use');
				let xlink = '';

				$status.removeClass(state);

				if (obOffers[index]['STATUS']['NAME']) {
					const prevState = state;

					value = obOffers[index]['STATUS']['NAME'];
					state = obOffers[index]['STATUS']['CODE'];

					if ($icon.length) {
						$iconContainer.removeClass(prevState);
						xlink = $icon.attr('xlink:href').replace(prevState,  state);
					}
					
				}

				$status.html(value);
				$status.closest('[data-state]').data('state', state);
				$status.addClass(state);
				
				if ($icon.length) {
					$icon.attr('xlink:href', xlink)
					$iconContainer.addClass(state);
				}

				showItemStoresAmount();
			}
		}
		UpdateArticle = function (index, selector)
		{
			const $article = wrapper.find(selector);
			if ($article.length && CheckWrapper($article)) {
				let value = $article.data('value');
				if (obOffers[index]['DISPLAY_PROPERTIES']['CML2_ARTICLE'] && obOffers[index]['DISPLAY_PROPERTIES']['CML2_ARTICLE']['VALUE']) {
					value = obOffers[index]['DISPLAY_PROPERTIES']['CML2_ARTICLE']['VALUE'];
				}
				$article.text(value);
			}
		}
		UpdatePrice = function (index, selector)
		{
			const $price = wrapper.find(selector);
			if ($price.length && CheckWrapper($price)) {

				<?/* if $price is .line-block-item */?>
				if (obOffers[index]['PRICES_HTML']) {
					$price.parent('.line-block').removeClass('hidden');
				} else {
					$price.parent('.line-block').addClass('hidden');
				}

				$price.html(obOffers[index]['PRICES_HTML']);
			}
		}
		UpdateItemInfoForBasket = function (index, selector)
		{
			const $infoBasket = wrapper.find(selector);
			if($infoBasket.length && CheckWrapper($infoBasket)){
				$infoBasket
				.data('id', obOffers[index]['ID'])
				.data('item', obOffers[index]['BASKET_JSON']);
			}
			
		}
		UpdateBtnBasket = function (index, selector)
		{
			const $btn = wrapper.find(selector);
			if ($btn.length && CheckWrapper($btn)) {
				if (obOffers[index]['BASKET_HTML']) {
					$btn.closest('.js-btn-state-wrapper').removeClass('hidden');
					$btn.closest('.catalog-detail__cart').removeClass('hidden');
				} else {
					$btn.closest('.js-btn-state-wrapper').addClass('hidden');
					$btn.closest('.catalog-detail__cart').addClass('hidden');
				}

				$btn.html(obOffers[index]['BASKET_HTML']);

				if ($btn.closest('.catalog-detail__cell-block')) {
					if ($btn.closest('.catalog-detail__cell-block').find('>*:not(.hidden)').length) {
						$btn.closest('.catalog-detail__cell-block').closest('.grid-list__item').removeClass('hidden');
					} else {
						$btn.closest('.catalog-detail__cell-block').closest('.grid-list__item').addClass('hidden');
					}
				}
			}
		}
		UpdateProps = function (index)
		{
			const $props = wrapper.find('.js-offers-prop:first')
			if ($props.length && CheckWrapper($props)) {
				wrapper.find('.js-prop').remove();
				if (obOffers[index]['OFFER_PROP']) {
					if (!Object.keys(obOffers[index]['OFFER_PROP']).length) {
						return;
					}
					if (!window['propTemplate']) {
						let $clone = $props.clone()
						$clone.find('> *:not(:first-child)').remove()
						$clone.find('.js-prop-replace').removeClass('js-prop-replace').addClass('js-prop');
						$clone.find('.js-prop-title').text('#PROP_TITLE#')
						$clone.find('.js-prop-value').text('#PROP_VALUE#')
						$clone.find('.hint').remove()
						let cloneHtml = $clone.html()
						window['propTemplate'] = cloneHtml;
					}

					let html = '';
					for (let key in obOffers[index]['OFFER_PROP']) {
						let title = obOffers[index]['OFFER_PROP'][key]['NAME'];
						let value = obOffers[index]['OFFER_PROP'][key]['VALUE'];

						if (obOffers[index]['OFFER_PROP'][key]['HINT']) {
							title += '<div class="hint hint--down">'+
										'<span class="hint__icon rounded bg-theme-hover border-theme-hover bordered"><i>?</i></span>'+
										'<div class="tooltip">'+obOffers[index]['OFFER_PROP'][key]['HINT']+'</div>'+
									'</div>'
						}

						let str = window['propTemplate']
							.replace('#PROP_TITLE#', title)
							.replace('#PROP_VALUE#', value);

						html += str;
					}
					if (html) {
						$props[0].insertAdjacentHTML('beforeend', html);
					}
				}
			} 
		}
		UpdateImages = function (index)
		{
			if (wrapper.find('.js-detail-img').length) {
				UpdateDetailImages(index)
			} else {
				UpdateListImages(index)
			}
		}
		UpdateListImages = function (index)
		{
			let $img = wrapper.find('.js-replace-img')
			let $gallery = wrapper.find('.js-image-block')
			if ($gallery.length && CheckWrapper($gallery) && obOffers[index]['GALLERY_HTML']) {
				let sticker = $gallery.find('.sticker')
				if (sticker.length) {
					sticker.appendTo(wrapper.find('.js-config-img'))
				}
				$gallery.html($(obOffers[index]['GALLERY_HTML']).find('.js-image-block').html())
				$gallery.prepend(sticker)
			} else if ($img.length && CheckWrapper($img)) {
				let src = $img.data('js') ? $img.data('js') : $img.attr('src');
				if (obOffers[index]['PICTURE_SRC']) {
					src = obOffers[index]['PICTURE_SRC'];
				}
				$img.prop('src', src)
				
				//fast_view
				if (obOffers[index]['FAST_VIEW_HTML']) {
					wrapper.find('.btn-fast-view').html(obOffers[index]['FAST_VIEW_HTML']);
				}
			}
		}
		UpdateDetailImages = function (index)
		{
			let $gallery = wrapper.find('.js-detail-img')
			let $galleryThumb = wrapper.find('.js-detail-img-thumb')
			if ($gallery.length && CheckWrapper($gallery) && obOffers[index]['GALLERY']) {
				const mainSlider = $gallery.data('swiper')
				const countPhoto = obOffers[index]['GALLERY'].length
				const mainSlideClassList = $gallery.data('slideClassList');
				const slideHtml = [];
				const thumbsSlider = $galleryThumb.data('swiper');
				const thumbsSlideClassList = $galleryThumb.data('slideClassList');
				const slideThmbHtml = [];

				if(countPhoto > 0){
					for (let i in obOffers[index]['GALLERY']) {
						const image = obOffers[index]['GALLERY'][i]
						const title = (image['TITLE'] ? image['TITLE'] : obOffers[index]['NAME'])
						const alt = (image['ALT'] ? image['ALT'] : obOffers[index]['NAME'])
						if (typeof image === 'object') {
							slideHtml.push(
								'<div id="photo-'+i+'" class="' + mainSlideClassList + '">' + 
									'<a href="'+image['SRC']+'" data-fancybox="gallery" class="catalog-detail__gallery__link popup_link fancy fancy-thumbs" title="'+title+'">' + 
										'<img class="catalog-detail__gallery__picture" src="'+image['SRC']+'" alt="'+alt+'" title="'+title+'" />' +
									'</a>' +
								'</div>'
							);
						}
					}

					if ($galleryThumb.length) {						
						if (countPhoto > 1) {
							for (let i in obOffers[index]['GALLERY']) {
								const image = obOffers[index]['GALLERY'][i]
								const title = (image['TITLE'] ? image['TITLE'] : obOffers[index]['NAME'])
								const alt = (image['ALT'] ? image['ALT'] : obOffers[index]['NAME'])
								
								if (typeof image === 'object') {
									slideThmbHtml.push(
										'<div id="thumb-photo-'+i+'" class="' +(i == 0 ? "swiper-slide-thumb-active " : '')+ '' + thumbsSlideClassList + '">' +
											'<img class="gallery__picture rounded-x" src="'+image['SRC']+'" alt="'+alt+'" title="'+title+'" />' +
										'</div>' 
									);
								}
							}
						}
						$galleryThumb.attr('data-size', countPhoto)
					}

					wrapper.find('[itemprop="image"]').attr('href', obOffers[index]['GALLERY'][0]['SRC']);
				} else {
					slideHtml.push(
						'<div class="detail-gallery-big__item detail-gallery-big__item--big detail-gallery-big__item--no-image swiper-slide">' + 
							'<span data-fancybox="gallery" class="detail-gallery-big__link" >' + 
								'<img class="catalog-detail__gallery__picture" src="' + arAsproOptions["SITE_TEMPLATE_PATH"] + '/images/svg/noimage_product.svg'+'" />' +
							'</span>' +
						'</div>'
					);
				}
				
				if (mainSlider !== undefined) {
					mainSlider.removeAllSlides();
					mainSlider.appendSlide(slideHtml);
					mainSlider.update();
				}
				
				if (thumbsSlider !== undefined) {
					thumbsSlider.removeAllSlides();
					thumbsSlider.appendSlide(slideThmbHtml);
					thumbsSlider.update();
				}

				InitFancyBox();
			}
		}
		UpdateSideIcons = function (index)
		{
			let $icons = wrapper.find('.js-replace-icons:first')
			if ($icons.length && CheckWrapper($icons) && obOffers[index]['ICONS_HTML']) {
				$icons.html($(obOffers[index]['ICONS_HTML']))
			}
		}
		UpdateRow = function(intNumber, activeID, showID, canBuyID)
		{
			var i = 0,
				showI = 0,
				value = '',
				countShow = 0,
				strNewLen = '',
				obData = {},
				obDataCont = {},
				pictMode = false,
				extShowMode = false,
				isCurrent = false,
				selectIndex = 0,
				obLeft = this.treeEnableArrow,
				obRight = this.treeEnableArrow,
				currentShowStart = 0,
				RowItems = null;

			if (-1 < intNumber && intNumber < $(containerClass + ' .sku-props__inner').length) {
				var activeClass = 'sku-props__value--active';

				RowItems = BX.findChildren($(containerClass + ' .sku-props__inner:eq('+intNumber+') .sku-props__values')[0], {'tag': 'div'}, false);

				if (!!RowItems && 0 < RowItems.length){
					countShow = showID.length;
					obData = {
						style: {},
						props: {
							disabled: '',
							selected: '',
						},
					};
					obDataCont = {
						style: {},
					};

					$titleNode = $(containerClass + ' .sku-props__inner:eq('+intNumber+') .sku-props__js-size')

					for (i = 0; i < RowItems.length; i++){
						let $item = RowItems[i].querySelector('.sku-props__value');
						let classList = $item.classList.value.replace(activeClass, '');
						
						let value = $item.getAttribute('data-onevalue');
						let title = $item.getAttribute('data-title');

						isCurrent = (value === activeID && value !=0);

						if (isCurrent) {
							classList += ' ' + activeClass;
							$titleNode.text(title)
						}

						obData.style.display = 'none';
						
						if (BX.util.in_array(value, showID)) {
							obData.style.display = '';
							
							if (isCurrent) {
								selectIndex = showI;
							}
							showI++;
						}
						$item.className = classList;

						BX.adjust(RowItems[i], obData);
					}
					// activeID is string, and can be '0' or ''
					if(!showI || activeID == 0) {
						obDataCont.style.display = 'none';
					} else {
						obDataCont.style.display = '';
					}
					BX.adjust($(containerClass + ' .sku-props__inner:eq('+intNumber+')')[0], obDataCont);
				}
			}
		};

		CheckWrapper = function(replaceBlock)
		{
			return replaceBlock.closest(".js-popup-block")[0] === wrapper[0];
		}

		var strName = '',
			arShowValues = false,
			i, j,
			containerClass = '.sku-props.js-selected',
			arCanBuyValues = [],
			selectedValues = JSON.parse('<?=$arSelectedProps?>'),
			obOffers = <?=CUtil::PhpToJSObject($arItems, false, true)?>,
			strPropValue = '<?=$arPost['VALUE'];?>',
			depth = '<?=$arPost['DEPTH'];?>',
			wrapper = $(containerClass).closest('.js-popup-block'),
			arFilter = {},
			tmpFilter = [];

		UpdateSKUInfoByProps = function(){
			for (i = 0; i < depth; i++) {
				strName = 'PROP_'+$(containerClass + ' .sku-props__inner:eq('+i+')').data('id');
				arFilter[strName] = selectedValues[strName].toString();
			}
			strName = 'PROP_'+$(containerClass + ' .sku-props__inner:eq('+depth+')').data('id');
	
			arShowValues = GetRowValues(arFilter, strName);
			if (arShowValues && BX.util.in_array(strPropValue, arShowValues)) {
				if ($(containerClass).data('selected')) {
					selectedValues = $(containerClass).data('selected');
				}
	
				arFilter[strName] = strPropValue;
				for (i = ++depth; i < $(containerClass + ' .sku-props__inner').length; i++) {
					strName = 'PROP_'+$(containerClass + ' .sku-props__inner:eq('+i+')').data('id');
					arShowValues = GetRowValues(arFilter, strName);
	
					if (!arShowValues) {
						break;
					}
	
					arCanBuyValues = arShowValues;
	
					if (selectedValues[strName] && BX.util.in_array(selectedValues[strName], arCanBuyValues)) {
						arFilter[strName] = selectedValues[strName].toString();
					} else {
						arFilter[strName] = arCanBuyValues[0];
					}
					UpdateRow(i, arFilter[strName], arShowValues, arCanBuyValues);
				}
				$(containerClass).data('selected', arFilter);
	
				ChangeInfo();
			}
		}

		UpdateSKUBlocks = function(index) {
			const blockID = obOffers[index]['ID'];
			const $blocks = document.querySelectorAll('[data-sku_block_id]');

			if ($blocks.length) {
				for (let i = 0; i < $blocks.length; i++) {
					$blocks[i].dataset.sku_block_id == blockID
						? $blocks[i].classList.remove('hidden')
						: $blocks[i].classList.add('hidden');
				}
			}
		}
		UpdateSKUInfoByProps();
	</script>
	<?
}